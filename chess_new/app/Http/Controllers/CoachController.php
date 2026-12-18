<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coach;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Batch;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\CoachBatchHistory;
use App\Models\Coordinator;
use Carbon\Carbon;
use App\Models\Syllabus;
use App\Models\PgnLibrary;
use Illuminate\Support\Facades\File;
use App\Models\TestLink;
use App\Models\Schedule;
use App\Models\Attendance;



class CoachController extends Controller
{
   
    private function handleBatchHistory($coachId, $newBatches = [], $removedBatches = [])
{
    // 🟢 ADD NEW HISTORY
    foreach ($newBatches as $batchId) {

        $exists = CoachBatchHistory::where('coach_id', $coachId)
            ->where('batch_id', $batchId)
            ->whereNull('removed_at')
            ->exists();

        if (!$exists) {
            CoachBatchHistory::create([
                'coach_id' => $coachId,
                'batch_id' => $batchId,
                'assigned_at' => now(),
            ]);
        }
    }

    // 🔴 REMOVE HISTORY
    foreach ($removedBatches as $batchId) {

        $record = CoachBatchHistory::where('coach_id', $coachId)
            ->where('batch_id', $batchId)
            ->whereNull('removed_at')
            ->latest()
            ->first();

        if ($record) {
            $assignedAt = Carbon::parse($record->assigned_at);
            $removedAt = now();

            $record->update([
                'removed_at' => $removedAt,
                'duration_days' => $assignedAt->diffInDays($removedAt),
            ]);
        }
    }
}
       public function profile()
    {
        $coachProfile = Coach::where('user_id',Auth::id())->first();
                return view('admin.coach.profile', compact('coachProfile'));
    }
    
    //     public function showAssignedBatch()
    // {
    //     $coach = DB::table('coaches')
    //     ->leftJoin('batches', 'coaches.batch_id', '=', 'batches.id')
    //     ->select(
    //         'batches.batch_name as batch_name',
    //         'coaches.updated_at as assign_datetime',
    //         'coaches.id'
    //     )
    //     ->where('coaches.user_id', Auth::id()) // assuming coach logged in
    //     ->first();
        
