@extends('layouts.master')

@section('title', 'Notices & Seminars | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
         <div>
            <h2>College Notices, Ideathons &amp; Seminars</h2>
            <small class="text-muted">Publish official college circulars, exam schedules, seminars, and workshops live on the website.</small>
         </div>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addNoticeModal">
            <i class="fa-solid fa-plus mr-1"></i> Publish Notice / Event
         </button>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Total Published</div>
            <div class="rbac-stat-val">{{ $notices->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-bullhorn"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Notices &amp; Circulars</div>
            <div class="rbac-stat-val">{{ $notices->where('event_type', 'notice')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-file-lines"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">Exams &amp; Schedules</div>
            <div class="rbac-stat-val">{{ $notices->where('event_type', 'exam')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-calendar-check"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Seminars &amp; Events</div>
            <div class="rbac-stat-val">{{ $notices->whereIn('event_type', ['seminar', 'workshop', 'ideathon'])->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-microphone"></i></span>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable" style="width: 100%;">
         <thead class="thead-dark">
            <tr>
               <th style="width: 90px;">Type</th>
               <th>Title &amp; Details</th>
               <th>Program / Dept</th>
               <th style="width: 115px;">Event Date</th>
               <th style="width: 100px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($notices as $n)
               <tr>
                  <td class="text-nowrap"><span class="badge badge-primary">{{ ucfirst($n->event_type) }}</span></td>
                  <td>
                     <strong style="color: #0d244c;">{{ $n->title }}</strong>
                     @if($n->description)
                        <div class="text-muted mt-1" style="font-size: 13px;">{{ $n->description }}</div>
                     @endif
                  </td>
                  <td>
                     <span class="font-weight-bold" style="color: #0d244c;">{{ $n->course->short_name ?? 'All' }}</span>
                     <span class="text-muted"> / {{ $n->department->dept_name ?? 'All' }}</span>
                  </td>
                  <td class="text-nowrap font-weight-bold">{{ $n->event_date ?? '—' }}</td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-notice-btn"
                                data-toggle="modal"
                                data-target="#editNoticeModal"
                                data-action="{{ route('admin.notices.update', $n) }}"
                                data-title="{{ $n->title }}"
                                data-type="{{ $n->event_type }}"
                                data-date="{{ $n->event_date }}"
                                data-course="{{ $n->course_id }}"
                                data-department="{{ $n->department_id }}"
                                data-desc="{{ $n->description }}"
                                data-public="{{ $n->is_public ? '1' : '0' }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.notices.destroy', $n) }}" method="POST" onsubmit="return confirm('Delete notice?');">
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

<div class="modal fade" id="addNoticeModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.notices.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Publish Notice / Seminar</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Type *</label>
                  <select name="event_type" class="form-control">
                     <option value="notice">Notice</option><option value="seminar">Seminar</option><option value="ideathon">Ideathon</option><option value="workshop">Workshop</option><option value="exam">Exam</option>
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Event Date</label><input type="date" name="event_date" class="form-control" value="{{ date('Y-m-d') }}"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Program</label>
                  <select name="course_id" class="form-control"><option value="">All</option>@foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach</select>
               </div>
               <div class="form-group col-md-6"><label>Department</label>
                  <select name="department_id" class="form-control"><option value="">All</option>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach</select>
               </div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editNoticeModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editNoticeForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Notice / Seminar</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Title *</label><input type="text" name="title" id="enTitle" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Type *</label>
                  <select name="event_type" id="enType" class="form-control">
                     <option value="notice">Notice</option><option value="seminar">Seminar</option><option value="ideathon">Ideathon</option><option value="workshop">Workshop</option><option value="exam">Exam</option>
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Event Date</label><input type="date" name="event_date" id="enDate" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Program</label>
                  <select name="course_id" id="enCourse" class="form-control"><option value="">All</option>@foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach</select>
               </div>
               <div class="form-group col-md-6"><label>Department</label>
                  <select name="department_id" id="enDept" class="form-control"><option value="">All</option>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach</select>
               </div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" id="enDesc" class="form-control" rows="3"></textarea></div>
            <div class="form-check"><input type="checkbox" name="is_public" value="1" class="form-check-input" id="enPublic"><label class="form-check-label" for="enPublic">Visible on Public Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-notice-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editNoticeForm').action = btn.getAttribute('data-action');
         document.getElementById('enTitle').value = btn.getAttribute('data-title') || '';
         document.getElementById('enType').value = btn.getAttribute('data-type') || 'notice';
         document.getElementById('enDate').value = btn.getAttribute('data-date') || '';
         document.getElementById('enCourse').value = btn.getAttribute('data-course') || '';
         document.getElementById('enDept').value = btn.getAttribute('data-department') || '';
         document.getElementById('enDesc').value = btn.getAttribute('data-desc') || '';
         document.getElementById('enPublic').checked = btn.getAttribute('data-public') === '1';
      });
   });
});
</script>
@endsection
