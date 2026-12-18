@extends('layouts.app')

@section('title', 'Project List')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/project.css') }}">
<style>
    .custom-status{
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

/* Pending */
.status-pending{
    background: #f1f5f9;
    color: #64748b;
}

/* In Progress */
.status-in_progress{
    background: #dbeafe;
    color: #1d4ed8;
}

/* Completed */
.status-completed{
    background: #dcfce7;
    color: #166534;
}

/* On Hold */
.status-on_hold{
    background: #fef3c7;
    color: #92400e;
}

/* Cancelled */
.status-cancelled{
    background: #fee2e2;
    color: #991b1b;
}
.bg-purple {
    background-color: #6f42c1 !important;
}
.btn-more-info {
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #fff !important;
    border: none;
    font-weight: 600;
}
.btn-more-info:hover {
    background: linear-gradient(135deg, #4f46e5, #3730a3);
    color: #fff !important;
}
</style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Projects @endslot       
    @slot('title') Project List @endslot
@endcomponent

    
 @php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();


@endphp
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-3">
                    <h5 class="card-title mb-0">Projects Table</h5>
                    <select id="categoryFilter" class="form-select form-select-sm" style="width: 210px;">
                        <option value="">All Categories</option>
                        <option value="Digital Marketing">Digital Marketing</option>
                        <option value="Development">Development</option>
                        <option value="HR">HR</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if(Auth::user()->is_admin != 'CLI')
                    <a href="{{ route('projects.planning.index') }}" class="btn btn-success btn-sm d-flex align-items-center gap-1 fw-semibold">
                        <i class="ri-calendar-todo-line"></i> Weekly / Monthly Plans
                    </a>
                    @endif
                    <a href="{{ route('performance.index') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
                        <i class="ri-bar-chart-grouped-line"></i> Performance Report
                    </a>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addLabelModal" id="openLabelModal">Add Label</button>
                    @if( Auth::user()->is_admin == 'ADM' || ($permission && $permission->project_add == 2))
                       <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Add Project</a>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap table-striped align-middle" id="project-table" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Project Name</th>
                                <th>Category</th>
                                <th>Project Type</th>
                                <th>Client</th>
                                <th>Start Date</th>
                                <th>Deadline</th>
                                <th>Performance</th>
                                <th>Label</th>
                                <th>Members</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $index => $project)
                                @php
                                    $perf = $projectPerformances[$project->id] ?? null;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                       @if(  Auth::user()->is_admin == 'ADM' || ($permission && $permission->project_status_change == 2))

                                       <div class="btn-group">

  <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Change Status">
    <i class="ri-exchange-line"></i>
  </button>
  
  <ul class="dropdown-menu">
    @foreach(['pending', 'in_progress', 'completed', 'on_hold', 'cancelled'] as $status)
      <li>
        <a 
          href="javascript:void(0);" 
          class="dropdown-item change-status" 
          data-project-id="{{ $project->id }}" 
          data-status="{{ $status }}"
        >
          {{ ucfirst(str_replace('_', ' ', $status)) }}
        </a>
      </li>
    @endforeach
  </ul>
</div>
@endif
                                        <a href="{{ route('projects.workspace', $project->id) }}" class="btn btn-sm btn-more-info" title="Open Project Workspace (Plans, Social Pages & Daily Analytics, Deliverables, Team, Tasks)">
                                            <i class="ri-folder-open-line me-1"></i>Workspace
                                        </a>
                                        @if(Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'CLI' || ($permission && $permission->project_show == 2))
                                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info" title="View Overview">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        @endif
                                       @if(  Auth::user()->is_admin == 'ADM' || ($permission && $permission->project_edit == 2))

                                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        @endif
                                            @if(  Auth::user()->is_admin == 'ADM' || ($permission && $permission->project_delete == 2))

                                        <form id="delete-form-{{ $project->id }}" action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger sa-warning" data-id="{{ $project->id }}">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('projects.workspace', $project->id) }}" class="fw-semibold text-decoration-none text-dark">
                                            {{ $project->project_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge {{ $project->category_badge_class }}">
                                            {{ $project->category_label }}
                                        </span>
                                        @if($project->project_category === 'development' && $project->development_type_label)
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark border" style="font-size:10px;">
                                                    <i class="{{ $project->has_mobile_app ? 'ri-smartphone-line' : 'ri-global-line' }} me-1"></i>{{ $project->development_type_label }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ ucfirst($project->project_type) }}</td>
                                    <td>{{ $project->client->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') }}</td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($project->deadline)->format('d-m-Y') }}</div>
                                        @if($perf && $perf['is_project_overdue'])
                                            <span class="badge bg-danger mt-1" style="font-size:10px;">
                                                <i class="ri-alarm-warning-line"></i> Overdue {{ $perf['project_overdue_days'] }}d
                                            </span>
                                        @endif
                                    </td>
                                    <td style="min-width: 130px;">
                                        @if($perf && $perf['has_data'])
                                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:11px;">
                                                <span class="fw-bold text-{{ $perf['badge_color'] }}">{{ $perf['overall_score'] }}%</span>
                                                <span class="text-muted">{{ $perf['completed_items'] }}/{{ $perf['total_items'] }}</span>
                                            </div>
                                            <div class="progress" style="height:6px;">
                                                <div class="progress-bar bg-{{ $perf['badge_color'] }}" style="width:{{ $perf['overall_score'] }}%"></div>
                                            </div>
                                        @else
                                            <span class="text-muted small">Not Started</span>
                                        @endif
                                    </td>
                                    <td>
  @if($project->label)
    <span class="badge " style="background-color: {{ $project->label->color }}; color: #fff;">
      {{ $project->label->label_name }}
    </span>
  @else
    -
  @endif
</td>

                                    <td>
                                        
                                        <div class="avatar-group mb-2">
                                            @foreach($project->members as $member)
                                                                <a href="javascript: void(0);" class="avatar-group-item material-shadow text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $member->name }}" data-bs-original-title="Christi">
                                                                    <img src="{{ !empty($member->image) 
    ? asset('uploads/employees/' . $member->image) 
    : asset('assets/images/dummy-user.png') }}"
class="rounded-circle avatar-xs"
style="width:32px;height:32px;object-fit:cover;">
                                                                </a>
                                                              
                                                                    @endforeach
                                                            </div>
                                            
                                    
                                    </td>


<td>
    @php
        $status = $project->project_status ?? 'pending';
    @endphp

    <span class="custom-status status-{{ $status }}">
        {{ ucfirst(str_replace('_', ' ', $status)) }}
    </span>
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

   <!-- Add Label Modal -->
<div class="modal fade" id="addLabelModal" tabindex="-1" aria-labelledby="addLabelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="labelForm">
      @csrf
      <input type="hidden" name="table_name" value="projects">
      <input type="hidden" id="label_id" name="label_id">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addLabelModalLabel">Add Label</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div id="labelErrors" class="alert alert-danger d-none"></div>

          <div class="mb-3">
            <label for="label_name" class="form-label">Label Name</label>
            <input type="text" name="label_name" class="form-control" id="label_name">
          </div>

          <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="color" name="color" class="form-control form-control-color" id="color" value="#563d7c" title="Choose label color">
          </div>

          <div class="mb-3">
            <label class="form-label">Existing Labels</label>
            <div id="labelList" class="d-flex flex-wrap gap-2">
              <!-- Labels will be dynamically loaded via JS -->
              <!-- Example Static Label -->
              <span class="badge d-flex align-items-center gap-2 text-white px-2 py-1" style="background-color:#28a745;">
                <span>Example</span>
                <i class="ri-pencil-line edit-label" data-id="1" style="cursor:pointer;"></i>
                <i class="ri-delete-bin-line delete-label" data-id="1" style="cursor:pointer;"></i>
              </span>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="labelSubmitBtn">Add Label</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/js/project.js') }}"></script>
<script>
$(document).ready(function () {
    $('#categoryFilter').on('change', function () {
        if ($.fn.DataTable.isDataTable('#project-table')) {
            $('#project-table').DataTable().column(3).search(this.value).draw();
        }
    });
});
</script>
@endsection

