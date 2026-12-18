<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .calendar-mini-wrapper {
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            border-radius: 12px;
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid rgba(255,255,255,0.6);
            height: 100%;
        }
        .cal-day-cell {
            transition: all 0.2s ease;
        }
        .cal-day-cell.has-attendance-event:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.18) !important;
        }
        .custom-calendar-tooltip {
            position: absolute;
            z-index: 9999;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
            padding: 12px 14px;
            min-width: 220px;
            display: none;
            pointer-events: none;
            font-size: 13px;
        }
        .custom-calendar-tooltip h6 {
            margin: 0 0 8px 0;
            padding-bottom: 6px;
            border-bottom: 1px solid #edf2f7;
            font-weight: 700;
            color: #1e293b;
            font-size: 13px;
        }
        .custom-calendar-tooltip .tooltip-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
        }
        .custom-calendar-tooltip .tooltip-row .label {
            color: #64748b;
            font-weight: 500;
        }
        .custom-calendar-tooltip .tooltip-row .val {
            color: #1e293b;
            font-weight: 600;
            text-align: right;
            max-width: 140px;
        }

        /* ======================================================== */
        /* Slide-over Side Drawer Styling                           */
        /* ======================================================== */
        .attendance-drawer-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.28s ease, visibility 0.28s ease;
        }
        .attendance-drawer-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .attendance-side-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 470px;
            max-width: 95vw;
            height: 100vh;
            background: #ffffff;
            box-shadow: -8px 0 35px rgba(0, 0, 0, 0.2);
            z-index: 1050;
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .attendance-side-drawer.show {
            transform: translateX(0);
        }

        .drawer-header {
            padding: 16px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .drawer-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1 1 auto;
            position: relative;
        }

        .drawer-footer {
            padding: 12px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        .drawer-student-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.15rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.25);
        }

        .drawer-month-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 6px 12px;
            margin-bottom: 16px;
        }
        .drawer-nav-btn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .drawer-nav-btn:hover {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
        }

        .drawer-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }
        .drawer-stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 4px;
            text-align: center;
        }
        .drawer-stat-card .stat-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.5px;
            display: block;
        }
        .drawer-stat-card .stat-val {
            font-size: 1.15rem;
            font-weight: 800;
            line-height: 1.2;
            margin-top: 2px;
        }

        .drawer-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
            margin-bottom: 18px;
        }
        .drawer-cal-header {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            padding: 4px 0;
        }
        .drawer-cal-day {
            border-radius: 6px;
            padding: 6px 0;
            font-size: 0.85rem;
            font-weight: 600;
            position: relative;
            transition: all 0.15s ease;
            min-height: 38px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            user-select: none;
        }
        .drawer-cal-day.empty {
            background: transparent !important;
            border: none !important;
        }
        .drawer-cal-day.no-event {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid #edf2f7;
        }
        .drawer-cal-day.is-today {
            border: 2px solid #2563eb !important;
            font-weight: 800;
        }
        .drawer-cal-day.has-present {
            background-color: #16a34a !important;
            color: #ffffff !important;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);
        }
        .drawer-cal-day.has-absent {
            background-color: #dc2626 !important;
            color: #ffffff !important;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
        }
        .drawer-cal-day.has-present:hover,
        .drawer-cal-day.has-absent:hover {
            transform: scale(1.08);
            z-index: 2;
        }

        .drawer-spinner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 20;
        }
        .drawer-spinner-overlay.active {
            display: flex;
        }

        .btn-action-calendar {
            background-color: #0284c7 !important;
            border: 1px solid #0284c7 !important;
            color: #ffffff !important;
            transition: background-color 0.15s ease !important;
        }
        .btn-action-calendar:hover,
        .btn-action-calendar:focus {
            background-color: #0369a1 !important;
            border-color: #0369a1 !important;
            color: #ffffff !important;
        }

        /* Absent Alerts Box */
        .absent-alert-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #fed7d7;
            box-shadow: 0 4px 18px rgba(229, 62, 62, 0.08);
            overflow: hidden;
            margin-bottom: 25px;
        }
        .absent-alert-header {
            background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
            padding: 14px 20px;
            border-bottom: 1px solid #feb2b2;
        }
        .absent-table th {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #9b2c2c;
            background: #fffafa;
            border-bottom: 1px solid #fed7d7;
            padding: 10px 14px;
            white-space: nowrap;
        }
        .absent-table td {
            padding: 10px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #f7fafc;
            font-size: 0.86rem;
        }
        @keyframes pulseIcon {
            0% { transform: scale(1); }
            50% { transform: scale(1.18); }
            100% { transform: scale(1); }
        }
        .pulse-alert {
            display: inline-block;
            animation: pulseIcon 1.8s infinite ease-in-out;
        }
    </style>
