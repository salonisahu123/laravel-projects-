@extends('layouts.master')

@section('title', 'Departments | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center">
         <h2>Pharmacy Department Module</h2>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addDeptModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Department
         </button>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover datatable">
         <thead class="thead-dark">
            <tr>
               <th>Code</th>
               <th>Department Name</th>
               <th>Assigned Lab / Block</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($departments as $dept)
               <tr>
                  <td><code>{{ $dept->dept_code ?? '-' }}</code></td>
                  <td><strong>{{ $dept->dept_name }}</strong></td>
                  <td>{{ $dept->location->name ?? '-' }}</td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-dept-btn"
                                data-toggle="modal"
                                data-target="#editDeptModal"
                                data-action="{{ route('admin.departments.update', $dept) }}"
                                data-name="{{ $dept->dept_name }}"
                                data-code="{{ $dept->dept_code }}"
                                data-location="{{ $dept->location_id }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST" onsubmit="return confirm('Delete department?');">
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

<div class="modal fade" id="addDeptModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.departments.store') }}" method="POST">
         @csrf
         <div class="modal-header">
            <h5 class="modal-title">Add Pharmacy Department</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="form-group">
               <label>Department Name *</label>
               <input type="text" name="dept_name" class="form-control" required>
            </div>
            <div class="form-group">
               <label>Department Code</label>
               <input type="text" name="dept_code" class="form-control" placeholder="e.g., QA">
            </div>
            <div class="form-group">
               <label>Primary Location / Lab</label>
               <select name="location_id" class="form-control">
                  <option value="">Select Location</option>
                  @foreach($locations as $loc)
                     <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                  @endforeach
               </select>
            </div>
         </div>
         <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save Department</button>
         </div>
      </form>
   </div>
</div>

<div class="modal fade" id="editDeptModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editDeptForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header">
            <h5 class="modal-title">Edit Pharmacy Department</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="form-group"><label>Department Name *</label><input type="text" name="dept_name" id="edName" class="form-control" required></div>
            <div class="form-group"><label>Department Code</label><input type="text" name="dept_code" id="edCode" class="form-control"></div>
            <div class="form-group">
               <label>Primary Location / Lab</label>
               <select name="location_id" id="edLocation" class="form-control">
                  <option value="">Select Location</option>
                  @foreach($locations as $loc)<option value="{{ $loc->id }}">{{ $loc->name }}</option>@endforeach
               </select>
            </div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-dept-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editDeptForm').action = btn.getAttribute('data-action');
         document.getElementById('edName').value = btn.getAttribute('data-name') || '';
         document.getElementById('edCode').value = btn.getAttribute('data-code') || '';
         document.getElementById('edLocation').value = btn.getAttribute('data-location') || '';
      });
   });
});
</script>
@endsection
