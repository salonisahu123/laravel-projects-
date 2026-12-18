@extends('admin.layouts.app')

@section('title', 'Upload On Behalf')

@php
    use App\Helpers\PermissionHelper;
@endphp

@section('content')

@if(PermissionHelper::hasPermission('Document Management', 'upload_on_behalf'))

@include('admin.partials.breadcrumb', [
'title' => 'Upload Document On Behalf',
'breadcrumb' => [
    ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['name' => 'Documents', 'url' => route('admin.documents.index')],
    ['name' => 'Upload On Behalf']
]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-md-8 mx-auto">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        Upload Document On Behalf Of Client
                    </h5>
                </div>

                <form action="{{ route('admin.documents.project.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="card-body">

                        {{-- PROJECT --}}
                        <div class="form-group">

                            <label>
                                Project
                                <span class="text-danger">*</span>
                            </label>

                            <select name="project_id"
                                    id="project_id"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Select Project
                                </option>

                                @foreach($projects as $project)

                                    <option value="{{ $project->id }}">
                                        {{ $project->project_name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- DOCUMENT --}}
                        <div class="form-group">

                            <label>
                                Document
                                <span class="text-danger">*</span>
                            </label>

                            <select name="document_id"
                                    id="document_id"
                                    class="form-control"
                                    required>

                                <option value="">
                                    First Select Project
                                </option>

                            </select>

                            <small class="text-muted">
                                Only Not Uploaded and Rejected documents are shown.
                            </small>

                        </div>

                        {{-- FILE --}}
                        <div class="form-group">

                            <label>
                                Upload File
                                <span class="text-danger">*</span>
                            </label>

                            <input type="file"
                                   name="file"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required>

                            <small class="text-muted">
                                Allowed Formats: PDF, JPG, JPEG, PNG (Max Size 25 MB)
                            </small>

                        </div>

                    </div>

                    <div class="card-footer bg-white">

                        <button type="submit"
                                class="btn btn-success">
                            Upload Document
                        </button>

                        <a href="{{ route('admin.documents.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">

    <div class="alert alert-danger">
        You do not have permission to upload documents.
    </div>

</div>

@endif

@endsection

@push('scripts')

<script>

$(document).ready(function () {

    $('#project_id').change(function () {

        let projectId = $(this).val();

        $('#document_id').html(
            '<option value="">Loading Documents...</option>'
        );

        if(projectId === '')
        {
            $('#document_id').html(
                '<option value="">First Select Project</option>'
            );

            return;
        }

        $.ajax({

            url: "{{ route('admin.documents.project.documents', 'PROJECT_ID') }}"
                    .replace('PROJECT_ID', projectId),

            type: 'GET',

            success: function(response)
            {
                let options =
                    '<option value="">Select Document</option>';

                if(response.length === 0)
                {
                    options =
                        '<option value="">No Pending Documents Found</option>';
                }

                $.each(response, function(index, doc){

                    options +=
                        '<option value="'+doc.id+'">' +
                        doc.document_name +
                        ' (' + doc.status.toUpperCase() + ')' +
                        '</option>';

                });

                $('#document_id').html(options);
            },

            error: function()
            {
                $('#document_id').html(
                    '<option value="">Unable To Load Documents</option>'
                );
            }

        });

    });

});

</script>

@endpush