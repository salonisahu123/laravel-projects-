@extends('admin.layouts.app')

@section('title', 'Audit Logs')

@php
use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Audit Logs', 'view_all'))

@section('content')

<div class="content-wrapper">

    @include('admin.partials.breadcrumb', [
        'title' => 'Audit Logs',
        'breadcrumb' => [
            ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['name' => 'Audit Logs']
        ]
    ])

    <div class="card border-0 shadow-sm history-card">

        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 font-weight-bold">Audit Logs</h4>
                    <small class="text-muted">Complete system activity history</small>
                </div>

                <span class="badge badge-success px-3 py-2">
                    {{ $logs->total() }} Records
                </span>
            </div>
        </div>

        <div class="card-body">

            {{-- FILTERS --}}
            <form method="GET" class="mb-4">
                <div class="row">


                  <div class="col-md-12 mb-3 d-flex justify-content-end">
                    <button class="btn btn-success mr-2">
                        <i class="fa fa-filter"></i> Filter
                    </button>

                    <a href="{{ route('admin.audit-logs.index') }}"
                    class="btn btn-dark ms-2">
                        Reset
                    </a>
                </div>

                    <div class="col-md-2 mb-2">
                        <select name="user_id" class="form-control">
                            <option value="">All Users / Clients</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <select name="project_id" class="form-control">
                            <option value="">All Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->project_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <select name="action" class="form-control">
                            <option value="">All Actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $action)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <select name="entity_type" class="form-control">
                            <option value="">All Modules</option>
                            @foreach($entityTypes as $type)
                                <option value="{{ $type }}" {{ request('entity_type') == $type ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <input type="date"
                               name="from_date"
                               value="{{ request('from_date') }}"
                               class="form-control">
                    </div>

                    <div class="col-md-2 mb-2">
                        <input type="date"
                               name="to_date"
                               value="{{ request('to_date') }}"
                               class="form-control">
                    </div>

                </div>
            </form>

            @if($logs->count())

                <div class="history-tree">

                    @foreach($logs as $log)

                        @php
                            $old = is_array($log->old_value) ? $log->old_value : json_decode($log->old_value, true);
                            $new = is_array($log->new_value) ? $log->new_value : json_decode($log->new_value, true);

                            $old = $old ?? [];
                            $new = $new ?? [];

                            $actionTitle = ucwords(str_replace('_', ' ', $log->action));

                            $summary = $actionTitle . ' completed successfully.';

                            if($log->action == 'project_staff_reassigned'){
                                $summary = 'Project staff reassigned.';
                                if(!empty($new['assigned_staff_names'])){
                                    $summary = 'Project reassigned to ' . implode(', ', $new['assigned_staff_names']);
                                } elseif(!empty($new['assigned_staff_ids'])){
                                    $summary = 'Project staff reassigned.';
                                }
                            }

                            elseif(str_contains($log->action, 'document_uploaded')){
                                $summary = 'Document uploaded';
                                if(!empty($new['document_name'])){
                                    $summary .= ': ' . $new['document_name'];
                                }
                            }

                            elseif(str_contains($log->action, 'document_verified')){
                                $summary = 'Document verified';
                                if(!empty($new['document_name'])){
                                    $summary .= ': ' . $new['document_name'];
                                }
                            }

                            elseif(str_contains($log->action, 'document_rejected')){
                                $summary = 'Document rejected';
                                if(!empty($new['document_name'])){
                                    $summary .= ': ' . $new['document_name'];
                                }
                                if(!empty($new['rejection_reason'])){
                                    $summary .= ' — Reason: ' . $new['rejection_reason'];
                                }
                            }

                            elseif(str_contains($log->action, 'task_created')){
                                $summary = 'Task created';
                                if(!empty($new['title'])){
                                    $summary .= ': ' . $new['title'];
                                }
                                if(!empty($new['assigned_to'])){
                                    $summary .= ' assigned to ' . $new['assigned_to'];
                                }
                            }

                            elseif(str_contains($log->action, 'task_updated')){
                                $summary = 'Task updated';
                                if(!empty($new['title'])){
                                    $summary .= ': ' . $new['title'];
                                }
                            }

                            elseif(str_contains($log->action, 'task_status')){
                                $summary = 'Task status changed from ' . ($old['status'] ?? '-') . ' to ' . ($new['status'] ?? '-');
                            }

                            elseif($log->action == 'project_created'){
                                $summary = 'Project created';
                                if(!empty($new['project_name'])){
                                    $summary .= ': ' . $new['project_name'];
                                }
                            }

                            elseif($log->action == 'project_updated'){
                                $summary = 'Project details updated.';
                            }

                            elseif($log->action == 'project_status_changed'){
                                $summary = 'Project status changed from ' . ($old['status'] ?? '-') . ' to ' . ($new['status'] ?? '-');
                            }

                            elseif($log->action == 'project_stage_changed'){
                                $summary = 'Project stage changed from Stage ' . ($old['stage_id'] ?? '-') . ' to Stage ' . ($new['stage_id'] ?? '-');
                            }

                            elseif(str_contains($log->action, 'query_raised')){
                                $summary = 'Query raised';
                                if(!empty($new['query_title'])){
                                    $summary .= ': ' . $new['query_title'];
                                }
                            }

                            elseif(str_contains($log->action, 'query_response')){
                                $summary = 'Query response submitted.';
                            }

                            elseif(str_contains($log->action, 'message')){
                                $summary = 'Message sent.';
                            }

                            elseif(str_contains($log->action, 'form_generated')){
                                $summary = 'Form generated: ' . strtoupper($new['form_type'] ?? '-');
                            }

                            elseif(str_contains($log->action, 'credential_created')){
                                $summary = 'Portal credential added: ' . ($new['portal_name'] ?? '-');
                            }

                            elseif(str_contains($log->action, 'credential_updated')){
                                $summary = 'Portal credential updated: ' . ($new['portal_name'] ?? '-');
                            }

                            $badgeClass = 'badge-secondary';
                            $icon = 'fa-history';

                            if(str_contains($log->action, 'created') || str_contains($log->action, 'uploaded') || str_contains($log->action, 'generated')){
                                $badgeClass = 'badge-success';
                                $icon = 'fa-plus';
                            }

                            if(str_contains($log->action, 'updated') || str_contains($log->action, 'changed') || str_contains($log->action, 'reassigned')){
                                $badgeClass = 'badge-primary';
                                $icon = 'fa-sync-alt';
                            }

                            if(str_contains($log->action, 'verified')){
                                $badgeClass = 'badge-success';
                                $icon = 'fa-check';
                            }

                            if(str_contains($log->action, 'rejected') || str_contains($log->action, 'deleted')){
                                $badgeClass = 'badge-danger';
                                $icon = 'fa-times';
                            }

                            if(str_contains($log->action, 'query')){
                                $badgeClass = 'badge-warning';
                                $icon = 'fa-question';
                            }

                            if(str_contains($log->action, 'message')){
                                $badgeClass = 'badge-info';
                                $icon = 'fa-comment';
                            }
                        @endphp

                        <div class="history-item">

                            <div class="history-dot">
                                <i class="fa {{ $icon }}"></i>
                            </div>

                            <div class="history-content">

                                <div class="history-top">
                                    <h6>{{ $actionTitle }}</h6>

                                    <span class="history-date">
                                        {{ $log->created_at->format('d M Y, h:i A') }}
                                    </span>
                                </div>

                                <div class="history-summary">
                                    {{ $summary }}
                                </div>

                                <div class="history-meta">

                                    <span>
                                        By <strong>{{ $log->user->name ?? 'System' }}</strong>
                                    </span>

                                    @if($log->project)
                                        <span class="dot-sep">•</span>
                                        <span>
                                            Project <strong>{{ $log->project->project_name }}</strong>
                                        </span>
                                    @endif

                                </div>

                                <div class="mt-2">
                                    <span class="badge {{ $badgeClass }} history-badge">
                                        {{ $actionTitle }}
                                    </span>

                                    @if($log->entity_type)
                                        <span class="badge badge-light border history-badge">
                                            {{ ucwords(str_replace('_', ' ', $log->entity_type)) }}
                                        </span>
                                    @endif
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4">
                    {{ $logs->links() }}
                </div>

            @else

                <div class="text-center py-5">
                    <i class="fa fa-history fa-3x text-muted mb-3"></i>
                    <h5>No Audit Logs Found</h5>
                    <p class="text-muted mb-0">System activity history will appear here.</p>
                </div>

            @endif

        </div>

    </div>

</div>

<style>
.history-card {
    border-radius: 14px;
    overflow: hidden;
}

.history-tree {
    position: relative;
    padding-left: 42px;
}

.history-tree:before {
    content: '';
    position: absolute;
    left: 17px;
    top: 4px;
    bottom: 4px;
    width: 3px;
    background: #d9dee8;
    border-radius: 20px;
}

.history-item {
    position: relative;
    padding-bottom: 28px;
}

.history-dot {
    position: absolute;
    left: -42px;
    top: 2px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #53a92c;
    color: #53a92c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    box-shadow: 0 5px 14px rgba(0,0,0,.08);
    z-index: 2;
}

.history-content {
    background: #fff;
    border: 1px solid #e6eaf1;
    border-radius: 10px;
    padding: 14px 16px;
    box-shadow: 0 4px 14px rgba(15,23,42,.04);
}

.history-top {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 6px;
}

.history-top h6 {
    margin: 0;
    font-weight: 700;
    color: #0f172a;
    font-size: 15px;
}

.history-date {
    font-size: 12px;
    color: #64748b;
    white-space: nowrap;
}

.history-summary {
    color: #334155;
    font-size: 14px;
    margin-bottom: 6px;
    line-height: 1.5;
}

.history-meta {
    color: #64748b;
    font-size: 12px;
}

.dot-sep {
    margin: 0 6px;
    color: #cbd5e1;
}

.history-badge {
    font-size: 11px;
    padding: 5px 9px;
    border-radius: 50px;
    font-weight: 600;
}

@media(max-width: 768px) {
    .history-top {
        flex-direction: column;
        gap: 4px;
    }

    .history-date {
        white-space: normal;
    }
}
</style>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view audit logs.
    </div>
</div>

@endif

@endsection