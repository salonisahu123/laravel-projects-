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
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-1">
                    <i class="fa fa-ban mr-2 text-danger"></i>Cancelled Classes
                  </h4>
                  <p class="text-muted small mb-0">Record of coaching sessions that were cancelled</p>
                </div>
                <a href="{{ route('coach.scheduleClass') }}" class="btn btn-secondary btn-sm">
                  <i class="fa fa-arrow-left mr-1"></i> Back to Schedule
                </a>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle">
                    <thead>
                      <tr>
                        <th style="width: 50px;">#</th>
                        <th>Class Name</th>
                        <th>Batch Name</th>
                        <th>Schedule Date</th>
                        <th>Schedule Time</th>
                        <th>Cancelled By</th>
                        <th>Cancelled At</th>
                      </tr>
                    </thead>

                    <tbody>
                      @forelse ($cancelledClasses as $index => $schedule)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td><strong class="text-dark">{{ $schedule->class_name ?? '—' }}</strong></td>
                          <td><span class="badge badge-info">{{ $schedule->batch_name ?? '—' }}</span></td>
                          <td>{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}</td>
                          <td>{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}</td>
                          <td>
                            @if($schedule->status == 'cancelled_by_coach')
                              <span class="badge badge-warning text-dark font-weight-bold">Coach</span>
                            @elseif($schedule->status == 'cancelled_by_student')
                              <span class="badge badge-danger">Student</span>
                            @endif
                            <div class="small text-muted mt-1">
                              {{ $schedule->cancelled_by_name ?? '—' }}
                            </div>
                          </td>
                          <td>{{ \Carbon\Carbon::parse($schedule->updated_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="7" class="text-center text-muted py-4">
                            No cancelled classes found.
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
</body>
