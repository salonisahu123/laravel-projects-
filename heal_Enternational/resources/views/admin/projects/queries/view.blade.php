@extends('admin.layouts.app')

@section('title', 'Query Details')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/project.css') }}">
<style>
      .query-detail-page {
        padding: 8px 6px 30px;
    }

    .query-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 22px;
    }

    .query-breadcrumb {
        font-size: 13px;
        color: #8792a2;
        margin-bottom: 8px;
    }

    .query-breadcrumb a {
        color: #8792a2;
        text-decoration: none;
    }

    .query-breadcrumb i {
        font-size: 11px;
        margin: 0 7px;
        color: #a6afbc;
    }

    .query-title {
        color: #12233d;
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .query-subtitle {
        color: #7d8999;
        font-size: 14px;
        margin: 0;
    }

    .query-back-btn {
        background: #273348;
        color: #fff !important;
        border-radius: 5px;
        padding: 10px 16px;
        font-size: 13px;
        border: 0;
    }

    .query-back-btn:hover {
        background: #1c2636;
    }

    .query-summary-card,
    .query-workflow-card,
    .query-section-card,
    .query-info-card {
        background: #fff;
        border: 1px solid #e3e8ef;
        border-radius: 7px;
        box-shadow: 0 2px 8px rgba(31, 45, 61, 0.04);
    }

    .query-summary-card {
        display: flex;
        align-items: stretch;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .summary-item {
        padding: 20px 25px;
        min-width: 190px;
        flex: 1;
    }

    .summary-item + .summary-item {
        border-left: 1px solid #edf0f4;
    }

    .summary-label {
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-size: 11px;
        color: #8491a2;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .summary-value {
        display: block;
        color: #172b4d;
        font-weight: 700;
        font-size: 14px;
    }

    .status-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        padding: 7px 12px;
        border-radius: 20px;
    }

    .status-open {
        background: #fff1f1;
        color: #c0392b;
    }

    .status-client {
        background: #eef6ff;
        color: #2474bd;
    }

    .status-progress {
        background: #fff7e7;
        color: #a46b09;
    }

    .status-submitted {
        background: #edf8f0;
        color: #17864a;
    }

    .status-closed {
        background: #edf0f3;
        color: #4f5d6c;
    }

    .query-workflow-card {
        padding: 22px 25px;
        margin-bottom: 22px;
    }

    .workflow-title {
        color: #172b4d;
        font-weight: 700;
        font-size: 18px;
        margin: 0 0 4px;
    }

    .workflow-subtitle {
        color: #8a96a6;
        font-size: 13px;
        margin: 0 0 25px;
    }

    .workflow-row {
        display: flex;
        align-items: center;
        width: 100%;
    }

    .workflow-step {
        display: flex;
        align-items: center;
        min-width: 175px;
    }

    .workflow-icon {
        height: 40px;
        width: 40px;
        border-radius: 50%;
        background: #e8edf3;
        color: #7e8a99;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 11px;
        font-size: 15px;
    }

    .workflow-step.active .workflow-icon {
        background: #263348;
        color: #fff;
    }

    .workflow-step.done .workflow-icon {
        background: #53a92c;
        color: #fff;
    }

    .workflow-step strong {
        color: #172b4d;
        font-size: 13px;
        font-weight: 700;
        display: block;
        white-space: nowrap;
    }

    .workflow-step span {
        color: #8995a5;
        display: block;
        font-size: 12px;
        margin-top: 2px;
    }

    .workflow-line {
        height: 2px;
        background: #e1e6ec;
        flex: 1;
        margin: 0 16px;
    }

    .workflow-line.done {
        background: #53a92c;
    }

    .query-section-card {
        overflow: hidden;
        margin-bottom: 20px;
    }

    .query-section-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e9edf2;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .section-heading {
        display: flex;
        align-items: center;
    }

    .section-icon {
        height: 44px;
        width: 44px;
        border-radius: 7px;
        background: #edf3e9;
        color: #53a92c;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
        font-size: 17px;
    }

    .section-icon.dark {
        background: #edf0f4;
        color: #38465c;
    }

    .section-icon.warning {
        background: #fff6e8;
        color: #b77b10;
    }

    .section-icon.success {
        background: #edf8f0;
        color: #279457;
    }

    .section-heading h5 {
        font-size: 16px;
        color: #172b4d;
        font-weight: 700;
        margin: 0 0 3px;
    }

    .section-heading p {
        color: #8a96a6;
        font-size: 12px;
        margin: 0;
    }

    .section-date {
        background: #f6f8fa;
        color: #6f7c8d;
        font-size: 12px;
        padding: 7px 10px;
        border-radius: 5px;
        font-weight: 600;
    }

    .query-section-body {
        padding: 20px;
    }

    .content-label {
        display: block;
        color: #7f8b9b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .content-box {
        border: 1px solid #edf0f4;
        border-radius: 7px;
        background: #fbfcfd;
        padding: 16px;
        color: #27374f;
        font-size: 14px;
        line-height: 1.7;
    }

    .file-card {
        border: 1px solid #e7ebf0;
        border-radius: 7px;
        padding: 13px 14px;
        margin-top: 15px;
        display: flex;
        align-items: center;
    }

    .file-card-icon {
        height: 38px;
        width: 38px;
        border-radius: 6px;
        background: #f1f4f7;
        color: #536174;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
    }

    .file-card-content {
        flex: 1;
    }

    .file-card-content strong {
        display: block;
        color: #26364d;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .file-card-content small {
        color: #8995a5;
        font-size: 11px;
    }

    .file-btn {
        border: 1px solid #d7dee6;
        background: #fff;
        color: #35445b;
        font-weight: 600;
        font-size: 12px;
        padding: 7px 11px;
    }

    .file-btn:hover {
        background: #273348;
        color: #fff;
        border-color: #273348;
    }

    .empty-box {
        border: 1px dashed #d9e0e8;
        background: #fafbfd;
        border-radius: 7px;
        padding: 18px;
        display: flex;
        align-items: center;
    }

    .empty-box-icon {
        height: 39px;
        width: 39px;
        border-radius: 50%;
        background: #eef2f5;
        color: #7b8797;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
    }

    .empty-box strong {
        display: block;
        color: #4a586b;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .empty-box p {
        color: #8a96a6;
        font-size: 12px;
        margin: 0;
    }

    .query-form-label {
        color: #33445b;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .query-textarea,
    .query-file-input {
        border: 1px solid #dce3eb;
        border-radius: 5px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .query-textarea:focus,
    .query-file-input:focus {
        border-color: #53a92c;
    }

    .review-ready-box {
        border: 1px solid #dbeedc;
        background: #f3fbf4;
        color: #357644;
        border-radius: 7px;
        padding: 14px;
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .review-ready-box i {
        font-size: 19px;
        margin-right: 10px;
    }

    .review-ready-box strong {
        display: block;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .review-ready-box p {
        margin: 0;
        font-size: 12px;
    }

    .query-info-card {
        padding: 20px;
    }

    .info-card-title {
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
        border-bottom: 1px solid #e9edf2;
        padding-bottom: 15px;
        margin-bottom: 5px;
    }

    .info-card-title i {
        color: #607089;
        margin-right: 7px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 0;
        border-bottom: 1px solid #f0f2f5;
        gap: 10px;
    }

    .info-row:last-child {
        border-bottom: 0;
    }

    .info-row span {
        color: #8b97a7;
        font-size: 12px;
    }

    .info-row strong {
        color: #26364d;
        font-size: 12px;
        font-weight: 700;
        text-align: right;
    }

    .workflow-note {
        color: #6f7d8e;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    @media (max-width: 991px) {
        .query-topbar {
            flex-direction: column;
            gap: 14px;
        }

        .query-summary-card {
            flex-wrap: wrap;
        }

        .summary-item {
            min-width: 50%;
        }

        .summary-item:nth-child(odd) {
            border-left: 0;
        }

        .workflow-row {
            display: block;
        }

        .workflow-step {
            margin-bottom: 15px;
        }

        .workflow-line {
            width: 2px;
            height: 24px;
            margin: -7px 0 -7px 19px;
        }
    }
    
</style>
@endpush

@php
    use App\Helpers\PermissionHelper;

    $project = \App\Models\Project::find($query->project_id);

    $raisedByUser = $query->raised_by
        ? \App\Models\User::find($query->raised_by)
        : null;

    $clientRespondedBy = $query->client_responded_by
        ? \App\Models\User::find($query->client_responded_by)
        : null;

    $staffReviewedBy = $query->staff_remarks_by
        ? \App\Models\User::find($query->staff_remarks_by)
        : null;

    $portalSubmittedBy = $query->responded_by
        ? \App\Models\User::find($query->responded_by)
        : null;

    $isProjectLocked = in_array(
    $project->status ?? null,
    ['completed', 'rejected']
    );

    $statusMap = [
        'open' => ['label' => 'Open', 'class' => 'status-open'],
        'client_response_received' => ['label' => 'Client Response Received', 'class' => 'status-client'],
        'response_in_progress' => ['label' => 'Response In Progress', 'class' => 'status-progress'],
        'submitted' => ['label' => 'Submitted to Portal', 'class' => 'status-submitted'],
        'closed' => ['label' => 'Closed', 'class' => 'status-closed'],
    ];

    $currentStatus = $statusMap[$query->status] ?? [
        'label' => ucwords(str_replace('_', ' ', $query->status)),
        'class' => 'status-open',
    ];
@endphp

@if(
    PermissionHelper::hasPermission('Query Management', 'view_all') ||
    PermissionHelper::hasPermission('Query Management', 'view_own')
)

@section('content')

<div class="container-fluid query-detail-page">

    <div class="query-topbar">

        <div>
            <div class="query-breadcrumb">
                <a href="{{ route('admin.projects.index') }}">Projects</a>
                <i class="fa fa-angle-right"></i>
                <a href="{{ route('admin.projects.show', $query->project_id) }}">Queries</a>
                <i class="fa fa-angle-right"></i>
                <strong>Query Details</strong>
            </div>

            <h3 class="query-title">{{ $query->query_title }}</h3>

            <p class="query-subtitle">
                Review authority query, client clarification, internal verification, and portal submission.
            </p>
        </div>

        <a href="{{ route('admin.projects.show', $query->project_id) }}"
           class="btn query-back-btn">
            <i class="fa fa-arrow-left mr-1"></i>
            Back to Project
        </a>

    </div>

    <div class="query-summary-card">

        <div class="summary-item">
            <span class="summary-label">Current Status</span>
            <span class="status-badge {{ $currentStatus['class'] }}">
                {{ $currentStatus['label'] }}
            </span>
        </div>

        <div class="summary-item">
            <span class="summary-label">Raised On</span>
            <strong class="summary-value">
                {{ $query->raised_at ? \Carbon\Carbon::parse($query->raised_at)->format('d M Y, h:i A') : '-' }}
            </strong>
        </div>

        <div class="summary-item">
            <span class="summary-label">Project</span>
            <strong class="summary-value">
                {{ $project->project_name ?? 'Project Not Available' }}
            </strong>
        </div>

    </div>

    <div class="query-workflow-card">

        <h5 class="workflow-title">Query Resolution Workflow</h5>

        <p class="workflow-subtitle">
            Track the complete response process from authority query to portal submission.
        </p>

        <div class="workflow-row">

            <div class="workflow-step done">
                <div class="workflow-icon">
                    <i class="fa fa-exclamation"></i>
                </div>

                <div>
                    <strong>Authority Query</strong>
                    <span>Raised</span>
                </div>
            </div>

            <div class="workflow-line {{ $query->client_response_text ? 'done' : '' }}"></div>

            <div class="workflow-step {{ $query->client_response_text ? 'done' : '' }}">
                <div class="workflow-icon">
                    <i class="fa fa-user"></i>
                </div>

                <div>
                    <strong>Client Response</strong>
                    <span>{{ $query->client_response_text ? 'Received' : 'Pending' }}</span>
                </div>
            </div>

            <div class="workflow-line {{ $query->staff_remarks ? 'done' : '' }}"></div>

            <div class="workflow-step {{ $query->staff_remarks ? 'done' : '' }}">
                <div class="workflow-icon">
                    <i class="fa fa-check"></i>
                </div>

                <div>
                    <strong>Staff Review</strong>
                    <span>{{ $query->staff_remarks ? 'Completed' : 'Pending' }}</span>
                </div>
            </div>

            <div class="workflow-line {{ $query->response_text ? 'done' : '' }}"></div>

            <div class="workflow-step {{ $query->response_text ? 'done' : '' }}">
                <div class="workflow-icon">
                    <i class="fa fa-paper-plane"></i>
                </div>

                <div>
                    <strong>Portal Submission</strong>
                    <span>{{ $query->response_text ? 'Submitted' : 'Pending' }}</span>
                </div>
            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-lg-8">

            {{-- Authority Query --}}
            <div class="query-section-card">

                <div class="query-section-header">

                    <div class="section-heading">
                        <div class="section-icon dark">
                            <i class="fa fa-building"></i>
                        </div>

                        <div>
                            <h5>Authority Query</h5>
                            <p>Query received from government authority</p>
                        </div>
                    </div>

                    <span class="section-date">
                        {{ $query->raised_at ? \Carbon\Carbon::parse($query->raised_at)->format('d M Y') : '-' }}
                    </span>

                </div>

                <div class="query-section-body">

                    <span class="content-label">Query Details</span>

                    <div class="content-box" style="white-space: pre-line;">
                        {{ $query->query_text }}
                    </div>

                    @if($query->query_attachment)
                        <div class="file-card">

                            <div class="file-card-icon">
                                <i class="fa fa-file-pdf"></i>
                            </div>

                            <div class="file-card-content">
                                <strong>Authority Query Attachment</strong>
                                <small>Official query document received from authority</small>
                            </div>

                            <a href="{{ asset($query->query_attachment) }}"
                               target="_blank"
                               class="btn file-btn">
                                <i class="fa fa-eye mr-1"></i>
                                View File
                            </a>

                        </div>
                    @endif

                </div>

            </div>

            {{-- Client Response --}}
            <div class="query-section-card">

                <div class="query-section-header">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="fa fa-user"></i>
                        </div>

                        <div>
                            <h5>Client Response</h5>
                            <p>Clarification and supporting documents from client</p>
                        </div>
                    </div>

                    <span class="section-date">
                        {{ $query->client_responded_at ? \Carbon\Carbon::parse($query->client_responded_at)->format('d M Y') : 'Pending' }}
                    </span>

                </div>

                <div class="query-section-body">

                    @if($query->client_response_text)

                        <span class="content-label">Client Clarification</span>

                        <div class="content-box" style="white-space: pre-line;">
                            {{ $query->client_response_text }}
                        </div>

                        @if($query->client_response_attachment)
                            <div class="file-card">

                                <div class="file-card-icon">
                                    <i class="fa fa-file-alt"></i>
                                </div>

                                <div class="file-card-content">
                                    <strong>Client Supporting Document</strong>
                                    <small>Document submitted by client for this clarification</small>
                                </div>

                                <a href="{{ asset($query->client_response_attachment) }}"
                                   target="_blank"
                                   class="btn file-btn">
                                    <i class="fa fa-eye mr-1"></i>
                                    View File
                                </a>

                            </div>
                        @endif

                    @else

                        <div class="empty-box">
                            <div class="empty-box-icon">
                                <i class="fa fa-clock-o"></i>
                            </div>

                            <div>
                                <strong>Waiting for client response</strong>
                                <p>Client has not yet submitted clarification or supporting documents.</p>
                            </div>
                        </div>

                    @endif

                </div>

            </div>

            {{-- Staff Review --}}
            <div class="query-section-card">

                <div class="query-section-header">

                    <div class="section-heading">
                        <div class="section-icon warning">
                            <i class="fa fa-check-circle"></i>
                        </div>

                        <div>
                            <h5>Internal Staff Review</h5>
                            <p>Internal verification before official portal submission</p>
                        </div>
                    </div>

                    <span class="section-date">
                        {{ $query->staff_remarks_at ? \Carbon\Carbon::parse($query->staff_remarks_at)->format('d M Y') : 'Pending' }}
                    </span>

                </div>

                <div class="query-section-body">

                    @if($query->staff_remarks)

                        <span class="content-label">Internal Review Remarks</span>

                        <div class="content-box" style="white-space: pre-line;">
                            {{ $query->staff_remarks }}
                        </div>

                   @elseif(
                        $query->client_response_text &&
                        PermissionHelper::hasPermission('Query Management', 'respond_query') &&
                        !$isProjectLocked
                    )

                        <form action="{{ route('admin.projects.queries.staffRemarks', $query->id) }}"
                              method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="query-form-label">Internal Staff Remarks</label>

                                <textarea name="staff_remarks"
                                          rows="5"
                                          class="form-control query-textarea"
                                          placeholder="Review client clarification and add internal verification remarks..."
                                          required></textarea>
                            </div>

                            <button type="submit" class="btn btn-dark px-4">
                                <i class="fa fa-save mr-1"></i>
                                Save Internal Review
                            </button>

                        </form>

                    @elseif(!$query->client_response_text)

                        <div class="empty-box">
                            <div class="empty-box-icon">
                                <i class="fa fa-lock"></i>
                            </div>

                            <div>
                                <strong>Staff review is locked</strong>
                                <p>Internal review will be available after client response is received.</p>
                            </div>
                        </div>

                    @else

                        <div class="empty-box">
                            <div class="empty-box-icon">
                                <i class="fa fa-ban"></i>
                            </div>

                            <div>
                                <strong>Access restricted</strong>
                                <p>You do not have permission to add internal staff remarks.</p>
                            </div>
                        </div>

                    @endif

                </div>

            </div>

            {{-- Portal Submission --}}
            <div class="query-section-card">

                <div class="query-section-header">

                    <div class="section-heading">
                        <div class="section-icon success">
                            <i class="fa fa-paper-plane"></i>
                        </div>

                        <div>
                            <h5>Final Portal Submission</h5>
                            <p>Official response submitted to government authority portal</p>
                        </div>
                    </div>

                    <span class="section-date">
                        {{ $query->responded_at ? \Carbon\Carbon::parse($query->responded_at)->format('d M Y') : 'Not Submitted' }}
                    </span>

                </div>

                <div class="query-section-body">

                    @if($query->response_text)

                        <span class="content-label">Final Submitted Response</span>

                        <div class="content-box" style="white-space: pre-line;">
                            {{ $query->response_text }}
                        </div>

                        @if($query->response_attachment)
                            <div class="file-card">

                                <div class="file-card-icon">
                                    <i class="fa fa-file-pdf"></i>
                                </div>

                                <div class="file-card-content">
                                    <strong>Portal Submission Attachment</strong>
                                    <small>Final document submitted with authority response</small>
                                </div>

                                <a href="{{ asset($query->response_attachment) }}"
                                   target="_blank"
                                   class="btn file-btn">
                                    <i class="fa fa-eye mr-1"></i>
                                    View File
                                </a>

                            </div>
                        @endif

                   @elseif(
                    $query->client_response_text &&
                    $query->staff_remarks &&
                    PermissionHelper::hasPermission('Query Management', 'respond_query') &&
                    !$isProjectLocked
                )

                        <div class="review-ready-box">
                            <i class="fa fa-check-circle"></i>

                            <div>
                                <strong>Ready for portal submission</strong>
                                <p>Client response and internal staff review are complete.</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.projects.queries.response', $query->id) }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="query-form-label">Final Portal Response</label>

                                <textarea name="response_text"
                                          rows="5"
                                          class="form-control query-textarea"
                                          placeholder="Enter final official response for authority portal..."
                                          required></textarea>
                            </div>

                            <div class="form-group mb-4">
                                <label class="query-form-label">Supporting Attachment</label>

                                <input type="file"
                                       name="response_attachment"
                                       class="form-control query-file-input">

                                <small class="text-muted">
                                    Upload final revised drawing, calculation sheet, compliance report, or supporting document.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success px-4">
                                <i class="fa fa-paper-plane mr-1"></i>
                                Submit to Portal
                            </button>

                        </form>

                    @elseif(!$query->client_response_text)

                        <div class="empty-box">
                            <div class="empty-box-icon">
                                <i class="fa fa-lock"></i>
                            </div>

                            <div>
                                <strong>Portal submission is locked</strong>
                                <p>Client clarification must be received before final portal response can be submitted.</p>
                            </div>
                        </div>

                    @elseif(!$query->staff_remarks)

                        <div class="empty-box">
                            <div class="empty-box-icon">
                                <i class="fa fa-lock"></i>
                            </div>

                            <div>
                                <strong>Staff review pending</strong>
                                <p>Final portal response will be available after internal staff review is completed.</p>
                            </div>
                        </div>

                    @else

                        <div class="empty-box">
                            <div class="empty-box-icon">
                                <i class="fa fa-ban"></i>
                            </div>

                            <div>
                                <strong>Access restricted</strong>
                                <p>You do not have permission to submit the final portal response.</p>
                            </div>
                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- Right Side Query Information --}}
        <div class="col-lg-4">

            <div class="query-info-card">

                <h5 class="info-card-title">
                    <i class="fa fa-info-circle"></i>
                    Query Information
                </h5>

                <div class="info-row">
                    <span>Project</span>
                    <strong>{{ $project->project_name ?? '-' }}</strong>
                </div>

                <div class="info-row">
                    <span>Raised By</span>
                    <strong>{{ $raisedByUser->name ?? 'System' }}</strong>
                </div>

                <div class="info-row">
                    <span>Client Response</span>
                    <strong>
                        {{ $clientRespondedBy ? $clientRespondedBy->name : 'Pending' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>Staff Review</span>
                    <strong>
                        {{ $staffReviewedBy ? $staffReviewedBy->name : 'Pending' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>Portal Submitted By</span>
                    <strong>
                        {{ $portalSubmittedBy ? $portalSubmittedBy->name : 'Pending' }}
                    </strong>
                </div>

            </div>

            <div class="query-info-card mt-4">

                <h5 class="info-card-title">
                    <i class="fa fa-lightbulb-o"></i>
                    Workflow Note
                </h5>

                <p class="workflow-note">
                    The final authority response should be submitted only after the client provides clarification and the assigned staff completes internal verification.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection

@else

@section('content')
<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i>
            Access Denied
        </h5>
        You do not have permission to view queries.
    </div>
</div>
@endsection

@endif