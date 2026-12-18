<style>
    .fa { color:#fff; }

    @keyframes blink {
        0%   { opacity: 1; }
        50%  { opacity: 0; }
        100% { opacity: 1; }
    }

    .blink {
        animation: blink 1s infinite;
    }


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>


<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6"
    data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed"
    data-boxed-layout="full">

    <x-header />
    <x-sidebar />

<div class="page-wrapper">
<div class="container-fluid">
@php
use Carbon\Carbon;
@endphp
<div class="row mb-3">
    <div class="col-12">
        <h2 class="page-title text-dark">Legal Reports</h2>
    </div>
</div>

<!-- ================= GOVERNMENT APPROVALS ================= -->
<div class="card mb-4 border shadow-sm">
    <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="card-title mb-0">Government Approvals</h3>

            <a href="{{ route('legal.report.create', ['company' => $company]) }}"
               class="btn btn-danger">
                + Add
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">Sr</th>
                        <th>Approval Type</th>
                        <th>License No</th>
                        <th>Expiry Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($governmentApprovals as $i => $approval)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $approval->type->name ?? '—' }}</td>
                            <td>{{ $approval->license_number ?? '—' }}</td>
                         <td>
@php
    $expiry = $approval->expiry_date
        ? Carbon::parse($approval->expiry_date)
        : null;

    $today = Carbon::today();

    $class = '';
    $blink = '';

    if ($expiry) {
        if ($expiry->isPast()) {
            $class = 'text-danger fw-bold';
            $blink = 'blink';
        } elseif ($expiry->diffInDays($today) <= 30) {
            $class = 'text-warning fw-bold';
            $blink = 'blink';
        } else {
            $class = 'text-dark';
        }
    }
@endphp

@if($expiry)
    <span class="{{ $class }} {{ $blink }}">
        {{ $expiry->format('d-m-Y') }}
    </span>
@else
    —
@endif
</td>


                            <td>
                                @if($approval->document_path)
                                    <a href="{{ asset($approval->document_path) }}"
                                       class="btn btn-sm btn-primary" target="_blank">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ asset($approval->document_path) }}"
                                       download
                                       class="btn btn-sm btn-success">
                                        <i class="fa fa-download"></i>
                                    </a>
                                @else
                                    —
                                @endif
                                 <a href="{{ route('legal.report.edit', ['company' => $company, 'id'=>$approval->id ]) }}"
       class="btn btn-sm btn-warning">
        <i class="fa fa-edit"></i>
    </a>

    <form action="{{ route('legal.report.destroy', ['company' => $company, 'id'=>$approval->id]) }}"
      method="POST"
      class="delete-form d-inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger">
        <i class="fa fa-trash"></i>
    </button>
</form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No Government Approvals Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= STAFF DOCUMENTS ================= -->
<div class="card mb-4 border shadow-sm">
    <div class="card-body">
        <h3 class="card-title mb-3">Staff Documents</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">Sr</th>
                        <th>Staff Name</th>
                        <th>Role</th>
                        <th>Document Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staffDocuments as $i => $doc)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $doc->staff_name ?? '—' }}</td>
                            <td>{{ $doc->role_id ?? '—' }}</td>
                            <td>{{ $doc->document_type ?? '—' }}</td>
                            <td>
                                @if($doc->document_path)
                                <a href="{{ asset($doc->document_path) }}"
                                   class="btn btn-sm btn-primary" target="_blank">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ asset($doc->document_path) }}"
                                   download
                                   class="btn btn-sm btn-success">
                                    <i class="fa fa-download"></i>
                                </a>
                                @else
                                    —
                                @endif
                                <a href="{{ route('staff.document.edit' , ['company' => $company, 'id'=>$doc->id ]) }}"
       class="btn btn-sm btn-warning">
        <i class="fa fa-edit"></i>
    </a>

    <form action="{{ route('staff.document.destroy', ['company' => $company, 'id'=>$doc->id]) }}"
      method="POST"
      class="delete-form d-inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger">
        <i class="fa fa-trash"></i>
    </button>
