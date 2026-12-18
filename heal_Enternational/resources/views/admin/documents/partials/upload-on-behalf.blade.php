@extends('admin.layouts.app')

@section('title','Upload Document On Behalf')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Document Management', 'upload_on_behalf'))

@section('content')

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

                        <div class="form-group">
                            <label>
                                Project
                                <span class="text-danger">*</span>
                            </label>

                            <select name="project_id"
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

                        <div class="form-group">
                            <label>
                                Document
                                <span class="text-danger">*</span>
                            </label>

                            <select name="document_id"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Select Document
                                </option>

                                @foreach($documents as $document)

                                    <option value="{{ $document->id }}">
                                        {{ $document->document_name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>
                                File
                                <span class="text-danger">*</span>
                            </label>

                            <input type="file"
                                   name="file"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required>

                            <small class="text-muted">
                                PDF, JPG, JPEG, PNG (Max 25 MB)
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Remarks</label>

                            <textarea name="remarks"
                                      class="form-control"
                                      rows="3"></textarea>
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
        You do not have permission to upload documents on behalf.
    </div>
</div>

@endif

@endsection