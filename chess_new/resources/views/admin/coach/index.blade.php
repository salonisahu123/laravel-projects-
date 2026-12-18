<body class="">
  <div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      @php
        $isAdmin = Auth::user()->user_type == 'admin';
        $permission = Auth::user()->staffDetail?->role?->permission;
        
        $totalCoaches = $coaches->count();
        $activeCoaches = $coaches->where('is_active', 1)->count();
        $inactiveCoaches = $coaches->where('is_active', 0)->count();
        $approvedCoaches = $coaches->where('status', 'Approved')->count();
      @endphp
      <!-- End Navbar -->

      <!-- DataTables Bootstrap 4 / 5 -->
      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

      <div class="content">
        
        <!-- KPI Stat Metric Cards -->
        <div class="row">
          <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-3">
            <div class="stat-card">
              <div>
                <div class="stat-title">Total Coaches</div>
                <div class="stat-value">{{ $totalCoaches }}</div>
              </div>
              <div class="stat-icon blue">
                <i class="fa fa-chalkboard-user"></i>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-3">
            <div class="stat-card">
              <div>
                <div class="stat-title">Active Coaches</div>
                <div class="stat-value text-success">{{ $activeCoaches }}</div>
              </div>
              <div class="stat-icon green">
                <i class="fa fa-check-circle"></i>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-3">
            <div class="stat-card">
              <div>
                <div class="stat-title">On Hold / Inactive</div>
                <div class="stat-value text-warning">{{ $inactiveCoaches }}</div>
              </div>
              <div class="stat-icon orange">
                <i class="fa fa-pause-circle"></i>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-3">
            <div class="stat-card">
              <div>
                <div class="stat-title">Approved Coaches</div>
                <div class="stat-value text-primary">{{ $approvedCoaches }}</div>
              </div>
              <div class="stat-icon purple">
                <i class="fa fa-id-badge"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            
            <div class="main-card">
              
              <!-- Card Header -->
              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom">
                <div>
                  <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                    👨‍🏫 Coaches Management
                  </h4>
                  <p class="card-category text-muted mb-0" style="font-size: 0.85rem;">
                    Register, Manage Coach Profiles, Monitor Status & Assign Batches
                  </p>
                </div>
                <div class="mt-2 mt-sm-0">
                  @if($isAdmin || $permission?->coach_add == 1)
                    <a href="{{ route('coach.create') }}" class="btn btn-success btn-unified-add">
                      <i class="fa fa-plus mr-1"></i> Add Coach
                    </a>
                  @endif 
                </div>
              </div>

              <!-- Card Body -->
              <div class="card-body p-4">
                
                @if(session('success'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                @endif

                <!-- Unified Filter Container -->
                <div class="filter-container">
                  <div class="row">
                    <div class="col-lg-5 col-md-6 col-12 mb-3 mb-lg-0">
                      <label for="statusFilter" class="filter-label">
                        <i class="fa fa-filter mr-1 text-primary"></i> Approval Status Filter
                      </label>
                      <select id="statusFilter" class="form-control filter-control">
                        <option value="">All Statuses</option>
                        <option value="Approved">Approved</option>
                        <option value="Pending">Pending</option>
                        <option value="Disapproved">Disapproved</option>
                      </select>
                    </div>

                    <div class="col-lg-5 col-md-6 col-12 mb-3 mb-lg-0">
                      <label for="activeFilter" class="filter-label">
                        <i class="fa fa-toggle-on mr-1 text-success"></i> Active Status Filter
                      </label>
                      <select id="activeFilter" class="form-control filter-control">
                        <option value="">All (Active & Inactive)</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                      </select>
                    </div>

                    <div class="col-lg-2 col-12 mb-3 mb-lg-0">
                      <div class="form-group mb-0">
                        <label class="filter-label d-none d-lg-block" style="visibility: hidden;">&nbsp;</label>
                        <button type="button" id="resetCoachFiltersBtn" class="btn btn-secondary btn-reset-filter w-100">
                          <i class="fa fa-rotate-right mr-1"></i> Reset
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Unified Table -->
                <div class="table-responsive">
                  <table id="coachesDataTable" class="table unified-table align-middle">
                    <thead>
                      <tr>
                        <th style="width: 50px;">S.No</th>
                        <th>Coach Name</th>
                        <th>City & Country</th>
                        <th>Experience</th>
                        <th>Charges</th>
                        <th>Coordinator</th>
                        <th>Approval Status</th>
                        <th>Active Status</th>
                        <th class="text-center" style="width: 140px;">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @if($isAdmin || $permission?->coach_view == 1 || $permission?->coach_view_all)
                        @foreach($coaches as $key => $coach)
                          <tr id="coach-{{ $coach->id }}">
                            <td class="font-weight-bold text-muted">{{ ++$key }}</td>
                            <td>
                              <div>
                                <span class="font-weight-bold text-dark d-block" style="font-size: 0.9rem;">
                                  {{ $coach->full_name }}
                                </span>
                                <small class="text-muted">{{ $coach->phone ?? '' }}</small>
                              </div>
                            </td>
                            <td>
                              <i class="fa fa-location-dot mr-1 text-muted small"></i>
                              {{ $coach->city_country ?: 'N/A' }}
                            </td>
                            <td>
                              <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
                                {{ $coach->experience }} yrs
                              </span>
                            </td>
                            <td>
                              <span class="font-weight-bold text-dark">
                                ₹{{ number_format($coach->charges) }}
                              </span>
                            </td>
                            <td>
                              @if($coach->coach_coordinator_name)
                                <div style="font-size: 0.85rem;">
                                  <span class="font-weight-bold">{{ $coach->coach_coordinator_name }}</span><br>
                                  <small class="text-muted">{{ $coach->coach_coordinator_phone }}</small>
                                </div>
                              @else
                                <span class="text-muted small">Not Assigned</span>
                              @endif
                            </td>
                            <td>
                              @if($isAdmin || $permission?->coach_change_status == 1)
                                <select class="form-select table-status-select status-dropdown" data-id="{{ $coach->id }}">
                                  <option value="Pending" {{ $coach->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                  <option value="Approved" {{ $coach->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                                  <option value="Disapproved" {{ $coach->status == 'Disapproved' ? 'selected' : '' }}>Disapproved</option>
                                </select>
                              @else
                                <span class="badge-status-{{ strtolower($coach->status) }}">
                                  {{ $coach->status }}
                                </span>
                              @endif
                            </td>
                            <td>
                              @if($isAdmin || $permission?->coach_change_status == 1)
                                <button 
                                  type="button"
                                  class="btn-toggle-active toggle-active-btn {{ $coach->is_active ? 'active' : 'inactive' }}"
                                  data-id="{{ $coach->id }}"
                                  title="Click to toggle status">
                                  <i class="fa {{ $coach->is_active ? 'fa-check' : 'fa-times' }}"></i>
                                  <span>{{ $coach->is_active ? 'Active' : 'Inactive' }}</span>
                                </button>
                              @else
                                <span class="btn-toggle-active {{ $coach->is_active ? 'active' : 'inactive' }}">
                                  {{ $coach->is_active ? 'Active' : 'Inactive' }}
                                </span>
                              @endif
                            </td>
                            <td class="text-center">
                              <div class="action-buttons-wrapper">
                                <a href="{{ route('coach.show', $coach->id) }}" class="btn-action btn-action-view" title="View Coach Profile">
                                  <i class="fa fa-eye"></i>
                                </a>

                                @if($isAdmin || $permission?->coach_edit == 1)
                                  <a href="{{ route('coach.edit', $coach->id) }}" class="btn-action btn-action-edit" title="Edit Coach Details">
                                    <i class="fa fa-pencil"></i>
                                  </a>
                                @endif

                                @if($isAdmin || $permission?->batch_assign == 1)
                                  <button type="button" class="btn-action btn-action-batch open-assign-modal-btn" data-id="{{ $coach->id }}" title="Assign Batches">
                                    <i class="fa fa-layer-group"></i>
                                  </button>
                                @endif

                                @if($isAdmin || $permission?->coach_delete == 1)
                                  <form action="{{ route('coach.destroy', $coach->id) }}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Are you sure you want to delete this coach?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-delete" title="Delete Coach">
                                      <i class="fa fa-trash"></i>
                                    </button>
                                  </form>
                                @endif
                              </div>
                            </td>
                          </tr>
                        @endforeach
                      @endif
                    </tbody>
                  </table>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Assign Batch Modal -->
      <div class="modal fade" id="assignBatchModal" tabindex="-1" aria-labelledby="assignBatchLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <form id="assignBatchForm" class="w-100">
            @csrf
            <input type="hidden" name="coach_id" id="coach_id">

            <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
              <div class="modal-header bg-light py-3">
                <h5 class="modal-title font-weight-bold text-dark" id="assignBatchLabel">
                  <i class="fa fa-layer-group text-primary mr-2"></i> Assign Batches
                </h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4">
                <div id="batchContainer">
                  <div class="mb-3">
                    <label class="filter-label">Select Batch</label>
                    <select name="batch_ids[]" class="form-control filter-control">
                      <option value="">-- Choose Batch --</option>
                      @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addBatchBtn">
                  <i class="fa fa-plus mr-1"></i> Add Another Batch
                </button>
              </div>
              <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success btn-sm font-weight-bold px-3">Save Assignment</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>

  <!-- DataTables JS (uses jQuery & Bootstrap already loaded by x-admin-footer) -->
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

  <script>
    $(document).ready(function() {
      // Initialize DataTable with clean styling
      let table = $('#coachesDataTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "stateSave": true,
        "order": [[0, "asc"]],
        "language": {
          "search": "",
          "searchPlaceholder": "Search coaches...",
          "lengthMenu": "Show _MENU_ entries",
          "info": "Showing _START_ to _END_ of _TOTAL_ coaches",
          "paginate": {
            "previous": "<i class='fa fa-chevron-left'></i>",
            "next": "<i class='fa fa-chevron-right'></i>"
          }
        }
      });

      // Filter by Approval Status
      $('#statusFilter').on('change', function() {
        let val = $(this).val();
        table.column(6).search(val ? val : '', true, false).draw();
      });

      // Filter by Active Status
      $('#activeFilter').on('change', function() {
        let val = $(this).val();
        table.column(7).search(val ? val : '', true, false).draw();
      });

      // Reset Filters
      $('#resetCoachFiltersBtn').on('click', function() {
        $('#statusFilter').val('');
        $('#activeFilter').val('');
        table.search('').columns().search('').draw();
      });

      // Add Batch selector row in Modal
      $('#addBatchBtn').on('click', function() {
        const container = $('#batchContainer');
        const selectRow = container.children().first().clone();
        selectRow.find('select').val('');
        container.append(selectRow);
      });

      // Open Modal manually from button
      $(document).on('click', '.open-assign-modal-btn', function() {
        let coachId = $(this).data('id');
        $('#coach_id').val(coachId);
        $('#assignBatchModal').modal('show');
      });

      // Toggle Active AJAX
      $(document).on('click', '.toggle-active-btn', function() {
        let button = $(this);
        let id = button.data('id');

        $.ajax({
          url: "/admin/coaches/" + id + "/toggle-active",
          type: "POST",
          data: {
            _token: "{{ csrf_token() }}"
          },
          success: function(res) {
            if(res.success) {
              if(res.is_active == 1) {
                button.removeClass('inactive').addClass('active')
                  .html('<i class="fa fa-check"></i> <span>Active</span>');
              } else {
                button.removeClass('active').addClass('inactive')
                  .html('<i class="fa fa-times"></i> <span>Inactive</span>');
              }
            }
          },
          error: function() {
            alert('Unable to toggle status. Please try again.');
          }
        });
      });

      // Status Dropdown Change
      $(document).on('change', '.status-dropdown', function() {
        let id = $(this).data('id');
        let status = $(this).val();

        if (status === 'Approved') {
          $('#coach_id').val(id);
          $('#assignBatchModal').modal('show');
        } else {
          updateCoachStatus(id, status, []);
        }
      });

      function updateCoachStatus(id, status, batch_ids) {
        $.ajax({
          url: "{{ url('/admin/coaches') }}/" + id + "/status",
          type: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            status: status,
            batch_ids: batch_ids
          },
          success: function(response) {
            alert(response.message || 'Coach status updated successfully.');
            location.reload();
          },
          error: function() {
            alert('Something went wrong while updating status.');
          }
        });
      }

      // Assign Batch Form Submit
      $('#assignBatchForm').on('submit', function(e) {
        e.preventDefault();
        const coach_id = $('#coach_id').val();
        let batch_ids = [];

        $('#batchContainer select[name="batch_ids[]"]').each(function() {
          let val = $(this).val();
          if(val) batch_ids.push(val);
        });

        if(batch_ids.length === 0) {
          alert('Please select at least one batch.');
          return;
        }

        updateCoachStatus(coach_id, 'Approved', batch_ids);
        $('#assignBatchModal').modal('hide');
      });
    });
  </script>
</body>
