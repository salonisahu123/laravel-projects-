@extends('layouts.master')

@section('title', 'Students & Barcode ID | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center">
         <h2>Enrolled Students &amp; Barcode IDs</h2>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addStudentModal">
            <i class="fa-solid fa-user-plus mr-1"></i> Enroll Student
         </button>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Enrollment No</th>
               <th>Barcode ID</th>
               <th>Student Name</th>
               <th>Course &amp; Batch</th>
               <th>Sem</th>
               <th>Phone</th>
               <th>12th Stream</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($students as $st)
               <tr>
                  <td><strong>{{ $st->enrollment_no }}</strong><br><small class="text-muted">{{ $st->university_roll_no ?? 'RGPV Pending' }}</small></td>
                  <td><code>{{ $st->barcode }}</code></td>
                  <td><strong>{{ $st->name }}</strong><br><small>{{ $st->email ?? '-' }}</small></td>
                  <td>{{ $st->course->short_name ?? '-' }}<br><small>{{ $st->batch->batch_name ?? '-' }}</small></td>
                  <td>Sem {{ $st->current_semester }}</td>
                  <td>{{ $st->phone }}</td>
                  <td>{{ $st->stream_12th ?? '-' }}</td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-student-btn"
                                data-toggle="modal"
                                data-target="#editStudentModal"
                                data-action="{{ route('admin.students.update', $st) }}"
                                data-name="{{ $st->name }}"
                                data-father="{{ $st->father_name }}"
                                data-course="{{ $st->course_id }}"
                                data-batch="{{ $st->batch_id }}"
                                data-sem="{{ $st->current_semester }}"
                                data-stream="{{ $st->stream_12th }}"
                                data-date="{{ $st->admission_date }}"
                                data-phone="{{ $st->phone }}"
                                data-email="{{ $st->email }}"
                                data-roll="{{ $st->university_roll_no }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <a href="{{ route('admin.students.id-card', $st) }}" target="_blank" class="btn btn-info btn-sm">
                           <i class="fa-solid fa-id-card mr-1"></i> ID Card
                        </a>
                        <form action="{{ route('admin.students.destroy', $st) }}" method="POST" onsubmit="return confirm('Delete student record {{ $st->name }}?');">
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

<div class="modal fade" id="addStudentModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.students.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Enroll Pharmacy Student</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-6"><label>Student Name *</label><input type="text" name="name" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Father's Name</label><input type="text" name="father_name" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Course *</label>
                  <select name="course_id" class="form-control" required>
                     @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Batch *</label>
                  <select name="batch_id" class="form-control" required>
                     @foreach($batches as $b)<option value="{{ $b->id }}">{{ $b->batch_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Semester *</label><input type="number" name="current_semester" class="form-control" value="1" required></div>
               <div class="form-group col-md-4"><label>12th Stream</label><input type="text" name="stream_12th" class="form-control" value="PCB"></div>
               <div class="form-group col-md-4"><label>Admission Date *</label><input type="date" name="admission_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Phone *</label><input type="text" name="phone" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" class="form-control"></div>
            </div>
            <div class="form-group"><label>RGPV Roll No (Optional)</label><input type="text" name="university_roll_no" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Enroll &amp; Generate Barcode</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editStudentModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editStudentForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Student Record</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-6"><label>Student Name *</label><input type="text" name="name" id="esName" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Father's Name</label><input type="text" name="father_name" id="esFather" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Course *</label>
                  <select name="course_id" id="esCourse" class="form-control" required>
                     @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-6"><label>Batch *</label>
                  <select name="batch_id" id="esBatch" class="form-control" required>
                     @foreach($batches as $b)<option value="{{ $b->id }}">{{ $b->batch_name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Semester *</label><input type="number" name="current_semester" id="esSem" class="form-control" required></div>
               <div class="form-group col-md-4"><label>12th Stream</label><input type="text" name="stream_12th" id="esStream" class="form-control"></div>
               <div class="form-group col-md-4"><label>Admission Date *</label><input type="date" name="admission_date" id="esDate" class="form-control" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Phone *</label><input type="text" name="phone" id="esPhone" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" id="esEmail" class="form-control"></div>
            </div>
            <div class="form-group"><label>RGPV Roll No (Optional)</label><input type="text" name="university_roll_no" id="esRoll" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-student-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editStudentForm').action = btn.getAttribute('data-action');
         document.getElementById('esName').value = btn.getAttribute('data-name') || '';
         document.getElementById('esFather').value = btn.getAttribute('data-father') || '';
         document.getElementById('esCourse').value = btn.getAttribute('data-course') || '';
         document.getElementById('esBatch').value = btn.getAttribute('data-batch') || '';
         document.getElementById('esSem').value = btn.getAttribute('data-sem') || '1';
         document.getElementById('esStream').value = btn.getAttribute('data-stream') || '';
         document.getElementById('esDate').value = btn.getAttribute('data-date') || '';
         document.getElementById('esPhone').value = btn.getAttribute('data-phone') || '';
         document.getElementById('esEmail').value = btn.getAttribute('data-email') || '';
         document.getElementById('esRoll').value = btn.getAttribute('data-roll') || '';
      });
   });
});
</script>
@endsection
