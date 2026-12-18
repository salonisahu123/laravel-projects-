@extends('layouts.master')
@section('title')
Permissions
@endsection
@section('css')
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
    type="text/css" />

@endsection
@section('content')
@component('components.breadcrumb')
    @slot('li_1') Role Permissions @endslot
    @slot('title') Add New Permissions Rule @endslot
@endcomponent

<style>
.etiop-card {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}
.etiop-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 16px 20px;
}
.form-check-input:checked {
    background-color: #851425 !important;
    border-color: #851425 !important;
}
.form-check-input:focus {
    border-color: #851425 !important;
    box-shadow: 0 0 0 0.2rem rgba(133, 20, 37, 0.2) !important;
}
.table td, .table th {
    padding: 10px 12px !important;
}
</style>

<!-- TOP BANNER -->
<div class="row mb-3 pb-1">
    <div class="col-12">
        <div class="d-flex align-items-lg-center flex-lg-row flex-column justify-content-between gap-3">
            <div class="flex-grow-1">
                <h4 class="fs-18 mb-1 fw-bold text-dark">
                    Configure Role Permissions
                </h4>
                <p class="text-muted mb-0 fs-13">
                    Select a target role and grant granular module access rights.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('rolepermissions.index') }}" class="btn btn-sm btn-light border px-3 py-2 fs-12 rounded-3">
                    <i class="ri-arrow-left-line me-1" style="color: #851425;"></i> Back to Permissions List
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card etiop-card">
            <div class="card-header align-items-center d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-shield-keyhole-line"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Permissions Assignment Matrix</h5>
                </div>
            </div><!-- end card header -->
            <form action="{{ route('rolepermissions.store')}}" method="POST" class="row g-3">
                @csrf
                <div class="col-xxl-12">
                    <div class="card" style=" margin: 10px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.0);">
                        <div class="card-body">
                            <div class="live-preview">


                                <div class="row mb-3">

                                <div class="col-md-4" style="margin:0px 5px;">
    <label for="role_name" class="form-label">Select Role</label>
    <select name="role_name" id="role_name" class="form-select mb-2 @error('role_name') is-invalid @enderror">
        <option value="">-- Select Role --</option>
        @foreach($roles as $role)
            <option value="{{ $role->id }}" {{ old('role_name') == $role->id ? 'selected' : '' }}>
                {{ $role->role_name }}
            </option>
        @endforeach
    </select>
    @error('role_name')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
 </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="margin: 0px 20px;">
                        <div class="live-preview">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" style="width:220px;">Module</th>
                                            <th scope="col" colspan="9">Permission</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                          @if((isset($permissions)) && (  
    ($permissions['dashboard_viewall'] == 2) || ($permissions['dashboard_viewown'] == 2)
))
                                        <tr>
                                            <td>Dashboard</td>
                                             @if((isset($permissions)) && (  
    ($permissions['dashboard_viewall'] == 2) 
))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="dashboard_viewall" value="2" id="dashboard_viewall">
                                                    <label class="form-check-label" for="dashboard_viewall">View
                                                        All</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  
     ($permissions['dashboard_viewown'] == 2)
))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="dashboard_viewown" value="2" id="dashboard_viewown">
                                                    <label class="form-check-label" for="dashboard_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                            
                                        </tr>
                                        @endif
                                        
                                         @if((isset($permissions)) && (  
    ($permissions['staff_viewall'] == 2) || ($permissions['staff_viewown'] == 2) || ($permissions['staff_edit'] == 2) 
    || ($permissions['staff_delete'] == 2) || ($permissions['staff_change_status'] == 2)
))
                                        <tr>
                                            <td>Staff</td>
                                             @if((isset($permissions)) && ( ($permissions['staff_viewall'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="staff_viewall"
                                                        value="2" id="staff_viewall">
                                                    <label class="form-check-label" for="staff_viewall">View
                                                        All</label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  
     ($permissions['staff_viewown'] == 2) 
))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="staff_viewown"
                                                        value="2" id="staff_viewown">
                                                    <label class="form-check-label" for="staff_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['staff_add'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="staff_add"
                                                        value="2" id="staff_add">
                                                    <label class="form-check-label"
                                                        for="cardtableCheck01">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['staff_edit'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="staff_edit"
                                                        value="2" id="staff_edit">
                                                    <label class="form-check-label" for="cardtableCheck01">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['staff_delete'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="staff_delete"
                                                        value="2" id="staff_delete">
                                                    <label class="form-check-label"
                                                        for="staff_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif
                                            @if((isset($permissions)) && ( ($permissions['staff_change_status'] == 2) ))
                                         
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="staff_change_status" value="2" id="staff_change_status">
                                                    <label class="form-check-label" for="staff_change_status">Change
                                                        Status</label>
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                        @endif
                                         @if((isset($permissions)) && (  
    ($permissions['user_viewall'] == 2) || ($permissions['user_viewown'] == 2) || ($permissions['user_edit'] == 2) 
    || ($permissions['user_delete'] == 2) || ($permissions['user_change_status'] == 2) || ($permissions['user_add'] == 2)
))
                                        <tr>
                                            <td>User</td>
                                            @if((isset($permissions)) && ( ($permissions['user_viewall'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="user_viewall"
                                                        value="2" id="user_viewall">
                                                    <label class="form-check-label" for="user_viewall">View
                                                        All</label>
                                                </div>

                                            </td>
                                            @endif
                                            @if((isset($permissions)) && ( ($permissions['user_viewown'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="user_viewown"
                                                        value="2" id="user_viewown">
                                                    <label class="form-check-label" for="user_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                              @if((isset($permissions)) && ( ($permissions['user_add'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="user_add"
                                                        value="2" id="user_add">
                                                    <label class="form-check-label"
                                                        for="user_add">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                              @if((isset($permissions)) && ( ($permissions['user_edit'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="user_edit"
                                                        value="2" id="user_edit">
                                                    <label class="form-check-label" for="user_edit">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                              @if((isset($permissions)) && ( ($permissions['user_delete'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="user_delete"
                                                        value="2" id="user_delete">
                                                    <label class="form-check-label"
                                                        for="user_delete">Delete</label>
                                                </div>
                                            </td>
                                            @endif
                                              @if((isset($permissions)) && ( ($permissions['user_change_status'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="user_change_status" value="2" id="user_change_status">
                                                    <label class="form-check-label" for="user_change_status">Change
                                                        Status</label>
                                                </div>
                                            </td>
                                             @endif
                                           </tr>
                                          
                                           @endif
                                           
                                            @if((isset($permissions)) && (  
    ($permissions['shop_viewall'] == 2) || ($permissions['shop_viewown'] == 2) || ($permissions['shop_edit'] == 2) 
    || ($permissions['shop_delete'] == 2) || ($permissions['shop_change_status'] == 2) || ($permissions['shop_add'] == 2)
))
                                        <tr>
                                            
                                            <td>Shop</td>
                                             @if((isset($permissions)) && ( ($permissions['shop_viewall'] == 2)))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="shop_viewall"
                                                        value="2" id="shop_viewall">
                                                    <label class="form-check-label" for="shop_viewall">View
                                                        All</label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['shop_viewown'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="shop_viewown"
                                                        value="2" id="shop_viewown">
                                                    <label class="form-check-label" for="shop_viewown">View </label>
                                                </div>
                                             </td>
                                             @endif
                                              @if((isset($permissions)) && ( ($permissions['shop_add'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="shop_add"
                                                        value="2" id="shop_add">
                                                    <label class="form-check-label"
                                                        for="shop_add">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['shop_edit'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="shop_edit"
                                                        value="2" id="shop_edit">
                                                    <label class="form-check-label" for="shop_edit">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['shop_delete'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="shop_delete"
                                                        value="2" id="shop_delete">
                                                    <label class="form-check-label"
                                                        for="shop_delete">Delete</label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && ( ($permissions['shop_change_status'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="shop_change_status" value="2" id="shop_change_status">
                                                    <label class="form-check-label" for="shop_change_status">Change
                                                        Status</label>
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                        @endif
                                        
                                         @if((isset($permissions)) && (  
    ($permissions['role_viewall'] == 2) || ($permissions['role_viewown'] == 2) || ($permissions['role_edit'] == 2) 
    || ($permissions['role_delete'] == 2) ||  ($permissions['role_add'] == 2)
))
                                        <tr>
                                            <td>Roles</td>
                                            @if((isset($permissions)) && (   ($permissions['role_viewall'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="role_viewall"
                                                        value="2" id="role_viewall">
                                                    <label class="form-check-label" for="role_viewall">View
                                                        All</label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['role_viewown'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="role_viewown"
                                                        value="2" id="role_viewown">
                                                    <label class="form-check-label" for="role_viewown">View </label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['role_add'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="role_add"
                                                        value="2" id="role_add">
                                                    <label class="form-check-label"
                                                        for="role_add">Create</label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['role_edit'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="role_edit"
                                                        value="2" id="role_edit">
                                                    <label class="form-check-label" for="role_edit">Edit</label>
                                                </div>
                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['role_delete'] == 2) ))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="role_delete"
                                                        value="2" id="role_delete">
                                                    <label class="form-check-label"
                                                        for="role_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif
                                        </tr>
                                        @endif
                                         @if((isset($permissions)) && (  
    ($permissions['rolepermission_viewall'] == 2) || ($permissions['rolepermission_viewown'] == 2) || ($permissions['rolepermission_add'] == 2) 
    || ($permissions['rolepermission_edit'] == 2) ||  ($permissions['rolepermission_delete'] == 2)
))
                                        <tr>
                                            <td>Permission</td>
                                              @if((isset($permissions)) && (  ($permissions['rolepermission_viewall'] == 2)))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="rolepermission_viewall" value="2" id="rolepermission_viewall">
                                                    <label class="form-check-label" for="rolepermission_viewall">View
                                                        All</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['rolepermission_viewown'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="rolepermission_viewown" value="2" id="rolepermission_viewown">
                                                    <label class="form-check-label" for="rolepermission_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['rolepermission_add'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="rolepermission_add" value="2" id="rolepermission_add">
                                                    <label class="form-check-label"
                                                        for="rolepermission_add">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['rolepermission_edit'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="rolepermission_edit" value="2" id="rolepermission_edit">
                                                    <label class="form-check-label" for="rolepermission_edit">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['rolepermission_delete'] == 2)))
                                          
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="rolepermission_delete" value="2" id="rolepermission_delete">
                                                    <label class="form-check-label"
                                                        for="rolepermission_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif

                                            <td>


                                        </tr>
                                        @endif
                                         @if((isset($permissions)) && (  
    ($permissions['banner_viewall'] == 2) || ($permissions['banner_viewown'] == 2) || ($permissions['banner_add'] == 2) 
    || ($permissions['banner_edit'] == 2) ||  ($permissions['banner_delete'] == 2)
))
                                        <tr>
                                            <td>Banner</td>
                                             @if((isset($permissions)) && (  ($permissions['banner_viewall'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="banner_viewall" value="2" id="banner_viewall">
                                                    <label class="form-check-label" for="banner_viewall">View
                                                        All</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['banner_viewown'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="banner_viewown" value="2" id="banner_viewown">
                                                    <label class="form-check-label" for="banner_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['banner_add'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="banner_add"
                                                        value="2" id="banner_add">
                                                    <label class="form-check-label"
                                                        for="banner_add">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['banner_edit'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="banner_edit"
                                                        value="2" id="banner_edit">
                                                    <label class="form-check-label" for="banner_edit">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  ($permissions['banner_delete'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="banner_delete"
                                                        value="2" id="banner_delete">
                                                    <label class="form-check-label"
                                                        for="banner_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif

                                            <td>


                                        </tr>
                                        @endif
                                          @if((isset($permissions)) && (  
    ($permissions['category_viewall'] == 2) || ($permissions['category_viewown'] == 2) || ($permissions['category_add'] == 2) 
    || ($permissions['category_edit'] == 2) ||  ($permissions['category_delete'] == 2)
))
                                        <tr>
                                            <td>Category</td>
                                             @if((isset($permissions)) && (   ($permissions['category_viewall'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="category_viewall" value="2" id="category_viewall">
                                                    <label class="form-check-label" for="category_viewall">View
                                                        All</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['category_viewown'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="category_viewown" value="2" id="category_viewown">
                                                    <label class="form-check-label" for="category_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['category_add'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="category_add"
                                                        value="2" id="category_add">
                                                    <label class="form-check-label"
                                                        for="category_add">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['category_edit'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="category_edit"
                                                        value="2" id="category_edit">
                                                    <label class="form-check-label" for="category_edit">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['category_delete'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="category_delete"
                                                        value="2" id="category_delete">
                                                    <label class="form-check-label"
                                                        for="category_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif

                                         


                                        </tr>
                                        @endif
                                          @if((isset($permissions)) && (  
    ($permissions['subcategory_viewall'] == 2) || ($permissions['subcategory_viewown'] == 2) || ($permissions['subcategory_add'] == 2) 
    || ($permissions['subcategory_edit'] == 2) ||  ($permissions['subcategory_delete'] == 2)
))
                                        <tr>
                                            <td>Sub-Category</td>
                                             @if((isset($permissions)) && (   ($permissions['subcategory_viewall'] == 2) ))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="subcategory_viewall" value="2" id="subcategory_viewall">
                                                    <label class="form-check-label" for="subcategory_viewall">View
                                                        All</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['subcategory_viewown'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="subcategory_viewown" value="2" id="subcategory_viewown">
                                                    <label class="form-check-label" for="subcategory_viewown">View </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['subcategory_add'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch form-switch-success mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="subcategory_add"
                                                        value="2" id="subcategory_add">
                                                    <label class="form-check-label"
                                                        for="subcategory_add">Create</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['subcategory_edit'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="subcategory_edit"
                                                        value="2" id="subcategory_edit">
                                                    <label class="form-check-label" for="subcategory_edit">Edit</label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (   ($permissions['subcategory_delete'] == 2) ))
                                           
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="subcategory_delete"
                                                        value="2" id="subcategory_delete">
                                                    <label class="form-check-label"
                                                        for="subcategory_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif

                                         


                                        </tr>
                                        @endif
                                         @if((isset($permissions)) && (  
    ($permissions['owners_viewall'] == 2) || ($permissions['owners_viewown'] == 2) || ($permissions['owners_add'] == 2) 
    || ($permissions['owners_edit'] == 2) ||  ($permissions['owners_delete'] == 2)
))
                                        <!--<tr>-->
                                        <!--    <td>Shop Owners</td>-->
                                        <!--     @if((isset($permissions)) && (  ($permissions['owners_viewall'] == 2) ))-->
                                        <!--    <td>-->
                                        <!--        <div class="form-check form-switch mb-2">-->
                                        <!--            <input class="form-check-input" type="checkbox"-->
                                        <!--                name="owners_viewall" value="2" id="owners_viewall">-->
                                        <!--            <label class="form-check-label" for="owners_viewall">View-->
                                        <!--                All</label>-->
                                        <!--        </div>-->

                                        <!--    </td>-->
                                        <!--    @endif-->
                                        <!--          @if((isset($permissions)) && (  ($permissions['owners_viewown'] == 2) ))-->
                                        <!--    <td>-->
                                        <!--        <div class="form-check form-switch mb-2">-->
                                        <!--            <input class="form-check-input" type="checkbox"-->
                                        <!--                name="owners_viewown" value="2" id="cardtableCheck01">-->
                                        <!--            <label class="form-check-label" for="cardtableCheck01">View </label>-->
                                        <!--        </div>-->

                                        <!--    </td>-->
                                        <!--    @endif-->
                                        <!--          @if((isset($permissions)) && (  ($permissions['owners_add'] == 2) ))-->
                                        <!--    <td>-->
                                        <!--        <div class="form-check form-switch form-switch-success mb-2 mb-md-0">-->
                                        <!--            <input class="form-check-input" type="checkbox" name="owners_add"-->
                                        <!--                value="2" id="cardtableCheck01">-->
                                        <!--            <label class="form-check-label"-->
                                        <!--                for="cardtableCheck01">Create</label>-->
                                        <!--        </div>-->

                                        <!--    </td>-->
                                        <!--    @endif-->
                                        <!--          @if((isset($permissions)) && (  ($permissions['owners_edit'] == 2) ))-->
                                                  
                                        <!--    <td>-->
                                        <!--        <div class="form-check form-switch form-switch-warning mb-2 mb-md-0">-->
                                        <!--            <input class="form-check-input" type="checkbox" name="owners_edit"-->
                                        <!--                value="2" id="cardtableCheck01">-->
                                        <!--            <label class="form-check-label" for="cardtableCheck01">Edit</label>-->
                                        <!--        </div>-->

                                        <!--    </td>-->
                                        <!--    @endif-->
                                        <!--          @if((isset($permissions)) && (  ($permissions['owners_delete'] == 2) ))-->
                                        <!--    <td>-->
                                        <!--        <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">-->
                                        <!--            <input class="form-check-input" type="checkbox" name="owners_delete"-->
                                        <!--                value="2" id="cardtableCheck01">-->
                                        <!--            <label class="form-check-label"-->
                                        <!--                for="cardtableCheck01">Delete</label>-->
                                        <!--        </div>-->

                                        <!--    </td>-->
                                        <!--    @endif-->

                                        <!--    <td>-->


                                        <!--</tr>-->
@endif
@if((isset($permissions)) && (  
    ($permissions['requirement_view'] == 2) || ($permissions['requirement_delete'] == 2)
))
                                        <tr>
                                            <td>Requirement</td>
                                             @if((isset($permissions)) && (  
    ($permissions['requirement_view'] == 2) 
))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="requirement_view" value="2" id="requirement_view">
                                                    <label class="form-check-label" for="requirement_view">View
                                                        </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  
      ($permissions['requirement_delete'] == 2)
))
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="requirement_delete"
                                                        value="2" id="requirement_delete">
                                                    <label class="form-check-label"
                                                        for="requirement_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif
                                            
                                        </tr>
                                        @endif
                                        @if((isset($permissions)) && (  
    ($permissions['support_view'] == 2) || ($permissions['support_delete'] == 2)
))
                                        <tr>
                                            <td>Sopport Enquiry</td>
                                             @if((isset($permissions)) && (  
    ($permissions['support_view'] == 2) 
))
                                            <td>
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="support_view" value="2" id="support_view">
                                                    <label class="form-check-label" for="support_view">View
                                                        </label>
                                                </div>

                                            </td>
                                            @endif
                                             @if((isset($permissions)) && (  
      ($permissions['support_delete'] == 2)
))
                                            <td>
                                                <div class="form-check form-switch form-switch-danger mb-2 mb-md-0">
                                                    <input class="form-check-input" type="checkbox" name="support_delete"
                                                        value="2" id="support_delete">
                                                    <label class="form-check-label"
                                                        for="support_delete">Delete</label>
                                                </div>

                                            </td>
                                            @endif
                                            
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                                <div class="d-flex align-items-center justify-content-end gap-2 my-3 pe-2">
                                    <a href="{{ route('rolepermissions.index')}}" class="btn btn-light border px-4 py-2 rounded-3 text-secondary fs-13">
                                        <i class="ri-arrow-left-line me-1"></i> Back
                                    </a>
                                    <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center" 
                                            style="background: #851425; font-weight: 500; border: none;">
                                        <i class="ri-check-line me-1 fs-16"></i> Save Permissions
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div><!-- end card-body -->
            </form>
        </div><!-- end card -->
    </div><!-- end col -->
</div>
@endsection
@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/listjs.init.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    function handleToggle(mainId, relatedIds) {
        const mainCheckbox = document.getElementById(mainId);
        if (!mainCheckbox) return;

        mainCheckbox.addEventListener("change", function () {
            relatedIds.forEach(id => {
                const checkbox = document.getElementById(id);
                if (checkbox) {
                    checkbox.checked = mainCheckbox.checked;
                }
            });
        });
    }

    handleToggle("shop_viewall", ["shop_viewown", "shop_add", "shop_edit", "shop_delete", "shop_change_status"]);
    handleToggle("role_viewall", ["role_viewown", "role_add", "role_edit", "role_delete"]);
    handleToggle("rolepermission_viewall", ["rolepermission_viewown", "rolepermission_add", "rolepermission_edit", "rolepermission_delete"]);
    handleToggle("banner_viewall", ["banner_viewown", "banner_add", "banner_edit", "banner_delete"]);
    handleToggle("category_viewall", ["category_viewown", "category_add", "category_edit", "category_delete"]);
    handleToggle("subcategory_viewall", ["subcategory_viewown", "subcategory_add", "subcategory_edit", "subcategory_delete"]);
    handleToggle("staff_viewall", ["staff_viewown", "staff_add", "staff_edit", "staff_delete", "staff_change_status"]);
    handleToggle("dashboard_viewall", ["dashboard_viewown"]);
    handleToggle("user_viewall", ["user_viewown", "user_add", "user_edit", "user_delete", "user_change_status"]);
});
</script>
@endsection