@extends('admin.employee.profile.layout')

@section('profile_title', 'Permissions')
@section('profile_description', 'Manage employee rights and options for Punches, Travel and Performance.')

@section('profile_actions')
<button type="submit" form="permissionsForm" class="btn-hrms-crimson">
    <i class="ri-save-line"></i> Save Permissions
</button>
@endsection

@section('profile_content')
<form id="permissionsForm" action="{{ route('employee.profile.permissions.update', ['id' => $employee->id]) }}" method="POST">
    @csrf

    @php
        $perm = $employee->permission;
    @endphp

    <div class="row">
        <!-- Column 1 -->
        <div class="col-md-4 mb-4">
            <h6 class="fw-bold mb-3 fs-13">Attendance & Punches</h6>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="selfie_punch" name="selfie_punch" value="1" {{ $perm && $perm->selfie_punch ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="selfie_punch">Selfie Punch</label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="face_recognition" name="face_recognition" value="1" {{ $perm && $perm->face_recognition ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="face_recognition">Selfie Face Recognition <i class="ri-information-line text-primary ms-1" title="Enable Face Recognition for selfie punches"></i></label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="selfie_at_all_locations" name="selfie_at_all_locations" value="1" {{ $perm && $perm->selfie_at_all_locations ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="selfie_at_all_locations">Selfie at All Locations</label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="remote_punch" name="remote_punch" value="1" {{ $perm && $perm->remote_punch ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="remote_punch">Remote Punch</label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="missed_punch" name="missed_punch" value="1" {{ $perm && $perm->missed_punch ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="missed_punch">Missed Punch <i class="ri-information-line text-primary ms-1"></i></label>
            </div>
            


            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="scan_at_all_locations" name="scan_at_all_locations" value="1" {{ $perm && $perm->scan_at_all_locations ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="scan_at_all_locations">Scan at all locations <i class="ri-information-line text-primary ms-1"></i></label>
            </div>
            

            <h6 class="fw-bold mb-3 fs-13">Request Limits</h6>
            
            <div class="mb-3">
                <label class="form-label fs-13 text-muted mb-1">Missed Punch Limit</label>
                <div class="d-flex align-items-center gap-2">
                    <input type="number" name="missed_punch_limit" class="form-control form-control-sm text-center" style="width: 70px;" value="{{ $perm->missed_punch_limit ?? 1 }}">
                    <span class="fs-13 text-muted">per month</span>
                </div>
            </div>
            

        </div>
        
        <!-- Column 2 -->
        <div class="col-md-4 mb-4">
            <h6 class="fw-bold mb-1 fs-13">Travel & Visit Tracking</h6>
            <p class="text-muted" style="font-size: 11px;">(Requires Travel Addon)</p>
            
            <div class="form-check form-switch mb-2 mt-2">
                <input class="form-check-input" type="checkbox" role="switch" id="visit_punch" name="visit_punch" value="1" {{ $perm && $perm->visit_punch ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="visit_punch">Visit Punch</label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="visit_punch_approval" name="visit_punch_approval" value="1" {{ $perm && $perm->visit_punch_approval ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="visit_punch_approval">Visit Punch Approval <i class="ri-information-line text-primary ms-1"></i></label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="visit_punch_attendance" name="visit_punch_attendance" value="1" {{ $perm && $perm->visit_punch_attendance ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="visit_punch_attendance">Visit Punch Attendance <i class="ri-information-line text-primary ms-1"></i></label>
            </div>
            

        </div>

        <!-- Column 3 -->
        <div class="col-md-4 mb-4">
            <h6 class="fw-bold mb-3 fs-13">Rewards and Recognition</h6>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="give_badges" name="give_badges" value="1" {{ $perm && $perm->give_badges ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="give_badges">Give Badges</label>
            </div>
            
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" id="give_rewards" name="give_rewards" value="1" {{ $perm && $perm->give_rewards ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="give_rewards">Give Rewards</label>
            </div>
        </div>
    </div>
    
    <div class="mt-4 pt-3 border-top text-end">
        <button type="submit" class="btn-hrms-crimson"><i class="ri-save-line"></i> Save Permissions</button>
    </div>

</form>

@endsection