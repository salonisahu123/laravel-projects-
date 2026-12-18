<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CoachClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Models\Permission;
use App\Models\Schedule;
use App\Models\Batch;
use Carbon\Carbon;
use App\Services\ZoomService;

class ClassController extends Controller
{
    // public function index() {
    //     $classes = CoachClass::orderBy('id','desc')
    //                 ->where('user_id',auth::id())->get();
    //     return view('admin.coach-classes.index', compact('classes'));
    // } 
    public function deleteCompletedClass($id)
    {
        $deleted = \DB::table('schedules')->where('id', $id)->delete();

        if ($deleted) {
            return back()->with('success', 'Completed class deleted successfully.');
        }

        return back()->with('error', 'Something went wrong, record not deleted.');
    }



    // public function showAllCompletedClassForAdmin(Request $request)
    // {
    //     $query = \DB::table('schedules')
    //         ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
    //         ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
    //         ->leftJoin('users', 'schedules.user_id', '=', 'users.id')
    //         ->where('schedules.status', 'completed')
    //         ->select(
    //             'schedules.id',
    //             'schedules.class_name',
    //             'schedules.batch_name',
    //             'schedules.schedule_date',
    //             'schedules.schedule_time',
    //             'schedules.status',
    //             'schedules.created_at',
    //             'schedules.updated_at',
    //             'users.name'
    //         );

    //     // ✅ Apply month filter if selected
    //     if ($request->month) {
    //         [$year, $month] = explode('-', $request->month);

    //         $query->whereYear('schedules.schedule_date', $year)
    //               ->whereMonth('schedules.schedule_date', $month);
    //     }

    //     $completedSchedules = $query
    //         ->orderBy('schedules.schedule_date', 'desc')
    //         ->get();

    //     return view('admin.all-complete-class', compact('completedSchedules'));
    // }

