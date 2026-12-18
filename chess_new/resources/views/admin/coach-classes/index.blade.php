<body class="">
  <div class="wrapper ">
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
                  <i class="fa fa-chalkboard-teacher mr-2"></i>Demo Classes Management
                </h4>
                <p class="text-muted small mb-0">Create and oversee coach demo classes, timings, and schedules</p>
              </div>
              <div class="card-body">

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

                <div class="row">
                  <!-- Left Side: Table -->
                  <div class="col-md-8">
                    <div class="table-responsive">
                      <table class="table unified-table table-hover">
                        <thead>
                          <tr>
                            <th style="width: 50px;">S.No</th>
                            <th>Demo Class Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th style="width: 120px; text-align: center;">Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($classes as $key => $class)
                          @php $locked = $class->isLocked(); @endphp
                          <tr>
                            <td>{{ ++$key }}</td>
                            <td><strong class="text-dark">{{ $class->class_name }}</strong></td>
                            <td>{{ $class->class_date }}</td>
                            <td>{{ $class->class_time }}</td>
                            <td style="text-align: center;">
                              @if(!$locked)
                                <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                                  <button type="button" class="btn btn-action action-edit editClassBtn" data-id="{{ $class->id }}" title="Edit Demo Class">
                                    <i class="fa fa-edit"></i>
                                  </button>
                                  
                                  <form action="{{ route('class.destroy', $class->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-action action-delete" title="Delete Demo Class" onclick="return confirm('Are you sure?')">
                                      <i class="fa fa-trash"></i>
                                    </button>
                                  </form>
                                </div>
                              @else
                                <span class="badge badge-inactive">Completed</span>
                              @endif
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- Right Side: Create Batch Form -->
                  <div class="col-md-4">
                    <div class="card filter-container" style="border: 1px solid var(--theme-border-color, #e2e8f0);">
                      <div class="card-header bg-transparent border-0 px-0 pt-0">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                          <i class="fa fa-plus-circle text-success mr-1"></i> Add Demo Class
                        </h5>
                      </div>
                      <div class="card-body px-0 pb-0">
                     <form action="{{ route('class.store') }}" method="POST">
                          @csrf
                        
                          <div class="mb-3">
                            <label for="class_name" class="font-weight-bold small">Demo Class Name <span class="text-danger">*</span></label>
                            <input type="text" name="class_name" id="class_name" class="form-control" placeholder="e.g. Demo Class - Tactics" required>
                          </div>
                        
                          <div class="mb-3">
                            <label for="class_date" class="font-weight-bold small">Demo Class Date <span class="text-danger">*</span></label>
                            <input type="date" name="class_date" id="class_date" class="form-control" required>
                          </div>
                        
                          <div class="mb-3">
                            <label for="class_time" class="font-weight-bold small">Demo Class Time <span class="text-danger">*</span></label>
                            <input type="time" name="class_time" id="class_time" class="form-control" required>
                          </div>
                        
                          <button type="submit" class="btn btn-unified-add w-100">
                            <i class="fa fa-plus-circle mr-1"></i> Save Demo Class
                          </button>
                        </form>

                      </div>
                    </div>
                  </div>
                </div> <!-- /row -->

              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Class Modal -->
      <div class="modal fade" id="editClassModal" tabindex="-1" aria-labelledby="editClassModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title font-weight-bold text-dark" id="editClassModalLabel">Edit Demo Class</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editClassForm" method="POST">
              @csrf
              <div class="modal-body">
                <div class="mb-3">
                  <label for="edit_class_name" class="font-weight-bold small">Demo Class Name <span class="text-danger">*</span></label>
                  <input type="text" name="class_name" id="edit_class_name" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label for="edit_class_date" class="font-weight-bold small">Demo Class Date <span class="text-danger">*</span></label>
                  <input type="date" name="class_date" id="edit_class_date" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label for="edit_class_time" class="font-weight-bold small">Demo Class Time <span class="text-danger">*</span></label>
                  <input type="time" name="class_time" id="edit_class_time" class="form-control" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary mr-2" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">
                  <i class="fa fa-save mr-1"></i> Update Demo Class
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function() {
      // Use event delegation for better reliability
      $(document).on('click', '.editClassBtn', function() {
        var id = $(this).data('id');
        
        // Use Laravel's route helper with a placeholder for the ID
        var editUrl = "{{ route('class.edit', ['id' => ':id']) }}";
        var updateUrl = "{{ route('class.update', ['id' => ':id']) }}";
        
        editUrl = editUrl.replace(':id', id);
        updateUrl = updateUrl.replace(':id', id);
        
        $.ajax({
          url: editUrl,
          method: 'GET',
          success: function(data) {
            $('#edit_class_name').val(data.class_name);
            $('#edit_class_date').val(data.class_date);
            $('#edit_class_time').val(data.class_time);
            $('#editClassForm').attr('action', updateUrl);
            
            // Show modal using vanilla BS5 method for better compatibility
            var editModalElement = document.getElementById('editClassModal');
            var editModal = bootstrap.Modal.getOrCreateInstance(editModalElement);
            editModal.show();
          },
          error: function(xhr) {
            console.error("Error fetching class data:", xhr);
            alert("Failed to fetch class data. Route: " + editUrl);
          }
        });
      });
    });
  </script>
</body>
