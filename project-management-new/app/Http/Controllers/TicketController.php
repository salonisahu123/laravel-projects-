<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Feedback;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Project;
use App\Models\Department;
use App\Models\Permission;
use App\Services\TicketMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TicketController extends Controller
{
    /*
    |---------------------------------
    | INDEX
    |---------------------------------
    */
public function index()
{
    $authUser = Auth::user();
    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    $query = Ticket::with(['creator', 'staff', 'project', 'department'])
        ->orderBy('id', 'desc');

    // 🔥 Permission fetch (ClientController style)
    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $targetCompanyId) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $targetCompanyId);
        })
        ->first();

    // ✅ ADMIN Global View → ALL TICKETS
    if ($authUser->is_admin == 'ADM' && $isGlobal) {

        $employees = User::where('is_admin', 'EMP')->get();

    }
    // 🔥 ADMIN Scoped or COMPANY or ALL TICKET VIEW
    elseif ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->all_ticket_view == 2)) {

        $query->where('company_id', $targetCompanyId);
        $employees = User::where('is_admin', 'EMP')->where('company_id', $targetCompanyId)->get();

    }
    // 🔥 OWN + ASSIGNED ONLY (safe fallback)
    elseif ($permission && $permission->ticket_show == 2) {

        $query->where('company_id', $targetCompanyId)
              ->where(function ($q) use ($authUser) {
                  $q->where('auth_id', $authUser->id)
                    ->orWhere('staff_id', $authUser->id)
                    ->orWhereJsonContains('assigned_staff_ids', (int)$authUser->id)
                    ->orWhereJsonContains('assigned_staff_ids', (string)$authUser->id);
              });
        $employees = User::where('is_admin', 'EMP')->where('company_id', $targetCompanyId)->get();

    }
    // ❌ NO PERMISSION
    else {
        $query->whereRaw('1=0');
        $employees = collect();
    }
 

    $tickets = $query->orderBy('id', 'asc')->get();

    return view('ticket.index', compact('tickets','employees'));
}

    public function getClientProjects(Request $request)
    {
        $user = Auth::user();

        $projects = Project::where('project_type', 'client')
            ->where('auth_id', $user->id)
            ->get();

        return response()->json($projects);
    }

    public function getDepartments()
{
    try {
        $departments = Department::select('id','dept_name')->get();

        return response()->json($departments);

    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

public function getAssignData(Request $request)
{
    $deptId = $request->department_id;
    if (!$deptId) {
        $firstDept = Department::first();
        $deptId = $firstDept ? $firstDept->id : null;
    }

    $department = $deptId ? Department::find($deptId) : null;

    if (!$department) {
        $users = User::where('is_admin', 'EMP')
            ->when($request->filled('auth_id'), function ($q) use ($request) {
                $q->where('id', '!=', $request->auth_id);
            })
            ->withCount(['tickets as ticket_count' => function ($q) {
                $q->whereIn('status', ['pending', 'assigned', 'in_progress']);
            }])
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'type' => 'employee',
            'department_name' => 'General',
            'users' => $users
        ]);
    }

    // CLIENT CASE
    if ($department->dept_code == 'client') {
        $project = Project::with('client')->find($request->project_id);

        return response()->json([
            'type' => 'client',
            'department_name' => $department->dept_name,
            'project_name' => $project->project_name ?? '',
            'client' => [
                'id' => $project->client->id ?? '',
                'name' => $project->client->name ?? ''
            ]
        ]);
    }

    // EMPLOYEE CASE
    // Fetch employees for this department, plus unassigned staff (department_id IS NULL)
    // with matched department employees listed first
    $users = User::where('is_admin', 'EMP')
        ->where(function ($q) use ($department) {
            $q->where('department_id', $department->id)
              ->orWhereNull('department_id');
        })
        ->when($request->filled('auth_id'), function ($q) use ($request) {
            $q->where('id', '!=', $request->auth_id);
        })
        ->withCount(['tickets as ticket_count' => function ($q) {
            $q->whereIn('status', ['pending', 'assigned', 'in_progress']);
        }])
        ->orderByRaw("CASE WHEN department_id = ? THEN 0 ELSE 1 END", [$department->id])
        ->orderBy('name', 'asc')
        ->get();

    // Fallback: If department has 0 assigned employees, fetch all EMP employees so list is never empty
    if ($users->isEmpty()) {
        $users = User::where('is_admin', 'EMP')
            ->when($request->filled('auth_id'), function ($q) use ($request) {
                $q->where('id', '!=', $request->auth_id);
            })
            ->withCount(['tickets as ticket_count' => function ($q) {
                $q->whereIn('status', ['pending', 'assigned', 'in_progress']);
            }])
            ->orderBy('name', 'asc')
            ->get();
    }

    // Attach readable department name for each staff option
    $allDepts = Department::all()->keyBy('id');
    $users->transform(function ($u) use ($allDepts) {
        $dept = $u->department_id ? ($allDepts[$u->department_id] ?? null) : null;
        $u->dept_name = $dept ? $dept->dept_name : 'General';
        return $u;
    });

    return response()->json([
        'type' => 'employee',
        'department_name' => $department->dept_name,
        'users' => $users
    ]);
}

    /*
    |---------------------------------
    | CREATE
    |---------------------------------
    */
    public function create()
{
    $authUser = Auth::user();

    // 🔥 Permission fetch (same pattern as ClientController)
    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    // 🔥 Permission check (ticket_add)
    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->ticket_add == 2))) {
        abort(403, 'Unauthorized');
    }

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $projects = Project::latest()->get();
        $departments = Department::latest()->get();
        $employees = User::where('is_admin', 'EMP')->get();
    } else {
        $projects = Project::where('company_id', $targetCompanyId)->latest()->get();
        $departments = Department::where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
        })->latest()->get();
        $employees = User::where('is_admin', 'EMP')->where('company_id', $targetCompanyId)->get();
    }

    return view('ticket.create', compact('projects', 'departments', 'employees'));
}
    

    /*
    |---------------------------------
    | STORE
    |---------------------------------
    */
   public function store(Request $request)
{
    $user = Auth::user();

    // 🔥 Permission fetch (ClientController style)
    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $user->company_id);
        })
        ->first();

    // 🔥 Permission check (ticket_add)
    if (!($user->is_admin == 'ADM' || $user->is_admin == 'COM' || ($permission && $permission->ticket_add == 2))) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'title' => 'required',
        'department_id' => 'required',
        'priority' => 'required',
        'email' => 'required|email',
        'mobile_no' => 'required',
        'subject' => 'required',
        'description' => 'required',
        'project_id' => 'nullable',
    ]);

    $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

    $ticket = new Ticket();

    $ticket->title = $request->title;
    $ticket->priority = $request->priority;
    $ticket->subject = $request->subject;
    $ticket->description = $request->description;
    $ticket->company_id = $targetCompanyId;

    // creator
    $ticket->auth_id = $user->id;
    $ticket->created_by_role = $user->role_id;

    $department = Department::find($request->department_id);

    if ($department->dept_code == 'client') {
        $ticket->ticket_creator_id = 4;
    } elseif ($department->dept_code == 'high_auth') {
        $ticket->ticket_creator_id = 1;
    } else {
        $ticket->ticket_creator_id = 3;
    }

    // relations
    $ticket->project_id = $request->project_id;
    $ticket->department_id = $request->department_id;

    // contact
    $ticket->email = $request->email;
    $ticket->mobile_no = $request->mobile_no;

    if ($request->staff_id) {
        $ticket->assigned_by = $user->id;
        $ticket->status = 'assigned';
    } else {
        $ticket->status = 'pending';
    }

    // file
    if ($request->hasFile('file')) {
        $fileName = time() . '.' . $request->file('file')->extension();
        $request->file('file')->move(public_path('uploads/tickets'), $fileName);
        $ticket->file = $fileName;
    }

    // ticket id
    $ticket->ticket_id = 'TKT-' . time();

    $ticket->save();

    if ($ticket->staff_id) {
        $staff = User::find($ticket->staff_id);
        if ($staff) {
            TicketMailService::sendTicketAssignedEmail($ticket, $staff, $user->name);
        }
    }

    // ACTIVITY
    Activity::create([
        'auth_id' => $user->id,
        'company_id' => $user->company_id,
        'table_name' => 'tickets',
        'table_id' => $ticket->id,
        'operation' => 'create',
        'description' => 'Ticket created'
    ]);

    return redirect()->route('ticket.index')->with('success', 'Ticket created');
}

    /*
    |---------------------------------
    | ASSIGN / REASSIGN
    |---------------------------------
    */
