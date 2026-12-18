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
                    <i class="fa fa-layer-group mr-2"></i>Assigned Batches
                  </h4>
                  <p class="text-muted small mb-0">Overview of batches assigned to coaches</p>
                </div>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle">
                    <thead>
                      <tr>
                        <th style="width: 60px;">#</th>
                        <th>Batch Name</th>
                        <th>Assigned On</th>
                        <th style="width: 140px; text-align: center;">Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      @forelse ($assignedBatches as $index => $coach)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td><strong class="text-dark">{{ $coach->assigned_batch }}</strong></td>
                          <td>{{ \Carbon\Carbon::parse($coach->created_at)->format('d M Y, h:i A') }}</td>
                          <td style="text-align: center;">
                            <a href="{{ route('coach.batch.students', [$coach->id, $coach->assigned_batch_id]) }}" 
                               class="btn btn-action action-view"
                               title="View Students">
                              <i class="fa fa-users"></i>
                            </a>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="4" class="text-center text-muted py-4">No batches assigned yet</td>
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
