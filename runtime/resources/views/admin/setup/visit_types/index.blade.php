@extends('layouts.master')

@section('title')
Visit Punch Options
@endsection

@section('css')

<link rel="stylesheet" href="{{ asset('/assets/admin/css/business.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet">

<style>
.btn-soft-primary {
    background-color: #E1EFFE;
    color: #1A56DB;
    border: none;
}
.btn-soft-primary:hover {
    background-color: #C3DDFD;
    color: #1A56DB;
}
.btn-soft-danger {
    background-color: #fbe6ec;
    color: #de4463;
    border: none;
}
.btn-soft-danger:hover {
    background-color: #f7ced8;
    color: #de4463;
}
.btn-primary-custom {
    background-color: #1A56DB;
    border-color: #1A56DB;
    color: white;
}
.btn-primary-custom:hover {
    background-color: #1e4baf;
    border-color: #1e4baf;
    color: white;
}
</style>

@endsection

@section('content')

<div class="helpdesk-header">
    <div class="breadcrumb-section">
        <span>Setup</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Master Setup</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Visit Punch Options</span>
    </div>

    <div class="header-content mb-4">
        <div class="header-left">
            <h4>Visit Punch Options</h4>
            <p class="text-muted mb-0">Add or edit visit types and configure visit punch options</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <!-- Visit Types Column -->
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold text-dark fs-16">Visit Types</h5>
            <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addVisitTypeModal">
                <i class="ri-add-line"></i> Add New
            </button>
        </div>
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 border-bottom-0 text-muted fs-12 fw-semibold">NAME</th>
                                <th class="px-4 py-3 border-bottom-0 text-end text-muted fs-12 fw-semibold">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visitTypes as $visitType)
                            <tr>
                                <td class="px-4 py-3 text-dark fw-medium">{{ $visitType->name }}</td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <button class="btn btn-sm btn-soft-primary rounded-circle editVisitTypeBtn d-flex align-items-center justify-content-center" data-id="{{ $visitType->id }}" data-name="{{ $visitType->name }}" style="width: 32px; height: 32px; padding: 0;">
                                            <i class="ri-pencil-fill"></i>
                                        </button>
                                        <form action="{{ route('visit-types.destroy', $visitType->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; padding: 0;" onclick="return confirm('Are you sure you want to delete this Visit Type?')">
                                                <i class="ri-delete-bin-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-4 text-muted">No Visit Types Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Visit Options Column -->
    <div class="col-md-5">
        <h5 class="mb-3 fw-bold invisible fs-16">Spacer</h5>
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 text-dark">Visit Options</h6>
                
                <form id="visitOptionsForm">
                    @csrf
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_mandatory" name="is_mandatory" {{ $visitPunchOption->is_mandatory ? 'checked' : '' }}>
                        <label class="form-check-label text-dark fw-medium" for="is_mandatory">
                            Visit information is mandatory
                        </label>
                    </div>

                    <div id="mandatory_fields_container" style="display: {{ $visitPunchOption->is_mandatory ? 'block' : 'none' }}; margin-left: 1.5rem;">
                        <p class="text-muted mb-3 fs-13">Select mandatory fields</p>
                        
                        @php
                            $selectedFields = $visitPunchOption->mandatory_fields ?? [];
                        @endphp

                        <div class="form-check mb-2">
                            <input class="form-check-input mandatory-field" type="checkbox" value="Visit Type" id="field_visit_type" {{ in_array('Visit Type', $selectedFields) ? 'checked' : '' }}>
                            <label class="form-check-label text-dark" for="field_visit_type">Visit Type</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input mandatory-field" type="checkbox" value="Business Name" id="field_business" {{ in_array('Business Name', $selectedFields) ? 'checked' : '' }}>
                            <label class="form-check-label text-dark" for="field_business">Business Name</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input mandatory-field" type="checkbox" value="Contact Person" id="field_contact" {{ in_array('Contact Person', $selectedFields) ? 'checked' : '' }}>
                            <label class="form-check-label text-dark" for="field_contact">Contact Person</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input mandatory-field" type="checkbox" value="Phone Number" id="field_phone" {{ in_array('Phone Number', $selectedFields) ? 'checked' : '' }}>
                            <label class="form-check-label text-dark" for="field_phone">Phone Number</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input mandatory-field" type="checkbox" value="Email" id="field_email" {{ in_array('Email', $selectedFields) ? 'checked' : '' }}>
                            <label class="form-check-label text-dark" for="field_email">Email</label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Visit Type Modal -->

<div class="modal fade" id="addVisitTypeModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="{{ route('visit-types.store') }}"
                method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Add Visit Type
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Visit Type Name
                        </label>

                        <input type="text"
                            name="name"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        class="btn btn-primary">

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- Edit Visit Type Modal -->

<div class="modal fade" id="editVisitTypeModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="editForm"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Visit Type
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Visit Type Name
                        </label>

                        <input type="text"
                            id="edit_name"
                            name="name"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        class="btn btn-primary">

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@section('script')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<script>

$(document).ready(function () {

    $(document).on('click', '.editVisitTypeBtn', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');

        $('#edit_name').val(name);

        $('#editForm').attr(
            'action',
            "{{ url('business/setup/master/visit-types') }}/" + id
        );

        $('#editVisitTypeModal').modal('show');
    });

    // Toggle mandatory fields container
    $('#is_mandatory').on('change', function() {
        if ($(this).is(':checked')) {
            $('#mandatory_fields_container').slideDown(200);
        } else {
            $('#mandatory_fields_container').slideUp(200);
        }
        saveVisitOptions();
    });

    // Save options when any checkbox changes
    $('.mandatory-field').on('change', function() {
        saveVisitOptions();
    });

    function saveVisitOptions() {
        let isMandatory = $('#is_mandatory').is(':checked') ? 1 : 0;
        let mandatoryFields = [];
        
        if (isMandatory) {
            $('.mandatory-field:checked').each(function() {
                mandatoryFields.push($(this).val());
            });
        }

        $.ajax({
            url: "{{ route('visit-types.options') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                is_mandatory: isMandatory,
                mandatory_fields: mandatoryFields
            },
            success: function(response) {
                // Optionally show a small toast or log success
                console.log('Options saved successfully');
            },
            error: function(xhr) {
                console.error('Failed to save options');
            }
        });
    }

});

</script>

@endsection