
@extends('admin.layouts.app')

@section('title', 'Edit Form')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Forms', 'edit_form'))

@section('content')

@php
    $data = is_array($form->form_data)
        ? $form->form_data
        : json_decode($form->form_data, true);

    $data = $data ?? [];

    $isEcProject = ($form->project->project_type ?? '') === 'EC';
   
    $isInfrastructureProject = $isEcProject &&
    (($form->project->ec_project_classification ?? '') === 'infrastructure');

    $developerFields = [
        'Name of the project & applicant',
        'Project proponent name along with complete postal address',
        'Type of the project',
        'T & CP permission along with approved Map',
        'All copy of Land-Ownership Documents',
        'Gram Panchayat / Nagar Nigam Building Permission',
        'Permission for Municipal Solid Waste disposal',
        'Permission for Municipal Water Supply',
        'Permission for disposal extra treated water',
        'Total Project Cost',
        'Detailed project report for each scheme',
        'Fire Safety Provision Details',
        'Fire station distance verification',
        'Demand Draft Details',
        'Authorization letter for Environment Consultant',
        'Company Letter Head',
        'Aadhar Card and PAN Card of Project Proponent',
    ];

    $architectFields = [
        'Complete total plot area description with floor/block wise B/UP area',
        'Project location map with coordinates',
        'Site layout Plan map',
        'Landscape map with area description',
        'Plumbing map with STP location details',
        'Car parking area statement and map',
        'Proposed Road width',
        'Proposed building drawing with section/elevation',
        'Proposed layout of percolation wells',
        'Location of STP / Recharge Pits / Water Tanks / MSW points',
        'Fire Tender Movement Plan',
        'Fire Fighting Maps for all blocks',
        'Traffic Circulation Layout Map',
        'Total Power Requirement & Consumption Load',
        'No. of D.G. Sets with specification',
        'D.G. Sets Location',
        'Structure and Earthquake Resistance Certificate',
        'Land contour plan map',
        'Soil Test Report',
        'Estimated construction period',
    ];

    $developerDefaults = [
        trim(($data['project_name'] ?? '') . ' - ' . ($data['client_name'] ?? '')),
        trim(($data['client_name'] ?? '') . ', ' . ($data['company_address'] ?? '')),
        $data['project_type'] ?? '',
        '', '', '', '', '', '', '', '', '', '', '', '', '', '',
    ];

    $architectDefaults = array_fill(0, count($architectFields), '');

    $developerUploadIndexes = [3,4,5,6,7,8,10,11,12,13,14,15,16];
    $architectNoUploadIndexes = [6,13,19];
@endphp

@include('admin.partials.breadcrumb', [
    'title' => 'Edit Form',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Projects', 'url' => route('admin.projects.index')],
        ['name' => 'Edit Form']
    ]
])

