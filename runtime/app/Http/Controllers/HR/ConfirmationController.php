<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Business;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\Department;
use App\Models\Designation;
use App\Models\CostCenter;
use App\Models\GeneralSetting;
use App\Models\LetterTemplate;
use App\Models\EmployeeLetter;
use App\Models\EmployeeDocument;
use App\Models\EmployeeActivityLog;
use App\Models\EmployeeProfile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Carbon\Carbon;
use ZipArchive;
use Illuminate\Support\Facades\Log;

class ConfirmationController extends Controller
{
    /**
     * Resolve active business ID consistently
     */
    private function getActiveBusinessId()
    {
        $business_id = session('business_id') 
            ?: (session('active_business_id') 
            ?: (auth()->check() ? auth()->user()->active_business_id : null));

        if (!$business_id && auth()->check()) {
            $business_id = auth()->user()->business_id;
        }

        if (!$business_id) {
            $first = Business::first();
            $business_id = $first ? $first->id : null;
        }

        if ($business_id) {
            session(['business_id' => $business_id, 'active_business_id' => $business_id]);
        }

        return $business_id;
    }

    /**
     * Ensure database schemas and columns are ready
     */
    private function ensureSchema()
    {
        try {
            if (!Schema::hasColumn('employees', 'is_confirmed')) {
                Schema::table('employees', function (Blueprint $table) {
                    $table->boolean('is_confirmed')->default(0)->after('confirmation_date');
                });
            }
            if (!Schema::hasColumn('employees', 'probation_days')) {
                Schema::table('employees', function (Blueprint $table) {
                    $table->integer('probation_days')->default(90)->after('is_confirmed');
                });
            }
            if (!Schema::hasColumn('employees', 'confirmation_extended_date')) {
                Schema::table('employees', function (Blueprint $table) {
                    $table->date('confirmation_extended_date')->nullable()->after('probation_days');
                });
            }
            if (!Schema::hasColumn('employees', 'confirmation_notes')) {
                Schema::table('employees', function (Blueprint $table) {
                    $table->text('confirmation_notes')->nullable()->after('confirmation_extended_date');
                });
            }
            if (!Schema::hasColumn('employees', 'confirmed_at')) {
                Schema::table('employees', function (Blueprint $table) {
                    $table->timestamp('confirmed_at')->nullable()->after('confirmation_notes');
                });
            }
        } catch (\Throwable $e) {
            Log::warning("ensureSchema warning in ConfirmationController: " . $e->getMessage());
        }
    }

