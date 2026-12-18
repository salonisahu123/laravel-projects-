<?php

namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use App\Models\Course;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LabItem;
use App\Models\LibraryBook;
use App\Models\Location;
use App\Models\NoticeEvent;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalIntake = (int) Course::sum('intake_capacity');
        $totalStudents = Student::count();
        $overdueTasks = Task::where('status', '!=', 'completed')->whereDate('to_date', '<', today())->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();
        $pendingOnlyTasks = Task::where('status', 'pending')->count();
        $completedTasks = Task::where('status', 'completed')->count();

        $stats = [
            'students' => $totalStudents,
            'total_intake' => $totalIntake,
            'seat_fill_pct' => $totalIntake > 0 ? round(($totalStudents / $totalIntake) * 100, 1) : 0,
            'enquiries' => AdmissionEnquiry::count(),
            'new_enquiries' => AdmissionEnquiry::where('status', 'new')->count(),
            'admitted_enquiries' => AdmissionEnquiry::where('status', 'admitted')->count(),
            'faculty' => Employee::count(),
            'labs' => Location::count(),
            'lab_rooms' => Location::where('location_type', 'laboratory')->count(),
            'courses' => Course::count(),
            'pending_tasks' => Task::where('status', '!=', 'completed')->count(),
            'overdue_tasks' => $overdueTasks,
            'books' => LibraryBook::count(),
            'book_copies' => (int) LibraryBook::sum('total_copies'),
            'lab_alerts' => LabItem::whereIn('condition_status', ['low_stock', 'expired', 'needs_repair'])->count(),
            'open_tickets' => Ticket::where('status', '!=', 'closed')->count(),
        ];

        $courses = Course::withCount('students')->orderBy('id')->get();

        // Department-wise analytics for Bar Chart
        $departments = Department::withCount('employees')->orderBy('id')->get();
        $deptChart = [
            'labels' => $departments->pluck('dept_name')->map(fn ($n) => str_replace('Pharmaceutical ', 'Pharm. ', $n))->values(),
            'faculty' => $departments->pluck('employees_count')->values(),
            'lab_items' => $departments->map(fn ($d) => LabItem::where('department_id', $d->id)->count())->values(),
            'subjects' => $departments->map(fn ($d) => Subject::where('department_id', $d->id)->count())->values(),
        ];

        // Task status analytics for Doughnut Chart
        $taskChart = [
            'overdue' => $overdueTasks,
            'pending' => max(0, $pendingOnlyTasks - $overdueTasks),
            'in_progress' => $inProgressTasks,
            'completed' => $completedTasks,
        ];

        $alertLabItems = LabItem::with('location')
            ->where(function ($q) {
                $q->whereIn('condition_status', ['low_stock', 'expired', 'needs_repair'])
                    ->orWhere(function ($q2) {
                        $q2->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDays(30));
                    });
            })
            ->orderBy('expiry_date')
            ->take(5)
            ->get();

        $recentEnquiries = AdmissionEnquiry::latest()->take(5)->get();
        $recentTickets = Ticket::with('location')->where('status', '!=', 'closed')->latest()->take(4)->get();
        $upcomingNotices = NoticeEvent::latest()->take(4)->get();

        return view('dashboard.index', compact(
            'stats',
            'courses',
            'deptChart',
            'taskChart',
            'alertLabItems',
            'recentEnquiries',
            'recentTickets',
            'upcomingNotices'
        ));
    }

    public function pendingTasks(Request $request): View
    {
        $filterType = $request->input('filter_type', 'location');
        $locationId = $request->input('location_id', '');
        $departmentId = $request->input('department_id', '');

        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('dept_name')->get();

        $categories = TaskCategory::with(['tasks' => function ($q) use ($filterType, $locationId, $departmentId) {
            $q->with('location')->where('status', '!=', 'completed');
            if ($filterType === 'location' && $locationId && $locationId !== 'all') {
                $q->where('location_id', $locationId);
            }
            if ($filterType === 'department' && $departmentId && $departmentId !== 'all') {
                $q->where('department_id', $departmentId);
            }
            $q->orderBy('to_date');
        }])->where('is_active', true)->orderBy('sort_order')->get();

        return view('dashboard.pending-tasks', compact(
            'filterType',
            'locationId',
            'departmentId',
            'locations',
            'departments',
            'categories'
        ));
    }
}
