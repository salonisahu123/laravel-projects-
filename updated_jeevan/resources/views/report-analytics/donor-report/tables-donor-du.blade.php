<style>
.report-header{
    background:#082f4f !important;
    color:#fff !important;
    padding:35px 20px;
    text-align:center;
    margin-bottom:25px;
}

.report-header h1{
    font-size:34px;
    margin:0 0 8px;
    color:#fff !important;
}

.report-header h3{
    font-size:20px;
    margin:6px 0;
    color:#fff !important;
}

.report-title{
    text-align:center;
    margin-bottom:15px;
}

.report-title h3{
    font-size:30px;
    color:#082f4f;
    margin-bottom:5px;
}

.table-responsive-print{
    width:100%;
    overflow-x:auto;
}

.table-report{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

.table-report th,
.table-report td{
    border:1px solid #000;
    padding:5px;
    font-size:12px;
    color:#000;
    word-break:break-word;
    vertical-align:middle;
}

.table-report th{
    text-align:center;
    font-weight:700;
}

.signature-section{
    display:flex;
    justify-content:space-between;
    margin-top:30px;
}

@media print{
    .no-print{
        display:none !important;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

<div class="container-fluid mt-4">

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-end mb-3 no-print">
                <button class="btn btn-dark" onclick="printOnlyReport()">
                    Print Report
                </button>
            </div>

            @php
                $user = Auth::user();

                if (strtolower($user->is_admin) === 'staff') {
                    $getbloodbank = DB::table('users')
                        ->whereRaw(
                            "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
                            [str_replace(' ', '', strtolower($user->blood_bank_name))]
                        )
                        ->whereRaw("LOWER(is_admin) = 'blood_bank'")
                        ->first();
                } else {
                    $getbloodbank = $user;
                }

                $bloodGroups = [
                    'A+' => 'A Rh Positive',
                    'A-' => 'A Rh Negative',
                    'B+' => 'B Rh Positive',
                    'B-' => 'B Rh Negative',
                    'AB+' => 'AB Rh Positive',
                    'AB-' => 'AB Rh Negative',
                    'O+' => 'O Rh Positive',
                    'O-' => 'O Rh Negative',
                    'A'  => 'A Rh Du Positive',
                    'BomO+' => 'Bom O Rh Positive',
                    'BomO-' => 'Bom O Rh Negative',
                    'A2B+' => 'A2B Rh Positive',
                    'A2B-' => 'A2B Rh Negative',
                    'A2+' => 'A2 Rh Positive',
                    'A2-' => 'A2 Rh Negative',
                ];
            @endphp


            <div id="printReportArea">

                <div class="report-header">
                    <h1>{{ $getbloodbank->blood_bank_name }}</h1>
                    <h3>{{ $getbloodbank->address }}</h3>
                    <h3>License No - {{ $getbloodbank->licence_no }}</h3>
                    <h3>{{ $getbloodbank->mobile }}</h3>
                </div>

                <div class="report-title">
                    <h3>Donor BG DU Register</h3>
                    <strong>From:</strong> {{ $fromDate }}
                    &nbsp;&nbsp;
                    <strong>To:</strong> {{ $toDate }}
                </div>

                <div class="table-responsive-print">
                    <table class="table-report">
                        <thead>
                            <tr>
                                <th rowspan="2">SN</th>
                                <th rowspan="2">Test Date & Time</th>
                                <th rowspan="2">Unit No.</th>
                                <th rowspan="2">Donor Name</th>
                                <th rowspan="2">Blood Group</th>
                                <th colspan="3">Weak D Test</th>
                                <th rowspan="2">Done By</th>
                            </tr>
                            <tr>
                                <th>IgG+M</th>
                                <th>IgG+M(2)</th>
                                <th>IgG</th>
                            </tr>
                        </thead>

                        <tbody>
        @if(isset($data) && count($data) > 0)

                            @foreach($data as $row)

                            @php
                                $donor = $row->donor;

                                $donorName = trim(
                                    ($donor->prefix ? $donor->prefix.' ' : '') .
                                    $donor->first_name.' '.
                                    ($donor->middle_name ?? '').' '.
                                    ($donor->last_name ?? '')
                                );

                                $date = $row->blood_group_validate_date
                                    ? \Carbon\Carbon::parse(
                                        $row->blood_group_validate_date.' '.$row->blood_group_validate_time
                                    )->format('d/M/Y h:i A')
                                    : \Carbon\Carbon::parse($row->created_at)->format('d/M/Y h:i A');
                            @endphp

                            <tr>
                                <td style="text-align:center;">{{ $loop->iteration }}</td>
                                <td style="text-align:center;">{{ $date }}</td>
                                <td style="text-align:center;">{{ $donor->unique_number }}</td>
                                <td style="text-align:center;">{{ $donorName }}</td>
                                <td style="text-align:center;">{{ $bloodGroups[$row->blood_group] ?? $row->blood_group }}</td>
                                <td style="text-align:center;">{{ $row->igg_m1 ?? 0 }}</td>
                                <td style="text-align:center;">{{ $row->igg_m2 ?? 0 }}</td>
                                <td style="text-align:center;">{{ $row->igg_m ?? 0 }}</td>
                                <td>{{ optional($row->bloodGroupValidatedBy)->name }}</td>
                            </tr>

                            @endforeach
                        
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
                    </table>
                </div>

                <div class="signature-section">
                    <div><strong>Sign. of Tech. Sup.:</strong> ____________________</div>
                    <div><strong>Sign. of MO/BTO:</strong> ____________________</div>
                </div>

            </div>

            

        </div>
    </div>
</div>

<script>
function printOnlyReport() {
    var printContents = document.getElementById('printReportArea').innerHTML;

    var printWindow = window.open('', '', 'width=1200,height=800');

    printWindow.document.write(`
        <html>
        <head>
            <title>Donor BG DU Register</title>

            <style>
                @page{
                    size:A4 landscape;
                    margin:8mm;
                }

                *{
                    box-sizing:border-box;
                    -webkit-print-color-adjust:exact !important;
                    print-color-adjust:exact !important;
                }

                body{
                    margin:0;
                    padding:0;
                    font-family:Arial, sans-serif;
                    background:#fff;
                    color:#000;
                }

                .report-header{
                    background:#082f4f !important;
                    color:#fff !important;
                    padding:28px 15px;
                    text-align:center;
                    margin-bottom:22px;
                }

                .report-header h1{
                    font-size:28px;
                    margin:0 0 8px;
                    color:#fff !important;
                    font-weight:700;
                }

                .report-header h3{
                    font-size:18px;
                    margin:6px 0;
                    color:#fff !important;
                    font-weight:700;
                    line-height:1.25;
                }

                .report-title{
                    text-align:center;
                    margin-bottom:15px;
                }

                .report-title h3{
                    font-size:26px;
                    color:#082f4f;
                    margin:0 0 5px;
                    font-weight:700;
                }

                .table-responsive-print{
                    width:100%;
                    overflow:visible;
                }

                .table-report{
                    width:100%;
                    border-collapse:collapse;
                    table-layout:fixed;
                }

                .table-report thead{
                    display:table-header-group;
                }

                .table-report tr{
                    page-break-inside:avoid;
                }

                .table-report th,
                .table-report td{
                    border:1px solid #000;
                    padding:4px 3px;
                    font-size:11px;
                    color:#000;
                    word-break:break-word;
                    vertical-align:middle;
                    line-height:1.2;
                }

                .table-report th{
                    text-align:center;
                    font-weight:700;
                }

                .signature-section{
                    display:flex;
                    justify-content:space-between;
                    margin-top:25px;
                    font-size:14px;
                }
            

    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
        </head>

        <body>
            ${printContents}
        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    };
}
</script>