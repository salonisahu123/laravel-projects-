<style>
    .fa { color:#fff; }


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

@php
use App\Helpers\PermissionHelper;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<body>
<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
    <div class="container-fluid">

        <div class="card">
        <div class="card-body">

            <h4 class="card-title mb-3">Edit QC Report</h4>

            <form method="POST"
                  action="{{ route('qc.report.update', ['company' => $company, 'id' => $approval->id]) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="row mb-4">

                    {{-- CBC --}}
                    <div class="col-md-4">
                        <label class="form-label">CBC</label>

                        @if($approval->cbc)
                            <div class="mb-2">
                                <a href="{{ asset($approval->cbc) }}" target="_blank"
                                   class="btn btn-sm btn-primary me-1">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <a href="{{ asset($approval->cbc) }}" download
                                   class="btn btn-sm btn-success">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                        @endif

                        <input type="file" name="cbc" class="form-control">

                        @error('cbc')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Culture Report --}}
                    <div class="col-md-4">
                        <label class="form-label">Culture Report</label>

                        @if($approval->culture_report)
                            <div class="mb-2">
                                <a href="{{ asset($approval->culture_report) }}" target="_blank"
                                   class="btn btn-sm btn-primary me-1">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <a href="{{ asset($approval->culture_report) }}" download
                                   class="btn btn-sm btn-success">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                        @endif

                        <input type="file" name="culture_report" class="form-control">

                        @error('culture_report')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- FFP Coagulation Factor --}}
                    <div class="col-md-4">
                        <label class="form-label">FFP Coagulation Factor</label>

                        @if($approval->ffp_coagulation_factor)
                            <div class="mb-2">
                                <a href="{{ asset($approval->ffp_coagulation_factor) }}" target="_blank"
                                   class="btn btn-sm btn-primary me-1">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <a href="{{ asset($approval->ffp_coagulation_factor) }}" download
                                   class="btn btn-sm btn-success">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                        @endif

                        <input type="file" name="ffp_coagulation_factor" class="form-control">

                        @error('ffp_coagulation_factor')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('legal.report.index', ['company' => $company]) }}" class="btn btn-secondary">
                        Back
                    </a>

                    <button class="btn btn-primary px-4">Save</button>
                </div>

            </form>

        </div>
        </div>

    </div>
    <x-footer />
    </div>

</div>
</body>