    //     return view('admin.coach.assign-batch', compact('coach'));
    // }

    
    // Show table
    // public function index()
    // {
    //     $coaches = Coach::all();
    //      $batches = Batch::all();
    //     return view('admin.coach.index', compact('coaches','batches'));
    // }
    


public function index()
{
    $user = Auth::user();

    if ($user->user_type == 'admin') {

        $coaches = Coach::latest()->get();
        $batches = Batch::latest()->get();

    } else {

        $permission = $user->staffDetail?->role?->permission;

        // Coaches
        if ($permission?->coach_view_all) {
            $coaches = Coach::latest()->get();
        } elseif ($permission?->coach_view) {
            $coaches = Coach::where('auth_id', $user->id)
                            ->latest()
                            ->get();
        } else {
            $coaches = collect();
        }

        // Batches
        if ($permission?->batch_view_all) {
            $batches = Batch::latest()->get();
        } elseif ($permission?->batch_view) {
            $batches = Batch::where('auth_id', $user->id)
                            ->latest()
                            ->get();
        } else {
            $batches = collect();
        }
    }

    return view(
        'admin.coach.index',
        compact('coaches', 'batches')
    );
}


    
 public function create()
{
    $batches = Batch::all();

    // Get Coach Coordinator
    $coachCoordinator = Coordinator::where('type', 'coach')->first();

    return view(
        'admin.coach.create',
        compact('batches', 'coachCoordinator')
    );
}
    
public function edit($id)
{
    // Load coach WITH its batches
    $coach = Coach::with(['batches', 'availabilities'])->findOrFail($id);

    // Get all batches
    $batches = Batch::all();

    return view('admin.coach.edit', compact('coach', 'batches'));
}



public function storeCoach(Request $request)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email|unique:coaches,email',
        'date_of_joining' => 'nullable|date',
        'experience' => 'nullable|numeric|min:0',
        'phone' => 'nullable|string|max:20',
        'cv' => 'nullable|mimes:pdf|max:2048',
        'charges' => 'nullable|numeric|min:0',
        'city_country' => 'nullable|string|max:255',
        'qualification' => 'nullable|string|max:255',
        'fide_id' => 'nullable|string|max:50',
        'coach_coordinator_name' => 'nullable|string|max:255',
        'coach_coordinator_phone' => 'nullable|string|max:20',
        'current_password' => 'nullable',
        'rating' => 'nullable|numeric|min:0',
        'password' => 'nullable|min:6|confirmed',
        'batches' => 'nullable|array',
        'batches.*' => 'nullable|exists:batches,id',
        'mutual_condition' => 'nullable|string',
    ]);

    // ✅ Handle CV upload
    $cvPath = null;
    if ($request->hasFile('cv')) {
        $cvFileName = time() . '_' . $request->file('cv')->getClientOriginalName();
        $request->file('cv')->move(public_path('coach_cv'), $cvFileName);
        $cvPath = 'coach_cv/' . $cvFileName;
    }

    // ✅ Create a new Coach record
    $coach = Coach::create([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->phone ?? '',
        'experience' => $request->filled('experience') ? $request->experience : 0,
        'charges' => $request->filled('charges') ? $request->charges : 0,
        'current_password' => $request->password,
        'city_country' => $request->city_country ?? '',
        'qualification' => $request->qualification ?? '',
        'fide_id' => $request->fide_id ?? '',
        'rating' => $request->filled('rating') ? $request->rating : 0,
        'coach_coordinator_name' => $request->coach_coordinator_name,
        'coach_coordinator_phone' => $request->coach_coordinator_phone,
        'mutual_condition' => $request->mutual_condition,
        'cv' => $cvPath,
        'status' => 'Approved', 
        'auth_id' => Auth::id(), 
        'date_of_joining' => $request->date_of_joining ?: null,
    ]);

    // ✅ Handle Multiple Batch Assignment
    $validBatches = array_values(array_filter($request->batches ?? [], fn($b) => !empty($b)));
    if (!empty($validBatches)) {
        $coach->batches()->sync($validBatches);

        $this->handleBatchHistory($coach->id, $validBatches, []);
    }

    // ✅ Create linked user account (optional)
    $password = $request->filled('password')
        ? $request->password
        : 'password123'; // default password

    $user = User::create([
        'name' => $coach->full_name,
        'email' => $coach->email,
        'user_type' => 'coach',
        'password' => Hash::make($password),
    ]);

    // Link user_id to coach
    $coach->user_id = $user->id;
    $coach->save();

    // Auto-sync schedules for all assigned batches with this new coach
    try {
        app(\App\Services\ClassScheduleService::class)->syncCoach($coach->id);
    } catch (\Throwable $e) {
        \Log::warning("Failed to sync schedules for new coach #{$coach->id}: " . $e->getMessage());
    }

    return redirect()->route('coach.index')->with('success', 'Coach created successfully!');
}

    // Update coach
// public function update(Request $request, $id)
// {
//     $coach = Coach::findOrFail($id);

//     $request->validate([
//         'full_name' => 'required|string|max:255',
//         'email' => 'required|email',
//         'phone' => 'required|string|max:20',
//         'experience' => 'required|numeric|min:0',
//         'charges' => 'required|numeric|min:0',
//         'city_country' => 'required|string|max:255',
//         'qualification' => 'required|string|max:255',
//         'fide_id' => 'required|string|max:50',
//         'coach_coordinator_name',
//         'coach_coordinator_phone',
//         'current_password' =>'nullable',
//         'rating' => 'required|numeric|min:0',
//         'cv' => 'nullable|mimes:pdf|max:2048',
//         'password' => 'nullable|min:6|confirmed',
//         'batches' => 'nullable|array', // ✅ new validation
//         'batches.*' => 'exists:batches,id',
//     ]);

//     // ✅ If new CV is uploaded
//     if ($request->hasFile('cv')) {
//         // Delete old CV if exists
//         if ($coach->cv && file_exists(public_path($coach->cv))) {
//             unlink(public_path($coach->cv));
//         }

