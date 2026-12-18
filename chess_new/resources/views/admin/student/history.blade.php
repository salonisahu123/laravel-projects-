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
                  <h4 class="card-title mb-0">
                    <i class="fa fa-history mr-2"></i>Status History - {{ $student->name }}
                  </h4>
                  <p class="text-muted small mb-0">Audit log of student activation and deactivation changes</p>
                </div>
                <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm">
                  <i class="fa fa-arrow-left mr-1"></i> Back to Students
                </a>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle">
                    <thead>
                      <tr>
                        <th style="width: 250px;">Date & Time</th>
                        <th>From Status</th>
                        <th>To Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($student->statusHistories as $history)
                        <tr>
                          <td>
                            <i class="fa fa-calendar-alt text-muted mr-1"></i>
                            {{ $history->created_at->format('M d, Y h:i A') }}
                          </td>
                          <td>
                            @if($history->old_status == 'active')
                              <span class="badge badge-success">ACTIVE</span>
                            @elseif($history->old_status == 'inactive')
                              <span class="badge badge-danger">INACTIVE</span>
                            @else
                              <span class="badge badge-secondary">{{ strtoupper($history->old_status ?? 'UNKNOWN') }}</span>
                            @endif
                          </td>
                          <td>
                            @if($history->current_status == 'active')
                              <span class="badge badge-success">ACTIVE</span>
                            @elseif($history->current_status == 'inactive')
                              <span class="badge badge-danger">INACTIVE</span>
                            @else
                              <span class="badge badge-secondary">{{ strtoupper($history->current_status) }}</span>
                            @endif
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="3" class="text-center py-4 text-muted">
                            No history logs found for this student.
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
