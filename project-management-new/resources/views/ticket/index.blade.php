@extends('layouts.app')
@section('title') Ticket Data @endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/ticket.css') }}">
<style>
    .dataTables_wrapper .dt-buttons {
        margin-left: 16px;
    </style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Ticket @endslot
    @slot('title') Ticket Data @endslot
@endcomponent

@php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();
@endphp

<div class="row">
<div class="col-xl-12">
<div class="card">

<!-- ================= HEADER ================= -->
<div class="card-header mb-3 me-2">
    <div class="row align-items-center">

        <!-- Employee Filter -->
        <div class="col-md-3">
            <select id="employeeFilter" class="form-select select2">
                <option value="">All Employees</option>
                  @foreach($employees as $index => $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
            </select>
        </div>

        <div class="col-md-6 text-center"></div>

        <!-- Add Ticket -->
        @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->ticket_add))
        <div class="col-md-3 text-end">
            <a href="{{ route('ticket.create') }}" class="btn btn-primary">Add Ticket</a>
        </div>
        @endif

    </div>
</div>

<!-- ================= TABLE ================= -->
<div class="">
<table class="table table-bordered table-striped" id="role-table">
<thead class="table-light">
<tr>
    <th>ID</th>
    <th>Action</th>
    <th>Assign To</th>
    <th>{{ (Auth::user()->is_admin == 'ADM') ? 'Email' : 'Client / Raised By' }}</th>
    <th>Mobile No</th>
    <th>Project Name</th>
    <th>Priority</th>
    <th>Status</th>
    <th>File</th>
    <th>Change Status</th>
    <th>Description</th>
</tr>
</thead>

<tbody>
@foreach($tickets as $ticket)

@php
$status = $ticket->status;
@endphp

<tr data-employee-id="{{ $ticket->staff_id }}">

<td><a href="{{ route('ticket.show', $ticket->id) }}" class="fw-bold text-primary" title="View Ticket">{{ $ticket->ticket_id ?? ('#' . $loop->iteration) }}</a></td>

<!-- ACTION -->
<td>
@if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->ticket_show) || $ticket->staff_id == Auth::id())
<a href="{{ route('ticket.show', $ticket->id) }}" class="btn btn-sm btn-info" title="View Full Ticket">
<i class="ri-eye-line"></i>
</a>
@endif

@if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->ticket_delete))
<form id="delete-form-{{ $ticket->id }}" action="{{ route('ticket.destroy',$ticket->id) }}" method="POST" style="display:inline-block;">
@csrf @method('DELETE')
<button type="button" class="btn btn-sm btn-danger sa-warning" data-id="{{ $ticket->id }}">
<i class="ri-delete-bin-line"></i>
</button>
</form>
@endif
</td>

<td>
    @php $assignedGroup = $ticket->assigned_staff_members; @endphp
    @if($assignedGroup->isNotEmpty())
        @if($assignedGroup->count() == 1)
            {{ $assignedGroup->first()->name }}
        @else
            <span title="{{ $assignedGroup->pluck('name')->implode(', ') }}">
                {{ $assignedGroup->first()->name }} 
                <span class="badge bg-primary rounded-pill">+{{ $assignedGroup->count() - 1 }}</span>
            </span>
        @endif
    @else
        <span class="text-muted">Unassigned</span>
    @endif
</td>
<td>
    @if($ticket->canUserViewClient())
        {{ $ticket->email }}
    @else
        <span class="fw-medium text-dark">{{ $ticket->client_name ?? ($ticket->user?->name ?? 'Client') }}</span>
    @endif
</td>
<td>
    @if($ticket->canUserViewClient())
        {{ $ticket->mobile_no }}
    @else
        <span class="text-muted">&mdash;</span>
    @endif
</td>
<td>{{ $ticket->project_name ?? ($ticket->project?->project_name ?? 'N/A') }}</td>

<!-- PRIORITY -->
<td>
<span class="badge 
@if($ticket->priority=='high') bg-danger
@elseif($ticket->priority=='average') bg-warning text-dark
@else bg-success
@endif">
{{ ucfirst($ticket->priority) }}
</span>
</td>

<!-- STATUS BADGE -->
@php
    $ticketStatus = strtolower($ticket->status ?? 'pending');
