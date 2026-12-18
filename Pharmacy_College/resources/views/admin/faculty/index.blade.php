@extends('layouts.master')

@section('title', 'Faculty & Staff | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
         <div>
            <h2>Faculty &amp; Laboratory Staff</h2>
            <small class="text-muted">Manage teaching faculty, lab staff, PCI IDs, and public directory profiles.</small>
         </div>
         <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addFacultyModal">
            <i class="fa-solid fa-plus mr-1"></i> Add Faculty / Staff
         </button>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Total Staff</div>
            <div class="rbac-stat-val">{{ $employees->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-users"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Teaching Faculty</div>
            <div class="rbac-stat-val">{{ $employees->where('staff_type', 'teaching')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-chalkboard-user"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">Lab &amp; Support Staff</div>
            <div class="rbac-stat-val">{{ $employees->where('staff_type', '!=', 'teaching')->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-flask-vial"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Active Profiles</div>
            <div class="rbac-stat-val">{{ $employees->where('is_active', true)->count() }}</div>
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
               <th style="width: 115px;">Code</th>
               <th>Faculty / Staff</th>
               <th>Designation</th>
               <th>Department</th>
               <th style="width: 90px;">PCI ID</th>
               <th style="width: 70px;">Exp.</th>
               <th style="width: 80px;">Status</th>
               <th style="width: 105px;">Action</th>
            </tr>
         </thead>
         <tbody>
            @foreach($employees as $emp)
               <tr>
                  <td class="text-nowrap"><code>{{ $emp->employee_code }}</code></td>
                  <td>
                     <div class="d-flex align-items-center" style="gap: 12px;">
                        @if ($emp->photo)
                           <img src="{{ asset($emp->photo) }}" alt="{{ $emp->name }}" class="faculty-avatar-img">
                        @else
                           <span class="faculty-avatar-placeholder"><i class="fa-solid fa-user"></i></span>
                        @endif
                        <div style="min-width: 0;">
                           <strong style="color: #0d244c;">{{ $emp->name }}</strong>
                           <div class="text-muted" style="font-size: 13px;">{{ $emp->qualification ?: 'Pharmacy Faculty' }}</div>
                        </div>
                     </div>
                  </td>
                  <td>
                     <div style="font-weight: 500;">{{ $emp->designation }}</div>
                     <span class="badge badge-info mt-1">{{ ucfirst(str_replace('_', ' ', $emp->staff_type)) }}</span>
                  </td>
                  <td>{{ $emp->department->dept_name ?? ($emp->specialization ?: 'Department of Pharmacy') }}</td>
                  <td class="text-nowrap">{{ $emp->pci_faculty_id ?: '—' }}</td>
                  <td class="text-nowrap font-weight-bold">{{ $emp->experience_years }} Yrs</td>
                  <td>
                     @if ($emp->is_active)
                        <span class="badge badge-success">Active</span>
                     @else
                        <span class="badge badge-secondary">Hidden</span>
                     @endif
                  </td>
                  <td>
                     <div class="d-flex" style="gap: 6px;">
                        <button type="button"
                                class="btn btn-outline-primary btn-sm edit-faculty-btn"
                                data-toggle="modal"
                                data-target="#editFacultyModal"
                                data-action="{{ route('admin.faculty.update', $emp) }}"
                                data-code="{{ $emp->employee_code }}"
                                data-name="{{ $emp->name }}"
                                data-email="{{ $emp->email }}"
                                data-phone="{{ $emp->phone }}"
                                data-staff-type="{{ $emp->staff_type }}"
                                data-designation="{{ $emp->designation }}"
                                data-qualification="{{ $emp->qualification }}"
                                data-department="{{ $emp->department_id }}"
                                data-location="{{ $emp->location_id }}"
                                data-role="{{ $emp->role_id }}"
                                data-pci="{{ $emp->pci_faculty_id }}"
                                data-exp="{{ $emp->experience_years }}"
                                data-specialization="{{ $emp->specialization }}"
                                data-publications="{{ $emp->publications }}"
                                data-patents="{{ $emp->patents }}"
                                data-bio="{{ $emp->bio }}"
                                data-photo="{{ $emp->photo ? asset($emp->photo) : '' }}"
                                data-active="{{ $emp->is_active ? '1' : '0' }}">
                           <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="{{ route('admin.faculty.destroy', $emp) }}" method="POST" onsubmit="return confirm('Remove staff record?');">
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

<div class="modal fade" id="addFacultyModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <form class="modal-content" action="{{ route('admin.faculty.store') }}" method="POST" enctype="multipart/form-data">
         @csrf
         <div class="modal-header"><h5 class="modal-title">Add Faculty / Lab Staff</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-4"><label>Staff Code *</label><input type="text" name="employee_code" class="form-control" required placeholder="ACTT-PH-025"></div>
               <div class="form-group col-md-8"><label>Full Name *</label><input type="text" name="name" class="form-control" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" class="form-control"></div>
               <div class="form-group col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Staff Type *</label>
                  <select name="staff_type" class="form-control">
                     <option value="teaching">Teaching</option><option value="lab_staff">Lab Staff</option><option value="non_teaching">Non-Teaching</option><option value="admin">Admin</option>
                  </select>
               </div>
               <div class="form-group col-md-4"><label>Designation *</label><input type="text" name="designation" class="form-control" required placeholder="Assistant Professor"></div>
               <div class="form-group col-md-4"><label>Qualification</label><input type="text" name="qualification" class="form-control" placeholder="M.Pharm, Ph.D."></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Specialization</label><input type="text" name="specialization" class="form-control" maxlength="150"></div>
               <div class="form-group col-md-3"><label>Publications</label><input type="number" name="publications" class="form-control" min="0" value="0"></div>
               <div class="form-group col-md-3"><label>Patents</label><input type="number" name="patents" class="form-control" min="0" value="0"></div>
            </div>
            <div class="form-group">
               <label>Profile Photo (JPG, PNG, WEBP; max 5 MB)</label>
               <input type="file" name="photo_file" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="form-group">
               <label>Biography</label>
               <textarea name="bio" class="form-control" rows="3" maxlength="10000"></textarea>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Department *</label>
                  <select name="department_id" class="form-control" required>
                     @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-4"><label>Location</label>
                  <select name="location_id" class="form-control">
                     @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-4"><label>Role</label>
                  <select name="role_id" class="form-control">
                     @foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>PCI Faculty ID</label><input type="text" name="pci_faculty_id" class="form-control"></div>
               <div class="form-group col-md-6"><label>Experience (Years)</label><input type="number" name="experience_years" class="form-control" value="2"></div>
            </div>
            <div class="form-check">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="addFacultyActive" name="is_active" value="1" checked>
               <label class="form-check-label" for="addFacultyActive">Active status (public listings depend on Staff Type)</label>
            </div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Faculty</button></div>
      </form>
   </div>
</div>

<div class="modal fade" id="editFacultyModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <form id="editFacultyForm" class="modal-content" action="" method="POST" enctype="multipart/form-data">
         @csrf @method('PUT')
         <div class="modal-header"><h5 class="modal-title">Edit Faculty / Lab Staff</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
         <div class="modal-body">
            <div class="form-row">
               <div class="form-group col-md-4"><label>Staff Code *</label><input type="text" name="employee_code" id="efCode" class="form-control" required></div>
               <div class="form-group col-md-8"><label>Full Name *</label><input type="text" name="name" id="efName" class="form-control" required></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" id="efEmail" class="form-control"></div>
               <div class="form-group col-md-6"><label>Phone</label><input type="text" name="phone" id="efPhone" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Staff Type *</label>
                  <select name="staff_type" id="efType" class="form-control">
                     <option value="teaching">Teaching</option><option value="lab_staff">Lab Staff</option><option value="non_teaching">Non-Teaching</option><option value="admin">Admin</option>
                  </select>
               </div>
               <div class="form-group col-md-4"><label>Designation *</label><input type="text" name="designation" id="efDesig" class="form-control" required></div>
               <div class="form-group col-md-4"><label>Qualification</label><input type="text" name="qualification" id="efQual" class="form-control"></div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>Specialization</label><input type="text" name="specialization" id="efSpecialization" class="form-control" maxlength="150"></div>
               <div class="form-group col-md-3"><label>Publications</label><input type="number" name="publications" id="efPublications" class="form-control" min="0"></div>
               <div class="form-group col-md-3"><label>Patents</label><input type="number" name="patents" id="efPatents" class="form-control" min="0"></div>
            </div>
            <div class="form-group">
               <label>Replace Profile Photo (JPG, PNG, WEBP; max 5 MB)</label>
               <input type="file" name="photo_file" id="efPhotoFile" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
               <img id="efPhotoPreview" src="" alt="Current faculty photo" width="100" height="100" style="display:none;object-fit:cover;border-radius:8px;margin-top:8px;">
            </div>
            <div class="form-group">
               <label>Biography</label>
               <textarea name="bio" id="efBio" class="form-control" rows="3" maxlength="10000"></textarea>
            </div>
            <div class="form-row">
               <div class="form-group col-md-4"><label>Department *</label>
                  <select name="department_id" id="efDept" class="form-control" required>
                     @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->dept_name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-4"><label>Location</label>
                  <select name="location_id" id="efLoc" class="form-control">
                     <option value="">Select Location</option>
                     @foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->name }}</option>@endforeach
                  </select>
               </div>
               <div class="form-group col-md-4"><label>Role</label>
                  <select name="role_id" id="efRole" class="form-control">
                     <option value="">Select Role</option>
                     @foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                  </select>
               </div>
            </div>
            <div class="form-row">
               <div class="form-group col-md-6"><label>PCI Faculty ID</label><input type="text" name="pci_faculty_id" id="efPci" class="form-control"></div>
               <div class="form-group col-md-6"><label>Experience (Years)</label><input type="number" name="experience_years" id="efExp" class="form-control"></div>
            </div>
            <div class="form-check">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="efActive" name="is_active" value="1">
               <label class="form-check-label" for="efActive">Active status (public listings depend on Staff Type)</label>
            </div>
         </div>
         <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
      </form>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
   document.querySelectorAll('.edit-faculty-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
         document.getElementById('editFacultyForm').action = btn.getAttribute('data-action');
         document.getElementById('efCode').value = btn.getAttribute('data-code') || '';
         document.getElementById('efName').value = btn.getAttribute('data-name') || '';
         document.getElementById('efEmail').value = btn.getAttribute('data-email') || '';
         document.getElementById('efPhone').value = btn.getAttribute('data-phone') || '';
         document.getElementById('efType').value = btn.getAttribute('data-staff-type') || 'teaching';
         document.getElementById('efDesig').value = btn.getAttribute('data-designation') || '';
         document.getElementById('efQual').value = btn.getAttribute('data-qualification') || '';
         document.getElementById('efDept').value = btn.getAttribute('data-department') || '';
         document.getElementById('efLoc').value = btn.getAttribute('data-location') || '';
         document.getElementById('efRole').value = btn.getAttribute('data-role') || '';
         document.getElementById('efPci').value = btn.getAttribute('data-pci') || '';
         document.getElementById('efExp').value = btn.getAttribute('data-exp') || '0';
         document.getElementById('efSpecialization').value = btn.getAttribute('data-specialization') || '';
         document.getElementById('efPublications').value = btn.getAttribute('data-publications') || '0';
         document.getElementById('efPatents').value = btn.getAttribute('data-patents') || '0';
         document.getElementById('efBio').value = btn.getAttribute('data-bio') || '';
         document.getElementById('efActive').checked = btn.getAttribute('data-active') === '1';

         const photoPreview = document.getElementById('efPhotoPreview');
         const photoFile = document.getElementById('efPhotoFile');
         photoFile.value = '';
         const photoUrl = btn.getAttribute('data-photo') || '';
         photoPreview.src = photoUrl;
         photoPreview.style.display = photoUrl ? 'block' : 'none';
      });
   });

   document.getElementById('efPhotoFile').addEventListener('change', function () {
      const photo = this.files[0];
      if (!photo) {
         return;
      }

      document.getElementById('efPhotoPreview').src = URL.createObjectURL(photo);
      document.getElementById('efPhotoPreview').style.display = 'block';
   });
});
</script>
@endsection