//         // Save new CV
//         $cvFileName = time() . '_' . $request->file('cv')->getClientOriginalName();
//         $request->file('cv')->move(public_path('coach_cv'), $cvFileName);
//         $coach->cv = 'coach_cv/' . $cvFileName;
//     }

//     // ✅ Update main coach details
//     $coach->update([
//         'full_name' => $request->full_name,
//         'email' => $request->email,
//         'phone' => $request->phone,
//         'experience' => $request->experience,
//         'charges' => $request->charges,
//         'current_password' => $request->password,
//         'city_country' => $request->city_country,
//         'qualification' => $request->qualification,
//         'fide_id' => $request->fide_id,
//         'coach_coordinator_name' => $request->coach_coordinator_name,
//         'coach_coordinator_phone' => $request->coach_coordinator_phone,
//          'mutual_condition' => $request->mutual_condition,
//         'rating' => $request->rating,
//         'cv' => $coach->cv,
//     ]);

//     // ✅ Handle Multiple Batch Assignment
//     // if ($request->filled('batches')) {
//     //     $coach->batches()->sync($request->batches); // Assign or update batches
//     // } else {
//     //     $coach->batches()->detach(); // Remove all if none selected
//     // }

//      // ✅ Remove batches (from remove button)
// if ($request->filled('removed_batches')) {
//     $removeIds = explode(',', $request->removed_batches);
//     $coach->batches()->detach($removeIds);
// }

// // ✅ Add / update selected batches
// if ($request->filled('batches')) {
//     $coach->batches()->syncWithoutDetaching($request->batches);
// }
//     // ✅ If coach has user account, update password (if provided)
//     if ($coach->user_id && $request->filled('password')) {
//         $user = User::find($coach->user_id);
        
//         if ($user) {
//              $user->name  = $request->full_name;
//              $user->email  = $request->email;
//              $user->user_type  = 'coach';
//             $user->password = Hash::make($request->password);
//             $user->save();
//         }
//     }

//     return back()->with('success', 'Coach details updated successfully!');
// }


