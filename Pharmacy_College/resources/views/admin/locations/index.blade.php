@extends('layouts.master')

@section('title', 'Labs & Locations | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center">
         <h2>Labs, Library &amp; Campus Locations</h2>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addLocationModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Location / Lab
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
               <th>Name</th>
               <th>Facility Type</th>
               <th>Capacity</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($locations as $loc)
               <tr>
                  <td><code>{{ $loc->code }}</code></td>
                  <td><strong>{{ $loc->name }}</strong></td>
                  <td><span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $loc->location_type)) }}</span></td>
                  <td>{{ $loc->capacity ?? '-' }}</td>
                  <td>
                     <div class="d-flex" style="gap:6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-loc-btn"
                                data-toggle="modal"
                                data-target="#editLocationModal"
                                data-action="{{ route('admin.locations.update', $loc) }}"
                                data-name="{{ $loc->name }}"
                                data-code="{{ $loc->code }}"
                                data-type="{{ $loc->location_type }}"
                                data-capacity="{{ $loc->capacity }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.locations.destroy', $loc) }}" method="POST" onsubmit="return confirm('Delete this location?');">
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

<div class="modal fade" id="addLocationModal" tabindex="-1">
   <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.locations.store') }}" method="POST">
         @csrf
         <div class="modal-header">
            <h5 class="modal-title">Add Campus Block / Laboratory</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="form-group">
               <label>Location / Lab Name *</label>
               <input type="text" name="name" class="form-control" required placeholder="e.g., Pharmaceutical Biotechnology Lab">
            </div>
            <div class="form-group">
               <label>Unique Code *</label>
               <input type="text" name="code" class="form-control" required placeholder="e.g., LAB-BT-01">
            </div>
            <div class="form-group">
               <label>Facility Type *</label>
               <select name="location_type" class="form-control" required>
                  <option value="laboratory">Laboratory</option>
                  <option value="campus_block">Campus Block</option>
                  <option value="library">Digital Library</option>
                  <option value="classroom">Classroom</option>
                  <option value="office">Office</option>
               </select>
            </div>
            <div class="form-group">
               <label>Capacity</label>
               <input type="number" name="capacity" class="form-control" value="40">
            </div>
         </div>
         <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save Location</button>
         </div>
      </form>
   </div>
</div>

<div class="modal fade" id="editLocationModal" tabindex="-1">
   <div class="modal-dialog">
      <form id="editLocationForm" class="modal-content" action="" method="POST">
         @csrf @method('PUT')
         <div class="modal-header">
            <h5 class="modal-title">Edit Campus Block / Laboratory</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="form-group"><label>Location / Lab Name *</label><input type="text" name="name" id="elName" class="form-control" required></div>
            <div class="form-group"><label>Unique Code *</label><input type="text" name="code" id="elCode" class="form-control" required></div>
            <div class="form-group">
               <label>Facility Type *</label>
               <select name="location_type" id="elType" class="form-control" required>
                  <option value="laboratory">Laboratory</option>
                  <option value="campus_block">Campus Block</option>
                  <option value="library">Digital Library</option>
                  <option value="classroom">Classroom</option>
                  <option value="office">Office</option>
               </select>
            </div>
            <div class="form-group"><label>Capacity</label><input type="number" name="capacity" id="elCapacity" class="form-control"></div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-loc-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editLocationForm').action = btn.getAttribute('data-action');
         document.getElementById('elName').value = btn.getAttribute('data-name') || '';
         document.getElementById('elCode').value = btn.getAttribute('data-code') || '';
         document.getElementById('elType').value = btn.getAttribute('data-type') || 'laboratory';
         document.getElementById('elCapacity').value = btn.getAttribute('data-capacity') || '';
      });
   });
});
</script>
@endsection
