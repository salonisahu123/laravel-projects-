<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Batch;
use App\Models\BatchSchedule;

class BatchController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type == 'admin') {

            $batches = Batch::with('schedules')->latest()->get();
        } else {

            $permission = $user->staffDetail?->role?->permission;

            if ($permission?->batch_view_all) {

                $batches = Batch::with('schedules')->latest()->get();
            } elseif ($permission?->batch_view) {

                $batches = Batch::with('schedules')
                    ->where('auth_id', $user->id)
                    ->latest()
                    ->get();
            } else {

                $batches = collect();
            }
        }

        return view('admin.batch.index', compact('batches'));
    }

    public function forceGenerateClasses(\App\Services\ClassScheduleService $scheduleService)
    {
        if (Auth::user()->user_type !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        try {
            $results = $scheduleService->syncAll();
            $totalGen = array_sum(array_column($results, 'generated'));
            $totalUpd = array_sum(array_column($results, 'updated'));
            return back()->with('success', "Automation executed successfully! {$totalGen} classes generated, {$totalUpd} updated.");
        } catch (\Exception $e) {
            return back()->with('error', 'Automation failed: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'batch_name'  => 'required|string|max:255',
            'days'        => 'required|array|min:1',
            'days.*'      => 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',
            'start_time'  => 'required',
            'end_time'    => 'required|after:start_time',
        ]);

        $batch = Batch::create([
            'batch_name' => $request->batch_name,
            'auth_id'    => auth()->id(),
        ]);

        foreach ($request->days as $day) {
            BatchSchedule::create([
                'batch_id'   => $batch->id,
                'day'        => $day,
                'start_time' => $request->start_time,
                'end_time'   => $request->end_time,
            ]);
        }

        // Auto-generate upcoming classes for this new batch immediately
        try {
            app(\App\Services\ClassScheduleService::class)->syncBatch($batch->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-generate classes for new batch #{$batch->id}: " . $e->getMessage());
        }

        return redirect()
            ->route('batch.index')
            ->with('success', 'Batch added successfully 🎉');
    }

    public function edit($id)
    {
        $batch = Batch::with('schedules')->findOrFail($id);
        return response()->json($batch);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'batch_name'  => 'required|string|max:255',
            'days'        => 'required|array|min:1',
            'days.*'      => 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun',
            'start_time'  => 'required',
            'end_time'    => 'required|after:start_time',
        ]);

        $batch = Batch::findOrFail($id);
        $batch->update([
            'batch_name' => $request->batch_name,
        ]);

        $batch->schedules()->delete();

        foreach ($request->days as $day) {
            BatchSchedule::create([
                'batch_id'   => $batch->id,
                'day'        => $day,
                'start_time' => $request->start_time,
                'end_time'   => $request->end_time,
            ]);
        }

        // Automatically sync & refresh all upcoming schedules for this batch (timing, days, zoom, coach)
        try {
            app(\App\Services\ClassScheduleService::class)->syncBatch($batch->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-sync classes for updated batch #{$batch->id}: " . $e->getMessage());
        }

        return redirect()->route('batch.index')->with('success', 'Batch updated successfully! ✏️');
    }

    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        
        // Delete all generated classes for this batch
        $pendingSchedules = \App\Models\Schedule::where('batch_id', $batch->id)->get();
        $zoom = new \App\Services\ZoomService();

        foreach ($pendingSchedules as $schedule) {
            try {
                if ($schedule->zoom_meeting_id) {
                    $zoom->deleteMeeting($schedule->zoom_meeting_id);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to delete Zoom meeting for schedule ' . $schedule->id . ': ' . $e->getMessage());
            }
            $schedule->delete();
        }
        
        $batch->delete();
        
        return back()->with('success', 'Batch deleted 🗑️');
    }
}