</form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No Staff Documents Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= DOCUMENTS ================= -->
<div class="card mb-4 border shadow-sm">
    <div class="card-body">
        <h3 class="card-title mb-3">Calibration</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">Sr</th>
                        <th>Machine Name</th>
                        <th>Calibration Done On</th>
                        <th>Calibration Expiry</th>
                        <th>Calibration Done By</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($Calibrations as $i => $calibration)
                        <tr>
                            <td>{{ $i + 1 }}</td>

                            <td>{{ $calibration->machine_name ?? '—' }}</td>

                            <td>
                                {{ $calibration->calibration_done_on
                                    ? \Carbon\Carbon::parse($calibration->calibration_done_on)->format('d-m-Y')
                                    : '—'
                                }}
                            </td>

                            <td>
                                {{ $calibration->calibration_expiry
                                    ? \Carbon\Carbon::parse($calibration->calibration_expiry)->format('d-m-Y')
                                    : '—'
                                }}
                            </td>

                            <td>{{ $calibration->calibration_done_by ?? '—' }}</td>

                            <td>
                                @if($calibration->calibration_document)
                                    <a href="{{ asset($calibration->calibration_document) }}"
                                       class="btn btn-sm btn-primary"
                                       target="_blank">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ asset($calibration->calibration_document) }}"
                                       download
                                       class="btn btn-sm btn-success">
                                        <i class="fa fa-download"></i>
                                    </a>
                                @else
                                    —
                                @endif
                                
                                 <a href="{{ route('calibration.edit',  ['company' => $company, 'id'=>$calibration->id ]) }}"
       class="btn btn-sm btn-warning">
        <i class="fa fa-edit"></i>
    </a>

    <form action="{{ route('calibration.destroy', ['company' => $company, 'id'=>$calibration->id]) }}"
      method="POST"
      class="delete-form d-inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger">
        <i class="fa fa-trash"></i>
    </button>
</form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No Calibration Records Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= QC REPORTS ================= -->
<!-- ================= QC REPORTS ================= -->
<!--<div class="card mt-4">-->
<!--    <div class="card-body">-->

<!--        <div class="d-flex justify-content-between align-items-center mb-3">-->
<!--            <h3 class="card-title mb-0">QC Reports</h3>-->
<!--        </div>-->

<!--        <div class="table-responsive">-->
<!--            <table class="table table-bordered table-striped text-center">-->
<!--                <thead class="table-dark">-->
<!--                    <tr>-->
<!--                        <th>#</th>-->
<!--                        <th>CBC</th>-->
<!--                        <th>Culture Report</th>-->
<!--                        <th>FFP Coagulation Factor</th>-->
<!--                        <th>Created At</th>-->
<!--                        <th>Action</th>-->
<!--                    </tr>-->
<!--                </thead>-->

<!--                <tbody>-->
<!--                    @forelse($QcReports as $i => $qc)-->
<!--                        <tr>-->
<!--                            <td>{{ $i + 1 }}</td>-->

<!--                            {{-- CBC --}}-->
<!--                            <td>-->
<!--                                @if($qc->cbc)-->
<!--                                    <a href="{{ asset($qc->cbc) }}"-->
<!--                                       target="_blank"-->
<!--                                       class="btn btn-sm btn-primary me-1"-->
<!--                                       title="View CBC">-->
<!--                                        <i class="fa fa-eye"></i>-->
<!--                                    </a>-->

<!--                                    <a href="{{ asset($qc->cbc) }}"-->
<!--                                       download-->
<!--                                       class="btn btn-sm btn-success"-->
<!--                                       title="Download CBC">-->
<!--                                        <i class="fa fa-download"></i>-->
<!--                                    </a>-->
<!--                                @else-->
<!--                                    —-->
<!--                                @endif-->
<!--                            </td>-->

<!--                            {{-- Culture Report --}}-->
<!--                            <td>-->
<!--                                @if($qc->culture_report)-->
<!--                                    <a href="{{ asset($qc->culture_report) }}"-->
<!--                                       target="_blank"-->
<!--                                       class="btn btn-sm btn-primary me-1"-->
<!--                                       title="View Culture Report">-->
<!--                                        <i class="fa fa-eye"></i>-->
<!--                                    </a>-->

<!--                                    <a href="{{ asset($qc->culture_report) }}"-->
<!--                                       download-->
<!--                                       class="btn btn-sm btn-success"-->
<!--                                       title="Download Culture Report">-->
<!--                                        <i class="fa fa-download"></i>-->
<!--                                    </a>-->
<!--                                @else-->
<!--                                    —-->
<!--                                @endif-->
<!--                            </td>-->

