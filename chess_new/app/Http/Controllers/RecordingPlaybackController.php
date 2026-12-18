<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecordingPlaybackController extends Controller
{


    public function play($id)
    {
        $user = Auth::user();
        
        $schedule = Schedule::findOrFail($id);

        if (!$schedule->zoom_recording_url) {
            abort(404, 'Recording not found.');
        }

        // Basic Access Control
        if ($user->user_type == 'coach') {
            abort(403, 'Access denied. Recordings are not available for coach accounts.');
        }

        if ($user->user_type == 'student') {
            $student = \App\Models\Student::where('user_id', $user->id)->first();
            
            // Inactive or on hold students cannot view recordings
            if (!$student || in_array($student->status, ['inactive', 'hold'])) {
                abort(403, 'Access denied. Your account is currently inactive or on hold.');
            }

            if (!$student->canAccessScheduleRecording($schedule)) {
                abort(403, 'Access denied. You do not have permission to view this recording.');
            }
        }

        return view('recording.play', compact('schedule'));
    }
}
