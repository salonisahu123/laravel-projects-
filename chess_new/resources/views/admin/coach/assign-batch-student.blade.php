<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-8 mx-auto">
            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-0"><i class="fa fa-user-tag mr-2"></i>Assign Batch to Student</h4>
                  <p class="text-muted small mb-0">Select student and corresponding training batch</p>
                </div>
                <a href="{{ route('coach.assignedBatch') }}" class="btn btn-secondary btn-sm">
                  <i class="fa fa-arrow-left mr-1"></i> Back to List
                </a>
              </div>

              <div class="card-body">
                @if ($errors->any())
                  <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                @if (session('success'))
                  <div class="alert alert-success shadow-sm">
                    {{ session('success') }}
                  </div>
                @endif

                <form method="POST" action="{{ route('students.assignBatch') }}">
                  @csrf

                  <!-- Select Student -->
                  <div class="form-group mb-3">
                    <label for="student_id" class="font-weight-bold small">Select Student <span class="text-danger">*</span></label>
                    <select name="student_id" id="student_id" class="form-control" required>
                      <option value="">-- Select Student --</option>
                      @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                          {{ $student->name }} ({{ $student->email }})
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Select Batch -->
                  <div class="form-group mb-4">
                    <label for="batch_id" class="font-weight-bold small">Select Batch <span class="text-danger">*</span></label>
                    <select name="batch_id" id="batch_id" class="form-control" required>
                      <option value="">-- Select Batch --</option>
                      @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                          {{ $batch->batch_name }}
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-unified-add px-4 py-2">
                      <i class="fa fa-check mr-1"></i> Assign Batch
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div> <!-- /col -->
        </div> <!-- /row -->
      </div> <!-- /content -->

      <x-admin-footer />
    </div>
  </div>
</body>
