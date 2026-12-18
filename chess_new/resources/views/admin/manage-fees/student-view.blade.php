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
              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom" style="gap: 10px;">
                <div>
                  <h4 class="card-title mb-1 font-weight-bold">
                    <i class="fa fa-money-bill-wave text-success mr-2"></i>My Fee Schedule &amp; Payment Status
                  </h4>
                  <p class="text-muted small mb-0">Overview of your monthly fee records, billing cycles, due dates, and advance credit</p>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                  <a href="{{ route('fees.exportExcel') }}" class="btn btn-success btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fa fa-file-excel mr-1"></i> Export Excel
                  </a>
                  <button type="button" onclick="printStudentFeeTableOnly()" class="btn btn-outline-secondary btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fa fa-print mr-1"></i> Print Table
                  </button>
                </div>
              </div>

              <div class="card-body p-4">
                @if(session('success'))
                  <div class="alert alert-success">
                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                  </div>
                @endif

                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle" id="studentFeeTable">
                    <thead>
                      <tr>
                        <th style="width: 50px;">S.No</th>
                        <th>Student</th>
                        <th>Batch</th>
                        <th>Monthly Fee</th>
                        <th>Paid / Advance Credit</th>
                        <th>Amount Due</th>
                        <th>Status &amp; Summary</th>
                        <th>Billing Cycle</th>
                        <th>Fee Due Date</th>
                        <th>Next Payable Date</th>
                        <th class="text-center">Details</th>
                      </tr>
                    </thead>

                    <tbody>
                      @forelse($fees as $key => $fee)
                      @php
                        $cStatus = $fee->computed_status;
                        $rowBg = '';
                        if ($cStatus === 'overdue') {
                          $rowBg = 'background-color: #fff5f5;';
                        } elseif ($cStatus === 'due_today') {
                          $rowBg = 'background-color: #fffdf0;';
                        }
                      @endphp
                      <tr style="{{ $rowBg }}">
                        <td>{{ ++$key }}</td>
                        <td><strong class="text-dark">{{ $fee->student->name ?? '—' }}</strong></td>
                        <td><span class="badge badge-info">{{ $fee->batch_name ?: ($fee->batch->batch_name ?? '—') }}</span></td>

                        <td class="font-weight-bold text-dark">₹{{ number_format($fee->fee, 2) }}</td>

                        <td>
                          @if((float)($fee->paid_amount ?? 0) > 0)
                            <div class="text-success font-weight-bold small">Paid: ₹{{ number_format($fee->paid_amount, 2) }}</div>
                          @endif
                          @if((float)($fee->advance_amount ?? 0) > 0)
                            <span class="badge badge-primary">Advance: ₹{{ number_format($fee->advance_amount, 2) }}</span>
                          @endif
                          @if((float)($fee->paid_amount ?? 0) <= 0 && (float)($fee->advance_amount ?? 0) <= 0)
                            <span class="text-muted small">—</span>
                          @endif
                        </td>

                        <td>
                          @if($fee->amount_due > 0)
                            <span class="font-weight-bold text-danger">₹{{ number_format($fee->amount_due, 2) }}</span>
                          @else
                            <span class="text-success font-weight-bold">₹0.00</span>
                          @endif
                        </td>

                        <td style="max-width: 260px;">
                          @if($cStatus === 'overdue')
                            <span class="badge badge-danger">Overdue</span>
                          @elseif($cStatus === 'due_today')
                            <span class="badge badge-warning text-dark">Due Today</span>
                          @elseif($cStatus === 'upcoming_due')
                            <span class="badge badge-info">Upcoming Due</span>
                          @elseif($cStatus === 'advance')
                            <span class="badge badge-primary">Paid + Advance</span>
                          @elseif($cStatus === 'paid')
                            <span class="badge badge-success">Paid</span>
                          @else
                            <span class="badge badge-secondary">Pending</span>
                          @endif
                          <div class="small text-muted mt-1">{{ $fee->system_explanation }}</div>
                        </td>

                        <td class="small">
                          {{ \Carbon\Carbon::parse($fee->start_date)->format('d M Y') }}
                          <span class="text-muted">&rarr;</span>
                          {{ \Carbon\Carbon::parse($fee->end_date)->format('d M Y') }}
                        </td>
                        <td>
                          <strong>{{ \Carbon\Carbon::parse($fee->due_date)->format('d M, Y') }}</strong>
                        </td>
                        <td>
                          <span class="text-primary font-weight-bold">
                            {{ $fee->effective_next_payable_date ? \Carbon\Carbon::parse($fee->effective_next_payable_date)->format('d M, Y') : '—' }}
                          </span>
                        </td>
                        <td class="text-center">
                          <a href="{{ route('fees.show', $fee->id) }}" class="btn-action btn-action-view" title="View Fee Ledger & History">
                            <i class="fa fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="11" class="text-center text-muted py-4">No fee records found.</td>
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
      <script>
        function printStudentFeeTableOnly() {
          var tableEl = document.getElementById('studentFeeTable');
          if (!tableEl) {
            window.print();
            return;
          }
          var html = '<!DOCTYPE html><html><head><title>My Fee Schedule & Payment Status</title>' +
              '<style>' +
              'body { font-family: Arial, sans-serif; margin: 18px; color: #1e293b; }' +
              'h3 { margin: 0 0 12px 0; font-size: 16px; }' +
              'table { width: 100%; border-collapse: collapse; font-size: 11px; }' +
              'th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }' +
              'th { background: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 10px; }' +
              'th:last-child, td:last-child { display: none; }' +
              '@page { size: landscape; margin: 12mm; }' +
              '</style></head><body>' +
              '<h3>Veerangna Chess Academy — Fee Schedule & Payment Status</h3>' +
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
      </script>
    </div>
  </div>
</body>
