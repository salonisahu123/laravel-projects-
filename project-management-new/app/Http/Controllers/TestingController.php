<?php

namespace App\Http\Controllers;

use App\Models\ProjectTestCase;
use App\Models\ProjectDevModule;
use App\Models\Project;
use App\Models\User;
use App\Models\Task;
use App\Models\Activity;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestingController extends Controller
{
    /**
     * Helper to get tenant-scoped projects query
     */
    protected function getScopedProjectsQuery()
    {
        $authUser = Auth::user();
        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Project::query();

        if ($authUser->is_admin === 'ADM') {
            if ($activeCompanyId) {
                $query->where('company_id', $activeCompanyId);
            } elseif (!$isGlobal) {
                $query->where('company_id', 102);
            }
        } elseif ($authUser->is_admin === 'COM') {
            $query->where('company_id', $authUser->id);
        } elseif ($authUser->is_admin === 'CLI') {
            $query->where('client_id', $authUser->id);
        } else {
            // Employee: assigned projects or company projects
            $query->where(function ($q) use ($authUser) {
                $q->where('company_id', $authUser->company_id ?: 102)
                  ->orWhereHas('tasks', function ($t) use ($authUser) {
                      $t->where('employee_id', $authUser->id);
                  })
                  ->orWhereHas('devModules', function ($m) use ($authUser) {
                      $m->where('assigned_to', $authUser->id);
                  });
            });
        }

        return $query->orderBy('project_name');
    }

    /**
     * Helper to get tenant-scoped employees
     */
    protected function getScopedEmployees()
    {
        $authUser = Auth::user();
        $targetCompanyId = TenantManager::getActiveCompanyId() ?: ($authUser->company_id ?: 102);

        return User::where('is_admin', 'EMP')
            ->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            })
            ->orderBy('name')
            ->get();
    }

    // =========================================================================
    // 1. INDEX: Central QA & Testing Hub
    // =========================================================================
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $projects = $this->getScopedProjectsQuery()->get();
        $projectIds = $projects->pluck('id')->toArray();
        $employees = $this->getScopedEmployees();

        // Base query for test cases
        $query = ProjectTestCase::with(['project', 'module', 'assignee', 'tester', 'creator'])
            ->whereIn('project_id', $projectIds);

        // Filters
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }
        if ($request->filled('module_id')) {
            $query->where('module_id', $request->module_id);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('testing_type')) {
            $query->where('testing_type', $request->testing_type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('test_case_code', 'like', "%{$search}%")
                  ->orWhere('preconditions', 'like', "%{$search}%")
                  ->orWhere('test_steps', 'like', "%{$search}%");
            });
        }

        // Clone query for executive metrics before pagination
        $statsQuery = clone $query;
        $allMatchingCases = $statsQuery->get();

        $totalCount    = $allMatchingCases->count();
        $passedCount   = $allMatchingCases->where('status', 'passed')->count();
        $failedCount   = $allMatchingCases->where('status', 'failed')->count();
        $blockedCount  = $allMatchingCases->where('status', 'blocked')->count();
        $pendingCount  = $allMatchingCases->whereIn('status', ['pending', 'in_progress', 'retest'])->count();
        $criticalBugs  = $allMatchingCases->where('status', 'failed')->whereIn('priority', ['critical', 'high'])->count();
        $passRate      = $totalCount > 0 ? round(($passedCount / $totalCount) * 100, 1) : 0;

        $testCases = $query->latest('id')->paginate(20)->withQueryString();

        // Load modules for the selected project filter if any
        $filterModules = collect();
        if ($request->filled('project_id')) {
            $filterModules = ProjectDevModule::where('project_id', $request->project_id)
                ->orderBy('module_name')
                ->get();
        }

        $testingTypes = ProjectTestCase::$testingTypes;
        $priorities   = ProjectTestCase::$priorities;
        $statuses     = ProjectTestCase::$statuses;

        return view('testings.index', compact(
            'testCases',
            'projects',
            'employees',
            'filterModules',
            'totalCount',
            'passedCount',
            'failedCount',
            'blockedCount',
            'pendingCount',
            'criticalBugs',
            'passRate',
            'testingTypes',
            'priorities',
            'statuses'
        ));
    }

    // =========================================================================
    // 2. CREATE: New Test Case / Testing Assignment
    // =========================================================================
    public function create(Request $request)
    {
        $projects = $this->getScopedProjectsQuery()->get();
        $employees = $this->getScopedEmployees();

        $selectedProjectId = $request->get('project_id', $projects->first()?->id);
        $modules = collect();
        if ($selectedProjectId) {
            $modules = ProjectDevModule::where('project_id', $selectedProjectId)
                ->orderBy('module_name')
                ->get();
        }

        // Auto next test case sequence
        $nextSeq = 1;
        if ($selectedProjectId) {
            $nextSeq = ProjectTestCase::where('project_id', $selectedProjectId)->count() + 1;
        }
        $suggestedCode = 'TC-' . str_pad((string)$nextSeq, 3, '0', STR_PAD_LEFT);

        $testingTypes = ProjectTestCase::$testingTypes;
        $priorities   = ProjectTestCase::$priorities;
        $severities   = ProjectTestCase::$severities;
        $statuses     = ProjectTestCase::$statuses;

        return view('testings.create', compact(
            'projects',
            'employees',
            'modules',
            'selectedProjectId',
            'suggestedCode',
            'testingTypes',
            'priorities',
            'severities',
            'statuses'
        ));
    }

    // =========================================================================
    // 3. STORE: Save Test Case & Assignment
    // =========================================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'       => 'required|exists:projects,id',
            'module_id'        => 'nullable|exists:project_dev_modules,id',
            'assigned_to'      => 'nullable|exists:users,id',
            'test_case_code'   => 'nullable|string|max:50',
            'title'            => 'required|string|max:255',
            'testing_type'     => 'required|string|max:50',
            'execution_type'   => 'required|in:manual,automated',
            'priority'         => 'required|in:critical,high,medium,low',
            'severity'         => 'nullable|in:blocker,critical,major,minor,trivial',
            'deadline'         => 'nullable|date',
            'preconditions'    => 'nullable|string',
            'test_steps'       => 'nullable|string',
            'expected_result'  => 'nullable|string',
            'actual_result'    => 'nullable|string',
            'defect_notes'     => 'nullable|string',
            'status'           => 'required|in:pending,in_progress,passed,failed,blocked,retest',
            'attachment'       => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,txt,log,zip|max:10240',
            'create_bug_task'  => 'nullable|boolean',
            'bug_assignee'     => 'nullable|exists:users,id',
        ]);

        $project = Project::findOrFail($validated['project_id']);

        // Auto-generate Code if empty
        if (empty($validated['test_case_code'])) {
            $count = ProjectTestCase::where('project_id', $project->id)->count() + 1;
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $project->project_name ?? 'PRJ'), 0, 3));
            $validated['test_case_code'] = 'TC-' . ($prefix ?: 'QA') . '-' . str_pad((string)$count, 3, '0', STR_PAD_LEFT);
        }

        // Handle attachment file upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testings'), $fileName);
            $validated['attachment'] = 'uploads/testings/' . $fileName;
        }

        $validated['auth_id'] = Auth::id();
        $validated['company_id'] = $project->company_id ?? TenantManager::getActiveCompanyId() ?? Auth::user()->company_id;

        if ($validated['status'] === 'passed' || $validated['status'] === 'failed') {
            $validated['tested_by'] = Auth::id();
            $validated['tested_at'] = now();
        }

        $testCase = ProjectTestCase::create($validated);

        // Optional: auto-create Bug Fix Task if test failed
        if ($testCase->status === 'failed' && $request->boolean('create_bug_task')) {
            $devId = $request->bug_assignee ?: $testCase->assigned_to ?: Auth::id();
            $bugTask = Task::create([
                'title'       => "[Bug Fix - {$testCase->test_case_code}] " . $testCase->title,
                'description' => "Defect in Module: " . ($testCase->module?->module_name ?? 'General') . "\n\n"
                    . "Expected Result:\n" . ($testCase->expected_result ?? 'N/A') . "\n\n"
                    . "Actual Result:\n" . ($testCase->actual_result ?? 'N/A') . "\n\n"
                    . "Defect Notes:\n" . ($testCase->defect_notes ?? 'N/A'),
                'project_id'  => $project->id,
                'employee_id' => $devId,
                'start_date'  => now()->toDateString(),
                'deadline'    => $testCase->deadline ?: now()->addDays(2)->toDateString(),
                'status'      => 'Pending',
                'priority'    => $testCase->priority === 'critical' ? 'High' : 'Medium',
                'company_id'  => $testCase->company_id,
            ]);
            $testCase->task_id = $bugTask->id;
            $testCase->save();
        }

        return redirect()->route('testings.index', ['project_id' => $project->id])
            ->with('success', "Test Case [{$testCase->test_case_code}] created and assigned successfully!");
    }

    // =========================================================================
    // 4. SHOW: Full Test Case Details & Execution Log
    // =========================================================================
    public function show($id)
    {
        $testCase = ProjectTestCase::with(['project', 'module', 'assignee', 'tester', 'creator', 'task.employee'])
            ->findOrFail($id);

        return view('testings.show', compact('testCase'));
    }

    // =========================================================================
    // 5. EDIT: Edit Test Case
    // =========================================================================
    public function edit($id)
    {
        $testCase = ProjectTestCase::findOrFail($id);
        $projects = $this->getScopedProjectsQuery()->get();
        $employees = $this->getScopedEmployees();
        $modules = ProjectDevModule::where('project_id', $testCase->project_id)->orderBy('module_name')->get();

        $testingTypes = ProjectTestCase::$testingTypes;
        $priorities   = ProjectTestCase::$priorities;
        $severities   = ProjectTestCase::$severities;
        $statuses     = ProjectTestCase::$statuses;

        return view('testings.edit', compact(
            'testCase',
            'projects',
            'employees',
            'modules',
            'testingTypes',
            'priorities',
            'severities',
            'statuses'
        ));
    }

    // =========================================================================
    // 6. UPDATE: Update Test Case
    // =========================================================================
    public function update(Request $request, $id)
    {
        $testCase = ProjectTestCase::findOrFail($id);

        $validated = $request->validate([
            'project_id'       => 'required|exists:projects,id',
            'module_id'        => 'nullable|exists:project_dev_modules,id',
            'assigned_to'      => 'nullable|exists:users,id',
            'test_case_code'   => 'required|string|max:50',
            'title'            => 'required|string|max:255',
            'testing_type'     => 'required|string|max:50',
            'execution_type'   => 'required|in:manual,automated',
            'priority'         => 'required|in:critical,high,medium,low',
            'severity'         => 'nullable|in:blocker,critical,major,minor,trivial',
            'deadline'         => 'nullable|date',
            'preconditions'    => 'nullable|string',
            'test_steps'       => 'nullable|string',
            'expected_result'  => 'nullable|string',
            'actual_result'    => 'nullable|string',
            'defect_notes'     => 'nullable|string',
            'status'           => 'required|in:pending,in_progress,passed,failed,blocked,retest',
            'attachment'       => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,txt,log,zip|max:10240',
            'create_bug_task'  => 'nullable|boolean',
            'bug_assignee'     => 'nullable|exists:users,id',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testings'), $fileName);
            $validated['attachment'] = 'uploads/testings/' . $fileName;
        }

        if ($validated['status'] !== $testCase->status && in_array($validated['status'], ['passed', 'failed', 'blocked', 'retest'])) {
            $validated['tested_by'] = Auth::id();
            $validated['tested_at'] = now();
        }

        $testCase->update($validated);

        // Optional Bug Task
        if ($testCase->status === 'failed' && $request->boolean('create_bug_task') && !$testCase->task_id) {
            $devId = $request->bug_assignee ?: $testCase->assigned_to ?: Auth::id();
            $bugTask = Task::create([
                'title'       => "[Bug Fix - {$testCase->test_case_code}] " . $testCase->title,
                'description' => "Defect in Module: " . ($testCase->module?->module_name ?? 'General') . "\n\n"
                    . "Expected Result:\n" . ($testCase->expected_result ?? 'N/A') . "\n\n"
                    . "Actual Result:\n" . ($testCase->actual_result ?? 'N/A') . "\n\n"
                    . "Defect Notes:\n" . ($testCase->defect_notes ?? 'N/A'),
                'project_id'  => $testCase->project_id,
                'employee_id' => $devId,
                'start_date'  => now()->toDateString(),
                'deadline'    => $testCase->deadline ?: now()->addDays(2)->toDateString(),
                'status'      => 'Pending',
                'priority'    => $testCase->priority === 'critical' ? 'High' : 'Medium',
                'company_id'  => $testCase->company_id,
            ]);
            $testCase->task_id = $bugTask->id;
            $testCase->save();
        }

        return redirect()->route('testings.show', $testCase->id)
            ->with('success', "Test Case [{$testCase->test_case_code}] updated successfully!");
    }

    // =========================================================================
    // 7. DESTROY: Delete Test Case
    // =========================================================================
    public function destroy($id)
    {
        $testCase = ProjectTestCase::findOrFail($id);
        $code = $testCase->test_case_code;
        $testCase->delete();

        return back()->with('success', "Test Case {$code} deleted successfully.");
    }

    // =========================================================================
    // 8. EXECUTE: Quick Tester Execution / Result Record (Modal / AJAX)
    // =========================================================================
    public function execute(Request $request, $id)
    {
        $testCase = ProjectTestCase::findOrFail($id);

        $validated = $request->validate([
            'status'          => 'required|in:passed,failed,blocked,retest,in_progress',
            'actual_result'   => 'nullable|string',
            'defect_notes'    => 'nullable|string',
            'defect_severity' => 'nullable|in:blocker,critical,major,minor,trivial',
            'attachment'      => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,txt,log,zip|max:10240',
            'create_bug_task' => 'nullable|boolean',
            'bug_assignee'    => 'nullable|exists:users,id',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testings'), $fileName);
            $validated['attachment'] = 'uploads/testings/' . $fileName;
        }

        $validated['tested_by'] = Auth::id();
        $validated['tested_at'] = now();

        $testCase->update($validated);

        if ($validated['status'] === 'failed' && $request->boolean('create_bug_task') && !$testCase->task_id) {
            $devId = $request->bug_assignee ?: $testCase->assigned_to ?: Auth::id();
            $bugTask = Task::create([
                'title'       => "[Bug Fix - {$testCase->test_case_code}] " . $testCase->title,
                'description' => "Defect in Module: " . ($testCase->module?->module_name ?? 'General') . "\n\n"
                    . "Expected:\n" . ($testCase->expected_result ?? 'N/A') . "\n\n"
                    . "Actual:\n" . ($testCase->actual_result ?? 'N/A') . "\n\n"
                    . "Defect Notes:\n" . ($testCase->defect_notes ?? 'N/A'),
                'project_id'  => $testCase->project_id,
                'employee_id' => $devId,
                'start_date'  => now()->toDateString(),
                'deadline'    => now()->addDays(2)->toDateString(),
                'status'      => 'Pending',
                'priority'    => 'High',
                'company_id'  => $testCase->company_id,
            ]);
            $testCase->task_id = $bugTask->id;
            $testCase->save();
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Test Case [{$testCase->test_case_code}] execution marked as " . ucfirst($testCase->status),
                'status'  => $testCase->status,
                'badge'   => $testCase->status_badge_class,
            ]);
        }

        return back()->with('success', "Test Case [{$testCase->test_case_code}] updated to " . ucfirst($testCase->status));
    }

    // =========================================================================
    // 9. REPORT: Project Module-Wise Testing Report & Analytics
    // =========================================================================
    public function report(Request $request)
    {
        $projects = $this->getScopedProjectsQuery()->get();
        $selectedProjectId = $request->get('project_id', $projects->first()?->id);

        $selectedProject = null;
        $modulesReport   = collect();
        $defectCases     = collect();
        $typeBreakdown   = [];
        $testerStats     = collect();
        $totalCases      = 0;
        $passedCases     = 0;
        $failedCases     = 0;
        $blockedCases    = 0;
        $pendingCases    = 0;
        $overallPassRate = 0;

        if ($selectedProjectId) {
            $selectedProject = Project::with(['client', 'company'])->find($selectedProjectId);

            if ($selectedProject) {
                // Fetch all test cases for this project
                $allProjectCases = ProjectTestCase::with(['module', 'assignee', 'tester', 'task'])
                    ->where('project_id', $selectedProject->id)
                    ->get();

                $totalCases   = $allProjectCases->count();
                $passedCases  = $allProjectCases->where('status', 'passed')->count();
                $failedCases  = $allProjectCases->where('status', 'failed')->count();
                $blockedCases = $allProjectCases->where('status', 'blocked')->count();
                $pendingCases = $allProjectCases->whereIn('status', ['pending', 'in_progress', 'retest'])->count();
                $overallPassRate = $totalCases > 0 ? round(($passedCases / $totalCases) * 100, 1) : 0;

                // 1. Module-wise Aggregation
                $projectModules = ProjectDevModule::where('project_id', $selectedProject->id)
                    ->with('assignee')
                    ->orderBy('module_name')
                    ->get();

                foreach ($projectModules as $mod) {
                    $modCases = $allProjectCases->where('module_id', $mod->id);
                    $mTotal   = $modCases->count();
                    $mPassed  = $modCases->where('status', 'passed')->count();
                    $mFailed  = $modCases->where('status', 'failed')->count();
                    $mBlocked = $modCases->where('status', 'blocked')->count();
                    $mPending = $modCases->whereIn('status', ['pending', 'in_progress', 'retest'])->count();
                    $mRate    = $mTotal > 0 ? round(($mPassed / $mTotal) * 100, 1) : 0;

                    $modulesReport->push([
                        'id'           => $mod->id,
                        'name'         => $mod->module_name,
                        'title'        => $mod->functionality_title,
                        'lead'         => $mod->assignee?->name ?? 'Unassigned',
                        'total'        => $mTotal,
                        'passed'       => $mPassed,
                        'failed'       => $mFailed,
                        'blocked'      => $mBlocked,
                        'pending'      => $mPending,
                        'pass_rate'    => $mRate,
                        'status'       => $mTotal === 0 ? 'No Tests' : ($mFailed > 0 ? 'Action Required' : ($mPassed === $mTotal ? 'Passed / Stable' : 'In Progress')),
                        'status_color' => $mTotal === 0 ? 'secondary' : ($mFailed > 0 ? 'danger' : ($mPassed === $mTotal ? 'success' : 'primary')),
                    ]);
                }

                // Check for test cases without a module (General / Unassigned Module)
                $generalCases = $allProjectCases->whereNull('module_id');
                if ($generalCases->count() > 0) {
                    $gTotal   = $generalCases->count();
                    $gPassed  = $generalCases->where('status', 'passed')->count();
                    $gFailed  = $generalCases->where('status', 'failed')->count();
                    $gBlocked = $generalCases->where('status', 'blocked')->count();
                    $gPending = $generalCases->whereIn('status', ['pending', 'in_progress', 'retest'])->count();
                    $gRate    = round(($gPassed / $gTotal) * 100, 1);

                    $modulesReport->push([
                        'id'           => null,
                        'name'         => 'General / Core System',
                        'title'        => 'Global test cases not tied to specific module',
                        'lead'         => 'General QA',
                        'total'        => $gTotal,
                        'passed'       => $gPassed,
                        'failed'       => $gFailed,
                        'blocked'      => $gBlocked,
                        'pending'      => $gPending,
                        'pass_rate'    => $gRate,
                        'status'       => $gFailed > 0 ? 'Action Required' : ($gPassed === $gTotal ? 'Passed / Stable' : 'In Progress'),
                        'status_color' => $gFailed > 0 ? 'danger' : ($gPassed === $gTotal ? 'success' : 'primary'),
                    ]);
                }

                // 2. Defect / Bug Cases
                $defectCases = $allProjectCases->where('status', 'failed')->values();

                // 3. Testing Type / Method Breakdown
                foreach (ProjectTestCase::$testingTypes as $typeKey => $typeLabel) {
                    $typeCases = $allProjectCases->where('testing_type', $typeKey);
                    if ($typeCases->count() > 0) {
                        $typeBreakdown[$typeLabel] = [
                            'total'  => $typeCases->count(),
                            'passed' => $typeCases->where('status', 'passed')->count(),
                            'failed' => $typeCases->where('status', 'failed')->count(),
                            'rate'   => round(($typeCases->where('status', 'passed')->count() / $typeCases->count()) * 100, 1),
                        ];
                    }
                }

                // 4. Tester Performance Breakdown
                $testedGroup = $allProjectCases->whereNotNull('tested_by')->groupBy('tested_by');
                foreach ($testedGroup as $userId => $uCases) {
                    $user = User::find($userId);
                    if ($user) {
                        $testerStats->push([
                            'name'   => $user->name,
                            'total'  => $uCases->count(),
                            'passed' => $uCases->where('status', 'passed')->count(),
                            'failed' => $uCases->where('status', 'failed')->count(),
                        ]);
                    }
                }
            }
        }

        $isPrint = $request->boolean('print');

        return view('testings.report', compact(
            'projects',
            'selectedProject',
            'selectedProjectId',
            'modulesReport',
            'defectCases',
            'typeBreakdown',
            'testerStats',
            'totalCases',
            'passedCases',
            'failedCases',
            'blockedCases',
            'pendingCases',
            'overallPassRate',
            'isPrint'
        ));
    }

    // =========================================================================
    // 10. AJAX: Get Modules By Project
    // =========================================================================
    public function getModulesByProject($projectId)
    {
        $modules = ProjectDevModule::where('project_id', $projectId)
            ->select('id', 'module_name', 'functionality_title')
            ->orderBy('module_name')
            ->get();

        return response()->json($modules);
    }

    // =========================================================================
    // 11. AJAX / Form: Quick Create Project Module
    // =========================================================================
    public function storeModule(Request $request)
    {
        $validated = $request->validate([
            'project_id'          => 'required|exists:projects,id',
            'module_name'         => 'required|string|max:255',
            'functionality_title' => 'nullable|string|max:255',
            'description'         => 'nullable|string',
            'assigned_to'         => 'nullable|exists:users,id',
            'priority'            => 'nullable|in:low,medium,high,critical',
        ]);

        $project = Project::findOrFail($validated['project_id']);

        $module = ProjectDevModule::create([
            'project_id'          => $project->id,
            'module_name'         => $validated['module_name'],
            'functionality_title' => $validated['functionality_title'] ?: $validated['module_name'],
            'description'         => $validated['description'] ?? null,
            'assigned_to'         => $validated['assigned_to'] ?? null,
            'priority'            => $validated['priority'] ?? 'medium',
            'status'              => 'in_progress',
            'progress_percent'    => 0,
            'auth_id'             => Auth::id(),
            'company_id'          => $project->company_id ?? Auth::user()->company_id,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'module'  => $module,
                'message' => "Module '{$module->module_name}' created successfully!"
            ]);
        }

        return back()->with('success', "Module '{$module->module_name}' created!");
    }
}
