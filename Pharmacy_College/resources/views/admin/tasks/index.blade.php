@extends('layouts.master')

@section('title', 'Tasks Module | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
         <div>
            <h2>Academic &amp; PCI Compliance Tasks</h2>
            <small class="text-muted">Manage academic schedules, lab readiness, admission follow-ups, and compliance tasks.</small>
         </div>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addTaskModal">
            <i class="fa-solid fa-plus mr-1"></i> Create Task
         </button>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Total Tasks</div>
            <div class="rbac-stat-val">{{ $tasks->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-clipboard-check"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Pending</div>
            <div class="rbac-stat-val">{{ $tasks->where('status', 'pending')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-clock"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">In Progress</div>
            <div class="rbac-stat-val">{{ $tasks->where('status', 'in_progress')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-spinner"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Completed</div>
            <div class="rbac-stat-val">{{ $tasks->where('status', 'completed')->count() }}</div>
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
               <th>Title &amp; Notes</th>
               <th>Board Column</th>
               <th>Location / Lab</th>
               <th>Priority</th>
               <th>Schedule</th>
               <th>Status</th>
               <th style="width: 100px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($tasks as $task)
               <tr>
                  <td>
                     <strong style="color: #0d244c;">{{ $task->title }}</strong>
                     @if($task->description)
                        <div class="text-muted mt-1" style="font-size: 13px;">{{ $task->description }}</div>
                     @endif
                  </td>
                  <td><span class="badge badge-info">{{ $task->category->name ?? 'General' }}</span></td>
                  <td>{{ $task->location->name ?? 'General' }}</td>
                  <td class="text-nowrap"><span class="badge badge-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }}">{{ strtoupper($task->priority) }}</span></td>
                  <td class="text-nowrap">
                     <div style="font-size: 13px; font-weight: 600; color: #0d244c;">{{ $task->from_date }}</div>
                     <div class="text-muted" style="font-size: 12.5px;">&rarr; {{ $task->to_date }}</div>
                  </td>
                  <td>
                     <form action="{{ route('admin.tasks.status', $task) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                           @foreach(['pending','in_progress','completed'] as $st)
                              <option value="{{ $st }}" {{ $task->status === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                           @endforeach
                        </select>
                     </form>
                  </td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-task-btn"
                                data-toggle="modal"
                                data-target="#editTaskModal"
                                data-action="{{ route('admin.tasks.update', $task) }}"
                                data-cat="{{ $task->task_category_id }}"
                                data-title="{{ $task->title }}"
                                data-location="{{ $task->location_id }}"
                                data-department="{{ $task->department_id }}"
                                data-from="{{ $task->from_date }}"
                                data-to="{{ $task->to_date }}"
                                data-priority="{{ $task->priority }}"
                                data-status="{{ $task->status }}"
                                data-desc="{{ $task->description }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete task?');">
                           @csrf @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                     </div>
                  </td>
               </tr>
            @endforeach
         </tbody>
      </table>
   </div>
</div>

<div class="modal fade" id="addTaskModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.tasks.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Create Operations Task</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Board Category *</label>
               <select name="task_category_id" class="form-control" required>
                  @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
               </select>
            </div>
            <div class="form-group"><label>Task Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Location</label>
                  <select name="location_id" class="form-control">
                     <option value="">All / General</option>
                     @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Department</label>
                  <select name="department_id" class="form-control">
                     <option value="">All</option>
                     @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>From Date *</label><input type="date" name="from_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
               <div class="form-group col-md-6"><label>Due Date *</label><input type="date" name="to_date" class="form-control" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Priority</label>
                  <select name="priority" class="form-control"><option value="medium">Medium</option><option value="high">High</option><option value="low">Low</option></select>
               </div>
               <div class="form-group col-md-6"><label>Status</label>
                  <select name="status" class="form-control"><option value="pending">Pending</option><option value="in_progress">In Progress</option><option value="completed">Completed</option></select>
               </div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Task</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editTaskModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editTaskForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Operations Task</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Board Category *</label>
               <select name="task_category_id" id="etCat" class="form-control" required>
                  @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
               </select>
            </div>
            <div class="form-group"><label>Task Title *</label><input type="text" name="title" id="etTitle" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Location</label>
                  <select name="location_id" id="etLocation" class="form-control">
                     <option value="">All / General</option>
                     @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Department</label>
                  <select name="department_id" id="etDept" class="form-control">
                     <option value="">All</option>
                     @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>From Date *</label><input type="date" name="from_date" id="etFrom" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Due Date *</label><input type="date" name="to_date" id="etTo" class="form-control" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Priority</label>
                  <select name="priority" id="etPriority" class="form-control"><option value="medium">Medium</option><option value="high">High</option><option value="low">Low</option></select>
               </div>
               <div class="form-group col-md-6"><label>Status</label>
                  <select name="status" id="etStatus" class="form-control"><option value="pending">Pending</option><option value="in_progress">In Progress</option><option value="completed">Completed</option></select>
               </div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" id="etDesc" class="form-control" rows="2"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-task-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editTaskForm').action = btn.getAttribute('data-action');
         document.getElementById('etCat').value = btn.getAttribute('data-cat') || '';
         document.getElementById('etTitle').value = btn.getAttribute('data-title') || '';
         document.getElementById('etLocation').value = btn.getAttribute('data-location') || '';
         document.getElementById('etDept').value = btn.getAttribute('data-department') || '';
         document.getElementById('etFrom').value = btn.getAttribute('data-from') || '';
         document.getElementById('etTo').value = btn.getAttribute('data-to') || '';
         document.getElementById('etPriority').value = btn.getAttribute('data-priority') || 'medium';
         document.getElementById('etStatus').value = btn.getAttribute('data-status') || 'pending';
         document.getElementById('etDesc').value = btn.getAttribute('data-desc') || '';
      });
   });
});
</script>
@endsection
