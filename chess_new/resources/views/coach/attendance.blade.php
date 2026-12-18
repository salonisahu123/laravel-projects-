<body class="">
    <div class="wrapper">
        <x-admin-sidebar />

        <div class="main-panel">
            <!-- Navbar -->
            <x-admin-header />
            <!-- End Navbar -->

            <div class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card main-card">
                            <div class="card-header">
                                <h4 class="card-title mb-1">
                                    <i class="fa fa-user-check mr-2"></i>My Batches Attendance
                                </h4>
                                <p class="text-muted small mb-0">View student attendance percentages across your assigned batches</p>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table unified-table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th>Batch Name</th>
                                                <th>Total Classes</th>
                                                <th>Attended</th>
                                                <th>Attendance %</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($students as $student)
                                                @php
                                                    $total = $student->attendances->count();
                                                    $attended = $student->attendances->where('is_present', 1)->count();
                                                    $percentage = $total > 0 ? ($attended / $total) * 100 : 0;
                                                @endphp
                                                <tr>
                                                    <td><strong class="text-dark">{{ $student->name }}</strong></td>
                                                    <td><span class="badge badge-info">{{ $student->batch->batch_name ?? 'N/A' }}</span></td>
                                                    <td>{{ $total }}</td>
                                                    <td>{{ $attended }}</td>
                                                    <td>
                                                        @if($percentage >= 75)
                                                            <span class="badge badge-success">{{ number_format($percentage, 2) }}%</span>
                                                        @elseif($percentage >= 50)
                                                            <span class="badge badge-warning text-dark font-weight-bold">{{ number_format($percentage, 2) }}%</span>
                                                        @else
                                                            <span class="badge badge-danger">{{ number_format($percentage, 2) }}%</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-4">No students found in your assigned batches.</td>
                                                </tr>
                                            @endforelse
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
</body>
