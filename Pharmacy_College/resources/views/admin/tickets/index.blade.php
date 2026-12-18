@extends('layouts.master')

@section('title', 'Grievances & Tickets | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
         <div>
            <h2>Student / Staff Grievances &amp; Lab Issue Tickets</h2>
            <small class="text-muted">Track student and staff grievances, lab maintenance requisitions, and ticket resolutions.</small>
         </div>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addTicketModal">
            <i class="fa-solid fa-plus mr-1"></i> Raise Ticket
         </button>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Total Tickets</div>
            <div class="rbac-stat-val">{{ $tickets->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-headset"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Open / Pending</div>
            <div class="rbac-stat-val">{{ $tickets->whereIn('status', ['pending', 'assigned', 'reopen'])->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-inbox"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">In Progress</div>
            <div class="rbac-stat-val">{{ $tickets->where('status', 'in_progress')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-wrench"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Resolved / Closed</div>
            <div class="rbac-stat-val">{{ $tickets->where('status', 'closed')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable" style="width: 100%;">
         <thead class="thead-dark">
            <tr>
               <th style="width: 130px;">Ticket No</th>
               <th>Title &amp; Subject</th>
               <th>Type</th>
               <th>Location</th>
               <th>Priority</th>
               <th>Status</th>
               <th style="width: 100px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($tickets as $t)
               <tr>
                  <td class="text-nowrap"><code>{{ $t->ticket_no }}</code></td>
                  <td>
                     <strong style="color: #0d244c;">{{ $t->title }}</strong>
                     <div class="text-muted mt-1" style="font-size: 13px;">{{ $t->subject }} &mdash; {{ $t->description }}</div>
                  </td>
                  <td class="text-nowrap"><span class="badge badge-info">{{ ucfirst(str_replace('_',' ',$t->ticket_type)) }}</span></td>
                  <td>{{ $t->location->name ?? 'General' }}</td>
                  <td class="text-nowrap"><span class="badge badge-{{ $t->priority === 'high' ? 'danger' : ($t->priority === 'medium' ? 'warning' : 'secondary') }}">{{ strtoupper($t->priority) }}</span></td>
                  <td>
                     <form action="{{ route('admin.tickets.status', $t) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                           @foreach(['pending','assigned','in_progress','hold','closed','reopen'] as $st)
                              <option value="{{ $st }}" {{ $t->status === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                           @endforeach
                        </select>
                     </form>
                  </td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-ticket-btn"
                                data-toggle="modal"
                                data-target="#editTicketModal"
                                data-action="{{ route('admin.tickets.update', $t) }}"
                                data-title="{{ $t->title }}"
                                data-subject="{{ $t->subject }}"
                                data-type="{{ $t->ticket_type }}"
                                data-priority="{{ $t->priority }}"
                                data-location="{{ $t->location_id }}"
                                data-department="{{ $t->department_id }}"
                                data-desc="{{ $t->description }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.tickets.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete ticket {{ $t->ticket_no }}?');">
                           @csrf @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                     </div>
                  </td>
               </tr>
            @endforeach
         </tbody>
      </table>
   </div>
</div>

<div class="modal fade" id="addTicketModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.tickets.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Raise Grievance / Maintenance Ticket</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Subject *</label><input type="text" name="subject" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Type *</label>
                  <select name="ticket_type" class="form-control">
                     <option value="lab_issue">Lab Issue</option><option value="individual">Individual</option><option value="location">Campus / Facility</option><option value="anti_ragging">Anti-Ragging</option>
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Priority</label>
                  <select name="priority" class="form-control"><option value="medium">Medium</option><option value="high">High</option><option value="low">Low</option></select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Location</label>
                  <select name="location_id" class="form-control"><option value="">General</option>@foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach</select>
               </div>
               <div class="form-group col-md-6"><label>Department</label>
                  <select name="department_id" class="form-control"><option value="">All</option>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach</select>
               </div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Submit Ticket</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editTicketModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editTicketForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Grievance / Maintenance Ticket</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Title *</label><input type="text" name="title" id="etkTitle" class="form-control" required></div>
            <div class="form-group"><label>Subject *</label><input type="text" name="subject" id="etkSubject" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Type *</label>
                  <select name="ticket_type" id="etkType" class="form-control">
                     <option value="lab_issue">Lab Issue</option><option value="individual">Individual</option><option value="location">Campus / Facility</option><option value="anti_ragging">Anti-Ragging</option>
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Priority</label>
                  <select name="priority" id="etkPriority" class="form-control"><option value="medium">Medium</option><option value="high">High</option><option value="low">Low</option></select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Location</label>
                  <select name="location_id" id="etkLocation" class="form-control"><option value="">General</option>@foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach</select>
               </div>
               <div class="form-group col-md-6"><label>Department</label>
                  <select name="department_id" id="etkDept" class="form-control"><option value="">All</option>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach</select>
               </div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" id="etkDesc" class="form-control" rows="2"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-ticket-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editTicketForm').action = btn.getAttribute('data-action');
         document.getElementById('etkTitle').value = btn.getAttribute('data-title') || '';
         document.getElementById('etkSubject').value = btn.getAttribute('data-subject') || '';
         document.getElementById('etkType').value = btn.getAttribute('data-type') || 'lab_issue';
         document.getElementById('etkPriority').value = btn.getAttribute('data-priority') || 'medium';
         document.getElementById('etkLocation').value = btn.getAttribute('data-location') || '';
         document.getElementById('etkDept').value = btn.getAttribute('data-department') || '';
         document.getElementById('etkDesc').value = btn.getAttribute('data-desc') || '';
      });
   });
});
</script>
@endsection