public function update(Request $request, $id)
{
    $coach = Coach::findOrFail($id);

    $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email',
        'date_of_joining' => 'nullable|date',
        'experience' => 'nullable|numeric|min:0',
        'phone' => 'nullable|string|max:20',
        'cv' => 'nullable|mimes:pdf|max:2048',
        'charges' => 'nullable|numeric|min:0',
        'city_country' => 'nullable|string|max:255',
        'qualification' => 'nullable|string|max:255',
        'fide_id' => 'nullable|string|max:50',
        'coach_coordinator_name' => 'nullable|string|max:255',
        'coach_coordinator_phone' => 'nullable|string|max:20',
        'current_password' => 'nullable',
        'rating' => 'nullable|numeric|min:0',
        'password' => 'nullable|min:6|confirmed',
        'batches' => 'nullable|array',
        'batches.*' => 'nullable|exists:batches,id',
        'mutual_condition' => 'nullable|string',
    ]);

    // ✅ Upload CV
    if ($request->hasFile('cv')) {
        if ($coach->cv && file_exists(public_path($coach->cv))) {
            unlink(public_path($coach->cv));
        }

        $cvFileName = time() . '_' . $request->file('cv')->getClientOriginalName();
        $request->file('cv')->move(public_path('coach_cv'), $cvFileName);
        $coach->cv = 'coach_cv/' . $cvFileName;
    }

    // ✅ Update Coach
    $coach->update([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->phone ?? '',
        'experience' => $request->filled('experience') ? $request->experience : 0,
        'charges' => $request->filled('charges') ? $request->charges : 0,
        'current_password' => $request->password,
        'city_country' => $request->city_country ?? '',
        'qualification' => $request->qualification ?? '',
        'fide_id' => $request->fide_id ?? '',
        'coach_coordinator_name' => $request->coach_coordinator_name,
        'coach_coordinator_phone' => $request->coach_coordinator_phone,
        'mutual_condition' => $request->mutual_condition,
        'rating' => $request->filled('rating') ? $request->rating : 0,
        'cv' => $coach->cv,
        'date_of_joining' => $request->date_of_joining ?: null,
    ]);

    // ===========================
    // ✅ BATCH HISTORY LOGIC
    // ===========================

    $currentBatches = $coach->batches->pluck('id')->toArray();
    $newBatches = array_values(array_filter($request->batches ?? [], fn($b) => !empty($b)));

    // Find added and removed batches
    $addedBatches = array_diff($newBatches, $currentBatches);
    $removedBatches = array_diff($currentBatches, $newBatches);

    // 🔁 Sync batches (final state)
    $coach->batches()->sync($newBatches);

    // 🟢 Handle Added Batches
    foreach ($addedBatches as $batchId) {

        $exists = CoachBatchHistory::where('coach_id', $coach->id)
            ->where('batch_id', $batchId)
            ->whereNull('removed_at')
            ->exists();

        if (!$exists) {
            CoachBatchHistory::create([
                'coach_id' => $coach->id,
                'batch_id' => $batchId,
                'assigned_at' => now(),
            ]);
        }
    }

    // 🔴 Handle Removed Batches
    foreach ($removedBatches as $batchId) {

        $record = CoachBatchHistory::where('coach_id', $coach->id)
            ->where('batch_id', $batchId)
            ->whereNull('removed_at')
            ->latest()
            ->first();

        if ($record) {
            $assignedAt = Carbon::parse($record->assigned_at);
            $removedAt = now();

            $record->update([
                'removed_at' => $removedAt,
                'duration_days' => $assignedAt->diffInDays($removedAt),
            ]);
        }
    }

    // ===========================
    // ✅ USER UPDATE
    // ===========================

    if ($coach->user_id && $request->filled('password')) {
        $user = User::find($coach->user_id);

        if ($user) {
            $user->name = $request->full_name;
            $user->email = $request->email;
            $user->user_type = 'coach';
            $user->password = Hash::make($request->password);
            $user->save();
        }
    }

    // Auto-sync schedules for coach's batches and any removed batches
    try {
        $scheduleService = app(\App\Services\ClassScheduleService::class);
        $scheduleService->syncCoach($coach->id);
        foreach ($removedBatches as $remBatchId) {
            $scheduleService->syncBatch($remBatchId);
        }
    } catch (\Throwable $e) {
        \Log::warning("Failed to auto-sync schedules for updated coach #{$coach->id}: " . $e->getMessage());
    }

    return back()->with('success', 'Coach details updated successfully!');
}

    // Delete coach
 public function destroy($id)
{
    $coach = Coach::findOrFail($id);

    // delete user first
    if ($coach->user_id) {
        User::where('id', $coach->user_id)->delete();
    }

    // delete coach record
    $coach->delete();

    return back()->with('success', 'Coach & user deleted successfully.');
}

