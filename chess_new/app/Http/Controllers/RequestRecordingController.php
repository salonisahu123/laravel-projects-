<?php

namespace App\Http\Controllers;
use App\Models\Schedule;
use App\Models\CoachClass;
use App\Models\RequestRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;

class RequestRecordingController extends Controller
{
    // Show login page
// public function showAllRecording()
// {
//     $query = \DB::table('request_recordings')
//         ->join('schedules', 'request_recordings.schedule_id', '=', 'schedules.id')
//         ->join('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
//         ->join('users', 'request_recordings.user_id', '=', 'users.id')
//         ->select(
//             'schedules.class_name',
//             'schedules.schedule_date',
//             'schedules.schedule_time',
//             'users.*',
//             'request_recordings.*'
//         )
//         ->orderBy('request_recordings.id', 'desc');

//     // ⭐ If coach login → show recordings related to their batch/class
//   // ⭐ If coach login → show only their class recordings
//     if (auth()->user()->user_type == 'coach') {
//         $query->where('coach_classes.user_id', auth()->id());
//     }

//     // ⭐ If client login → show ONLY approved recordings
//     if (auth()->user()->user_type == 'client') {
//         $query->where('request_recordings.status', 'approved');
//     }

//     $recordings = $query->get();

//     return view('admin.recording-data', compact('recordings'));
// }

// public function showAllRecording()
// {
//     $query = \DB::table('request_recordings')
//         ->join('schedules', 'request_recordings.schedule_id', '=', 'schedules.id')
//         ->join('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
//         ->join('users', 'request_recordings.user_id', '=', 'users.id')
//         ->select(
//             'schedules.class_name',
//             'schedules.schedule_date',
//             'schedules.schedule_time',
//             'users.*',
//             'request_recordings.*'
//         )
//         ->orderBy('request_recordings.id', 'desc');

//     // Admin sees all recordings
//     if (Auth::user()->user_type == 'admin') {

//         $recordings = $query->get();

//     } else {

//         $roleId = Auth::user()->staffDetail->role_id;

//         $permission = Permission::where('role_id', $roleId)->first();

//         // View all recordings
//         if ($permission && $permission->request_class_view_all == 1) {

//             $recordings = $query->get();

//         }

//         // View only own recordings
//         elseif ($permission && $permission->request_class_view == 1) {

//             $recordings = $query
//                 ->where('schedules.auth_id', Auth::id())
//                 ->get();

//         }

//         // No permission
//         else {

//             $recordings = collect();
//         }
//     }

//     // Coach sees only his classes
//     if (Auth::user()->user_type == 'coach') {

//         $recordings = $query
//             ->where('coach_classes.user_id', Auth::id())
//             ->get();
//     }

//     // Client sees only approved recordings
//     if (Auth::user()->user_type == 'client') {

//         $recordings = $query
//             ->where('request_recordings.status', 'approved')
//             ->get();
//     }

//     return view('admin.recording-data', compact('recordings'));
// }
public function showAllRecording()
{
    $query = \DB::table('request_recordings')
        ->join('schedules', 'request_recordings.schedule_id', '=', 'schedules.id')
        ->join('coach_classes', 'schedules.class_id', '=', 'coach_classes.id')
        ->join('users', 'request_recordings.user_id', '=', 'users.id')
        ->leftJoin('students', 'users.id', '=', 'students.user_id')
        ->select(
            'schedules.class_name',
            'schedules.schedule_date',
            'schedules.schedule_time',
            'users.*',
            'request_recordings.*'
        )
        ->orderBy('request_recordings.id', 'desc');

    // Admin sees all recordings
    if (Auth::user()->user_type == 'admin') {

        $recordings = $query->get();
    }

    // Coach sees only his class recordings
    elseif (Auth::user()->user_type == 'coach') {

        $recordings = $query
            ->where('coach_classes.user_id', Auth::id())
            ->get();
    }
    
     elseif (Auth::user()->user_type == 'student') {

        $recordings = $query
            ->where('request_recordings.user_id', Auth::id())
            ->get();
    }

    // Client sees only approved recordings
    elseif (Auth::user()->user_type == 'client') {

        $recordings = $query
            ->where('request_recordings.status', 'approved')
            ->get();
    }

    // Staff permission wise
    else {

        $roleId = Auth::user()->staffDetail->role_id;

        $permission = Permission::where('role_id', $roleId)->first();

        // Staff can view all recordings
        if ($permission && $permission->request_class_view_all == 1) {

            $recordings = $query->get();
        }

        // Staff can view only recordings of students added by them
        elseif ($permission && $permission->request_class_view == 1) {

            $recordings = $query
                ->where('students.auth_id', Auth::id())
                ->get();
        }

        // No permission
        else {

            $recordings = collect();
        }
    }

    return view('admin.recording-data', compact('recordings'));
}


  public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    $recording = RequestRecording::findOrFail($id);
    $recording->update(['status' => $request->status]);

    return back()->with('success', 'Recording request ' . ucfirst($request->status) . ' successfully ✅');
}



public function storeUploadedRecording(Request $request, $id)
{
    $request->validate([
        'recording_file' =>'required|url',
        'passcode' =>'nullable',
    ]);

    try {
        $recording = RequestRecording::findOrFail($id);

        if ($recording->status !== 'approved') {
            return redirect()->back()->with('error', 'Recording must be approved before uploading.');
        }

            // ✅ Update database record
            $recording->update([
                'recording_path' => $request->recording_file,
                 'passcode' => $request->passcode,
                'status' => 'uploaded',
            ]);


        return redirect()->route('student.showAllRecording')->with('success', 'Recording uploaded successfully ✅');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error uploading file: ' . $e->getMessage());
    }
}

public function destroy($id)
{
    $rec = RequestRecording::findOrFail($id);

    $rec->delete();

    return back()->with('success', 'Recording request deleted successfully');
}


}
