<style>
.togglePassword {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  font-size: 16px;
  color: #64748b;
  z-index: 10;
}
.togglePassword:hover {
  color: #1e293b;
}
</style>
<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-10 mx-auto">
            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-0"><i class="fa fa-user-edit mr-2"></i>Edit Coach</h4>
                  <p class="text-muted small mb-0">Update profile, contact, batches, and credentials for {{ $coach->full_name }}</p>
                </div>
                <a href="{{ route('coach.index') }}" class="btn btn-secondary btn-sm">
                  <i class="fa fa-arrow-left mr-1"></i> Back
                </a>
              </div>

              <div class="card-body">
                @if (session('success'))
                  <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('coach.update', $coach->id) }}" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="removed_batches" id="removed_batches">

                  <!-- BASIC INFO -->
                  <div class="filter-container mb-4">
                    <h6 class="font-weight-bold text-dark mb-3">
                      <i class="fa fa-user text-primary mr-1"></i> Basic Information
                    </h6>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="font-weight-bold small">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $coach->full_name) }}" required>
                        @error('full_name')
                          <span class="text-danger small">{{ $message }}</span>
                        @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="font-weight-bold small">Date of Joining</label>
                        <input type="date" name="date_of_joining" class="form-control" value="{{ old('date_of_joining', $coach->date_of_joining) }}">
                        @error('date_of_joining')
                          <span class="text-danger small">{{ $message }}</span>
                        @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="font-weight-bold small">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $coach->email) }}" required>
                        @error('email')
                          <span class="text-danger small">{{ $message }}</span>
                        @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="font-weight-bold small">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $coach->phone) }}">
                        @error('phone')
                          <span class="text-danger small">{{ $message }}</span>
                        @enderror
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Experience (Years)</label>
                        <input type="number" name="experience" class="form-control" value="{{ old('experience', $coach->experience) }}">
                        @error('experience')
                          <span class="text-danger small">{{ $message }}</span>
                        @enderror
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Charges (₹)</label>
                        <input type="number" name="charges" class="form-control" value="{{ old('charges', $coach->charges) }}">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Rating</label>
                        <input type="number" step="0.1" name="rating" class="form-control" value="{{ old('rating', $coach->rating) }}">
                      </div>
                    </div>
                  </div>

                  <!-- PROFESSIONAL -->
                  <div class="filter-container mb-4">
                    <h6 class="font-weight-bold text-dark mb-3">
                      <i class="fa fa-graduation-cap text-primary mr-1"></i> Professional Details
                    </h6>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="font-weight-bold small">City / Country</label>
                        <input type="text" name="city_country" class="form-control" value="{{ old('city_country', $coach->city_country) }}">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="font-weight-bold small">Qualification</label>
                        <input type="text" name="qualification" class="form-control" value="{{ old('qualification', $coach->qualification) }}">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">FIDE ID</label>
                        <input type="text" name="fide_id" class="form-control" value="{{ old('fide_id', $coach->fide_id) }}">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Coordinator Name</label>
                        <input type="text" name="coach_coordinator_name" class="form-control" value="{{ old('coach_coordinator_name', $coach->coach_coordinator_name) }}">
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Coordinator Phone</label>
                        <input type="text" name="coach_coordinator_phone" class="form-control" value="{{ old('coach_coordinator_phone', $coach->coach_coordinator_phone) }}">
                      </div>

                      <div class="col-md-12 mb-2">
                        <label class="font-weight-bold small">Mutual Condition</label>
                        <textarea name="mutual_condition" rows="3" class="form-control">{{ old('mutual_condition', $coach->mutual_condition) }}</textarea>
                      </div>
                    </div>
                  </div>

                  <!-- AVAILABILITY -->
                  <div class="filter-container mb-4">
                    <h6 class="font-weight-bold text-dark mb-3">
                      <i class="fa fa-clock text-primary mr-1"></i> Coach Availability
                    </h6>
                    @forelse($coach->availabilities as $availability)
                      <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <strong class="text-dark">{{ $availability->day }}</strong>
                        <span class="badge badge-info">
                          {{ \Carbon\Carbon::parse($availability->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($availability->end_time)->format('h:i A') }}
                        </span>
                      </div>
                    @empty
                      <p class="text-muted small mb-0">No weekly availability schedule added yet.</p>
                    @endforelse
                  </div>

                  <!-- BATCH -->
                  <div class="filter-container mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <h6 class="font-weight-bold text-dark mb-0">
                        <i class="fa fa-users text-primary mr-1"></i> Assign Batches
                      </h6>
                      <button type="button" id="addRow" class="btn btn-unified-add btn-sm">
                        <i class="fa fa-plus mr-1"></i> Add Batch
                      </button>
                    </div>

                    <div class="table-responsive">
                      <table class="table unified-table table-hover align-middle mb-0" id="batchTable">
                        <thead>
                          <tr>
                            <th>Select Batch</th>
                            <th style="width: 100px; text-align: center;">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @if($coach->batches && $coach->batches->count() > 0)
                            @foreach($coach->batches as $assignedBatch)
                              <tr data-batch-id="{{ $assignedBatch->id }}">
                                <td>
                                  <select name="batches[]" class="form-control">
                                    <option value="">-- Select Batch --</option>
                                    @foreach($batches as $batch)
                                      <option value="{{ $batch->id }}" {{ $batch->id == $assignedBatch->id ? 'selected' : '' }}>
                                        {{ $batch->batch_name }}
                                      </option>
                                    @endforeach
                                  </select>
                                </td>
                                <td style="text-align: center;">
                                  <button type="button" class="btn btn-action action-delete removeRow" title="Remove Batch">
                                    <i class="fa fa-trash"></i>
                                  </button>
                                </td>
                              </tr>
                            @endforeach
                          @else
                            <tr>
                              <td>
                                <select name="batches[]" class="form-control">
                                  <option value="">-- Select Batch --</option>
                                  @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}">{{ $batch->batch_name }}</option>
                                  @endforeach
                                </select>
                              </td>
                              <td style="text-align: center;">
                                <button type="button" class="btn btn-action action-delete removeRow" title="Remove Batch">
                                  <i class="fa fa-trash"></i>
                                </button>
                              </td>
                            </tr>
                          @endif
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- SECURITY -->
                  <div class="filter-container mb-4">
                    <h6 class="font-weight-bold text-dark mb-3">
                      <i class="fa fa-lock text-primary mr-1"></i> Security Credentials
                    </h6>
                    <div class="row">
                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Current Password</label>
                        <input type="text" class="form-control" value="{{ $coach->current_password }}" readonly>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">New Password</label>
                        <div class="position-relative">
                          <input type="password" name="password" id="password" class="form-control pe-5" placeholder="Leave blank to keep current">
                          <span class="togglePassword" data-target="password">
                            <i class="fa fa-eye"></i>
                          </span>
                        </div>
                      </div>

                      <div class="col-md-4 mb-3">
                        <label class="font-weight-bold small">Confirm Password</label>
                        <div class="position-relative">
                          <input type="password" name="password_confirmation" id="password_confirmation" class="form-control pe-5" placeholder="Confirm new password">
                          <span class="togglePassword" data-target="password_confirmation">
                            <i class="fa fa-eye"></i>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- CV -->
                  <div class="filter-container mb-4">
                    <h6 class="font-weight-bold text-dark mb-3">
                      <i class="fa fa-file-pdf text-primary mr-1"></i> Documents & CV
                    </h6>
                    @if($coach->cv)
                      <div class="mb-2">
                        <a href="{{ asset($coach->cv) }}" target="_blank" class="text-primary font-weight-bold text-decoration-none">
                          <i class="fa fa-external-link-alt mr-1"></i> View Current Uploaded CV
                        </a>
                      </div>
                    @endif
                    <input type="file" name="cv" class="form-control" accept=".pdf" style="height: auto; padding: 6px;">
                    <small class="text-muted d-block mt-1">PDF format only, maximum 2MB</small>
                    @error('cv')
                      <span class="text-danger small">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- SUBMIT -->
                  <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-apply-filter px-4 py-2">
                      <i class="fa fa-check mr-1"></i> Update Coach
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

      <script>
        let assignedBatches = @json($coach->batches->pluck('id'));

        document.addEventListener("DOMContentLoaded", function () {
          const addRowBtn = document.getElementById("addRow");
          const batchTableBody = document.querySelector("#batchTable tbody");
          let removedBatches = [];

          function getSelectedValues() {
            let values = [];
            document.querySelectorAll('select[name="batches[]"]').forEach(select => {
              if (select.value) values.push(select.value);
            });
            return values;
          }

          function updateDropdowns() {
            let selectedValues = getSelectedValues();
            document.querySelectorAll('select[name="batches[]"]').forEach(select => {
              let currentValue = select.value;
              Array.from(select.options).forEach(option => {
                if (option.value === "") return;
                let isSelectedElsewhere = selectedValues.includes(option.value) && option.value !== currentValue;
                option.style.display = isSelectedElsewhere ? "none" : "block";
              });
            });
          }

          if (addRowBtn && batchTableBody) {
            addRowBtn.addEventListener("click", function () {
              const newRow = document.createElement("tr");
              newRow.innerHTML = `
                <td>
                  <select name="batches[]" class="form-control">
                    <option value="">-- Select Batch --</option>
                    @foreach($batches as $batch)
                      <option value="{{ $batch->id }}">{{ $batch->batch_name }}</option>
                    @endforeach
                  </select>
                </td>
                <td style="text-align: center;">
                  <button type="button" class="btn btn-action action-delete removeRow" title="Remove Batch">
                    <i class="fa fa-trash"></i>
                  </button>
                </td>
              `;
              batchTableBody.appendChild(newRow);
              updateDropdowns();
            });

            batchTableBody.addEventListener("change", function (e) {
              if (e.target.name === "batches[]") {
                updateDropdowns();
              }
            });

            batchTableBody.addEventListener("click", function (e) {
              const removeBtn = e.target.closest(".removeRow");
              if (removeBtn) {
                let row = removeBtn.closest("tr");
                let batchId = row.getAttribute("data-batch-id");
                if (batchId) {
                  if (!removedBatches.includes(batchId)) {
                    removedBatches.push(batchId);
                  }
                  document.getElementById("removed_batches").value = removedBatches.join(",");
                }
                row.remove();
                updateDropdowns();
              }
            });

            updateDropdowns();
          }
        });

        document.querySelectorAll(".togglePassword").forEach(button => {
          button.addEventListener("click", function () {
            const input = document.getElementById(this.dataset.target);
            if (!input) return;
            const icon = this.querySelector("i");
            if (input.type === "password") {
              input.type = "text";
              if (icon) {
                icon.className = "fa fa-eye-slash";
              }
            } else {
              input.type = "password";
              if (icon) {
                icon.className = "fa fa-eye";
              }
            }
          });
        });
      </script>

      <x-admin-footer />
    </div>
  </div>
</body>