public function toggleActive($id)
{
    $coach = Coach::findOrFail($id);

    $coach->is_active = $coach->is_active ? 0 : 1;
    $coach->save();

    return response()->json([
        'success' => true,
        'is_active' => $coach->is_active
    ]);
}
    // Approve / Disapprove
  public function updateStatus(Request $request, $id)
{
    $coach = Coach::findOrFail($id);
    $status = $request->status;

    $coach->status = $status;

    // ✅ Handle multiple batches
    if ($status === 'Approved' && $request->batch_ids && is_array($request->batch_ids)) {
        // Sync the selected batches
        $coach->batches()->sync($request->batch_ids);
    } else {
        // Clear batches if status is not Approved
        $coach->batches()->detach();
    }

    // ✅ Create login account if approved and no user exists
    if ($status === 'Approved' && !$coach->user_id) {
        $user = User::create([
            'name' => $coach->full_name,
            'email' => $coach->email,
            'user_type' => 'coach',
            'password' => Hash::make('password123'), // default password
        ]);

        $coach->user_id = $user->id;
    }

    $coach->save();

    // Auto-sync schedules for this coach and assigned batches
    try {
        app(\App\Services\ClassScheduleService::class)->syncCoach($coach->id);
    } catch (\Throwable $e) {
        \Log::warning("Failed to auto-sync schedules for coach status change #{$coach->id}: " . $e->getMessage());
    }

    return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
}


    // Handle form submission
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'experience' => 'required|numeric|min:0',
            'charges' => 'required|numeric|min:0',
            'city_country' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'fide_id' => 'required|string|max:50',
            'rating' => 'required|numeric|min:0',
            'cv' => 'required|mimes:pdf|max:2048',
        ]);

        // ✅ Store file in public folder (not storage)
        $cvFileName = time() . '_' . $request->file('cv')->getClientOriginalName();
        $request->file('cv')->move(public_path('coach_cv'), $cvFileName);

        // ✅ Save data
        Coach::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'experience' => $request->experience,
            'charges' => $request->charges,
            'city_country' => $request->city_country,
            'qualification' => $request->qualification,
            'fide_id' => $request->fide_id,
            'rating' => $request->rating,
            'cv' => 'coach_cv/' . $cvFileName,
        ]);

        return back()->with('success', 'Your coach application has been submitted successfully!');
    }
    
    //      public function show($id)
    // {
    //     $coachProfile = Coach::where('id',$id)->first();
    //             return view('admin.coach.show', compact('coachProfile'));
    // }

    // syllbus 
public function syllabus()
{
    $syllabuses = Syllabus::orderBy('level')->get();

    return view('coach.syllabus', compact('syllabuses'));
}

public function show($id)
{
    $coachProfile = Coach::with([
        'batches',
        'batchHistory.batch',
        'classes',
        'schedules'
    ])->findOrFail($id);

    // 📊 TOTALS
    $totalClasses = $coachProfile->classes->count();

    $totalSchedules = $coachProfile->schedules->count();

    $completedSchedules = $coachProfile->schedules
        ->where('status', 'completed')
        ->count();

    $pendingSchedules = $coachProfile->schedules
        ->where('status', 'pending')
        ->count();

    // 📈 PROGRESS %
    $progress = $totalSchedules > 0 
        ? round(($completedSchedules / $totalSchedules) * 100) 
        : 0;

    // 📅 UPCOMING (future classes)
    $upcomingSchedules = $coachProfile->schedules
        ->where('status', 'pending')
        ->where('schedule_date', '>=', Carbon::today())
        ->sortBy('schedule_date');

    return view('admin.coach.show', compact(
        'coachProfile',
        'totalClasses',
        'totalSchedules',
        'completedSchedules',
        'pendingSchedules',
        'progress',
        'upcomingSchedules'
    ));
}
    public function createAssignedBatch()
{
    $students = Student::all();
    $batches = Batch::all();

    return view('admin.coach.assign-batch-student', compact('students', 'batches'));
}
   
public function showAssignedBatch()
{

    
   $assignedBatches = DB::table('coaches')
    ->leftJoin('coach_batches', 'coaches.id', '=', 'coach_batches.coach_id')
    ->leftJoin('batches', 'coach_batches.batch_id', '=', 'batches.id')
    ->select(
        'coaches.*',
        'batches.batch_name as assigned_batch',
        'batches.id as assigned_batch_id',
    )
    ->where('coaches.user_id',Auth::id())
    ->orderBy('coaches.id', 'DESC')
    ->get();

    return view('admin.coach.assign-batch', compact('assignedBatches'));
}
    
    public function assignBatchToStudent(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'batch_id' => 'required|exists:batches,id',
    ]);

    $student = Student::find($request->student_id);
    $oldBatchId = $student->batch_id ? (int) $student->batch_id : null;
    $newBatchId = (int) $request->batch_id;

    $student->batch_id = $newBatchId;
    $student->save();

    \App\Models\StudentBatchHistory::recordBatchChange(
        $student,
        $oldBatchId,
        $newBatchId,
        false,
        $student->date_of_joining
    );

    // Auto-sync schedules for this batch so student has immediate upcoming classes
    try {
        app(\App\Services\ClassScheduleService::class)->syncBatch($student->batch_id);
    } catch (\Throwable $e) {
        \Log::warning("Failed to auto-sync schedules for batch #{$student->batch_id}: " . $e->getMessage());
    }

    return redirect()->back()->with('success', 'Batch assigned successfully!');
}

