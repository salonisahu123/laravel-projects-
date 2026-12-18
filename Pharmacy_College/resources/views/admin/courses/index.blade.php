@extends('layouts.master')

@section('title', 'Courses & Subjects | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
         <h2>Programs (D.Pharm / B.Pharm) &amp; RGPV Subjects</h2>
         <div>
            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addCourseModal"><i class="fa-solid fa-plus mr-1"></i> Add Program</button>
            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addSubjectModal"><i class="fa-solid fa-book mr-1"></i> Add Subject</button>
         </div>
      </div>
   </div>
</div>

<div class="card-panel">
   <h5 class="font-weight-bold mb-3">PCI Approved Programs (RGPV Affiliated)</h5>
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Code</th>
               <th>Program</th>
               <th>Duration</th>
               <th>Intake</th>
               <th>Enrolled</th>
               <th>Affiliation / Approval</th>
               <th>Eligibility</th>
               <th>Status</th>
               <th style="width:110px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($courses as $c)
               <tr>
                  <td><code>{{ $c->code }}</code></td>
                  <td><strong>{{ $c->short_name }}</strong> — {{ $c->name }}</td>
                  <td>{{ $c->duration_years }} Years ({{ $c->total_semesters }} Sems/Yrs)</td>
                  <td>{{ $c->intake_capacity }} Seats</td>
                  <td><span class="badge badge-success">{{ $c->students_count }}</span></td>
                  <td>{{ $c->affiliation }} / {{ $c->approval_body }}</td>
                  <td>{{ $c->eligibility }}</td>
                  <td>
                     @if($c->status)
                        <span class="badge badge-success">Active</span>
                     @else
                        <span class="badge badge-secondary">Hidden</span>
                     @endif
                  </td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-course-btn"
                                data-toggle="modal"
                                data-target="#editCourseModal"
                                data-action="{{ route('admin.courses.update', $c) }}"
                                data-name="{{ $c->name }}"
                                data-short="{{ $c->short_name }}"
                                data-code="{{ $c->code }}"
                                data-years="{{ $c->duration_years }}"
                                data-sems="{{ $c->total_semesters }}"
                                data-intake="{{ $c->intake_capacity }}"
                                data-affiliation="{{ $c->affiliation }}"
                                data-approval="{{ $c->approval_body }}"
                                data-eligibility="{{ $c->eligibility }}"
                                data-status="{{ $c->status ? '1' : '0' }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.courses.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete {{ $c->short_name }} program?');">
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

<div class="card-panel">
   <h5 class="font-weight-bold mb-3">Curriculum Subjects</h5>
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Subject Code</th>
               <th>Subject Name</th>
               <th>Program</th>
               <th>Sem / Yr</th>
               <th>Department</th>
               <th>Type</th>
               <th>Credits</th>
               <th style="width:110px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($subjects as $sub)
               <tr>
                  <td><code>{{ $sub->subject_code }}</code></td>
                  <td><strong>{{ $sub->subject_name }}</strong></td>
                  <td>{{ $sub->course->short_name ?? '-' }}</td>
                  <td>Sem {{ $sub->semester_no }}</td>
                  <td>{{ $sub->department->dept_name ?? '-' }}</td>
                  <td><span class="badge badge-info">{{ ucfirst($sub->subject_type) }}</span></td>
                  <td>{{ $sub->credits }}</td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-subject-btn"
                                data-toggle="modal"
                                data-target="#editSubjectModal"
                                data-action="{{ route('admin.subjects.update', $sub) }}"
                                data-course="{{ $sub->course_id }}"
                                data-department="{{ $sub->department_id }}"
                                data-code="{{ $sub->subject_code }}"
                                data-name="{{ $sub->subject_name }}"
                                data-sem="{{ $sub->semester_no }}"
                                data-type="{{ $sub->subject_type }}"
                                data-credits="{{ $sub->credits }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.subjects.destroy', $sub) }}" method="POST" onsubmit="return confirm('Delete subject {{ $sub->subject_code }}?');">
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

{{-- ADD COURSE MODAL --}}
<div class="modal fade" id="addCourseModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.courses.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Pharmacy Program</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Full Name *</label><input type="text" name="name" class="form-control" required placeholder="e.g., Master of Pharmacy"></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Short Name *</label><input type="text" name="short_name" class="form-control" required placeholder="M.Pharm"></div>
               <div class="form-group col-md-6"><label>Code *</label><input type="text" name="code" class="form-control" required placeholder="MPHARM"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Years *</label><input type="number" name="duration_years" class="form-control" value="2" required></div>
               <div class="form-group col-md-4"><label>Semesters *</label><input type="number" name="total_semesters" class="form-control" value="4" required></div>
               <div class="form-group col-md-4"><label>Intake *</label><input type="number" name="intake_capacity" class="form-control" value="60" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Affiliation *</label><input type="text" name="affiliation" class="form-control" value="RGPV, Bhopal" required></div>
               <div class="form-group col-md-6"><label>Approval *</label><input type="text" name="approval_body" class="form-control" value="PCI, New Delhi" required></div>
            </div>
            <div class="form-group"><label>Eligibility</label><textarea name="eligibility" class="form-control" rows="2">10+2 with Physics, Chemistry &amp; Biology/Mathematics</textarea></div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="addCourseStatus" name="status" value="1" checked><label class="form-check-label" for="addCourseStatus">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Program</button></div>
      </form>
   </div>
</div>

{{-- EDIT COURSE MODAL --}}
<div class="modal fade" id="editCourseModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editCourseForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Pharmacy Program</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Full Name *</label><input type="text" name="name" id="ecName" class="form-control" required></div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Short Name *</label><input type="text" name="short_name" id="ecShort" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Code *</label><input type="text" name="code" id="ecCode" class="form-control" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Years *</label><input type="number" name="duration_years" id="ecYears" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Semesters *</label><input type="number" name="total_semesters" id="ecSems" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Intake *</label><input type="number" name="intake_capacity" id="ecIntake" class="form-control" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Affiliation *</label><input type="text" name="affiliation" id="ecAffiliation" class="form-control" required></div>
               <div class="form-group col-md-6"><label>Approval *</label><input type="text" name="approval_body" id="ecApproval" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Eligibility</label><textarea name="eligibility" id="ecEligibility" class="form-control" rows="2"></textarea></div>
            <div class="form-check"><input type="checkbox" class="form-check-input" id="ecStatus" name="status" value="1"><label class="form-check-label" for="ecStatus">Active on Website</label></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

{{-- ADD SUBJECT MODAL --}}
<div class="modal fade" id="addSubjectModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.subjects.store') }}" method="POST">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Subject</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Program *</label>
               <select name="course_id" class="form-control" required>
                  @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach
               </select>
            </div>
            <div class="form-group"><label>Department</label>
               <select name="department_id" class="form-control">
                  <option value="">Select Department</option>
                  @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
               </select>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Code *</label><input type="text" name="subject_code" class="form-control" required placeholder="BP104T"></div>
               <div class="form-group col-md-4"><label>Semester *</label><input type="number" name="semester_no" class="form-control" value="1" required></div>
               <div class="form-group col-md-4"><label>Credits *</label><input type="number" name="credits" class="form-control" value="4" required></div>
            </div>
            <div class="form-group"><label>Subject Name *</label><input type="text" name="subject_name" class="form-control" required></div>
            <div class="form-group"><label>Type *</label>
               <select name="subject_type" class="form-control">
                  <option value="theory">Theory</option><option value="practical">Practical</option><option value="both">Both</option>
               </select>
            </div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-success">Save Subject</button></div>
      </form>
   </div>
</div>

{{-- EDIT SUBJECT MODAL --}}
<div class="modal fade" id="editSubjectModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editSubjectForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Subject</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-group"><label>Program *</label>
               <select name="course_id" id="esCourse" class="form-control" required>
                  @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->short_name }}</option>@endforeach
               </select>
            </div>
            <div class="form-group"><label>Department</label>
               <select name="department_id" id="esDept" class="form-control">
                  <option value="">Select Department</option>
                  @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
               </select>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Code *</label><input type="text" name="subject_code" id="esCode" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Semester *</label><input type="number" name="semester_no" id="esSem" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Credits *</label><input type="number" name="credits" id="esCredits" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Subject Name *</label><input type="text" name="subject_name" id="esName" class="form-control" required></div>
            <div class="form-group"><label>Type *</label>
               <select name="subject_type" id="esType" class="form-control">
                  <option value="theory">Theory</option><option value="practical">Practical</option><option value="both">Both</option>
               </select>
            </div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-course-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editCourseForm').action = btn.getAttribute('data-action');
         document.getElementById('ecName').value = btn.getAttribute('data-name') || '';
         document.getElementById('ecShort').value = btn.getAttribute('data-short') || '';
         document.getElementById('ecCode').value = btn.getAttribute('data-code') || '';
         document.getElementById('ecYears').value = btn.getAttribute('data-years') || '2';
         document.getElementById('ecSems').value = btn.getAttribute('data-sems') || '4';
         document.getElementById('ecIntake').value = btn.getAttribute('data-intake') || '60';
         document.getElementById('ecAffiliation').value = btn.getAttribute('data-affiliation') || '';
         document.getElementById('ecApproval').value = btn.getAttribute('data-approval') || '';
         document.getElementById('ecEligibility').value = btn.getAttribute('data-eligibility') || '';
         document.getElementById('ecStatus').checked = btn.getAttribute('data-status') === '1';
      });
   });

   document.querySelectorAll('.edit-subject-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editSubjectForm').action = btn.getAttribute('data-action');
         document.getElementById('esCourse').value = btn.getAttribute('data-course') || '';
         document.getElementById('esDept').value = btn.getAttribute('data-department') || '';
         document.getElementById('esCode').value = btn.getAttribute('data-code') || '';
         document.getElementById('esName').value = btn.getAttribute('data-name') || '';
         document.getElementById('esSem').value = btn.getAttribute('data-sem') || '1';
         document.getElementById('esType').value = btn.getAttribute('data-type') || 'theory';
         document.getElementById('esCredits').value = btn.getAttribute('data-credits') || '4';
      });
   });
});
</script>
@endsection
