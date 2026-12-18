@extends('admin.layouts.app')

@section('title', 'Project Details')

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(
    PermissionHelper::hasPermission('Projects', 'view_all') ||
    PermissionHelper::hasPermission('Projects', 'view_own')
)

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Project Details',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('admin.dashboard')],
['name' => 'Projects', 'url' => route('admin.projects.index')],
['name' => 'Details']
]
])

<div class="content-wrapper">
    
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@php
    $isProjectLocked = in_array($project->status, ['completed', 'rejected']);
@endphp

@if($isProjectLocked)
    <div class="alert alert-{{ $project->status === 'completed' ? 'success' : 'danger' }} d-flex justify-content-between align-items-center">
        <div>
            <strong>
                <i class="fa fa-lock mr-1"></i>
                {{ $project->status === 'completed' ? 'Project Completed & Locked' : 'Project Rejected & Locked' }}
            </strong>
            <br>
            <small>
                {{ $project->status === 'completed'
                    ? 'This project is completed. All project actions are read-only.'
                    : 'This project is rejected. Reopen the project before making any changes.' }}
            </small>
        </div>
    </div>
@endif

<div class="row">
<div class="col-lg-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="card-title mb-1">
            {{ $project->project_name }}
        </h4>
        <small class="text-muted">
            {{ $project->project_type }}
        </small>
    </div>

    <a href="{{ route('admin.projects.index') }}" class="btn btn-dark">
        <i class="fa fa-arrow-left"></i> Back
    </a>
</div>

{{-- STATUS CARDS --}}
<div class="row mb-4">
    @php
        $cards = [
            'Project Status' => ucfirst(str_replace('_',' ',$project->status)),
            'Current Stage' => $project->stageRelation->stage_name ?? '-',
            'Company' => $project->company->name ?? '-',
            'Completion Date' => $project->expected_completion_date
                ? \Carbon\Carbon::parse($project->expected_completion_date)->format('d M Y')
                : '-'
        ];
    @endphp

    @foreach($cards as $title => $value)
    <div class="col-md-3">
        <div class="card border-left-primary shadow-sm">
            <div class="card-body">
                <h6 class="text-muted mb-1">{{ $title }}</h6>
                <h5 class="mb-0">{{ $value }}</h5>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- TABS --}}

<ul class="nav nav-tabs mb-4" id="projectTabs" role="tablist">

    <li class="nav-item">
        <a class="nav-link active" data-toggle="tab" href="#overview">
            Project Info
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#assigned_staff">
            Assigned Staff
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#workflow">
            Workflow
        </a>
    </li>
    
@if(
    $project->stage_id >= 7 &&
    (
        PermissionHelper::hasPermission('Query Management', 'view_all') ||
        PermissionHelper::hasPermission('Query Management', 'view_own')
    )
)
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#queries">
            Queries
        </a>
    </li>
@endif


@if(
    PermissionHelper::hasPermission('Document Management', 'view_all') ||
    PermissionHelper::hasPermission('Document Management', 'view_own')
)
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#documents">
            Documents
        </a>
    </li>
@endif    

@if(
    PermissionHelper::hasPermission('Task Management', 'view_all') ||
    PermissionHelper::hasPermission('Task Management', 'view_own')
)
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#tasks">
            Tasks
        </a>
    </li>
@endif     

    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#messages">
            Messages
        </a>
    </li>

@if(
    PermissionHelper::hasPermission('Portal Credentials', 'view_all') ||
    PermissionHelper::hasPermission('Portal Credentials', 'view_own')
)
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#credentials">
            Portal Credentials
        </a>
    </li>
@endif     

@if(
    $project->project_type === 'EC' &&
    (
        PermissionHelper::hasPermission('Forms', 'view_all') ||
        PermissionHelper::hasPermission('Forms', 'view_own')
    )
)
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#forms">
            Forms
        </a>
    </li>
@endif

@if(PermissionHelper::hasPermission('Audit Logs', 'view_all'))
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#audit">
            Audit Logs
        </a>
    </li>
@endif     

</ul>

<div class="tab-content">

    @include('admin.projects.partials.overview')
    @include('admin.projects.partials.assigned_staff')
    @include('admin.projects.partials.workflow')
    @include('admin.projects.partials.queries')
    @include('admin.projects.partials.documents')
    @include('admin.projects.partials.tasks')
    @include('admin.projects.partials.messages')
    @include('admin.projects.partials.credentials')
    @include('admin.projects.partials.forms')
    @include('admin.projects.partials.audit')

</div>

</div>
</div>
</div>
</div>
</div>


@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view projects.
    </div>
</div>

@endif

@endsection

@push('scripts')

<script>
$(document).ready(function () {

    const tabStorageKey = 'projectActionTab_{{ $project->id }}';

    // Action submit ke baad saved tab sirf ek baar open hoga
    const savedTab = sessionStorage.getItem(tabStorageKey);

    if (savedTab && $('.nav-tabs a[href="' + savedTab + '"]').length) {
        $('.nav-tabs a[href="' + savedTab + '"]').tab('show');

        // Refresh/View par next time first tab open hoga
        sessionStorage.removeItem(tabStorageKey);
    }

    // Tabs click properly work kare
    $(document).on('click', '#projectTabs a[data-toggle="tab"]', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });

    // Form submit se pehle current tab temporarily save kare
    $(document).on('submit', '.tab-content form', function () {
        const activeTab = $('#projectTabs .nav-link.active').attr('href');

        if (activeTab) {
            sessionStorage.setItem(tabStorageKey, activeTab);
        }
    });

});
</script>

<script>
$(document).on('click', '#generate-form-btn', function () {
    $('#generateFormModal')
        .css('display', 'block')
        .addClass('show');

    $('body').addClass('modal-open');

    if ($('.modal-backdrop').length === 0) {
        $('body').append('<div class="modal-backdrop fade show"></div>');
    }
});

$(document).on('click', '#closeGenerateFormModal, #cancelGenerateFormModal', function () {
    $('#generateFormModal')
        .css('display', 'none')
        .removeClass('show');

    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
});

$(document).on('click', '.modal-backdrop', function () {
    $('#generateFormModal')
        .css('display', 'none')
        .removeClass('show');

    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
});
</script>
@endpush