public function assign(Request $request)
{
    $user = Auth::user();

    // 🔥 Permission fetch (ClientController style)
    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $user->company_id);
        })
        ->first();

    // 🔥 Permission check (ticket_edit used for assign/reassign)
    if (!($user->is_admin == 'ADM' || ($permission && $permission->ticket_edit == 2))) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }

    try {
        $ticket = Ticket::find($request->ticket_id);
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        }

        // Support both multiple staff_ids (group assignment) and single staff_id
        $staffIds = [];
        if ($request->has('staff_ids')) {
            $raw = $request->input('staff_ids');
            if (is_array($raw)) {
                $staffIds = array_filter(array_map('intval', $raw));
            } elseif (is_string($raw) && strlen(trim($raw)) > 0) {
                $staffIds = array_filter(array_map('intval', explode(',', $raw)));
            }
        }
        if (empty($staffIds) && $request->filled('staff_id')) {
            $staffIds = [(int)$request->staff_id];
        }

        $staffIds = array_values(array_unique($staffIds));
        $leadStaffId = !empty($staffIds) ? $staffIds[0] : null;

        $ticket->staff_id = $leadStaffId;
        $ticket->assigned_staff_ids = !empty($staffIds) ? $staffIds : null;
        $ticket->assigned_by = Auth::id();
        $ticket->status = 'assigned';
        $ticket->client_status = 'Assigned';
        if ($request->filled('department_id')) {
            $ticket->department_id = $request->department_id;
        }
        if ($request->filled('priority')) {
            $ticket->priority = $request->priority;
        }
        if ($request->filled('reason')) {
            $ticket->reassign_reason = $request->reason;
        }

        $ticket->save();
        $ticket->load(['staff', 'project']);

        // Send assignment email to EACH employee in the assigned group
        $assignedUsers = !empty($staffIds) ? User::whereIn('id', $staffIds)->get() : collect();
        foreach ($assignedUsers as $staff) {
            TicketMailService::sendTicketAssignedEmail($ticket, $staff, Auth::user()->name);
        }

        $assignedNames = $assignedUsers->pluck('name')->implode(', ');
        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => Auth::user()->company_id ?? null,
            'table_name' => 'tickets',
            'table_id' => $ticket->id,
            'operation' => 'assign',
            'description' => 'Ticket assigned to group of engineers: ' . ($assignedNames ?: 'None') . ' by ' . Auth::user()->name
        ]);

        return response()->json(['success' => true]);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Ticket assignment failed: ' . $e->getMessage(), ['exception' => $e]);
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
   
    /*
    |---------------------------------
    | STATUS FLOW
    |---------------------------------
    */
    public function updateStatus(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $user = Auth::user();

        $oldStatus = $ticket->status;
        $newStatus = $request->status;

        // START
        if ($newStatus == 'in_progress') {
            $ticket->started_at = $ticket->started_at ?? now();

            if (!$ticket->response_time) {
                $ticket->response_time = Carbon::parse($ticket->created_at)
                    ->diffInMinutes($ticket->started_at);
            }
        }

        // RESOLVED
        if ($newStatus == 'resolved') {
            $ticket->resolved_at = now();

            if ($ticket->started_at) {
                $ticket->total_time = Carbon::parse($ticket->started_at)
                    ->diffInMinutes($ticket->resolved_at);
            }
        }

        // CLOSED
        if ($newStatus == 'closed') {
            // Only restrict client portal users from closing other users' tickets
            if ($user->is_admin == 'CLI' && $ticket->auth_id && $ticket->auth_id != $user->id) {
                return response()->json(['error' => 'Only the ticket owner can close this ticket.'], 403);
            }

            $ticket->closed_at = now();
            if ($request->filled('close_reply')) {
                $ticket->close_reply = $request->close_reply;
            }
        }

      
        // REOPEN
        if ($newStatus == 'reopened') {

            $ticket->reopen_reason = $request->reopen_reason;
            $ticket->status = 'pending';
            $ticket->save();

            $notifyClient = filter_var($request->notify_client, FILTER_VALIDATE_BOOLEAN) || $request->notify_client == '1';
            $clientRemark = $request->client_remark ?? $request->reopen_reason ?? null;

            if (!empty($clientRemark)) {
                Feedback::create([
                    'auth_id'     => $user->id,
                    'company_id'  => $user->company_id,
                    'ticket_id'   => $ticket->id,
                    'sender_name' => $user->name,
                    'sender_type' => 'staff',
                    'feedback'    => "[Ticket Reopened] " . $clientRemark,
                ]);
            }

            if ($notifyClient && !empty($ticket->email)) {
                TicketMailService::sendStatusUpdateEmail($ticket, 'reopened', $clientRemark);
            }

            return response()->json(['success' => true]);
        }
            
    
        $ticket->status = $newStatus;
        $ticket->save();

        // 📧 Client notification check
        $notifyClient = filter_var($request->notify_client, FILTER_VALIDATE_BOOLEAN) || $request->notify_client == '1';
        $clientRemark = $request->client_remark ?? $request->close_reply ?? $request->remark ?? null;

        if (!empty($clientRemark)) {
            Feedback::create([
                'auth_id'     => $user->id,
                'company_id'  => $user->company_id,
                'ticket_id'   => $ticket->id,
                'sender_name' => $user->name,
                'sender_type' => 'staff',
                'feedback'    => "[Status: " . ucfirst(str_replace('_', ' ', $newStatus)) . "] " . $clientRemark,
            ]);
        }

        if ($notifyClient && !empty($ticket->email)) {
            TicketMailService::sendStatusUpdateEmail($ticket, $newStatus, $clientRemark);
        }

        Activity::create([
            'auth_id' => $user->id,
            'company_id' => $user->company_id,
            'table_name' => 'tickets',
            'table_id' => $ticket->id,
            'operation' => 'status_change',
            'description' => "Status changed from $oldStatus to $newStatus" . ($notifyClient ? " (Client notified via email)" : "")
        ]);
       
        return response()->json(['success' => true]);
    }

    /*
    |---------------------------------
    | SHOW
    |---------------------------------
    */
   public function show($id)
{
    $user = Auth::user();
    $ticket = Ticket::with(['creator', 'staff', 'project', 'department'])->findOrFail($id);

    // 🔥 Permission fetch
    $permission = Permission::where('role_id', $user->role_id)
        ->where(function ($q) use ($user) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $user->company_id);
        })
        ->first();

    // 🔥 Permission check: Admins, companies, employees with permission, or assigned staff/creator/assigned group
    $canView = false;
    if ($user->is_admin == 'ADM') {
        $canView = true;
    } elseif ($user->is_admin == 'COM' && (int)$ticket->company_id === (int)$user->id) {
        $canView = true;
    } elseif ($permission && ($permission->all_ticket_view == 2 || $permission->ticket_show == 2)) {
        $canView = true;
    } elseif ($ticket->staff_id == $user->id || in_array($user->id, $ticket->assigned_user_ids) || $ticket->auth_id == $user->id || $ticket->assigned_by == $user->id) {
        $canView = true;
    }

    if (!$canView) {
        abort(403, 'Unauthorized access to this ticket.');
    }

    // Mark unread internal messages as read when staff/admin views the ticket
    if ($user->is_admin != 'CLI') {
        Feedback::where('ticket_id', $id)
            ->where('channel', 'internal')
            ->where('auth_id', '!=', $user->id)
            ->where(function ($q) use ($user) {
                $q->where('recipient_id', $user->id)
                  ->orWhereNull('recipient_id');
            })
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        try {
            \Illuminate\Support\Facades\DB::table('notifications')
                ->where('receiver_id', $user->id)
                ->where('is_read', 0)
                ->where('type', 'ticket_chat')
                ->where(function ($q) use ($id) {
                    $q->where('source', '/project-chats?ticket_id=' . $id)
                      ->orWhere('source', '/ticket/' . $id);
                })
                ->update([
                    'is_read'    => 1,
                    'updated_at' => now(),
                ]);
        } catch (\Throwable $e) {
        }
    }

    $activity = Activity::where('table_name', 'tickets')
        ->where('table_id', $id)
        ->with('owner')
        ->latest()
        ->get();

    $feedbacks = Feedback::where('ticket_id', $id)
        ->with(['auth', 'recipient'])
        ->oldest()
        ->get();

    $emailFeedbacks = $feedbacks->filter(function ($item) {
        return $item->channel === 'email' || empty($item->channel);
    });

    $internalFeedbacks = $feedbacks->filter(function ($item) {
        return $item->channel === 'internal';
    });

    // 🔥 CHAT PARTICIPANTS:
    // 1. All staff assigned to this particular ticket
    $assignedUserIds = $ticket->assigned_user_ids;

    // 2. Employees who have 'all_ticket_view' permission (all_ticket_view == 2)
    $viewAllRoleIds = Permission::where('all_ticket_view', 2)
        ->when($user->company_id, function ($q) use ($user) {
            $q->where(function ($sub) use ($user) {
                $sub->whereNull('company_id')->orWhere('company_id', $user->company_id);
            });
        })
        ->pluck('role_id')
        ->unique()
        ->toArray();

    $viewAllEmpIds = User::where('is_admin', 'EMP')
        ->whereIn('role_id', $viewAllRoleIds)
        ->when($user->company_id, function ($q) use ($user) {
            $q->where(function ($sub) use ($user) {
                $sub->whereNull('company_id')->orWhere('company_id', $user->company_id);
            });
        })
        ->pluck('id')
        ->toArray();

    // 3. All Admins
    $adminIds = User::where('is_admin', 'ADM')
        ->when($user->company_id, function ($q) use ($user) {
            $q->where(function ($sub) use ($user) {
                $sub->whereNull('company_id')->orWhere('company_id', $user->company_id);
            });
        })
        ->pluck('id')
        ->toArray();

    // 4. Additional participants: ticket creator, assigner, past internal feedback participants
    $participantIds = array_merge($assignedUserIds, $viewAllEmpIds, $adminIds);
    if ($ticket->auth_id) {
        $participantIds[] = (int)$ticket->auth_id;
    }
    if ($ticket->assigned_by) {
        $participantIds[] = (int)$ticket->assigned_by;
    }
    foreach ($internalFeedbacks as $fb) {
        if ($fb->auth_id) $participantIds[] = (int)$fb->auth_id;
        if ($fb->recipient_id) $participantIds[] = (int)$fb->recipient_id;
    }
    $participantIds = array_values(array_unique(array_filter($participantIds)));

    $employees = User::whereIn('id', $participantIds)
        ->whereIn('is_admin', ['ADM', 'EMP'])
        ->select('id', 'name', 'email', 'image', 'is_admin', 'role_id')
        ->orderByRaw("FIELD(is_admin, 'ADM', 'EMP'), name ASC")
        ->get();

    return view('ticket.show', compact('ticket', 'activity', 'feedbacks', 'emailFeedbacks', 'internalFeedbacks', 'employees', 'viewAllEmpIds'));
}

    /*
    |---------------------------------
    | DELETE
    |---------------------------------
    */

  public function destroy($id)
{
    $authUser = Auth::user();

    // 🔥 Permission fetch (ClientController style)
    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    $ticket = Ticket::findOrFail($id);

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$ticket->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->ticket_delete == 2))) {
        abort(403, 'Unauthorized');
    }

    Activity::create([
        'auth_id' => $authUser->id,
        'company_id' => $ticket->company_id ?: 102,
        'table_name' => 'tickets',
        'table_id' => $ticket->id,
        'operation' => 'delete',
        'description' => 'Ticket deleted'
    ]);

    $ticket->delete();

    return redirect()->route('ticket.index')->with('success', 'Deleted');
}

    /*
    |---------------------------------
    | FEEDBACK
    |---------------------------------
    */
    public function storeFeedback(Request $request, $ticketId)
    {
        $request->validate([
            'feedback'   => 'required|string',
            'channel'    => 'nullable|in:email,internal',
            'subject'    => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,zip|max:10240',
        ]);

        $ticket = Ticket::findOrFail($ticketId);
        $user = Auth::user();
        $channel = $request->input('channel', 'internal'); // 'email' for client correspondence, 'internal' for staff chat

        $fileName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $uploadDir = public_path('uploads/tickets');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
        }

        $recipientId = $request->input('recipient_id');
        $recipientUser = $recipientId ? User::find($recipientId) : null;

        $feedback = Feedback::create([
            'auth_id'      => $user->id,
            'recipient_id' => $recipientId ?: null,
            'company_id'   => $user->company_id ?? null,
            'ticket_id'    => $ticketId,
            'sender_name'  => $user->name,
            'sender_type'  => 'staff',
            'channel'      => $channel,
            'feedback'     => $request->feedback,
            'attachment'   => $fileName,
            'is_read'      => false,
            'read_at'      => null,
        ]);

        if ($channel === 'email') {
            if (!$ticket->canUserReplyToClient($user)) {
                return back()->with('error', 'Only assigned engineers and administrators are authorized to send email correspondence to the client.');
            }

            // Send actual email to client via Hostinger SMTP
            $emailSubject = $request->filled('subject')
                ? $request->subject
                : "[Ticket #{$ticket->ticket_id}] Re: {$ticket->subject}";

            TicketMailService::sendStaffReplyEmail($ticket, $request->feedback, $emailSubject, $fileName, $user->name);

            Activity::create([
                'auth_id'     => $user->id,
                'company_id'  => $user->company_id ?? null,
                'table_name'  => 'tickets',
                'table_id'    => $ticketId,
                'operation'   => 'email_reply',
                'description' => "Official support email reply sent to client ({$ticket->email}) by {$user->name}" . ($fileName ? " with attachment ({$fileName})" : "")
            ]);

            return back()->with('success', 'Email reply successfully dispatched to client.');
        } else {
            // Internal Employee WhatsApp-style Chat Note
            $targetDesc = $recipientUser ? " to @{$recipientUser->name}" : " to @All Team";
            Activity::create([
                'auth_id'     => $user->id,
                'company_id'  => $user->company_id ?? null,
                'table_name'  => 'tickets',
                'table_id'    => $ticketId,
                'operation'   => 'internal_chat',
                'description' => "Internal employee note posted by {$user->name}{$targetDesc}" . ($fileName ? " with attachment ({$fileName})" : "")
            ]);

            // Send real-time notification to targeted colleague OR all assigned ticket staff + Admins
            try {
                $notifyIds = $recipientId
                    ? [(int)$recipientId]
                    : array_merge(
                        $ticket->assigned_user_ids,
                        User::where('is_admin', 'ADM')->pluck('id')->map(fn($id) => (int)$id)->all(),
                        $ticket->auth_id ? [(int)$ticket->auth_id] : []
                    );
                $notifyIds = array_values(array_unique(array_filter(array_map('intval', $notifyIds), fn($id) => $id > 0 && $id !== (int)$user->id)));
                if (!empty($notifyIds)) {
                    \App\Services\RealtimeNotificationService::notifyUsers(
                        $notifyIds,
                        '🎫 Ticket #' . ($ticket->ticket_id ?: $ticket->id) . ' — ' . $user->name,
                        \Illuminate\Support\Str::limit($request->feedback, 120),
                        'ticket_chat',
                        '/project-chats?ticket_id=' . $ticket->id,
                        $user->id,
                        $user->company_id ?? null
                    );
                }
            } catch (\Throwable $e) {
            }

            return back()->with('success', 'Internal team note posted successfully.');
        }
    }

    /*
    |---------------------------------
    | DOWNLOAD ATTACHMENT
    |---------------------------------
    */
    public function downloadAttachment($filename)
    {
        $clean = basename($filename);
        $path = public_path('uploads/tickets/' . $clean);

        if (!File::exists($path)) {
            abort(404, 'File not found');
        }

        return response()->download($path, $clean);
    }
}
