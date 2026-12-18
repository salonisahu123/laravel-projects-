<body class="">
  <div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      @php
        $isAdmin = Auth::user()->user_type == 'admin';
        $permission = Auth::user()->staffDetail?->role?->permission;
      @endphp
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-1">
                    <i class="fa fa-envelope-open-text mr-2"></i>Student Enquiries
                  </h4>
                  <p class="text-muted small mb-0">View and manage prospective student enquiries and contact submissions</p>
                </div>
              </div>

              <div class="card-body">
                @if(session('success'))
                  <div class="alert alert-success shadow-sm">
                    {{ session('success') }}
                  </div>
                @endif

                <!-- Search Filter Box -->
                <div class="filter-container mb-4">
                  <div class="row align-items-center">
                    <div class="col-md-5">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text bg-white border-right-0" style="border-radius: 8px 0 0 8px;">
                            <i class="fa fa-search text-muted"></i>
                          </span>
                        </div>
                        <input type="text"
                               class="form-control border-left-0"
                               id="searchInput"
                               placeholder="Search by name, email, city, phone..."
                               style="border-radius: 0 8px 8px 0; height: 38px;">
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Enquiries Table -->
                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle" id="enquiryTable">
                    <thead>
                      <tr>
                        <th style="width: 50px;">#</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Phone No</th>
                        <th>Message</th>
                        @if($isAdmin || $permission?->enquiry_delete == 1)
                          <th style="width: 80px; text-align: center;">Action</th>
                        @endif
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($enquiries as $key => $student)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td><strong>{{ $student->name }}</strong></td>
                          <td>{{ $student->father_name ?? '—' }}</td>
                          <td>
                            <a href="mailto:{{ $student->email }}" class="text-primary text-decoration-none">
                              {{ $student->email }}
                            </a>
                          </td>
                          <td>
                            <span class="badge badge-info">
                              {{ $student->city ?? '—' }}
                            </span>
                          </td>
                          <td>{{ $student->phone_no ?? '—' }}</td>
                          <td style="max-width: 250px;">
                            <span title="{{ $student->message }}">{{ Str::limit($student->message, 45) }}</span>
                          </td>
                          @if($isAdmin || $permission?->enquiry_delete == 1)
                            <td style="text-align: center;">
                              <form action="{{ route('studentsEnquiry.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action action-delete" onclick="return confirm('Are you sure you want to delete this enquiry?')" title="Delete Enquiry">
                                  <i class="fa fa-trash"></i>
                                </button>
                              </form>
                            </td>
                          @endif
                        </tr>
                      @empty
                        <tr>
                          <td colspan="{{ ($isAdmin || $permission?->enquiry_delete == 1) ? 8 : 7 }}" class="text-center text-muted py-4">
                            No student enquiries found.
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

      <script>
        document.getElementById('searchInput')?.addEventListener('keyup', function () {
          let value = this.value.toLowerCase();
          document.querySelectorAll('#enquiryTable tbody tr').forEach(function(row) {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
          });
        });
      </script>

      <x-admin-footer />
    </div>
  </div>
</body>
