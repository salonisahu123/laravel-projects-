<body class="">
<div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
        <x-admin-header />

        <!-- DataTables Bootstrap 4 Styling -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            /* Main Cards */
            .main-card {
                border: none;
                border-radius: 14px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
                background: #ffffff;
                margin-bottom: 25px;
            }

            /* Stat Metric Cards */
            .stat-card {
                background: #ffffff;
                border-radius: 12px;
                padding: 16px 20px;
                border: 1px solid #edf2f7;
                box-shadow: 0 2px 10px rgba(0,0,0,0.03);
                transition: all 0.25s ease;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .stat-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(0,0,0,0.06);
            }
            .stat-icon {
                width: 46px;
                height: 46px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                flex-shrink: 0;
            }
            .stat-title {
                font-size: 0.72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                color: #718096;
                margin-bottom: 2px;
            }
            .stat-value {
                font-size: 1.6rem;
                font-weight: 700;
                color: #2d3748;
                line-height: 1.2;
                margin-bottom: 0;
            }


            /* Filter Box */
            .filter-container {
                background: #f8fafc;
                border-radius: 12px;
                border: 1px solid #e2e8f0;
                padding: 18px 20px;
                margin-bottom: 22px;
            }
            .filter-label {
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: #4a5568;
                margin-bottom: 6px;
                display: block;
            }
            .filter-control {
                height: 40px !important;
                border-radius: 8px !important;
                border: 1px solid #cbd5e0 !important;
                font-size: 0.88rem !important;
                color: #2d3748 !important;
                background-color: #ffffff !important;
                box-shadow: none !important;
            }
            .filter-control:focus {
                border-color: #4299e1 !important;
                box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15) !important;
            }
            .btn-reset-filter {
                height: 40px !important;
                margin: 0 !important;
                border-radius: 8px !important;
                font-size: 0.85rem !important;
                font-weight: 600 !important;
                letter-spacing: 0.3px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            /* Table Styling */
            .students-table {
                margin-bottom: 0;
            }
            .students-table thead th {
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-weight: 700;
                color: #4a5568;
                background: #f8fafc;
                border-top: none;
                border-bottom: 2px solid #edf2f7;
                padding: 12px 14px;
                white-space: nowrap;
            }
            .students-table tbody td {
                padding: 12px 14px;
                vertical-align: middle;
                font-size: 0.88rem;
                color: #2d3748;
                border-bottom: 1px solid #edf2f7;
            }
            .students-table tbody tr:hover {
                background-color: #f7fafc;
            }

            /* Badges */
            .badge-status-active {
                background-color: #def7ec;
                color: #03543f;
                font-weight: 700;
                font-size: 0.72rem;
                padding: 5px 10px;
                border-radius: 6px;
                letter-spacing: 0.3px;
                white-space: nowrap;
                display: inline-block;
            }
            .badge-status-inactive {
                background-color: #fde8e8;
                color: #9b1c1c;
                font-weight: 700;
                font-size: 0.72rem;
                padding: 5px 10px;
                border-radius: 6px;
                letter-spacing: 0.3px;
                white-space: nowrap;
                display: inline-block;
            }
            .badge-status-hold {
                background-color: #fef08a;
                color: #713f12;
                font-weight: 700;
                font-size: 0.72rem;
                padding: 5px 10px;
                border-radius: 6px;
                letter-spacing: 0.3px;
                white-space: nowrap;
                display: inline-block;
            }
            .badge-batch-pill {
                background-color: #e0f2fe;
                color: #0369a1;
                font-weight: 600;
                font-size: 0.78rem;
                padding: 5px 10px;
                border-radius: 6px;
                white-space: nowrap;
                display: inline-flex;
                align-items: center;
            }

            /* Avatar */
            .student-avatar {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: #ebf8ff;
                color: #3182ce;
                font-weight: 700;
                font-size: 0.82rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-right: 10px;
                flex-shrink: 0;
            }

            /* Action Buttons */
            .btn-action {
                width: 32px;
                height: 32px;
                padding: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 6px;
                font-size: 0.8rem;
                margin: 0 1px;
            }
            .status-menu {
                border: none;
                border-radius: 10px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.12);
                padding: 6px 0;
                min-width: 140px;
            }
            .status-menu .dropdown-item {
                font-size: 0.82rem;
                padding: 6px 14px;
                font-weight: 600;
            }

            /* DataTables Polish */
            .dataTables_wrapper .dataTables_length select {
                height: 34px;
                min-width: 68px;
                padding: 4px 26px 4px 10px;
                border-radius: 6px;
                border: 1px solid #cbd5e0;
                font-size: 0.85rem;
            }
            .dataTables_wrapper .dataTables_filter input {
                height: 36px;
                padding: 4px 12px;
                border-radius: 8px;
                border: 1px solid #cbd5e0;
                font-size: 0.85rem;
                outline: none;
            }
            .dataTables_wrapper .dataTables_filter input:focus {
                border-color: #4299e1;
            }
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                padding-top: 14px;
                font-size: 0.85rem;
            }
            .dataTables_wrapper .page-item.active .page-link {
                background-color: #3182ce;
                border-color: #3182ce;
            }


            /* Students Management Card Header: Keep Add Student on Top-Right */
            .students-header-container {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                flex-wrap: nowrap !important;
                gap: 15px !important;
            }
            .students-header-text {
                min-width: 0 !important;
                flex: 1 1 auto !important;
            }
            .students-header-actions {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
                flex-shrink: 0 !important;
                margin-left: auto !important;
            }
            @media (max-width: 767px) {
                .students-header-container {
                    flex-wrap: wrap !important;
                }
                .students-header-actions {
                    width: 100% !important;
                    justify-content: flex-start !important;
                    margin-top: 8px !important;
                }
            }
        </style>

        @php
            $isAdmin = Auth::user()->user_type == 'admin';
            $permission = Auth::user()->staffDetail?->role?->permission;
            
            $totalStudents = $students->count();
            $activeStudents = $students->where('status', 'active')->count();
            $inactiveStudents = $students->where('status', 'inactive')->count();
            $holdStudents = $students->where('status', 'hold')->count();
        @endphp

        <div class="content">

            <!-- Flash Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" style="border-radius: 10px;" role="alert">
                    <i class="fa fa-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- 1. Top Stat Metric Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-12 mb-3 mb-md-0">
                    <div class="stat-card">
                        <div>
                            <div class="stat-title">Total Students</div>
                            <div class="stat-value">{{ $totalStudents }}</div>
                        </div>
                        <div class="stat-icon" style="background: #ebf8ff; color: #3182ce;">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-12 mb-3 mb-md-0">
                    <div class="stat-card">
                        <div>
                            <div class="stat-title">Active Students</div>
                            <div class="stat-value text-success">{{ $activeStudents }}</div>
                        </div>
                        <div class="stat-icon" style="background: #f0fdf4; color: #16a34a;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-12">
                    <div class="stat-card">
                        <div>
                            <div class="stat-title">On Hold / Inactive</div>
                            <div class="stat-value text-warning">{{ $holdStudents + $inactiveStudents }}</div>
                        </div>
                        <div class="stat-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fa fa-pause-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Main Students Management Card -->
            <div class="row">
                <div class="col-md-12">
                    <div class="main-card">
                        
                        <!-- Card Header -->
                        <div class="card-header bg-white py-3 border-bottom students-header-container">
                            <div class="students-header-text">
                                <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                                    🎓 Students Management
                                </h4>
                                <p class="card-category text-muted mb-0" style="font-size: 0.85rem; line-height: 1.4;">
                                    Register, manage student profiles, monitor status & assign batches
                                </p>
                            </div>
                            <div class="students-header-actions">
                                @if($isAdmin || $permission?->student_view == 1)
                                <a href="{{ route('students.create') }}" class="btn btn-success" style="border-radius: 20px; padding: 8px 18px; font-weight: 600; font-size: 0.85rem; white-space: nowrap; box-shadow: none;">
                                    <i class="fa fa-plus mr-1"></i> Add Student
                                </a>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4">

                            <!-- Clean Filter Controls Container -->
                            <div class="filter-container">
                                <div class="row">
                                    
                                    <!-- Status Filter -->
                                    <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="statusFilter" class="filter-label">
                                                <i class="fa fa-filter mr-1 text-primary"></i> Status Filter
                                            </label>
                                            <select id="statusFilter" class="form-control filter-control">
                                                <option value="">All Statuses</option>
                                                <option value="ACTIVE">Active</option>
                                                <option value="INACTIVE">Inactive</option>
                                                <option value="HOLD">Hold</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- City / Address Filter -->
                                    <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="cityFilter" class="filter-label">
                                                <i class="fa fa-map-marker mr-1 text-danger"></i> City / Address
                                            </label>
                                            <select id="cityFilter" class="form-control filter-control">
                                                <option value="">All Addresses / Cities</option>
                                                @foreach($students->pluck('city')->filter()->unique() as $city)
                                                    <option value="{{ $city }}">{{ $city }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Batch Filter -->
                                    <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label for="batchFilter" class="filter-label">
                                                <i class="fa fa-layer-group mr-1 text-info"></i> Batch Filter
                                            </label>
                                            <select id="batchFilter" class="form-control filter-control">
                                                <option value="">All Batches</option>
                                                @foreach($batches as $batch)
                                                    <option value="{{ $batch->batch_name }}">{{ $batch->batch_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Reset Filters Button -->
                                    <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                        <div class="form-group mb-0">
                                            <label class="filter-label d-none d-md-block" style="visibility: hidden;">&nbsp;</label>
                                            <button type="button" id="resetFiltersBtn" class="btn btn-secondary btn-block btn-reset-filter">
                                                <i class="fa fa-refresh mr-1"></i> Reset
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Students Table -->
                            <div class="table-responsive">
                                <table class="table students-table" id="studentsTable" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="width: 35px; white-space: nowrap;">#</th>
                                            <th style="min-width: 150px; white-space: nowrap;">Student</th>
                                            <th style="min-width: 130px; max-width: 180px;">Address</th>
                                            <th style="white-space: nowrap; min-width: 110px;">Phone</th>
                                            <th style="white-space: nowrap; min-width: 120px;">Batch</th>
                                            <th style="white-space: nowrap; min-width: 130px;">Coordinator</th>
                                            <th style="white-space: nowrap; min-width: 90px;">Status</th>
                                            <th class="text-right" style="white-space: nowrap; min-width: 175px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($students as $key => $student)
                                        <tr>
                                            <td class="text-muted font-weight-bold" style="white-space: nowrap;">{{ $key + 1 }}</td>
                                            
                                            <!-- Student Name & Email -->
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="student-avatar">
                                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold text-dark d-flex align-items-center" style="font-size: 0.92rem; white-space: nowrap;">
                                                            <span>{{ $student->name }}</span>
                                                            @if(!empty($student->student_id))
                                                                <span class="badge badge-info text-white ml-2" style="font-size: 0.73rem; font-weight: 700; letter-spacing: 0.5px; padding: 2px 7px; border-radius: 4px; background-color: #17a2b8;">{{ $student->student_id }}</span>
                                                            @endif
                                                        </div>
                                                        @if(!empty($student->email))
                                                            <div class="text-muted small" style="font-size: 0.78rem;">{{ $student->email }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Address / City -->
                                            <td>
                                                <div style="max-width: 180px; word-break: break-word; font-size: 0.83rem; line-height: 1.35;">
                                                    {{ $student->address ?? $student->city ?? '—' }}
                                                </div>
                                            </td>

                                            <!-- Phone -->
                                            <td style="white-space: nowrap;">
                                                @if(!empty($student->phone_no))
                                                    <a href="tel:{{ $student->phone_no }}" class="text-dark font-weight-bold" style="text-decoration: none;">{{ $student->phone_no }}</a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>

                                            <!-- Batch (Full, Single Line) -->
                                            <td style="white-space: nowrap;">
                                                @if(!empty($student->batch_name))
                                                    <span class="badge-batch-pill">
                                                        <i class="fa fa-cube mr-1 text-primary"></i> {{ $student->batch_name }}
                                                    </span>
                                                    @php
                                                        $recIds = is_array($student->allowed_recording_ids) ? $student->allowed_recording_ids : (json_decode($student->allowed_recording_ids ?? '[]', true) ?? []);
                                                        $recCount = count($recIds);
                                                    @endphp
                                                    @if($recCount > 0)
                                                        <div class="mt-1">
                                                            <span class="badge badge-primary" style="font-size: 9px; padding: 2px 6px; font-weight: 600;" title="{{ $recCount }} Old recording(s) permitted">
                                                                <i class="fa fa-video mr-1"></i> {{ $recCount }} Old Rec.
                                                            </span>
                                                        </div>
                                                    @elseif($student->allow_past_recordings)
                                                        <div class="mt-1">
                                                            <span class="badge badge-info" style="font-size: 9px; padding: 2px 6px; font-weight: 600;" title="Full batch recordings access enabled">
                                                                <i class="fa fa-video mr-1"></i> All Recordings
                                                            </span>
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="badge badge-light text-muted" style="padding: 5px 8px; border-radius: 6px; font-size: 0.75rem;">Unassigned</span>
                                                @endif
                                            </td>

                                            <!-- Coordinator -->
                                            <td style="white-space: nowrap;">
                                                @if(!empty($student->stu_coordinator_name))
                                                    <div>
                                                        <div class="font-weight-bold text-dark" style="font-size: 0.84rem;">{{ $student->stu_coordinator_name }}</div>
                                                        <div class="text-muted small" style="font-size: 0.78rem;">{{ $student->stu_coordinator_number }}</div>
                                                    </div>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>

                                            <!-- Status -->
                                            <td style="white-space: nowrap;">
                                                @php
                                                    $statusClass = [
                                                        'active'   => 'badge-status-active',
                                                        'inactive' => 'badge-status-inactive',
                                                        'hold'     => 'badge-status-hold'
                                                    ][$student->status] ?? 'badge badge-secondary';
                                                @endphp

                                                <span class="{{ $statusClass }}">
                                                    {{ strtoupper($student->status ?? 'ACTIVE') }}
                                                </span>
                                            </td>

                                            <!-- Actions -->
                                            <td class="text-right" style="white-space: nowrap;">
                                                <div class="d-inline-flex align-items-center">
                                                    
                                                    @if($isAdmin || $permission?->student_change_status == 1)
                                                    <div class="dropdown d-inline mr-1">
                                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle py-1 px-2" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 0.78rem; border-radius: 6px;">
                                                            Status
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right status-menu">
                                                            <form action="{{ route('students.updateStatus', $student->id) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="status" value="active">
                                                                <button type="submit" class="dropdown-item text-success">
                                                                    <i class="fa fa-check-circle mr-2"></i> Set Active
                                                                </button>
                                                            </form>

                                                            <form action="{{ route('students.updateStatus', $student->id) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="status" value="inactive">
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="fa fa-times-circle mr-2"></i> Set Inactive
                                                                </button>
                                                            </form>

                                                            <form action="{{ route('students.updateStatus', $student->id) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="status" value="hold">
                                                                <button type="submit" class="dropdown-item text-warning">
                                                                    <i class="fa fa-pause-circle mr-2"></i> Put on Hold
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    @endif

                                                    <a href="{{ route('students.history', $student->id) }}" class="btn btn-outline-info btn-action" title="View Status History">
                                                        <i class="fa fa-history"></i>
                                                    </a>

                                                    @if($isAdmin || $permission?->student_edit == 1)
                                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-outline-warning btn-action" title="Edit Student">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    @endif
                                                    
                                                    @if($isAdmin || $permission?->student_delete == 1)
                                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-outline-danger btn-action" title="Delete Student">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endif

                                                </div>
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

        </div>

        <x-admin-footer />
    </div>
</div>

<!-- DataTables JS & Filtering Scripts -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

<script>
var studentsTable;

$(document).ready(function () {

    studentsTable = $('#studentsTable').DataTable({
        pageLength: 10,
        responsive: true,
        ordering: true,
        stateSave: true,
        autoWidth: false,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search students...",
            lengthMenu: "Show _MENU_ entries"
        },
        columnDefs: [
            { orderable: false, targets: [7] } // Disable sorting on Action column
        ]
    });

    // 1. Exact Status Filter (Column 6)
    $('#statusFilter').on('change', function () {
        var val = $(this).val();
        if (val) {
            // Exact regex search so 'ACTIVE' doesn't match 'INACTIVE'
            studentsTable.column(6).search('^\\s*' + val + '\\s*$', true, false).draw();
        } else {
            studentsTable.column(6).search('').draw();
        }
    });

    // 2. City / Address Filter (Column 2)
    $('#cityFilter').on('change', function () {
        var val = $(this).val();
        studentsTable.column(2).search(val ? val : '', false, false).draw();
    });

    // 3. Batch Filter (Column 4)
    $('#batchFilter').on('change', function () {
        var val = $(this).val();
        studentsTable.column(4).search(val ? val : '', false, false).draw();
    });

    // 4. Reset Filters
    $('#resetFiltersBtn').on('click', function () {
        $('#statusFilter').val('');
        $('#cityFilter').val('');
        $('#batchFilter').val('');
        studentsTable.search('').columns().search('').draw();
    });

});
</script>

</body>