<!--                            {{-- FFP Coagulation Factor --}}-->
<!--                            <td>-->
<!--                                @if($qc->ffp_coagulation_factor)-->
<!--                                    <a href="{{ asset($qc->ffp_coagulation_factor) }}"-->
<!--                                       target="_blank"-->
<!--                                       class="btn btn-sm btn-primary me-1"-->
<!--                                       title="View FFP Coagulation Factor">-->
<!--                                        <i class="fa fa-eye"></i>-->
<!--                                    </a>-->

<!--                                    <a href="{{ asset($qc->ffp_coagulation_factor) }}"-->
<!--                                       download-->
<!--                                       class="btn btn-sm btn-success"-->
<!--                                       title="Download FFP Coagulation Factor">-->
<!--                                        <i class="fa fa-download"></i>-->
<!--                                    </a>-->
<!--                                @else-->
<!--                                    —-->
<!--                                @endif-->
<!--                            </td>-->

<!--                            {{-- Created At --}}-->
<!--                            <td>-->
<!--                                {{ $qc->created_at ? $qc->created_at->format('d-m-Y') : '—' }}-->
<!--                            </td>-->

<!--                            {{-- Actions --}}-->
<!--                            <td>-->
<!--                                <a href="{{ route('qc.report.edit', ['company' => $company, 'id' => $qc->id]) }}"-->
<!--                                   class="btn btn-sm btn-warning"-->
<!--                                   title="Edit">-->
<!--                                    <i class="fa fa-edit"></i>-->
<!--                                </a>-->

<!--                                <form action="{{ route('qc.report.destroy', ['company' => $company, 'id' => $qc->id]) }}"-->
<!--                                      method="POST"-->
<!--                                      class="d-inline">-->
<!--                                    @csrf-->
<!--                                    @method('DELETE')-->
<!--                                    <button class="btn btn-sm btn-danger" title="Delete">-->
<!--                                        <i class="fa fa-trash"></i>-->
<!--                                    </button>-->
<!--                                </form>-->
<!--                            </td>-->
<!--                        </tr>-->
<!--                    @empty-->
<!--                        <tr>-->
<!--                            <td colspan="6">No QC Reports Found</td>-->
<!--                        </tr>-->
<!--                    @endforelse-->
<!--                </tbody>-->
<!--            </table>-->
<!--        </div>-->

<!--    </div>-->
<!--</div>-->
<!-- ================= NEW QC REPORTS ================= -->
<div class="card mb-4 border shadow-sm" id="qcReportsSection" style="scroll-margin-top: 100px;">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="card-title mb-0"> QC Reports</h3>

            <a href="{{ route('legal.report.create', ['company' => $company]) }}#qcReportsFormSection"
               class="btn btn-danger">
                + Add
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">Sr</th>
                        <th>Report Name</th>
                        <th>Expiry Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($NewQcReports as $i => $report)
                    <tr>
                        <td>{{ $i + 1 }}</td>

                        <td>{{ $report->report_name ?? '—' }}</td>

                        {{-- EXPIRY DATE WITH BLINK --}}
                        <td>
@php
    $expiry = $report->expiry_date
        ? \Carbon\Carbon::parse($report->expiry_date)
        : null;

    $today = \Carbon\Carbon::today();
    $class = '';
    $blink = '';

    if ($expiry) {
        if ($expiry->isPast()) {
            $class = 'text-danger fw-bold';
            $blink = 'blink';
        } elseif ($expiry->diffInDays($today) <= 30) {
            $class = 'text-warning fw-bold';
            $blink = 'blink';
        } else {
            $class = 'text-dark';
        }
    }
@endphp

@if($expiry)
    <span class="{{ $class }} {{ $blink }}">
        {{ $expiry->format('d-m-Y') }}
    </span>
@else
    —
@endif
                        </td>

                        {{-- DOCUMENT --}}
                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                @if($report->report_file)
                                    <a href="{{ asset($report->report_file) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-primary"
                                       title="View">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <a href="{{ asset($report->report_file) }}"
                                       download
                                       class="btn btn-sm btn-success"
                                       title="Download">
                                        <i class="fa fa-download"></i>
                                    </a>
                                @endif

                                <a href="{{ route('newqc.edit', ['company'=>$company,'id'=>$report->id]) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('newqc.delete', ['company'=>$company,'id'=>$report->id]) }}"
                                      method="POST"
                                      class="delete-form m-0 p-0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No New QC Reports Found</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


</div>
<x-footer />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "This record will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    });
</script>
@endif

</div>
</div>   