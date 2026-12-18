@extends('layouts.app')

@section('title', 'Edit Task — ' . $task->title)

@section('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.task-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s ease;
}
.task-hero-container {
    display: flex;
    align-items: center;
    gap: 20px;
}
.task-hero-avatar {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: #ffffff;
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(30, 64, 175, 0.25);
    flex-shrink: 0;
}
.form-section-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.form-section-divider {
    border-top: 1px dashed #e2e8f0;
    margin: 26px 0 20px 0;
}
.form-label-custom {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 5px;
}
.form-control-custom,
.form-select-custom {
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    padding: 9px 13px;
    font-size: 13.5px;
    color: #1e293b;
    background-color: #ffffff;
    transition: all 0.15s ease-in-out;
}
.form-control-custom:focus,
.form-select-custom:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    outline: none;
}
.select2-container--default .select2-selection--single {
    height: 42px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 8px !important;
    padding: 6px 12px !important;
    display: flex !important;
    align-items: center !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
    right: 10px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #1e293b !important;
    font-size: 13.5px !important;
    line-height: normal !important;
    padding-left: 0 !important;
}
.select2-container--default .select2-selection--multiple {
    border: 1px solid #cbd5e1 !important;
    border-radius: 8px !important;
    min-height: 42px !important;
    padding: 4px 8px !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    background-color: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
    color: #1e40af !important;
    border-radius: 6px !important;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    padding: 4px 10px 4px 8px !important;
    margin-top: 5px !important;
    margin-right: 6px !important;
    line-height: normal !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    position: static !important;
    border: none !important;
    background: transparent !important;
    color: #3b82f6 !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    padding: 0 !important;
    margin: 0 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: color 0.15s ease !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #dc2626 !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__display {
    padding: 0 !important;
    color: #1e40af !important;
}
.note-editor.note-frame {
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    overflow: hidden !important;
}
.note-toolbar {
    background-color: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
}
</style>
@endsection

@section('content')

@php
    $initials = strtoupper(mb_substr($task->title, 0, 2));
    $statusLower = strtolower($task->status ?? '');
    $statusBadge = match($statusLower) {
        'complete', 'completed' => 'bg-success-subtle text-success border-success-subtle',
        'in progress', 'in_progress' => 'bg-primary-subtle text-primary border-primary-subtle',
        'pending' => 'bg-warning-subtle text-warning border-warning-subtle',
        'on hold', 'on_hold' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
        default => 'bg-info-subtle text-info border-info-subtle'
    };

    $rawCollaborator = old('collaborator', $task->collaborator);
    $selectedCollaborators = is_array($rawCollaborator) 
        ? $rawCollaborator 
        : (is_string($rawCollaborator) ? (json_decode($rawCollaborator, true) ?: []) : []);
@endphp

