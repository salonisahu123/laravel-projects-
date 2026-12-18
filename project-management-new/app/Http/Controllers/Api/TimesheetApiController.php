<?php
namespace App\Http\Controllers\Api;

use App\Models\Label;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Timesheet;
use Carbon\Carbon;

class TimesheetApiController extends Controller
{

public function getTimesheetData(Request $request)
{
    $user_id = $request->user_id;
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    $timesheets = Timesheet::where('auth_id', $user_id)
        ->whereBetween('created_at', [$start_date, $end_date])
        ->with(['user', 'task'])
        ->get();

    $calendarEvents = $timesheets->map(function ($item) {
        $startDate = Carbon::parse($item->created_at)->format('Y-m-d') . 'T' . $item->start_time;
        $endDate = Carbon::parse($item->created_at)->format('Y-m-d') . 'T' . $item->end_time;

        return [
            'id' => $item->id,
            'title' => $item->task->title ?? 'N/A',
            'start' => $startDate,
            'end' => $endDate,
'description' => strip_tags($item->task->description ?? 'No Task'),
            'name' => $item->user->name ?? 'No Name',
                        'total_time_each' => $item->total_time_each ?? 'No Time',

            'document' => $item->document ? asset($item->document) : null,
        ];
    });

    // Optional summary: total working time per day
    $summary = $timesheets->groupBy(function ($item) {
        return Carbon::parse($item->created_at)->format('Y-m-d');
    })->map(function ($group) {
        $totalSeconds = $group->reduce(function ($carry, $item) {
            $start = strtotime($item->start_time);
            $end = strtotime($item->end_time);
            return $carry + ($end - $start);
        }, 0);

        return [
            'date' => $group->first()->created_at->format('Y-m-d'),
            'total_time' => $totalSeconds
        ];
    })->values();

    return response()->json([
        'events' => $calendarEvents,
        'all' => $summary
    ]);
}

}