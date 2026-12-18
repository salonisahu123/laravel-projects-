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
                    <i class="fa fa-users mr-2"></i>Batch Students
                  </h4>
                  <p class="text-muted small mb-0">List of students assigned to this training batch</p>
                </div>
                <a href="{{ route('coach.assignedBatch') }}" class="btn btn-secondary btn-sm">
                  <i class="fa fa-arrow-left mr-1"></i> Back to Batches
                </a>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle">
                    <thead>
                      <tr>
                        <th style="width: 60px;">#</th>
                        <th>Student Name</th>
                        <th>Assigned Date</th>
                      </tr>
                    </thead>

                    <tbody>
                      @forelse ($students as $index => $student)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td><strong class="text-dark">{{ $student->name }}</strong></td>
                          <td>{{ \Carbon\Carbon::parse($student->updated_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="3" class="text-center text-muted py-4">No students assigned to this batch yet</td>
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
