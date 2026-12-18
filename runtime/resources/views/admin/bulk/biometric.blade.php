@extends('layouts.master')

@section('title', 'Biometric Codes')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Bulk Updates / Biometric Codes</h4>
            <div class="page-title-right">
                <a href="#" class="btn btn-sm btn-soft-primary"><i class="ri-question-line"></i> Read Help</a>
            </div>
        </div>
        <p class="text-muted">View or update Biometric codes for multiple employees.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('bulk.biometric') }}" class="mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Location</label>
                    <select class="form-select form-select-sm" name="location_id">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->location_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Department</label>
                    <select class="form-select form-select-sm" name="department_id">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->department_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Employee</label>
                    <input type="text" class="form-control form-control-sm" name="employee_name" value="{{ request('employee_name') }}" placeholder="Search by name or code">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Biometric Code</label>
                    <input type="text" class="form-control form-control-sm" name="biometric_code" value="{{ request('biometric_code') }}" placeholder="Search code">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="ri-search-line"></i> Search</button>
                </div>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('bulk.biometric.update') }}">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">SN</th>
                            <th width="30%">EMPLOYEE</th>
                            <th width="20%">LOCATION</th>
                            <th width="20%">DEPARTMENT</th>
                            <th width="25%">BIOMETRIC CODE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $index => $emp)
                            <tr>
                                <td>{{ $employees->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-bold">{{ strtoupper($emp->first_name . ' ' . $emp->last_name) }}</div>
                                    <div class="small text-muted">{{ $emp->employee_code }}</div>
                                </td>
                                <td>
                                    <div class="small"><i class="ri-map-pin-line text-danger"></i> {{ strtoupper($emp->currentWorkProfile->location->location_name ?? 'N/A') }}</div>
                                </td>
                                <td>
                                    <div class="small"><i class="ri-building-line text-muted"></i> {{ $emp->currentWorkProfile->department->department_name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="biometric_codes[{{ $emp->id }}]" value="{{ $emp->profile?->biometric_code ?? $emp->employee_code }}" placeholder="{{ $emp->employee_code }}">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    {{ $employees->links('pagination::bootstrap-5') }}
                </div>
                @if($employees->count() > 0)
                <button type="submit" class="btn btn-success px-4"><i class="ri-save-line"></i> Update Records</button>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