public function unassignBatch($id)
{
    $student = Student::find($id);
    if ($student) {
        $oldBatchId = $student->batch_id ? (int) $student->batch_id : null;
        $student->batch_id = null;
        $student->save();

        \App\Models\StudentBatchHistory::recordBatchChange(
            $student,
            $oldBatchId,
            null,
            false,
            $student->date_of_joining
        );
    }

    return redirect()->back()->with('success', 'Batch unassigned successfully.');
}

public function viewBatchStudents($coachId, $batchId)
{
    $students = Student::where('batch_id',$batchId)->where('status','active')->get();

    return view('admin.coach.batch-students', [
        'coachId' => $coachId,
        'students' => $students
    ]);
}


public function pgnLibrary()
{
    $libraries = PgnLibrary::orderBy('level')->get();

    foreach ($libraries as $library) {

        $fileList = [];

        $folder = public_path($library->folder_path);

        if (File::exists($folder)) {

            // Subfolders ke andar ki files bhi read karega
            $files = File::allFiles($folder);

            foreach ($files as $file) {

                if (strtolower($file->getExtension()) == 'pgn') {

                    $fileList[] = [
                        'name' => $file->getFilename(),
                        'path' => asset(
                            str_replace(
                                public_path() . DIRECTORY_SEPARATOR,
                                '',
                                $file->getRealPath()
                            )
                        ),
                    ];

                }
            }
        }

        $library->setAttribute('files', $fileList);
    }
       $libraries = $libraries->filter(function ($library) {
    return count($library->files) > 0;
});
    return view('coach.pgn-library', compact('libraries'));
}


public function testLinks()
{
    $testLinks = TestLink::orderBy('level')->get();

    return view('coach.test-links', compact('testLinks'));
}

// Test links are now uploaded by admin. Coach only views them.

public function attendance($id)
{
    $schedule = Schedule::findOrFail($id);

    $students = Student::where('batch_id', $schedule->batch_id)
        ->where('status', 'active')
        ->get();

    $attendances = Attendance::where('schedule_id', $schedule->id)
        ->get()
        ->keyBy('student_id');

    return view(
        'admin.coach.attendance',
        compact('schedule', 'students', 'attendances')
    );
}

public function saveAttendance(Request $request, $id)
{
    if (auth()->check() && strtolower(auth()->user()->user_type) === 'coach') {
        return redirect()
            ->route('coach.completeClass')
            ->with('error', 'Coaches are not permitted to change attendance.');
    }

    $schedule = Schedule::findOrFail($id);

    $presentStudents = $request->students ?? [];

    $students = Student::where('batch_id', $schedule->batch_id)
        ->where('status', 'active')
        ->get();

        foreach ($students as $student) {
            $isPresent = in_array($student->id, $presentStudents);

            Attendance::updateOrCreate(
                [
                    'schedule_id' => $schedule->id,
                    'student_id' => $student->id,
                ],
                [
                    'is_present' => $isPresent,
                ]
            );

            // If coach marked student present, resolve any unread absent alerts
            if ($isPresent) {
                \DB::table('attendance_alerts')
                    ->where('student_id', $student->id)
                    ->update(['is_read' => true]);
            }
        }

        $schedule->status = 'completed';
        $schedule->save();

    return redirect()
        ->route('coach.completeClass')
        ->with('success', 'Attendance saved successfully.');
}
    public function batchAttendance()
    {
        $coachId = auth()->id();
        
        // Find coach batches
        $coachBatches = \DB::table('coach_batches')
            ->join('coaches', 'coach_batches.coach_id', '=', 'coaches.id')
            ->where('coaches.user_id', $coachId)
            ->pluck('coach_batches.batch_id');

        $students = \App\Models\Student::with(['batch', 'attendances.schedule'])
            ->whereIn('batch_id', $coachBatches)
            ->get();
            
        return view('coach.attendance', compact('students'));
    }
}
