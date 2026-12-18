
<body class="">
  <div class="wrapper ">
 <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
   <div class="header sticky-top bg-white shadow-sm">
    <x-admin-header />
</div>
      <!-- End Navbar -->
      <div class="content">
        <div class="row">
          <div class="col-md-12">
       <div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title">Cancelled Classes</h4>
    <a href="{{ route('coach.scheduleClass') }}" class="btn btn-sm btn-secondary">← Back to Schedule</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="bg-light text-primary">
                <tr>
                    <th>#</th>
                    <th>Class Name</th>
                    <th>Batch Name</th>
                    <th>Schedule Date</th>
                    <th>Schedule Time</th>
                    <th>Cancelled By</th>
            <th>Cancelled At</th>
                </tr>
            </thead>

            <tbody>
                @forelse($cancelledSchedules as $index => $schedule)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $schedule->class_name ?? '—' }}</td>
                        <td>{{ $schedule->batch_name ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}</td>
                       <td>
    @if($schedule->status == 'cancelled_by_coach')
        <span class="badge bg-warning text-dark">
            Coach
        </span>
    @elseif($schedule->status == 'cancelled_by_student')
        <span class="badge bg-danger">
            Student
        </span>
    @endif

    <br>

 <span style="font-size:14px;font-weight:500;color:#212529;">
    {{ $schedule->cancelled_by_name ?? '-' }}
</span>
</td>
                        <td>{{ \Carbon\Carbon::parse($schedule->updated_at)->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No cancelled classes yet
                        </td>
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