@endphp
<td>
<span class="badge 
@if($ticketStatus == 'pending') bg-secondary
@elseif($ticketStatus == 'assigned') bg-info
@elseif($ticketStatus == 'in_progress') bg-warning text-dark
@elseif($ticketStatus == 'resolved') bg-success
@elseif($ticketStatus == 'closed') bg-dark
@elseif($ticketStatus == 'reopened') bg-danger
@else bg-secondary
@endif">

{{ ucfirst(str_replace('_',' ', $ticketStatus)) }}

</span>
</td>

<!-- FILE -->
<td>
@if($ticket->file)
<a href="{{ asset('uploads/tickets/'.$ticket->file) }}" target="_blank" class="btn btn-sm btn-primary">
<i class="ri-eye-line"></i>
</a>
@else
<span class="text-muted">No File</span>
@endif
</td>


<!-- STATUS CHANGE -->
<td>

@php
    $creator = \App\Models\User::find($ticket->auth_id);
    $assigned = \App\Models\User::find($ticket->staff_id);
    $isAssignedUser = in_array(Auth::id(), $ticket->assigned_user_ids);
@endphp


{{-- ================= ADMIN ================= --}}
@if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->all_ticket_view == 2 && !$isAssignedUser))

    {{-- NORMAL ASSIGN --}}
    @if($ticketStatus == 'pending' && !$ticket->reopen_reason)
        <button class="btn btn-primary btn-sm open-assign-modal"
            data-id="{{ $ticket->id }}"
            data-dept="{{ $ticket->department_id }}"
            data-project="{{ $ticket->project_id }}"
            data-creator="{{ $ticket->auth_id }}"
            data-assigned="{{ implode(',', $ticket->assigned_user_ids ?? []) }}">
            Assign
        </button>
    @endif

    {{-- 🔥 REASSIGN (AFTER REOPEN) --}}
    @if($ticketStatus == 'pending' && $ticket->reopen_reason)
        <button class="btn btn-info btn-sm open-assign-modal"
            data-id="{{ $ticket->id }}"
            data-dept="{{ $ticket->department_id }}"
            data-project="{{ $ticket->project_id }}"
            data-creator="{{ $ticket->auth_id }}"
            data-assigned="{{ implode(',', $ticket->assigned_user_ids ?? []) }}">
            Reassign
        </button>
    @endif

    {{-- WORKING --}}
    @if(in_array($ticketStatus, ['assigned','in_progress']))
        <button class="btn btn-warning btn-sm open-assign-modal"
            data-id="{{ $ticket->id }}"
            data-dept="{{ $ticket->department_id }}"
            data-project="{{ $ticket->project_id }}"
            data-creator="{{ $ticket->auth_id }}"
            data-assigned="{{ implode(',', $ticket->assigned_user_ids ?? []) }}"
            title="Change assigned engineers">
            Reassign
        </button>
    @endif

    {{-- RESOLVED --}}
    @if($ticketStatus == 'resolved')

        <button class="btn btn-success btn-sm change-status"
            data-id="{{ $ticket->id }}"
            data-status="closed">
            Close
        </button>

        <button class="btn btn-danger btn-sm change-status"
            data-id="{{ $ticket->id }}"
            data-status="reopened">
            Reopen
        </button>

    @endif

@endif


{{-- ================= ASSIGNED USER ================= --}}
@if($isAssignedUser)

    {{-- EMPLOYEE --}}
    @if(Auth::user()->is_admin == 'EMP')

        {{-- START --}}
        @if($ticketStatus == 'assigned')
            <button class="btn btn-warning btn-sm change-status"
                data-id="{{ $ticket->id }}"
                data-status="in_progress">
                Start
            </button>
        @endif

        {{-- RESOLVE --}}
        @if($ticketStatus == 'in_progress')
            <button class="btn btn-success btn-sm change-status"
                data-id="{{ $ticket->id }}"
                data-status="resolved">
                Resolve
            </button>
        @endif

        {{-- WAIT --}}
        @if($ticketStatus == 'resolved')
            <span class="badge bg-info">Waiting for Admin</span>
        @endif

    @endif


    {{-- CLIENT --}}
    @if($assigned && $assigned->is_admin == 'CLI')

        {{-- RESOLVE --}}
        @if(in_array($ticket->status, ['assigned','in_progress']))
            <button class="btn btn-success btn-sm change-status"
                data-id="{{ $ticket->id }}"
                data-status="resolved">
                Resolve
            </button>
        @endif

        {{-- CLOSE --}}
        @if($ticket->status == 'resolved')
            <button class="btn btn-dark btn-sm change-status"
                data-id="{{ $ticket->id }}"
                data-status="closed">
                Close
            </button>
        @endif

    @endif