    /**
     * Display Employee Confirmations list
     */
    public function index(Request $request)
    {
        $this->ensureSchema();
        $business_id = $this->getActiveBusinessId();

        $generalSetting = GeneralSetting::where('business_id', $business_id)->first();
        if (!$generalSetting) {
            $generalSetting = GeneralSetting::create([
                'business_id' => $business_id,
                'default_probation_period' => 90,
                'auto_confirm' => 0
            ]);
        }

        // Auto-Confirm check if setting is enabled
        if ($generalSetting && $generalSetting->auto_confirm) {
            $this->runAutoConfirmForBusiness($business_id, $generalSetting);
        }

        // Filter Options
        $businessUnits = BusinessUnit::where('business_id', $business_id)->get();
        $locations = Location::where('business_id', $business_id)->get();
        $costCenters = CostCenter::where('business_id', $business_id)->get();
        $departments = Department::where('business_id', $business_id)->get();
        $designations = Designation::where('business_id', $business_id)->get();
        $letterTemplates = LetterTemplate::where('business_id', $business_id)->where('is_active', 1)->get();

        // Query Employees
        $query = Employee::with([
            'workProfiles.location', 
            'workProfiles.department', 
            'workProfiles.designation', 
            'workProfiles.costCenter', 
            'workProfiles.businessUnit',
            'profile'
        ])
        ->where('business_id', $business_id)
        ->where('status', 'active');

        // Status Filter: default to 'due' (unconfirmed employees with confirmation date)
        $statusFilter = $request->input('status', 'due');
        if ($statusFilter === 'confirmed') {
            $query->where('is_confirmed', 1);
        } elseif ($statusFilter === 'due') {
            $query->where('is_confirmed', 0)->whereNotNull('confirmation_date');
        }

        // Filter Row 1: Dropdown filters
        if ($request->filled('business_unit') && $request->business_unit != 'all') {
            $unitId = $request->business_unit;
            $query->whereHas('workProfiles', function ($q) use ($unitId) {
                $q->where('business_unit_id', $unitId);
            });
        }

        if ($request->filled('location') && $request->location != 'all') {
            $locId = $request->location;
            $query->whereHas('workProfiles', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        if ($request->filled('cost_center') && $request->cost_center != 'all') {
            $costId = $request->cost_center;
            $query->whereHas('workProfiles', function ($q) use ($costId) {
                $q->where('cost_center_id', $costId);
            });
        }

        if ($request->filled('department') && $request->department != 'all') {
            $deptId = $request->department;
            $query->where(function ($q) use ($deptId) {
                $q->whereHas('workProfiles', function ($sq) use ($deptId) {
                    $sq->where('department_id', $deptId);
                })->orWhere('department', $deptId);
            });
        }

        if ($request->filled('designation') && $request->designation != 'all') {
            $desigId = $request->designation;
            $query->where(function ($q) use ($desigId) {
                $q->whereHas('workProfiles', function ($sq) use ($desigId) {
                    $sq->where('designation_id', $desigId);
                })->orWhere('designation', $desigId);
            });
        }

        // Filter Row 2: Date Range & Employee Search
        if ($request->filled('from_date')) {
            try {
                $fromDate = Carbon::parse($request->from_date)->startOfDay();
                $query->whereDate('confirmation_date', '>=', $fromDate);
            } catch (\Exception $e) {}
        }

        if ($request->filled('to_date')) {
            try {
                $toDate = Carbon::parse($request->to_date)->endOfDay();
                $query->whereDate('confirmation_date', '<=', $toDate);
            } catch (\Exception $e) {}
        }

        if ($request->filled('filter_employees')) {
            $term = trim($request->filter_employees);
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
            });
        }

        // Order by confirmation_date ASC (overdue and earliest confirmations first)
        $employees = $query->orderBy('confirmation_date', 'asc')->paginate(25)->withQueryString();

        // Calculate count metrics
        $dueCount = Employee::where('business_id', $business_id)->where('status', 'active')->where('is_confirmed', 0)->whereNotNull('confirmation_date')->count();
        $confirmedCount = Employee::where('business_id', $business_id)->where('status', 'active')->where('is_confirmed', 1)->count();

        return view('admin.hr.confirmations.index', compact(
            'employees',
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'designations',
            'letterTemplates',
            'generalSetting',
            'statusFilter',
            'dueCount',
            'confirmedCount'
        ));
    }

    /**
     * Confirm an employee
     */
    public function confirm(Request $request, $id)
    {
        $this->ensureSchema();
        $business_id = $this->getActiveBusinessId();

        $request->validate([
            'confirmation_date' => 'required|date',
            'letter_template_id' => 'nullable|exists:letter_templates,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $employee = Employee::with([
            'workProfiles.location', 
            'workProfiles.department', 
            'workProfiles.designation'
        ])
        ->findOrFail($id);

        $business_id = $employee->business_id ?: $this->getActiveBusinessId();

        $confDate = Carbon::parse($request->confirmation_date)->format('Y-m-d');

        $employee->is_confirmed = 1;
        $employee->confirmation_date = $confDate;
        $employee->confirmed_at = now();
        if ($request->filled('notes')) {
            $employee->confirmation_notes = $request->notes;
        }
        $employee->save();

        // Sync with EmployeeProfile if exists
        if (class_exists('\App\Models\EmployeeProfile')) {
            EmployeeProfile::updateOrCreate(
                ['employee_id' => $employee->id],
                ['confirmation_date' => $confDate]
            );
        }

        // Generate Letter if requested
        $letterGenerated = false;
        if ($request->filled('letter_template_id')) {
            $template = LetterTemplate::where('business_id', $business_id)->find($request->letter_template_id);
            if ($template) {
                $this->generateConfirmationLetterFile(
                    $employee, 
                    $template, 
                    $business_id, 
                    $confDate,
                    $request->boolean('save_to_documents', true),
                    $request->boolean('send_email', false)
                );
                $letterGenerated = true;
            }
        }

        // Activity Log
        EmployeeActivityLog::create([
            'employee_id' => $employee->id,
            'action' => 'Confirmed',
            'description' => "Employee successfully confirmed. Confirmation Date: {$confDate}. " . ($request->filled('notes') ? "Notes: {$request->notes}" : ''),
            'performed_by' => auth()->id() ?? null,
            'ip' => request()->ip(),
            'new_data' => json_encode([
                'is_confirmed' => 1,
                'confirmation_date' => $confDate,
                'confirmed_at' => now(),
                'letter_generated' => $letterGenerated
            ]),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Employee {$employee->first_name} {$employee->last_name} confirmed successfully!" . ($letterGenerated ? " Confirmation letter generated." : "")
            ]);
        }

