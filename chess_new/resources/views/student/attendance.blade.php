<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <x-admin-header />

      <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">My Attendance Report</h4>
                            <p class="card-category">View your overall attendance percentage for your assigned batch.</p>
                        </div>
                        <div class="card-body">
                            @php
                                $total = $student ? $student->attendances->count() : 0;
                                $attended = $student ? $student->attendances->where('is_present', 1)->count() : 0;
                                $absent = $total - $attended;
                                $percentage = $total > 0 ? round(($attended / $total) * 100, 1) : 0;
                                $color = $percentage >= 90 ? 'success' : ($percentage >= 75 ? 'primary' : ($percentage >= 50 ? 'warning' : 'danger'));
                                $label = $percentage >= 90 ? 'Excellent' : ($percentage >= 75 ? 'Good' : ($percentage >= 50 ? 'Average' : 'Low'));
                            @endphp

                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card bg-info text-white text-center p-3 border-0 shadow-sm">
                                        <h5 class="mb-1"><i class="fa fa-calendar"></i> Total Classes</h5>
                                        <h2 class="mb-0 font-weight-bold">{{ $total }}</h2>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-success text-white text-center p-3 border-0 shadow-sm">
                                        <h5 class="mb-1"><i class="fa fa-check-circle"></i> Attended</h5>
                                        <h2 class="mb-0 font-weight-bold">{{ $attended }}</h2>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-danger text-white text-center p-3 border-0 shadow-sm">
                                        <h5 class="mb-1"><i class="fa fa-times-circle"></i> Absent</h5>
                                        <h2 class="mb-0 font-weight-bold">{{ $absent }}</h2>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-weight-bold text-dark" style="font-size:15px;">Attendance Percentage</span>
                                <span class="badge badge-{{ $color }} px-3 py-2" style="font-size:14px;">
                                    {{ $percentage }}% — {{ $label }}
                                </span>
                            </div>
                            <div class="progress mb-4" style="height: 26px; border-radius: 13px;">
                                <div class="progress-bar bg-{{ $color }} progress-bar-striped progress-bar-animated"
                                     role="progressbar"
                                     style="width: {{ $percentage }}%;"
                                     aria-valuenow="{{ $percentage }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">
                                    <strong>{{ $percentage }}%</strong>
                                </div>
                            </div>

                            <h5 class="mt-4">Attendance Log</h5>
                            <div class="table-responsive mt-2">
                                <table class="table">
                                    <thead class="text-primary">
                                        <th>Class Name</th>
                                        <th>Schedule Date</th>
                                        <th>Status</th>
                                    </thead>
                                    <tbody>
                                        @if($student && $student->attendances->isNotEmpty())
                                            @foreach($student->attendances as $attendance)
                                            <tr>
                                                <td>{{ $attendance->schedule->class_name ?? 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($attendance->schedule->schedule_date)->format('d M Y') ?? 'N/A' }}</td>
                                                <td>
                                                    @if($attendance->is_present)
                                                        <span class="badge badge-success">Present</span>
                                                    @else
                                                        <span class="badge badge-danger">Absent</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3" class="text-center">No attendance records found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</body>