</head>
<body class="">
  <div class="wrapper ">
    <x-admin-sidebar />
    
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      
      <div class="content">
        <div class="container-fluid">
            
            @if(!$isStudent)
            @php
                $alertsCount = isset($attendanceAlerts) ? count($attendanceAlerts) : 0;
            @endphp

            <!-- Top Metric Cards for Admin & Coach -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Total Students</span>
                            <h3 class="mb-0 font-weight-bold text-dark mt-1">{{ $allStudents->count() }}</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Total Batches</span>
                            <h3 class="mb-0 font-weight-bold text-success mt-1">{{ $batches->count() }}</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:#f0fdf4; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-cubes"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; height: 100%; {{ $alertsCount > 0 ? 'border: 1px solid #feb2b2 !important; background: #fffafa !important;' : '' }}">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Absent Alerts</span>
                            <h3 class="mb-0 font-weight-bold {{ $alertsCount > 0 ? 'text-danger' : 'text-muted' }} mt-1">{{ $alertsCount }}</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:{{ $alertsCount > 0 ? '#fee2e2' : '#f1f5f9' }}; color:{{ $alertsCount > 0 ? '#dc2626' : '#94a3b8' }}; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-bell {{ $alertsCount > 0 ? 'pulse-alert' : '' }}"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Absent Alerts Box (Appears when there are unread absent alerts) -->
            @if($alertsCount > 0)
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="absent-alert-card">
                        <div class="absent-alert-header d-flex flex-wrap align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon mr-3" style="background: #fee2e2; color: #dc2626; width: 38px; height: 38px; font-size: 1rem; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-exclamation-triangle pulse-alert"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-danger font-weight-bold" style="font-size: 0.98rem;">
                                        Student Absent Alerts (Requires Attention)
                                    </h6>
                                    <small class="text-muted">
                                        Students who missed consecutive scheduled classes and need immediate follow-up.
                                    </small>
                                </div>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <span class="badge badge-danger px-3 py-2" style="font-size: 0.8rem; border-radius: 20px;">
                                    {{ $alertsCount }} {{ Str::plural('Alert', $alertsCount) }} Pending
                                </span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table absent-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Batch</th>
                                        <th>Days Absent</th>
                                        <th>Contact</th>
                                        <th>Coordinator</th>
                                        <th>Date</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendanceAlerts as $alert)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="student-avatar" style="background:#fee2e2; color:#b91c1c; width: 34px; height: 34px; border-radius: 50%; font-weight: 700; font-size: 0.82rem; display: inline-flex; align-items: center; justify-content: center; margin-right: 10px;">
                                                    {{ strtoupper(substr($alert->student_name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <strong class="text-dark">{{ $alert->student_name }}</strong>
                                                    @if(!empty($alert->student_email))
                                                        <div class="text-muted small">{{ $alert->student_email }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <span class="badge-batch-pill" style="background-color: #fff3cd; color: #856404; font-weight: 600; font-size: 0.78rem; padding: 5px 10px; border-radius: 6px; display: inline-flex; align-items: center;">
                                                <i class="fa fa-cube mr-1 text-warning"></i> {{ $alert->batch_name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-danger font-weight-bold" style="white-space: nowrap;">
                                                <i class="fa fa-clock-o mr-1"></i> {{ $alert->absent_count }} days
                                            </span>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            @if(!empty($alert->student_phone))
                                                <div class="btn-group btn-group-sm">
                                                    <a href="tel:{{ $alert->student_phone }}" class="btn btn-outline-info btn-sm py-1 px-2" title="Call Student">
                                                        <i class="fa fa-phone mr-1"></i> {{ $alert->student_phone }}
                                                    </a>
                                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $alert->student_phone) }}" target="_blank" class="btn btn-outline-success btn-sm py-1 px-2" title="WhatsApp">
                                                        <i class="fa fa-whatsapp"></i>
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small">
                                                <strong>{{ $alert->stu_coordinator_name ?? '—' }}</strong>
                                                @if(!empty($alert->stu_coordinator_number))
                                                    <div class="text-muted">{{ $alert->stu_coordinator_number }}</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-muted small" style="white-space: nowrap;">
                                            {{ \Carbon\Carbon::parse($alert->updated_at)->format('d M Y, h:i A') }}
                                        </td>
                                        <td class="text-right" style="white-space: nowrap;">
                                            <div class="d-inline-flex align-items-center">
                                                <form action="{{ route('admin.resolve_alert', $alert->id) }}" method="POST" onsubmit="return confirm('Mark as resolved?');" class="d-inline mb-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm py-1 px-2" style="border-radius: 4px;">
                                                        <i class="fa fa-check mr-1"></i> Resolved
                                                    </button>
                                                </form>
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
            @endif

            <!-- Filters for Admin & Coach -->
            <div class="filter-container">
                <div class="d-flex align-items-center mb-3">
                    <h5 class="mb-0 font-weight-bold text-dark" style="font-size: 1.1rem;">
                        <i class="fa fa-filter text-primary mr-1"></i> Filter Attendance
                    </h5>
                </div>
                <form method="GET" action="{{ route('attendance.index') }}">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="filter-label">Batch</label>
                            <select name="batch_id" id="batchSelect" class="form-control filter-control">
                                <option value="">All Batches</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->batch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="filter-label">Select Student</label>
                            <select name="student_id" id="studentSelect" class="form-control filter-control">
                                <option value="">All Students</option>
                                @foreach($allStudents as $stu)
                                    <option value="{{ $stu->id }}" data-batch="{{ $stu->batch_id }}" {{ request('student_id') == $stu->id ? 'selected' : '' }}>
                                        {{ $stu->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="filter-label">Student Name Search</label>
                            <input type="text" name="student_name" id="studentNameInput" class="form-control filter-control" placeholder="Search by name..." value="{{ request('student_name') }}">
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="filter-label">Month</label>
                            <input type="month" name="month" class="form-control filter-control" value="{{ request('month', $activeMonth ?? date('Y-m')) }}">
                        </div>
                        <div class="col-12 d-flex justify-content-end align-items-center mt-2 pt-3 border-top" style="gap: 10px;">
                            <button type="submit" class="btn btn-apply-filter" style="margin: 0 !important;">
                                <i class="fa fa-filter mr-1"></i> Filter
                            </button>
                            <a href="{{ route('attendance.index') }}" class="btn btn-reset-filter" style="margin: 0 0 0 10px !important;">
                                <i class="fa fa-rotate-right mr-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            @endif

            <!-- Student View: Personal Attendance Summary -->
            @if($isStudent && isset($student))
            @php
                $stuTotal = $student->attendances->count();
                $stuPresent = $student->attendances->where('is_present', true)->count();
                $stuAbsent = $student->attendances->where('is_present', false)->count();
                $stuPercentage = $stuTotal > 0 ? round(($stuPresent / $stuTotal) * 100, 1) : 0;
            @endphp
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Total Classes</span>
                            <h3 class="mb-0 font-weight-bold text-dark mt-1">{{ $stuTotal }}</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Present</span>
                            <h3 class="mb-0 font-weight-bold text-success mt-1">{{ $stuPresent }}</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:#f0fdf4; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Absent</span>
                            <h3 class="mb-0 font-weight-bold text-danger mt-1">{{ $stuAbsent }}</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:#fef2f2; color:#ef4444; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-times-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card bg-white p-3 shadow-sm border-0 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold">Attendance %</span>
                            <h3 class="mb-0 font-weight-bold text-primary mt-1">{{ $stuPercentage }}%</h3>
                        </div>
                        <div style="width:45px; height:45px; border-radius:10px; background:#faf5ff; color:#9333ea; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                            <i class="fa fa-pie-chart"></i>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Table View for Admin & Coach -->
            @if(!$isStudent && isset($tableData))
            <div class="main-card">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                            📊 Student Attendance Report
                        </h4>
                        <p class="card-category text-muted mb-0" style="font-size: 0.85rem;">
                            @if(!empty($month))
                                Showing attendance for <strong>{{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</strong>.
                            @else
                                Showing attendance for <strong>{{ \Carbon\Carbon::parse(($activeMonth ?? date('Y-m')) . '-01')->format('F Y') }}</strong>.
                            @endif
                        </p>
                    </div>
                    <span class="badge badge-light border text-dark px-3 py-2" style="font-size: 13px; border-radius: 8px;">
                        <i class="fa fa-calendar mr-1 text-primary"></i> {{ \Carbon\Carbon::parse(($activeMonth ?? date('Y-m')) . '-01')->format('F Y') }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table unified-table align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Student Name</th>
                                    <th>Batch</th>
                                    <th>Total</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Attendance</th>
                                    <th>Status</th>
                                    @if(!$isStudent)
                                        <th class="text-center" style="width: 130px;">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tableData as $index => $studentRow)
                                    @php
                                        $total = $studentRow->attendances->count();
                                        $present = $studentRow->attendances->where('is_present', true)->count();
                                        $absent = $studentRow->attendances->where('is_present', false)->count();
                                        $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
                                        $statusClass = $percentage < 50 ? 'inactive' : 'active';
                                        $statusText = $percentage < 50 ? 'Low' : 'Good';
                                    @endphp
                                    <tr class="{{ isset($selectedStudent) && $selectedStudent->id == $studentRow->id ? 'table-primary' : '' }}">
                                        <td class="font-weight-bold text-muted">{{ method_exists($tableData, 'firstItem') ? $tableData->firstItem() + $index : $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <strong class="text-dark">{{ $studentRow->name }}</strong>
                                                @if(!empty($studentRow->student_id))
                                                    <span class="badge badge-info ml-2 px-2 py-1 text-white font-weight-bold" style="font-size: 0.72rem; background: #17a2b8; letter-spacing: 0.5px; border-radius: 4px;">{{ $studentRow->student_id }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td><span class="badge-batch-pill">{{ $studentRow->batch->batch_name ?? 'N/A' }}</span></td>
                                        <td class="font-weight-bold text-muted">{{ $total }}</td>
                                        <td><span class="text-success font-weight-bold">{{ $present }}</span></td>
                                        <td><span class="text-danger font-weight-bold">{{ $absent }}</span></td>
                                        <td><strong>{{ $percentage }}%</strong></td>
                                        <td><span class="badge-status-{{ $statusClass }}">{{ $statusText }}</span></td>
                                        @if(!$isStudent)
                                            <td class="text-center">
                                                <button type="button" 
                                                   class="btn btn-sm btn-action-calendar btn-open-attendance-drawer px-3 py-1 font-weight-bold" 
                                                   data-student-id="{{ $studentRow->id }}"
                                                   data-student-name="{{ $studentRow->name }}"
                                                   data-batch-name="{{ $studentRow->batch->batch_name ?? '—' }}"
                                                   style="border-radius: 6px; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;"
                                                   title="View Attendance Calendar for {{ $studentRow->name }}">
                                                    <i class="fa fa-calendar"></i> Calendar
                                                </button>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $isStudent ? 8 : 9 }}" class="text-center py-4 text-muted">No records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @if(method_exists($tableData, 'links'))
                        <div class="mt-3">
                            {{ $tableData->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Student View Attendance Calendar (for logged in students) --}}
            @if($isStudent)
            @php
                $eventsList = json_decode($calendarData ?? '[]', true) ?: [];
                $eventsByDate = [];
                foreach ($eventsList as $ev) {
                    $eventsByDate[$ev['start']][] = $ev;
                }

                $activeMonthDate = ($activeMonth ?? date('Y-m')) . '-01';
                $currentMonthCarbon = \Carbon\Carbon::parse($activeMonthDate);
                $startOfMonth = $currentMonthCarbon->copy()->startOfMonth();
                $daysInMonth = $startOfMonth->daysInMonth;
                $startDayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
                $todayDateStr = \Carbon\Carbon::today()->format('Y-m-d');

                $prevMonthStr = $currentMonthCarbon->copy()->subMonth()->format('Y-m');
                $nextMonthStr = $currentMonthCarbon->copy()->addMonth()->format('Y-m');

                // Month stats
                $monthPresent = 0;
                $monthAbsent = 0;
                foreach ($eventsList as $ev) {
                    if (($ev['statusText'] ?? '') === 'Present') $monthPresent++;
                    elseif (($ev['statusText'] ?? '') === 'Absent') $monthAbsent++;
                }
                $monthTotal = $monthPresent + $monthAbsent;
                $monthPct = $monthTotal > 0 ? round(($monthPresent / $monthTotal) * 100, 1) : 0;
            @endphp

            <div class="row justify-content-center mt-3 mb-4" id="attendanceCalendarCard">
                <div class="col-xl-9 col-lg-10 col-md-12 col-12">
                    <div class="card shadow-sm border-0" style="border-radius: 16px; background: #ffffff; overflow: hidden; border: 1px solid #edf2f7 !important;">
                        
                        <!-- Card Header: Title & Month Navigation -->
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap align-items-center justify-content-between" style="gap: 15px;">
                            <div>
                                <h5 class="mb-1 font-weight-bold text-dark" style="font-size: 1.15rem; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa fa-calendar-check-o text-primary"></i> Attendance Calendar
                                </h5>
                                <div class="text-muted small" style="font-size: 0.84rem;">
                                    <span class="mr-3"><i class="fa fa-user-circle text-info mr-1"></i> <strong>{{ $student->name ?? ($selectedStudent->name ?? 'Student') }}</strong></span>
                                    <span><i class="fa fa-cube text-primary mr-1"></i> <span class="badge badge-light border text-primary font-weight-bold" style="font-size: 11px;">{{ $student->batch->batch_name ?? ($selectedStudent->batch->batch_name ?? 'No Batch Assigned') }}</span></span>
                                </div>
                            </div>

                            <!-- Month Navigation Toolbar -->
                            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                <a href="{{ route('attendance.index', array_merge(request()->query(), ['month' => $prevMonthStr])) }}" 
                                   class="btn btn-light border btn-sm shadow-none" 
                                   style="width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; padding: 0; background: #f8fafc;"
                                   title="Previous Month ({{ \Carbon\Carbon::parse($prevMonthStr . '-01')->format('F Y') }})">
                                    <i class="fa fa-chevron-left text-dark"></i>
                                </a>

                                <span class="font-weight-bold text-dark px-3" style="font-size: 1.05rem; min-width: 140px; text-align: center;">
                                    {{ $currentMonthCarbon->format('F Y') }}
                                </span>

                                <a href="{{ route('attendance.index', array_merge(request()->query(), ['month' => $nextMonthStr])) }}" 
                                   class="btn btn-light border btn-sm shadow-none" 
                                   style="width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; padding: 0; background: #f8fafc;"
                                   title="Next Month ({{ \Carbon\Carbon::parse($nextMonthStr . '-01')->format('F Y') }})">
                                    <i class="fa fa-chevron-right text-dark"></i>
                                </a>

                                @if(($activeMonth ?? date('Y-m')) !== date('Y-m'))
                                <a href="{{ route('attendance.index', array_merge(request()->except('month'))) }}" 
                                   class="btn btn-outline-primary btn-sm ml-2 font-weight-bold" 
                                   style="border-radius: 8px; padding: 6px 14px; font-size: 0.82rem;" 
                                   title="Jump to Current Month">
                                    <i class="fa fa-calendar-check-o mr-1"></i> Current Month
                                </a>
                                @endif

                                @if(!$isStudent)
                                    <a href="{{ route('attendance.index', request()->except('student_id')) }}" class="btn btn-sm btn-outline-secondary ml-1 py-1 px-2 font-weight-bold" style="font-size: 0.75rem; border-radius: 6px;" title="Close Calendar">
                                        <i class="fa fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4">

                            <!-- Legend & Month Stats Banner -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between p-3 mb-4 rounded" style="background: #f8fafc; border: 1px solid #edf2f7; gap: 15px;">
                                <!-- Legend -->
                                <div class="d-flex align-items-center flex-wrap" style="gap: 16px;">
                                    <div class="d-inline-flex align-items-center" style="font-size: 0.84rem; font-weight: 600; color: #334155;">
                                        <span style="width: 14px; height: 14px; border-radius: 4px; background: #16a34a; display: inline-block; margin-right: 6px;"></span>
                                        Present
                                    </div>
                                    <div class="d-inline-flex align-items-center" style="font-size: 0.84rem; font-weight: 600; color: #334155;">
                                        <span style="width: 14px; height: 14px; border-radius: 4px; background: #dc2626; display: inline-block; margin-right: 6px;"></span>
                                        Absent
                                    </div>
                                    <div class="d-inline-flex align-items-center" style="font-size: 0.84rem; font-weight: 600; color: #334155;">
                                        <span style="width: 14px; height: 14px; border-radius: 4px; border: 2px solid #2563eb; background: #ffffff; display: inline-block; margin-right: 6px;"></span>
                                        Today
                                    </div>
                                </div>

                                <!-- Month Performance Stats -->
                                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                    <span class="badge badge-light border px-2 py-1 text-dark" style="font-size: 0.8rem;">
                                        Month Classes: <strong>{{ $monthTotal }}</strong>
                                    </span>
                                    <span class="badge badge-success px-2 py-1" style="font-size: 0.8rem; background-color: #def7ec; color: #03543f;">
                                        Present: <strong>{{ $monthPresent }}</strong>
                                    </span>
                                    <span class="badge badge-danger px-2 py-1" style="font-size: 0.8rem; background-color: #fde8e8; color: #9b1c1c;">
                                        Absent: <strong>{{ $monthAbsent }}</strong>
                                    </span>
                                    <span class="badge badge-primary px-2 py-1" style="font-size: 0.8rem; background-color: #eff6ff; color: #1d4ed8;">
                                        Score: <strong>{{ $monthPct }}%</strong>
                                    </span>
                                </div>
                            </div>

                            <!-- 7-Column Calendar Grid -->
                            <div class="calendar-grid-container mb-3" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; text-align: center;">
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Sun</div>
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Mon</div>
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Tue</div>
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Wed</div>
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Thu</div>
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Fri</div>
                                <div class="calendar-header-day" style="padding: 10px 0; font-size: 0.78rem; font-weight: 700; color: #64748b; background: #f1f5f9; border-radius: 8px; text-transform: uppercase;">Sat</div>

                                @php
                                    // Empty slots for days before start of month
                                    for($i = 0; $i < $startDayOfWeek; $i++) {
                                        echo '<div style="background: transparent; border: none; min-height: 54px;"></div>';
                                    }

                                    for($day = 1; $day <= $daysInMonth; $day++) {
                                        $dateStr = $currentMonthCarbon->format('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
                                        $isToday = $dateStr === $todayDateStr;
                                        $dayEvents = $eventsByDate[$dateStr] ?? [];

                                        if (!empty($dayEvents)) {
                                            $hasAbsent = false;
                                            $tooltips = [];
                                            $customTooltipHtml = '<h6 class="text-uppercase mb-2"><i class="fa fa-calendar-check-o mr-1"></i> ' . \Carbon\Carbon::parse($dateStr)->format('d M Y') . '</h6>';
                                            
                                            foreach ($dayEvents as $ev) {
                                                if (($ev['statusText'] ?? '') === 'Absent') $hasAbsent = true;
                                                $tooltips[] = ($ev['statusText'] ?? '') . ': ' . ($ev['classTopic'] ?? 'Class') . ' (' . ($ev['classTime'] ?? '') . ')';
                                                
                                                $stColor = ($ev['statusText'] ?? '') === 'Present' ? '#16a34a' : '#dc3545';
                                                $customTooltipHtml .= '<div class="tooltip-row"><span class="label">Status</span><span class="val" style="color:'.$stColor.'; font-weight:bold;">' . ($ev['statusText'] ?? '') . '</span></div>';
                                                $customTooltipHtml .= '<div class="tooltip-row"><span class="label">Class Time</span><span class="val">' . ($ev['classTime'] ?? '') . '</span></div>';
                                                $customTooltipHtml .= '<div class="tooltip-row"><span class="label">Class</span><span class="val">' . ($ev['classTopic'] ?? '') . '</span></div>';
                                                $customTooltipHtml .= '<div class="tooltip-row"><span class="label">Batch</span><span class="val">' . ($ev['batchName'] ?? '') . '</span></div>';
                                                if (!empty($ev['joinTime'])) {
                                                    $customTooltipHtml .= '<div class="tooltip-row"><span class="label">Joined</span><span class="val">' . e($ev['joinTime']) . '</span></div>';
                                                }
                                                if (!empty($ev['leaveTime'])) {
                                                    $customTooltipHtml .= '<div class="tooltip-row"><span class="label">Left</span><span class="val">' . e($ev['leaveTime']) . '</span></div>';
                                                }
                                            }

                                            $bgColor = $hasAbsent ? '#fee2e2' : '#dcfce7';
                                            $textColor = $hasAbsent ? '#991b1b' : '#166534';
                                            $borderColor = $hasAbsent ? '#fca5a5' : '#86efac';
                                            $subBadge = $hasAbsent ? '<span class="badge badge-danger mt-1" style="font-size:9px; padding:2px 5px; font-weight:700;">Absent</span>' : '<span class="badge badge-success mt-1" style="font-size:9px; padding:2px 5px; font-weight:700;">Present</span>';
                                            $nativeTooltip = implode(' | ', $tooltips);
                                            $hasEvent = true;
                                        } else {
                                            $bgColor = '#ffffff';
                                            $textColor = '#475569';
                                            $borderColor = $isToday ? '#2563eb' : '#edf2f7';
                                            $subBadge = '';
                                            $nativeTooltip = 'No class on ' . \Carbon\Carbon::parse($dateStr)->format('d M Y');
                                            $customTooltipHtml = '';
                                            $hasEvent = false;
                                        }

                                        $border = $isToday ? 'border: 2px solid #2563eb !important;' : 'border: 1px solid ' . $borderColor . ';';
                                        $cursor = $hasEvent ? 'cursor: pointer;' : 'cursor: default;';
                                        $extraClass = $hasEvent ? 'has-attendance-event' : '';
                                        $cellId = 'calDay-' . $dateStr;

                                        echo '<div class="cal-day-cell '.$extraClass.'" id="'.$cellId.'" data-date="'.$dateStr.'" data-day="'.$day.'" title="'.$nativeTooltip.'" data-custom-tooltip="'.htmlspecialchars($customTooltipHtml, ENT_QUOTES, 'UTF-8').'" style="background-color: '.$bgColor.'; color: '.$textColor.'; border-radius: 8px; padding: 6px 2px; font-size: 0.95rem; font-weight: 700; min-height: 54px; display: flex; flex-direction: column; align-items: center; justify-content: center; '.$cursor.' transition: all 0.2s ease; '.$border.' box-shadow: 0 1px 3px rgba(0,0,0,0.02);">';
                                        echo '<span>' . $day . '</span>';
                                        if ($subBadge) {
                                            echo $subBadge;
                                        }
                                        echo '</div>';
                                    }
                                @endphp
                            </div>

                            <!-- Helper info text -->
                            <div class="mt-3 text-center">
                                <small class="text-muted" style="font-size: 0.8rem;">
                                    <i class="fa fa-info-circle text-info mr-1"></i> Hover over or tap any date to see class and attendance details.
                                </small>
                            </div>

                            <!-- Monthly Classes Detailed List (if classes occurred in this month) -->
                            @if($monthTotal > 0)
                            <div class="mt-4 pt-3 border-top">
                                <h6 class="font-weight-bold text-dark mb-3" style="font-size: 0.95rem;">
                                    <i class="fa fa-list-alt text-primary mr-1"></i> Classes in {{ $currentMonthCarbon->format('F Y') }}
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0" style="font-size: 0.85rem;">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Class Topic</th>
                                                <th>Batch</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($eventsList as $ev)
                                            <tr>
                                                <td class="font-weight-bold text-dark">
                                                    <i class="fa fa-calendar-o mr-1 text-muted"></i> {{ \Carbon\Carbon::parse($ev['start'])->format('d M Y') }}
                                                </td>
                                                <td class="text-muted">
                                                    <i class="fa fa-clock-o mr-1"></i> {{ $ev['classTime'] ?? '—' }}
                                                </td>
                                                <td>
                                                    <strong class="text-dark">{{ $ev['classTopic'] ?? 'Class' }}</strong>
                                                </td>
                                                <td>
                                                    <span class="badge badge-light border text-muted">{{ $ev['batchName'] ?? '—' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if(($ev['statusText'] ?? '') === 'Present')
                                                        <span class="badge badge-success py-1 px-2" style="font-size: 0.75rem; border-radius: 4px;">
                                                            <i class="fa fa-check mr-1"></i> Present
                                                        </span>
                                                        @if(!empty($ev['durationMinutes']) && $ev['durationMinutes'] > 0)
                                                            <div class="mt-1 small text-muted font-weight-bold" style="font-size: 0.74rem;">
                                                                <i class="fa fa-hourglass-half text-primary mr-1"></i>{{ $ev['durationMinutes'] }}m ({{ $ev['attendancePercentage'] ?? 0 }}%)
                                                            </div>
                                                        @endif
                                                        @if(!empty($ev['joinTime']) || !empty($ev['leaveTime']))
                                                            <div class="mt-1 small text-muted" style="font-size: 0.74rem;">
                                                                @if(!empty($ev['joinTime']))
                                                                    <span><i class="fa fa-sign-in text-success mr-1"></i>Joined {{ $ev['joinTime'] }}</span>
                                                                @endif
                                                                @if(!empty($ev['leaveTime']))
                                                                    <span class="ml-1"><i class="fa fa-sign-out text-danger mr-1"></i>Left {{ $ev['leaveTime'] }}</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span class="badge badge-danger py-1 px-2" style="font-size: 0.75rem; border-radius: 4px;">
                                                            <i class="fa fa-times mr-1"></i> Absent
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
      </div>
      
      <x-admin-footer />
      
    </div>
  </div>

  <!-- Attendance Calendar Side Drawer Backdrop -->
  <div class="attendance-drawer-backdrop" id="attendanceDrawerBackdrop"></div>

  <!-- Attendance Calendar Side Drawer -->
  <div class="attendance-side-drawer" id="attendanceSideDrawer" role="dialog" aria-modal="true" aria-hidden="true">
      
      <!-- Drawer Header -->
      <div class="drawer-header">
          <div class="d-flex align-items-center" style="gap: 12px; min-width: 0;">
              <div class="drawer-student-avatar" id="drawerStudentAvatar">S</div>
              <div style="min-width: 0;">
                  <h5 class="mb-0 font-weight-bold text-dark text-truncate" id="drawerStudentName" style="font-size: 1.05rem;">Student Name</h5>
                  <span class="badge badge-info mt-1" id="drawerBatchName" style="font-size: 0.72rem; border-radius: 6px; background-color: #e0f2fe; color: #0369a1; font-weight: 600;">Batch</span>
              </div>
          </div>
          <button type="button" class="btn btn-sm btn-light border text-muted" id="drawerCloseBtn" style="width: 34px; height: 34px; border-radius: 8px; font-size: 1rem; display: flex; align-items: center; justify-content: center;" title="Close Calendar">
              <i class="fa fa-times"></i>
          </button>
      </div>

      <!-- Drawer Body -->
      <div class="drawer-body">
          
          <!-- Loading Spinner Overlay -->
          <div class="drawer-spinner-overlay" id="drawerSpinner">
              <div class="text-center">
                  <i class="fa fa-spinner fa-spin fa-2x text-primary mb-2"></i>
                  <div class="text-muted small font-weight-bold">Loading attendance...</div>
              </div>
          </div>

          <!-- Month Navigation Bar -->
          <div class="drawer-month-nav">
              <button type="button" class="drawer-nav-btn" id="drawerPrevMonthBtn" title="Previous Month">
                  <i class="fa fa-chevron-left"></i>
              </button>
              <div class="d-flex align-items-center font-weight-bold text-dark" style="font-size: 0.95rem;">
                  <i class="fa fa-calendar-check-o text-primary mr-2"></i>
                  <span id="drawerMonthLabel">Loading...</span>
              </div>
              <div class="d-flex align-items-center" style="gap: 6px;">
                  <button type="button" class="btn btn-xs btn-outline-primary px-2 py-1 font-weight-bold" id="drawerTodayBtn" style="font-size: 11px; border-radius: 6px;">
                      Current
                  </button>
                  <button type="button" class="drawer-nav-btn" id="drawerNextMonthBtn" title="Next Month">
                      <i class="fa fa-chevron-right"></i>
                  </button>
              </div>
          </div>

          <!-- Attendance Stats Bar -->
          <div class="drawer-stats-grid">
              <div class="drawer-stat-card">
                  <span class="stat-label">Total</span>
                  <div class="stat-val text-dark" id="drawerStatTotal">0</div>
              </div>
              <div class="drawer-stat-card" style="border-color: #bbf7d0; background: #f0fdf4;">
                  <span class="stat-label" style="color: #16a34a;">Present</span>
                  <div class="stat-val text-success" id="drawerStatPresent">0</div>
              </div>
              <div class="drawer-stat-card" style="border-color: #fecaca; background: #fef2f2;">
                  <span class="stat-label" style="color: #dc2626;">Absent</span>
                  <div class="stat-val text-danger" id="drawerStatAbsent">0</div>
              </div>
              <div class="drawer-stat-card" style="border-color: #e0e7ff; background: #eef2ff;">
                  <span class="stat-label" style="color: #4f46e5;">Score</span>
                  <div class="stat-val text-primary" id="drawerStatPercentage">0%</div>
              </div>
          </div>

          <!-- Legend -->
          <div class="d-flex align-items-center justify-content-between mb-2 px-1" style="font-size: 0.78rem;">
              <div class="d-flex align-items-center" style="gap: 12px;">
                  <span><span class="badge" style="background:#16a34a; width:9px; height:9px; padding:0; display:inline-block; border-radius:2px; vertical-align:middle; margin-right:4px;"></span> Present</span>
                  <span><span class="badge" style="background:#dc2626; width:9px; height:9px; padding:0; display:inline-block; border-radius:2px; vertical-align:middle; margin-right:4px;"></span> Absent</span>
              </div>
              <span class="text-muted" style="font-size: 11px;"><i class="fa fa-info-circle text-info"></i> Click date for details</span>
          </div>

          <!-- 7-Column Calendar Grid -->
          <div class="drawer-cal-grid" id="drawerCalGrid">
              <!-- Dynamically populated -->
          </div>

          <!-- Selected Day Details Popover Card -->
          <div id="drawerDayDetailsBox" class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; display: none;">
              <div class="d-flex align-items-center justify-content-between mb-2 border-bottom pb-1">
                  <h6 class="mb-0 font-weight-bold text-dark" id="drawerDayDetailsDate" style="font-size: 0.85rem;">Date Details</h6>
                  <button type="button" class="close text-muted" id="drawerCloseDetailsBtn" style="font-size: 1.1rem; line-height: 1;">&times;</button>
              </div>
              <div id="drawerDayDetailsContent" class="small"></div>
          </div>

          <!-- Completed Classes List in this Month -->
          <div class="mt-3">
              <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.85rem;">
                  <i class="fa fa-list-ul text-primary mr-1"></i> Completed Classes this Month
              </h6>
              <div id="drawerClassList" style="max-height: 240px; overflow-y: auto;">
                  <!-- Dynamically populated -->
              </div>
          </div>

      </div>

      <!-- Drawer Footer -->
      <div class="drawer-footer">
          <button type="button" class="btn btn-secondary btn-sm px-3" id="drawerFooterCloseBtn" style="border-radius: 6px; font-weight: 600;">
              Close
          </button>
      </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dynamic batch to student dropdown filtering
        var batchSelect = document.getElementById('batchSelect');
        var studentSelect = document.getElementById('studentSelect');
        
        function filterStudents() {
            if (!batchSelect || !studentSelect) return;
            var selectedBatchId = batchSelect.value;
            var options = studentSelect.querySelectorAll('option');
            var selectedStillVisible = false;

            options.forEach(function(opt) {
                if (!opt.value) {
                    opt.style.display = '';
                    return;
                }
                var bId = opt.getAttribute('data-batch');
                if (!selectedBatchId || bId === selectedBatchId) {
                    opt.style.display = '';
                    opt.disabled = false;
                    if (opt.selected) selectedStillVisible = true;
                } else {
                    opt.style.display = 'none';
                    opt.disabled = true;
                    if (opt.selected) opt.selected = false;
                }
            });

            if (!selectedStillVisible && selectedBatchId && studentSelect.value) {
                studentSelect.value = '';
            }
        }

        if (batchSelect) {
            batchSelect.addEventListener('change', filterStudents);
            filterStudents();
        }

        // ========================================================
        // Side Drawer Attendance Calendar Logic
        // ========================================================
        var currentDrawerStudentId = null;
        var currentDrawerMonth = null;
        var drawerPrevMonth = null;
        var drawerNextMonth = null;
        var drawerDataCache = {}; // Cache by "studentId_month"

        function openAttendanceDrawer(studentId, month) {
            currentDrawerStudentId = studentId;
            currentDrawerMonth = month || "{{ $activeMonth ?? date('Y-m') }}";
            
            var backdrop = document.getElementById('attendanceDrawerBackdrop');
            var drawer = document.getElementById('attendanceSideDrawer');
            if (backdrop) backdrop.classList.add('show');
            if (drawer) {
                drawer.classList.add('show');
                drawer.setAttribute('aria-hidden', 'false');
            }
            document.body.style.overflow = 'hidden';

            loadDrawerCalendarData(currentDrawerStudentId, currentDrawerMonth);
        }

        function closeAttendanceDrawer() {
            var backdrop = document.getElementById('attendanceDrawerBackdrop');
            var drawer = document.getElementById('attendanceSideDrawer');
            if (backdrop) backdrop.classList.remove('show');
            if (drawer) {
                drawer.classList.remove('show');
                drawer.setAttribute('aria-hidden', 'true');
            }
            document.body.style.overflow = '';
        }

        function loadDrawerCalendarData(studentId, month) {
            var spinner = document.getElementById('drawerSpinner');
            var detailsBox = document.getElementById('drawerDayDetailsBox');
            if (spinner) spinner.classList.add('active');
            if (detailsBox) detailsBox.style.display = 'none';

            var cacheKey = studentId + '_' + (month || '');
            if (drawerDataCache[cacheKey]) {
                if (spinner) spinner.classList.remove('active');
                renderDrawerCalendar(drawerDataCache[cacheKey]);
                return;
            }

            var apiUrl = "{{ route('attendance.student_calendar_data') }}?student_id=" + encodeURIComponent(studentId) + "&month=" + encodeURIComponent(month || '');

            fetch(apiUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Network error loading attendance.');
                }
                return response.json();
            })
            .then(function(res) {
                if (spinner) spinner.classList.remove('active');
                if (res.success) {
                    drawerDataCache[cacheKey] = res;
                    renderDrawerCalendar(res);
                } else {
                    alert(res.message || 'Error loading attendance data.');
                }
            })
            .catch(function(err) {
                if (spinner) spinner.classList.remove('active');
                console.error(err);
                alert('Could not load attendance calendar data. Please try again.');
            });
        }

        function renderDrawerCalendar(res) {
            // Update Student Header
            var avatarEl = document.getElementById('drawerStudentAvatar');
            var nameEl = document.getElementById('drawerStudentName');
            var batchEl = document.getElementById('drawerBatchName');
            var monthLabelEl = document.getElementById('drawerMonthLabel');

            if (avatarEl) avatarEl.textContent = res.student.avatar || 'S';
            if (nameEl) nameEl.textContent = res.student.name || 'Student';
            if (batchEl) batchEl.textContent = res.student.batch_name || '—';
            if (monthLabelEl) monthLabelEl.textContent = res.monthLabel || '';

            currentDrawerMonth = res.month;
            drawerPrevMonth = res.prevMonth;
            drawerNextMonth = res.nextMonth;

            // Update Stats
            var totalEl = document.getElementById('drawerStatTotal');
            var presentEl = document.getElementById('drawerStatPresent');
            var absentEl = document.getElementById('drawerStatAbsent');
            var pctEl = document.getElementById('drawerStatPercentage');

            if (totalEl) totalEl.textContent = res.stats.total;
            if (presentEl) presentEl.textContent = res.stats.present;
            if (absentEl) absentEl.textContent = res.stats.absent;
            if (pctEl) pctEl.textContent = res.stats.percentage + '%';

            // Build 7-column Calendar Grid
            var gridEl = document.getElementById('drawerCalGrid');
            if (!gridEl) return;
            gridEl.innerHTML = '';

            var weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            weekdays.forEach(function(dayName) {
                var headerDiv = document.createElement('div');
                headerDiv.className = 'drawer-cal-header';
                headerDiv.textContent = dayName;
                gridEl.appendChild(headerDiv);
            });

            // Empty slots for start day of week
            for (var i = 0; i < res.calendar.startDayOfWeek; i++) {
                var emptyDiv = document.createElement('div');
                emptyDiv.className = 'drawer-cal-day empty';
                gridEl.appendChild(emptyDiv);
            }

            // Days in month
            res.calendar.days.forEach(function(d) {
                var dayDiv = document.createElement('div');
                var classes = ['drawer-cal-day'];

                if (d.has_events) {
                    if (d.has_absent) {
                        classes.push('has-absent');
                    } else if (d.has_present) {
                        classes.push('has-present');
                    }
                } else {
                    classes.push('no-event');
                }

                if (d.is_today) {
                    classes.push('is-today');
                }

                dayDiv.className = classes.join(' ');
                dayDiv.textContent = d.day;
                dayDiv.setAttribute('data-date', d.date);

                if (d.has_events) {
                    dayDiv.title = d.events.map(function(ev) {
                        return ev.status + ': ' + ev.class_name + ' (' + ev.time + ')';
                    }).join(' | ');

                    dayDiv.addEventListener('click', function() {
                        showDayDetails(d);
                    });
                }

                gridEl.appendChild(dayDiv);
            });

            // Render Activity Class List
            var listEl = document.getElementById('drawerClassList');
            if (listEl) {
                listEl.innerHTML = '';
                if (!res.classList || res.classList.length === 0) {
                    listEl.innerHTML = '<div class="text-center py-4 text-muted small"><i class="fa fa-calendar-times-o fa-2x mb-2 text-muted d-block"></i>No classes conducted in ' + res.monthLabel + '.</div>';
                } else {
                    res.classList.forEach(function(item) {
                        var itemCard = document.createElement('div');
                        itemCard.className = 'd-flex align-items-center justify-content-between p-2 mb-2 rounded border';
                        itemCard.style.backgroundColor = item.is_present ? '#f0fdf4' : '#fef2f2';
                        itemCard.style.borderColor = item.is_present ? '#bbf7d0' : '#fecaca';

                        var badgeHtml = item.is_present 
                            ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i>Present</span>'
                            : '<span class="badge badge-danger px-2 py-1"><i class="fa fa-times mr-1"></i>Absent</span>';

                        var durationText = '';
                        if (item.is_present && item.duration_minutes !== undefined && item.duration_minutes > 0) {
                            var pct = item.attendance_percentage || 0;
                            var pctBadge = pct >= 75 ? 'badge-success' : (pct >= 50 ? 'badge-warning' : 'badge-danger');
                            durationText = '<div class="mt-1 d-flex align-items-center flex-wrap" style="gap:6px; font-size:11px;">' +
                                '<span class="text-primary font-weight-bold"><i class="fa fa-hourglass-half mr-1"></i>' + item.duration_minutes + ' min</span>' +
                                '<span class="badge ' + pctBadge + ' px-1 font-weight-bold" style="font-size:10px;">' + pct + '% of class</span>' +
                                (item.matched_by ? '<span class="text-muted" style="font-size:10px;">(' + (item.matched_by === 'student_id' ? 'ID Verified' : item.matched_by) + ')</span>' : '') +
                                '</div>';
                        }
                        var joinLeaveText = '';
                        if (item.join_time || item.leave_time) {
                            joinLeaveText = '<div class="mt-1 text-muted" style="font-size:11px;">' +
                                (item.join_time ? '<span><i class="fa fa-sign-in text-success mr-1"></i>Joined ' + item.join_time + '</span>' : '') +
                                (item.leave_time ? '<span class="ml-2"><i class="fa fa-sign-out text-danger mr-1"></i>Left ' + item.leave_time + '</span>' : '') +
                                '</div>';
                        }

                        itemCard.innerHTML = 
                            '<div style="min-width:0;">' +
                                '<div class="font-weight-bold text-dark text-truncate" style="font-size:0.85rem;">' + item.class_name + '</div>' +
                                '<div class="text-muted small">' +
                                    '<i class="fa fa-calendar mr-1"></i>' + item.date + 
                                    ' &nbsp;&bull;&nbsp; <i class="fa fa-clock-o mr-1"></i>' + item.time +
                                '</div>' +
                                durationText + joinLeaveText +
                            '</div>' +
                            '<div class="ml-2 flex-shrink-0">' + badgeHtml + '</div>';

                        listEl.appendChild(itemCard);
                    });
                }
            }
        }

        function showDayDetails(dayObj) {
            var box = document.getElementById('drawerDayDetailsBox');
            var dateEl = document.getElementById('drawerDayDetailsDate');
            var contentEl = document.getElementById('drawerDayDetailsContent');
            if (!box || !dateEl || !contentEl) return;

            dateEl.innerHTML = '<i class="fa fa-calendar-check-o text-primary mr-1"></i> Attendance on ' + dayObj.date;
            
            var html = '';
            dayObj.events.forEach(function(ev) {
                var stColor = ev.is_present ? '#16a34a' : '#dc3545';
                var stIcon = ev.is_present ? 'fa-check-circle' : 'fa-times-circle';
                var durationDetail = '';
                if (ev.is_present && ev.duration_minutes !== undefined && ev.duration_minutes > 0) {
                    durationDetail = ' &nbsp;|&nbsp; <i class="fa fa-hourglass-half text-primary mr-1"></i><strong>' + ev.duration_minutes + ' min</strong> (' + (ev.attendance_percentage || 0) + '%)';
                }
                var joinLeaveDetail = '';
                if (ev.join_time || ev.leave_time) {
                    joinLeaveDetail = '<div class="small text-muted mt-1">' +
                        (ev.join_time ? '<span><i class="fa fa-sign-in text-success mr-1"></i>Joined ' + ev.join_time + '</span>' : '') +
                        (ev.leave_time ? '<span class="ml-2"><i class="fa fa-sign-out text-danger mr-1"></i>Left ' + ev.leave_time + '</span>' : '') +
                        '</div>';
                }
                html += '<div class="p-2 mb-1 bg-white rounded border d-flex justify-content-between align-items-center">';
                html += '<div>';
                html += '<div class="font-weight-bold text-dark">' + ev.class_name + '</div>';
                html += '<div class="text-muted" style="font-size:11px;"><i class="fa fa-clock-o mr-1"></i>' + ev.time + ' &nbsp;|&nbsp; <i class="fa fa-cube mr-1"></i>' + ev.batch_name + durationDetail + '</div>' + joinLeaveDetail;
                html += '</div>';
                html += '<span class="font-weight-bold" style="color:' + stColor + ';"><i class="fa ' + stIcon + ' mr-1"></i>' + ev.status + '</span>';
                html += '</div>';
            });

            contentEl.innerHTML = html;
            box.style.display = 'block';
        }

        // Close day details button
        var closeDetailsBtn = document.getElementById('drawerCloseDetailsBtn');
        if (closeDetailsBtn) {
            closeDetailsBtn.addEventListener('click', function() {
                var box = document.getElementById('drawerDayDetailsBox');
                if (box) box.style.display = 'none';
            });
        }

        // Month navigation button handlers
        var prevBtn = document.getElementById('drawerPrevMonthBtn');
        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                if (currentDrawerStudentId && drawerPrevMonth) {
                    loadDrawerCalendarData(currentDrawerStudentId, drawerPrevMonth);
                }
            });
        }

        var nextBtn = document.getElementById('drawerNextMonthBtn');
        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                if (currentDrawerStudentId && drawerNextMonth) {
                    loadDrawerCalendarData(currentDrawerStudentId, drawerNextMonth);
                }
            });
        }

        var todayBtn = document.getElementById('drawerTodayBtn');
        if (todayBtn) {
            todayBtn.addEventListener('click', function() {
                if (currentDrawerStudentId) {
                    loadDrawerCalendarData(currentDrawerStudentId, '');
                }
            });
        }

        // Drawer Close handlers
        var closeBtn = document.getElementById('drawerCloseBtn');
        var footerCloseBtn = document.getElementById('drawerFooterCloseBtn');
        var backdrop = document.getElementById('attendanceDrawerBackdrop');

        if (closeBtn) closeBtn.addEventListener('click', closeAttendanceDrawer);
        if (footerCloseBtn) footerCloseBtn.addEventListener('click', closeAttendanceDrawer);
        if (backdrop) backdrop.addEventListener('click', closeAttendanceDrawer);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                var drawer = document.getElementById('attendanceSideDrawer');
                if (drawer && drawer.classList.contains('show')) {
                    closeAttendanceDrawer();
                }
            }
        });

        // Trigger open drawer from Table "Calendar" button
        document.querySelectorAll('.btn-open-attendance-drawer').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var sId = this.getAttribute('data-student-id');
                var activeMonth = "{{ $activeMonth ?? date('Y-m') }}";
                openAttendanceDrawer(sId, activeMonth);
            });
        });

        // Auto-open drawer if student_id is passed in current URL query (e.g. from direct link)
        var urlParams = new URLSearchParams(window.location.search);
        var directStudentId = urlParams.get('student_id');
        var directMonth = urlParams.get('month');
        if (directStudentId) {
            openAttendanceDrawer(directStudentId, directMonth);
        }
    });
  </script>
</body>
</html>
