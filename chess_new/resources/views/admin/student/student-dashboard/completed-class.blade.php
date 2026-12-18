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

            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Recording</h4>
                </div>
              <div class="card-body">

                <!-- ✅ Schedule Table -->
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead class="text-primary">
                      <tr>
                        <th>S.No</th>
                        <th>Class Name</th>
                        <th>Batch</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Recording</th>
                      
                      </tr>
                    </thead>
              <tbody>
@forelse ($schedules as $index => $schedule)
<tr>

    <td>{{ $index + 1 }}</td>

    <td>{{ $schedule->class_name ?? '—' }}</td>

    <td>{{ $schedule->batch_name ?? '—' }}</td>

    <td>
        <span class="badge bg-success">
            {{ ucfirst($schedule->status) }}
        </span>
    </td>

    <td>{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}</td>

    <td>{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}</td>

    <td>
        @if(isset($studentStatus) && $studentStatus == 'active')
            @if($schedule->zoom_recording_url)
                <a href="{{ route('recording.play', $schedule->id) }}"
                   class="btn btn-success btn-sm">
                    Watch Recording
                </a>
                @if(!empty($schedule->zoom_recording_password) && !empty($schedule->is_manual_recording_password))
                    <div class="mt-1">
                        <span class="badge badge-warning text-dark" style="font-size: 11px;">
                            <i class="fa fa-key mr-1"></i> Passcode: {{ $schedule->zoom_recording_password }}
                        </span>
                    </div>
                @endif
            @else
                <button
                    class="btn btn-secondary btn-sm"
                    disabled>
                    Recording Processing
                </button>
            @endif
        @else
            <button class="btn btn-danger btn-sm" disabled title="Access Denied">
                <i class="fa fa-lock"></i> Locked
            </button>
        @endif
    </td>
    
</tr>
@empty

<tr>

    <td colspan="7" class="text-center text-muted">

        No recordings found.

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
