@extends('layouts.app')

@section('title', 'Edit Project — ' . $project->project_name)

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/project.css') }}">
<style>
.project-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s ease;
}
.project-hero-container {
    display: flex;
    align-items: center;
    gap: 20px;
}
.project-hero-avatar {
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
.choices__inner {
    border-radius: 8px !important;
    border: 1px solid #cbd5e1 !important;
    background-color: #ffffff !important;
    min-height: 42px !important;
    padding: 4px 10px !important;
}
.choices__list--multiple .choices__item {
    background-color: #1e40af !important;
    border: 1px solid #1e40af !important;
    border-radius: 6px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    padding: 3px 10px !important;
}
.choices__list--multiple .choices__item.is-highlighted {
    background-color: #1d4ed8 !important;
}
.choices__list--dropdown {
    border-radius: 8px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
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
.scope-checkbox-card {
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.15s ease;
}
.scope-checkbox-card:hover {
    border-color: #3b82f6;
    background: #eff6ff;
}
</style>
@endsection

@section('content')

@php
    $initials = strtoupper(mb_substr($project->project_name, 0, 2));
    $statusName = $project->project_status ?? 'in_progress';
    $statusBadge = match(strtolower($statusName)) {
        'completed'   => 'bg-success-subtle text-success border-success-subtle',
        'in_progress' => 'bg-primary-subtle text-primary border-primary-subtle',
        'on_hold'     => 'bg-warning-subtle text-warning border-warning-subtle',
        'cancelled'   => 'bg-danger-subtle text-danger border-danger-subtle',
        default       => 'bg-info-subtle text-info border-info-subtle'
    };
@endphp

<div class="container-fluid px-2 px-md-3">

    {{-- ================= HERO HEADER CARD ================= --}}
    <div class="project-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            
            {{-- Left: Avatar & Info --}}
            <div class="project-hero-container min-w-0">
                <div class="project-hero-avatar">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h4 class="mb-0 fw-bold text-dark text-truncate">{{ $project->project_name }}</h4>
                        <span class="badge {{ $statusBadge }} border px-2 py-1 text-capitalize" style="font-size:11px;">
                            {{ str_replace('_', ' ', $statusName) }}
                        </span>
                        <span class="badge bg-light text-muted border font-monospace" style="font-size:11px;">#PRJ-{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <p class="text-muted mb-0 small">
                        <i class="ri-folder-3-line text-primary me-1"></i>
                        {{ ucfirst(str_replace('_', ' ', $project->project_category ?? 'General')) }} Domain &bull; 
                        Type: <span class="text-capitalize fw-semibold text-dark">{{ $project->project_type }}</span>
                        @if($project->start_date)
                            &bull; Start: {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}
                        @endif
                    </p>
                </div>
            </div>

            {{-- Right: Navigation Buttons --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-outline-primary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-eye-line"></i> View Project
                </a>
                @if(Route::has('projects.workspace'))
                <a href="{{ route('projects.workspace', $project->id) }}" class="btn btn-outline-info px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-layout-masonry-line"></i> Workspace
                </a>
                @endif
                <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-arrow-left-line"></i> All Projects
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
    <div class="project-card p-4 p-md-4 mb-4">
        <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ================= SECTION 1: PROJECT IDENTITY & DOMAIN ================= --}}
            <div class="form-section-title">
                <i class="ri-folder-info-line text-primary fs-5"></i> 1. Project Identity &amp; Domain
            </div>

            <div class="row g-3">
                <!-- Project Name -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-font-size text-primary"></i> Project Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control form-control-custom @error('project_name') is-invalid @enderror" 
                           name="project_name" value="{{ old('project_name', $project->project_name) }}" required placeholder="e.g. Health Track AI">
                    @error('project_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Project Type -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-building-line text-primary"></i> Project Type <span class="text-danger">*</span>
                    </label>
                    <select class="form-select form-select-custom @error('project_type') is-invalid @enderror" 
                            name="project_type" id="project_type" required>
                        <option value="internal" {{ old('project_type', $project->project_type) == 'internal' ? 'selected' : '' }}>Internal Project</option>
                        <option value="client" {{ old('project_type', $project->project_type) == 'client' ? 'selected' : '' }}>Client Project</option>
                    </select>
                    @error('project_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Client (Conditional) -->
                <div class="col-md-6" id="client_group" style="{{ old('project_type', $project->project_type) == 'client' ? '' : 'display: none;' }}">
                    <label class="form-label-custom">
                        <i class="ri-user-shared-line text-primary"></i> Associated Client <span class="text-danger">*</span>
                    </label>
                    <select class="form-select form-select-custom @error('client_id') is-invalid @enderror" name="client_id" id="client_id">
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Project Category / Domain -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-apps-line text-primary"></i> Project Category (Domain) <span class="text-danger">*</span>
                    </label>
                    <select class="form-select form-select-custom @error('project_category') is-invalid @enderror" 
                            name="project_category" id="project_category" required>
                        <option value="digital_marketing" {{ old('project_category', $project->project_category) == 'digital_marketing' ? 'selected' : '' }}>Digital Marketing (Videos, Posters, Plans)</option>
                        <option value="development" {{ old('project_category', $project->project_category) == 'development' ? 'selected' : '' }}>Development (Web / Mobile App, Modules, APIs, Test Cases)</option>
                        <option value="hr" {{ old('project_category', $project->project_category) == 'hr' ? 'selected' : '' }}>HR (Recruitment, Onboarding, Policies)</option>
                        <option value="other" {{ old('project_category', $project->project_category ?? 'other') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('project_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Development Scope Options (Shown when Category = Development) -->
                <div class="col-12" id="dev_type_group" style="display: none;">
                    <div class="p-3 border rounded-3 bg-light">
                        <label class="form-label-custom mb-2">
                            <i class="ri-code-box-line text-primary"></i> Development Scopes &amp; Components
                        </label>
                        @php
                            $selectedScopes = (array) old('development_scopes', $project->development_scopes ?? []);
                        @endphp
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <label class="scope-checkbox-card d-flex align-items-center gap-2 mb-0" for="edit_scope_static">
                                <input class="form-check-input mt-0" type="checkbox" name="development_scopes[]" value="static_website" id="edit_scope_static" {{ in_array('static_website', $selectedScopes) ? 'checked' : '' }}>
                                <span class="fw-semibold small"><i class="ri-pages-line text-secondary me-1"></i> Static Website</span>
                            </label>

                            <label class="scope-checkbox-card d-flex align-items-center gap-2 mb-0" for="edit_scope_dynamic">
                                <input class="form-check-input mt-0" type="checkbox" name="development_scopes[]" value="dynamic_website" id="edit_scope_dynamic" {{ in_array('dynamic_website', $selectedScopes) || in_array('web', $selectedScopes) ? 'checked' : '' }}>
                                <span class="fw-semibold small"><i class="ri-global-line text-primary me-1"></i> Dynamic Website</span>
                            </label>

                            <label class="scope-checkbox-card d-flex align-items-center gap-2 mb-0" for="edit_scope_web_mobile">
                                <input class="form-check-input mt-0" type="checkbox" name="development_scopes[]" value="website_mobile_app" id="edit_scope_web_mobile" {{ in_array('website_mobile_app', $selectedScopes) ? 'checked' : '' }}>
                                <span class="fw-semibold small"><i class="ri-device-line text-success me-1"></i> Website + Mobile Application</span>
                            </label>

                            <label class="scope-checkbox-card d-flex align-items-center gap-2 mb-0" for="edit_scope_only_mobile">
                                <input class="form-check-input mt-0" type="checkbox" name="development_scopes[]" value="only_mobile_app" id="edit_scope_only_mobile" {{ in_array('only_mobile_app', $selectedScopes) || in_array('mobile_app', $selectedScopes) ? 'checked' : '' }}>
                                <span class="fw-semibold small"><i class="ri-smartphone-line text-info me-1"></i> Only Mobile Application</span>
                            </label>

                            <label class="scope-checkbox-card d-flex align-items-center gap-2 mb-0" for="edit_scope_software">
                                <input class="form-check-input mt-0" type="checkbox" name="development_scopes[]" value="only_software" id="edit_scope_software" {{ in_array('only_software', $selectedScopes) || in_array('other', $selectedScopes) ? 'checked' : '' }}>
                                <span class="fw-semibold small"><i class="ri-computer-line text-warning me-1"></i> Only Software</span>
                            </label>
                        </div>
                        <small class="text-muted d-block" style="font-size:11.5px;">Selecting <strong>Website + Mobile Application</strong> or <strong>Only Mobile Application</strong> unlocks mobile screens, API tracks, and dual Git repository link fields.</small>

                        {{-- Smart Git Repository Links for Development Projects --}}
                        <div class="row g-3 mt-2 pt-2 border-top">
                            <div class="col-md-6" id="edit_git_web_repo_box">
                                <label class="form-label-custom" id="edit_git_web_repo_label">
                                    <i class="ri-git-branch-line text-primary me-1"></i> Website / Software Git Repository Link
                                </label>
                                <input type="text" name="git_repo_url" class="form-control form-control-custom" value="{{ old('git_repo_url', $project->git_repo_url) }}" placeholder="https://github.com/org/project-web-repo">
                            </div>
                            <div class="col-md-6" id="edit_git_mobile_repo_box" style="display:none;">
                                <label class="form-label-custom">
                                    <i class="ri-smartphone-line text-info me-1"></i> Mobile Application Git Repository Link
                                </label>
                                <input type="text" name="git_mobile_repo_url" class="form-control form-control-custom" value="{{ old('git_mobile_repo_url', $project->git_mobile_repo_url) }}" placeholder="https://github.com/org/project-mobile-app">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 2: TIMELINE & PRIORITY ================= --}}
            <div class="form-section-title">
                <i class="ri-calendar-event-line text-primary fs-5"></i> 2. Timeline &amp; Priority
            </div>

            <div class="row g-3">
                <!-- Start Date -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-calendar-line text-success"></i> Start Date <span class="text-danger">*</span>
                    </label>
                    <input type="date" class="form-control form-control-custom @error('start_date') is-invalid @enderror" 
                           name="start_date" value="{{ old('start_date', $project->start_date) }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Deadline -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-flag-2-line text-danger"></i> Deadline Date <span class="text-danger">*</span>
                    </label>
                    <input type="date" class="form-control form-control-custom @error('deadline') is-invalid @enderror" 
                           name="deadline" value="{{ old('deadline', $project->deadline) }}" required>
                    @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Label / Priority -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-price-tag-3-line text-warning"></i> Label / Priority
                    </label>
                    <select class="form-select form-select-custom @error('label_id') is-invalid @enderror" name="label_id">
                        <option value="">Select Label</option>
                        @foreach($labels as $label)
                            <option value="{{ $label->id }}" {{ old('label_id', $project->label_id) == $label->id ? 'selected' : '' }}>
                                {{ $label->label_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('label_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 3: TEAM ASSIGNMENT ================= --}}
            <div class="form-section-title">
                <i class="ri-team-line text-primary fs-5"></i> 3. Team Assignment &amp; Ownership
            </div>

            <div class="row g-3">
                <!-- Assign Type -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-user-settings-line text-primary"></i> Assign Type <span class="text-danger">*</span>
                    </label>
                    <select class="form-select form-select-custom @error('assign_type') is-invalid @enderror" 
                            name="assign_type" id="assign_type" required>
                        <option value="">Select Type</option>
                        <option value="members" {{ old('assign_type', $project->assign_type) == 'members' ? 'selected' : '' }}>Individual Members</option>
                        <option value="team" {{ old('assign_type', $project->assign_type) == 'team' ? 'selected' : '' }}>Predefined Team</option>
                    </select>
                    @error('assign_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Team Select (Conditional) -->
                <div class="col-md-8" id="team_group" style="display:none;">
                    <label class="form-label-custom">
                        <i class="ri-group-line text-primary"></i> Select Team
                    </label>
                    <select class="form-select form-select-custom @error('team_id') is-invalid @enderror" name="team_id" id="team_id">
                        <option value="">Select Team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team_id', $teamId) == $team->id ? 'selected' : '' }}>
                                {{ $team->team_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('team_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Members Multi-Select (Conditional) -->
                <div class="col-md-8" id="members_group" style="display:none;">
                    <label class="form-label-custom">
                        <i class="ri-user-follow-line text-primary"></i> Assigned Members
                    </label>
                    @php
                        $selectedMembers = [];
                        if (old('assign_type', $project->assign_type) == 'members') {
                            $selectedMembers = old('member_ids', $project->members->pluck('id')->toArray());
                        }
                    @endphp
                    <select class="form-control @error('member_ids') is-invalid @enderror"
                            name="member_ids[]" id="member_ids" multiple data-choices data-choices-removeItem>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ in_array($member->id, $selectedMembers) ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('member_ids') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    @error('member_ids.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 4: DESCRIPTION & ATTACHMENTS ================= --}}
            <div class="form-section-title">
                <i class="ri-file-text-line text-primary fs-5"></i> 4. Description &amp; Attachments
            </div>

            <div class="row g-3">
                <!-- Description -->
                <div class="col-12">
                    <label class="form-label-custom">
                        <i class="ri-edit-2-line text-secondary"></i> Project Summary &amp; Scope Details
                    </label>
                    <textarea id="description" class="form-control @error('description') is-invalid @enderror"
                              name="description">{{ old('description', $project->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Project File Upload -->
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-upload-2-line text-secondary"></i> Upload New Project File / Document
                    </label>
                    <input type="file" class="form-control form-control-custom" name="project_file" id="project_file">
                    <div class="form-text text-muted" style="font-size:11px;">PDF, Word, Excel, Images, Zip (Leave empty to keep current file)</div>
                </div>

                <!-- Current Uploaded File -->
                @if($project->project_file)
                <div class="col-md-6">
                    <label class="form-label-custom">
                        <i class="ri-attachment-2 text-secondary"></i> Current Attached File
                    </label>
                    <div class="d-flex align-items-center justify-content-between p-2 px-3 border rounded-3 bg-light">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <div class="rounded-circle bg-white text-primary border shadow-sm p-2 d-flex align-items-center justify-content-center" style="width:36px; height:36px; flex-shrink:0;">
                                <i class="ri-file-text-fill fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-semibold text-dark text-truncate small" style="max-width:240px;">
                                    {{ basename($project->project_file) }}
                                </div>
                                <small class="text-muted" style="font-size:11px;">Active Document</small>
                            </div>
                        </div>
                        <div>
                            <a href="{{ asset($project->project_file) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size:12px;">
                                <i class="ri-external-link-line me-1"></i> View
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Live File Preview -->
                <div class="col-12">
                    <div id="filePreview" class="pt-2"></div>
                </div>
            </div>

            {{-- ================= FORM ACTIONS ================= --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-3 border-top">
                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold d-inline-flex align-items-center gap-2" style="font-size:13.5px;">
                    <i class="ri-close-line"></i> Cancel
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-semibold d-inline-flex align-items-center gap-2" style="font-size:13.5px;">
                        <i class="ri-check-line"></i> Update Project
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection

@section('script')
<script src="{{ asset('assets/js/project.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    let assignType = document.getElementById('assign_type');
    let teamGroup = document.getElementById('team_group');
    let membersGroup = document.getElementById('members_group');

    function toggleAssign() {
        if (!assignType) return;
        if (assignType.value === 'team') {
            if (teamGroup) teamGroup.style.display = 'block';
            if (membersGroup) membersGroup.style.display = 'none';
        } else if (assignType.value === 'members') {
            if (teamGroup) teamGroup.style.display = 'none';
            if (membersGroup) membersGroup.style.display = 'block';
        } else {
            if (teamGroup) teamGroup.style.display = 'none';
            if (membersGroup) membersGroup.style.display = 'none';
        }
    }

    if (assignType) {
        assignType.addEventListener('change', toggleAssign);
        toggleAssign();
    }

    let catEl = document.getElementById('project_category');
    let devTypeGroup = document.getElementById('dev_type_group');

    function updateEditGitFields() {
        const webMobile = document.getElementById('edit_scope_web_mobile');
        const onlyMobile = document.getElementById('edit_scope_only_mobile');
        const staticEl = document.getElementById('edit_scope_static');
        const dynamicEl = document.getElementById('edit_scope_dynamic');
        const softEl = document.getElementById('edit_scope_software');
        const mobileBox = document.getElementById('edit_git_mobile_repo_box');
        const webLabel = document.getElementById('edit_git_web_repo_label');

        const hasMobile = (webMobile && webMobile.checked) || (onlyMobile && onlyMobile.checked);
        const isOnlyMobile = (onlyMobile && onlyMobile.checked)
            && !(webMobile && webMobile.checked)
            && !(staticEl && staticEl.checked)
            && !(dynamicEl && dynamicEl.checked)
            && !(softEl && softEl.checked);

        if (mobileBox) mobileBox.style.display = hasMobile ? 'block' : 'none';
        if (webLabel) {
            webLabel.innerHTML = isOnlyMobile
                ? '<i class="ri-server-line text-primary me-1"></i> Backend / API Git Repository Link (Optional)'
                : '<i class="ri-git-branch-line text-primary me-1"></i> Website / Software Git Repository Link';
        }
    }

    document.querySelectorAll('input[name="development_scopes[]"]').forEach(cb => {
        cb.addEventListener('change', updateEditGitFields);
    });

    function toggleDevType() {
        if (!catEl || !devTypeGroup) return;
        devTypeGroup.style.display = (catEl.value === 'development') ? 'block' : 'none';
        updateEditGitFields();
    }

    if (catEl) {
        catEl.addEventListener('change', toggleDevType);
        toggleDevType();
    }
});
</script>
@endsection
