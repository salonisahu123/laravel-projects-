<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      @php
        $isAdmin = Auth::user()->user_type == 'admin';
        $isStudent = Auth::user()->user_type == 'student';
        $permission = Auth::user()->staffDetail?->role?->permission;
        $canEditFee = ($isAdmin || $permission?->fee_edit == 1 || $permission?->fee_add == 1);

        $cStatus = $fee->computed_status;
        $totalPayable = $fee->total_cycle_payable;
        $paidAmount = (float) ($fee->paid_amount ?? 0);
        $remainingDue = (float) $fee->amount_due;
        $advanceAmount = (float) ($fee->advance_amount ?? 0);
        $unpaidMonths = $fee->unpaid_months_count;
        $advMonths = $fee->advance_months_count;

        $today = \Carbon\Carbon::today();
        $dueDateObj = !empty($fee->due_date) ? \Carbon\Carbon::parse($fee->due_date)->startOfDay() : null;
        $endDateObj = !empty($fee->end_date) ? \Carbon\Carbon::parse($fee->end_date)->startOfDay() : null;
        $effectiveNextObj = !empty($fee->effective_next_payable_date)
            ? \Carbon\Carbon::parse($fee->effective_next_payable_date)->startOfDay()
            : ($endDateObj ? $endDateObj->copy()->addDay() : null);

        // Compute chronological running totals (oldest -> newest) for the ledger table so every row clearly shows:
        // Total Fee To Pay | Previously Paid | Paid Now | Total Paid So Far | Remaining Due
        $chronological = isset($studentHistories) ? $studentHistories->sortBy('id')->values() : collect();
        $runningPaidInCycle = 0.0;
        $enrichedById = [];

        foreach ($chronological as $item) {
            // Reset running cycle paid if a new cycle was generated or marked unpaid
            if (str_contains(strtolower($item->action ?? ''), 'marked') && (float) $item->amount_paid <= 0 && (float) $item->new_due > 0) {
                $runningPaidInCycle = 0.0;
            } elseif (str_contains(strtolower($item->action ?? ''), 'renewal')) {
                $runningPaidInCycle = 0.0;
            }

            $paidBeforeThisEntry = $runningPaidInCycle;
            $paidNow = (float) $item->amount_paid;
            $runningPaidInCycle += $paidNow;

            $dueAfter = (float) $item->new_due;
            $advAfter = (float) $item->advance_amount;
            $paidTowardBillSoFar = max(0.0, $runningPaidInCycle - $advAfter);
            $totalBillAtEntry = max((float) $fee->fee, $paidTowardBillSoFar + $dueAfter, (float) $item->old_due + $paidBeforeThisEntry);

            $enrichedById[$item->id] = [
                'total_to_pay'    => $totalBillAtEntry,
                'paid_before'     => $paidBeforeThisEntry,
                'paid_now'        => $paidNow,
                'total_paid_sofar'=> $runningPaidInCycle,
                'remaining_due'   => $dueAfter,
                'advance_balance' => $advAfter,
            ];
        }
      @endphp

      <style>
        .ledger-stat-card {
          background: #ffffff;
          border-radius: 12px;
          padding: 18px 20px;
          border: 1px solid #e2e8f0;
          box-shadow: 0 2px 10px rgba(0,0,0,0.03);
          height: 100%;
          display: flex;
          align-items: center;
          justify-content: space-between;
        }
        .ledger-stat-icon {
          width: 48px;
          height: 48px;
          border-radius: 10px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.25rem;
          flex-shrink: 0;
        }
        .ledger-stat-label {
          font-size: 0.72rem;
          font-weight: 700;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          color: #64748b;
          margin-bottom: 4px;
        }
        .ledger-stat-value {
          font-size: 1.45rem;
          font-weight: 700;
          color: #1e293b;
          line-height: 1.2;
        }
        .info-kv-row {
          display: flex;
          justify-content: space-between;
          padding: 10px 0;
          border-bottom: 1px dashed #e2e8f0;
          font-size: 0.88rem;
        }
        .info-kv-row:last-child {
          border-bottom: none;
        }
        .breakdown-Equation-box {
          background: #f8fafc;
          border: 1px solid #cbd5e1;
          border-radius: 12px;
          padding: 16px 20px;
        }
        .eq-item {
          text-align: center;
          padding: 8px 14px;
          border-radius: 8px;
          background: #ffffff;
          border: 1px solid #e2e8f0;
          min-width: 140px;
        }
        .eq-operator {
          font-size: 1.35rem;
          font-weight: 800;
          color: #64748b;
          padding: 0 8px;
        }
        .badge-soft-danger  { background: #fee2e2; color: #b91c1c; font-weight: 600; padding: 5px 10px; border-radius: 6px; font-size: 12px; }
        .badge-soft-warning { background: #fef3c7; color: #b45309; font-weight: 600; padding: 5px 10px; border-radius: 6px; font-size: 12px; }
        .badge-soft-info    { background: #dbeafe; color: #1d4ed8; font-weight: 600; padding: 5px 10px; border-radius: 6px; font-size: 12px; }
        .badge-soft-success { background: #dcfce7; color: #15803d; font-weight: 600; padding: 5px 10px; border-radius: 6px; font-size: 12px; }
        .badge-soft-purple  { background: #f3e8ff; color: #6b21a8; font-weight: 600; padding: 5px 10px; border-radius: 6px; font-size: 12px; }
        @media print {
          .sidebar, .navbar, .no-print, footer { display: none !important; }
          .main-panel { width: 100% !important; float: none !important; }
          .content { padding: 0 !important; background: #fff !important; }
        }
      </style>

      <div class="content">
        <div class="row">
          <div class="col-md-12">

            <!-- Top Header Card -->
            <div class="card main-card mb-4">
              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom" style="gap: 12px;">
                <div>
                  <h4 class="card-title mb-1 font-weight-bold">
                    <i class="fa fa-file-invoice-dollar text-primary mr-2"></i>Student Fee Statement &amp; Payment Breakdown
                  </h4>
                  <p class="text-muted small mb-0">
                    Invoice Sl. No: <strong>{{ $fee->serial_no }}</strong> &bull;
                    Student: <strong>{{ $fee->student->name ?? '—' }}</strong> &bull;
                    Batch: <span class="badge badge-info">{{ $fee->batch_name ?: ($fee->batch->batch_name ?? 'Unassigned') }}</span>
                  </p>
                </div>

                <div class="d-flex flex-wrap align-items-center no-print" style="gap: 8px;">
                  @unless($isStudent)
                    <a href="{{ route('fees.exportSingleExcel', $fee->id) }}" class="btn btn-success btn-sm font-weight-bold" style="border-radius: 8px;" title="Download Student Fee Passbook in Excel (.xlsx)">
                      <i class="fa fa-file-excel mr-1"></i> Export Excel
                    </a>
                    <button type="button" onclick="printPassbookTableOnly()" class="btn btn-outline-secondary btn-sm font-weight-bold" style="border-radius: 8px;" title="Print Only the Passbook Table">
                      <i class="fa fa-print mr-1"></i> Print Table
                    </button>
                  @endunless
                  @if($canEditFee)
                    <a href="{{ route('fees.edit', $fee->id) }}" class="btn btn-warning btn-sm font-weight-bold" style="border-radius: 8px;">
                      <i class="fa fa-pencil mr-1"></i> Edit Record
                    </a>
                  @endif
                  <a href="{{ $isStudent ? route('fees.studentView') : route('fees.index') }}" class="btn btn-secondary btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fa fa-arrow-left mr-1"></i> Back to Fees List
                  </a>
                </div>
              </div>

              <div class="card-body p-4">
                @if(session('success'))
                  <div class="alert alert-success shadow-sm mb-4">
                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                  </div>
                @endif

                <!-- Visual Formula Box: Total To Pay vs Paid vs Remaining Due -->
                <div class="breakdown-Equation-box mb-4">
                  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                    <div>
                      <span class="text-uppercase font-weight-bold" style="font-size: 11.5px; letter-spacing: 0.5px; color: #334155;">
                        <i class="fa fa-calculator text-primary mr-1"></i> Clear Fee Calculation Summary (Current Cycle: {{ \Carbon\Carbon::parse($fee->start_date)->format('d M Y') }} to {{ \Carbon\Carbon::parse($fee->end_date)->format('d M Y') }})
                      </span>
                    </div>
                    <div>
                      @if($cStatus === 'overdue')
                        <span class="badge-soft-danger">Overdue ({{ $unpaidMonths > 0 ? $unpaidMonths . ' Month(s)' : 'Due' }})</span>
                      @elseif($cStatus === 'due_today')
                        <span class="badge-soft-warning">Due Today</span>
                      @elseif($cStatus === 'advance')
                        <span class="badge-soft-purple">Fully Paid + Advance Credit</span>
                      @elseif($cStatus === 'paid')
                        <span class="badge-soft-success">Fully Paid (No Due)</span>
                      @elseif($cStatus === 'partial')
                        <span class="badge-soft-warning">Partially Paid (Balance Pending)</span>
                      @elseif($cStatus === 'unset')
                        <span class="badge-soft-info">Monthly Fee Not Set</span>
                      @else
                        <span class="badge-soft-warning">Payment Pending</span>
                      @endif
                    </div>
                  </div>

                  <div class="d-flex flex-wrap align-items-center justify-content-around" style="gap: 10px;">
                    <!-- 1. Total Payable -->
                    <div class="eq-item flex-fill">
                      <div class="small text-muted font-weight-bold text-uppercase">1. Total Fee To Pay</div>
                      <div class="h4 font-weight-bold text-dark mb-0 mt-1">₹{{ number_format($totalPayable, 2) }}</div>
                      <small class="text-muted">Monthly Fee: ₹{{ number_format($fee->fee, 2) }}</small>
                    </div>

                    <div class="eq-operator">&minus;</div>

                    <!-- 2. Amount Paid -->
                    <div class="eq-item flex-fill" style="border-color: #bbf7d0; background: #f0fdf4;">
                      <div class="small text-success font-weight-bold text-uppercase">2. Total Amount Paid</div>
                      <div class="h4 font-weight-bold text-success mb-0 mt-1">₹{{ number_format($paidAmount, 2) }}</div>
                      <small class="text-muted">Received in this cycle</small>
                    </div>

                    <div class="eq-operator">=</div>

                    <!-- 3. Remaining Balance Due -->
                    <div class="eq-item flex-fill" style="border-color: {{ $remainingDue > 0 ? '#fecaca' : '#bbf7d0' }}; background: {{ $remainingDue > 0 ? '#fef2f2' : '#f0fdf4' }};">
                      <div class="small {{ $remainingDue > 0 ? 'text-danger' : 'text-success' }} font-weight-bold text-uppercase">
                        3. Remaining Balance Due
                      </div>
                      <div class="h4 font-weight-bold {{ $remainingDue > 0 ? 'text-danger' : 'text-success' }} mb-0 mt-1">
                        ₹{{ number_format($remainingDue, 2) }}
                      </div>
                      <small class="text-muted">
                        {{ $remainingDue > 0 ? 'Still to be paid' : 'All cleared (Nothing due)' }}
                      </small>
                    </div>

                    <!-- 4. Extra Advance Credit -->
                    <div class="eq-item flex-fill" style="border-color: #e9d5ff; background: #faf5ff;">
                      <div class="small font-weight-bold text-uppercase" style="color: #6b21a8;">4. Extra Advance Credit</div>
                      <div class="h4 font-weight-bold mb-0 mt-1" style="color: #6b21a8;">₹{{ number_format($advanceAmount, 2) }}</div>
                      <small class="text-muted">
                        {{ $advMonths > 0 ? "Covers next {$advMonths} month(s)" : 'For upcoming month(s)' }}
                      </small>
                    </div>
                  </div>
                </div>

                <!-- Details & Quick Update Row -->
                <div class="row">
                  <!-- Left Column: Student & Billing Schedule Details -->
                  <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="card border shadow-none h-100" style="border-radius: 12px;">
                      <div class="card-header bg-light py-3 border-bottom">
                        <h6 class="mb-0 font-weight-bold text-dark">
                          <i class="fa fa-user-graduate text-primary mr-2"></i>Student &amp; Billing Schedule Details
                        </h6>
                      </div>
                      <div class="card-body p-3">
                        <div class="info-kv-row">
                          <span class="text-muted">Student Name</span>
                          <strong class="text-dark">{{ $fee->student->name ?? '—' }}</strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Contact Number</span>
                          <strong class="text-dark">{{ $fee->student->phone_no ?? '—' }}</strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Assigned Batch</span>
                          <span class="badge badge-info">{{ $fee->batch_name ?: ($fee->batch->batch_name ?? 'Unassigned') }}</span>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Date of Joining</span>
                          <strong class="text-dark">
                            {{ !empty($fee->student?->date_of_joining) ? \Carbon\Carbon::parse($fee->student->date_of_joining)->format('d M Y') : '—' }}
                          </strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Current Billing Cycle</span>
                          <strong class="text-dark">
                            {{ \Carbon\Carbon::parse($fee->start_date)->format('d M Y') }}
                            &rarr;
                            {{ \Carbon\Carbon::parse($fee->end_date)->format('d M Y') }}
                          </strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Monthly Fee Due Date</span>
                          <strong class="{{ $cStatus === 'overdue' ? 'text-danger' : 'text-dark' }}">
                            {{ \Carbon\Carbon::parse($fee->due_date)->format('d M Y') }}
                          </strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Next Cycle Renewal (12:00 AM Auto)</span>
                          <strong class="text-primary">
                            {{ $fee->next_fee_date ? \Carbon\Carbon::parse($fee->next_fee_date)->format('d M Y') : '—' }}
                          </strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Effective Next Payable Date</span>
                          <strong class="text-success">
                            {{ $effectiveNextObj ? $effectiveNextObj->format('d M Y') : '—' }}
                          </strong>
                        </div>
                        <div class="info-kv-row">
                          <span class="text-muted">Last Payment Submitted</span>
                          <strong class="text-dark">
                            {{ $fee->paid_at ? $fee->paid_at->format('d M Y, h:i A') : 'Not submitted in this cycle' }}
                          </strong>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Right Column: Quick Payment / Status / Advance Update -->
                  <div class="col-lg-6">
                    <div class="card border shadow-none h-100" style="border-radius: 12px;">
                      <div class="card-header bg-light py-3 border-bottom">
                        <h6 class="mb-0 font-weight-bold text-dark">
                          <i class="fa fa-bolt text-success mr-2"></i>Record Payment or Update Status
                        </h6>
                      </div>
                      <div class="card-body p-3">
                        @if($canEditFee)
                          <form action="{{ route('fees.quickPayment', $fee->id) }}" method="POST">
                            @csrf
                            <div class="row">
                              <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Monthly Fee Plan (₹)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="monthly_fee"
                                       id="show_monthly_fee"
                                       class="form-control font-weight-bold"
                                       value="{{ (float) $fee->fee }}"
                                       required>
                              </div>

                              <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Payment Action / Status</label>
                                <select name="payment_mode" id="show_payment_mode" class="form-control font-weight-bold">
                                  <option value="paid">Mark Paid (Clear Remaining Due)</option>
                                  <option value="amount">Enter Custom / Partial / Advance ₹</option>
                                  <option value="pending_1m">Pending (1 Month Due)</option>
                                  <option value="pending_2m">2 Months Unpaid / Overdue</option>
                                  <option value="pending_3m">3 Months Unpaid / Overdue</option>
                                </select>
                              </div>

                              <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Amount Paid Now (₹)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="entered_amount"
                                       id="show_entered_amount"
                                       class="form-control"
                                       placeholder="Enter ₹ received now">
                              </div>

                              <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Payment Date</label>
                                <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}">
                              </div>

                              <div class="col-md-12 mb-3">
                                <label class="font-weight-bold small">Payment Note / Reference (Optional)</label>
                                <input type="text"
                                       name="payment_note"
                                       class="form-control"
                                       value="{{ $fee->payment_note }}"
                                       placeholder="e.g. Paid via UPI / 3 Months Advance">
                              </div>
                            </div>

                            <div id="show_live_preview" class="p-2 mb-3 rounded small font-weight-bold" style="display:none; background:#eff6ff; color:#1d4ed8;"></div>

                            <button type="submit" class="btn btn-success w-100 font-weight-bold py-2" style="border-radius: 8px;">
                              <i class="fa fa-check-circle mr-1"></i> Save Payment &amp; Log Activity
                            </button>
                          </form>
                        @else
                          <div class="text-muted py-4 text-center">
                            You have view-only access to this fee record.
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>

                @unless($isStudent)
                  <!-- Step-by-Step Payment Passbook & Activity History Table -->
                  <hr class="my-4">
                  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                    <div>
                      <h5 class="font-weight-bold mb-0 text-dark">
                        <i class="fa fa-list-ol text-primary mr-2"></i>Step-by-Step Payment Passbook &amp; Activity History
                      </h5>
                      <small class="text-muted">Shows exact Total Fee To Pay, Previously Paid, Amount Paid in each entry, Total Paid So Far, and Remaining Balance Due</small>
                    </div>
                    <div class="d-flex align-items-center no-print" style="gap: 8px;">
                      <span class="badge badge-secondary px-3 py-2">{{ isset($studentHistories) ? $studentHistories->count() : 0 }} Entries</span>
                      <a href="{{ route('fees.exportSingleExcel', $fee->id) }}" class="btn btn-success btn-sm font-weight-bold" style="border-radius: 8px;">
                        <i class="fa fa-file-excel mr-1"></i> Export Passbook Excel
                      </a>
                    </div>
                  </div>

                  <div class="table-responsive" id="passbookTableContainer">
                  <table class="table unified-table table-bordered table-hover align-middle" id="passbookTable">
                    <thead class="bg-light">
                      <tr>
                        <th style="width: 45px;">#</th>
                        <th>Date &amp; Time</th>
                        <th>Event / Status</th>
                        <th class="text-right">Total Fee To Pay</th>
                        <th class="text-right">Previously Paid</th>
                        <th class="text-right" style="background: #f0fdf4;">Amount Paid Now</th>
                        <th class="text-right">Total Paid So Far</th>
                        <th class="text-right" style="background: #fef2f2;">Remaining Balance Due</th>
                        <th class="text-right">Advance Credit</th>
                        <th>Updated By</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($studentHistories ?? [] as $index => $h)
                        @php
                          $calc = $enrichedById[$h->id] ?? [
                              'total_to_pay'     => max((float) $fee->fee, (float) $h->old_due),
                              'paid_before'      => 0.0,
                              'paid_now'         => (float) $h->amount_paid,
                              'total_paid_sofar' => (float) $h->amount_paid,
                              'remaining_due'    => (float) $h->new_due,
                              'advance_balance'  => (float) $h->advance_amount,
                          ];
                        @endphp
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td class="small font-weight-bold text-dark">
                            {{ $h->payment_date ? $h->payment_date->format('d M Y, h:i A') : $h->created_at?->format('d M Y, h:i A') }}
                          </td>
                          <td>
                            <span class="badge badge-info">{{ $h->action }}</span>
                            <span class="badge badge-secondary text-uppercase ml-1">{{ $h->status ?? 'Updated' }}</span>
                            @if(!empty($h->remarks))
                              <div class="small text-muted mt-1" style="font-size: 11px;">{{ $h->remarks }}</div>
                            @endif
                          </td>
                          <td class="text-right font-weight-bold text-dark">
                            ₹{{ number_format($calc['total_to_pay'], 2) }}
                          </td>
                          <td class="text-right text-muted font-weight-bold">
                            ₹{{ number_format($calc['paid_before'], 2) }}
                          </td>
                          <td class="text-right font-weight-bold text-success" style="background: #f0fdf4;">
                            {{ $calc['paid_now'] > 0 ? '+ ₹' . number_format($calc['paid_now'], 2) : '₹0.00' }}
                          </td>
                          <td class="text-right font-weight-bold text-primary">
                            ₹{{ number_format($calc['total_paid_sofar'], 2) }}
                            <div class="small text-muted" style="font-size: 10.5px;">
                              of ₹{{ number_format($calc['total_to_pay'], 2) }}
                            </div>
                          </td>
                          <td class="text-right font-weight-bold {{ $calc['remaining_due'] > 0 ? 'text-danger' : 'text-success' }}" style="background: {{ $calc['remaining_due'] > 0 ? '#fff5f5' : '#f0fdf4' }};">
                            @if($calc['remaining_due'] > 0)
                              ₹{{ number_format($calc['remaining_due'], 2) }}
                              <div class="small text-danger" style="font-size: 10.5px;">Pending Due</div>
                            @else
                              ₹0.00
                              <div class="small text-success" style="font-size: 10.5px;">All Cleared</div>
                            @endif
                          </td>
                          <td class="text-right font-weight-bold" style="color: #6b21a8;">
                            {{ $calc['advance_balance'] > 0 ? '₹' . number_format($calc['advance_balance'], 2) : '₹0.00' }}
                          </td>
                          <td class="small text-muted">
                            {{ $h->editor->name ?? 'System Auto (12:00 AM)' }}
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="10" class="text-center text-muted py-4">No activity history recorded yet.</td>
                        </tr>
                      @endforelse
                    </tbody>
                    @if(isset($studentHistories) && $studentHistories->count() > 0)
                    <tfoot class="bg-light font-weight-bold">
                      <tr>
                        <td colspan="3" class="text-right text-uppercase small">Current Cycle Summary Totals:</td>
                        <td class="text-right text-dark">₹{{ number_format($totalPayable, 2) }}</td>
                        <td class="text-right text-muted">—</td>
                        <td class="text-right text-success">₹{{ number_format($paidAmount, 2) }}</td>
                        <td class="text-right text-primary">₹{{ number_format($paidAmount, 2) }}</td>
                        <td class="text-right {{ $remainingDue > 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($remainingDue, 2) }}</td>
                        <td class="text-right" style="color: #6b21a8;">₹{{ number_format($advanceAmount, 2) }}</td>
                        <td></td>
                      </tr>
                    </tfoot>
                    @endif
                  </table>
                  </div>
                @endunless

              </div>
            </div>

          </div>
        </div>
      </div>

      <script>
        function printPassbookTableOnly() {
          var tableEl = document.getElementById('passbookTable');
          if (!tableEl) {
            window.print();
            return;
          }
          var html = '<!DOCTYPE html><html><head><title>Student Fee Passbook — {{ $fee->student->name ?? "Student" }}</title>' +
              '<style>' +
              'body { font-family: Arial, sans-serif; margin: 18px; color: #1e293b; }' +
              'h3 { margin: 0 0 4px 0; font-size: 16px; }' +
              'p.sub { margin: 0 0 12px 0; font-size: 11.5px; color: #475569; }' +
              'table { width: 100%; border-collapse: collapse; font-size: 11px; }' +
              'th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }' +
              'th { background: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 10px; }' +
              '.text-right { text-align: right; }' +
              'tfoot td { background: #f8fafc; font-weight: bold; }' +
              '@page { size: landscape; margin: 12mm; }' +
              '</style></head><body>' +
              '<h3>Veerangna Chess Academy — Student Fee Passbook</h3>' +
              '<p class="sub">Student: <strong>{{ $fee->student->name ?? "—" }}</strong> &bull; Batch: <strong>{{ $fee->batch_name ?: ($fee->batch->batch_name ?? "Unassigned") }}</strong> &bull; Monthly Fee: <strong>₹{{ number_format($fee->fee, 2) }}</strong> &bull; Cycle: {{ \Carbon\Carbon::parse($fee->start_date)->format("d M Y") }} to {{ \Carbon\Carbon::parse($fee->end_date)->format("d M Y") }}</p>' +
              tableEl.outerHTML +
              '</body></html>';

          var printWin = window.open('', '_blank', 'width=1050,height=700');
          if (printWin) {
            printWin.document.open();
            printWin.document.write(html);
            printWin.document.close();
            printWin.focus();
            setTimeout(function() {
              printWin.print();
            }, 250);
          } else {
            window.print();
          }
        }

        document.addEventListener('DOMContentLoaded', function() {
          const baseInput = document.getElementById('show_monthly_fee');
          const modeSelect = document.getElementById('show_payment_mode');
          const amtInput = document.getElementById('show_entered_amount');
          const preview = document.getElementById('show_live_preview');
          const currentDue = {{ (float) $fee->amount_due }};
          const currentPaid = {{ (float) ($fee->paid_amount ?? 0) }};

          function updateShowPreview() {
            if (!baseInput || !modeSelect || !preview) return;
            const base = parseFloat(baseInput.value) || 0;
            const mode = modeSelect.value;
            const entered = parseFloat(amtInput.value) || 0;
            const effectiveDue = currentDue > 0 ? currentDue : base;

            if (entered > 0) {
              const alreadyPaid = (currentDue <= 0 && currentPaid >= base && base > 0);
              const target = alreadyPaid ? 0 : effectiveDue;
              preview.style.display = 'block';
              if (entered > target) {
                const adv = entered - target;
                const months = base > 0 ? (adv / base).toFixed(1).replace(/\.0$/, '') : 0;
                preview.innerHTML = 'To Pay Now: ₹' + target.toFixed(2) + ' | Paid Now: ₹' + entered.toFixed(2) + ' &rarr; Remaining Due: <strong>₹0.00</strong> + <strong>₹' + adv.toFixed(2) + ' Advance Credit</strong> (' + months + ' Month(s))!';
              } else if (entered < target) {
                const rem = target - entered;
                preview.innerHTML = 'To Pay Now: ₹' + target.toFixed(2) + ' | Paid Now: ₹' + entered.toFixed(2) + ' &rarr; Remaining Balance Due: <strong>₹' + rem.toFixed(2) + '</strong>.';
              } else {
                preview.innerHTML = 'To Pay Now: ₹' + target.toFixed(2) + ' | Paid Now: ₹' + entered.toFixed(2) + ' &rarr; Remaining Due: <strong>₹0.00 (Fully Paid)</strong>.';
              }
              return;
            }

            preview.style.display = 'block';
            if (mode === 'paid') {
              preview.innerHTML = 'Will mark Remaining Due (₹' + effectiveDue.toFixed(2) + ') as Paid &rarr; Remaining Balance Due becomes ₹0.00.';
            } else if (mode === 'pending_1m') {
              preview.innerHTML = 'Will set 1 Month Total To Pay = ₹' + base.toFixed(2) + ' (Paid: ₹0.00, Remaining Due: ₹' + base.toFixed(2) + ')';
            } else if (mode === 'pending_2m') {
              preview.innerHTML = 'Will set 2 Months Total To Pay = ₹' + (base * 2).toFixed(2) + ' (Remaining Due: ₹' + (base * 2).toFixed(2) + ')';
            } else if (mode === 'pending_3m') {
              preview.innerHTML = 'Will set 3 Months Total To Pay = ₹' + (base * 3).toFixed(2) + ' (Remaining Due: ₹' + (base * 3).toFixed(2) + ')';
            } else {
              preview.style.display = 'none';
            }
          }

          if (baseInput) baseInput.addEventListener('input', updateShowPreview);
          if (modeSelect) modeSelect.addEventListener('change', updateShowPreview);
          if (amtInput) amtInput.addEventListener('input', updateShowPreview);
        });
      </script>

      <x-admin-footer />
    </div>
  </div>
</body>
