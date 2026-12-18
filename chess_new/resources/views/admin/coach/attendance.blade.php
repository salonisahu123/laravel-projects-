<body class="">
<div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
        <x-admin-header />

        <div class="content">
            <style>
                .btn-select-all {
                    background-color: #2563eb !important;
                    border: 1px solid #2563eb !important;
                    color: #ffffff !important;
                    font-weight: 600 !important;
                    font-size: 0.82rem !important;
                    height: 34px !important;
                    padding: 0 14px !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    box-shadow: none !important;
                    transform: none !important;
                    transition: none !important;
                    cursor: pointer !important;
                }
                .btn-select-all:hover,
                .btn-select-all:focus {
                    background-color: #1d4ed8 !important;
                    border-color: #1d4ed8 !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    transform: none !important;
                }

                .btn-unselect-all {
                    background-color: #f8fafc !important;
                    border: 1px solid #cbd5e1 !important;
                    color: #475569 !important;
                    font-weight: 600 !important;
                    font-size: 0.82rem !important;
                    height: 34px !important;
                    padding: 0 14px !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    box-shadow: none !important;
                    transform: none !important;
                    transition: none !important;
                    cursor: pointer !important;
                }
                .btn-unselect-all:hover,
                .btn-unselect-all:focus {
                    background-color: #e2e8f0 !important;
                    border-color: #94a3b8 !important;
                    color: #0f172a !important;
                    box-shadow: none !important;
                    transform: none !important;
                }

                .btn-save-attendance {
                    background-color: #16a34a !important;
                    border: 1px solid #16a34a !important;
                    color: #ffffff !important;
                    font-weight: 700 !important;
                    font-size: 0.88rem !important;
                    height: 40px !important;
                    padding: 0 24px !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 8px !important;
                    box-shadow: none !important;
                    transform: none !important;
                    transition: none !important;
                    cursor: pointer !important;
                }
                .btn-save-attendance:hover,
                .btn-save-attendance:focus {
                    background-color: #15803d !important;
                    border-color: #15803d !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    transform: none !important;
                }
            </style>

@php
    $isCoach = auth()->check() && strtolower(auth()->user()->user_type) === 'coach';
@endphp

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle mr-1"></i> {{ session('error') }}
                </div>
            @endif

            <div class="card main-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="fa fa-user-check mr-2"></i>Student Attendance
                        </h4>
                        <p class="text-muted small mb-0">{{ $isCoach ? 'View attendance for the completed class' : 'Mark and verify attendance for the scheduled class' }}</p>
                    </div>

                    @if($isCoach)
                        <a href="{{ route('coach.completeClass') }}" class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left mr-1"></i> Back to Completed Class
                        </a>
                    @else
                        <a href="{{ route('coach.scheduleClass') }}" class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left mr-1"></i> Back to Schedule
                        </a>
                    @endif
                </div>

                <div class="card-body">
                    <!-- Class Details Summary -->
                    <div class="filter-container mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="text-muted small font-weight-bold text-uppercase mb-1">Batch</label>
                                <div class="font-weight-bold text-dark" style="font-size: 1rem;">
                                    <i class="fa fa-layer-group text-primary mr-1"></i> {{ $schedule->batch_name }}
                                </div>
                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="text-muted small font-weight-bold text-uppercase mb-1">Class</label>
                                <div class="font-weight-bold text-dark" style="font-size: 1rem;">
                                    <i class="fa fa-chalkboard text-info mr-1"></i> {{ $schedule->class->class_name ?? '—' }}
                                </div>
                            </div>

                            <div class="col-md-4 mb-2">
                                <label class="text-muted small font-weight-bold text-uppercase mb-1">Date</label>
                                <div class="font-weight-bold text-dark" style="font-size: 1rem;">
                                    <i class="fa fa-calendar-alt text-warning mr-1"></i> {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(!$isCoach)
                        <form action="{{ route('schedule.saveAttendance', $schedule->id) }}" method="POST">
                            @csrf
                    @endif

                        <!-- Controls -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            @if(!$isCoach)
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-select-all mr-2" id="selectAll">
                                        <i class="fa fa-check-square mr-1"></i> Select All
                                    </button>
                                    <button type="button" class="btn btn-unselect-all" id="unselectAll">
                                        <i class="fa fa-square mr-1"></i> Unselect All
                                    </button>
                                </div>
                            @else
                                <div></div>
                            @endif

                            <div>
                                <span class="badge badge-info p-2" style="font-size: 12px;">
                                    Total Students : {{ $students->count() }}
                                </span>
                                <span class="badge badge-success p-2 ml-2" style="font-size: 12px;">
                                    Present : <span id="presentCount">{{ $attendances->where('is_present', true)->count() }}</span> / {{ $students->count() }}
                                </span>
                            </div>
                        </div>

                        <!-- Attendance Table -->
                        <div class="table-responsive">
                            <table class="table unified-table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">#</th>
                                        <th>Student Name</th>
                                        @if(!$isCoach)
                                            <th style="width: 120px; text-align: center;">Mark Present</th>
                                        @endif
                                        <th style="width: 120px; text-align: center;">Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($students as $student)
                                        @php
                                            $attendance = $attendances->get($student->id);
                                            $isPresent = $attendance && $attendance->is_present;
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><strong class="text-dark">{{ $student->name }}</strong></td>
                                            @if(!$isCoach)
                                                <td style="text-align: center;">
                                                    <input class="attendance-checkbox"
                                                           type="checkbox"
                                                           name="students[]"
                                                           value="{{ $student->id }}"
                                                           style="width: 18px; height: 18px; cursor: pointer;"
                                                           @checked($isPresent)>
                                                </td>
                                            @endif
                                            <td style="text-align: center;">
                                                <span class="badge {{ $isPresent ? 'badge-success' : 'badge-danger' }} attendance-status">
                                                    {{ $isPresent ? 'Present' : 'Absent' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @if(!$isCoach)
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-save-attendance" onclick="return confirm('Save attendance?')">
                                <i class="fa fa-save mr-1"></i> Save Attendance
                            </button>
                        </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>

        <x-admin-footer />
    </div>
</div>

@if(!$isCoach)
<script>
function updateAttendance() {
    let checked = document.querySelectorAll('.attendance-checkbox:checked').length;
    let presentCountEl = document.getElementById('presentCount');
    if (presentCountEl) {
        presentCountEl.innerHTML = checked;
    }

    document.querySelectorAll('.attendance-checkbox').forEach(function(cb) {
        let badge = cb.closest('tr').querySelector('.attendance-status');
        if (badge) {
            if (cb.checked) {
                badge.className = 'badge badge-success attendance-status';
                badge.innerHTML = 'Present';
            } else {
                badge.className = 'badge badge-danger attendance-status';
                badge.innerHTML = 'Absent';
            }
        }
    });
}

document.getElementById('selectAll')?.addEventListener('click', function() {
    document.querySelectorAll('.attendance-checkbox').forEach(function(cb) {
        cb.checked = true;
    });
    updateAttendance();
});

document.getElementById('unselectAll')?.addEventListener('click', function() {
    document.querySelectorAll('.attendance-checkbox').forEach(function(cb) {
        cb.checked = false;
    });
    updateAttendance();
});

document.querySelectorAll('.attendance-checkbox').forEach(function(cb) {
    cb.addEventListener('change', updateAttendance);
});
</script>
@endif

</body>