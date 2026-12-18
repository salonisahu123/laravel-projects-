<body class="admin student-attendance-report">

<div class="wrapper">

    <x-admin-sidebar />

    <div class="main-panel">

        <x-admin-header />

        <div class="content">

            <div class="row">

                <div class="col-md-12">

                    <div class="card main-card">

                        <div class="card-header">
                            <h4 class="card-title mb-1">
                                <i class="fa fa-user-check mr-2"></i>Student Attendance Report
                            </h4>
                            <p class="text-muted small mb-0">
                                View attendance percentage and records of all students
                            </p>
                        </div>

                        <div class="card-body">

                            <!-- Search -->
 <!-- Attendance Filters -->

<div class="filter-container mb-4">
    <form method="GET">

        {{-- Filters --}}
        <div class="row align-items-end">

            {{-- Student --}}
            <div class="col-md-4 mb-2">

                <label class="font-weight-bold small">
                    Student
                </label>

                <select name="student_id" class="form-control">

                    <option value="">
                        All Students
                    </option>

                    @foreach($allStudents as $studentOption)

                        <option
                            value="{{ $studentOption->id }}"
                            {{ request('student_id') == $studentOption->id ? 'selected' : '' }}>

                            {{ $studentOption->name }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Month --}}
            <div class="col-md-3 mb-2">

                <label class="font-weight-bold small">
                    Month
                </label>

                <select name="month" class="form-control">

                    <option value="">
                        All Months
                    </option>

                    @foreach(range(1, 12) as $month)

                        <option
                            value="{{ $month }}"
                            {{ request('month') == $month ? 'selected' : '' }}>

                            {{ \Carbon\Carbon::create()->month($month)->format('F') }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Year --}}
            <div class="col-md-2 mb-2">

                <label class="font-weight-bold small">
                    Year
                </label>

                <select name="year" class="form-control">

                    <option value="">
                        All Years
                    </option>

                    @foreach($years as $year)

                        <option
                            value="{{ $year }}"
                            {{ request('year') == $year ? 'selected' : '' }}>

                            {{ $year }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3 mb-2">
                <label class="d-none d-md-block" style="visibility: hidden;">&nbsp;</label>
                <div class="d-flex" style="gap: 10px;">
                    <button type="submit" class="btn btn-apply-filter flex-grow-1" style="margin: 0 !important;">
                        <i class="fa fa-filter mr-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.student.attendance') }}" class="btn btn-reset-filter flex-grow-1 text-center" style="margin: 0 0 0 10px !important;">
                        <i class="fa fa-undo mr-1"></i> Reset
                    </a>
                </div>
            </div>

        </div>

    </form>
</div>
                            <div class="table-responsive">

                                <table class="table unified-table table-hover align-middle">

                                    <thead>

                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Student Name</th>
                                        <th>Batch</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Present</th>
                                        <th class="text-center">Absent</th>
                                        <th class="text-center">Attendance %</th>
                                        <th class="text-center">Status</th>
                                    </tr>

                                    </thead>

                                    <tbody>

                               @forelse($students as $student)

    @php

        $attendanceQuery = $student->attendances()
            ->whereHas('schedule', function ($q) {

                if (request()->filled('month')) {

                    $q->whereMonth(
                        'schedule_date',
                        request('month')
                    );

                }

                if (request()->filled('year')) {

                    $q->whereYear(
                        'schedule_date',
                        request('year')
                    );

                }

            });

        $totalSessions = (clone $attendanceQuery)->count();

        $presentSessions = (clone $attendanceQuery)
            ->where('is_present', 1)
            ->count();

        $absentSessions = $totalSessions - $presentSessions;

        $attendancePercentage = $totalSessions > 0
            ? ($presentSessions / $totalSessions) * 100
            : 0;

    @endphp

    <tr>

                                            <td>{{ $students->firstItem() + $loop->index }}</td>

                                            <td>
                                                <strong>{{ $student->name }}</strong>
                                            </td>

                                            <td title="{{ $student->batch->batch_name ?? '-' }}">
                                                {{ \Illuminate\Support\Str::limit($student->batch->batch_name ?? '-',25) }}
                                            </td>

                                            <td class="text-center">
                                                {{ $totalSessions }}
                                            </td>

                                            <td class="text-center">
                                                {{ $presentSessions }}
                                            </td>

                                            <td class="text-center">
                                                {{ $absentSessions }}
                                            </td>

                                            <td class="text-center">

                                                @if($attendancePercentage >= 90)

                                                    <strong class="text-success">
                                                        {{ number_format($attendancePercentage,2) }}%
                                                    </strong>

                                                @elseif($attendancePercentage >= 75)

                                                    <strong class="text-primary">
                                                        {{ number_format($attendancePercentage,2) }}%
                                                    </strong>

                                                @elseif($attendancePercentage >= 50)

                                                    <strong class="text-warning">
                                                        {{ number_format($attendancePercentage,2) }}%
                                                    </strong>

                                                @else

                                                    <strong class="text-danger">
                                                        {{ number_format($attendancePercentage,2) }}%
                                                    </strong>

                                                @endif

                                            </td>

                                            <td class="text-center">

                                                @if($attendancePercentage >= 90)

                                                    <span class="badge badge-success">
                                                        Excellent
                                                    </span>

                                                @elseif($attendancePercentage >= 75)

                                                    <span class="badge badge-primary">
                                                        Good
                                                    </span>

                                                @elseif($attendancePercentage >= 50)

                                                    <span class="badge badge-warning">
                                                        Average
                                                    </span>

                                                @else

                                                    <span class="badge badge-danger">
                                                        Low
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                No Students Found
                                            </td>
                                        </tr>

                                    @endforelse

                                    </tbody>

                                </table>

                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {{ $students->links() }}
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