<div class="container-fluid px-2 px-md-3">

    {{-- ================= HERO HEADER CARD ================= --}}
    <div class="task-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            
            {{-- Left: Icon & Info --}}
            <div class="task-hero-container min-w-0">
                <div class="task-hero-avatar">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h4 class="mb-0 fw-bold text-dark text-truncate">Edit Task: {{ $task->title }}</h4>
                        <span class="badge {{ $statusBadge }} border px-2 py-1 text-capitalize" style="font-size:11px;">
                            {{ $task->status ?: 'Pending' }}
                        </span>
                        <span class="badge bg-light text-muted border font-monospace" style="font-size:11px;">#TSK-{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <p class="text-muted mb-0 small">
                        <i class="ri-checkbox-circle-line text-primary me-1"></i>
                        Scope: <span class="fw-semibold text-dark text-capitalize">{{ $task->related_to }}</span>
                        @if($task->project)
                            &bull; Project: <span class="fw-semibold text-primary">{{ $task->project->project_name }}</span>
                        @endif
                        @if($task->to_date)
                            &bull; Due: {{ \Carbon\Carbon::parse($task->to_date)->format('d M Y') }}
                        @endif
                    </p>
                </div>
            </div>

            {{-- Right: Navigation Buttons --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if(Route::has('tasks.show'))
                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-outline-primary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-eye-line"></i> View Task
                </a>
                @endif
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-arrow-left-line"></i> All Tasks
                </a>
            </div>

        </div>
    </div>

    {{-- Error Banner --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-danger-subtle shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="ri-error-warning-fill fs-5 text-danger"></i>
                <strong class="text-danger">Please fix the following validation errors:</strong>
            </div>
            <ul class="mb-0 ps-4 small text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ================= MAIN EDIT FORM ================= --}}
    <div class="task-card p-4 p-md-4 mb-4">
        <form action="{{ route('tasks.update', $task->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ================= SECTION 1: TASK IDENTITY & SCOPE ================= --}}
            <div class="form-section-title">
                <i class="ri-task-line text-primary fs-5"></i> 1. Task Identity &amp; Scope
            </div>

            <div class="row g-3">
                <!-- Title -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-font-size text-primary"></i> Task Title <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" class="form-control form-control-custom @error('title') is-invalid @enderror" 
                           value="{{ old('title', $task->title) }}" required placeholder="e.g. Implement user login API">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Related To -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-node-tree text-primary"></i> Related To <span class="text-danger">*</span>
                    </label>
                    <select name="related_to" id="related_to" class="form-select form-select-custom @error('related_to') is-invalid @enderror" required>
                        <option value="">-- Select Scope --</option>
                        <option value="project" {{ old('related_to', $task->related_to) == 'project' ? 'selected' : '' }}>Project</option>
                        <option value="other" {{ old('related_to', $task->related_to) == 'other' ? 'selected' : '' }}>Other / General</option>
                    </select>
                    @error('related_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Select Project (Conditional) -->
                <div class="col-12 {{ old('related_to', $task->related_to) == 'project' ? '' : 'd-none' }}" id="projectDropdown">
                    <div class="p-3 border rounded-3 bg-light">
                        <label class="form-label-custom mb-2">
                            <i class="ri-folder-3-line text-primary"></i> Select Associated Project <span class="text-danger">*</span>
                        </label>
                        <select name="project_id" class="form-select select2 @error('project_id') is-invalid @enderror" style="width:100%;">
                            <option value="">-- Choose Project --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->project_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 2: PEOPLE & ASSIGNMENT ================= --}}
            <div class="form-section-title">
                <i class="ri-team-line text-primary fs-5"></i> 2. People &amp; Ownership
            </div>

            <div class="row g-3">
                <!-- Assign To -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-user-star-line text-primary"></i> Assigned Lead / Owner
                    </label>
                    <select name="assign_to" class="form-select select2 @error('assign_to') is-invalid @enderror" style="width:100%;">
                        <option value="" disabled>-- Select User --</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ old('assign_to', $task->assign_to) == $team->id ? 'selected' : '' }}>
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('assign_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Collaborator -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-user-shared-line text-info"></i> Collaborators (Multiple)
                    </label>
                    <select name="collaborator[]" class="form-select select2 @error('collaborator') is-invalid @enderror" multiple style="width:100%;">
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ in_array($team->id, $selectedCollaborators ?? []) ? 'selected' : '' }}>
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('collaborator') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 3: PIPELINE & TIMELINE ================= --}}
            <div class="form-section-title">
                <i class="ri-calendar-event-line text-primary fs-5"></i> 3. Pipeline, Priority &amp; Timeline
            </div>

            <div class="row g-3">
                <!-- Status (Readonly lock) -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-focus-3-line text-danger"></i> Task Status <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-custom bg-light text-capitalize fw-semibold" value="{{ $task->status ?: 'Pending' }}" readonly>
                        <span class="input-group-text bg-light border-start-0 text-muted" title="Status updated via workflow">
                            <i class="ri-lock-line"></i>
                        </span>
                    </div>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Label / Priority -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-price-tag-3-line text-warning"></i> Label / Priority
                    </label>
                    <select name="label_id" class="form-select form-select-custom @error('label_id') is-invalid @enderror">
                        <option value="" disabled>-- Select Label --</option>
                        @foreach($labels as $label)
                            <option value="{{ $label->id }}" {{ old('label_id', $task->label_id) == $label->id ? 'selected' : '' }}>
                                {{ $label->label_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('label_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- From Date -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-calendar-line text-success"></i> From Date
                    </label>
                    <input type="date" name="from_date" class="form-control form-control-custom @error('from_date') is-invalid @enderror" 
                           value="{{ old('from_date', $task->from_date) }}" readonly>
                    @error('from_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- To Date -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-flag-2-line text-danger"></i> To Date (Due)
                    </label>
                    <input type="date" name="to_date" class="form-control form-control-custom @error('to_date') is-invalid @enderror" 
                           value="{{ old('to_date', $task->to_date) }}" readonly>
                    @error('to_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 4: DESCRIPTION & ATTACHMENTS ================= --}}
            <div class="form-section-title">
                <i class="ri-file-text-line text-primary fs-5"></i> 4. Task Description &amp; Attachments
            </div>

            <div class="row g-3">
                <!-- Description -->
                <div class="col-12">
                    <label class="form-label-custom">
                        <i class="ri-edit-2-line text-secondary"></i> Description &amp; Instructions
                    </label>
                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- File Upload -->
                <div class="col-12">
                    <label class="form-label-custom">
                        <i class="ri-upload-2-line text-secondary"></i> Upload Attachments / Screenshots
                    </label>
                    <input type="file" name="file[]" id="fileInput" class="form-control form-control-custom @error('file') is-invalid @enderror" multiple>
                    <div class="form-text text-muted" style="font-size:11px;">You can upload multiple files (Images, Docs, PDF, Zip)</div>
                    @error('file') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <!-- Current Uploaded Files -->
                @if($task->file)
                    @php
                        $files = array_filter(explode(',', $task->file));
                    @endphp
                    @if(count($files))
                        <div class="col-12">
                            <label class="form-label-custom">
                                <i class="ri-attachment-2 text-secondary"></i> Current Files ({{ count($files) }})
                            </label>
                            <div class="d-flex flex-wrap gap-2 p-3 rounded-3 border bg-light">
                                @foreach($files as $file)
                                    <div class="p-2 bg-white rounded-3 border shadow-sm text-center" style="max-width:110px;">
                                        @if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file))
                                            <a href="{{ asset(trim($file)) }}" target="_blank">
                                                <img src="{{ asset(trim($file)) }}" style="width:90px; height:80px; object-fit:cover; border-radius:6px;" class="mb-1">
                                            </a>
                                        @else
                                            <div class="p-3 text-secondary">
                                                <i class="ri-file-text-line fs-2"></i>
                                            </div>
                                        @endif
                                        <div class="text-truncate small text-muted" style="font-size:10.5px;">{{ basename(trim($file)) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Live File Preview -->
                <div class="col-12" id="filePreview" style="display: none;">
                    <label class="form-label-custom">
                        <i class="ri-image-line text-primary"></i> Selected Files Preview
                    </label>
                    <div id="previewContent" class="d-flex flex-wrap gap-2 p-3 rounded-3 border bg-light"></div>
                </div>
            </div>

            {{-- ================= FORM ACTIONS ================= --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-3 border-top">
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold d-inline-flex align-items-center gap-2" style="font-size:13.5px;">
                    <i class="ri-close-line"></i> Cancel
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-semibold d-inline-flex align-items-center gap-2" style="font-size:13.5px;">
                        <i class="ri-check-line"></i> Update Task
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    $('#description').summernote({
        height: 200,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['fontsize']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });

    $('.select2').select2({
        width: '100%'
    });

    $('#related_to').change(function () {
        if ($(this).val() === 'project') {
            $('#projectDropdown').removeClass('d-none');
        } else {
            $('#projectDropdown').addClass('d-none');
        }
    });

    if ($('#related_to').val() === 'project') {
        $('#projectDropdown').removeClass('d-none');
    } else {
        $('#projectDropdown').addClass('d-none');
    }
});

let fileInput = document.getElementById('fileInput');
if (fileInput) {
    fileInput.addEventListener('change', function (e) {
        const files = e.target.files;
        const preview = document.getElementById('filePreview');
        const content = document.getElementById('previewContent');

        content.innerHTML = '';

        if (files.length > 0) {
            preview.style.display = 'block';

            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        content.innerHTML += `
                            <div class="p-1 bg-white rounded border shadow-sm">
                                <img src="${e.target.result}" style="width:85px; height:85px; object-fit:cover; border-radius:6px;">
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    content.innerHTML += `
                        <div class="p-2 px-3 bg-white rounded border shadow-sm d-flex align-items-center gap-2">
                            <i class="ri-file-line text-secondary fs-5"></i>
                            <span class="small text-muted">${file.name}</span>
                        </div>
                    `;
                }
            });
        } else {
            preview.style.display = 'none';
        }
    });
}
</script>
@endsection
