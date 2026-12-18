<!DOCTYPE html>
<html dir="ltr" lang="en">
<body>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #e9ecef;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
    </style>

    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">

        <x-header />
        <x-sidebar />

        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                        <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Manage Expenses</h3>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="card-title">Add New Expenses</h4>
                        <form action="{{ route('expenses.store', ['company' => $company]) }}" method="POST">
                            @csrf
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="font-weight-bold">Blood Bank Name</label>
                                    <select class="form-control select2" id="blood_bank_select" name="blood_bank_name" {{ !$canViewAll ? 'disabled' : 'required' }}>
                                        @if($canViewAll)
                                            <option value="">Select Blood Bank</option>
                                            @foreach($bloodBanks as $bank)
                                                <option value="{{ $bank }}">{{ $bank }}</option>
                                            @endforeach
                                        @else
                                            <option value="{{ $user->blood_bank_name }}" selected>{{ $user->blood_bank_name }}</option>
                                        @endif
                                    </select>
                                    @if(!$canViewAll)
                                        <input type="hidden" name="blood_bank_name" value="{{ $user->blood_bank_name }}">
                                    @endif
                                </div>
                            </div>

                            <div id="expense-container">
                                <!-- First Row -->
                                <div class="row mb-2 expense-row">
                                    <div class="col-md-4">
                                        <label>Expense Name <span class="text-danger">*</span></label>
                                        <input type="text" name="expenses[0][expense_name]" class="form-control" required placeholder="e.g. Electricity Bill">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Amount <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" name="expenses[0][amount]" class="form-control" required placeholder="0.00">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Date <span class="text-danger">*</span></label>
                                        <input type="date" name="expenses[0][expense_date]" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-success add-row-btn"><i class="fa fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Save Expenses</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                
                                <!-- Tabs -->
                                <ul class="nav nav-pills custom-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->has('month') ? '' : 'active' }}" id="pills-history-tab" data-toggle="pill" href="#pills-history" role="tab" aria-controls="pills-history" aria-selected="{{ request()->has('month') ? 'false' : 'true' }}">Full History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->has('month') ? 'active' : '' }}" id="pills-report-tab" data-toggle="pill" href="#pills-report" role="tab" aria-controls="pills-report" aria-selected="{{ request()->has('month') ? 'true' : 'false' }}">Monthly Report</a>
                                    </li>
                                </ul>

                                <div class="tab-content" id="pills-tabContent">
                                    
                                    <!-- History Tab -->
                                    <div class="tab-pane fade {{ request()->has('month') ? '' : 'show active' }}" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                                        <div class="table-responsive">
                                            <table id="expenses_history_table" class="table table-striped table-bordered no-wrap">
                                                <thead class="bg-primary text-white">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Date</th>
                                                        <th>Expense Name</th>
                                                        <th>Amount</th>
                                                        <th>Added By</th>
                                                        @if($canViewAll)
                                                            <th>Blood Bank</th>
                                                        @endif
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($expenses as $index => $expense)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') }}</td>
                                                        <td>{{ $expense->expense_name }}</td>
                                                        <td>₹{{ number_format($expense->amount, 2) }}</td>
                                                        <td>{{ $expense->user_name }}</td>
                                                        @if($canViewAll)
                                                            <td>{{ $expense->blood_bank_name }}</td>
                                                        @endif
                                                        <td>
                                                            <a href="{{ route('expenses.print', ['company' => $company, 'id' => $expense->id]) }}" target="_blank" class="btn btn-sm btn-info text-white" title="Print Voucher"><i class="fa fa-print"></i></a>
                                                            <form action="{{ route('expenses.destroy', ['company' => $company, 'id' => $expense->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this expense?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                @if(count($expenses) > 0)
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="3" class="text-right">Grand Total:</th>
                                                        <th colspan="{{ $canViewAll ? 3 : 2 }}">₹{{ number_format($expenses->sum('amount'), 2) }}</th>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Monthly Report Tab -->
                                    <div class="tab-pane fade {{ request()->has('month') ? 'show active' : '' }}" id="pills-report" role="tabpanel" aria-labelledby="pills-report-tab">
                                        
                                        <form action="{{ route('expenses.index', ['company' => $company]) }}" method="GET" class="mb-4">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Select Month</label>
                                                    <select name="month" class="form-control">
                                                        @for($m=1; $m<=12; ++$m)
                                                            <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                                                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Select Year</label>
                                                    <select name="year" class="form-control">
                                                        @for($y=date('Y')-5; $y<=date('Y'); ++$y)
                                                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-2 d-flex align-items-end">
                                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="table-responsive">
                                            <table id="expenses_report_table" class="table table-bordered table-striped">
                                                <thead class="bg-info text-white">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Expense Name</th>
                                                        <th>Total Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $grandTotal = 0; @endphp
                                                    @foreach($monthlyReport as $report)
                                                        @php $grandTotal += $report->total_amount; @endphp
                                                        <tr>
                                                            <td>{{ \Carbon\Carbon::parse($report->expense_date)->format('d-m-Y') }}</td>
                                                            <td>{{ $report->expense_name }}</td>
                                                            <td>₹{{ number_format($report->total_amount, 2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                @if(count($monthlyReport) > 0)
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="2" class="text-right">Grand Total:</th>
                                                        <th>₹{{ number_format($grandTotal, 2) }}</th>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>

                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <x-footer />
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- DataTables Export Plugins -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            // Common buttons configuration
            let getButtons = function(title, messageTop, isHistory) {
                let exportOptions = {
                    columns: isHistory ? ':not(:last-child)' : ':visible',
                    format: {
                        footer: function ( data, column, node ) {
                            // Prevent Datatables from repeating colspan text across columns in export/print
                            if (isHistory) {
                                if (column === 2) return "Grand Total:";
                                if (column === 3) return data; 
                                return "";
                            } else {
                                if (column === 1) return "Grand Total:";
                                if (column === 2) return data;
                                return "";
                            }
                        }
                    }
                };

                let headerHtml = `
                    <div style="width:100%;background:#082b4d !important;color:#fff !important;text-align:center;padding:15px;box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact;">
                        <h1 style="margin:0;font-size:24px;font-weight:700;text-transform:uppercase;color:#fff !important;">{{ $user->blood_bank_name ?? 'SUPER ADMIN' }}</h1>
                        <h3 style="margin:5px 0 0;font-size:14px;line-height:1.4;font-weight:500;color:#fff !important;">{{ $user->address ?? 'Run By : S.V.J.K.S. Jhansi' }}</h3>
                        <h3 style="margin:5px 0 0;font-size:14px;line-height:1.4;font-weight:500;color:#fff !important;">License No. - {{ $user->licence_no ?? 'Super Admin' }}</h3>
                        <h3 style="margin:5px 0 0;font-size:14px;line-height:1.4;font-weight:500;color:#fff !important;">{{ $user->mobile ?? '9820083941' }}</h3>
                    </div>
                    <div style="text-align:center;padding:15px 0;">
                        <h2 style="margin:0;font-size:20px;font-weight:700;text-transform:uppercase;">` + title + `</h2>
                        <div style="margin-top:8px;font-size:14px;font-weight:600;">` + messageTop + `</div>
                    </div>
                `;

                return [
                    { extend: 'excel', footer: true, title: title, messageTop: messageTop, exportOptions: exportOptions }, 
                    { extend: 'pdf', footer: true, title: title, messageTop: messageTop, exportOptions: exportOptions }, 
                    { 
                        extend: 'print', 
                        footer: true, 
                        title: '', 
                        messageTop: '', 
                        exportOptions: exportOptions,
                        customize: function (win) {
                            $(win.document.body).css('font-family', 'Arial, Helvetica, sans-serif');
                            $(win.document.body).find('h1').remove();
                            $(win.document.body).prepend(headerHtml);

                            $(win.document.body).find('table')
                                .css({
                                    'width': '100%',
                                    'border-collapse': 'collapse',
                                    'margin-top': '20px',
                                    'font-size': '13px'
                                });

                            $(win.document.body).find('table th, table td').css({
                                'border': '1px solid #000',
                                'padding': '8px',
                                'text-align': 'center',
                                'vertical-align': 'middle'
                            });

                            $(win.document.body).find('table th').css({
                                'font-weight': '700',
                                'background': '#f0f0f0',
                                'color': '#000'
                            }).attr('style', 'font-weight:700;background:#f0f0f0 !important;color:#000;border:1px solid #000;padding:8px;text-align:center;vertical-align:middle;-webkit-print-color-adjust:exact;print-color-adjust:exact;');
                        }
                    }, 
                    { extend: 'csv', footer: true, exportOptions: exportOptions }
                ];
            };

            $('#expenses_history_table').DataTable({
                destroy: true,
                dom: 'Bfrtip',
                buttons: getButtons('Expense Full History', 'Generated on: ' + new Date().toLocaleDateString(), true)
            });

            $('#expenses_report_table').DataTable({
                destroy: true,
                dom: 'Bfrtip',
                buttons: getButtons(
                    'Monthly Expense Report', 
                    'Month: {{ date("F", mktime(0, 0, 0, $month, 1)) }} {{ $year }} | Generated on: ' + new Date().toLocaleDateString(), 
                    false
                )
            });
            // Initialize Select2
            $('.select2').select2({
                placeholder: "Select Blood Bank",
                allowClear: true,
                width: '100%'
            });

            let rowIndex = 1;
            
            // Add Row
            $(document).on('click', '.add-row-btn', function() {
                let newRow = `
                <div class="row mb-2 expense-row">
                    <div class="col-md-4">
                        <input type="text" name="expenses[${rowIndex}][expense_name]" class="form-control" required placeholder="e.g. Electricity Bill">
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" min="0" name="expenses[${rowIndex}][amount]" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="expenses[${rowIndex}][expense_date]" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-row-btn"><i class="fa fa-minus"></i></button>
                    </div>
                </div>
                `;
                $('#expense-container').append(newRow);
                rowIndex++;
            });

            // Remove Row
            $(document).on('click', '.remove-row-btn', function() {
                $(this).closest('.expense-row').remove();
            });

            // Activate Bootstrap Tabs (Handling URLs with hash)
            let hash = window.location.hash;
            if (hash) {
                $('.nav-pills a[href="' + hash + '"]').tab('show');
            }

            $('.nav-pills a').on('click', function (e) {
                $(this).tab('show');
                window.location.hash = this.hash;
            });
        });
    </script>
    @if(session('print_vouchers'))
    <script>
        $(document).ready(function() {
            @foreach(session('print_vouchers') as $vid)
                window.open("{{ route('expenses.print', ['company' => $company, 'id' => $vid]) }}", "_blank", "width=800,height=600");
            @endforeach
        });
    </script>
    @endif
</body>
</html>
