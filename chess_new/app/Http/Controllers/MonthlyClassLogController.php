<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Batch;


use App\Models\Coach;
use Illuminate\Support\Facades\DB;

class MonthlyClassLogController extends Controller
{
   
public function index(Request $request)
{
    $query = Schedule::with(['user', 'batch', 'class'])
        ->orderBy('schedule_date', 'desc');

    if (auth()->user()->user_type == 'coach') {
        $query->where('user_id', auth()->id());
    }

    if ($request->coach) {
        $query->where('user_id', $request->coach);
    }

    if ($request->batch) {
        $query->where('batch_id', $request->batch);
    }

    if ($request->month) {
        $query->whereMonth('schedule_date', $request->month);
    }

    if ($request->year) {
        $query->whereYear('schedule_date', $request->year);
    }

    if ($request->date) {
        $query->whereDate('schedule_date', $request->date);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    // Summary stats (unfiltered by pagination, but filtered by above)
    $summaryQuery = clone $query;
    $totalLogs    = $summaryQuery->count();
    $completedLogs = (clone $query)->where('status', 'completed')->count();
    $cancelledLogs = (clone $query)->whereIn('status', ['cancelled_by_coach','cancelled_by_student','admin_cancelled'])->count();
    $pendingLogs   = (clone $query)->where('status', 'pending')->count();

    $logs = $query->paginate(20)->withQueryString();

    $coaches = User::whereIn('id', Schedule::select('user_id'))->get();

    if (auth()->user()->user_type == 'coach') {
        $coach = Coach::where('user_id', auth()->id())->first();
        $assignedBatchIds = $coach
            ? DB::table('coach_batches')->where('coach_id', $coach->id)->pluck('batch_id')->toArray()
            : [];
        $scheduleBatchIds = Schedule::where('user_id', auth()->id())
            ->whereNotNull('batch_id')
            ->distinct()
            ->pluck('batch_id')
            ->toArray();

        $batchIds = array_unique(array_merge($assignedBatchIds, $scheduleBatchIds));
        $batches  = Batch::whereIn('id', $batchIds)->orderBy('batch_name')->get();
    } else {
        $batches = Batch::orderBy('batch_name')->get();
    }

    $yearsQuery = Schedule::selectRaw('YEAR(schedule_date) as year')
                    ->whereNotNull('schedule_date')
                    ->distinct()
                    ->orderByDesc('year');

    if (auth()->user()->user_type == 'coach') {
        $yearsQuery->where('user_id', auth()->id());
    }

    $years = $yearsQuery->pluck('year');

    return view(
        'admin.monthly-class-logs.index',
        compact('logs', 'coaches', 'batches', 'years', 'totalLogs', 'completedLogs', 'cancelledLogs', 'pendingLogs')
    );
}
}