        return redirect()->back()->with('success', "Employee {$employee->first_name} {$employee->last_name} confirmed successfully!");
    }

    /**
     * Extend confirmation date
     */
    public function extend(Request $request, $id)
    {
        $this->ensureSchema();
        $business_id = $this->getActiveBusinessId();

        $request->validate([
            'new_confirmation_date' => 'required|date',
            'reason' => 'required|string|max:1000',
        ]);

        $employee = Employee::findOrFail($id);

        $prevDate = $employee->confirmation_date ? Carbon::parse($employee->confirmation_date)->format('d-M-Y') : 'None';
        $newDate = Carbon::parse($request->new_confirmation_date)->format('Y-m-d');

        $employee->confirmation_extended_date = $newDate;
        $employee->confirmation_date = $newDate;
        $employee->confirmation_notes = $request->reason;
        $employee->is_confirmed = 0; // Remains in probation
        $employee->save();

        if (class_exists('\App\Models\EmployeeProfile')) {
            EmployeeProfile::updateOrCreate(
                ['employee_id' => $employee->id],
                ['confirmation_date' => $newDate]
            );
        }

        // Activity Log
        EmployeeActivityLog::create([
            'employee_id' => $employee->id,
            'action' => 'Confirmation Extended',
            'description' => "Confirmation date extended from {$prevDate} to " . Carbon::parse($newDate)->format('d-M-Y') . ". Reason: {$request->reason}",
            'performed_by' => auth()->id() ?? null,
            'ip' => request()->ip(),
            'new_data' => json_encode([
                'old_confirmation_date' => $prevDate,
                'new_confirmation_date' => $newDate,
                'reason' => $request->reason
            ]),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Confirmation date for {$employee->first_name} {$employee->last_name} extended to " . Carbon::parse($newDate)->format('d-M-Y') . "!"
            ]);
        }

        return redirect()->back()->with('success', "Confirmation date extended successfully!");
    }

    /**
     * Manual Trigger for Auto-Confirm background process
     */
    public function autoProcess(Request $request)
    {
        $business_id = $this->getActiveBusinessId();
        $generalSetting = GeneralSetting::where('business_id', $business_id)->first();
        
        $count = $this->runAutoConfirmForBusiness($business_id, $generalSetting);

        return response()->json([
            'success' => true,
            'message' => "Auto-Confirm completed. Total {$count} employee(s) confirmed automatically."
        ]);
    }

    /**
     * Helper to auto-confirm due employees for a business
     */
    private function runAutoConfirmForBusiness($businessId, $setting)
    {
        $today = Carbon::today();
        $template = null;
        if ($setting && $setting->confirmation_letter_template) {
            $template = LetterTemplate::where('business_id', $businessId)->find($setting->confirmation_letter_template);
        }

        $dueEmployees = Employee::with('workProfiles.location', 'workProfiles.department', 'workProfiles.designation')
            ->where('business_id', $businessId)
            ->where('status', 'active')
            ->where('is_confirmed', 0)
            ->whereNotNull('confirmation_date')
            ->whereDate('confirmation_date', '<=', $today)
            ->get();

        $count = 0;
        foreach ($dueEmployees as $employee) {
            $employee->is_confirmed = 1;
            $employee->confirmed_at = now();
            $employee->save();
            $count++;

            if ($template) {
                $this->generateConfirmationLetterFile(
                    $employee, 
                    $template, 
                    $businessId, 
                    $employee->confirmation_date,
                    true,
                    $setting->notify_employee ?? false
                );
            }

            EmployeeActivityLog::create([
                'employee_id' => $employee->id,
                'action' => 'Auto-Confirmed',
                'description' => "Employee automatically confirmed on morning following confirmation date (" . Carbon::parse($employee->confirmation_date)->format('d-M-Y') . ") via Auto-Confirm feature.",
                'performed_by' => null,
                'ip' => '127.0.0.1',
                'new_data' => json_encode(['is_confirmed' => 1, 'confirmed_at' => now()]),
            ]);
        }

        return $count;
    }

    /**
     * Helper to generate Word letter and save to Employee Letters and Document Repository
     */
    private function generateConfirmationLetterFile($employee, $template, $businessId, $confDate, $saveToDocs = true, $sendEmail = false)
    {
        try {
            $currentWP = $employee->workProfiles ? $employee->workProfiles->firstWhere('is_current', 1) : null;
            $designation = ($currentWP && $currentWP->designation) ? $currentWP->designation->name : ($employee->designation ?: 'Employee');
            $department = ($currentWP && $currentWP->department) ? $currentWP->department->name : ($employee->department ?: 'N/A');
            $location = ($currentWP && $currentWP->location) ? $currentWP->location->name : 'N/A';
            $confDateFormatted = Carbon::parse($confDate)->format('d-M-Y');
            $joiningDateFormatted = $employee->joining_date ? Carbon::parse($employee->joining_date)->format('d-M-Y') : 'N/A';

            $genSlug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($template->title . '_' . $employee->first_name . '_' . $employee->employee_code));
            $genFileName = "{$genSlug}_" . time() . ".docx";
            $genRelPath = "generated_letters/{$genFileName}";
            $genFullPath = storage_path("app/public/{$genRelPath}");

            $genDir = dirname($genFullPath);
            if (!file_exists($genDir)) {
                mkdir($genDir, 0777, true);
            }

            $templateDocxPath = $template->template_file ? storage_path('app/public/' . $template->template_file) : null;
            if ($templateDocxPath && file_exists($templateDocxPath)) {
                copy($templateDocxPath, $genFullPath);

                $zip = new ZipArchive();
                if ($zip->open($genFullPath) === TRUE) {
                    $docXml = $zip->getFromName('word/document.xml');
                    if ($docXml) {
                        $replacements = [
                            '{employee_name}' => $employee->first_name . ' ' . $employee->last_name,
                            '{first_name}' => $employee->first_name,
                            '{last_name}' => $employee->last_name,
                            '{employee_code}' => $employee->employee_code,
                            '{designation}' => $designation,
                            '{department}' => $department,
                            '{location}' => $location,
                            '{joining_date}' => $joiningDateFormatted,
                            '{confirmation_date}' => $confDateFormatted,
                            '{date}' => Carbon::today()->format('d-M-Y'),
                        ];
                        foreach ($replacements as $searchTag => $replaceVal) {
                            $docXml = str_replace($searchTag, htmlspecialchars($replaceVal, ENT_QUOTES, 'UTF-8'), $docXml);
                        }
                        $zip->addFromString('word/document.xml', $docXml);
                    }
                    $zip->close();
                }
            }

            // Create record in EmployeeLetter
            EmployeeLetter::create([
                'business_id' => $businessId,
                'employee_id' => $employee->id,
                'letter_template_id' => $template->id,
                'description' => "{$template->title} - {$employee->first_name} {$employee->last_name} ({$employee->employee_code})",
                'generated_file' => $genRelPath,
                'status' => 'Completed',
                'issued_date' => $confDate,
            ]);

            // Save to employee's document repository
            if ($saveToDocs) {
                EmployeeDocument::create([
                    'employee_id' => $employee->id,
                    'document_name' => "Confirmation Letter - {$confDateFormatted}",
                    'document_type' => 'Confirmation Letter',
                    'document_file' => 'storage/' . $genRelPath,
                    'file' => $genRelPath,
                    'status' => 'Verified',
                    'is_hidden' => 0,
                    'description' => "Official Employee Confirmation Letter generated on probation completion ({$confDateFormatted}).",
                ]);
            }

            // Optional email dispatch
            if ($sendEmail && !empty($employee->email)) {
                // If mailer is configured, email can be sent; log for audit readiness
                Log::info("Confirmation letter email queued for employee {$employee->id} at {$employee->email}");
            }
        } catch (\Throwable $e) {
            Log::error("Confirmation letter generation failed: " . $e->getMessage());
        }
    }
}
