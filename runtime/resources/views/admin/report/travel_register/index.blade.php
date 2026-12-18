@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/travel-register.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="travel-register-page">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-text">
        <a href="{{ url('/reports') }}" class="text-decoration-none text-muted"><i class="ri-arrow-left-s-line"></i> Reports</a> / Attendance Reports / Travel Register
    </div>

    <!-- PAGE HEADER -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Travel Register</h4>
            <p class="page-subtitle">
                Shows details of travels with distance travelled by employees during a given date range.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- SUBSCRIPTION BANNER -->
    <div class="subscription-alert">
        <i class="ri-information-fill"></i>
        <span>You are currently not subscribed to <strong>Travel Addon</strong></span>
    </div>

    <!-- FILTER AREA -->
    <form method="GET" action="{{ route('travel_register') }}" id="travelFilterForm">
        <input type="hidden" name="action" id="actionInput" value="">

        <div class="filter-card">
            <!-- ROW 1: Business Unit, Location, Department -->
            <div class="filter-grid-row-1">
                <div class="filter-box">
                    <label>Business Unit</label>
                    <select name="business_unit_id" class="form-select">
                        <option value="">All Units</option>
                        @foreach($businessUnits as $bu)
                            <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>
                                {{ $bu->unit_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-box">
                    <label>Location</label>
                    <select name="location_id" class="form-select">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-box">
                    <label>Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dep)
                            <option value="{{ $dep->id }}" {{ request('department_id') == $dep->id ? 'selected' : '' }}>
                                {{ $dep->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- ROW 2: From, To, Salary Component, Distance Selection, Toggles -->
            <div class="filter-grid-row-2">
                <div class="filter-box date-box">
                    <label>From</label>
                    <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                </div>

                <div class="filter-box date-box">
                    <label>To</label>
                    <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                </div>

                <div class="filter-box component-box">
                    <label>Salary Component <i class="ri-information-fill text-muted" title="Salary component to link claims with"></i></label>
                    <select name="salary_component_id" class="form-select">
                        <option value="">- Select -</option>
                        @foreach($salaryComponents as $sc)
                            <option value="{{ $sc->id }}" {{ $salaryComponentId == $sc->id ? 'selected' : '' }}>
                                {{ $sc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-box distance-box">
                    <label>Distance Selection <i class="ri-information-fill text-muted" title="Select whether to show visits, travels, or both"></i></label>
                    <select name="distance_selection" class="form-select">
                        <option value="Visits" {{ $distanceSelection == 'Visits' ? 'selected' : '' }}>Visits</option>
                        <option value="Travels" {{ $distanceSelection == 'Travels' ? 'selected' : '' }}>Travels</option>
                        <option value="Both" {{ $distanceSelection == 'Both' ? 'selected' : '' }}>Both Visits & Travels</option>
                    </select>
                </div>

                <div class="toggle-group">
                    <label class="switch-label">
                        <span class="switch">
                            <input type="checkbox" name="hide_empty_records" value="1" {{ $hideEmptyRecords ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </span>
                        Hide Empty Records
                    </label>

                    <label class="switch-label">
                        <span class="switch">
                            <input type="checkbox" name="hide_images" value="1" {{ $hideImages ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </span>
                        Hide Images
                    </label>
                </div>
            </div>

            <!-- ROW 3: Filter by Employee Name, View Button, Export Dropdown -->
            <div class="filter-grid-row-3">
                <input type="text" name="employee_name" class="employee-search-box" placeholder="Filter by Employee Name" value="{{ request('employee_name') }}">

                <button type="submit" class="btn-view">
                    <i class="ri-table-line"></i> View
                </button>

                <div class="dropdown-export">
                    <button type="button" class="btn-export">
                        Export <i class="ri-arrow-down-s-line"></i>
                    </button>
                    <div class="export-menu">
                        <button type="button" id="exportExcelBtn">
                            <i class="ri-file-excel-2-line text-success"></i> Export to Excel
                        </button>
                        <button type="button" id="exportPdfBtn">
                            <i class="ri-file-pdf-2-line text-danger"></i> Export to PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- REPORT TABLE CARD -->
    <div class="report-table-card">
        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 250px;">EMPLOYEE</th>
                        <th style="width: 110px;" class="text-center">VISITS <i class="ri-information-fill text-danger" title="Total number of visits logged"></i></th>
                        <th style="width: 130px;" class="text-center">TRAVELS <i class="ri-information-fill text-danger" title="Total travels logged"></i></th>
                        <th style="width: 140px;" class="text-center">SUBMITTED <i class="ri-information-fill text-danger" title="Total distance/expense submitted"></i></th>
                        <th style="width: 140px;" class="text-center">APPROVED <i class="ri-information-fill text-danger" title="Total distance/expense approved"></i></th>
                        <th style="width: 140px;" class="text-end">AMOUNT <i class="ri-information-fill text-danger" title="Calculated reimbursement amount"></i></th>
                        <th style="width: 100px;" class="text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $row)
                        @php
                            $emp = $row['employee'];
                            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                            $empCode = $emp->employee_code ?? '-';
                        @endphp
                        <tr>
                            <td>
                                <div class="emp-name-col">{{ $empName }}</div>
                                <div class="emp-code-sub">Code: {{ $empCode }}</div>
                            </td>
                            <td class="text-center">
                                <span class="visits-badge">{{ $row['visits'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="distance-val">{{ $row['travels'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="distance-val">{{ $row['submitted'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="distance-val">{{ $row['approved'] }}</span>
                            </td>
                            <td class="text-end">
                                <span class="amount-val">{{ $row['amount'] }}</span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="View Punch Details" onclick="alert('Viewing punch details for {{ $empName }}')">
                                    <i class="ri-eye-line"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-message text-center p-5 text-muted">
                                <i class="ri-map-pin-line fs-2 mb-2 d-block text-secondary"></i>
                                No travel or visit records found for the selected criteria and date range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($paginatedEmployees) && $paginatedEmployees->hasPages())
            <div class="pagination-footer">
                <div class="page-info">
                    Showing <b>{{ $paginatedEmployees->firstItem() }}</b> to <b>{{ $paginatedEmployees->lastItem() }}</b> of <b>{{ $paginatedEmployees->total() }}</b> records
                </div>
                <div class="pagination-links-wrap">
                    {{ $paginatedEmployees->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection

@section('script')
<script src="{{ asset('assets/admin/js/travel-register.js') }}"></script>
@endsection