    public function assignCoachToSchedule(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        
        if ($request->action === 'cancel_class') {
            $schedule->status = 'admin_cancelled';
            $schedule->save();
            return back()->with('success', 'Class has been cancelled successfully.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $coachChanged = ((int) $schedule->user_id !== (int) $request->user_id);
        $schedule->user_id = $request->user_id;

        if ($coachChanged && !$schedule->is_started && $schedule->status !== 'completed') {
            $zoomData = app(\App\Services\ClassScheduleService::class)
                ->recreateZoomMeetingForCoach($schedule, (int) $request->user_id);
            $schedule->zoom_meeting_id = $zoomData['zoom_meeting_id'];
            $schedule->zoom_join_url   = $zoomData['zoom_join_url'];
            $schedule->zoom_start_url  = $zoomData['zoom_start_url'];
        }

        $schedule->save();

        if ($schedule->class_id) {
            \App\Models\CoachClass::where('id', $schedule->class_id)
                ->update(['user_id' => $request->user_id]);
        }

        return back()->with('success', 'Substitute coach assigned successfully.');
    }

    /**
     * Check whether the given coach user is assigned (primary, standby, or class owner) to this schedule.
     */
    private function canCoachManageSchedule(Schedule $schedule, int $userId): bool
    {
        return (int) $schedule->user_id === $userId
            || (int) $schedule->standby_coach_id === $userId;
    }

    /**
     * Save an uploaded video recording file into public/assets/recordings and return its relative URL.
     */
    private function saveUploadedRecordingFile(\Illuminate\Http\UploadedFile $file, Schedule $schedule): string
    {
        $cleanBatch = \Illuminate\Support\Str::slug($schedule->batch_name ?? 'batch');
        $cleanClass = \Illuminate\Support\Str::slug($schedule->class_name ?? 'class');
        $ext = $file->getClientOriginalExtension() ?: 'mp4';
        $fileName = "rec_{$cleanBatch}_{$cleanClass}_" . time() . ".{$ext}";
        $destinationPath = public_path('assets/recordings');
        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        $file->move($destinationPath, $fileName);

        return '/assets/recordings/' . $fileName;
    }

    /**
     * Fetch a fresh Zoom host start_url (refreshing the short-lived ZAK token) and mark the session started.
     */
    private function resolveFreshZoomStartUrl(Schedule $schedule, ZoomService $zoomService): ?string
    {
        $startUrl = $schedule->zoom_start_url;

        if (!empty($schedule->zoom_meeting_id)) {
            try {
                $meetingDetails = $zoomService->getMeeting($schedule->zoom_meeting_id);
                if (!empty($meetingDetails['start_url'])) {
                    $startUrl = $meetingDetails['start_url'];
                    $schedule->zoom_start_url = $startUrl;
                }
            } catch (\Exception $e) {
                Log::error('Failed to fetch fresh Zoom start_url: ' . $e->getMessage(), [
                    'schedule_id' => $schedule->id,
                    'meeting_id'  => $schedule->zoom_meeting_id,
                ]);
            }
        }

        if (!empty($startUrl)) {
            if (!$schedule->is_started) {
                $schedule->is_started = 1;
            }
            if (empty($schedule->started_at)) {
                $schedule->started_at = now();
            }
            $schedule->save();
        }

        return $startUrl ?: null;
    }

    public function uploadRecording(Request $request, $id)
    {
        @ini_set('max_execution_time', '1800');
        @ini_set('max_input_time', '1800');

        $schedule = Schedule::with('class')->findOrFail($id);
        $user = Auth::user();

        if ($user->user_type === 'coach' && !$this->canCoachManageSchedule($schedule, (int) $user->id)) {
            abort(403, 'Unauthorized to upload recording for this class.');
        }

        $request->validate([
            'recording_file'          => 'nullable|file|mimes:mp4,mkv,webm,avi,mov,qt|max:1048576',
            'zoom_recording_url'      => 'nullable|url|max:1000',
            'zoom_recording_password' => 'nullable|string|max:100',
            'apply_to_batch'          => 'nullable|in:0,1',
        ]);

        if (!$request->hasFile('recording_file') && !$request->filled('zoom_recording_url') && empty($schedule->zoom_recording_url)) {
            return back()->with('error', 'Please upload a video file or provide a Zoom recording URL.');
        }

        $newUrl = $schedule->zoom_recording_url;
        if ($request->hasFile('recording_file')) {
            $newUrl = $this->saveUploadedRecordingFile($request->file('recording_file'), $schedule);
        } elseif ($request->filled('zoom_recording_url')) {
            $newUrl = trim($request->zoom_recording_url);
        }

        $passcode = $request->has('zoom_recording_password')
            ? ($request->filled('zoom_recording_password') ? trim($request->zoom_recording_password) : null)
            : $schedule->zoom_recording_password;

        $isManualPasscode = false;
        if (!empty($passcode)) {
            $isManualPasscode = ($passcode !== $schedule->zoom_recording_password)
                ? true
                : (bool) ($schedule->is_manual_recording_password ?? false);
        }

        $hasManualPasscodeCol = Schedule::hasManualRecordingPasswordColumn();

        if ($request->apply_to_batch == '1' && $schedule->batch_id && $user->user_type !== 'coach') {
            $batchUpdateData = [
                'zoom_recording_url'         => $newUrl,
                'zoom_recording_password'    => $passcode,
                'zoom_recording_uploaded_at' => now(),
            ];
            if ($hasManualPasscodeCol) {
                $batchUpdateData['is_manual_recording_password'] = $isManualPasscode;
            }
            Schedule::where('batch_id', $schedule->batch_id)
                ->where('status', 'completed')
                ->update($batchUpdateData);

            return back()->with('success', 'Recording & passcode updated for all completed classes in batch "' . $schedule->batch_name . '"!');
        }

        $schedule->zoom_recording_url = $newUrl;
        $schedule->zoom_recording_password = $passcode;
        if ($hasManualPasscodeCol) {
            $schedule->is_manual_recording_password = $isManualPasscode;
        }
        if ($request->hasFile('recording_file') || $request->filled('zoom_recording_url')) {
            $schedule->zoom_recording_uploaded_at = now();
        }
        $schedule->save();

        return back()->with('success', 'Recording and passcode updated successfully for this class.');
    }

    public function showAllCompletedClassForAdmin(Request $request)
    {
        $selectColumns = [
            'schedules.id',
            'schedules.user_id',
            'schedules.standby_coach_id',
            'schedules.class_name',
            'schedules.batch_name',
            'schedules.schedule_date',
            'schedules.schedule_time',
            'schedules.status',
            'schedules.created_at',
            'schedules.updated_at',
            'schedules.zoom_recording_url',
            'schedules.zoom_recording_password',
            'users.name',
        ];
        if (Schedule::hasManualRecordingPasswordColumn()) {
            $selectColumns[] = 'schedules.is_manual_recording_password';
        }

        $query = \DB::table('schedules')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->leftJoin('users', 'schedules.user_id', '=', 'users.id')
            ->leftJoin('students', 'users.id', '=', 'students.user_id')
            ->where('schedules.status', 'completed')
            ->distinct()
            ->select($selectColumns);

        // Month filter
        if ($request->month) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('schedules.schedule_date', $year)
                ->whereMonth('schedules.schedule_date', $month);
        }

        // Coach Filter
        if ($request->filled('coach_id')) {
            $query->where('schedules.user_id', $request->coach_id);
        }

        // Batch Filter
        if ($request->filled('batch_id')) {
            $query->where('schedules.batch_id', $request->batch_id);
        }

        // Search Filter (Class Name, Batch Name, Coach Name)
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('schedules.class_name', 'like', "%{$searchTerm}%")
                  ->orWhere('schedules.batch_name', 'like', "%{$searchTerm}%")
                  ->orWhere('batches.batch_name', 'like', "%{$searchTerm}%")
                  ->orWhere('users.name', 'like', "%{$searchTerm}%")
                  ->orWhere('schedules.schedule_date', 'like', "%{$searchTerm}%");
            });
        }

        $allBatches = \App\Models\Batch::orderBy('batch_name')->get();
        $allCoaches = \App\Models\Coach::where('is_active', 1)->with('user')->get();

        // Admin
        if (Auth::user()->user_type == 'admin') {
            $completedSchedules = $query
                ->orderBy('schedules.schedule_date', 'desc')
                ->get();
        }

        // Coach
        elseif (Auth::user()->user_type == 'coach') {

            $completedSchedules = $query
                ->where(function ($q) {
                    $q->where('schedules.user_id', Auth::id())
                      ->orWhere('schedules.standby_coach_id', Auth::id());
                })
                ->orderBy('schedules.schedule_date', 'desc')
                ->get();
        }

        // Student
        elseif (Auth::user()->user_type == 'student') {

            $completedSchedules = $query
                ->where('schedules.user_id', Auth::id())
                ->orderBy('schedules.schedule_date', 'desc')
                ->get();
        }

        // Staff permissions
        else {

            $roleId = Auth::user()->staffDetail->role_id;

            $permission = Permission::where('role_id', $roleId)->first();

            // View all
            if ($permission && $permission->completed_class_view_all == 1) {

                $completedSchedules = $query
                    ->orderBy('schedules.schedule_date', 'desc')
                    ->get();
            }

            // View only students added by this staff
            elseif ($permission && $permission->completed_class_view == 1) {

                $completedSchedules = $query
                    ->where('students.auth_id', Auth::id())
                    ->orderBy('schedules.schedule_date', 'desc')
                    ->get();
            }

            // No permission
            else {

                $completedSchedules = collect();
            }
        }

        return view('admin.all-complete-class', compact('completedSchedules', 'allBatches', 'allCoaches'));
    }

    public function showCompletedClass(Request $request)
    {
        $user = Auth::user();

        $query = \DB::table('schedules')
            ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
            ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
            ->where('schedules.status', 'completed')
            ->distinct()
            ->select(
                'schedules.id',
                'schedules.user_id',
                'schedules.standby_coach_id',
                'schedules.class_name',
                'schedules.batch_name',
                'schedules.batch_id',
                'schedules.schedule_date',
                'schedules.schedule_time',
                'schedules.status',
                'schedules.zoom_recording_url',
                'schedules.zoom_recording_password',
                'schedules.zoom_recording_uploaded_at',
                'schedules.created_at',
                'schedules.updated_at'
            );

        if ($user->user_type == 'coach') {
            $query->where(function($q) use ($user) {
                $q->where('schedules.user_id', $user->id)
                  ->orWhere('schedules.standby_coach_id', $user->id);
            });
        }

        // Filter by Search (Class Name, Batch Name, Date, etc.)
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('schedules.class_name', 'like', "%{$searchTerm}%")
                  ->orWhere('schedules.batch_name', 'like', "%{$searchTerm}%")
                  ->orWhere('batches.batch_name', 'like', "%{$searchTerm}%")
                  ->orWhere('schedules.schedule_date', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by Batch
        if ($request->filled('batch_id')) {
            $query->where('schedules.batch_id', $request->batch_id);
        }

        // Filter by From Date
        if ($request->filled('from_date')) {
            $query->whereDate('schedules.schedule_date', '>=', $request->from_date);
        }

        // Filter by To Date
        if ($request->filled('to_date')) {
            $query->whereDate('schedules.schedule_date', '<=', $request->to_date);
        }

        $completedSchedules = $query->orderBy('schedules.schedule_date', 'desc')
                                    ->orderBy('schedules.schedule_time', 'desc')
                                    ->get();

        // Get Batches for Filter Dropdown
        $completedBatchIds = \DB::table('schedules')
            ->where('schedules.status', 'completed')
            ->when($user->user_type == 'coach', function($q) use ($user) {
                $q->where(function($sub) use ($user) {
                    $sub->where('schedules.user_id', $user->id);
                });
            })
            ->whereNotNull('schedules.batch_id')
            ->pluck('schedules.batch_id')
            ->unique();

        $batches = \App\Models\Batch::whereIn('id', $completedBatchIds)
            ->orderBy('batch_name')
            ->get();

        if ($user->user_type == 'coach') {
            $coach = \App\Models\Coach::where('user_id', $user->id)->first();
            if ($coach) {
                $assignedBatches = $coach->batches()->get();
                $batches = $batches->merge($assignedBatches)->unique('id')->sortBy('batch_name');
            }
        } elseif ($batches->isEmpty()) {
            $batches = \App\Models\Batch::orderBy('batch_name')->get();
        }

        return view('admin.coach-classes.complete-class', compact('completedSchedules', 'batches'));
    }



    public function index()
    {
        $classes = CoachClass::where('user_id', Auth::id())
            ->whereNull('batch_id')
            ->orderBy('id', 'desc')
            ->get()
            ->filter(function ($class) {
                return !$class->isLocked(); // hide only completed
            });

        return view('admin.coach-classes.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:255',
            'class_date' => 'required|date',
            'class_time' => 'required|string|max:50',
        ]);

        CoachClass::create([
            'user_id' => auth::id(),
            'class_name' => $request->class_name,
            'class_date' => $request->class_date,
            'class_time' => $request->class_time,
        ]);

        return redirect()->route('class.index')->with('success', 'Demo Class added successfully 🎉');
    }

    public function edit($id)
    {
        $class = CoachClass::findOrFail($id);
        return response()->json($class);
    }

    public function update(Request $request, $id)
    {
        $class = CoachClass::findOrFail($id);

        // Restriction: Cannot update if any schedule associated with this class is completed
        $isCompleted = Schedule::where('class_id', $id)->where('status', 'completed')->exists();
        if ($isCompleted) {
            return back()->with('error', 'Update blocked: This demo class has already been marked as completed.');
        }

        $request->validate([
            'class_name' => 'required|string|max:255',
            'class_date' => 'required|date',
            'class_time' => 'required|string|max:50',
        ]);

        $class->update([
            'class_name' => $request->class_name,
            'class_date' => $request->class_date,
            'class_time' => $request->class_time,
        ]);

        return redirect()->route('class.index')->with('success', 'Demo Class updated successfully! ✏️');
    }



    public function destroy($id)
    {
        $class = CoachClass::findOrFail($id);

        // Restriction: Cannot delete if any schedule associated with this class is completed
        $isCompleted = Schedule::where('class_id', $id)->where('status', 'completed')->exists();
        if ($isCompleted) {
            return back()->with('error', 'Deletion blocked: This demo class has already been completed.');
        }

        $class->delete();
        return back()->with('success', 'Demo Class deleted 🗑️');
    }

    //     public function indexScheduleClass()
    // {
    //     $classes = \App\Models\CoachClass::all();

    // $getCoach = \App\Models\User::find(auth()->id());

    // $getCoachBatch = \App\Models\Coach::where('user_id', $getCoach->id)->first();

    // // 🔒 If coach record does NOT exist → return empty batches
    // if (!$getCoachBatch) {
    //     $batches = collect([]);
    // } else {
    //     // 🔒 Coach exists → now get assigned batches
    //     $batches = DB::table('coach_batches')
    //         ->join('batches', 'coach_batches.batch_id', '=', 'batches.id')
    //         ->where('coach_batches.coach_id', $getCoachBatch->id)
    //         ->select('batches.id', 'batches.batch_name')
    //         ->get();
    // }



    //     $schedules = \DB::table('schedules')
    //     ->leftJoin('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
    //     ->leftJoin('batches', 'schedules.batch_id', '=', 'batches.id')
    //     ->select(
    //         'schedules.id',
    //         'schedules.schedule_date',
    //         'schedules.schedule_time',
    //          'schedules.zoom_start_url',
    //          'schedules.status',
    //         'coach_classes.class_name',
    //         'batches.batch_name'
    //     )
    //     ->where('schedules.user_id',auth::id())
    //     ->where('schedules.status','!=','completed')
    //     ->orderBy('schedules.id','desc')
    //     ->get();

    //     return view('admin.coach-classes.schedule-class', compact('classes', 'batches', 'schedules'));
    // }

    public function indexScheduleClass(Request $request)
    {
        $user = Auth::user();
        $isAdmin = in_array($user->user_type, ['admin', 'staff']);
        $isCoach = $user->user_type == 'coach';

        $query = Schedule::with(['coach', 'user', 'batch', 'class', 'standbyCoach']);

        // Timeframe filter: 'today' by default
        $defaultTimeframe = 'today';
        $timeframe = $request->input('timeframe', $defaultTimeframe);
        $today = Carbon::today()->toDateString();

        if ($request->filled('date')) {
            $query->whereDate('schedule_date', $request->date);
        } else {
            if ($timeframe === 'today') {
                $query->whereDate('schedule_date', $today);
            } elseif ($timeframe === 'future') {
                $query->whereDate('schedule_date', '>', $today);
            } elseif ($timeframe === 'lineup') {
                $query->whereDate('schedule_date', '>=', $today);
            } elseif ($timeframe === 'past') {
                $query->whereDate('schedule_date', '<', $today);
            }
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Coach filtering
        if ($isCoach) {
            $query->visibleToCoach((int) $user->id);
        } elseif ($request->filled('coach_id')) {
            // Admin filtering by coach user_id
            $query->where('user_id', $request->coach_id);
        }

        // Batch filter
        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        $schedules = $query->orderBy('schedule_date', 'asc')
            ->orderBy('schedule_time', 'asc')
            ->get();

        // Coaches list
        $allCoaches = \App\Models\Coach::where('is_active', 1)->orderBy('full_name')->get();
        $coaches = \App\Models\User::where('user_type', 'coach')->orderBy('name')->get();
        
        // Batches list
        $batches = Batch::orderBy('batch_name')->get();

        // Classes list
        if ($isCoach) {
            $classes = CoachClass::where('user_id', $user->id)->orderBy('class_name')->get();
        } else {
            $classes = CoachClass::orderBy('class_name')->get();
        }

        return view(
            'admin.coach-classes.schedule-class',
            compact('classes', 'batches', 'schedules', 'coaches', 'allCoaches', 'timeframe', 'isAdmin', 'isCoach')
        );
    }

    //cancel schedule class

    public function cancelClass($id)
    {
        if (auth()->user()->user_type !== 'admin') {
            return back()->with('error', 'Only Admin is permitted to cancel classes.');
        }

        $schedule = Schedule::where('id', $id)
            ->firstOrFail();

        // Started class ko cancel nahi kar sakte
        if ($schedule->is_started) {
            return back()->with('error', 'Started classes cannot be cancelled.');
        }

        // Sirf pending class hi cancel ho
        if ($schedule->status != 'pending') {
            return back()->with('error', 'Only pending classes can be cancelled.');
        }

        $schedule->status = 'admin_cancelled';
        $schedule->cancelled_by_user_id = auth()->id();
        $schedule->cancelled_by_user_type = 'admin';
        $schedule->save();
        return back()->with('success', 'Class cancelled successfully.');
    }

    //show cancelled classes for coach
    public function cancelledClasses()
    {
        $cancelledClasses = Schedule::leftJoin('users as cancelled_user', 'schedules.cancelled_by_user_id', '=', 'cancelled_user.id')
            ->select(
                'schedules.*',
                'cancelled_user.name as cancelled_by_name'
            )
            ->whereIn('schedules.status', [
                'cancelled_by_coach',
                'cancelled_by_student'
            ])
            ->where('schedules.user_id', auth()->id())
            ->latest('schedules.id')
            ->get();

        return view('coach.cancelled-class', compact('cancelledClasses'));
    }
    // public function storeScheduleClass(Request $request)
    // {
    //     $request->validate([
    //         'class_id' => 'required|exists:coach_classes,id',
    //         'batch_id' => 'required|exists:batches,id',
    //         'schedule_date' => 'required|date',
    //         'schedule_time' => 'required',
    //          'zoom_start_url' => 'required',
    //     ]);

    //     \App\Models\Schedule::create([
    //         'class_id' => $request->class_id,
    //         'batch_id' => $request->batch_id,
    //         'schedule_date' => $request->schedule_date,
    //         'user_id' => Auth::id(),
    //         'schedule_time' => $request->schedule_time,
    //         'zoom_start_url' => $request->zoom_start_url,
    //     ]);

    //     return redirect()->back()->with('success', 'Class scheduled successfully!');
    // }

    public function storeScheduleClass(Request $request)
    {
        if (Auth::user()->user_type == 'coach') {
            return redirect()->back()->with('error', 'Only administrators are allowed to schedule classes.');
        }

        $request->validate([
            'class_id' => 'required|exists:coach_classes,id',
            'batch_id' => 'required|exists:batches,id',
            'schedule_date' => 'required|date',
            'schedule_time' => 'required',
            'standby_coach_id' => 'nullable|exists:users,id',
        ]);

        // Get Batch
        $batch = Batch::findOrFail($request->batch_id);

        // Get Class
        $class = CoachClass::findOrFail($request->class_id);

        try {

            $zoom = new ZoomService();
            $coachEmail = \App\Models\User::where('id', $class->user_id)->value('email');

            $meeting = $zoom->createMeeting([
                'host_email' => $coachEmail,
                'topic' => $class->class_name,

                'start_time' => date(
                    'Y-m-d\TH:i:s',
                    strtotime($request->schedule_date . ' ' . $request->schedule_time)
                ),

                'duration' => 60,

                'agenda' => $batch->batch_name,

            ]);

            Schedule::create([

                'class_id' => $request->class_id,
                'batch_id' => $request->batch_id,
                'batch_name' => $batch->batch_name,
                'class_name' => $class->class_name,
                'schedule_date' => $request->schedule_date,
                'schedule_time' => $request->schedule_time,
                'zoom_meeting_id' => $meeting['id'],
                'zoom_join_url' => $meeting['join_url'],
                'zoom_start_url' => $meeting['start_url'],
                'user_id' => $class->user_id ?? Auth::id(),
                'standby_coach_id' => $request->standby_coach_id,

            ]);

            return redirect()->back()->with('success', 'Class Scheduled Successfully.');
        } catch (\Exception $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * AJAX endpoint to compute next suggested class name and default coach for a batch.
     */
    public function getNextManualClassInfo($batchId)
    {
        $batch = Batch::findOrFail($batchId);

        $batchSlug = \Illuminate\Support\Str::slug($batch->batch_name);
        if (empty($batchSlug)) {
            $batchSlug = 'batch' . $batch->id;
        }

        // Search for existing serials with pattern adm-class-{batchSlug}-{serial}
        $existingClasses = CoachClass::where('batch_id', $batch->id)
            ->where('class_name', 'LIKE', "adm-class-{$batchSlug}-%")
            ->pluck('class_name')
            ->toArray();

        $maxSerial = 0;
        foreach ($existingClasses as $cName) {
            if (preg_match('/adm-class-.*?-(\d+)$/i', $cName, $matches)) {
                $num = (int)$matches[1];
                if ($num > $maxSerial) {
                    $maxSerial = $num;
                }
            }
        }

        if ($maxSerial === 0) {
            // Also check all adm-class-% for this batch
            $allAdm = CoachClass::where('batch_id', $batch->id)
                ->where('class_name', 'LIKE', "adm-class-%")
                ->count();
            $nextSerial = $allAdm + 1;
        } else {
            $nextSerial = $maxSerial + 1;
        }

        $suggestedName = "adm-class-{$batchSlug}-{$nextSerial}";

        // Find primary assigned coach for this batch
        $assignedCoach = DB::table('coach_batches')
            ->join('coaches', 'coach_batches.coach_id', '=', 'coaches.id')
            ->join('users', 'coaches.user_id', '=', 'users.id')
            ->where('coach_batches.batch_id', $batch->id)
            ->select('users.id as user_id', 'users.name as user_name', 'coaches.full_name as coach_name')
            ->first();

        return response()->json([
            'success'            => true,
            'batch_id'           => $batch->id,
            'batch_name'         => $batch->batch_name,
            'suggested_name'     => $suggestedName,
            'serial_number'      => $nextSerial,
            'default_coach_id'   => $assignedCoach->user_id ?? null,
            'default_coach_name' => $assignedCoach->coach_name ?? ($assignedCoach->user_name ?? null),
        ]);
    }

    /**
     * Store an Admin manually created & scheduled special class.
     */
    public function storeManualScheduleClass(Request $request)
    {
        $request->validate([
            'batch_id'         => 'required|exists:batches,id',
            'coach_user_id'    => 'required|exists:users,id',
            'schedule_date'    => 'required|date',
            'schedule_time'    => 'required',
            'standby_coach_id' => 'nullable|exists:users,id',
        ]);

        $batch = Batch::findOrFail($request->batch_id);
        $coach = \App\Models\User::findOrFail($request->coach_user_id);

        $batchSlug = \Illuminate\Support\Str::slug($batch->batch_name);
        if (empty($batchSlug)) {
            $batchSlug = 'batch' . $batch->id;
        }

        // Search for existing serials with pattern adm-class-{batchSlug}-{serial}
        $existingClasses = CoachClass::where('batch_id', $batch->id)
            ->where('class_name', 'LIKE', "adm-class-{$batchSlug}-%")
            ->pluck('class_name')
            ->toArray();

        $maxSerial = 0;
        foreach ($existingClasses as $cName) {
            if (preg_match('/adm-class-.*?-(\d+)$/i', $cName, $matches)) {
                $num = (int)$matches[1];
                if ($num > $maxSerial) {
                    $maxSerial = $num;
                }
            }
        }

        if ($maxSerial === 0) {
            $allAdm = CoachClass::where('batch_id', $batch->id)
                ->where('class_name', 'LIKE', "adm-class-%")
                ->count();
            $nextSerial = $allAdm + 1;
        } else {
            $nextSerial = $maxSerial + 1;
        }

        $className = "adm-class-{$batchSlug}-{$nextSerial}";
        $scheduleDate = $request->schedule_date;
        $scheduleTime = $request->schedule_time;

        // 1. Create CoachClass record
        $coachClass = CoachClass::create([
            'user_id'    => $coach->id,
            'batch_id'   => $batch->id,
            'class_name' => $className,
            'class_date' => $scheduleDate,
            'class_time' => $scheduleTime,
        ]);

        // 2. Create Zoom Meeting (with try-catch for resiliency)
        $zoomMeetingId = null;
        $zoomJoinUrl = null;
        $zoomStartUrl = null;

        try {
            $zoom = new ZoomService();
            $meeting = $zoom->createMeeting([
                'host_email' => $coach->email,
                'topic'      => $className,
                'start_time' => date('Y-m-d\TH:i:s', strtotime($scheduleDate . ' ' . $scheduleTime)),
                'duration'   => 60,
                'agenda'     => "Admin Special Class: {$className} for Batch {$batch->batch_name}",
            ]);

            if (isset($meeting['id'])) {
                $zoomMeetingId = $meeting['id'];
                $zoomJoinUrl   = $meeting['join_url'] ?? null;
                $zoomStartUrl  = $meeting['start_url'] ?? null;
            }
        } catch (\Exception $e) {
            \Log::warning('Zoom meeting generation notice: ' . $e->getMessage());
        }

        // 3. Create Schedule record
        $schedule = Schedule::create([
            'class_id'         => $coachClass->id,
            'batch_id'         => $batch->id,
            'batch_name'       => $batch->batch_name,
            'class_name'       => $className,
            'schedule_date'    => $scheduleDate,
            'schedule_time'    => $scheduleTime,
            'user_id'          => $coach->id,
            'standby_coach_id' => $request->standby_coach_id ?: null,
            'zoom_meeting_id'  => $zoomMeetingId,
            'zoom_join_url'    => $zoomJoinUrl,
            'zoom_start_url'   => $zoomStartUrl,
            'status'           => 'pending',
        ]);

        return redirect()->back()->with(
            'success',
            "Special Class '{$className}' has been successfully scheduled for Batch '{$batch->batch_name}' with Coach '{$coach->name}'! 🎉"
        );
    }

    public function editScheduleClass($id)
    {
        $schedule = \App\Models\Schedule::findOrFail($id);

        $classDateTime = Carbon::parse(
            $schedule->schedule_date . ' ' . $schedule->schedule_time
        );

        // Demo ke liye temporarily disabled
        // if (now()->diffInMinutes($classDateTime, false) < 120) {
        //     return back()->with(
        //         'error',
        //         'Class can only be edited at least 2 hours before the scheduled time.'
        //     );
        // }
        if ($schedule->is_started) {
            return back()->with('error', 'Started classes cannot be modified.');
        }
        return response()->json($schedule);
    }

    // public function updateScheduleClass(Request $request, $id)
    // {
    //     $schedule = \App\Models\Schedule::findOrFail($id);

    //     if ($schedule->status === 'completed') {
    //         return back()->with('error', 'Update blocked: This scheduled class is already completed.');
    //     }

    //     $request->validate([
    //         'class_id' => 'required|exists:coach_classes,id',
    //         'batch_id' => 'required|exists:batches,id',
    //         'schedule_date' => 'required|date',
    //         'schedule_time' => 'required',
    //         'zoom_start_url' => 'required',
    //     ]);

    //     $schedule->update($request->all());

    //     return redirect()->back()->with('success', 'Schedule updated successfully! ✏️');
    // }

    public function updateScheduleClass(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        if ($schedule->is_started) {
            return back()->with('error', 'Started classes cannot be modified.');
        }

        if ($schedule->status === 'completed') {
            return back()->with(
                'error',
                'Completed schedules cannot be updated.'
            );
        }

        $request->validate([
            'schedule_date' => 'required|date',
            'schedule_time' => 'required',
            'batch_id' => 'nullable|exists:batches,id',
            'class_id' => 'nullable',
            'coach_user_id' => 'nullable',
            'standby_coach_id' => 'nullable',
        ]);

        $user = Auth::user();
        $isCoach = $user && $user->user_type == 'coach';

        // Security: Coach cannot change the assigned batch or class topic
        if ($isCoach) {
            $request->merge([
                'batch_id' => $schedule->batch_id,
                'class_id' => $schedule->class_id,
            ]);
        }

        $batchName = $schedule->batch_name;
        if ($request->filled('batch_id')) {
            $batch = Batch::find($request->batch_id);
            if ($batch) {
                $batchName = $batch->batch_name;
            }
        }

        $className = $schedule->class_name;
        if ($request->filled('class_id')) {
            if ($request->class_id != 0) {
                $coachClass = CoachClass::find($request->class_id);
                if ($coachClass) {
                    $className = $coachClass->class_name;
                }
            } else {
                $className = 'Demo Class';
            }
        } elseif ($request->filled('class_name')) {
            $className = $request->class_name;
        }

        $newStartTime = date(
            'Y-m-d\TH:i:s',
            strtotime($request->schedule_date . ' ' . $request->schedule_time)
        );

        $newCoachUserId = $request->filled('coach_user_id') ? (int) $request->coach_user_id : (int) $schedule->user_id;
        $coachChanged = $request->filled('coach_user_id') && ((int) $schedule->user_id !== $newCoachUserId);

        $zoomSynced = false;
        $zoomMsg = '';

        $updateData = [
            'schedule_date' => $request->schedule_date,
            'schedule_time' => $request->schedule_time,
        ];

        $previousScheduleDate = Carbon::parse($schedule->schedule_date)->toDateString();
        $newScheduleDate = Carbon::parse($request->schedule_date)->toDateString();
        if ($newScheduleDate !== $previousScheduleDate) {
            $rescheduleOrigin = $schedule->manual_rescheduled_from
                ? Carbon::parse($schedule->manual_rescheduled_from)->toDateString()
                : $previousScheduleDate;

            $updateData['manual_rescheduled_from'] = $newScheduleDate === $rescheduleOrigin
                ? null
                : $rescheduleOrigin;
        }

        if ($request->filled('batch_id')) {
            $updateData['batch_id'] = $request->batch_id;
            $updateData['batch_name'] = $batchName;
        }

        if ($request->filled('class_id')) {
            $updateData['class_id'] = $request->class_id;
            $updateData['class_name'] = $className;
        }

        if ($request->filled('coach_user_id')) {
            $updateData['user_id'] = $newCoachUserId;
        }

        if ($request->has('standby_coach_id')) {
            $updateData['standby_coach_id'] = $request->standby_coach_id ?: null;
        }

        // If coach changed or Zoom meeting was missing, recreate Zoom meeting under the target coach
        if (($coachChanged || empty($schedule->zoom_meeting_id)) && $newCoachUserId) {
            $schedule->class_name = $className ?: $schedule->class_name;
            $schedule->batch_name = $batchName ?: $schedule->batch_name;
            $schedule->schedule_date = $request->schedule_date;
            $schedule->schedule_time = $request->schedule_time;

            $zoomData = app(\App\Services\ClassScheduleService::class)
                ->recreateZoomMeetingForCoach($schedule, $newCoachUserId, $request->schedule_time);

            $updateData['zoom_meeting_id'] = $zoomData['zoom_meeting_id'];
            $updateData['zoom_join_url']   = $zoomData['zoom_join_url'];
            $updateData['zoom_start_url']  = $zoomData['zoom_start_url'];
            $zoomSynced = !empty($zoomData['zoom_meeting_id']);
        } elseif (!empty($schedule->zoom_meeting_id)) {
            // Update Zoom Meeting on Zoom API if coach did not change
            try {
                $zoom = new ZoomService();
                $zoom->updateMeeting(
                    $schedule->zoom_meeting_id,
                    [
                        'topic' => $className ?: $schedule->class_name ?: 'Chess Class',
                        'start_time' => $newStartTime,
                        'duration' => 60,
                    ]
                );
                $zoomSynced = true;
            } catch (\Exception $zoomEx) {
                \Illuminate\Support\Facades\Log::warning("Zoom Update Failed for Meeting {$schedule->zoom_meeting_id}: " . $zoomEx->getMessage());
                $zoomMsg = " (Zoom sync notice: " . $zoomEx->getMessage() . ")";
            }
        }

        if ($request->filled('zoom_start_url')) {
            $updateData['zoom_start_url'] = $request->zoom_start_url;
        }

        $schedule->update($updateData);

        $successMsg = 'Class schedule updated successfully!';
        if ($zoomSynced) {
            $successMsg .= ' Zoom meeting date & time has also been updated on Zoom.';
        } elseif (!empty($zoomMsg)) {
            $successMsg .= $zoomMsg;
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'schedule' => $schedule
            ]);
        }

        return back()->with('success', $successMsg);
    }

    public function destroyScheduleClass($id)
    {
        $schedule = \App\Models\Schedule::findOrFail($id);

        // Started class cannot be deleted
        if ($schedule->is_started) {
            return back()->with('error', 'Started classes cannot be deleted.');
        }

        // Within 1 hour restriction
        $classDateTime = Carbon::parse(
            $schedule->schedule_date . ' ' . $schedule->schedule_time
        );

        $diff = now()->diffInMinutes($classDateTime, false);
        if ($diff >= 0 && $diff < 60) {
            return back()->with(
                'error',
                'Class cannot be deleted within 1 hour of the scheduled time.'
            );
        }

        // Completed class restriction
        if ($schedule->status === 'completed') {
            return back()->with(
                'error',
                'Completed schedules cannot be deleted.'
            );
        }

        try {

            // Delete Zoom Meeting first
            if (!empty($schedule->zoom_meeting_id)) {
                try {
                    $zoom = new ZoomService();
                    $zoom->deleteMeeting($schedule->zoom_meeting_id);
                } catch (\Exception $e) {
                    \Log::error('Failed to delete Zoom meeting for schedule ' . $schedule->id . ': ' . $e->getMessage());
                }
            }

            // Delete Schedule
            $schedule->delete();

            return back()->with(
                'success',
                'Schedule deleted successfully.'
            );
        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Generate or Re-generate Zoom meeting link for a specific scheduled class
     */
    public function regenerateZoomMeeting($id)
    {
        $schedule = Schedule::findOrFail($id);

        $className = $schedule->class_name ?: ($schedule->batch_name . ' - Class');
        $startTime = date(
            'Y-m-d\TH:i:s',
            strtotime($schedule->schedule_date . ' ' . $schedule->schedule_time)
        );

        $coachEmail = \App\Models\User::where('id', $schedule->user_id)->value('email');

        try {
            $zoom = new ZoomService();
            $meeting = $zoom->createMeeting([
                'host_email' => $coachEmail,
                'topic'      => $className,
                'start_time' => $startTime,
                'duration'   => 60,
                'agenda'     => "Class: {$className} for batch " . ($schedule->batch_name ?? 'Chess'),
            ]);

            if (!empty($meeting['id'])) {
                $schedule->update([
                    'zoom_meeting_id' => $meeting['id'],
                    'zoom_join_url'   => $meeting['join_url'] ?? null,
                    'zoom_start_url'  => $meeting['start_url'] ?? null,
                ]);

                return back()->with('success', "Zoom link generated successfully for '{$className}'! (Meeting ID: #{$meeting['id']})");
            }

            return back()->with('error', 'Zoom API responded, but did not return meeting details.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Zoom meeting generation failed for Schedule #{$id}: " . $e->getMessage());
            return back()->with('error', 'Failed to generate Zoom link: ' . $e->getMessage());
        }
    }

    public function updateStatus($id)
    {
        $schedule = \App\Models\Schedule::findOrFail($id);

        // Toggle status
        $schedule->status = $schedule->status === 'completed' ? 'pending' : 'completed';
        $schedule->save();

        return redirect()->back()->with('success', 'Class status updated successfully!');
    }

    public function startClass($id, \App\Services\ZoomService $zoomService)
    {
        $schedule = Schedule::with('class')->findOrFail($id);
        $user = Auth::user();

        if ($user->user_type === 'coach' && !$this->canCoachManageSchedule($schedule, (int) $user->id)) {
            abort(403, 'Unauthorized to start this Zoom meeting.');
        }

        $startUrl = $this->resolveFreshZoomStartUrl($schedule, $zoomService);

        if (!$startUrl) {
            return back()->with('error', 'Zoom meeting not found.');
        }

        return redirect()->away($startUrl);
    }

    /**
     * Signed launch endpoint for Excel Host Start Link (fetches fresh Zoom start_url without ZAK expiration).
     */
    public function launchClassSigned($id, \App\Services\ZoomService $zoomService)
    {
        $schedule = Schedule::findOrFail($id);
        $startUrl = $this->resolveFreshZoomStartUrl($schedule, $zoomService);

        if (!$startUrl) {
            abort(404, 'Zoom meeting link is not available for this class.');
        }

        return redirect()->away($startUrl);
    }

    // public function endClass($id)
    // {
    //     $schedule = Schedule::findOrFail($id);

    //     // Only assigned coach or admin can end class
    //     if (auth()->user()->user_type == 'coach' && $schedule->user_id != auth()->id()) {
    //         abort(403, 'Unauthorized.');
    //     }

    //     $schedule->update(['class_ended_at' => now()]);

    //     return back()->with('success', 'Class ended! You can now assign homework.');
    // }
    
    public function endClass($id)
{
    $schedule = Schedule::findOrFail($id);

    // Only assigned coach or admin can end class
    if (
        auth()->user()->user_type == 'coach' &&
        $schedule->user_id != auth()->id()
    ) {
        abort(403, 'Unauthorized.');
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | Mark Class As Ended
        |--------------------------------------------------------------------------
        */

        $schedule->update([
            'class_ended_at' => now(),
        ]);


        /*
        |--------------------------------------------------------------------------
        | Get Zoom Recording
        |--------------------------------------------------------------------------
        */

        if (!empty($schedule->zoom_meeting_id)) {

            $zoom = new ZoomService();

            $recordings = $zoom->getMeetingRecordings(
                $schedule->zoom_meeting_id
            );


            /*
            |--------------------------------------------------------------------------
            | Check Recording Files
            |--------------------------------------------------------------------------
            */

            $recordingUrl = null;

            if (!empty($recordings['recording_files'])) {

                foreach ($recordings['recording_files'] as $recording) {

                    /*
                    |--------------------------------------------------------------------------
                    | Prefer MP4 recording
                    |--------------------------------------------------------------------------
                    */

                    if (
                        isset($recording['file_type']) &&
                        strtoupper($recording['file_type']) === 'MP4'
                    ) {

                        // Prefer play URL
                        if (!empty($recording['play_url'])) {

                            $recordingUrl = $recording['play_url'];

                        } elseif (!empty($recording['download_url'])) {

                            $recordingUrl = $recording['download_url'];
                        }

                        if ($recordingUrl) {
                            break;
                        }
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Fallback - First Recording
                |--------------------------------------------------------------------------
                */

                if (!$recordingUrl) {

                    foreach ($recordings['recording_files'] as $recording) {

                        if (!empty($recording['play_url'])) {

                            $recordingUrl = $recording['play_url'];
                            break;

                        } elseif (!empty($recording['download_url'])) {

                            $recordingUrl = $recording['download_url'];
                            break;
                        }
                    }
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Save Recording URL
            |--------------------------------------------------------------------------
            */

            if ($recordingUrl) {

                $schedule->update([
                    'zoom_recording_url' => $recordingUrl,
                ]);

                Log::info('Zoom recording URL saved successfully', [
                    'schedule_id' => $schedule->id,
                    'meeting_id' => $schedule->zoom_meeting_id,
                    'recording_url' => $recordingUrl,
                ]);

            } else {

                Log::warning('Zoom recording not available yet', [
                    'schedule_id' => $schedule->id,
                    'meeting_id' => $schedule->zoom_meeting_id,
                    'zoom_response' => $recordings,
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        if (!empty($recordingUrl)) {

            return back()->with(
                'success',
                'Class ended and Zoom recording URL saved successfully.'
            );

        }

        return back()->with(
            'success',
            'Class ended successfully. Zoom recording is still processing.'
        );


    } catch (\Exception $e) {

        Log::error('End Class / Zoom Recording Error', [
            'schedule_id' => $schedule->id,
            'meeting_id' => $schedule->zoom_meeting_id,
            'error' => $e->getMessage(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Class should remain ended even if recording is unavailable
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Class ended successfully. Zoom recording is still processing.'
        );
    }
}

    public function classroom($id)
    {
        $schedule = Schedule::with(['batch', 'user'])->findOrFail($id);
        
        // Ensure assigned coach, standby coach, or admin can view this classroom
        if (auth()->user()->user_type == 'coach' && $schedule->user_id != auth()->id() && $schedule->standby_coach_id != auth()->id()) {
            abort(403, 'Unauthorized access to classroom.');
        }

        // Fetch study materials for the batch's level
        $level = $schedule->batch->level ?? 'Beginner';
        $studyMaterials = \App\Models\StudyMaterial::where('level', $level)->orderBy('topic')->get();

        return view('coach.classroom', compact('schedule', 'studyMaterials'));
    }

    public function assignHomework(Request $request, $id)
    {
        $schedule = Schedule::with('batch')->findOrFail($id);
        
        $request->validate([
            'topic' => 'required|string',
        ]);

        $topic = $request->topic;
        $material = \App\Models\StudyMaterial::where('level', $schedule->batch->level ?? 'Beginner')
                                            ->where('topic', $topic)
                                            ->first();

        $assignmentPdf = null;

        if ($material && $material->puzzle_file) {
            $sourcePath = public_path('assets/study_materials/' . $material->puzzle_file);
            $destPath = public_path('assets/assignments');
            
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            
            if (file_exists($sourcePath)) {
                // We'll use the same filename or prefix it with time to avoid conflicts
                $newFileName = time() . '_' . $material->puzzle_file;
                copy($sourcePath, $destPath . '/' . $newFileName);
                $assignmentPdf = $newFileName;
            }
        }

        \App\Models\Assignment::create([
            'batch_id' => $schedule->batch_id,
            'batch_name' => $schedule->batch->batch_name ?? 'Unknown',
            'assignment_name' => 'Homework: ' . $topic,
            'assignment_date' => now()->format('Y-m-d'),
            'assignment_time' => now()->format('H:i:s'),
            'assignment_pdf' => $assignmentPdf,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', "Homework for '{$topic}' assigned successfully to the batch!");
    }
    public function adminAutoRecordings()
    {
        $dbRecordings = \App\Models\Schedule::whereNotNull('zoom_recording_url')
            ->where('zoom_recording_url', '!=', '')
            ->get();

        $recordings = collect($dbRecordings);
        $indexedUrls = $dbRecordings->pluck('zoom_recording_url')->flip();

        $directory = public_path('assets/recordings');
        if (is_dir($directory)) {
            $files = \Illuminate\Support\Facades\File::files($directory);
            foreach ($files as $file) {
                if (strtolower($file->getExtension()) === 'mp4') {
                    $relativePath = '/assets/recordings/' . $file->getFilename();
                    
                    if (!$indexedUrls->has($relativePath)) {
                        // Orphan file not in database
                        $recordings->push((object)[
                            'class_name' => 'File: ' . $file->getFilename(),
                            'schedule_date' => 'N/A',
                            'schedule_time' => 'N/A',
                            'zoom_recording_uploaded_at' => date('Y-m-d H:i:s', $file->getMTime()),
                            'zoom_recording_url' => $relativePath,
                        ]);
                    }
                }
            }
        }

        $recordings = $recordings->sortByDesc('zoom_recording_uploaded_at')->values();

        return view('admin.auto-recordings', compact('recordings'));
    }

    public function syncZoomRecordingsWeb(ZoomService $zoom)
    {
        if (Auth::user()->user_type == 'coach') {
            return back()->with('error', 'Only administrators can sync recordings.');
        }

        try {
            \Artisan::call('zoom:sync-recordings', ['--days' => 60]);
            $output = \Artisan::output();
            \Log::info("Web Zoom Sync Executed: " . $output);

            return back()->with('success', 'Zoom cloud recordings synced successfully! Completed schedules have been updated.');
        } catch (\Throwable $e) {
            \Log::error("Web Zoom Sync Failed: " . $e->getMessage());
            return back()->with('error', 'Zoom sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Admin or assigned Coach manually completes a scheduled class and attaches video recording (File upload, Zoom Meeting ID, or Zoom URL + Passcode).
     */
    public function adminCompleteScheduleClass(Request $request, $id)
    {
        $schedule = Schedule::with('class')->findOrFail($id);
        $user = Auth::user();

        if ($user->user_type == 'coach' && !$this->canCoachManageSchedule($schedule, (int) $user->id)) {
            return back()->with('error', 'You are only allowed to complete and upload recordings for your own assigned classes.');
        }

        @ini_set('max_execution_time', '1800');
        @ini_set('max_input_time', '1800');

        $request->validate([
            'recording_file'     => 'nullable|file|mimes:mp4,mkv,webm,avi,mov,qt|max:1048576', // up to 1024MB (1GB)
            'recording_url'      => 'nullable|string|max:500',
            'recording_password' => 'nullable|string|max:100',
        ]);

        $zoom = app(ZoomService::class);
        $savedRecording = false;
        $downloadedLocally = false;
        $recordingPassword = trim($request->recording_password ?? '');
        $urlOrId = trim($request->recording_url ?? '');
        $isManualPassword = null;

        // 1. Direct Video File Upload
        if ($request->hasFile('recording_file')) {
            $schedule->zoom_recording_url = $this->saveUploadedRecordingFile($request->file('recording_file'), $schedule);
            $schedule->zoom_recording_uploaded_at = now();
            if (!empty($recordingPassword)) {
                $schedule->zoom_recording_password = $recordingPassword;
                $isManualPassword = true;
            }
            $savedRecording = true;
        } else {
            // Determine target Zoom Meeting ID
            $targetMeetingId = null;

            // Check if user entered Meeting ID (digits) or Zoom Meeting URL (e.g. /j/123456789)
            if (!empty($urlOrId)) {
                $cleanedDigits = preg_replace('/[^0-9]/', '', $urlOrId);
                if (strlen($cleanedDigits) >= 9 && strlen($cleanedDigits) <= 12 && !str_contains($urlOrId, '/rec/')) {
                    $targetMeetingId = $cleanedDigits;
                } elseif (preg_match('/\/j\/(\d{9,12})/i', $urlOrId, $matches)) {
                    $targetMeetingId = $matches[1];
                }
            }

            // Fallback: If user didn't enter a specific meeting ID, but the schedule already has one in DB
            if (empty($targetMeetingId) && empty($urlOrId) && !empty($schedule->zoom_meeting_id)) {
                $targetMeetingId = $schedule->zoom_meeting_id;
            }

            // If we have a Zoom Meeting ID, attempt automatic Zoom API download!
            if (!empty($targetMeetingId)) {
                try {
                    $apiRecordings = $zoom->getMeetingRecordings($targetMeetingId);
                    $videoFile = collect($apiRecordings['recording_files'] ?? [])->first(function ($file) {
                        return strtoupper($file['file_type'] ?? '') === 'MP4';
                    });

                    // Save Zoom share URL and passcode if available
                    if (!empty($apiRecordings['share_url'])) {
                        $schedule->zoom_recording_url = $apiRecordings['share_url'];
                    }
                    $apiPasscode = $apiRecordings['recording_play_passcode'] ?? ($apiRecordings['password'] ?? null);
                    if (!empty($apiPasscode)) {
                        $schedule->zoom_recording_password = $apiPasscode;
                        $isManualPassword = false;
                    } elseif (!empty($recordingPassword)) {
                        $schedule->zoom_recording_password = $recordingPassword;
                        $isManualPassword = true;
                    }
                    $schedule->zoom_meeting_id = $targetMeetingId;

                    // Download MP4 locally to public/assets/recordings/
                    if ($videoFile && !empty($videoFile['download_url'])) {
                        $cleanBatch = \Illuminate\Support\Str::slug($schedule->batch_name ?? 'batch');
                        $cleanClass = \Illuminate\Support\Str::slug($schedule->class_name ?? 'class');
                        $fileName = "rec_{$cleanBatch}_{$cleanClass}_" . time() . ".mp4";
                        $destinationPath = public_path('assets/recordings' . DIRECTORY_SEPARATOR . $fileName);

                        $downloadSuccess = $zoom->downloadRecordingFile(
                            $videoFile['download_url'],
                            $destinationPath,
                            null
                        );

                        if ($downloadSuccess && file_exists($destinationPath) && filesize($destinationPath) > 1000) {
                            $schedule->zoom_recording_url = '/assets/recordings/' . $fileName;
                            $schedule->zoom_recording_uploaded_at = now();
                            $downloadedLocally = true;
                            $savedRecording = true;
                        }
                    } else {
                        $schedule->zoom_recording_uploaded_at = now();
                        $savedRecording = true;
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Zoom API recording fetch failed for meeting {$targetMeetingId}: " . $e->getMessage());
                }
            }

            // If still not saved and user provided a URL (e.g. direct MP4 or Cloud Share URL):
            if (!$savedRecording && !empty($urlOrId)) {
                // If it's a direct downloadable video (.mp4, .webm, etc.)
                if (preg_match('/\.(mp4|m4v|webm|mov)(\?.*)?$/i', $urlOrId)) {
                    try {
                        $cleanBatch = \Illuminate\Support\Str::slug($schedule->batch_name ?? 'batch');
                        $cleanClass = \Illuminate\Support\Str::slug($schedule->class_name ?? 'class');
                        $fileName = "rec_{$cleanBatch}_{$cleanClass}_" . time() . ".mp4";
                        $destinationPath = public_path('assets/recordings' . DIRECTORY_SEPARATOR . $fileName);

                        $response = \Illuminate\Support\Facades\Http::timeout(180)->sink($destinationPath)->get($urlOrId);
                        if ($response->successful() && file_exists($destinationPath) && filesize($destinationPath) > 1000) {
                            $schedule->zoom_recording_url = '/assets/recordings/' . $fileName;
                            $schedule->zoom_recording_uploaded_at = now();
                            $downloadedLocally = true;
                            $savedRecording = true;
                        }
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Direct video download failed: ' . $e->getMessage());
                    }
                }

                // If not downloaded locally, save the provided Zoom URL as cloud recording
                if (!$downloadedLocally) {
                    $schedule->zoom_recording_url = $urlOrId;
                    $schedule->zoom_recording_uploaded_at = now();
                    $savedRecording = true;
                }

                if (!empty($recordingPassword)) {
                    $schedule->zoom_recording_password = $recordingPassword;
                    $isManualPassword = true;
                }
            }
        }

        // Passcode if provided directly
        if (!empty($recordingPassword) && empty($schedule->zoom_recording_password)) {
            $schedule->zoom_recording_password = $recordingPassword;
            $isManualPassword = true;
        }

        if ($isManualPassword !== null && Schedule::hasManualRecordingPasswordColumn()) {
            $schedule->is_manual_recording_password = $isManualPassword;
        }

        // Update class status to completed
        $schedule->status = 'completed';
        $schedule->is_started = 1;
        $schedule->save();

        if ($downloadedLocally) {
            $msg = 'Class "' . $schedule->class_name . '" marked as completed! Zoom recording was automatically downloaded & saved to local storage.';
        } elseif ($savedRecording) {
            $msg = 'Class "' . $schedule->class_name . '" marked as completed! Recording attached successfully.';
        } else {
            $msg = 'Class "' . $schedule->class_name . '" marked as completed.';
        }

        return back()->with('success', $msg);
    }

    /**
     * Export scheduled classes to Excel / CSV format.
     */
    public function exportScheduleClassesExcel(Request $request)
    {
        $user = Auth::user();
        if ($user->user_type == 'coach') {
            abort(403, 'Unauthorized. Excel export is only accessible to Admin.');
        }
        $isCoach = false;

        $query = Schedule::with(['coach', 'user', 'batch', 'class', 'standbyCoach']);

        $timeframe = $request->input('timeframe', 'all');
        $today = Carbon::today()->toDateString();

        if ($request->filled('date')) {
            $query->whereDate('schedule_date', $request->date);
        } else {
            if ($timeframe === 'today') {
                $query->whereDate('schedule_date', $today);
            } elseif ($timeframe === 'future') {
                $query->whereDate('schedule_date', '>', $today);
            } elseif ($timeframe === 'lineup') {
                $query->whereDate('schedule_date', '>=', $today);
            } elseif ($timeframe === 'past') {
                $query->whereDate('schedule_date', '<', $today);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($isCoach) {
            $coachRecord = \App\Models\Coach::where('user_id', $user->id)->first();
            $coachBatchIds = DB::table('coach_batches')
                ->where('coach_id', $coachRecord->id ?? 0)
                ->pluck('batch_id')
                ->toArray();

            $query->where(function ($q) use ($user, $coachBatchIds) {
                $q->where('user_id', $user->id)
                  ->orWhere('standby_coach_id', $user->id)
                  ->orWhereIn('batch_id', $coachBatchIds);
            });
        } elseif ($request->filled('coach_id')) {
            $query->where('user_id', $request->coach_id);
        }

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        $schedules = $query->orderBy('schedule_date', 'desc')
            ->orderBy('schedule_time', 'asc')
            ->get();

        $columns = [
            'Sr No.',
            'Coach Name',
            'Class Name',
            'Batch Name',
            'Schedule Date',
            'Schedule Time',
            'Status',
            'Host Start URL (Launch as Host)',
            'Zoom Join URL (Students)',
            'Zoom Meeting ID',
            'Standby Coach',
            'Recording URL',
            'Recording Passcode',
        ];

        // Specific column widths (Host Start URL, Zoom Join URL, Meeting ID, and Recording URL given generous widths)
        $columnWidths = [
            8,   // Sr No.
            22,  // Coach Name
            28,  // Class Name
            24,  // Batch Name
            16,  // Schedule Date
            16,  // Schedule Time
            16,  // Status
            85,  // Host Start URL (Launch as Host)
            85,  // Zoom Join URL (Students)
            26,  // Zoom Meeting ID
            20,  // Standby Coach
            75,  // Recording URL
            20,  // Recording Passcode
        ];

        $rows = [];
        foreach ($schedules as $idx => $sch) {
            $coachName = $sch->coach?->full_name ?? ($sch->user?->name ?? '—');
            $standby = $sch->standbyCoach?->name ?? '—';
            $batchName = $sch->batch_name ?? ($sch->batch?->batch_name ?? '—');
            $className = $sch->class_name ?? ($sch->class?->class_name ?? '—');
            $dateFormatted = $sch->schedule_date ? Carbon::parse($sch->schedule_date)->format('d M Y') : '—';
            $timeFormatted = $sch->schedule_time ? Carbon::parse($sch->schedule_time)->format('h:i A') : '—';
            $statusFormatted = ucfirst(str_replace('_', ' ', $sch->status ?? 'pending'));

            $recUrl = '—';
            if (!empty($sch->zoom_recording_url)) {
                $recUrl = str_starts_with($sch->zoom_recording_url, 'http')
                    ? $sch->zoom_recording_url
                    : url($sch->zoom_recording_url);
            }

            $meetingId = !empty($sch->zoom_meeting_id) ? (string)$sch->zoom_meeting_id : '—';
            $hostStartUrl = (!empty($sch->zoom_meeting_id) || !empty($sch->zoom_start_url))
                ? URL::signedRoute('schedule.launch', ['id' => $sch->id])
                : '—';

            $rows[] = [
                $idx + 1,
                $coachName,
                $className,
                $batchName,
                $dateFormatted,
                $timeFormatted,
                $statusFormatted,
                $hostStartUrl,
                $sch->zoom_join_url ?? '—',
                $meetingId,
                $standby,
                $recUrl,
                $sch->zoom_recording_password ?? '—',
            ];
        }

        $filename = 'Schedule_Classes_' . date('Y-m-d_His') . '.xlsx';

        return \App\Services\SimpleXlsxExporter::download(
            $filename,
            $columns,
            $columnWidths,
            $rows,
            'Scheduled Classes'
        );
    }
}
	