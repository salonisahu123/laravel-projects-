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
              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom" style="gap: 10px;">
                <div>
                  <h4 class="card-title mb-0 font-weight-bold"><i class="fa fa-edit mr-2 text-primary"></i>Edit Student Fee Record</h4>
                  <p class="text-muted small mb-0">Update fee configuration for <strong>{{ $fee->student->name ?? 'Student' }}</strong> &bull; All updates are logged in Activity History</p>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                  <a href="{{ route('fees.show', $fee->id) }}" class="btn btn-info btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fa fa-eye mr-1"></i> View Ledger
                  </a>
                  <a href="{{ route('fees.index') }}" class="btn btn-secondary btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fa fa-arrow-left mr-1"></i> Back to List
                  </a>
                </div>
              </div>

              <div class="card-body p-4">
                @if ($errors->any())
                  <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                <form method="POST" action="{{ route('fees.update', $fee->id) }}">
                  @csrf
                  @method('POST')

                  <div class="row">
                    <!-- 1. Serial Number -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">Sl. No. <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            name="serial_no" 
                            class="form-control" 
                            value="{{ old('serial_no', $fee->serial_no) }}" 
                            required
                        >
                      </div>
                    </div>

                    <!-- 2. Student Selection -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label for="student_id" class="font-weight-bold small">Select Student <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-control" required>
                          <option value="">-- Select Student --</option>
                          @foreach($students as $student)
                            <option 
                                value="{{ $student->id }}" 
                                {{ old('student_id', $fee->student_id) == $student->id ? 'selected' : '' }}
                            >
                                {{ $student->name }} ({{ $student->phone_no }})
                            </option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <!-- 3. Batch Selection -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label for="batch_id" class="font-weight-bold small">Batch <span class="text-danger">*</span></label>
                        <select name="batch_id" class="form-control" required>
                          <option value="">-- Select Batch --</option>
                          @foreach($batches as $batch)
                            <option 
                                value="{{ $batch->id }}" 
                                {{ old('batch_id', $fee->batch_id) == $batch->id ? 'selected' : '' }}
                            >
                                {{ $batch->batch_name }}
                            </option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <!-- 4. Type -->
                    <div class="col-md-3 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">Fee Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" required>
                          <option value="group" {{ old('type', $fee->type) == 'group' ? 'selected' : '' }}>Group</option>
                          <option value="individual" {{ old('type', $fee->type) == 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                      </div>
                    </div>

                    <!-- 5. Monthly Fee -->
                    <div class="col-md-3 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">Monthly Fee (₹) <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            step="0.01"
                            name="fee" 
                            class="form-control font-weight-bold" 
                            value="{{ old('fee', $fee->fee) }}" 
                            required
                        >
                      </div>
                    </div>

                    <!-- 6. Amount Due -->
                    <div class="col-md-3 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small text-danger">Amount Due (₹) <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            step="0.01"
                            name="amount_due" 
                            class="form-control font-weight-bold" 
                            value="{{ old('amount_due', $fee->amount_due) }}" 
                            required
                        >
                      </div>
                    </div>

                    <!-- 7. Paid Amount -->
                    <div class="col-md-3 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small text-success">Paid This Cycle (₹)</label>
                        <input 
                            type="number" 
                            step="0.01"
                            name="paid_amount" 
                            class="form-control font-weight-bold" 
                            value="{{ old('paid_amount', $fee->paid_amount ?? 0) }}"
                        >
                      </div>
                    </div>

                    <!-- 8. Advance Amount -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small text-primary">Advance Credit Balance (₹)</label>
                        <input 
                            type="number" 
                            step="0.01"
                            name="advance_amount" 
                            class="form-control font-weight-bold" 
                            value="{{ old('advance_amount', $fee->advance_amount ?? 0) }}"
                        >
                        <small class="text-muted">Auto-deducted in upcoming monthly cycles</small>
                      </div>
                    </div>

                    <!-- 9. Payment Note -->
                    <div class="col-md-8 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">Payment / Update Note</label>
                        <input 
                            type="text" 
                            name="payment_note" 
                            class="form-control" 
                            value="{{ old('payment_note', $fee->payment_note) }}"
                            placeholder="Reason for update or payment reference"
                        >
                      </div>
                    </div>

                    <!-- 10. Start Date -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">Start Date <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            name="start_date" 
                            class="form-control" 
                            value="{{ old('start_date', $fee->start_date ? \Carbon\Carbon::parse($fee->start_date)->format('Y-m-d') : '') }}" 
                            required
                        >
                      </div>
                    </div>

                    <!-- 11. End Date -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">End Date <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            name="end_date" 
                            class="form-control" 
                            value="{{ old('end_date', $fee->end_date ? \Carbon\Carbon::parse($fee->end_date)->format('Y-m-d') : '') }}" 
                            required
                        >
                      </div>
                    </div>

                    <!-- 12. Due Date -->
                    <div class="col-md-4 mb-4">
                      <div class="form-group mb-0">
                        <label class="font-weight-bold small">Due Date <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            name="due_date" 
                            class="form-control" 
                            value="{{ old('due_date', $fee->due_date ? \Carbon\Carbon::parse($fee->due_date)->format('Y-m-d') : '') }}" 
                            required
                        >
                      </div>
                    </div>
                  </div>

                  <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-apply-filter px-4 py-2 font-weight-bold">
                      <i class="fa fa-check mr-1"></i> Save Changes &amp; Log Activity
                    </button>
                  </div>
                </form>

                <!-- Activity History Section -->
                @if(isset($fee->histories) && $fee->histories->count() > 0)
                  <hr class="my-4">
                  <h5 class="font-weight-bold mb-3"><i class="fa fa-history text-info mr-2"></i>Fee Activity &amp; Payment History</h5>
                  <div class="table-responsive">
                    <table class="table unified-table table-hover align-middle">
                      <thead>
                        <tr>
                          <th>Date &amp; Time</th>
                          <th>Action</th>
                          <th>Paid Amount</th>
                          <th>Due Change</th>
                          <th>Advance Balance</th>
                          <th>Status</th>
                          <th>Updated By</th>
                          <th>Remarks</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($fee->histories as $h)
                          <tr>
                            <td class="small">{{ $h->payment_date ? $h->payment_date->format('d M Y, h:i A') : $h->created_at?->format('d M Y, h:i A') }}</td>
                            <td><span class="badge badge-info">{{ $h->action }}</span></td>
                            <td class="font-weight-bold text-success">
                              {{ (float) $h->amount_paid > 0 ? '₹' . number_format($h->amount_paid, 2) : '—' }}
                            </td>
                            <td class="small">
                              ₹{{ number_format($h->old_due, 2) }} &rarr; <strong>₹{{ number_format($h->new_due, 2) }}</strong>
                            </td>
                            <td class="font-weight-bold text-primary">
                              {{ (float) $h->advance_amount > 0 ? '₹' . number_format($h->advance_amount, 2) : '₹0.00' }}
                            </td>
                            <td><span class="badge badge-secondary">{{ strtoupper($h->status ?? 'UPDATED') }}</span></td>
                            <td class="small">{{ $h->editor->name ?? 'System Automation' }}</td>
                            <td class="small">{{ $h->remarks }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                @endif

              </div>
            </div>
          </div>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>
</body>
