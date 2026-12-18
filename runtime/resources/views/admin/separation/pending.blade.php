@extends('layouts.master')

@section('title')
    Pending Exits
@endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')

<div class="helpdesk-header mb-4">
    <div class="breadcrumb-section">
        <span>Employees</span>
        <i class="ri-arrow-right-s-line"></i>
        <a href="{{ route('separation.dashboard') }}">Separation & Offboarding</a>
        <i class="ri-arrow-right-s-line"></i>
        <span>Pending Exits</span>
    </div>

    <div class="header-content d-flex justify-content-between align-items-center">
        <div class="header-left">
            <h4>Pending Exits</h4>
            <p class="text-muted mb-0">Manage and process Full & Final settlements for pending exits.</p>
        </div>
        <div class="header-right d-flex gap-2">
            <a href="{{ route('separation.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-dashboard-line me-1"></i> Dashboard
            </a>
            <a href="{{ route('separation.create') }}" class="btn btn-danger btn-sm" style="background-color: #8B2830; border-color: #8B2830;">
                <i class="ri-add-line me-1"></i> Add New Exit
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('separation.pending') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Exit Date From</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Exit Date To</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Exit Reason</label>
                <select name="exit_reason" class="form-select">
                    <option value="">All Reasons</option>
                    <option value="Resignation" {{ request('exit_reason') == 'Resignation' ? 'selected' : '' }}>Resignation</option>
                    <option value="Termination" {{ request('exit_reason') == 'Termination' ? 'selected' : '' }}>Termination</option>
                    <option value="Absconding" {{ request('exit_reason') == 'Absconding' ? 'selected' : '' }}>Absconding</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="pendingExitsTable">
                <thead class="table-light">
                    <tr>
                        <th>Employee</th>
                        <th>DOJ</th>
                        <th>Resignation Date</th>
                        <th>Exit Date</th>
                        <th>Planned vs Actual Notice</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingExits as $exit)
                    @php
                        $plannedNotice = 30; // Mocked
                        $actualNotice = $exit->resignation_date ? \Carbon\Carbon::parse($exit->resignation_date)->diffInDays($exit->exit_date) : 0;
                        $noticeDiff = $actualNotice - $plannedNotice;
                        $noticeClass = $noticeDiff < 0 ? 'text-danger' : 'text-success';
                    @endphp
                    <tr id="row-{{ $exit->id }}">
                        <td>
                            <strong>{{ $exit->employee->first_name }} {{ $exit->employee->last_name }}</strong><br>
                            <small class="text-muted">{{ $exit->employee->employee_code }}</small>
                        </td>
                        <td>{{ $exit->employee->joining_date ? $exit->employee->joining_date->format('d M, Y') : 'N/A' }}</td>
                        <td>{{ $exit->resignation_date ? $exit->resignation_date->format('d M, Y') : 'N/A' }}</td>
                        <td>{{ $exit->exit_date->format('d M, Y') }}</td>
                        <td>
                            <div>Planned: {{ $plannedNotice }} Days</div>
                            <div>Actual: {{ $actualNotice }} Days <span class="{{ $noticeClass }} fw-medium">({{ $noticeDiff > 0 ? '+' : '' }}{{ $noticeDiff }})</span></div>
                        </td>
                        <td>{{ $exit->exit_reason }}</td>
                        <td>
                            @if($exit->status == 'Processed')
                                <span class="badge bg-success-subtle text-success">Processed</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning">{{ $exit->status }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" 
                                        class="btn btn-sm btn-primary btn-process" 
                                        data-id="{{ $exit->id }}" 
                                        data-name="{{ $exit->employee->first_name }} {{ $exit->employee->last_name }}" 
                                        title="Process F&F & Move to Ex-Employees">
                                    <i class="ri-check-line me-1"></i> Process F&F
                                </button>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger btn-cancel" 
                                        data-id="{{ $exit->id }}" 
                                        data-name="{{ $exit->employee->first_name }} {{ $exit->employee->last_name }}"
                                        title="Cancel Exit">
                                    <i class="ri-close-line"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
    $(document).ready(function() {
        $('#pendingExitsTable').DataTable({
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search exits..."
            },
            order: [[3, 'asc']] // Sort by Exit Date
        });

        const baseUrl = "{{ url('business/employee/separation') }}";

        // Process F&F & Move to Ex-Employees
        $(document).on('click', '.btn-process', function() {
            const id = $(this).data('id');
            const empName = $(this).data('name') || 'this employee';
            
            Swal.fire({
                title: 'Process Full & Final Settlement?',
                html: `This will complete the separation for <b>${empName}</b>, move them to <b>Ex-Employees</b>, and <b>deactivate their user login account</b>.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#8B2830',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Process & Move to Ex-Employees',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Completing settlement and deactivating account',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: `${baseUrl}/${id}/process`,
                        type: 'POST',
                        data: { _token: '{{ csrf_token() }}' },
                        dataType: 'json',
                        success: function(response) {
                            if(response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Processed Successfully!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                setTimeout(() => {
                                    window.location.href = "{{ route('separation.ex-employees') }}";
                                }, 1200);
                            } else {
                                Swal.fire('Error', response.message || 'Something went wrong', 'error');
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Error', 'Failed to process exit settlement. Please try again.', 'error');
                        }
                    });
                }
            });
        });

        // Cancel Exit
        $(document).on('click', '.btn-cancel', function() {
            const id = $(this).data('id');
            const empName = $(this).data('name') || 'this employee';
            
            Swal.fire({
                title: 'Cancel Exit Request?',
                text: `Are you sure you want to cancel the exit process for ${empName}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, cancel exit'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${baseUrl}/${id}/cancel`,
                        type: 'POST',
                        data: { _token: '{{ csrf_token() }}' },
                        dataType: 'json',
                        success: function(response) {
                            if(response.success) {
                                Toastify({ text: response.message, backgroundColor: "#dc3545" }).showToast();
                                setTimeout(() => window.location.reload(), 1000);
                            }
                        },
                        error: function() {
                            Toastify({ text: "Failed to cancel exit.", backgroundColor: "#dc3545" }).showToast();
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
