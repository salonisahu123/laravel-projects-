<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use App\Models\RequestRecording;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Permission;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Enquiry;
use App\Models\Assignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Models\Batch;
use App\Models\StudentStatusHistory;
use App\Models\Coordinator;

class StudentController extends Controller
{

    public function studentAssignment()
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            $assignments = collect();
            return view('admin.student.student-dashboard.assignment-index', compact('assignments'));
        }

        $query = DB::table('assignments')
            ->leftJoin('batches', 'assignments.batch_id', '=', 'batches.id')
            ->select(
                'assignments.*',
                DB::raw('COALESCE(batches.batch_name, assignments.batch_name) as batch_name')
            )
            // Not future assignments
            ->whereDate('assignments.assignment_date', '<=', now()->toDateString());

        // Filter across student's batch history windows (old batches from join -> change, current batch from change -> present)
        $student->applyBatchHistoryWindowFilter($query, 'assignments', 'assignment_date', 'assignment_time');

        $assignments = $query->orderBy('assignments.assignment_date', 'desc')->get();

        return view('admin.student.student-dashboard.assignment-index', compact('assignments'));
    }

    // public function adminAssignment()
    // {
    // if (auth()->user()->user_type == 'admin') {
    //     // Admin → show ALL batches
    //     $batches = DB::table('batches')
    //         ->select('id', 'batch_name')
    //         ->orderBy('id', 'DESC')
    //         ->get();

    // } else {
    //     // Coach → show only assigned batches
    //     $batches = DB::table('coaches')
    //         ->leftJoin('coach_batches', 'coaches.id', '=', 'coach_batches.coach_id')
    //         ->leftJoin('batches', 'coach_batches.batch_id', '=', 'batches.id')
    //         ->select(
    //             'batches.batch_name as batch_name',
    //             'batches.id as id'
    //         )
    //         ->where('coaches.user_id', Auth::id())
    //         ->orderBy('coaches.id', 'DESC')
    //         ->get();

    // }


    //     // Get admin ID
    //     $adminId = DB::table('users')
    //         ->where('user_type', 'admin')
    //         ->value('id');

    //     $query = DB::table('assignments')
    //         ->leftJoin('batches', 'assignments.batch_id', '=', 'batches.id')
    //         ->select(
    //             'assignments.*',
    //             'batches.batch_name'
    //         )
    //         ->orderBy('assignments.assignment_date', 'desc');

    //     // Coach → show own + admin assignments
    //     if (auth()->user()->user_type !== 'admin') {
    //         $query->where(function ($q) use ($adminId) {
    //             $q->where('assignments.user_id', auth()->id())
    //               ->orWhere('assignments.user_id', $adminId);
    //         });
    //     }

    //     $assignments = $query->get();

    //     return view('admin.assignment-admin', compact('batches', 'assignments'));
    // }

    // public function adminAssignment()
    // {
    //     // Get batches
    //     if (auth()->user()->user_type == 'admin') {

    //         // Admin → show ALL batches
    //         $batches = DB::table('batches')
    //             ->select('id', 'batch_name')
    //             ->orderBy('id', 'DESC')
    //             ->get();

    //     } else {

    //         // Coach → assigned batches only
    //         $batches = DB::table('coaches')
    //             ->leftJoin('coach_batches', 'coaches.id', '=', 'coach_batches.coach_id')
    //             ->leftJoin('batches', 'coach_batches.batch_id', '=', 'batches.id')
    //             ->select(
    //                 'batches.batch_name as batch_name',
    //                 'batches.id as id'
    //             )
    //             ->where('coaches.user_id', Auth::id())
    //             ->orderBy('coaches.id', 'DESC')
    //             ->get();
    //     }

    //     // Admin ID
    //     $adminId = DB::table('users')
    //         ->where('user_type', 'admin')
    //         ->value('id');

    //     // Assignments
    //     $query = DB::table('assignments')
    //         ->select(
    //             'assignments.*',
    //             'assignments.batch_name'
    //         )
    //         ->orderBy('assignments.assignment_date', 'desc');

    //     // Coach → own + admin assignments
    //     if (auth()->user()->user_type !== 'admin') {

    //         $query->where(function ($q) use ($adminId) {

    //             $q->where('assignments.user_id', auth()->id())
    //               ->orWhere('assignments.user_id', $adminId);

    //         });
    //     }

    //     $assignments = $query->get();

    //     return view(
    //         'admin.assignment-admin',
    //         compact('batches', 'assignments')
    //     );
    // }

    // public function adminAssignment()
    // {
    //     $isAdmin = auth()->user()->user_type == 'admin';
    //     $isStaff = auth()->user()->user_type == 'staff';

    //     $permission = auth()->user()->staffDetail?->role?->permission;

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Get Batches
    //     |--------------------------------------------------------------------------
    //     */

    //     if ($isAdmin || ($isStaff && $permission?->assignment_view == 1)) {

    //         // Admin and permitted staff → all batches
    //         $batches = DB::table('batches')
    //             ->select('id', 'batch_name')
    //             ->orderBy('id', 'DESC')
    //             ->get();

    //     } elseif (auth()->user()->user_type == 'coach') {

    //         // Coach → assigned batches only
    //         $batches = DB::table('coaches')
    //             ->leftJoin('coach_batches', 'coaches.id', '=', 'coach_batches.coach_id')
    //             ->leftJoin('batches', 'coach_batches.batch_id', '=', 'batches.id')
    //             ->select(
    //                 'batches.batch_name as batch_name',
    //                 'batches.id as id'
    //             )
    //             ->where('coaches.user_id', auth()->id())
    //             ->orderBy('coaches.id', 'DESC')
    //             ->get();

    //     } else {

    //         abort(403, 'Unauthorized Access');
    //     }


    //     /*
    //     |--------------------------------------------------------------------------
    //     | Admin ID
    //     |--------------------------------------------------------------------------
    //     */

    //     $adminId = DB::table('users')
    //         ->where('user_type', 'admin')
    //         ->value('id');


    //     /*
    //     |--------------------------------------------------------------------------
    //     | Assignments
    //     |--------------------------------------------------------------------------
    //     */

    //     $query = DB::table('assignments')
    //         ->select(
    //             'assignments.*',
    //             'assignments.batch_name'
    //         )
    //         ->orderBy('assignments.assignment_date', 'desc');


    //     /*
    //     |--------------------------------------------------------------------------
    //     | Coach → own assignments + admin assignments
    //     |--------------------------------------------------------------------------
    //     */

    //     if (auth()->user()->user_type == 'coach') {

    //         $query->where(function ($q) use ($adminId) {

    //             $q->where('assignments.user_id', auth()->id())
    //               ->orWhere('assignments.user_id', $adminId);

    //         });
    //     }


    //     /*
    //     |--------------------------------------------------------------------------
    //     | Staff without assignment permission
    //     |--------------------------------------------------------------------------
    //     */

    //     if ($isStaff && !$permission?->assignment_view) {

    //         abort(403, 'Unauthorized Access');
    //     }


    //     $assignments = $query->get();


    //     return view(
    //         'admin.assignment-admin',
    //         compact(
    //             'batches',
    //             'assignments'
    //         )
    //     );
    // }

    public function adminAssignment()
    {
        $isAdmin = auth()->user()->user_type == 'admin';
        $isStaff = auth()->user()->user_type == 'staff';

        $permission = auth()->user()->staffDetail?->role?->permission;

        /*
    |--------------------------------------------------------------------------
    | Get Batches
    |--------------------------------------------------------------------------
    */

        if ($isAdmin || ($isStaff && $permission?->assignment_view_all == 1)) {

            // Admin and staff with view all permission
            $batches = DB::table('batches')
                ->select('id', 'batch_name')
                ->orderBy('id', 'DESC')
                ->get();
        } elseif ($isStaff && $permission?->assignment_view == 1) {

            // Staff sees only their batches
            $batches = DB::table('batches')
                ->select('id', 'batch_name')
                ->where('auth_id', auth()->id())
                ->orderBy('id', 'DESC')
                ->get();
        } elseif (auth()->user()->user_type == 'coach') {

            // Coach → assigned batches only
            $batches = DB::table('coaches')
                ->leftJoin('coach_batches', 'coaches.id', '=', 'coach_batches.coach_id')
                ->leftJoin('batches', 'coach_batches.batch_id', '=', 'batches.id')
                ->select(
                    'batches.batch_name as batch_name',
                    'batches.id as id'
                )
                ->where('coaches.user_id', auth()->id())
                ->orderBy('coaches.id', 'DESC')
                ->get();
        } else {

            abort(403, 'Unauthorized Access');
        }


        /*
    |--------------------------------------------------------------------------
    | Admin ID
    |--------------------------------------------------------------------------
    */

        $adminId = DB::table('users')
            ->where('user_type', 'admin')
            ->value('id');


        /*
    |--------------------------------------------------------------------------
    | Assignments Query
    |--------------------------------------------------------------------------
    */

        $query = DB::table('assignments')
            ->leftJoin('batches', 'assignments.batch_name', '=', 'batches.batch_name')
            ->select(
                'assignments.*',
                'assignments.batch_name'
            )
            ->orderBy('assignments.assignment_date', 'desc');


        /*
    |--------------------------------------------------------------------------
    | Coach → own assignments + admin assignments
    |--------------------------------------------------------------------------
    */

        if (auth()->user()->user_type == 'coach') {

            $query->where(function ($q) use ($adminId) {

                $q->where('assignments.user_id', auth()->id())
                    ->orWhere('assignments.user_id', $adminId);
            });
        }


        /*
    |--------------------------------------------------------------------------
    | Staff Permission Logic
    |--------------------------------------------------------------------------
    */

        if ($isStaff) {

            // No permission
            if (!$permission?->assignment_view && !$permission?->assignment_view_all) {

                abort(403, 'Unauthorized Access');
            }

            // Only own batch assignments
            if ($permission?->assignment_view == 1 && !$permission?->assignment_view_all) {

                $query->where('batches.auth_id', auth()->id());
            }
        }


        /*
    |--------------------------------------------------------------------------
    | Get Assignments
    |--------------------------------------------------------------------------
    */

        $assignments = $query->get();


        return view(
            'admin.assignment-admin',
            compact(
                'batches',
                'assignments'
            )
        );
    }

    // public function storeAssignment(Request $request)
    // {
    //     $request->validate([
    //         'assignment_name' => 'required',
    //         'batch_id' => 'required|exists:batches,id',
    //         'assignment_date' => 'required|date',
    //         'assignment_time' => 'required',
    //         'assignment_link' => 'nullable|string|max:255',
    //         'assignment_pdf' => 'nullable|mimes:pdf',
    //     ]);

    //     $fileName = null; // <-- important when PDF is nullable

    //     if ($request->hasFile('assignment_pdf')) {
    //         $file = $request->file('assignment_pdf');

    //         $path = public_path('assets/assignments');
    //         if (!file_exists($path)) {
    //             mkdir($path, 0777, true);
    //         }

    //         $fileName = time() . '_' . $file->getClientOriginalName();
    //         $file->move($path, $fileName);
    //     }

    //     Assignment::create([
    //         'batch_id'        => $request->batch_id,
    //         'assignment_name' => $request->assignment_name,
    //         'assignment_link' => $request->assignment_link,
    //         'assignment_date' => $request->assignment_date,
    //         'assignment_time' => $request->assignment_time,
    //         'user_id'         => auth()->id(),
    //         'assignment_pdf'  => $fileName, // null if no file
    //     ]);

    //     return back()->with('success', 'Assignment added successfully!');
    // }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'assignment_name' => 'required',
            'batch_id' => 'required|exists:batches,id',
            'assignment_date' => 'required|date',
            'assignment_time' => 'required',
            'assignment_link' => 'nullable|string|max:255',
            'assignment_pdf' => 'nullable|mimes:pdf',
        ]);

        $fileName = null;

        // Upload PDF
        if ($request->hasFile('assignment_pdf')) {

            $file = $request->file('assignment_pdf');

            $path = public_path('assets/assignments');

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move($path, $fileName);
        }

        // Get Batch Name
        $batch = Batch::find($request->batch_id);

        // Store Assignment
        Assignment::create([
            'batch_id'        => $request->batch_id,
            'batch_name'      => $batch->batch_name,
            'assignment_name' => $request->assignment_name,
            'assignment_link' => $request->assignment_link,
            'assignment_date' => $request->assignment_date,
            'assignment_time' => $request->assignment_time,
            'user_id'         => auth()->id(),
            'assignment_pdf'  => $fileName,
        ]);

        return back()->with('success', 'Assignment added successfully!');
    }

    public function destroyAssignment($id)
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->delete();

        return back()->with('success', 'Assignment deleted successfully!');
    }

    // public function index() {
    //     $students = Student::leftJoin('batches', 'students.batch_id', '=', 'batches.id')
    //         ->select('students.*', 'batches.batch_name')
    //         ->with(['statusHistories' => function($query) {
    //             $query->orderBy('created_at', 'desc');
    //         }])
    //         ->get();
    //     $batches = Batch::all();
    //     return view('admin.student.index', compact('students','batches'));
    // }

    public function index()
    {
        $query = Student::leftJoin('batches', 'students.batch_id', '=', 'batches.id')
            ->select('students.*', 'batches.batch_name')
            ->with([
                'statusHistories' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ]);

        // Admin sees everything
        if (Auth::user()->user_type == 'admin') {

            $students = $query->get();
        } else {

            // Get logged in staff role
            $roleId = Auth::user()->staffDetail->role_id;

            $permission = Permission::where('role_id', $roleId)->first();

            // Has view all permission
            if ($permission && $permission->student_view_all == 1) {

                $students = $query->get();
            }
            // Has only view permission
            elseif ($permission && $permission->student_view == 1) {

                $students = $query
                    ->where('students.auth_id', Auth::id())
                    ->get();
            } else {

                $students = collect(); // empty collection
            }
        }

        $batches = Batch::all();

        return view('admin.student.index', compact('students', 'batches'));
    }
    public function profile()
    {
        $studentProfile = Student::with('attendances')->where('user_id', Auth::id())->first();
        $batches = Batch::all();

        // Calculate attendance stats for profile card
        $totalClasses   = $studentProfile ? $studentProfile->attendances->count() : 0;
        $attended       = $studentProfile ? $studentProfile->attendances->where('is_present', 1)->count() : 0;
        $absent         = $totalClasses - $attended;
        $attendancePct  = $totalClasses > 0 ? round(($attended / $totalClasses) * 100, 1) : 0;

        return view('admin.student.student-dashboard.profile', compact('studentProfile', 'batches', 'totalClasses', 'attended', 'absent', 'attendancePct'));
    }


    public function scheduleClasses()
    {
        $studentProfile = Student::where('user_id', Auth::id())->first();
        $batches = Batch::all();
        return view('admin.student.student-dashboard.schedule-class', compact('studentProfile', 'batches'));
    }

    public function getBatchRecordings(Request $request, $batchId)
    {
        $extraRecordingIds = [];
        if ($request->filled('student_id')) {
            $student = Student::find($request->student_id);
            if ($student) {
                $extraRecordingIds = $student->getNormalizedAllowedRecordingIds();
            }
        }

        $recordings = Schedule::leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->where(function ($q) use ($batchId, $extraRecordingIds) {
                $q->where('schedules.batch_id', $batchId);
                if (!empty($extraRecordingIds)) {
                    $q->orWhereIn('schedules.id', $extraRecordingIds);
                }
            })
            ->whereNotNull('schedules.zoom_recording_url')
            ->where('schedules.zoom_recording_url', '!=', '')
            ->select(
                'schedules.id',
                'schedules.batch_id',
                DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name'),
                DB::raw('COALESCE(batches.batch_name, schedules.batch_name) as batch_name'),
                'schedules.schedule_date',
                'schedules.schedule_time'
            )
            ->orderByRaw('CASE WHEN schedules.batch_id = ? THEN 0 ELSE 1 END', [(int) $batchId])
            ->orderBy('schedules.schedule_date', 'desc')
            ->get()
            ->map(function ($s) use ($batchId) {
                $title = $s->class_name ?: 'Class';
                $date = $s->schedule_date ? \Carbon\Carbon::parse($s->schedule_date)->format('d M Y') : '';
                $time = $s->schedule_time ? \Carbon\Carbon::parse($s->schedule_time)->format('h:i A') : '';
                $batchPrefix = ((int) $s->batch_id !== (int) $batchId && !empty($s->batch_name))
                    ? '[' . $s->batch_name . '] '
                    : '';

                return [
                    'id'       => $s->id,
                    'batch_id' => $s->batch_id,
                    'title'    => $batchPrefix . $title . ($date ? ' - ' . $date : '') . ($time ? ' (' . $time . ')' : '')
                ];
            });

        return response()->json($recordings);
    }

    public function create()
    {
        $batches = Batch::all();
        $studentCoordinator = Coordinator::where('type', 'student')->first();
        return view('admin.student.create', compact('batches', 'studentCoordinator'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'email' => 'required|email|unique:students,email|unique:users,email',
            'address' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'date_of_joining' => 'nullable|date',
            'phone_no' => 'required|numeric',
            'batch_id' => 'nullable|exists:batches,id',
            'password' => 'required|min:6|confirmed',
            'stu_coordinator_name' => 'nullable|string|max:255',
            'stu_coordinator_number' => 'nullable|string|max:20',
            'allow_past_recordings' => 'nullable',
            'allowed_recording_ids' => 'nullable',
        ]);

        // Create User
        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password),

            'user_type' => 'student',
        ]);

        $allowedRecordings = $request->input('allowed_recording_ids', []);
        if (is_string($allowedRecordings)) {
            $allowedRecordings = json_decode($allowedRecordings, true) ?? [];
        }
        $allowedRecordings = array_values(array_filter(array_map('intval', (array)$allowedRecordings)));

        // Create Student
        $student = Student::create([

            'student_id' => Student::generateNextStudentId(),

            'name' => $request->name,

            'parent_name' => $request->parent_name,

            'dob' => $request->dob,
            
            'level' => $request->level,
            
            'date_of_joining' => $request->date_of_joining ?: null,

            'auth_id' => Auth::id(), // Logged-in user's ID

            'email' => $request->email,

            'address' => $request->address,

            'phone_no' => $request->phone_no,

            'batch_id' => $request->filled('batch_id') ? $request->batch_id : null,

            'allow_past_recordings' => $request->has('allow_past_recordings') ? 1 : 0,

            'allowed_recording_ids' => $allowedRecordings,

            'password' => Hash::make($request->password),

            'user_id' => $user->id,

            // Coordinator Details
            'stu_coordinator_name' => $request->stu_coordinator_name,

            'stu_coordinator_number' => $request->stu_coordinator_number,
        ]);

        // Record initial batch history for recording visibility tracking
        \App\Models\StudentBatchHistory::recordBatchChange(
            $student,
            null,
            $student->batch_id ? (int) $student->batch_id : null,
            true
        );

        // Auto-sync schedules for this student's batch immediately
        if ($request->filled('batch_id')) {
            try {
                app(\App\Services\ClassScheduleService::class)->syncBatch($request->batch_id);
            } catch (\Throwable $e) {
                \Log::warning("Failed to auto-sync schedules for student batch #{$request->batch_id}: " . $e->getMessage());
            }
        }

        // Auto-enroll active student in automated Fees Management
        try {
            app(\App\Services\FeeAutomationService::class)->syncActiveStudents((int) $student->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-sync fee row for student #{$student->id}: " . $e->getMessage());
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully 🎉');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $batches = Batch::all();
        return view('admin.student.edit', compact('student', 'batches'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'email' => 'required|email|unique:students,email,' . $id . '|unique:users,email,' . $student->user_id,
            'address' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'date_of_joining' => 'nullable|date',
            'phone_no' => 'required|numeric',
            'batch_id' => 'nullable|exists:batches,id',
            'password' => 'nullable|min:6|confirmed',
            'stu_coordinator_name' => 'nullable|string|max:255',
            'stu_coordinator_number' => 'nullable|string|max:20',
            'allow_past_recordings' => 'nullable',
            'allowed_recording_ids' => 'nullable',
        ]);

        $oldBatchId = $student->batch_id ? (int) $student->batch_id : null;
        $newBatchId = $request->filled('batch_id') ? (int) $request->batch_id : null;
        $oldJoiningDate = $student->date_of_joining;

        $allowedRecordings = $request->input('allowed_recording_ids', []);
        if (is_string($allowedRecordings)) {
            $allowedRecordings = json_decode($allowedRecordings, true) ?? [];
        }
        $allowedRecordings = array_values(array_filter(array_map('intval', (array)$allowedRecordings)));

        // Preserve previously marked recordings from old batches when student's batch is changed
        $existingAllowedIds = $student->getNormalizedAllowedRecordingIds();
        if (!empty($existingAllowedIds) && $newBatchId) {
            $oldBatchAllowedIds = Schedule::whereIn('id', $existingAllowedIds)
                ->where('batch_id', '!=', $newBatchId)
                ->pluck('id')
                ->map(fn ($v) => (int) $v)
                ->toArray();

            $allowedRecordings = array_values(array_unique(array_merge($oldBatchAllowedIds, $allowedRecordings)));
        }

        // Update Student
        $student->update([

            'name' => $request->name,

            'parent_name' => $request->parent_name,

            'dob' => $request->dob,
            
            'level' => $request->level,
            
            'date_of_joining' => $request->date_of_joining ?: null,

            'email' => $request->email,

            'address' => $request->address,

            'phone_no' => $request->phone_no,

            'batch_id' => $request->filled('batch_id') ? $request->batch_id : null,

            'allow_past_recordings' => $request->has('allow_past_recordings') ? 1 : 0,

            'allowed_recording_ids' => $allowedRecordings,

            // Coordinator Details
            'stu_coordinator_name' => $request->stu_coordinator_name,

            'stu_coordinator_number' => $request->stu_coordinator_number,

            // Password
            'password' => $request->filled('password')
                ? Hash::make($request->password)
                : $student->password,
        ]);

        // Record batch history change (closes old batch window at current time, opens new batch window from current time)
        \App\Models\StudentBatchHistory::recordBatchChange(
            $student,
            $oldBatchId,
            $newBatchId,
            false,
            $oldJoiningDate
        );

        // Update Linked User
        if ($student->user_id) {

            $user = User::find($student->user_id);

            if ($user) {

                $user->update([

                    'name' => $request->name,

                    'email' => $request->email,

                    'password' => $request->filled('password')
                        ? Hash::make($request->password)
                        : $user->password,
                ]);
            }
        }

        // Auto-sync schedules for this student's batch if updated
        if ($student->batch_id) {
            try {
                app(\App\Services\ClassScheduleService::class)->syncBatch($student->batch_id);
            } catch (\Throwable $e) {
                \Log::warning("Failed to auto-sync schedules for student batch #{$student->batch_id}: " . $e->getMessage());
            }
        }

        // Keep student's automated Fee row synced with their batch & active status
        try {
            app(\App\Services\FeeAutomationService::class)->syncActiveStudents((int) $student->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-sync fee row for student #{$student->id}: " . $e->getMessage());
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully ✅');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.student.show', compact('student'));
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // delete user first
        if ($student->user_id) {
            User::where('id', $student->user_id)->delete();
        }

        // delete student
        $student->delete();

        return back()->with('success', 'Student deleted 🗑️');
    }



    //     public function indexStudentEnquiryAdmin(Request $request){
    //         $enquiries = Enquiry::orderBy('id','desc')->get();
    //       return view('admin.student.enquiry',compact('enquiries'));
    // }
    public function indexStudentEnquiryAdmin(Request $request)
    {
        $query = Enquiry::leftJoin('students', 'enquiries.email', '=', 'students.email')
            ->leftJoin('users', 'students.user_id', '=', 'users.id')
            ->select('enquiries.*')
            ->orderBy('enquiries.id', 'desc');

        // Admin
        if (Auth::user()->user_type == 'admin') {

            $enquiries = $query->get();
        }

        // Student - only his own enquiry
        elseif (Auth::user()->user_type == 'student') {

            $enquiries = $query
                ->where('students.user_id', Auth::id())
                ->get();
        }

        // Staff
        else {

            $roleId = Auth::user()->staffDetail->role_id;

            $permission = Permission::where('role_id', $roleId)->first();

            // View all
            if ($permission && $permission->enquiry_view_all == 1) {

                $enquiries = $query->get();
            }

            // View only enquiries of students added by this staff
            elseif ($permission && $permission->enquiry_view == 1) {

                $enquiries = $query
                    ->where('students.auth_id', Auth::id())
                    ->get();
            }

            // No permission
            else {

                $enquiries = collect();
            }
        }

        return view('admin.student.enquiry', compact('enquiries'));
    }

    public function storeStudentEnquiry(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'parent_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email'       => 'required|email|max:255',
            'address'     => 'nullable|string|max:255',
            'city'        => 'nullable|string|max:255',
            'phone_no'    => 'required|numeric|digits_between:7,15',
            'message'     => 'nullable|string|max:100',
        ], [
            'message.max' => 'The message may not be greater than 100 characters.',
        ]);

        $parentName = $request->parent_name ?? ($request->father_name ?? '');
        $address = $request->address ?? ($request->city ?? '');

        if (empty($parentName)) {
            return back()->withErrors(['parent_name' => 'The parents name field is required.'])->withInput();
        }

        Enquiry::create([
            'name'        => $request->name,
            'parent_name' => $parentName,
            'email'       => $request->email,
            'address'     => $address,
            'phone_no'    => $request->phone_no,
            'message'     => $request->message ? mb_substr($request->message, 0, 100) : null,
        ]);

        return back()->with('success', 'Your enquiry has been submitted successfully!');
    }


    public function destroyStudentEnquiry($id)
    {
        Enquiry::findOrFail($id)->delete();
        return back()->with('success', 'Student Enquiry deleted 🗑️');
    }

    // schedule classes
    public function indexScheduleClass()
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student || !$student->batch_id) {
            $schedules = collect();
            return view('admin.student.student-dashboard.schedule-class', compact('schedules'));
        }

        $today = date('Y-m-d');

        $query = DB::table('schedules')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->select(
                'schedules.id',
                'schedules.batch_id',
                'schedules.schedule_date',
                'schedules.schedule_time',
                'schedules.zoom_start_url',
                'schedules.zoom_join_url',
                'schedules.status',
                DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name'),
                DB::raw('COALESCE(batches.batch_name, schedules.batch_name) as batch_name'),
                'schedules.is_started'
            )
            // ✅ Only today's classes
            ->whereDate('schedules.schedule_date', $today)
            // Show pending, cancelled_by_coach, cancelled_by_student classes — all visible
            ->whereIn('schedules.status', ['pending', 'cancelled_by_coach', 'cancelled_by_student', 'admin_cancelled']);

        // ✅ Filter for current assigned batch starting from when the current batch was assigned
        $student->applyCurrentBatchWindowFilter($query, 'schedules', 'schedule_date', 'schedule_time');

        $schedules = $query->orderBy('schedules.schedule_date', 'asc')
                           ->orderBy('schedules.schedule_time', 'asc')
                           ->get();

        return view('admin.student.student-dashboard.schedule-class', compact('schedules'));
    }

    public function scheduleStatus($id)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $schedule = Schedule::where('id', $id)
            ->where('batch_id', $student->batch_id)
            ->firstOrFail();

        return response()->json([
            'is_started' => (bool) $schedule->is_started,
            'zoom_join_url' => $schedule->zoom_join_url,
            'join_url' => $schedule->zoom_join_url ? route('student.schedule.join', $schedule->id) : null,
            'status' => $schedule->status,
        ]);
    }

    public function joinClass($id)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $schedule = Schedule::where('id', $id)
            ->where('batch_id', $student->batch_id)
            ->firstOrFail();

        if (in_array($schedule->status, ['cancelled_by_coach', 'cancelled_by_student', 'admin_cancelled'])) {
            return redirect()->route('student.scheduleClass')->with('error', 'This class has been cancelled.');
        }

        if (empty($schedule->zoom_join_url)) {
            return redirect()->route('student.scheduleClass')->with('error', 'Meeting link is not available yet.');
        }

        $classStart = Carbon::parse($schedule->schedule_date . ' ' . $schedule->schedule_time);
        if (!$schedule->is_started && now()->lt($classStart->copy()->subMinutes(2))) {
            return redirect()->route('student.scheduleClass')->with('error', 'Class has not started yet.');
        }

        $this->markStudentPortalJoinAttendance($schedule, $student);

        return redirect()->away($this->buildStudentZoomJoinUrl($schedule->zoom_join_url, $student));
    }

    private function markStudentPortalJoinAttendance(Schedule $schedule, Student $student): void
    {
        if (!Schema::hasTable('attendances')) {
            return;
        }

        $existing = Attendance::where('schedule_id', $schedule->id)
            ->where('student_id', $student->id)
            ->first();

        $attributes = ['is_present' => true];

        if (Schema::hasColumn('attendances', 'matched_by')) {
            $attributes['matched_by'] = ($existing && !empty($existing->matched_by) && $existing->matched_by !== 'portal_join')
                ? $existing->matched_by
                : 'portal_join';
        }

        if (Schema::hasColumn('attendances', 'join_time')) {
            $attributes['join_time'] = $existing?->join_time ?? now();
        }

        Attendance::updateOrCreate(
            [
                'schedule_id' => $schedule->id,
                'student_id'  => $student->id,
            ],
            $attributes
        );

        if (Schema::hasTable('attendance_alerts')) {
            DB::table('attendance_alerts')
                ->where('student_id', $student->id)
                ->update(['is_read' => true]);
        }
    }

    private function buildStudentZoomJoinUrl(string $zoomJoinUrl, Student $student): string
    {
        $studentCode = trim((string) ($student->student_id ?? ''));
        $studentName = trim((string) ($student->name ?? ''));

        if ($studentCode !== '' && $studentName !== '') {
            $displayName = "{$studentCode} - {$studentName}";
        } elseif ($studentCode !== '') {
            $displayName = $studentCode;
        } else {
            $displayName = $studentName;
        }

        if ($displayName === '') {
            return $zoomJoinUrl;
        }

        $parts = parse_url($zoomJoinUrl);
        if ($parts === false || empty($parts['host'])) {
            return $zoomJoinUrl;
        }

        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        $query['uname'] = $displayName;

        $scheme = isset($parts['scheme']) ? $parts['scheme'] . '://' : '';
        $user = $parts['user'] ?? '';
        $pass = isset($parts['pass']) ? ':' . $parts['pass'] : '';
        $auth = ($user !== '' || $pass !== '') ? "{$user}{$pass}@" : '';
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = $parts['path'] ?? '';
        $queryString = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return "{$scheme}{$auth}{$parts['host']}{$port}{$path}?{$queryString}{$fragment}";
    }
    //cancel a scheduled class

    public function cancelClass($id)
    {
        if (auth()->user()->user_type !== 'admin') {
            return back()->with('error', 'Only Admin is permitted to cancel classes.');
        }

        $schedule = \App\Models\Schedule::findOrFail($id);

        // Sirf pending class hi cancel ho sakti hai
        if ($schedule->status != 'pending') {
            return back()->with('error', 'Only pending classes can be cancelled.');
        }

        // Started class ko cancel nahi kar sakte
        if ($schedule->is_started) {
            return back()->with('error', 'Started classes cannot be cancelled.');
        }

        $schedule->status = 'admin_cancelled';
        $schedule->cancelled_by_user_id = auth()->id();
        $schedule->cancelled_by_user_type = 'admin';
        $schedule->save();

        return back()->with('success', 'Class cancelled successfully.');
    }


    public function completeScheduleClass()
    {
        $getStudentBatch = Student::where('user_id', Auth::user()->id)->first();
        if (!$getStudentBatch) {
            abort(403, 'Student record not found.');
        }

        $selectColumns = [
            'schedules.id',
            'schedules.schedule_date',
            'schedules.schedule_time',
            'schedules.status',
            'schedules.zoom_recording_url',
            'schedules.zoom_recording_password',
            'schedules.zoom_recording_uploaded_at',
            DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name'),
            DB::raw('COALESCE(batches.batch_name, schedules.batch_name) as batch_name'),
        ];

        if (\App\Models\Schedule::hasManualRecordingPasswordColumn()) {
            $selectColumns[] = 'schedules.is_manual_recording_password';
        }

        $query = DB::table('schedules')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->select($selectColumns);

        // Apply combined recording access rules:
        // 1. Explicitly marked old recordings (allowed_recording_ids) from old or current batches
        // 2. Old batch completed classes from student's joining date until the batch was changed
        // 3. Current batch completed classes from the time the batch was assigned onwards
        $getStudentBatch->applyAccessibleRecordingsFilter($query, false);

        $schedules = $query->orderBy('schedules.schedule_date', 'desc')
                           ->orderBy('schedules.id', 'desc')
                           ->get();

        $studentStatus = $getStudentBatch->status ?? 'active';
        return view('admin.student.student-dashboard.completed-class', compact('schedules', 'studentStatus'));
    }

    public function requestRecording()
    {
        $student = Student::where('user_id', Auth::id())->first();

        $query = \DB::table('request_recordings')
            ->join('schedules', 'request_recordings.schedule_id', '=', 'schedules.id')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->select(
                'request_recordings.*',
                DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name'),
                'schedules.schedule_date',
                'schedules.schedule_time'
            )
            ->where('request_recordings.user_id', Auth::id());

        // HOLD / INACTIVE logic
        if ($student && in_array($student->status, ['hold', 'inactive'])) {
            $statusDate = \App\Models\StudentStatusHistory::where('student_id', $student->id)
                ->where('current_status', $student->status)
                ->latest('created_at')
                ->value('created_at');

            if ($statusDate) {
                $query->whereDate('schedules.schedule_date', '<=', $statusDate);
            }
        }

        $recordings = $query->orderBy('request_recordings.id', 'desc')->get();

        return view('admin.student.student-dashboard.request-recording', compact('recordings'));
    }

    // Show form to request recording
    public function createRequestRecording()
    {
        $student = Student::where('user_id', Auth::id())->first();
        if (!$student) {
            abort(403, 'Student record not found.');
        }

        $query = \DB::table('schedules')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->select(
                'schedules.*',
                DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name')
            )
            ->where('schedules.status', 'completed')
            ->whereDate('schedules.schedule_date', '<=', now()->toDateString());

        $student->applyAccessibleRecordingsFilter($query, false);

        // HOLD / INACTIVE logic
        if (in_array($student->status, ['hold', 'inactive'])) {
            $statusDate = \App\Models\StudentStatusHistory::where('student_id', $student->id)
                ->where('current_status', $student->status)
                ->latest('created_at')
                ->value('created_at');

            if ($statusDate) {
                $query->whereDate('schedules.schedule_date', '<=', $statusDate);
            }
        }

        $schedules = $query->orderBy('schedules.schedule_date', 'desc')->get();

        return view('admin.student.student-dashboard.request-recording-create', compact('schedules'));
    }

    // Store new request
    public function storeRequestRecording(Request $request)
    {
        try {
            $request->validate([
                'schedule_id' => 'required|exists:schedules,id',
                'reason' => 'nullable|string|max:255',
            ]);

            RequestRecording::create([
                'user_id' => Auth::id(),
                'schedule_id' => $request->schedule_id,
                'status' => "pending",
                'reason' => $request->reason,
            ]);

            return redirect()
                ->route('student.recordings')
                ->with('success', 'Recording request submitted successfully ✅');
        } catch (\Exception $e) {
            // Print the error for debugging
            dd($e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,hold',
        ]);

        $student = Student::findOrFail($id);

        if ($student->status !== $request->status) {
            StudentStatusHistory::create([
                'student_id' => $student->id,
                'old_status' => $student->status ?? 'unknown',
                'current_status' => $request->status,
            ]);

            $student->status = $request->status;
            $student->save();
        }

        return back()->with('success', 'Student status updated to ' . ucfirst($request->status) . '!');
    }

    public function history($id)
    {
        $student = Student::with(['statusHistories' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return view('admin.student.history', compact('student'));
    }



    public function attendanceReport()
    {
        $query = Student::with([
            'batch',
            'attendances.schedule'
        ]);

        // Student Filter
        if (request()->filled('student_id')) {

            $query->where('id', request('student_id'));
        }

        // Month Filter
        if (request()->filled('month')) {

            $month = request('month');

            $query->whereHas('attendances.schedule', function ($q) use ($month) {

                $q->whereMonth('schedule_date', $month);
            });
        }

        // Year Filter
        if (request()->filled('year')) {

            $year = request('year');

            $query->whereHas('attendances.schedule', function ($q) use ($year) {

                $q->whereYear('schedule_date', $year);
            });
        }

        // All Students for dropdown
        $allStudents = Student::orderBy('name')
            ->get(['id', 'name']);

        // Filtered Students
        $students = $query
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        // Available Years
        $years = \App\Models\Schedule::selectRaw(
            'YEAR(schedule_date) as year'
        )
            ->whereNotNull('schedule_date')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view(
            'admin.student.attendance-report',
            compact('students', 'years', 'allStudents')
        );
    }

    public function cancelledClasses()
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            $cancelledSchedules = collect();
            return view('student.cancelled-class', compact('cancelledSchedules'));
        }

        $query = DB::table('schedules')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->leftJoin('users as cancelled_user', 'schedules.cancelled_by_user_id', '=', 'cancelled_user.id')
            ->select(
                'schedules.id',
                'schedules.batch_id',
                'schedules.schedule_date',
                'schedules.schedule_time',
                'schedules.zoom_start_url',
                'schedules.status',
                DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name'),
                DB::raw('COALESCE(batches.batch_name, schedules.batch_name) as batch_name'),
                'schedules.updated_at',
                'cancelled_user.name as cancelled_by_name'
            )
            ->whereIn('schedules.status', [
                'cancelled_by_student',
                'cancelled_by_coach'
            ]);

        $student->applyBatchHistoryWindowFilter($query, 'schedules', 'schedule_date', 'schedule_time');

        $cancelledSchedules = $query
            ->orderByDesc('schedules.id')
            ->get();

        return view('student.cancelled-class', compact('cancelledSchedules'));
    }
    public function myAttendance()
    {
        $student = \App\Models\Student::with(['batch', 'attendances.schedule'])
            ->where('user_id', auth()->id())
            ->first();
            
        return view('student.attendance', compact('student'));
    }

    public function studentStudyMaterial()
    {
        $student = \App\Models\Student::with('batch')->where('user_id', \Illuminate\Support\Facades\Auth::id())->first();
        if (!$student || !$student->batch) {
            abort(404, 'No batch assigned');
        }

        $level = $student->level ?? ($student->batch->level ?? 'Beginner');
        
        // Fetch study materials for the student's level or unlocked for this batch
        $studyMaterials = \App\Models\StudyMaterial::with('batches')
            ->where(function ($query) use ($level, $student) {
                $query->where('level', $level)
                      ->orWhereHas('batches', function ($q) use ($student) {
                          $q->where('batches.id', $student->batch_id);
                      });
            })
            ->orderBy('topic')
            ->get();
        
        // Fetch unlocked topics (topics assigned as homework to this batch)
        $homeworkUnlockedTopics = \App\Models\Assignment::where('batch_id', $student->batch_id)
            ->pluck('assignment_name')
            ->map(function ($name) {
                return trim(str_replace('Homework: ', '', str_replace('Homework:', '', $name)));
            })
            ->toArray();

        return view('admin.student.student-dashboard.study-material', compact('studyMaterials', 'student', 'homeworkUnlockedTopics'));
    }

    public function getCalendarEvents()
    {
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            return response()->json([]);
        }

        $query = Schedule::leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->select(
                'schedules.id',
                'schedules.schedule_date',
                'schedules.schedule_time',
                'schedules.status',
                DB::raw('COALESCE(coach_classes.class_name, schedules.class_name) as class_name'),
                DB::raw('COALESCE(batches.batch_name, schedules.batch_name) as batch_name')
            );

        // Filter for current batch starting from when the current batch was assigned
        $student->applyCurrentBatchWindowFilter($query, 'schedules', 'schedule_date', 'schedule_time');

        $schedules = $query->get();

        // Fetch student's attendance records
        $attendances = \App\Models\Attendance::where('student_id', $student->id)
            ->pluck('is_present', 'schedule_id')
            ->toArray();

        $events = [];

        foreach ($schedules as $schedule) {
            $startDateTime = $schedule->schedule_date . 'T' . \Carbon\Carbon::parse($schedule->schedule_time)->format('H:i:s');
            $endDateTime = \Carbon\Carbon::parse($startDateTime)->addHours(1)->format('Y-m-d\TH:i:s');
            
            $title = $schedule->class_name ?? 'Class';
            $color = '#17a2b8'; // Default Blue (Upcoming)
            $statusLabel = 'Upcoming / Pending';

            if ($schedule->status == 'pending') {
                $color = '#d97706'; // Amber for Upcoming (high contrast with white text)
                $title = '⏳ ' . $title;
                $statusLabel = 'Upcoming / Pending';
            } elseif (in_array($schedule->status, ['cancelled_by_coach', 'cancelled_by_student', 'admin_cancelled'])) {
                $color = '#6c757d'; // Grey for Cancelled
                $title = '❌ ' . $title . ' (Cancelled)';
                $statusLabel = 'Cancelled';
            } elseif ($schedule->status == 'completed') {
                // Check attendance
                if (isset($attendances[$schedule->id]) && $attendances[$schedule->id] == 1) {
                    $color = '#28a745'; // Green for Attended
                    $title = '✅ ' . $title;
                    $statusLabel = 'Attended';
                } else {
                    $color = '#dc3545'; // Red for Absent
                    $title = '🚨 ' . $title . ' (Absent)';
                    $statusLabel = 'Absent';
                }
            }

            $events[] = [
                'id' => $schedule->id,
                'title' => $title,
                'start' => $startDateTime,
                'end' => $endDateTime,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff',
                'allDay' => false,
                'extendedProps' => [
                    'class_name' => $schedule->class_name ?? 'Class',
                    'batch_name' => $schedule->batch_name ?? '—',
                    'date_formatted' => \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y'),
                    'time_formatted' => \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A'),
                    'status_label' => $statusLabel,
                    'status_color' => $color,
                ],
            ];
        }

        return response()->json($events);
    }

    public function testLinks()
    {
        $student = Student::where('user_id', auth()->id())->first();

        // Get student's batch level
        $batch = \App\Models\Batch::find($student->batch_id);
        $level = $batch ? $batch->level : 'Beginner'; // Default to beginner if no batch

        // Fetch test links for this level
        $testLinks = \App\Models\TestLink::where('level', $level)->orderBy('created_at', 'desc')->get();

        return view('admin.student.student-dashboard.test-links', compact('testLinks', 'level'));
    }
}

