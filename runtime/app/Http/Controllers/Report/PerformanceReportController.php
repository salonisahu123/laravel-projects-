<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Department;
use App\Models\PerformanceAppraisalPeriod;
use App\Models\PerformanceGoal;
use App\Models\PerformanceReview;
use App\Models\PerformanceGoalScore;
use Illuminate\Support\Facades\Auth;

class PerformanceReportController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('active_business_id') 
            ?: (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    /**
     * Performance Summary Report
     */
    public function summary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $periods = PerformanceAppraisalPeriod::where('business_id', $businessId)
            ->orderBy('id', 'asc')
            ->get();

        $selectedPeriodId = $request->input('period_id', $periods->where('status', 'active')->first()?->id ?? $periods->first()?->id);

        $locations = Location::where('business_id', $businessId)->get();
        if ($locations->isEmpty()) {
            $locations = Location::all();
        }

        $departments = Department::where('business_id', $businessId)->get();
        if ($departments->isEmpty()) {
            $departments = Department::all();
        }

        $query = PerformanceReview::where('business_id', $businessId)
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'reviewer',
                'appraisalPeriod',
                'goalScores'
            ]);

        if ($selectedPeriodId && $selectedPeriodId !== 'All') {
            $query->where('appraisal_period_id', $selectedPeriodId);
        }

        if ($request->filled('rating_band') && $request->rating_band !== 'All') {
            $query->where('rating_band', 'like', $request->rating_band . '%');
        }

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        if ($request->filled('location_id') && $request->location_id !== 'All') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'All') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('employee_search')) {
            $search = trim($request->employee_search);
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Export Excel
        if ($request->has('export') && $request->export === 'excel') {
            $reviews = $query->orderBy('final_score', 'desc')->get();
            $periodObj = $periods->firstWhere('id', $selectedPeriodId);
            $periodTitle = $periodObj ? $periodObj->period_name : 'All Periods';
            $filename = "Performance_Summary_" . date('Y_m_d_His') . ".xls";

            return response()->view('admin.report.performance_summary.excel', compact('reviews', 'business', 'periodTitle'))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        $reviews = $query->orderBy('final_score', 'desc')->get();

        // Summary KPI Stats
        $totalEvaluated = $reviews->count();
        $avgScore = $totalEvaluated > 0 ? round($reviews->avg('final_score'), 1) : 0;
        $topPerformers = $reviews->filter(function($r) {
            return str_starts_with($r->rating_band ?? '', 'A');
        })->count();
        $pendingReviews = $reviews->where('status', 'In Review')->count();

        return view('admin.report.performance_summary.index', compact(
            'reviews',
            'periods',
            'selectedPeriodId',
            'locations',
            'departments',
            'totalEvaluated',
            'avgScore',
            'topPerformers',
            'pendingReviews'
        ));
    }

    /**
     * Goal Score Summary Report
     */
    public function scoreSummary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $periods = PerformanceAppraisalPeriod::where('business_id', $businessId)
            ->orderBy('id', 'asc')
            ->get();

        $selectedPeriodId = $request->input('period_id', $periods->where('status', 'active')->first()?->id ?? $periods->first()?->id);

        $locations = Location::where('business_id', $businessId)->get();
        if ($locations->isEmpty()) {
            $locations = Location::all();
        }

        $departments = Department::where('business_id', $businessId)->get();
        if ($departments->isEmpty()) {
            $departments = Department::all();
        }

        $categories = [
            'Sales & Revenue',
            'Customer Service',
            'Operations',
            'Quality & Compliance',
            'Learning & Leadership'
        ];

        $query = PerformanceGoalScore::where('business_id', $businessId)
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'review.appraisalPeriod',
                'goal'
            ]);

        if ($selectedPeriodId && $selectedPeriodId !== 'All') {
            $query->whereHas('review', function ($q) use ($selectedPeriodId) {
                $q->where('appraisal_period_id', $selectedPeriodId);
            });
        }

        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        if ($request->filled('achievement_level') && $request->achievement_level !== 'All') {
            $query->where('achievement_level', $request->achievement_level);
        }

        if ($request->filled('location_id') && $request->location_id !== 'All') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'All') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('employee_search')) {
            $search = trim($request->employee_search);
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Export Excel
        if ($request->has('export') && $request->export === 'excel') {
            $goalScores = $query->orderBy('score', 'desc')->get();
            $periodObj = $periods->firstWhere('id', $selectedPeriodId);
            $periodTitle = $periodObj ? $periodObj->period_name : 'All Periods';
            $filename = "Goal_Score_Summary_" . date('Y_m_d_His') . ".xls";

            return response()->view('admin.report.score_summary.excel', compact('goalScores', 'business', 'periodTitle'))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        $goalScores = $query->orderBy('score', 'desc')->paginate(50)->withQueryString();

        // Summary KPI Stats
        $allScores = (clone $query)->get();
        $totalGoalEvaluations = $allScores->count();
        $avgGoalScore = $totalGoalEvaluations > 0 ? round($allScores->avg('score'), 1) : 0;
        $exceededCount = $allScores->where('achievement_level', 'Exceeded Target')->count();
        
        // Find best category
        $categoryAvgs = $allScores->groupBy('category')->map(function($items) {
            return $items->avg('score');
        });
        $topCategory = $categoryAvgs->sortDesc()->keys()->first() ?? 'Sales & Revenue';

        return view('admin.report.score_summary.index', compact(
            'goalScores',
            'periods',
            'selectedPeriodId',
            'locations',
            'departments',
            'categories',
            'totalGoalEvaluations',
            'avgGoalScore',
            'exceededCount',
            'topCategory'
        ));
    }
}
