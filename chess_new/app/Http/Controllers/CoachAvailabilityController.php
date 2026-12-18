<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Coach;
use App\Models\CoachAvailability;

class CoachAvailabilityController extends Controller
{
    public function index()
    {
        $coach = Coach::where('user_id', Auth::id())->firstOrFail();

        $availabilities = $coach->availabilities()
            ->orderBy('date')
            ->get();

        return view('coach.availability.index', compact(
            'coach',
            'availabilities'
        ));
    }

    public function store(Request $request)
    {
        $coach = Coach::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'reason' => 'nullable|string|max:255',
        ], [
            'date.after' => 'You cannot mark non-availability for today or past dates. Please select a future date.',
            'end_time.after' => 'End time must be after start time.',
        ]);

        CoachAvailability::updateOrCreate(
            [
                'coach_id' => $coach->id,
                'date' => $request->date,
            ],
            [
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'reason' => $request->reason,
                'assigned_to_coach_id' => null,
            ]
        );

        // Auto-sync schedules for this coach's batches
        try {
            app(\App\Services\ClassScheduleService::class)->syncCoach($coach->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-sync schedules for coach non-availability #{$coach->id}: " . $e->getMessage());
        }

        return back()->with('success', 'Non-availability saved successfully.');
    }

    public function update(Request $request, $id)
    {
        $coach = Coach::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'reason' => 'nullable|string|max:255',
        ], [
            'date.after' => 'You cannot mark non-availability for today or past dates. Please select a future date.',
            'end_time.after' => 'End time must be after start time.',
        ]);

        $availability = CoachAvailability::where('coach_id', $coach->id)
            ->findOrFail($id);

        $availability->update([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'reason' => $request->reason,
            'assigned_to_coach_id' => null,
        ]);

        // Auto-sync schedules for this coach's batches
        try {
            app(\App\Services\ClassScheduleService::class)->syncCoach($coach->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-sync schedules for coach non-availability #{$coach->id}: " . $e->getMessage());
        }

        return redirect()
            ->route('coach.availability')
            ->with('success', 'Non-availability updated successfully.');
    }

    public function destroy($id)
    {
        $coach = Coach::where('user_id', Auth::id())->firstOrFail();

        $availability = CoachAvailability::where('coach_id', $coach->id)
            ->findOrFail($id);

        $availability->delete();

        // Auto-sync schedules for this coach's batches
        try {
            app(\App\Services\ClassScheduleService::class)->syncCoach($coach->id);
        } catch (\Throwable $e) {
            \Log::warning("Failed to auto-sync schedules for coach non-availability #{$coach->id}: " . $e->getMessage());
        }

        return redirect()
            ->route('coach.availability')
            ->with('success', 'Non-availability deleted successfully.');
    }

    public function adminIndex(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $selectedCoachId = $request->input('coach_id', 'all');

        $coaches = Coach::orderBy('full_name')->get();

        $query = Coach::query()->with(['availabilities' => function($q) use ($date) {
            $q->where('date', $date);
        }])->orderBy('full_name');

        if ($selectedCoachId !== 'all') {
            $query->where('id', $selectedCoachId);
        }

        $filteredCoaches = $query->paginate(10)->withQueryString();

        // Calculate progress bar percentages across 24 hours (1440 minutes)
        $totalDayMinutes = 24 * 60; // 1440

        foreach ($filteredCoaches as $coach) {
            foreach ($coach->availabilities as $av) {
                $startTimeParts = explode(':', $av->start_time);
                $endTimeParts = explode(':', $av->end_time);
                
                $startMinutes = ((int)$startTimeParts[0] * 60) + (int)($startTimeParts[1] ?? 0);
                $endMinutes = ((int)$endTimeParts[0] * 60) + (int)($endTimeParts[1] ?? 0);

                // Clamp to 24 hours
                $startMinutes = max(0, min($startMinutes, $totalDayMinutes));
                $endMinutes = max(0, min($endMinutes, $totalDayMinutes));

                if ($endMinutes > $startMinutes) {
                    $duration = $endMinutes - $startMinutes;
                    $av->left_percent = ($startMinutes / $totalDayMinutes) * 100;
                    $av->width_percent = ($duration / $totalDayMinutes) * 100;
                } else {
                    $av->left_percent = 0;
                    $av->width_percent = 0;
                }
            }
        }

        return view('admin.coach-availability.index', compact(
            'coaches',
            'filteredCoaches',
            'date',
            'selectedCoachId'
        ));
    }
}