@endif


{{-- ================= CREATOR (ANY ROLE) ================= --}}
@if(Auth::id() == $ticket->auth_id)

    @if($ticket->status == 'resolved')

        <button class="btn btn-success btn-sm change-status"
            data-id="{{ $ticket->id }}"
            data-status="closed">
            Close
        </button>

        <button class="btn btn-danger btn-sm change-status"
            data-id="{{ $ticket->id }}"
            data-status="reopened">
            Reopen
        </button>

    @endif

@endif

</td>

<!-- DESCRIPTION -->
<td>
<a href="#" class="view-description text-decoration-none" data-description="{{ $ticket->description }}" data-bs-toggle="modal" data-bs-target="#descriptionModal">
<i class="ri-eye-line text-primary fs-5"></i>
</a>
</td>

</tr>
@endforeach
</tbody>
</table>
</div>

</div>
</div>
</div>

<!-- ================= DESCRIPTION MODAL ================= -->
<div class="modal fade" id="descriptionModal">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5>Description</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<div id="fullDescription"></div>
</div>
</div>
</div>
</div>

<!-- ================= CLOSE MODAL ================= -->
<div class="modal fade" id="closeReplyModal">
<div class="modal-dialog">
<form id="closeReplyForm">
<div class="modal-content">
<div class="modal-header">
<h5>Close Ticket</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" id="modalTicketId">
<textarea id="closeReplyText" class="form-control" placeholder="Enter closure reason / remarks" required></textarea>
<div class="form-check form-switch mt-3">
  <input class="form-check-input" type="checkbox" id="closeNotifyClient" checked style="cursor:pointer;">
  <label class="form-check-label small fw-bold text-primary" for="closeNotifyClient" style="cursor:pointer;">📧 Send Email Notification to Client?</label>
</div>
</div>

<div class="modal-footer">
<button class="btn btn-primary">Submit</button>
</div>

</div>
</form>
</div>
</div>

<!-- //////////////// Reopen model /////////////////////////// -->

<div class="modal fade" id="reopenModal">
  <div class="modal-dialog">
    <form id="reopenForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5>Reopen Ticket</h5>
        </div>

        <div class="modal-body">
          <input type="hidden" id="reopenTicketId">
          <textarea id="reopenReason" class="form-control" placeholder="Enter reopen reason / remarks" required></textarea>
<div class="form-check form-switch mt-3">
  <input class="form-check-input" type="checkbox" id="reopenNotifyClient" checked style="cursor:pointer;">
  <label class="form-check-label small fw-bold text-primary" for="reopenNotifyClient" style="cursor:pointer;">📧 Send Email Notification to Client?</label>
</div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-danger">Submit</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- //////////////// Reassign model /////////////////////////// -->

<div class="modal fade" id="assignmentModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Assign / Reassign Ticket</h5>
      </div>
<div class="modal-body">

<input type="hidden" id="ticket_id">

{{-- DEPARTMENT --}}
<div class="mb-2">
    <label>Department</label>
    <select id="department_id" class="form-control"></select>
</div>

{{-- PROJECT --}}
<div id="projectBox" class="mb-2" style="display:none;">
    <label>Project</label>
    <input type="text" id="project_name" class="form-control" readonly>
</div>

{{-- CLIENT --}}
<div id="clientBox" class="mb-2" style="display:none;">
    <label>Client</label>
    <input type="text" id="client_name" class="form-control" readonly>
</div>

{{-- EMPLOYEE --}}
<div id="staffBox" class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <label class="form-label small fw-bold mb-0">Assign To Staff / Group</label>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" onclick="selectAllStaffInDept()" style="font-size: 11px;">Select All</button>
            <span class="text-muted small">&bull;</span>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-muted" onclick="clearAllStaffInDept()" style="font-size: 11px;">Clear</button>
        </div>
    </div>
    <select id="staff_id" class="form-control form-select select2" multiple="multiple" style="width: 100%;" data-placeholder="Choose one or more engineers (Group)..."></select>
    <div class="form-text text-muted" style="font-size: 11px;">💡 Select multiple employees to assign as a team.</div>
</div>

</div>

      <div class="modal-footer">
        <button class="btn btn-primary" onclick="assignTicket()">Submit</button>
      </div>

    </div>
  </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/js/ticket.js') }}"></script>
<script>
 
</script>
@endsection