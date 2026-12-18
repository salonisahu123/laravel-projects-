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
        $today = \Carbon\Carbon::today();
      @endphp

      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

      <style>
        .fee-stat-card {
          border-radius: 12px;
          padding: 16px 18px;
          border: 1px solid #e2e8f0;
          background: #fff;
          cursor: pointer;
          transition: all 0.2s ease;
          height: 100%;
          display: flex;
          align-items: center;
          justify-content: space-between;
        }
        .fee-stat-card:hover {
          transform: translateY(-2px);
          box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
        }
        .fee-stat-card.active-stat-filter {
          box-shadow: 0 0 0 2px #2563eb;
        }
        .fee-stat-card.stat-overdue { border-left: 4px solid #dc2626; }
        .fee-stat-card.stat-today   { border-left: 4px solid #d97706; }
        .fee-stat-card.stat-upcoming{ border-left: 4px solid #2563eb; }
        .fee-stat-card.stat-paid    { border-left: 4px solid #16a34a; }

        .fee-stat-icon {
          width: 44px;
          height: 44px;
          border-radius: 10px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.15rem;
          flex-shrink: 0;
        }

        tr.row-overdue td { background-color: #fff5f5 !important; }
        tr.row-due-today td { background-color: #fffbeb !important; }
        tr.row-upcoming td { background-color: #f8fafc !important; }

        .badge-soft-danger  { background: #fee2e2; color: #b91c1c; font-weight: 600; padding: 4px 9px; border-radius: 6px; font-size: 11px; }
        .badge-soft-warning { background: #fef3c7; color: #b45309; font-weight: 600; padding: 4px 9px; border-radius: 6px; font-size: 11px; }
        .badge-soft-info    { background: #dbeafe; color: #1d4ed8; font-weight: 600; padding: 4px 9px; border-radius: 6px; font-size: 11px; }
        .badge-soft-success { background: #dcfce7; color: #15803d; font-weight: 600; padding: 4px 9px; border-radius: 6px; font-size: 11px; }
        .badge-soft-purple  { background: #f3e8ff; color: #6b21a8; font-weight: 600; padding: 4px 9px; border-radius: 6px; font-size: 11px; }

        .mini-breakdown-grid {
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          gap: 4px;
          background: #ffffff;
          border: 1px solid #e2e8f0;
          border-radius: 8px;
          padding: 5px 6px;
          margin-top: 6px;
        }
        .mini-breakdown-cell {
          text-align: center;
          border-right: 1px solid #f1f5f9;
          padding: 0 3px;
        }
        .mini-breakdown-cell:last-child {
          border-right: none;
        }
        .mini-lbl {
          font-size: 9px;
          font-weight: 700;
          text-transform: uppercase;
          color: #64748b;
          display: block;
          white-space: nowrap;
        }
        .mini-val {
          font-size: 11.5px;
          font-weight: 700;
          color: #1e293b;
        }

        .btn-activity-log {
          background-color: #eff6ff !important;
          border: 1px solid #93c5fd !important;
          color: #1d4ed8 !important;
          border-radius: 8px !important;
          font-weight: 600 !important;
          white-space: nowrap !important;
        }
        .btn-activity-log:hover,
        .btn-activity-log:focus,
        .btn-activity-log:active {
          background-color: #2563eb !important;
          border-color: #2563eb !important;
          color: #ffffff !important;
        }

        .inline-input-group {
          margin-bottom: 0 !important;
          flex-wrap: nowrap !important;
          width: 100%;
          min-width: 108px;
          max-width: 122px;
        }
        .inline-input-group .input-group-prepend {
          margin: 0 !important;
          display: flex;
        }
        .inline-input-group .input-group-text {
          height: 32px !important;
          padding: 0 8px !important;
          font-size: 12.5px !important;
          background-color: #f8fafc !important;
          border: 1px solid #cbd5e1 !important;
          border-right: 0 !important;
          border-radius: 6px 0 0 6px !important;
          color: #334155 !important;
          display: inline-flex;
          align-items: center;
          justify-content: center;
        }
        .inline-input-group .inline-fee-input {
          border-radius: 0 6px 6px 0 !important;
          min-width: 0 !important;
        }

        #feeTable {
          width: 100% !important;
        }
        #feeTable thead th {
          padding: 10px 8px !important;
          padding-right: 22px !important;
          font-size: 0.72rem !important;
          white-space: normal !important;
          line-height: 1.25 !important;
        }
        #feeTable tbody td {
          padding: 10px 8px !important;
          font-size: 0.84rem !important;
        }

        .inline-fee-input {
          height: 32px !important;
          font-size: 12px !important;
          padding: 4px 7px !important;
          border-radius: 6px !important;
          border: 1px solid #cbd5e1 !important;
          font-weight: 600;
        }
        .inline-fee-input:focus {
          border-color: #2563eb !important;
          box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
        }

        .timeline-item {
          border-left: 2px solid #cbd5e1;
          padding-left: 14px;
          margin-left: 8px;
          padding-bottom: 14px;
          position: relative;
        }
        .timeline-item::before {
          content: '';
          width: 10px;
          height: 10px;
          border-radius: 50%;
          background: #2563eb;
          position: absolute;
          left: -6px;
          top: 4px;
        }

        .dataTables_filter { display: none !important; }
        .print-only-text { display: none; }

        /* Strict Table-Only Print CSS if user presses Ctrl+P directly */
        @media print {
          .sidebar, .navbar, .card-header, .fee-stat-row, .filter-container,
          .no-print, .dataTables_length, .dataTables_info, .dataTables_paginate,
          footer, .inline-input-group {
            display: none !important;
          }
          .print-only-text {
            display: inline !important;
            font-weight: 700;
          }
          .main-panel, .content, .main-card, .card-body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            background: #fff !important;
          }
          table#feeTable th, table#feeTable td {
            border: 1px solid #cbd5e1 !important;
            padding: 6px 8px !important;
            font-size: 11px !important;
          }
        }
      </style>

      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="main-card">
              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom no-print" style="gap: 10px;">
                <div>
                  <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                    <i class="fa fa-money-bill-wave text-success mr-2"></i>Fee Detail
                  </h4>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                  <button type="button" id="exportFeesExcelBtn" class="btn btn-success btn-sm" style="border-radius: 8px; font-weight: 600;" title="Export Filtered or All Active Student Fees to Excel (.xlsx)">
                    <i class="fa fa-file-excel mr-1"></i> Export Excel
                  </button>

                  <button type="button" id="printFeeTableBtn" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px; font-weight: 600;" title="Print Only the Fee Table">
                    <i class="fa fa-print mr-1"></i> Print Table
                  </button>

                  @if(!$isStudent)
                  <button type="button" class="btn btn-sm btn-activity-log" data-toggle="modal" data-target="#recentActivityModal">
                    <i class="fa fa-history mr-1"></i> Activity Log
                  </button>
                  @endif

                  @if($canEditFee)
                  <form action="{{ route('fees.runAutomation') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-info btn-sm" style="border-radius: 8px; font-weight: 600;" title="Sync Active Students & Run 12:00 AM Daily Fee Check Now">
                      <i class="fa fa-sync mr-1"></i> Sync &amp; Auto-Check Now
                    </button>
                  </form>
                  @endif
                </div>
              </div>

              <div class="card-body p-3">
                @if(session('success'))
                  <div class="alert alert-success shadow-sm no-print">
                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                  </div>
                @endif

                @if(!$isStudent)
                <!-- Automated Summary & Quick Filter Cards -->
                <div class="row mb-4 fee-stat-row no-print">
                  <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                    <div class="fee-stat-card stat-overdue" data-card-filter="OVERDUE" onclick="applyQuickFilter('OVERDUE')">
                      <div>
                        <div class="text-danger font-weight-bold small text-uppercase">Overdue / Arrears</div>
                        <h4 class="mb-1 mt-1 font-weight-bold text-dark">₹{{ number_format($stats['overdue_amount'] ?? 0, 2) }}</h4>
                        <small class="text-muted">{{ $stats['overdue_count'] ?? 0 }} student(s) overdue</small>
                      </div>
                      <div class="fee-stat-icon" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa fa-exclamation-triangle"></i>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                    <div class="fee-stat-card stat-today" data-card-filter="DUE_TODAY" onclick="applyQuickFilter('DUE_TODAY')">
                      <div>
                        <div class="font-weight-bold small text-uppercase" style="color:#b45309;">Due Today ({{ $today->format('d M') }})</div>
                        <h4 class="mb-1 mt-1 font-weight-bold text-dark">₹{{ number_format($stats['due_today_amount'] ?? 0, 2) }}</h4>
                        <small class="text-muted">{{ $stats['due_today_count'] ?? 0 }} student(s) due today</small>
                      </div>
                      <div class="fee-stat-icon" style="background: #fffbeb; color: #d97706;">
                        <i class="fa fa-bell"></i>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                    <div class="fee-stat-card stat-upcoming" data-card-filter="UPCOMING" onclick="applyQuickFilter('UPCOMING')">
                      <div>
                        <div class="text-primary font-weight-bold small text-uppercase">Upcoming (7 Days)</div>
                        <h4 class="mb-1 mt-1 font-weight-bold text-dark">{{ $stats['upcoming_count'] ?? 0 }} Students</h4>
                        <small class="text-muted">Upcoming due / renewal dates</small>
                      </div>
                      <div class="fee-stat-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa fa-calendar-alt"></i>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 col-sm-6">
                    <div class="fee-stat-card stat-paid" data-card-filter="PAID" onclick="applyQuickFilter('PAID')">
                      <div>
                        <div class="text-success font-weight-bold small text-uppercase">Paid &amp; Advance Credit</div>
                        <h4 class="mb-1 mt-1 font-weight-bold text-dark">₹{{ number_format($stats['advance_total'] ?? 0, 2) }}</h4>
                        <small class="text-muted">{{ $stats['paid_count'] ?? 0 }} Paid &bull; Advance Balance</small>
                      </div>
                      <div class="fee-stat-icon" style="background: #f0fdf4; color: #16a34a;">
                        <i class="fa fa-check-circle"></i>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Unified Filters -->
                <div class="filter-container no-print">
                  <div class="row">
                    <div class="col-md-3 mb-2 mb-md-0">
                      <label class="filter-label"><i class="fa fa-search mr-1 text-primary"></i> Search Active Student</label>
                      <input type="text" id="feeNameSearch" class="form-control filter-control" placeholder="Search by name or phone...">
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                      <label class="filter-label"><i class="fa fa-layer-group mr-1 text-primary"></i> Batch Filter</label>
                      <select id="feeBatchFilter" class="form-control filter-control">
                        <option value="">All Batches</option>
                        @foreach($fees->pluck('batch_name')->filter()->unique()->sort() as $bName)
                          <option value="{{ $bName }}">{{ $bName }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                      <label class="filter-label"><i class="fa fa-filter mr-1 text-primary"></i> Fee Status Filter</label>
                      <select id="feeStatusFilter" class="form-control filter-control">
                        <option value="">All Active Students</option>
                        <option value="OVERDUE">Overdue (1m / 2m / 3m Due)</option>
                        <option value="DUE_TODAY">Due Today</option>
                        <option value="UPCOMING">Upcoming Fee Date (7 Days)</option>
                        <option value="DUE_ANY">All Unpaid / Due</option>
                        <option value="PAID">Paid</option>
                        <option value="ADVANCE">Has Advance Credit</option>
                        <option value="UNSET">Monthly Fee Not Set Yet</option>
                      </select>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                      <div class="form-group mb-0">
                        <label class="filter-label d-none d-md-block" style="visibility: hidden;">&nbsp;</label>
                        <button type="button" id="resetFeeFilters" class="btn btn-secondary btn-reset-filter w-100">
                          <i class="fa fa-rotate-right mr-1"></i> Reset Filters
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                @endif

                <div class="table-responsive" id="printableFeeTableArea">
                  <table class="table unified-table align-middle" id="feeTable">
                    <thead>
                      <tr>
                        <th style="width: 48px;">S.No</th>
                        <th style="min-width: 135px;">Student &amp; Batch</th>
                        <th style="min-width: 112px;">Monthly Fee (₹)</th>
                        <th style="min-width: 225px;">Fee Breakdown</th>
                        <th style="min-width: 155px;">Billing Cycle &amp; Dates</th>
                        @if($canEditFee)
                        <th class="no-print" style="min-width: 225px;">Quick Update &amp; Actions</th>
                        @elseif(!$isStudent)
                        <th class="text-center no-print" style="width: 80px;">Actions</th>
                        @endif
                      </tr>
                    </thead>

                    <tbody>
                      @foreach($fees as $key => $fee)
                        @php
                          $cStatus = $fee->computed_status;
                          $totalPayable = $fee->total_cycle_payable;
                          $paidAmount = (float) ($fee->paid_amount ?? 0);
                          $remainingDue = (float) $fee->amount_due;
                          $advanceAmount = (float) ($fee->advance_amount ?? 0);
                          $isUpcomingCycle = $fee->is_upcoming_cycle;
                          $unpaidMonths = $fee->unpaid_months_count;
                          $advMonths = $fee->advance_months_count;

                          $rowClass = '';
                          if ($cStatus === 'overdue') {
                              $rowClass = 'row-overdue';
                          } elseif ($cStatus === 'due_today') {
                              $rowClass = 'row-due-today';
                          } elseif ($cStatus === 'upcoming_due' || $isUpcomingCycle) {
                              $rowClass = 'row-upcoming';
                          }

                          // Filter tags for reliable client-side & DataTables filtering
                          $filterTags = [];
                          if ($cStatus === 'unset') $filterTags[] = 'UNSET';
                          if ($cStatus === 'overdue') {
                              $filterTags[] = 'OVERDUE';
                              $filterTags[] = 'DUE_ANY';
                          }
                          if ($cStatus === 'due_today') {
                              $filterTags[] = 'DUE_TODAY';
                              $filterTags[] = 'DUE_ANY';
                          }
                          if ($cStatus === 'upcoming_due' || $isUpcomingCycle) $filterTags[] = 'UPCOMING';
                          if ($remainingDue > 0) $filterTags[] = 'DUE_ANY';
                          if ($fee->fee > 0 && $remainingDue <= 0) $filterTags[] = 'PAID';
                          if ($advanceAmount > 0) {
                              $filterTags[] = 'ADVANCE';
                              $filterTags[] = 'PAID';
                          }
                          $filterTagStr = implode(' ', array_unique($filterTags));

                          $dueDateObj = !empty($fee->due_date) ? \Carbon\Carbon::parse($fee->due_date)->startOfDay() : null;
                          $endDateObj = !empty($fee->end_date) ? \Carbon\Carbon::parse($fee->end_date)->startOfDay() : null;
                          $effectiveNextObj = !empty($fee->effective_next_payable_date)
                              ? \Carbon\Carbon::parse($fee->effective_next_payable_date)->startOfDay()
                              : ($endDateObj ? $endDateObj->copy()->addDay() : null);

                          $studentNameVal = $fee->student->name ?? '—';
                          $studentPhoneVal = $fee->student->phone_no ?? '';
                          $batchNameVal = $fee->batch_name ?: ($fee->batch->batch_name ?? 'Unassigned');

                          $statusPrintText = match ($cStatus) {
                              'overdue'      => 'Overdue',
                              'due_today'    => 'Due Today',
                              'partial'      => 'Partially Paid',
                              'advance'      => 'Paid + Advance',
                              'paid'         => 'Fully Paid',
                              'unset'        => 'Fee Not Set',
                              default        => 'Pending',
                          };
                        @endphp

                        <tr class="{{ $rowClass }} fee-data-row"
                            id="fee-row-{{ $fee->id }}"
                            data-student="{{ strtolower($studentNameVal . ' ' . $studentPhoneVal) }}"
                            data-batch="{{ strtolower($batchNameVal) }}"
                            data-status-tags="{{ $filterTagStr }}"
                            data-print-student="{{ $studentNameVal }}"
                            data-print-phone="{{ $studentPhoneVal ?: '—' }}"
                            data-print-batch="{{ $batchNameVal }}"
                            data-print-monthly="₹{{ number_format($fee->fee, 2) }}"
                            data-print-topay="₹{{ number_format($totalPayable, 2) }}"
                            data-print-paid="₹{{ number_format($paidAmount, 2) }}"
                            data-print-due="₹{{ number_format($remainingDue, 2) }}"
                            data-print-advance="₹{{ number_format($advanceAmount, 2) }}"
                            data-print-status="{{ $statusPrintText }}"
                            data-print-cycle="{{ date('d M Y', strtotime($fee->start_date)) }} - {{ date('d M Y', strtotime($fee->end_date)) }}"
                            data-print-duedate="{{ date('d M Y', strtotime($fee->due_date)) }}"
                            data-print-nextdate="{{ $effectiveNextObj ? $effectiveNextObj->format('d M Y') : '—' }}">
                          <td>{{ $loop->iteration }}</td>

                          <!-- 1. Active Student & Batch -->
                          <td>
                            <a href="{{ route('fees.show', $fee->id) }}" class="font-weight-bold text-dark d-block" style="text-decoration: none;">
                              {{ $studentNameVal }}
                            </a>
                            @if(!empty($studentPhoneVal))
                              <div class="small text-muted"><i class="fa fa-phone mr-1"></i>{{ $studentPhoneVal }}</div>
                            @endif
                            <div class="mt-1">
                              <span class="badge badge-info">{{ $batchNameVal }}</span>
                              <span class="badge badge-light border text-muted">{{ ucfirst($fee->type ?? 'Group') }}</span>
                            </div>
                          </td>

                          <!-- 2. Monthly Fee (Inline Editable) -->
                          <td>
                            <span class="print-only-text">₹{{ number_format($fee->fee, 2) }}</span>
                            @if($canEditFee)
                              <div class="input-group input-group-sm inline-input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text font-weight-bold">₹</span>
                                </div>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       form="inline-form-{{ $fee->id }}"
                                       name="monthly_fee"
                                       class="form-control inline-fee-input row-monthly-fee"
                                       data-fee-id="{{ $fee->id }}"
                                       value="{{ (float) $fee->fee > 0 ? (float) $fee->fee : '' }}"
                                       placeholder="Set Fee">
                              </div>
                              <small class="text-muted d-block mt-1 no-print">Monthly Plan</small>
                            @else
                              <strong class="text-dark no-print">₹{{ number_format($fee->fee, 2) }}</strong>
                            @endif
                          </td>

                          <!-- 3. Clear 4-Column Fee Breakdown (Total To Pay / Paid / Remaining Due / Advance) -->
                          <td>
                            <span class="d-none">{{ $filterTagStr }}</span>

                            <div class="d-flex justify-content-between align-items-center">
                              @if($cStatus === 'unset')
                                <span class="badge-soft-info">Fee Amount Not Set</span>
                              @elseif($cStatus === 'overdue')
                                <span class="badge-soft-danger">
                                  Overdue {{ $unpaidMonths > 1.05 ? "({$unpaidMonths} Months)" : '' }}
                                </span>
                              @elseif($cStatus === 'due_today')
                                <span class="badge-soft-warning">Due Today</span>
                              @elseif($cStatus === 'partial')
                                <span class="badge-soft-warning">Partially Paid (Balance Due)</span>
                              @elseif($remainingDue > 0)
                                <span class="badge-soft-warning">
                                  Pending {{ $unpaidMonths > 1.05 ? "({$unpaidMonths} Months)" : '' }}
                                </span>
                              @elseif($advanceAmount > 0)
                                <span class="badge-soft-purple">Paid + Advance ({{ $advMonths }}m)</span>
                              @else
                                <span class="badge-soft-success">Fully Paid</span>
                              @endif

                            </div>

                            <!-- 4-Part Breakdown Box -->
                            <div class="mini-breakdown-grid">
                              <div class="mini-breakdown-cell">
                                <span class="mini-lbl">To Pay</span>
                                <span class="mini-val text-dark">₹{{ number_format($totalPayable, 0) }}</span>
                              </div>
                              <div class="mini-breakdown-cell">
                                <span class="mini-lbl">Paid</span>
                                <span class="mini-val text-success">₹{{ number_format($paidAmount, 0) }}</span>
                              </div>
                              <div class="mini-breakdown-cell">
                                <span class="mini-lbl">Balance Due</span>
                                <span class="mini-val {{ $remainingDue > 0 ? 'text-danger' : 'text-success' }}">
                                  ₹{{ number_format($remainingDue, 0) }}
                                </span>
                              </div>
                              <div class="mini-breakdown-cell">
                                <span class="mini-lbl">Advance</span>
                                <span class="mini-val" style="color: #6b21a8;">
                                  ₹{{ number_format($advanceAmount, 0) }}
                                </span>
                              </div>
                            </div>
                          </td>

                          <!-- 4. Cycle & Fee Dates -->
                          <td>
                            <div class="small text-dark font-weight-bold d-flex align-items-center justify-content-between">
                              <span>
                                {{ date('d M Y', strtotime($fee->start_date)) }}
                                <span class="text-muted">&rarr;</span>
                                {{ date('d M Y', strtotime($fee->end_date)) }}
                              </span>
                              @if($canEditFee)
                              <button type="button"
                                      class="btn btn-xs btn-outline-primary ml-1 btn-open-cycle-modal"
                                      style="padding: 1px 7px; font-size: 11px; border-radius: 4px; line-height: 1.3;"
                                      data-fee-id="{{ $fee->id }}"
                                      data-student-name="{{ $studentNameVal }}"
                                      data-batch-name="{{ $batchNameVal }}"
                                      data-monthly-fee="{{ $fee->fee }}"
                                      data-amount-due="{{ $fee->amount_due }}"
                                      data-start-date="{{ $fee->start_date ? date('Y-m-d', strtotime($fee->start_date)) : '' }}"
                                      data-end-date="{{ $fee->end_date ? date('Y-m-d', strtotime($fee->end_date)) : '' }}"
                                      data-due-date="{{ $fee->due_date ? date('Y-m-d', strtotime($fee->due_date)) : '' }}"
                                      title="Change Billing Cycle Date (Hold / Resume)">
                                <i class="fa fa-calendar-check-o mr-1"></i>Edit
                              </button>
                              @endif
                            </div>

                            <div class="small mt-1">
                              <strong>Due Date:</strong>
                              <span class="{{ $cStatus === 'overdue' ? 'text-danger font-weight-bold' : ($cStatus === 'due_today' ? 'text-warning font-weight-bold' : 'text-dark') }}">
                                {{ date('d M Y', strtotime($fee->due_date)) }}
                              </span>
                            </div>

                            @if($effectiveNextObj)
                              <div class="small mt-1">
                                <strong>Next Payable:</strong>
                                <span class="text-primary font-weight-bold">{{ $effectiveNextObj->format('d M Y') }}</span>
                              </div>
                            @endif

                            @if($cStatus === 'upcoming_due' && $dueDateObj)
                              <span class="badge-soft-info d-inline-block mt-1">
                                Due in {{ $today->diffInDays($dueDateObj) }} day(s)
                              </span>
                            @elseif($isUpcomingCycle && $endDateObj)
                              <span class="badge-soft-info d-inline-block mt-1">
                                Renews in {{ $today->diffInDays($endDateObj) + 1 }} day(s)
                              </span>
                            @endif
                          </td>

                          <!-- 5. Direct Inline Row Update & Actions -->
                          @if($canEditFee)
                          <td class="no-print">
                            <form id="inline-form-{{ $fee->id }}" action="{{ route('fees.quickPayment', $fee->id) }}" method="POST" class="m-0">
                              @csrf
                              <div class="d-flex flex-column" style="gap: 6px;">
                                <!-- Status Selector -->
                                <select name="payment_mode"
                                        class="form-control inline-fee-input row-payment-mode"
                                        data-fee-id="{{ $fee->id }}"
                                        data-current-due="{{ (float) $fee->amount_due }}"
                                        data-current-paid="{{ (float) ($fee->paid_amount ?? 0) }}">
                                  <option value="paid" {{ $fee->amount_due > 0 ? 'selected' : '' }}>Mark Paid (Clear Due)</option>
                                  <option value="amount" {{ $fee->amount_due <= 0 && $fee->fee > 0 ? 'selected' : '' }}>Enter Paid / Advance ₹</option>
                                  <option value="pending_1m" {{ $cStatus === 'unset' ? 'selected' : '' }}>Pending (1 Month Due)</option>
                                  <option value="pending_2m">2 Months Unpaid / Due</option>
                                  <option value="pending_3m">3 Months Unpaid / Due</option>
                                </select>

                                <!-- Paid / Advance Amount Input + Save + View + History + Edit -->
                                <div class="d-flex align-items-center" style="gap: 4px;">
                                  <input type="number"
                                         step="0.01"
                                         min="0"
                                         name="entered_amount"
                                         id="row-amount-{{ $fee->id }}"
                                         class="form-control inline-fee-input row-entered-amount"
                                         style="min-width: 82px;"
                                         data-fee-id="{{ $fee->id }}"
                                         placeholder="₹ Paid / Adv">

                                  <button type="submit"
                                          class="btn btn-success btn-sm px-2 py-1 font-weight-bold"
                                          style="border-radius: 6px; height: 32px; white-space: nowrap; flex-shrink: 0;"
                                          title="Save Monthly Fee, Payment & Status">
                                    <i class="fa fa-check"></i> Save
                                  </button>

                                  <a href="{{ route('fees.show', $fee->id) }}"
                                     class="btn-action btn-action-view"
                                     style="height: 30px; width: 30px; flex-shrink: 0;"
                                     title="View Full Fee Statement & Passbook">
                                    <i class="fa fa-eye"></i>
                                  </a>

                                  <button type="button"
                                          class="btn-action btn-open-history-modal"
                                          style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; height: 30px; width: 30px; flex-shrink: 0;"
                                          data-fee-id="{{ $fee->id }}"
                                          title="Quick Payment Passbook Popup">
                                    <i class="fa fa-history"></i>
                                  </button>

                                  <button type="button"
                                          class="btn-action btn-open-cycle-modal"
                                          style="background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; height: 30px; width: 30px; flex-shrink: 0;"
                                          data-fee-id="{{ $fee->id }}"
                                          data-student-name="{{ $studentNameVal }}"
                                          data-batch-name="{{ $batchNameVal }}"
                                          data-monthly-fee="{{ $fee->fee }}"
                                          data-amount-due="{{ $fee->amount_due }}"
                                          data-start-date="{{ $fee->start_date ? date('Y-m-d', strtotime($fee->start_date)) : '' }}"
                                          data-end-date="{{ $fee->end_date ? date('Y-m-d', strtotime($fee->end_date)) : '' }}"
                                          data-due-date="{{ $fee->due_date ? date('Y-m-d', strtotime($fee->due_date)) : '' }}"
                                          title="Change Billing Cycle Date (Hold / Resume)">
                                    <i class="fa fa-calendar-check-o"></i>
                                  </button>

                                  <a href="{{ route('fees.edit', $fee->id) }}"
                                     class="btn-action btn-action-edit"
                                     style="height: 30px; width: 30px; flex-shrink: 0;"
                                     title="Edit Full Fee Record">
                                    <i class="fa fa-pencil"></i>
                                  </a>
                                </div>

                                <!-- Live Calculation Hint Inside Row -->
                                <div id="row-preview-{{ $fee->id }}" class="small font-weight-bold" style="display:none; font-size: 11px; color: #1d4ed8;"></div>
                              </div>
                            </form>
                          </td>
                          @elseif(!$isStudent)
                          <td class="text-center no-print">
                            <a href="{{ route('fees.show', $fee->id) }}" class="btn-action btn-action-view" title="View Fee Details">
                              <i class="fa fa-eye"></i>
                            </a>
                          </td>
                          @endif
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal 1: Per-Student Payment Passbook & Activity History -->
      <div class="modal fade no-print" id="studentFeeHistoryModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius: 14px; border: none;">
            <div class="modal-header bg-light border-bottom d-flex justify-content-between align-items-center">
              <h5 class="modal-title font-weight-bold text-dark mb-0">
                <i class="fa fa-history text-primary mr-2"></i>Payment Passbook &amp; Activity History — <span id="fh_student_name">Student</span>
              </h5>
              <div class="d-flex align-items-center" style="gap: 8px;">
                <a href="#" id="fh_export_single_btn" class="btn btn-success btn-sm font-weight-bold" style="border-radius: 6px;">
                  <i class="fa fa-file-excel mr-1"></i> Export Excel
                </a>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            </div>
            <div class="modal-body p-4" style="max-height: 480px; overflow-y: auto;" id="fh_timeline_container">
              <div class="text-center text-muted py-4">Loading activity history...</div>
            </div>
          </div>
        </div>
      </div>

      @if(!$isStudent)
      <!-- Modal 2: Global Recent Activity Log -->
      <div class="modal fade no-print" id="recentActivityModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius: 14px; border: none;">
            <div class="modal-header bg-light border-bottom">
              <h5 class="modal-title font-weight-bold text-dark">
                <i class="fa fa-list-alt text-primary mr-2"></i>Recent Fee Submissions &amp; 12:00 AM Automation Logs
              </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body p-4" style="max-height: 480px; overflow-y: auto;">
              @forelse($recentActivities ?? [] as $act)
                <div class="timeline-item">
                  <div class="d-flex justify-content-between align-items-center">
                    <strong class="text-dark">
                      {{ $act->student->name ?? 'Student' }}
                      <span class="badge badge-info ml-1">{{ $act->action }}</span>
                    </strong>
                    <small class="text-muted">
                      {{ $act->payment_date ? $act->payment_date->format('d M Y, h:i A') : $act->created_at?->format('d M Y, h:i A') }}
                    </small>
                  </div>
                  <div class="small text-secondary mt-1">{{ $act->remarks }}</div>
                  <div class="small text-muted mt-1">
                    Updated by: <strong>{{ $act->editor->name ?? 'System Automation (12:00 AM)' }}</strong>
                  </div>
                </div>
              @empty
                <div class="text-center text-muted py-4">No fee activity logs recorded yet.</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>
      @endif

      <!-- Modal 3: Change Student Billing Cycle (Hold / Break / Resume) -->
      <div class="modal fade no-print" id="changeCycleModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header bg-light border-bottom d-flex justify-content-between align-items-center">
              <h5 class="modal-title font-weight-bold text-dark mb-0">
                <i class="fa fa-calendar-check-o text-primary mr-2"></i>Change Billing Cycle (Hold / Resume)
              </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="changeCycleForm" method="POST">
              @csrf
              <input type="hidden" name="fee_id" id="cc_fee_id">
              <div class="modal-body p-4">
                
                <div class="alert alert-info py-2 px-3 small mb-3" style="border-radius: 8px;">
                  <i class="fa fa-info-circle mr-1"></i>
                  <strong>Safe Cycle Update:</strong> Nayi billing cycle date aaj ya kisi bhi date se set kar sakte hain. Past payment history aur past receipts par koi asar nahi hoga.
                </div>

                <!-- Student Info Card -->
                <div class="bg-light p-3 rounded mb-3 border">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <strong class="text-dark d-block" id="cc_student_name" style="font-size: 1.05rem;">Student Name</strong>
                      <span class="text-muted small" id="cc_batch_name">Batch Name</span>
                    </div>
                    <div class="text-right">
                      <span class="text-muted small d-block">Monthly Fee</span>
                      <strong class="text-primary" id="cc_monthly_fee" style="font-size: 1.1rem;">₹0</strong>
                    </div>
                  </div>
                </div>

                <!-- Cycle Dates Input -->
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small text-dark">New Cycle Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" id="cc_start_date" class="form-control" required>
                    <small class="text-muted">Class resume ya renewal date</small>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small text-dark">New Cycle End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" id="cc_end_date" class="form-control" required>
                    <small class="text-muted">Auto: Start date + 1 Month</small>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 mb-3">
                    <label class="font-weight-bold small text-dark">Payment Due Date <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" id="cc_due_date" class="form-control" required>
                    <small class="text-muted">Auto: Start date + 5 Days</small>
                  </div>
                </div>

                <!-- Reset Arrears Option (for Student Resumed from Hold) -->
                <div class="card p-3 mb-3 border-warning bg-light" style="border-radius: 8px; border-left: 4px solid #f59e0b !important;">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="cc_reset_arrears" name="reset_arrears" value="1" checked>
                    <label class="custom-control-label font-weight-bold text-dark" for="cc_reset_arrears" style="cursor: pointer;">
                      Clear hold-period arrears (Bill only 1 fresh month fee)
                    </label>
                  </div>
                  <small class="text-muted d-block mt-1 pl-4">
                    Agar student break/hold ke baad class resume kar raha hai, toh pichle mahino ka pending due clear karke sirf nayi cycle ka fresh fee charge karein.
                  </small>
                </div>

                <!-- Remarks / Reason -->
                <div class="form-group mb-0">
                  <label class="font-weight-bold small text-dark">Reason / Remarks (Optional)</label>
                  <input type="text" name="remarks" id="cc_remarks" class="form-control" placeholder="e.g. Student resumed after 2-month break">
                </div>

              </div>
              <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" style="border-radius: 6px;">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm px-4 font-weight-bold" id="cc_submit_btn" style="border-radius: 6px;">
                  <i class="fa fa-check mr-1"></i> Update Billing Cycle
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Load Admin Footer FIRST so its core jQuery is loaded before DataTables & our page scripts -->
      <x-admin-footer />

      <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

      <script>
      var feeDataTable = null;
      var isStudentFeeView = @json($isStudent);
      var FEE_FILTER_STORAGE_KEY = 'vca_fees_active_filters';

      function saveFeeFilterState() {
          try {
              var state = {
                  search: $('#feeNameSearch').val() || '',
                  batch:  $('#feeBatchFilter').val() || '',
                  status: $('#feeStatusFilter').val() || ''
              };
              localStorage.setItem(FEE_FILTER_STORAGE_KEY, JSON.stringify(state));
          } catch (e) {}
      }

      function restoreFeeFilterState() {
          try {
              var raw = localStorage.getItem(FEE_FILTER_STORAGE_KEY);
              if (!raw) return;
              var state = JSON.parse(raw);
              if (state && typeof state === 'object') {
                  if (state.search !== undefined) $('#feeNameSearch').val(state.search);
                  if (state.batch !== undefined)  $('#feeBatchFilter').val(state.batch);
                  if (state.status !== undefined) $('#feeStatusFilter').val(state.status);
              }
          } catch (e) {}
      }

      function runAllFeeFilters(shouldSave) {
          if (isStudentFeeView) {
              if (feeDataTable) {
                  feeDataTable.draw();
              } else {
                  $('#feeTable tbody tr.fee-data-row').show();
              }
              return;
          }

          if (shouldSave !== false) {
              saveFeeFilterState();
          }

          var nameQuery   = ($('#feeNameSearch').val() || '').toLowerCase().trim();
          var batchQuery  = ($('#feeBatchFilter').val() || '').toLowerCase().trim();
          var statusQuery = ($('#feeStatusFilter').val() || '').toUpperCase().trim();

          // Highlight active summary card if status filter matches
          $('.fee-stat-card').removeClass('active-stat-filter');
          if (statusQuery) {
              $('.fee-stat-card[data-card-filter="' + statusQuery + '"]').addClass('active-stat-filter');
          }

          if (feeDataTable) {
              feeDataTable.draw();
          } else {
              // Fallback direct DOM filtering if DataTables is unavailable
              $('#feeTable tbody tr.fee-data-row').each(function() {
                  var row = $(this);
                  var rowStudent = (row.attr('data-student') || '').toLowerCase();
                  var rowBatch   = (row.attr('data-batch') || '').toLowerCase();
                  var rowTags    = (row.attr('data-status-tags') || '').toUpperCase().split(/\s+/);

                  var matchName   = !nameQuery || rowStudent.indexOf(nameQuery) !== -1;
                  var matchBatch  = !batchQuery || rowBatch === batchQuery;
                  var matchStatus = !statusQuery || rowTags.indexOf(statusQuery) !== -1;

                  row.toggle(matchName && matchBatch && matchStatus);
              });
          }
      }

      function applyQuickFilter(tag) {
          var current = $('#feeStatusFilter').val();
          // Toggle off if clicking the same card again
          if (current === tag) {
              $('#feeStatusFilter').val('');
          } else {
              $('#feeStatusFilter').val(tag);
          }
          runAllFeeFilters(true);
      }

      $(document).ready(function() {
          if (isStudentFeeView) {
              try {
                  localStorage.removeItem(FEE_FILTER_STORAGE_KEY);
              } catch (e) {}
          } else {
              // Restore saved filters BEFORE initializing DataTable so filters persist across Save / Page Reloads
              restoreFeeFilterState();
          }

          if ($.fn.DataTable) {
              // Register unified custom filter reading data-* attributes on each <tr>
              $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                  if (settings.nTable.id !== 'feeTable') {
                      return true;
                  }
                  if (isStudentFeeView) {
                      return true;
                  }

                  var rowNode = settings.aoData[dataIndex].nTr;
                  if (!rowNode) {
                      return true;
                  }

                  var $row = $(rowNode);
                  var nameQuery   = ($('#feeNameSearch').val() || '').toLowerCase().trim();
                  var batchQuery  = ($('#feeBatchFilter').val() || '').toLowerCase().trim();
                  var statusQuery = ($('#feeStatusFilter').val() || '').toUpperCase().trim();

                  var rowStudent = ($row.attr('data-student') || '').toLowerCase();
                  var rowBatch   = ($row.attr('data-batch') || '').toLowerCase();
                  var rowTags    = ($row.attr('data-status-tags') || '').toUpperCase().split(/\s+/);

                  if (nameQuery && rowStudent.indexOf(nameQuery) === -1) {
                      return false;
                  }
                  if (batchQuery && rowBatch !== batchQuery) {
                      return false;
                  }
                  if (statusQuery && rowTags.indexOf(statusQuery) === -1) {
                      return false;
                  }

                  return true;
              });

              feeDataTable = $('#feeTable').DataTable({
                  stateSave: !isStudentFeeView,
                  pageLength: 25,
                  responsive: false,
                  autoWidth: false,
                  ordering: true,
                  lengthChange: false,
                  language: { search: "" }
              });
          }

          // Apply restored filters immediately on load
          runAllFeeFilters(false);

          // Bind Filter Inputs
          $('#feeNameSearch').on('input keyup change', function() { runAllFeeFilters(true); });
          $('#feeBatchFilter').on('change', function() { runAllFeeFilters(true); });
          $('#feeStatusFilter').on('change', function() { runAllFeeFilters(true); });

          // Reset Filters (clears inputs AND clears persisted localStorage state)
          $('#resetFeeFilters').on('click', function() {
              $('#feeNameSearch').val('');
              $('#feeBatchFilter').val('');
              $('#feeStatusFilter').val('');
              try {
                  localStorage.removeItem(FEE_FILTER_STORAGE_KEY);
              } catch (e) {}
              if (feeDataTable) {
                  feeDataTable.state.clear();
              }
              runAllFeeFilters(false);
          });

          // Export Excel with active filters
          $('#exportFeesExcelBtn').on('click', function() {
              var params = $.param({
                  search: $('#feeNameSearch').val() || '',
                  batch:  $('#feeBatchFilter').val() || '',
                  status: $('#feeStatusFilter').val() || ''
              });
              window.location.href = "{{ route('fees.exportExcel') }}" + (params ? '?' + params : '');
          });

          // Print Table Only (opens a clean table-only print document with currently filtered rows)
          $('#printFeeTableBtn').on('click', function() {
              var rowsToPrint = [];
              if (feeDataTable) {
                  feeDataTable.rows({ search: 'applied' }).every(function() {
                      var node = this.node();
                      if (node) {
                          rowsToPrint.push($(node));
                      }
                  });
              } else {
                  $('#feeTable tbody tr.fee-data-row:visible').each(function() {
                      rowsToPrint.push($(this));
                  });
              }

              var tableHtml = '<!DOCTYPE html><html><head><title>Student Fees Table</title>' +
                  '<style>' +
                  'body { font-family: Arial, sans-serif; margin: 18px; color: #1e293b; }' +
                  'h3 { margin: 0 0 4px 0; font-size: 16px; }' +
                  'p.sub { margin: 0 0 12px 0; font-size: 11px; color: #64748b; }' +
                  'table { width: 100%; border-collapse: collapse; font-size: 11px; }' +
                  'th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }' +
                  'th { background: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 10px; }' +
                  '.text-right { text-align: right; }' +
                  '@page { size: landscape; margin: 12mm; }' +
                  '</style></head><body>' +
                  '<h3>Veerangna Chess Academy — Student Fees Report</h3>' +
                  '<p class="sub">Printed on: {{ date("d M Y, h:i A") }} &bull; Total Records: ' + rowsToPrint.length + '</p>' +
                  '<table><thead><tr>' +
                  '<th>S.No</th>' +
                  '<th>Student Name</th>' +
                  '<th>Phone</th>' +
                  '<th>Batch</th>' +
                  '<th class="text-right">Monthly Fee</th>' +
                  '<th class="text-right">Total To Pay</th>' +
                  '<th class="text-right">Paid</th>' +
                  '<th class="text-right">Balance Due</th>' +
                  '<th class="text-right">Advance</th>' +
                  '<th>Status</th>' +
                  '<th>Billing Cycle</th>' +
                  '<th>Due Date</th>' +
                  '<th>Next Payable</th>' +
                  '</tr></thead><tbody>';

              if (rowsToPrint.length === 0) {
                  tableHtml += '<tr><td colspan="13" style="text-align:center;">No records match the current filter.</td></tr>';
              } else {
                  rowsToPrint.forEach(function($r, idx) {
                      tableHtml += '<tr>' +
                          '<td>' + (idx + 1) + '</td>' +
                          '<td><strong>' + ($r.attr('data-print-student') || '—') + '</strong></td>' +
                          '<td>' + ($r.attr('data-print-phone') || '—') + '</td>' +
                          '<td>' + ($r.attr('data-print-batch') || '—') + '</td>' +
                          '<td class="text-right">' + ($r.attr('data-print-monthly') || '₹0.00') + '</td>' +
                          '<td class="text-right"><strong>' + ($r.attr('data-print-topay') || '₹0.00') + '</strong></td>' +
                          '<td class="text-right">' + ($r.attr('data-print-paid') || '₹0.00') + '</td>' +
                          '<td class="text-right"><strong>' + ($r.attr('data-print-due') || '₹0.00') + '</strong></td>' +
                          '<td class="text-right">' + ($r.attr('data-print-advance') || '₹0.00') + '</td>' +
                          '<td>' + ($r.attr('data-print-status') || '—') + '</td>' +
                          '<td>' + ($r.attr('data-print-cycle') || '—') + '</td>' +
                          '<td>' + ($r.attr('data-print-duedate') || '—') + '</td>' +
                          '<td>' + ($r.attr('data-print-nextdate') || '—') + '</td>' +
                          '</tr>';
                  });
              }

              tableHtml += '</tbody></table></body></html>';

              var printWin = window.open('', '_blank', 'width=1100,height=750');
              if (printWin) {
                  printWin.document.open();
                  printWin.document.write(tableHtml);
                  printWin.document.close();
                  printWin.focus();
                  setTimeout(function() {
                      printWin.print();
                  }, 250);
              } else {
                  window.print();
              }
          });

          // Live Inline Row Calculation Preview
          function updateRowLivePreview(feeId) {
              var row = $('#fee-row-' + feeId);
              var baseFee = parseFloat(row.find('.row-monthly-fee').val()) || 0;
              var modeSelect = row.find('.row-payment-mode');
              var mode = modeSelect.val();
              var currentDue = parseFloat(modeSelect.data('current-due')) || 0;
              var currentPaid = parseFloat(modeSelect.data('current-paid')) || 0;
              var entered = parseFloat($('#row-amount-' + feeId).val()) || 0;
              var previewEl = $('#row-preview-' + feeId);

              var effectiveDue = currentDue > 0 ? currentDue : baseFee;

              if (entered > 0) {
                  var alreadyPaid = (currentDue <= 0 && currentPaid >= baseFee && baseFee > 0);
                  var targetToClear = alreadyPaid ? 0 : effectiveDue;

                  if (entered > targetToClear) {
                      var adv = entered - targetToClear;
                      var advMonths = baseFee > 0 ? (adv / baseFee).toFixed(1).replace(/\.0$/, '') : 0;
                      previewEl.show().css('color', '#6b21a8').html(
                          'To Pay: ₹' + targetToClear.toFixed(0) + ' | Paid: ₹' + entered.toFixed(0) + ' &rarr; Due ₹0 + <strong>₹' + adv.toFixed(0) + ' Advance</strong>' +
                          (advMonths > 0 ? ' (' + advMonths + 'm)' : '')
                      );
                  } else if (entered < targetToClear) {
                      var rem = targetToClear - entered;
                      previewEl.show().css('color', '#b45309').html(
                          'To Pay: ₹' + targetToClear.toFixed(0) + ' | Paid Now: ₹' + entered.toFixed(0) + ' &rarr; <strong>₹' + rem.toFixed(0) + ' Balance Due</strong>'
                      );
                  } else {
                      previewEl.show().css('color', '#15803d').html(
                          'To Pay: ₹' + targetToClear.toFixed(0) + ' | Paid Now: ₹' + entered.toFixed(0) + ' &rarr; <strong>₹0 Due (Fully Paid)</strong>'
                      );
                  }
                  return;
              }

              if (mode === 'paid') {
                  var clearAmt = effectiveDue;
                  previewEl.show().css('color', '#15803d').html(
                      clearAmt > 0 ? 'Will mark Balance Due (₹' + clearAmt.toFixed(0) + ') as Paid &rarr; Due ₹0' : 'Set Monthly Fee & Save'
                  );
              } else if (mode === 'pending_1m') {
                  previewEl.show().css('color', '#b45309').html(
                      baseFee > 0 ? '1 Month To Pay = ₹' + baseFee.toFixed(0) : 'Enter Monthly Fee first'
                  );
              } else if (mode === 'pending_2m') {
                  previewEl.show().css('color', '#dc2626').html(
                      baseFee > 0 ? '2 Months To Pay = ₹' + (baseFee * 2).toFixed(0) : 'Enter Monthly Fee first'
                  );
              } else if (mode === 'pending_3m') {
                  previewEl.show().css('color', '#dc2626').html(
                      baseFee > 0 ? '3 Months To Pay = ₹' + (baseFee * 3).toFixed(0) : 'Enter Monthly Fee first'
                  );
              } else {
                  previewEl.hide();
              }
          }

          $(document).on('input keyup change', '.row-monthly-fee, .row-payment-mode, .row-entered-amount', function() {
              var feeId = $(this).data('fee-id');
              if (feeId) {
                  updateRowLivePreview(feeId);
              }
          });

          // Open Per-Student Payment Passbook Modal
          $(document).on('click', '.btn-open-history-modal', function() {
              var feeId = $(this).data('fee-id');
              $('#fh_export_single_btn').attr('href', '/fees/' + feeId + '/export-excel');
              $('#fh_timeline_container').html('<div class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-1"></i> Loading payment passbook...</div>');
              $('#studentFeeHistoryModal').modal('show');

              $.getJSON('/fees/' + feeId + '/history', function(res) {
                  $('#fh_student_name').text(res.student_name + ' (' + res.batch_name + ')');
                  if (!res.histories || res.histories.length === 0) {
                      $('#fh_timeline_container').html('<div class="text-center text-muted py-4">No activity history recorded yet for this student.</div>');
                      return;
                  }

                  var html = '<div class="table-responsive"><table class="table table-sm table-bordered table-hover align-middle mb-0">' +
                             '<thead class="bg-light"><tr>' +
                             '<th>Date & Time</th>' +
                             '<th>Event</th>' +
                             '<th class="text-right">Total To Pay</th>' +
                             '<th class="text-right">Previously Paid</th>' +
                             '<th class="text-right" style="background:#f0fdf4;">Paid Now</th>' +
                             '<th class="text-right">Total Paid So Far</th>' +
                             '<th class="text-right" style="background:#fef2f2;">Remaining Due</th>' +
                             '<th class="text-right">Advance</th>' +
                             '<th>Updated By</th>' +
                             '</tr></thead><tbody>';

                  res.histories.forEach(function(h) {
                      var dueVal = parseFloat((h.new_due || '0').replace(/,/g, ''));
                      html += '<tr>' +
                              '  <td class="small font-weight-bold">' + h.payment_date + '</td>' +
                              '  <td><span class="badge badge-info">' + h.action + '</span> <span class="badge badge-secondary">' + h.status + '</span></td>' +
                              '  <td class="text-right font-weight-bold">₹' + h.total_to_pay + '</td>' +
                              '  <td class="text-right text-muted">₹' + h.paid_before + '</td>' +
                              '  <td class="text-right font-weight-bold text-success" style="background:#f0fdf4;">+ ₹' + h.amount_paid + '</td>' +
                              '  <td class="text-right font-weight-bold text-primary">₹' + h.total_paid_sofar + '</td>' +
                              '  <td class="text-right font-weight-bold ' + (dueVal > 0 ? 'text-danger' : 'text-success') + '" style="background:' + (dueVal > 0 ? '#fff5f5' : '#f0fdf4') + ';">₹' + h.new_due + '</td>' +
                              '  <td class="text-right font-weight-bold" style="color:#6b21a8;">₹' + h.advance_amount + '</td>' +
                              '  <td class="small text-muted">' + h.updated_by + '</td>' +
                              '</tr>';
                  });

                  html += '</tbody></table></div>';
                  $('#fh_timeline_container').html(html);
              }).fail(function() {
                  $('#fh_timeline_container').html('<div class="text-center text-danger py-4">Failed to load history.</div>');
              });
          });

          // Auto calculate End Date (+1 Month - 1 Day) and Due Date (+5 Days) from Start Date
          function calculateCycleDates(startVal) {
              if (!startVal) return;
              var parts = startVal.split('-');
              if (parts.length !== 3) return;
              var y = parseInt(parts[0], 10);
              var m = parseInt(parts[1], 10) - 1; // 0-indexed
              var d = parseInt(parts[2], 10);

              var endD = new Date(y, m + 1, d - 1);
              var endY = endD.getFullYear();
              var endM = String(endD.getMonth() + 1).padStart(2, '0');
              var endDay = String(endD.getDate()).padStart(2, '0');
              $('#cc_end_date').val(endY + '-' + endM + '-' + endDay);

              var dueD = new Date(y, m, d + 5);
              var dueY = dueD.getFullYear();
              var dueM = String(dueD.getMonth() + 1).padStart(2, '0');
              var dueDay = String(dueD.getDate()).padStart(2, '0');
              $('#cc_due_date').val(dueY + '-' + dueM + '-' + dueDay);
          }

          $('#cc_start_date').on('change', function() {
              calculateCycleDates($(this).val());
          });

          // Open Change Billing Cycle Modal
          $(document).on('click', '.btn-open-cycle-modal', function() {
              var btn = $(this);
              var feeId = btn.data('fee-id');
              var studentName = btn.data('student-name') || 'Student';
              var batchName = btn.data('batch-name') || 'Batch';
              var monthlyFee = parseFloat(btn.data('monthly-fee') || '0');
              var startDate = btn.data('start-date');

              $('#cc_fee_id').val(feeId);
              $('#cc_student_name').text(studentName);
              $('#cc_batch_name').text(batchName);
              $('#cc_monthly_fee').text('₹' + monthlyFee.toLocaleString('en-IN'));
              $('#cc_remarks').val('');
              $('#cc_reset_arrears').prop('checked', true);

              var today = new Date();
              var todayStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
              var initialStart = startDate && startDate > todayStr ? startDate : todayStr;
              
              $('#cc_start_date').val(initialStart);
              calculateCycleDates(initialStart);

              $('#changeCycleForm').attr('action', '/fees/' + feeId + '/update-billing-cycle');
              $('#changeCycleModal').modal('show');
          });

          // Handle Change Cycle Form Submit via AJAX
          $('#changeCycleForm').on('submit', function(e) {
              e.preventDefault();
              var form = $(this);
              var submitBtn = $('#cc_submit_btn');
              var originalText = submitBtn.html();

              submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Updating...');

              $.ajax({
                  url: form.attr('action'),
                  type: 'POST',
                  data: form.serialize(),
                  headers: {
                      'X-Requested-With': 'XMLHttpRequest'
                  },
                  success: function(response) {
                      $('#changeCycleModal').modal('hide');
                      alert(response.message || 'Billing cycle updated successfully!');
                      window.location.reload();
                  },
                  error: function(xhr) {
                      submitBtn.prop('disabled', false).html(originalText);
                      var err = 'Something went wrong while updating cycle.';
                      if (xhr.responseJSON && xhr.responseJSON.message) {
                          err = xhr.responseJSON.message;
                      }
                      alert('Error: ' + err);
                  }
              });
          });
      });
      </script>
    </div>
  </div>
</body>
