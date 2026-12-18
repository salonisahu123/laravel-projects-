<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-9 mx-auto">
            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-0"><i class="fa fa-money-bill-wave mr-2 text-success"></i>Add Student Fees (Automated)</h4>
                  <p class="text-muted small mb-0">
                    Just select Student, enter Monthly Fee &amp; Payment Status — Serial No, Batch, Cycle Dates &amp; Advance Balance are auto-managed!
                  </p>
                </div>
                <a href="{{ route('fees.index') }}" class="btn btn-secondary btn-sm">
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

                <form method="POST" action="{{ route('fees.store') }}">
                  @csrf

                  <div class="row">
                    <!-- 1. Select Student -->
                    <div class="col-md-6 mb-3">
                      <div class="form-group mb-0">
                        <label for="student_id" class="font-weight-bold small">1. Select Student <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-control" required>
                          <option value="">-- Select Student --</option>
                          @foreach($students as $student)
                            <option 
                              value="{{ $student->id }}"
                              data-batch-id="{{ $student->batch_id }}"
                              data-join-date="{{ $student->date_of_joining ? \Carbon\Carbon::parse($student->date_of_joining)->format('Y-m-d') : date('Y-m-d') }}"
                              {{ old('student_id') == $student->id ? 'selected' : '' }}
                            >
                              {{ $student->name }} ({{ $student->phone_no ?? 'No Phone' }})
                            </option>
                          @endforeach
                        </select>
                        <small class="text-muted">Selecting student auto-fills Batch &amp; Cycle Start Date</small>
                      </div>
                    </div>

                    <!-- 2. Batch Selection (Auto-selected from student, editable) -->
                    <div class="col-md-6 mb-3">
                      <div class="form-group mb-0">
                        <label for="batch_id" class="font-weight-bold small">2. Batch <span class="text-danger">*</span></label>
                        <select name="batch_id" id="batch_id" class="form-control" required>
                          <option value="">-- Auto-Selected or Choose Batch --</option>
                          @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                              {{ $batch->batch_name }}
                            </option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <!-- 3. Monthly Fee -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label for="fee" class="font-weight-bold small">3. Monthly Fee (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="fee" id="fee_input" class="form-control font-weight-bold" placeholder="e.g. 1500" required value="{{ old('fee') }}">
                      </div>
                    </div>

                    <!-- 4. Payment Action / Status -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label for="payment_action" class="font-weight-bold small">4. Initial Payment Status <span class="text-danger">*</span></label>
                        <select name="payment_action" id="payment_action" class="form-control font-weight-bold" required>
                          <option value="mark_pending" {{ old('payment_action', 'mark_pending') == 'mark_pending' ? 'selected' : '' }}>⏳ Pending (Not Paid Yet)</option>
                          <option value="mark_paid" {{ old('payment_action') == 'mark_paid' ? 'selected' : '' }}>✅ Paid Full Monthly Fee</option>
                          <option value="custom_payment" {{ old('payment_action') == 'custom_payment' ? 'selected' : '' }}>💰 Custom / Partial / Advance Paid</option>
                        </select>
                      </div>
                    </div>

                    <!-- 5. Type (Group / Individual) -->
                    <div class="col-md-4 mb-3">
                      <div class="form-group mb-0">
                        <label for="type" class="font-weight-bold small">5. Fee Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" required>
                          <option value="group" {{ old('type', 'group') == 'group' ? 'selected' : '' }}>Group</option>
                          <option value="individual" {{ old('type') == 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                      </div>
                    </div>

                    <!-- Conditional Paid / Advance Amount -->
                    <div class="col-md-6 mb-3" id="paid_amount_wrapper" style="display: none;">
                      <div class="form-group mb-0">
                        <label for="paid_amount" class="font-weight-bold small text-success">Amount Received Now (₹)</label>
                        <input type="number" step="0.01" min="0" name="paid_amount" id="paid_amount_input" class="form-control" placeholder="Enter amount received (if > Fee, extra saves as Advance)" value="{{ old('paid_amount') }}">
                        <div id="create_advance_preview" class="small mt-1"></div>
                      </div>
                    </div>

                    <!-- Optional Payment Note -->
                    <div class="col-md-6 mb-3" id="payment_note_wrapper" style="display: none;">
                      <div class="form-group mb-0">
                        <label for="payment_note" class="font-weight-bold small">Payment Note / Mode (Optional)</label>
                        <input type="text" name="payment_note" class="form-control" placeholder="e.g. Paid via UPI / 2 months advance" value="{{ old('payment_note') }}">
                      </div>
                    </div>
                  </div>

                  <hr>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-weight-bold small text-muted"><i class="fa fa-magic mr-1 text-info"></i>System Auto-Calculated Fields (Editable if needed)</span>
                  </div>

                  <div class="row bg-light p-3 rounded mb-3">
                    <!-- Auto Serial Number -->
                    <div class="col-md-3 mb-2">
                      <label for="serial_no" class="font-weight-bold small">Auto Sl. No.</label>
                      <input type="text" name="serial_no" class="form-control form-control-sm" value="{{ old('serial_no', $autoSerialNo ?? '') }}" placeholder="Auto-generated">
                    </div>

                    <!-- Start Date -->
                    <div class="col-md-3 mb-2">
                      <label for="start_date" class="font-weight-bold small">Cycle Start Date</label>
                      <input type="date" name="start_date" id="start_date_input" class="form-control form-control-sm" value="{{ old('start_date', date('Y-m-d')) }}">
                    </div>

                    <!-- End Date -->
                    <div class="col-md-3 mb-2">
                      <label for="end_date" class="font-weight-bold small">Cycle End Date (+1 Month)</label>
                      <input type="date" name="end_date" id="end_date_input" class="form-control form-control-sm" value="{{ old('end_date', \Carbon\Carbon::now()->addMonth()->format('Y-m-d')) }}">
                    </div>

                    <!-- Due Date -->
                    <div class="col-md-3 mb-2">
                      <label for="due_date" class="font-weight-bold small">Monthly Fee Due Date</label>
                      <input type="date" name="due_date" id="due_date_input" class="form-control form-control-sm" value="{{ old('due_date', \Carbon\Carbon::now()->addDays(5)->format('Y-m-d')) }}">
                    </div>

                    <input type="hidden" name="amount_due" id="amount_due_input" value="{{ old('amount_due', 0) }}">
                  </div>

                  <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-unified-add px-4 py-2">
                      <i class="fa fa-save mr-1"></i> Save Automated Fee Record
                    </button>
                  </div>
                </form>

                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                    const studentSelect = document.getElementById('student_id');
                    const batchSelect = document.getElementById('batch_id');
                    const feeInput = document.getElementById('fee_input');
                    const amountDueInput = document.getElementById('amount_due_input');
                    const startDateInput = document.getElementById('start_date_input');
                    const endDateInput = document.getElementById('end_date_input');
                    const dueDateInput = document.getElementById('due_date_input');
                    const paymentAction = document.getElementById('payment_action');
                    const paidWrapper = document.getElementById('paid_amount_wrapper');
                    const noteWrapper = document.getElementById('payment_note_wrapper');
                    const paidInput = document.getElementById('paid_amount_input');
                    const advancePreview = document.getElementById('create_advance_preview');

                    function recalculateDatesFromStart() {
                      if (!startDateInput.value) return;
                      let start = new Date(startDateInput.value);

                      let end = new Date(start);
                      end.setMonth(end.getMonth() + 1);
                      endDateInput.value = end.toISOString().split('T')[0];

                      let due = new Date(start);
                      due.setDate(due.getDate() + 5);
                      dueDateInput.value = due.toISOString().split('T')[0];
                    }

                    // Auto-select batch & start date when student is picked
                    if (studentSelect) {
                      studentSelect.addEventListener('change', function() {
                        const selectedOpt = this.options[this.selectedIndex];
                        if (!selectedOpt) return;
                        const batchId = selectedOpt.getAttribute('data-batch-id');
                        const joinDate = selectedOpt.getAttribute('data-join-date');

                        if (batchId && batchSelect) {
                          batchSelect.value = batchId;
                        }
                        if (joinDate && startDateInput) {
                          startDateInput.value = joinDate;
                          recalculateDatesFromStart();
                        }
                      });
                    }

                    if (startDateInput) {
                      startDateInput.addEventListener('change', recalculateDatesFromStart);
                    }

                    function updatePaymentUI() {
                      const action = paymentAction.value;
                      const fee = parseFloat(feeInput.value || 0);

                      if (action === 'mark_pending') {
                        paidWrapper.style.display = 'none';
                        noteWrapper.style.display = 'none';
                        amountDueInput.value = fee;
                      } else if (action === 'mark_paid') {
                        paidWrapper.style.display = 'none';
                        noteWrapper.style.display = 'block';
                        paidInput.value = fee;
                        amountDueInput.value = 0;
                      } else {
                        paidWrapper.style.display = 'block';
                        noteWrapper.style.display = 'block';
                        const paid = parseFloat(paidInput.value || 0);
                        if (paid >= fee && fee > 0) {
                          const adv = paid - fee;
                          amountDueInput.value = 0;
                          advancePreview.innerHTML = adv > 0
                            ? '<span class="text-primary font-weight-bold">✅ Current month Paid + ₹' + adv.toFixed(2) + ' saved as Advance for next month!</span>'
                            : '<span class="text-success font-weight-bold">✅ Current month fully Paid!</span>';
                        } else if (paid > 0) {
                          const rem = fee - paid;
                          amountDueInput.value = rem;
                          advancePreview.innerHTML = '<span class="text-warning font-weight-bold">⚠️ Partial payment: ₹' + rem.toFixed(2) + ' will remain Due.</span>';
                        } else {
                          advancePreview.innerHTML = '';
                        }
                      }
                    }

                    if (feeInput) feeInput.addEventListener('input', updatePaymentUI);
                    if (paymentAction) paymentAction.addEventListener('change', updatePaymentUI);
                    if (paidInput) paidInput.addEventListener('input', updatePaymentUI);
                    updatePaymentUI();
                  });
                </script>

              </div>
            </div>
          </div>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>
</body>
