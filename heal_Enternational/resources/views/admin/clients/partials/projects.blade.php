<div class="tab-pane fade" id="projects">

    {{-- PROJECT SUMMARY --}}
  <div class="row mb-4">

    {{-- Total Projects --}}
    <div class="col-md-3">
        <a href="{{ route('admin.projects.index', [
            'client_id' => $client->id
        ]) }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>Total Projects</h6>
                    <h3>{{ $projects->count() }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Pending Projects --}}
    <div class="col-md-3">
        <a href="{{ route('admin.projects.index', [
            'client_id' => $client->id,
            'status' => 'pending'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>Pending</h6>
                    <h3>{{ $projects->where('status', 'pending')->count() }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- In Progress Projects --}}
    <div class="col-md-3">
        <a href="{{ route('admin.projects.index', [
            'client_id' => $client->id,
            'status' => 'in_progress'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>In Progress</h6>
                    <h3>{{ $projects->where('status', 'in_progress')->count() }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Completed Projects --}}
    <div class="col-md-3">
        <a href="{{ route('admin.projects.index', [
            'client_id' => $client->id,
            'status' => 'completed'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>Completed</h6>
                    <h3>{{ $projects->where('status', 'completed')->count() }}</h3>
                </div>
            </div>
        </a>
    </div>

</div>

    {{-- PROJECT TABLE --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <strong>Client Projects</strong>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0"
                       id="clientProjectTable">

                    <thead class="bg-light">

                        <tr>
                            <th>#</th>
                            <th>Project Name</th>
                            <th>Type</th>
                            <th>Current Stage</th>
                            <th>Assigned Staff</th>
                            <th>Status</th>
                            <th>Expected Completion</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($projects as $key => $project)

                        <tr>

                            <td>{{ $key + 1 }}</td>

                            <td>
                                <strong>
                                    {{ $project->project_name }}
                                </strong>
                            </td>

                            <td>
                                <span class="badge badge-primary">
                                    {{ $project->project_type }}
                                </span>
                            </td>

                            {{-- CURRENT STAGE --}}
                            <td>
                                {{ $project->stageRelation->stage_name ?? '-' }}
                            </td>

                            {{-- ASSIGNED STAFF --}}
                        <td>
    @php
        $staffNames = [];

        $staffIds = $project->assigned_staff_ids;

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }

        if (!is_array($staffIds)) {
            $staffIds = [];
        }

        if (!empty($staffIds)) {
            $staffNames = \App\Models\User::whereIn('id', $staffIds)
                ->pluck('name')
                ->toArray();
        }
    @endphp

    {{ count($staffNames) ? implode(', ', $staffNames) : '-' }}
</td>

                            {{-- STATUS --}}
                            <td>

                                <span class="badge
                                    @if($project->status == 'completed') badge-success
                                    @elseif($project->status == 'pending') badge-warning
                                    @elseif($project->status == 'in_progress') badge-info
                                    @elseif($project->status == 'hold') badge-secondary
                                    @elseif($project->status == 'overdue') badge-danger
                                    @else badge-dark
                                    @endif
                                ">
                                    {{ ucwords(str_replace('_',' ',$project->status)) }}
                                </span>

                            </td>

                            <td>
                                {{ $project->expected_completion_date
                                    ? \Carbon\Carbon::parse($project->expected_completion_date)->format('d M Y')
                                    : '-' }}
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                
                                @if(
                                    \App\Helpers\PermissionHelper::hasPermission('Projects', 'view_all') ||
                                    \App\Helpers\PermissionHelper::hasPermission('Projects', 'view_own')
                                )
                                <a href="{{ route('admin.projects.show',$project->id) }}"
                                   class="btn btn-info btn-sm">
                                    View
                                </a>
                                @endif
                                
                                @if(
                                    \App\Helpers\PermissionHelper::hasPermission('Document Management', 'view_all') ||
                                    \App\Helpers\PermissionHelper::hasPermission('Document Management', 'view_own')
                                )
                                <a href="{{ route('admin.documents.project',$project->id) }}"
                                   class="btn btn-secondary btn-sm">
                                    Documents
                                </a>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10"
                                class="text-center text-muted py-4">

                                No projects found

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@push('scripts')

<script>

$(function(){

    $('#clientProjectTable').DataTable({
        pageLength:10,
        responsive:true,
        ordering:true,
        searching:true
    });

});

</script>

@endpush