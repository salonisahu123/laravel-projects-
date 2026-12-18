@extends('admin.employee.profile.layout')

@section('profile_title', 'Work Profile')
@section('profile_description', "Specify employee's profile within organization.")

@section('page_css')
<style>
    .work-profile-card {
        background: #ffffff;
        border: 1px solid #e8ecf1;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.02);
        height: 100%;
    }

    .work-card-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
    }

    .effective-select-box {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .work-meta-row {
        margin-bottom: 18px;
    }

    .work-meta-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .work-meta-value {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }

    .manager-item-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        transition: all 0.15s ease;
    }

    .manager-item-box:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .manager-item-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .manager-item-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background-color: #bde7f4;
        color: #0e3d50;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .manager-item-avatar.avatar-undefined {
        background-color: #f1f5f9;
        color: #94a3b8;
        font-size: 16px;
    }

    .manager-item-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1px;
    }

    .manager-item-role {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }
</style>
@endsection

@section('raw_profile_content')
@php
    $currentWork = $employee->workProfiles->where('is_current', true)->first();
    if(!$currentWork && $employee->workProfiles->count() > 0) {
        $currentWork = $employee->workProfiles->first();
    }
@endphp

<div class="row g-4 align-items-stretch">
    <!-- Left Card: Placement -->
    <div class="col-lg-6 col-md-12">
        <div class="work-profile-card">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="work-card-title">Placement</h5>
                <button type="button" class="btn-hrms-crimson" onclick="openAddModal()">
                    <i class="ri-add-line"></i> Add Revision
                </button>
            </div>

            @if($currentWork)
                <!-- Effective From Row with Selector & Actions -->
                <div class="mb-4">
                    <div class="text-muted small fw-semibold mb-2">Effective From</div>
                    <div class="d-flex align-items-center gap-2">
                        <select class="form-select form-select-sm" style="max-width: 160px; font-weight: 600;" onchange="location.href='?id={{ $employee->id }}&revision_id=' + this.value">
                            @foreach($employee->workProfiles as $wp)
                                <option value="{{ $wp->id }}" {{ $wp->id == $currentWork->id ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::parse($wp->effective_from)->format('M-Y') }} {{ $wp->is_current ? '(Current)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-sm btn-secondary d-inline-flex align-items-center gap-1" onclick="openEditModal({{ $currentWork->id }}, '{{ \Carbon\Carbon::parse($currentWork->effective_from)->format('Y-m') }}', {{ $currentWork->business_unit_id ?? 'null' }}, {{ $currentWork->location_id ?? 'null' }}, {{ $currentWork->cost_center_id ?? 'null' }}, {{ $currentWork->department_id ?? 'null' }}, {{ $currentWork->grade_id ?? 'null' }}, {{ $currentWork->designation_id ?? 'null' }}, {{ $currentWork->reporting_manager_id ?? 'null' }}, {{ $currentWork->general_manager_id ?? 'null' }}, {{ $currentWork->hr_manager_id ?? 'null' }}, {{ $currentWork->indirect_manager_id ?? 'null' }}, {{ $currentWork->is_promotion ? 'true' : 'false' }})">
                            <i class="ri-pencil-line"></i> Edit
                        </button>
                        <form action="{{ route('employee.profile.work-profile.destroy', ['id' => $employee->id, 'work_profile_id' => $currentWork->id]) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event, this, 'Are you sure you want to delete this revision?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger d-inline-flex align-items-center">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Meta Rows -->
                <div class="work-meta-row">
                    <div class="work-meta-label">
                        <i class="ri-building-line text-muted"></i> Business Unit
                    </div>
                    <div class="work-meta-value text-uppercase">
                        {{ \App\Models\BusinessUnit::find($currentWork->business_unit_id)?->unit_name ?? \App\Models\BusinessUnit::find($currentWork->business_unit_id)?->business_name ?? 'Not Assigned' }}
                    </div>
                </div>

                <div class="work-meta-row">
                    <div class="work-meta-label">
                        <i class="ri-map-pin-2-line" style="color: #e11d48;"></i> Location
                    </div>
                    <div class="work-meta-value text-uppercase" style="color: #1e293b;">
                        {{ \App\Models\Location::find($currentWork->location_id)?->name ?? 'Not Assigned' }}
                    </div>
                </div>

                <div class="work-meta-row">
                    <div class="work-meta-label">
                        <i class="ri-bank-line text-warning"></i> Cost Center
                    </div>
                    <div class="work-meta-value">
                        {{ \App\Models\CostCenter::find($currentWork->cost_center_id)?->name ?? 'Not Assigned' }}
                    </div>
                </div>

                <div class="work-meta-row">
                    <div class="work-meta-label">
                        <i class="ri-building-4-line text-primary"></i> Department
                    </div>
                    <div class="work-meta-value">
                        {{ \App\Models\Department::find($currentWork->department_id)?->name ?? 'Not Assigned' }}
                    </div>
                </div>

                <div class="work-meta-row">
                    <div class="work-meta-label">
                        <i class="ri-user-star-line text-info"></i> Grade
                    </div>
                    <div class="work-meta-value">
                        {{ \App\Models\Grade::find($currentWork->grade_id)?->name ?? 'Not Assigned' }}
                    </div>
                </div>

                <div class="work-meta-row mb-0">
                    <div class="work-meta-label">
                        <i class="ri-id-card-line text-success"></i> Designation
                    </div>
                    <div class="work-meta-value">
                        {{ \App\Models\Designation::find($currentWork->designation_id)?->name ?? 'Not Assigned' }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="ri-briefcase-line fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No work profile record assigned yet.</p>
                    <button type="button" class="btn-hrms-crimson" onclick="openAddModal()">Assign Now</button>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Card: Managers -->
    <div class="col-lg-6 col-md-12">
        <div class="work-profile-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="work-card-title">Managers</h5>
            </div>

            @php
                $repManager = $currentWork && $currentWork->reportingManager ? $currentWork->reportingManager : null;
                $genManager = $currentWork && $currentWork->generalManager ? $currentWork->generalManager : null;
                $hrManager = $currentWork && $currentWork->hrManager ? $currentWork->hrManager : null;
                $indirectManager = $currentWork && $currentWork->indirectManager ? $currentWork->indirectManager : null;
            @endphp

            <!-- 1. Reporting Manager -->
            <div class="mb-4">
                <div class="manager-section-label">Reporting Manager</div>
                <div class="manager-item-box">
                    <div class="manager-item-left">
                        @if($repManager)
                            <div class="manager-item-avatar">
                                {{ strtoupper(substr($repManager->first_name ?? 'N', 0, 1) . substr($repManager->last_name ?? 'B', 0, 1)) }}
                            </div>
                            <div>
                                <div class="manager-item-name">{{ strtoupper($repManager->first_name . ' ' . $repManager->last_name) }}</div>
                                <div class="manager-item-role">{{ $repManager->designation->name ?? 'Not Assigned' }}</div>
                            </div>
                        @else
                            <div class="manager-item-avatar avatar-undefined">?</div>
                            <div>
                                <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-circle-edit" title="Edit Manager" onclick="openAssignManagerModal('reporting')">
                            <i class="ri-pencil-line"></i>
                        </button>
                        @if($currentWork && $currentWork->reporting_manager_id)
                            <form action="{{ route('employee.profile.work-profile.remove-manager', ['id' => $employee->id, 'work_profile_id' => $currentWork->id, 'type' => 'reporting']) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event, this, 'Are you sure you want to remove the reporting manager?');">
                                @csrf
                                <button type="submit" class="btn-circle-delete" title="Remove Manager">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn-circle-delete" title="Delete">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 2. General Manager -->
            <div class="mb-4">
                <div class="manager-section-label">General Manager</div>
                <div class="manager-item-box">
                    <div class="manager-item-left">
                        @if($genManager)
                            <div class="manager-item-avatar">
                                {{ strtoupper(substr($genManager->first_name ?? 'N', 0, 1) . substr($genManager->last_name ?? 'B', 0, 1)) }}
                            </div>
                            <div>
                                <div class="manager-item-name">{{ strtoupper($genManager->first_name . ' ' . $genManager->last_name) }}</div>
                                <div class="manager-item-role">{{ $genManager->designation->name ?? 'Not Assigned' }}</div>
                            </div>
                        @else
                            <div class="manager-item-avatar avatar-undefined">?</div>
                            <div>
                                <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-circle-edit" title="Edit Manager" onclick="openAssignManagerModal('general')">
                            <i class="ri-pencil-line"></i>
                        </button>
                        @if($currentWork && $currentWork->general_manager_id)
                            <form action="{{ route('employee.profile.work-profile.remove-manager', ['id' => $employee->id, 'work_profile_id' => $currentWork->id, 'type' => 'general']) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event, this, 'Are you sure you want to remove the general manager?');">
                                @csrf
                                <button type="submit" class="btn-circle-delete" title="Remove Manager">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn-circle-delete" title="Delete">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 3. HR Manager -->
            <div class="mb-4">
                <div class="manager-section-label">HR Manager</div>
                <div class="manager-item-box">
                    <div class="manager-item-left">
                        @if($hrManager)
                            <div class="manager-item-avatar">
                                {{ strtoupper(substr($hrManager->first_name ?? 'N', 0, 1) . substr($hrManager->last_name ?? 'B', 0, 1)) }}
                            </div>
                            <div>
                                <div class="manager-item-name">{{ strtoupper($hrManager->first_name . ' ' . $hrManager->last_name) }}</div>
                                <div class="manager-item-role">{{ $hrManager->designation->name ?? 'Not Assigned' }}</div>
                            </div>
                        @else
                            <div class="manager-item-avatar avatar-undefined">?</div>
                            <div>
                                <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-circle-edit" title="Edit Manager" onclick="openAssignManagerModal('hr')">
                            <i class="ri-pencil-line"></i>
                        </button>
                        @if($currentWork && $currentWork->hr_manager_id)
                            <form action="{{ route('employee.profile.work-profile.remove-manager', ['id' => $employee->id, 'work_profile_id' => $currentWork->id, 'type' => 'hr']) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event, this, 'Are you sure you want to remove the HR manager?');">
                                @csrf
                                <button type="submit" class="btn-circle-delete" title="Remove Manager">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn-circle-delete" title="Delete">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 4. Indirect Manager -->
            <div>
                <div class="manager-section-label">Indirect Manager</div>
                <div class="manager-item-box">
                    <div class="manager-item-left">
                        @if($indirectManager)
                            <div class="manager-item-avatar">
                                {{ strtoupper(substr($indirectManager->first_name ?? 'I', 0, 1) . substr($indirectManager->last_name ?? 'M', 0, 1)) }}
                            </div>
                            <div>
                                <div class="manager-item-name">{{ strtoupper($indirectManager->first_name . ' ' . $indirectManager->last_name) }}</div>
                                <div class="manager-item-role">{{ $indirectManager->designation->name ?? 'Not Assigned' }}</div>
                            </div>
                        @else
                            <div class="manager-item-avatar avatar-undefined">
                                <i class="ri-user-3-line"></i>
                            </div>
                            <div>
                                <div class="manager-item-name text-muted">Not Defined</div>
                                <div class="manager-item-role text-muted">Not Defined</div>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-circle-edit" title="Edit Manager" onclick="openAssignManagerModal('indirect')">
                            <i class="ri-pencil-line"></i>
                        </button>
                        @if($currentWork && $currentWork->indirect_manager_id)
                            <form action="{{ route('employee.profile.work-profile.remove-manager', ['id' => $employee->id, 'work_profile_id' => $currentWork->id, 'type' => 'indirect']) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event, this, 'Are you sure you want to remove the Indirect manager?');">
                                @csrf
                                <button type="submit" class="btn-circle-delete" title="Remove Manager">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn-circle-delete" title="Delete">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add / Edit Work Profile -->
<div class="modal fade" id="workProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="workProfileForm" method="POST" action="{{ route('employee.profile.work-profile.store', ['id' => $employee->id]) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Placement Revision</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Effective From (Month-Year) *</label>
                            <input type="month" class="form-control" name="effective_from" id="effective_from" required value="{{ date('Y-m') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business Unit *</label>
                            <select class="form-select" name="business_unit_id" id="business_unit_id" required>
                                <option value="">Select Unit</option>
                                @foreach($businessUnits as $bu)
                                    <option value="{{ $bu->id }}">{{ $bu->unit_name ?? $bu->business_name ?? 'Unit ' . $bu->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location *</label>
                            <select class="form-select" name="location_id" id="location_id" required>
                                <option value="">Select Location</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name ?? 'Loc ' . $loc->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cost Center</label>
                            <select class="form-select" name="cost_center_id" id="cost_center_id">
                                <option value="">Select Cost Center</option>
                                @foreach($costCenters as $cc)
                                    <option value="{{ $cc->id }}">{{ $cc->name ?? 'CC ' . $cc->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department *</label>
                            <select class="form-select" name="department_id" id="department_id" required>
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name ?? 'Dept ' . $dept->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Grade</label>
                            <select class="form-select" name="grade_id" id="grade_id">
                                <option value="">Select Grade</option>
                                @foreach($grades as $gr)
                                    <option value="{{ $gr->id }}">{{ $gr->name ?? 'Grade ' . $gr->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation *</label>
                            <select class="form-select" name="designation_id" id="designation_id" required>
                                <option value="">Select Designation</option>
                                @foreach($designations as $des)
                                    <option value="{{ $des->id }}">{{ $des->name ?? 'Desig ' . $des->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reporting Manager</label>
                            <select class="form-select" name="reporting_manager_id" id="reporting_manager_id">
                                <option value="">Select Reporting Manager</option>
                                @foreach($managers as $m)
                                    <option value="{{ $m->id }}">{{ $m->first_name }} {{ $m->last_name }} ({{ $m->employee_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">HR Manager</label>
                            <select class="form-select" name="hr_manager_id" id="hr_manager_id">
                                <option value="">Select HR Manager</option>
                                @foreach($managers as $m)
                                    <option value="{{ $m->id }}">{{ $m->first_name }} {{ $m->last_name }} ({{ $m->employee_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Indirect Manager</label>
                            <select class="form-select" name="indirect_manager_id" id="indirect_manager_id">
                                <option value="">Select Indirect Manager</option>
                                @foreach($managers as $m)
                                    <option value="{{ $m->id }}">{{ $m->first_name }} {{ $m->last_name }} ({{ $m->employee_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_promotion" id="is_promotion" value="1">
                                <label class="form-check-label fw-semibold" for="is_promotion">Post promotion announcement on Company Wall 🎉</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-hrms-crimson">Save Placement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Assign Manager -->
<div class="modal fade" id="assignManagerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ $currentWork ? route('employee.profile.work-profile.update', ['id' => $employee->id, 'work_profile_id' => $currentWork->id]) : route('employee.profile.work-profile.store', ['id' => $employee->id]) }}">
                @csrf
                @if($currentWork)
                    <input type="hidden" name="effective_from" value="{{ \Carbon\Carbon::parse($currentWork->effective_from)->format('Y-m') }}">
                    <input type="hidden" name="business_unit_id" value="{{ $currentWork->business_unit_id }}">
                    <input type="hidden" name="location_id" value="{{ $currentWork->location_id }}">
                    <input type="hidden" name="cost_center_id" value="{{ $currentWork->cost_center_id }}">
                    <input type="hidden" name="department_id" value="{{ $currentWork->department_id }}">
                    <input type="hidden" name="grade_id" value="{{ $currentWork->grade_id }}">
                    <input type="hidden" name="designation_id" value="{{ $currentWork->designation_id }}">
                    <input type="hidden" name="reporting_manager_id" id="modal_rep_id" value="{{ $currentWork->reporting_manager_id }}">
                    <input type="hidden" name="general_manager_id" id="modal_gen_id" value="{{ $currentWork->general_manager_id }}">
                    <input type="hidden" name="hr_manager_id" id="modal_hr_id" value="{{ $currentWork->hr_manager_id }}">
                    <input type="hidden" name="indirect_manager_id" id="modal_ind_id" value="{{ $currentWork->indirect_manager_id }}">
                @endif
                <div class="modal-header">
                    <h5 class="modal-title" id="assignManagerTitle">Assign Manager</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" id="assignManagerLabel">Select Manager</label>
                        <select class="form-select" id="manager_select_box" onchange="updateManagerHiddenField(this.value)">
                            <option value="">-- None / Remove --</option>
                            @foreach($managers as $m)
                                <option value="{{ $m->id }}">{{ $m->first_name }} {{ $m->last_name }} ({{ $m->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-hrms-crimson">Update Manager</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('page_script')
<script>
    let currentManagerType = 'reporting';

    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Add Placement Revision';
        document.getElementById('workProfileForm').action = "{{ route('employee.profile.work-profile.store', ['id' => $employee->id]) }}";
        $('#workProfileModal').modal('show');
    }

    function openEditModal(id, effectiveFrom, buId, locId, ccId, deptId, grId, desId, repId, genId, hrId, indId, isPromo) {
        document.getElementById('modalTitle').innerText = 'Edit Placement Revision';
        document.getElementById('workProfileForm').action = "/employee/profile/work-profile/" + id + "?id={{ $employee->id }}";
        
        document.getElementById('effective_from').value = effectiveFrom;
        document.getElementById('business_unit_id').value = buId || '';
        document.getElementById('location_id').value = locId || '';
        document.getElementById('cost_center_id').value = ccId || '';
        document.getElementById('department_id').value = deptId || '';
        document.getElementById('grade_id').value = grId || '';
        document.getElementById('designation_id').value = desId || '';
        document.getElementById('reporting_manager_id').value = repId || '';
        document.getElementById('general_manager_id').value = genId || '';
        document.getElementById('hr_manager_id').value = hrId || '';
        document.getElementById('indirect_manager_id').value = indId || '';
        document.getElementById('is_promotion').checked = isPromo;

        $('#workProfileModal').modal('show');
    }

    function openAssignManagerModal(type) {
        currentManagerType = type;
        const select = document.getElementById('manager_select_box');
        if (type === 'reporting') {
            document.getElementById('assignManagerTitle').innerText = 'Assign Reporting Manager';
            document.getElementById('assignManagerLabel').innerText = 'Select Reporting Manager';
            select.value = document.getElementById('modal_rep_id') ? document.getElementById('modal_rep_id').value : '';
        } else if (type === 'general') {
            document.getElementById('assignManagerTitle').innerText = 'Assign General Manager';
            document.getElementById('assignManagerLabel').innerText = 'Select General Manager';
            select.value = document.getElementById('modal_gen_id') ? document.getElementById('modal_gen_id').value : '';
        } else if (type === 'hr') {
            document.getElementById('assignManagerTitle').innerText = 'Assign HR Manager';
            document.getElementById('assignManagerLabel').innerText = 'Select HR Manager';
            select.value = document.getElementById('modal_hr_id') ? document.getElementById('modal_hr_id').value : '';
        } else {
            document.getElementById('assignManagerTitle').innerText = 'Assign Indirect Manager';
            document.getElementById('assignManagerLabel').innerText = 'Select Indirect Manager';
            select.value = document.getElementById('modal_ind_id') ? document.getElementById('modal_ind_id').value : '';
        }
        $('#assignManagerModal').modal('show');
    }

    function updateManagerHiddenField(val) {
        if (currentManagerType === 'reporting') {
            if (document.getElementById('modal_rep_id')) document.getElementById('modal_rep_id').value = val;
        } else if (currentManagerType === 'general') {
            if (document.getElementById('modal_gen_id')) document.getElementById('modal_gen_id').value = val;
        } else if (currentManagerType === 'hr') {
            if (document.getElementById('modal_hr_id')) document.getElementById('modal_hr_id').value = val;
        } else {
            if (document.getElementById('modal_ind_id')) document.getElementById('modal_ind_id').value = val;
        }
    }
</script>
@endsection