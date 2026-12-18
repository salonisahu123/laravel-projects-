@extends('layouts.master')

@section('title')
    Employee Options
@endsection

@section('content')

<div class="helpdesk-header">
    <div class="breadcrumb-section">
        <span>Bulk Updates</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Employee Options</span>
    </div>

    <div class="header-content">
        <div class="header-left">
            <h4>Employee Options</h4>
            <p class="text-muted">
                Update employee options for multiple employees.
            </p>
        </div>
        <div class="header-buttons">
            <button type="button" class="btn btn-outline-success rounded-pill btn-sm" data-bs-toggle="offcanvas" data-bs-target="#helpOffcanvas" aria-controls="helpOffcanvas">
                <i class="ri-question-line align-bottom me-1"></i> Read Help
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="card-header border-bottom-0 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-1 fw-bold fs-16">Selections</h6>
                    <p class="text-muted fs-13 mb-0">Choose all employees at once or narrow the update using one or more employee groups.</p>
                </div>
                <button class="btn btn-outline-secondary btn-sm rounded-pill">Employee Filters</button>
            </div>
            
            <div class="card-body bg-light rounded mx-3 mb-3 p-3 mt-2 border">
                <div class="d-flex justify-content-between align-items-center mb-0">
                    <div>
                        <h6 class="mb-1 fw-semibold">Master Selection</h6>
                        <p class="text-muted fs-13 mb-0">Turn this on to include every employee across all groups below.</p>
                    </div>
                    <div class="form-check form-switch form-switch-md mb-0">
                        <input class="form-check-input" type="checkbox" id="selectAllEmployees">
                        <label class="form-check-label fw-bold ms-2" for="selectAllEmployees">Select All Employees</label>
                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="row row-cols-1 row-cols-md-3 g-3">
                    
                    <!-- Business Units -->
                    <div class="col">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-muted fs-13">Business Units</h6>
                                    <small class="text-muted" style="font-size: 11px;">Select individual business units or all.</small>
                                </div>
                                <div class="form-check form-switch form-switch-sm">
                                    <input class="form-check-input" type="checkbox" id="allBusinessUnits">
                                    <label class="form-check-label fw-bold ms-1" for="allBusinessUnits">All</label>
                                </div>
                            </div>
                            <div style="max-height: 150px; overflow-y: auto;">
                                @foreach($businessUnits as $unit)
                                <div class="form-check form-switch form-switch-sm mb-2">
                                    <input class="form-check-input filter-bu" type="checkbox" id="bu_{{ $unit->id }}" value="{{ $unit->id }}">
                                    <label class="form-check-label text-uppercase fs-12" for="bu_{{ $unit->id }}">{{ $unit->unit_name ?? $unit->name ?? $unit->business_unit_name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Locations -->
                    <div class="col">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-muted fs-13">Locations</h6>
                                    <small class="text-muted" style="font-size: 11px;">Select individual locations or all.</small>
                                </div>
                                <div class="form-check form-switch form-switch-sm">
                                    <input class="form-check-input" type="checkbox" id="allLocations">
                                    <label class="form-check-label fw-bold ms-1" for="allLocations">All</label>
                                </div>
                            </div>
                            <div style="max-height: 150px; overflow-y: auto;">
                                @foreach($locations as $loc)
                                <div class="form-check form-switch form-switch-sm mb-2">
                                    <input class="form-check-input filter-loc" type="checkbox" id="loc_{{ $loc->id }}" value="{{ $loc->id }}">
                                    <label class="form-check-label text-uppercase fs-12" for="loc_{{ $loc->id }}">{{ $loc->name ?? $loc->location_name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Cost Centers -->
                    <div class="col">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-muted fs-13">Cost Centers</h6>
                                    <small class="text-muted" style="font-size: 11px;">Select individual cost centers or all.</small>
                                </div>
                                <div class="form-check form-switch form-switch-sm">
                                    <input class="form-check-input" type="checkbox" id="allCostCenters">
                                    <label class="form-check-label fw-bold ms-1" for="allCostCenters">All</label>
                                </div>
                            </div>
                            <div style="max-height: 150px; overflow-y: auto;">
                                @foreach($costCenters as $cc)
                                <div class="form-check form-switch form-switch-sm mb-2">
                                    <input class="form-check-input filter-cc" type="checkbox" id="cc_{{ $cc->id }}" value="{{ $cc->id }}">
                                    <label class="form-check-label text-uppercase fs-12" for="cc_{{ $cc->id }}">{{ $cc->name ?? $cc->cost_center_name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Departments -->
                    <div class="col">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-muted fs-13">Departments</h6>
                                    <small class="text-muted" style="font-size: 11px;">Select individual departments or all.</small>
                                </div>
                                <div class="form-check form-switch form-switch-sm">
                                    <input class="form-check-input" type="checkbox" id="allDepartments">
                                    <label class="form-check-label fw-bold ms-1" for="allDepartments">All</label>
                                </div>
                            </div>
                            <div style="max-height: 150px; overflow-y: auto;">
                                @foreach($departments as $dept)
                                <div class="form-check form-switch form-switch-sm mb-2">
                                    <input class="form-check-input filter-dept" type="checkbox" id="dept_{{ $dept->id }}" value="{{ $dept->id }}">
                                    <label class="form-check-label text-uppercase fs-12" for="dept_{{ $dept->id }}">{{ $dept->name ?? $dept->department_name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Designations -->
                    <div class="col">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-muted fs-13">Designations</h6>
                                    <small class="text-muted" style="font-size: 11px;">Select individual designations or all.</small>
                                </div>
                                <div class="form-check form-switch form-switch-sm">
                                    <input class="form-check-input" type="checkbox" id="allDesignations">
                                    <label class="form-check-label fw-bold ms-1" for="allDesignations">All</label>
                                </div>
                            </div>
                            <div style="max-height: 150px; overflow-y: auto;">
                                @foreach($designations as $desig)
                                <div class="form-check form-switch form-switch-sm mb-2">
                                    <input class="form-check-input filter-desig" type="checkbox" id="desig_{{ $desig->id }}" value="{{ $desig->id }}">
                                    <label class="form-check-label text-uppercase fs-12" for="desig_{{ $desig->id }}">{{ $desig->name ?? $desig->designation_name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Options Container -->
        <div class="card mb-5 pb-5">
            <div class="card-body p-0">
                <!-- Salary Calculations & Deductions -->
                <div class="bg-light p-3 border-bottom border-top">
                    <h6 class="mb-1 fw-bold">Salary Calculations & Deductions</h6>
                    <p class="text-muted fs-13 mb-0">Changes made here will be applicable on latest salary revisions of selected employee(s)</p>
                </div>
                
                <div class="p-3">
                    <table class="table table-borderless table-nowrap mb-0 align-middle w-100">
                        <tbody>
                            @php
                            $salaryOptions = [
                                'DO NOT Deduct ESI',
                                'Deduct ESI Above Ceiling',
                                'DO NOT Deduct PF',
                                'DO NOT Deduct Pension (PF)',
                                'Deduct PF Above Ceiling<br><small class="text-muted">(Employee)</small>',
                                'Deduct PF Above Ceiling<br><small class="text-muted">(Employer)</small>',
                                'Deduct PF on Gross Salary',
                                'Deduct PF Extra Contribution',
                                'DO NOT Deduct Professional Tax'
                            ];
                            @endphp
                            @foreach($salaryOptions as $opt)
                            <tr>
                                <td style="width: 300px;">{!! $opt !!}</td>
                                <td>
                                    <button class="btn btn-outline-success btn-sm me-1 rounded-1 btn-turn-on" data-setting="{{ strip_tags($opt) }}" data-val="ON">Turn ON</button>
                                    <button class="btn btn-outline-danger btn-sm rounded-1 px-2 btn-turn-off" data-setting="{{ strip_tags($opt) }}" data-val="OFF">Turn OFF</button>
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td>Professional Tax State</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <select class="form-select form-select-sm w-auto" id="pt_state">
                                            <option value="">- Select State -</option>
                                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                            <option value="Assam">Assam</option>
                                            <option value="Bihar">Bihar</option>
                                            <option value="Chhattisgarh">Chhattisgarh</option>
                                            <option value="Goa">Goa</option>
                                            <option value="Gujarat">Gujarat</option>
                                            <option value="Haryana">Haryana</option>
                                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                                            <option value="Jharkhand">Jharkhand</option>
                                            <option value="Karnataka">Karnataka</option>
                                            <option value="Kerala">Kerala</option>
                                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                                            <option value="Maharashtra">Maharashtra</option>
                                            <option value="Manipur">Manipur</option>
                                            <option value="Meghalaya">Meghalaya</option>
                                            <option value="Mizoram">Mizoram</option>
                                            <option value="Nagaland">Nagaland</option>
                                            <option value="Odisha">Odisha</option>
                                            <option value="Punjab">Punjab</option>
                                            <option value="Rajasthan">Rajasthan</option>
                                            <option value="Sikkim">Sikkim</option>
                                            <option value="Tamil Nadu">Tamil Nadu</option>
                                            <option value="Telangana">Telangana</option>
                                            <option value="Tripura">Tripura</option>
                                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                                            <option value="Uttarakhand">Uttarakhand</option>
                                            <option value="West Bengal">West Bengal</option>
                                            <option value="Delhi">Delhi</option>
                                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                            <option value="Ladakh">Ladakh</option>
                                            <option value="Puducherry">Puducherry</option>
                                        </select>
                                        <button class="btn btn-outline-primary btn-sm rounded-1 btn-save-opt" data-setting="Professional Tax State" data-target="#pt_state"><i class="ri-save-line me-1"></i> Save</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>DO NOT Deduct Income Tax (TDS)</td>
                                <td>
                                    <button class="btn btn-outline-success btn-sm me-1 rounded-1 btn-turn-on" data-setting="DO NOT Deduct Income Tax (TDS)" data-val="ON">Turn ON</button>
                                    <button class="btn btn-outline-danger btn-sm rounded-1 px-2 btn-turn-off" data-setting="DO NOT Deduct Income Tax (TDS)" data-val="OFF">Turn OFF</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Income Tax Regime (Section 115BAC)</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <select class="form-select form-select-sm w-auto" id="it_year">
                                            <option>2025-26</option>
                                        </select>
                                        <select class="form-select form-select-sm w-auto" id="it_regime">
                                            <option>New Regime</option>
                                            <option>Old Regime</option>
                                        </select>
                                        <button class="btn btn-outline-primary btn-sm rounded-1 btn-save-opt" data-setting="Income Tax Regime" data-target="#it_regime"><i class="ri-save-line me-1"></i> Save</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>DO NOT Deduct LWF</td>
                                <td>
                                    <button class="btn btn-outline-success btn-sm me-1 rounded-1 btn-turn-on" data-setting="DO NOT Deduct LWF" data-val="ON">Turn ON</button>
                                    <button class="btn btn-outline-danger btn-sm rounded-1 px-2 btn-turn-off" data-setting="DO NOT Deduct LWF" data-val="OFF">Turn OFF</button>
                                </td>
                            </tr>
                            <tr>
                                <td>LWF State</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <select class="form-select form-select-sm w-auto" id="lwf_state">
                                            <option value="">- Select State -</option>
                                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                            <option value="Assam">Assam</option>
                                            <option value="Bihar">Bihar</option>
                                            <option value="Chhattisgarh">Chhattisgarh</option>
                                            <option value="Goa">Goa</option>
                                            <option value="Gujarat">Gujarat</option>
                                            <option value="Haryana">Haryana</option>
                                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                                            <option value="Jharkhand">Jharkhand</option>
                                            <option value="Karnataka">Karnataka</option>
                                            <option value="Kerala">Kerala</option>
                                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                                            <option value="Maharashtra">Maharashtra</option>
                                            <option value="Manipur">Manipur</option>
                                            <option value="Meghalaya">Meghalaya</option>
                                            <option value="Mizoram">Mizoram</option>
                                            <option value="Nagaland">Nagaland</option>
                                            <option value="Odisha">Odisha</option>
                                            <option value="Punjab">Punjab</option>
                                            <option value="Rajasthan">Rajasthan</option>
                                            <option value="Sikkim">Sikkim</option>
                                            <option value="Tamil Nadu">Tamil Nadu</option>
                                            <option value="Telangana">Telangana</option>
                                            <option value="Tripura">Tripura</option>
                                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                                            <option value="Uttarakhand">Uttarakhand</option>
                                            <option value="West Bengal">West Bengal</option>
                                            <option value="Delhi">Delhi</option>
                                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                            <option value="Ladakh">Ladakh</option>
                                            <option value="Puducherry">Puducherry</option>
                                        </select>
                                        <button class="btn btn-outline-primary btn-sm rounded-1 btn-save-opt" data-setting="LWF State" data-target="#lwf_state"><i class="ri-save-line me-1"></i> Save</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Attendance & Punches -->
                <div class="bg-light p-3 border-bottom border-top">
                    <h6 class="mb-0 fw-bold">Attendance & Punches</h6>
                </div>
                <div class="p-3">
                    <table class="table table-borderless table-nowrap mb-0 align-middle w-100">
                        <tbody>
                            @php
                            $attendanceOptions = [
                                'Enable Selfie Punch',
                                'Enable Remote Punch',
                                'Enable Missed Punch',
                                'Enable Web/Chat Punch',
                                'Enable Time Relaxation',
                                'Scan at all locations',
                                'Ignore Time Strikes'
                            ];
                            @endphp
                            @foreach($attendanceOptions as $opt)
                            <tr>
                                <td style="width: 300px;">{{ $opt }}</td>
                                <td>
                                    <button class="btn btn-outline-success btn-sm me-1 rounded-1 btn-turn-on" data-setting="{{ $opt }}" data-val="ON">Turn ON</button>
                                    <button class="btn btn-outline-danger btn-sm rounded-1 px-2 btn-turn-off" data-setting="{{ $opt }}" data-val="OFF">Turn OFF</button>
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td>Missed Punch Limit</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <input type="number" id="missed_punch_limit" class="form-control form-control-sm w-auto text-center" style="max-width: 60px;" value="2">
                                        <button class="btn btn-outline-primary btn-sm rounded-1 btn-save-opt" data-setting="Missed Punch Limit" data-target="#missed_punch_limit"><i class="ri-save-line me-1"></i> Save</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Strike Exemption Limit</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <input type="number" id="strike_exemption_limit" class="form-control form-control-sm w-auto text-center" style="max-width: 60px;" value="2">
                                        <button class="btn btn-outline-primary btn-sm rounded-1 btn-save-opt" data-setting="Strike Exemption Limit" data-target="#strike_exemption_limit"><i class="ri-save-line me-1"></i> Save</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Policies & Profile -->
                <div class="bg-light p-3 border-bottom border-top">
                    <h6 class="mb-0 fw-bold">Policies & Profile</h6>
                </div>
                <div class="p-3">
                    <table class="table table-borderless table-nowrap mb-0 align-middle w-100">
                        <tbody>
                            <tr>
                                <td style="width: 300px; vertical-align: top;">
                                    <div>Weekoff Policy</div>
                                    <small class="text-muted fs-12">Choose one</small>
                                </td>
                                <td>
                                    <div>
                                        @foreach($weekOffPolicies as $policy)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input" type="radio" name="weekoff_policy" id="wp_{{ $policy->id }}" value="{{ $policy->id }}">
                                            <label class="form-check-label fs-13" for="wp_{{ $policy->id }}">{{ $policy->name ?? $policy->policy_name }}</label>
                                        </div>
                                        @endforeach
                                        @if($weekOffPolicies->isEmpty())
                                        <div class="form-check mb-1">
                                            <input class="form-check-input" type="radio" name="weekoff_policy" id="wp_gen" value="general">
                                            <label class="form-check-label fs-13" for="wp_gen">General Weekoff Policy</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="weekoff_policy" id="wp_t2" value="testing2">
                                            <label class="form-check-label fs-13" for="wp_t2">TESTING 2</label>
                                        </div>
                                        @endif
                                        <button class="btn btn-outline-primary btn-sm rounded-1 mt-1 px-3 btn-apply-opt" data-setting="weekoff_policy" data-radio-group="weekoff_policy">Apply</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top;" class="pt-4">
                                    <div>Overtime Policy</div>
                                    <small class="text-muted fs-12">Choose one</small>
                                </td>
                                <td class="pt-4">
                                    <div>
                                        @foreach($overtimePolicies as $policy)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input" type="radio" name="overtime_policy" id="op_{{ $policy->id }}" value="{{ $policy->id }}">
                                            <label class="form-check-label fs-13" for="op_{{ $policy->id }}">{{ $policy->name ?? $policy->policy_name }}</label>
                                        </div>
                                        @endforeach
                                        @if($overtimePolicies->isEmpty())
                                        <div class="text-muted fs-13 mb-2">No Overtime Policies found.</div>
                                        @endif
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="overtime_policy" id="op_na" value="na">
                                            <label class="form-check-label fs-13" for="op_na">Overtime Not Applicable</label>
                                        </div>
                                        <button class="btn btn-outline-primary btn-sm rounded-1 mt-1 px-3 btn-apply-opt" data-setting="overtime_policy" data-radio-group="overtime_policy">Apply</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top;" class="pt-4">
                                    <div>Leave Policies</div>
                                    <small class="text-muted fs-12">Choose one or more</small>
                                </td>
                                <td class="pt-4">
                                    <div>
                                        @foreach($leavePolicies as $policy)
                                        <div class="form-check form-switch form-switch-sm mb-2">
                                            <input class="form-check-input lp-checkbox" type="checkbox" id="lp_{{ $policy->id }}" value="{{ $policy->id }}">
                                            <label class="form-check-label fs-13 fw-semibold" for="lp_{{ $policy->id }}">{{ $policy->name ?? $policy->policy_name }}</label>
                                        </div>
                                        @endforeach
                                        @if($leavePolicies->isEmpty())
                                        <div class="text-muted fs-13 mb-2">No Leave Policies found.</div>
                                        @endif
                                        <button class="btn btn-outline-primary btn-sm rounded-1 mt-1 px-3 btn-apply-opt" data-setting="leave_policies" data-checkbox-group=".lp-checkbox">Apply</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top;" class="pt-4">
                                    <div>Time Rules</div>
                                    <small class="text-muted fs-12">Choose one or more</small>
                                </td>
                                <td class="pt-4">
                                    <div>
                                        @foreach($timeRules as $rule)
                                        <div class="form-check form-switch form-switch-sm mb-2">
                                            <input class="form-check-input tr-checkbox" type="checkbox" id="tr_{{ $rule->id }}" value="{{ $rule->id }}">
                                            <label class="form-check-label fs-13" for="tr_{{ $rule->id }}">
                                                <strong># {{ $rule->id }} {{ $rule->name ?? $rule->rule_name }}</strong><br>
                                                <small class="text-muted">- {{ $rule->description ?? 'Time Rule Details' }}</small>
                                            </label>
                                        </div>
                                        @endforeach
                                        @if($timeRules->isEmpty())
                                        <div class="text-muted fs-13 mb-2">No Time Rules found.</div>
                                        @endif
                                        <button class="btn btn-outline-primary btn-sm rounded-1 mt-1 px-3 btn-apply-opt" data-setting="time_rules" data-checkbox-group=".tr-checkbox">Apply</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>



                <!-- Community Feed -->
                <div class="bg-light p-3 border-bottom border-top">
                    <h6 class="mb-0 fw-bold">Community Feed</h6>
                </div>
                <div class="p-3">
                    <table class="table table-borderless table-nowrap mb-0 align-middle w-100">
                        <tbody>
                            @php
                            $commOptions = [
                                'Make Community Admin',
                                'Allow Posting',
                                'Allow Commenting'
                            ];
                            @endphp
                            @foreach($commOptions as $opt)
                            <tr>
                                <td style="width: 300px;">{{ $opt }}</td>
                                <td>
                                    <button class="btn btn-outline-success btn-sm me-1 rounded-1 btn-turn-on" data-setting="{{ $opt }}" data-val="ON">Turn ON</button>
                                    <button class="btn btn-outline-danger btn-sm rounded-1 px-2 btn-turn-off" data-setting="{{ $opt }}" data-val="OFF">Turn OFF</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Workman Options -->
                <div class="bg-light p-3 border-bottom border-top">
                    <h6 class="mb-0 fw-bold">Workman Options</h6>
                </div>
                <div class="p-3">
                    <table class="table table-borderless table-nowrap mb-0 align-middle w-100">
                        <tbody>
                            @php
                            $workmanOptions = [
                                'PIN Never Expires',
                                'Allow Multi-Device Logins'
                            ];
                            @endphp
                            @foreach($workmanOptions as $opt)
                            <tr>
                                <td style="width: 300px;">{{ $opt }}</td>
                                <td>
                                    <button class="btn btn-outline-success btn-sm me-1 rounded-1 btn-turn-on" data-setting="{{ $opt }}" data-val="ON">Turn ON</button>
                                    <button class="btn btn-outline-danger btn-sm rounded-1 px-2 btn-turn-off" data-setting="{{ $opt }}" data-val="OFF">Turn OFF</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="position-fixed" style="bottom: 20px; right: 20px; z-index: 1000;">
    <button class="btn btn-dark rounded-pill px-3 shadow-lg d-flex align-items-center gap-2">
        <span>Selected Employees</span>
        <span class="badge bg-white text-dark rounded-circle" id="selectedEmployeesCount" style="width: 20px; height: 20px; padding: 3px 0;">0</span>
    </button>
</div>

<style>
    .form-switch.form-switch-md .form-check-input {
        width: 2.5rem;
        height: 1.25rem;
    }
    .form-switch.form-switch-sm .form-check-input {
        width: 1.8rem;
        height: 0.9rem;
    }
    .table-borderless td, .table-borderless th {
        padding: 0.5rem 0.5rem;
    }
</style>

<!-- Help Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="helpOffcanvas" aria-labelledby="helpOffcanvasLabel" style="width: 450px;">
    <div class="offcanvas-header bg-light border-bottom">
        <h5 class="offcanvas-title fw-bold" id="helpOffcanvasLabel">Employee Options</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p>The Employee Options page under Bulk Updates allows administrators to update multiple employee settings in a single action. This feature helps save time and ensures consistency when applying common configurations such as leave policies, salary calculation rules, statutory deductions, and other employee-related options across selected employees.</p>
        <p>By using filters and one-click actions, you can efficiently apply updates to all employees or a specific group based on business rules.</p>
        <p>To access Employee option page, Go to <strong>Bulk Updates > Employee Options</strong> from the left-hand menu.</p>
        <p>The page displays a set of selection filters at the top, followed by configurable employee options below.</p>
        
        <h6 class="fw-bold mt-4">Selecting Employees for Bulk Update</h6>
        <p>At the top of the page, you can filter employees using the following criteria:</p>
        <ul>
            <li>Business Unit</li>
            <li>Location</li>
            <li>Cost Center</li>
            <li>Department</li>
            <li>Designation</li>
        </ul>
        <p>You can apply filters in the following ways:</p>
        <ul>
            <li>Select All values under a category, or click the Select All Employees option.</li>
            <li>Select specific values based on your requirements.</li>
        </ul>
        <p>Once the filters are applied, the system will automatically display the total number of selected employees, making it clear how many employee records will be impacted by the update.</p>

        <h6 class="fw-bold mt-4">Updating Employee Options in Bulk</h6>
        <p>After selecting employees:</p>
        <ul>
            <li>Scroll down the page to view the list of configurable options.</li>
            <li>These options include, but are not limited to:
                <ul>
                    <li>Leave policy settings</li>
                    <li>Salary calculation rules</li>
                    <li>Statutory deductions (PF, ESI, Pension, etc.)</li>
                    <li>Other employee configuration options</li>
                </ul>
            </li>
        </ul>
        <p>Each setting can be enabled or disabled using a simple Turn ON / Turn OFF option.</p>
        <p>Changes made on this page are applied in a single click to all selected employees, ensuring quick and uniform updates.</p>
        <div class="alert alert-warning py-2 px-3 fs-13">
            <strong>Note:</strong> Salary-related changes will be applied to the latest salary revision of the selected employees.
        </div>

        <h6 class="fw-bold mt-4">Use Case Examples</h6>
        <ul>
            <li>Applying a new leave policy to all employees in a specific department</li>
            <li>Updating PF or ESI deduction rules for employees at a particular location</li>
            <li>Enabling or disabling salary calculation options for a defined group of employees</li>
        </ul>

        <h6 class="fw-bold mt-4">Conclusion</h6>
        <p>The Employee Options (Bulk Updates) feature is a powerful tool for managing large employee groups efficiently. By allowing administrators to filter employees and apply multiple configuration changes in one action, it minimizes manual effort, reduces errors, and ensures uniform policy implementation across the organization. This feature is especially useful for organizations managing multiple departments, locations, or large workforces.</p>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
        var csrfToken = '{{ csrf_token() }}';

        const filterSelectors = {
            business_units: '.filter-bu',
            locations: '.filter-loc',
            cost_centers: '.filter-cc',
            departments: '.filter-dept',
            designations: '.filter-desig'
        };

        function getFilters() {
            let filters = { select_all: $('#selectAllEmployees').is(':checked') };
            for (const [key, selector] of Object.entries(filterSelectors)) {
                filters[key] = [];
                $(selector + ':checked').each(function() {
                    filters[key].push($(this).val());
                });
            }
            return filters;
        }

        function updateEmployeeCount() {
            let filters = getFilters();
            filters._token = csrfToken;
            
            $.ajax({
                url: "{{ route('bulk.options.count') }}",
                type: 'POST',
                data: filters,
                success: function(response) {
                    $('#selectedEmployeesCount').text(response.count);
                },
                error: function() {
                    console.error('Failed to fetch employee count');
                }
            });
        }

        // Event listener for individual filters
        $('.filter-bu, .filter-loc, .filter-cc, .filter-dept, .filter-desig').on('change', function() {
            updateEmployeeCount();
        });

        // Master "Select All Employees" toggle
        $('#selectAllEmployees').on('change', function() {
            let isChecked = $(this).is(':checked');
            // Check all section toggles
            $('#allBusinessUnits, #allLocations, #allCostCenters, #allDepartments, #allDesignations').prop('checked', isChecked);
            // Check all individual toggles
            $('.filter-bu, .filter-loc, .filter-cc, .filter-dept, .filter-desig').prop('checked', isChecked);
            
            updateEmployeeCount();
        });

        // "All" toggles for each category
        $('#allBusinessUnits').on('change', function() { $('.filter-bu').prop('checked', $(this).is(':checked')); updateEmployeeCount(); });
        $('#allLocations').on('change', function() { $('.filter-loc').prop('checked', $(this).is(':checked')); updateEmployeeCount(); });
        $('#allCostCenters').on('change', function() { $('.filter-cc').prop('checked', $(this).is(':checked')); updateEmployeeCount(); });
        $('#allDepartments').on('change', function() { $('.filter-dept').prop('checked', $(this).is(':checked')); updateEmployeeCount(); });
        $('#allDesignations').on('change', function() { $('.filter-desig').prop('checked', $(this).is(':checked')); updateEmployeeCount(); });

        // Update Option Action
        $('.btn-turn-on, .btn-turn-off, .btn-save-opt, .btn-apply-opt').on('click', function(e) {
            e.preventDefault();
            let setting = $(this).data('setting');
            let val = $(this).data('val');
            
            // If it's a save or apply, get value from related input
            if ($(this).hasClass('btn-save-opt') || $(this).hasClass('btn-apply-opt')) {
                let target = $(this).data('target');
                if (target) {
                    val = $(target).val();
                } else if ($(this).data('radio-group')) {
                    val = $('input[name="' + $(this).data('radio-group') + '"]:checked').val();
                } else if ($(this).data('checkbox-group')) {
                    val = [];
                    $($(this).data('checkbox-group') + ':checked').each(function() {
                        val.push($(this).val());
                    });
                }
            }

            let filters = getFilters();

            let $btn = $(this);
            let originalText = $btn.html();
            $btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Wait...');
            $btn.prop('disabled', true);

            $.ajax({
                url: "{{ route('bulk.options.update') }}",
                type: 'POST',
                data: {
                    _token: csrfToken,
                    filters: filters,
                    setting: setting,
                    value: val
                },
                success: function(response) {
                    $btn.html(originalText).prop('disabled', false);
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Applied Successfully!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                        
                        // Visual feedback on the buttons
                        if ($btn.hasClass('btn-turn-on')) {
                            $btn.removeClass('btn-outline-success').addClass('btn-success');
                            $btn.siblings('.btn-turn-off').removeClass('btn-danger').addClass('btn-outline-danger');
                        } else if ($btn.hasClass('btn-turn-off')) {
                            $btn.removeClass('btn-outline-danger').addClass('btn-danger');
                            $btn.siblings('.btn-turn-on').removeClass('btn-success').addClass('btn-outline-success');
                        } else {
                            $btn.removeClass('btn-outline-primary').addClass('btn-primary');
                            setTimeout(() => {
                                $btn.removeClass('btn-primary').addClass('btn-outline-primary');
                            }, 3000);
                        }

                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Update Failed',
                            text: response.message || 'Could not update options.',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                },
                error: function() {
                    $btn.html(originalText).prop('disabled', false);
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while communicating with the server.',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        });

        // Initialize count
        updateEmployeeCount();
    });
</script>
@endsection
