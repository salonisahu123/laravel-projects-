@extends('layouts.app')

@section('title', 'Performance Analytics Dashboard')

@section('css')
<style>
    .perf-kpi {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .bg-purple {
        background-color: #6f42c1 !important;
    }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Analytics @endslot
    @slot('title') Project & Employee Performance Dashboard @endslot
@endcomponent

{{-- KPI SUMMARY ROW --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card perf-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Average Project Performance</div>
                <h2 class="fw-bold text-primary mt-2 mb-1">{{ $summary['avg_project_score'] }}%</h2>
                <small class="text-muted">Across {{ $summary['total_projects'] }} projects</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card perf-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Deadline Crossed Projects</div>
                <h2 class="fw-bold text-danger mt-2 mb-1">{{ $summary['overdue_projects'] }}</h2>
                <small class="text-muted">Total Item Deadline Crosses: <strong class="text-danger">{{ $summary['total_deadline_crossed'] }}</strong></small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card perf-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Average Employee Performance</div>
                <h2 class="fw-bold text-success mt-2 mb-1">{{ $summary['avg_employee_score'] }}%</h2>
                <small class="text-muted">Across {{ $summary['total_employees'] }} employee(s)</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card perf-kpi h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Top Performer</div>
                @if($summary['top_employee'])
                    <h5 class="fw-bold mt-2 mb-1">{{ $summary['top_employee']['employee']->name }}</h5>
                    <span class="badge bg-{{ $summary['top_employee']['perf']['badge_color'] }}">
                        {{ $summary['top_employee']['perf']['overall_score'] }}% ({{ $summary['top_employee']['perf']['grade'] }})
                    </span>
                @else
                    <h5 class="text-muted mt-2 mb-1">—</h5>
                    <small class="text-muted">No completed tasks yet</small>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- NAVIGATION TABS --}}
<ul class="nav nav-pills gap-2 mb-3" role="tablist">
    <li class="nav-item">
        <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#perf-projects" type="button">
            <i class="ri-folder-chart-line me-1"></i> Project Performance ({{ count($projectPerformances) }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#perf-employees" type="button">
            <i class="ri-user-star-line me-1"></i> Employee Performance Leaderboard ({{ count($employeePerformances) }})
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- PROJECT PERFORMANCE TABLE --}}
    <div class="tab-pane fade show active" id="perf-projects">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <h5 class="mb-0 fw-bold">Automatic Project Performance & Deadline Tracking</h5>
                <form method="GET" action="{{ route('performance.index') }}" class="d-flex gap-2">
                    <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <option value="digital_marketing" {{ $selectedCategory === 'digital_marketing' ? 'selected' : '' }}>Digital Marketing</option>
                        <option value="development" {{ $selectedCategory === 'development' ? 'selected' : '' }}>Development</option>
                        <option value="hr" {{ $selectedCategory === 'hr' ? 'selected' : '' }}>HR</option>
                        <option value="other" {{ $selectedCategory === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="perfProjectsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Project</th>
                                <th>Category</th>
                                <th>Deadline Status</th>
                                <th>Completion</th>
                                <th>On-Time</th>
                                <th>Quality / QA</th>
                                <th>Overall Score</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projectPerformances as $i => $item)
                                @php $p = $item['project']; $pf = $item['perf']; @endphp
                                <tr class="{{ $pf['is_project_overdue'] ? 'table-danger' : '' }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $p->project_name }}</div>
                                        <small class="text-muted">{{ $p->client->name ?? ucfirst($p->project_type) }}</small>
                                    </td>
                                    <td><span class="badge {{ $p->category_badge_class }}">{{ $p->category_label }}</span></td>
                                    <td>
                                        <div>{{ $p->deadline ? \Carbon\Carbon::parse($p->deadline)->format('d M Y') : '-' }}</div>
                                        @if($pf['is_project_overdue'])
                                            <span class="badge bg-danger mt-1">Crossed by {{ $pf['project_overdue_days'] }}d (-{{ $pf['deadline_penalty'] }} pts)</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success mt-1">Within Deadline</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $pf['completion_score'] }}%</strong>
                                        <div class="small text-muted">{{ $pf['completed_items'] }}/{{ $pf['total_items'] }} items</div>
                                    </td>
                                    <td>
                                        <strong>{{ $pf['on_time_score'] }}%</strong>
                                        <div class="small text-muted">Crossed: <span class="text-danger">{{ $pf['deadline_crossed_cnt'] }}</span></div>
                                    </td>
                                    <td>
                                        <strong>{{ $pf['quality_score'] }}%</strong>
                                        @if($p->project_category === 'development')
                                            <div class="small text-muted">QA Pass: {{ $pf['dev_stats']['tc_passed'] }}/{{ $pf['dev_stats']['tc_total'] }}</div>
                                        @else
                                            <div class="small text-muted">Rejections: {{ $pf['dm_stats']['total_rejections'] }}</div>
                                        @endif
                                    </td>
                                    <td style="min-width:150px;">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <strong class="text-{{ $pf['badge_color'] }}">{{ $pf['overall_score'] }}%</strong>
                                            <span class="badge bg-{{ $pf['badge_color'] }}">{{ $pf['grade'] }}</span>
                                        </div>
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-{{ $pf['badge_color'] }}" style="width:{{ $pf['overall_score'] }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('projects.workspace', $p->id) }}" class="btn btn-sm btn-primary">
                                            <i class="ri-layout-grid-line"></i> More Info
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- EMPLOYEE PERFORMANCE LEADERBOARD --}}
    <div class="tab-pane fade" id="perf-employees">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Employee Performance Across Assigned Projects</h5>
                <small class="text-muted">Click "Project-wise Report" on any employee to view detailed breakdown per project.</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="perfEmployeesTable">
                        <thead class="table-light">
                            <tr>
                                <th>Rank</th>
                                <th>Employee</th>
                                <th>Role / Dept</th>
                                <th>Projects</th>
                                <th>Completed / Assigned</th>
                                <th>On-Time</th>
                                <th>Deadline Crossed</th>
                                <th>Rejections</th>
                                <th>Uploads</th>
                                <th>Overall Score</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employeePerformances as $i => $item)
                                @php $e = $item['employee']; $ep = $item['perf']; @endphp
                                <tr>
                                    <td class="fw-bold">#{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $e->name }}</td>
                                    <td>
                                        <small>{{ optional($e->role)->role_name ?? 'Employee' }}</small>
                                        <div class="text-muted" style="font-size:11px;">{{ optional($e->department)->dept_name ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $ep['total_projects'] }}</span>
                                        @if($ep['overdue_projects_count'] > 0)
                                            <span class="badge bg-danger ms-1">{{ $ep['overdue_projects_count'] }} Overdue</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $ep['total_completed'] }}</strong> / {{ $ep['total_assigned'] }}
                                        <div class="small text-muted">{{ $ep['completion_score'] }}%</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success">{{ $ep['on_time_count'] }} ({{ $ep['on_time_score'] }}%)</span>
                                    </td>
                                    <td>
                                        @if($ep['deadline_crossed_count'] > 0)
                                            <span class="badge bg-danger">{{ $ep['deadline_crossed_count'] }}</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $ep['total_rejections'] > 0 ? 'danger-subtle text-danger' : 'light text-dark' }}">{{ $ep['total_rejections'] }}</span>
                                    </td>
                                    <td>{{ $ep['total_uploads'] }}</td>
                                    <td style="min-width:150px;">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <strong class="text-{{ $ep['badge_color'] }}">{{ $ep['overall_score'] }}%</strong>
                                            <span class="badge bg-{{ $ep['badge_color'] }}">{{ $ep['grade'] }}</span>
                                        </div>
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-{{ $ep['badge_color'] }}" style="width:{{ $ep['overall_score'] }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('employees.show', $e->id) }}#performance" class="btn btn-sm btn-outline-primary">
                                            <i class="ri-bar-chart-2-line me-1"></i> Project-wise Report
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function () {
    $('#perfProjectsTable').DataTable({ dom: 'Bfrtip', buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], responsive: true });
    $('#perfEmployeesTable').DataTable({ dom: 'Bfrtip', buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], responsive: true });
});
</script>
@endsection