<div class="content-wrapper">

    {{-- Forms are only applicable for EC projects --}}
  
    @if(
        !$isEcProject ||
        ($form->form_type === 'form_1a' && !$isInfrastructureProject)
    )
        <div class="alert alert-danger">
            <i class="fa fa-ban"></i>
    
            @if(!$isEcProject)
                Form 1 and Form 1A are only applicable for EC projects.
            @else
                Form 1A is only applicable for EC Infrastructure Development projects.
            @endif
        </div>
    @else

    <form action="{{ route('admin.projects.forms.update', $form->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        {{-- HEADER --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">

                <div>
                    <h5 class="mb-0">
                        Edit {{ strtoupper(str_replace('_', ' ', $form->form_type)) }} Portal Draft
                    </h5>

                    <small class="text-muted">
                        Prepare and review this draft before entering final details on the Ministry PARIVESH portal.
                    </small>
                </div>

                <div>
                    <a href="{{ route('admin.projects.forms.view', $form->id) }}"
                       class="btn btn-info btn-sm">
                        <i class="fa fa-eye"></i> Preview
                    </a>

                    <a href="{{ route('admin.projects.show', $form->project_id) }}"
                       class="btn btn-dark btn-sm">
                        <i class="fa fa-arrow-left"></i> Back To Project
                    </a>
                </div>

            </div>
        </div>

        {{-- FORM INFORMATION --}}
        <div class="card shadow-sm border-0 mb-3">

            <div class="card-header bg-white">
                <strong>Portal Draft Information</strong>
                
                <small class="text-muted d-block mt-1"> Final Form 1 / Form 1A submission must be completed on the Ministry PARIVESH portal. </small>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">Form Type</label>

                        <input type="text"
                               class="form-control"
                               value="{{ strtoupper(str_replace('_', ' ', $form->form_type)) }}"
                               readonly>

                        <input type="hidden"
                               name="form_type"
                               value="{{ $form->form_type }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">Project Type</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $form->project->project_type ?? ($data['project_type'] ?? '-') }}"
                               readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-bold">Form Version</label>

                        <input type="text"
                               class="form-control"
                               value="V{{ $form->version ?? 1 }}"
                               readonly>
                    </div>

                    <div class="col-md-12">
                        <label class="fw-bold">Notes</label>

                        <textarea name="notes"
                                  rows="2"
                                  class="form-control"
                                  placeholder="Enter notes">{{ $data['notes'] ?? '' }}</textarea>
                    </div>

                </div>

            </div>

        </div>

        {{-- BASIC DETAILS --}}
        <div class="card shadow-sm border-0 mb-3">

            <div class="card-header bg-white">
                <strong>Auto-filled Basic Details</strong>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Project Name</label>
                        <input type="text"
                               name="project_name"
                               class="form-control"
                               value="{{ $data['project_name'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Project Type</label>
                        <input type="text"
                               name="project_type"
                               class="form-control"
                               value="{{ $data['project_type'] ?? '' }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Company Name</label>
                        <input type="text"
                               name="company_name"
                               class="form-control"
                               value="{{ $data['company_name'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Company Address</label>
                        <input type="text"
                               name="company_address"
                               class="form-control"
                               value="{{ $data['company_address'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Client Name</label>
                        <input type="text"
                               name="client_name"
                               class="form-control"
                               value="{{ $data['client_name'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Client Email</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $data['client_email'] ?? '' }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Client Mobile</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $data['client_mobile'] ?? '' }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">PARIVESH Application ID</label>
                        <input type="text"
                               name="application_id_parivesh"
                               class="form-control"
                               value="{{ $data['application_id_parivesh'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">MPPCB Application ID</label>
                        <input type="text"
                               name="application_id_mppcb"
                               class="form-control"
                               value="{{ $data['application_id_mppcb'] ?? '' }}">
                    </div>

                </div>

            </div>

        </div>

        {{-- FORM 1 --}}
        @if($form->form_type === 'form_1')

            <div class="card shadow-sm border-0 mb-3">

                <div class="card-header bg-white">
                    <strong>Form 1 - Developer Scope</strong>

                    <small class="text-muted d-block mt-1">
                        Form 1 is applicable for this EC project.
                    </small>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">

                            <thead class="bg-light">
                                <tr>
                                    <th width="7%">S.No.</th>
                                    <th>Particular</th>
                                    <th width="45%">Remark / File</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($developerFields as $index => $field)

                                    @php
                                        $savedValue = $data['developer_scope'][$index] ?? null;

                                        if (is_array($savedValue)) {
                                            $savedRemark = $savedValue['remark'] ?? '';
                                            $savedFile = $savedValue['file'] ?? '';
                                        } else {
                                            $savedRemark = $savedValue ?? '';
                                            $savedFile = '';
                                        }

                                        $remarkValue = $savedRemark !== ''
                                            ? $savedRemark
                                            : ($developerDefaults[$index] ?? '');

                                        $needsUpload = in_array($index, $developerUploadIndexes);
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <strong>{{ $field }}</strong>

                                            @if($needsUpload)
                                                <br>
                                                <small class="text-danger">
                                                    Supporting document
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            <textarea name="developer_scope[{{ $index }}][remark]"
                                                      rows="2"
                                                      class="form-control"
                                                      placeholder="Enter remark">{{ $remarkValue }}</textarea>

                                            @if($needsUpload)

                                                <input type="file"
                                                       name="developer_scope_file[{{ $index }}]"
                                                       class="form-control mt-2">

                                                @if($savedFile)
                                                    <a href="{{ asset($savedFile) }}"
                                                       target="_blank"
                                                       class="btn btn-sm btn-outline-primary mt-2">
                                                        <i class="fa fa-file"></i>
                                                        View Uploaded File
                                                    </a>

                                                    <input type="hidden"
                                                           name="developer_scope[{{ $index }}][old_file]"
                                                           value="{{ $savedFile }}">
                                                @endif

                                            @endif
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                </div>

            </div>

        @endif

        {{-- FORM 1A --}}
        @if($form->form_type === 'form_1a' && $isInfrastructureProject)

            <div class="card shadow-sm border-0 mb-3">

                <div class="card-header bg-white">
                    <strong>Form 1A - Architect Scope</strong>

                    
                <small class="text-muted d-block mt-1">
                    Form 1A is applicable only for EC Infrastructure Development projects.
                </small>


                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">

                            <thead class="bg-light">
                                <tr>
                                    <th width="7%">S.No.</th>
                                    <th>Particular</th>
                                    <th width="45%">Remark / File</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($architectFields as $index => $field)

                                    @php
                                        $savedValue = $data['architect_scope'][$index] ?? null;

                                        if (is_array($savedValue)) {
                                            $savedRemark = $savedValue['remark'] ?? '';
                                            $savedFile = $savedValue['file'] ?? '';
                                        } else {
                                            $savedRemark = $savedValue ?? '';
                                            $savedFile = '';
                                        }

                                        $remarkValue = $savedRemark !== ''
                                            ? $savedRemark
                                            : ($architectDefaults[$index] ?? '');

                                        $needsUpload = !in_array($index, $architectNoUploadIndexes);
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <strong>{{ $field }}</strong>

                                            @if($needsUpload)
                                                <br>
                                                <small class="text-danger">
                                                    Supporting document
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            <textarea name="architect_scope[{{ $index }}][remark]"
                                                      rows="2"
                                                      class="form-control"
                                                      placeholder="Enter remark">{{ $remarkValue }}</textarea>

                                            @if($needsUpload)

                                                <input type="file"
                                                       name="architect_scope_file[{{ $index }}]"
                                                       class="form-control mt-2">

                                                @if($savedFile)
                                                    <a href="{{ asset($savedFile) }}"
                                                       target="_blank"
                                                       class="btn btn-sm btn-outline-primary mt-2">
                                                        <i class="fa fa-file"></i>
                                                        View Uploaded File
                                                    </a>

                                                    <input type="hidden"
                                                           name="architect_scope[{{ $index }}][old_file]"
                                                           value="{{ $savedFile }}">
                                                @endif

                                            @endif
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                </div>

            </div>

        @endif

        {{-- BUTTONS --}}
        <div class="card shadow-sm border-0">
            <div class="card-body text-end">

                <a href="{{ route('admin.projects.show', $form->project_id) }}"
                   class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-dark">
                    <i class="fa fa-save"></i>
                    Save Portal Draft
                </button>

            </div>
        </div>

    </form>

    @endif

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i>
            Access Denied
        </h5>
        You do not have permission to edit forms.
    </div>
</div>

@endif

@endsection

