<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Timesheet;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile and comprehensive workload.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $user->load(['role', 'department', 'company']);

        // TASKS (Assigned to user or Authored by user)
        $tasks = Task::with(['project', 'label', 'assignee'])
            ->where(function ($q) use ($user) {
                $q->where('assign_to', $user->id)
                  ->orWhere('auth_id', $user->id);
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'task_page');

        // TICKETS (Assigned to staff or Created by user)
        $tickets = Ticket::with(['user', 'project'])
            ->where(function ($q) use ($user) {
                $q->where('staff_id', $user->id)
                  ->orWhere('auth_id', $user->id)
                  ->orWhereJsonContains('assigned_staff_ids', (int)$user->id);
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'ticket_page');

        // LEADS (Authored by or Owned by user)
        $leads = Lead::with(['status', 'source', 'label'])
            ->where(function ($q) use ($user) {
                $q->where('auth_id', $user->id)
                  ->orWhere('lead_owner_id', $user->id);
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'lead_page');

        // PROJECTS (Authored or Member)
        $projects = Project::with(['client', 'label'])
            ->where(function ($q) use ($user) {
                $q->where('auth_id', $user->id)
                  ->orWhereHas('members', fn($m) => $m->where('users.id', $user->id));
            })
            ->orderByDesc('updated_at')
            ->paginate(10, ['*'], 'project_page');

        // TIMESHEETS (Logged by user)
        $timesheets = Timesheet::with(['task.project'])
            ->where('auth_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'timesheet_page');

        // SUMMARY METRICS & COUNTERS
        $totalProjectsCount = Project::where(function ($q) use ($user) {
            $q->where('auth_id', $user->id)
              ->orWhereHas('members', fn($m) => $m->where('users.id', $user->id));
        })->count();

        $allTasksQuery = Task::where(function ($q) use ($user) {
            $q->where('assign_to', $user->id)
              ->orWhere('auth_id', $user->id);
        });
        $totalTasksCount = (clone $allTasksQuery)->count();
        $completedTasksCount = (clone $allTasksQuery)->whereIn('status', ['completed', 'done'])->count();
        $pendingTasksCount = (clone $allTasksQuery)->whereNotIn('status', ['completed', 'done'])->count();

        $allTicketsQuery = Ticket::where(function ($q) use ($user) {
            $q->where('staff_id', $user->id)
              ->orWhere('auth_id', $user->id)
              ->orWhereJsonContains('assigned_staff_ids', (int)$user->id);
        });
        $totalTicketsCount = (clone $allTicketsQuery)->count();
        $resolvedTicketsCount = (clone $allTicketsQuery)->whereIn('status', ['closed', 'resolved'])->count();
        $openTicketsCount = (clone $allTicketsQuery)->whereNotIn('status', ['closed', 'resolved'])->count();

        $totalLeadsCount = Lead::where(function ($q) use ($user) {
            $q->where('auth_id', $user->id)
              ->orWhere('lead_owner_id', $user->id);
        })->count();

        $allTimesheets = Timesheet::where('auth_id', $user->id)->get();
        $totalHours = 0;
        foreach ($allTimesheets as $ts) {
            $val = trim((string)$ts->total_time_each);
            if (is_numeric($val)) {
                $totalHours += (float)$val;
            } elseif (preg_match('/^(\d+):(\d+)$/', $val, $m)) {
                $totalHours += (int)$m[1] + ((int)$m[2] / 60);
            }
        }
        $totalTimesheetHours = round($totalHours, 1);

        return view('profile.index', compact(
            'user',
            'tasks',
            'tickets',
            'leads',
            'projects',
            'timesheets',
            'totalProjectsCount',
            'totalTasksCount',
            'completedTasksCount',
            'pendingTasksCount',
            'totalTicketsCount',
            'resolvedTicketsCount',
            'openTicketsCount',
            'totalLeadsCount',
            'totalTimesheetHours'
        ));
    }

    /**
     * Update user profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'mobile_no' => 'nullable|string|max:20',
            'gender'    => 'nullable|string|max:20',
            'address'   => 'nullable|string|max:500',
            'bio'       => 'nullable|string|max:1000',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile_no = $request->mobile_no;
        $user->gender = $request->gender;
        $user->address = $request->address;
        $user->bio = $request->bio;

        if ($request->hasFile('image')) {
            if ($user->image) {
                $oldPath = public_path('uploads/employees/' . $user->image);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/employees'), $filename);
            $user->image = $filename;
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Your profile details have been updated successfully!');
    }

    /**
     * Change user password from profile page.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->to(route('profile') . '#security')
                ->withErrors(['current_password' => 'Current password does not match our records.'])
                ->with('active_tab', 'security');
        }

        $user->password = Hash::make($request->new_password);
        $user->password_word = $request->new_password;
        $user->save();

        return redirect()->to(route('profile') . '#security')
            ->with('success', 'Your password has been changed successfully!')
            ->with('active_tab', 'security');
    }
}
