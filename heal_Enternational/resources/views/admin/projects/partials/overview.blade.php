<div class="tab-pane fade show active" id="overview">

    {{-- PROJECT SUMMARY CARDS --}}
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>Project Type</h6>
                    <h4>{{ $project->project_type }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>Current Stage</h6>
                    <h5>{{ $project->stageRelation->stage_name ?? '-' }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6>Status</h6>
                    <h5>{{ ucfirst(str_replace('_',' ',$project->status)) }}</h5>
                </div>
            </div>
        </div>

    <div class="col-md-3">
    <a href="{{ route('admin.staff.index', [
        'staff_ids' => $assignedStaffs->pluck('id')->implode(',')
    ]) }}" class="text-decoration-none text-dark">

        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Assigned Staff</h6>
                <h4>{{ $assignedStaffs->count() }}</h4>
            </div>
        </div>

    </a>
</div>

    </div>

    {{-- STAGE TRACKER --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong>Workflow Status</strong>
        </div>

        <div class="card-body">

            @php
                $currentStage = $project->stage_id;
            @endphp

            <div class="d-flex justify-content-between position-relative flex-wrap">

                @foreach($stages as $stage)

                    @php
                        $done = $stage->id < $currentStage;
                        $current = $stage->id == $currentStage;
                    @endphp

                    <div class="text-center flex-fill position-relative mb-3">

                        @if(!$loop->last)
                        <div style="
                            position:absolute;
                            top:18px;
                            left:50%;
                            width:100%;
                            height:3px;
                            background:{{ $done ? '#22c55e' : '#ddd' }};
                            z-index:0;">
                        </div>
                        @endif

                        <div style="
                            width:38px;
                            height:38px;
                            line-height:38px;
                            margin:auto;
                            border-radius:50%;
                            color:#fff;
                            font-weight:bold;
                            position:relative;
                            z-index:1;
                            background:
                            {{ $done ? '#22c55e' :
                               ($current ? '#0d6efd' : '#ced4da') }};
                        ">
                            {{ $stage->id }}
                        </div>

                        <small class="d-block mt-2">
                            {{ $stage->stage_name }}
                        </small>

                    </div>

                @endforeach

            </div>

        </div>
    </div>

    <div class="row">

        {{-- PROJECT INFORMATION --}}
        <div class="col-md-6">

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white">
                    <strong>Project Information</strong>
                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="35%">Project Name</th>
                            <td>{{ $project->project_name }}</td>
                        </tr>

                        <tr>
                            <th>Project Type</th>
                            <td>{{ $project->project_type }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>{{ ucfirst(str_replace('_',' ',$project->status)) }}</td>
                        </tr>

                        <tr>
                            <th>Current Stage</th>
                            <td>{{ $project->stageRelation->stage_name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Created Date</th>
                            <td>{{ $project->created_at->format('d M Y') }}</td>
                        </tr>

                        <tr>
                            <th>Expected Completion</th>
                            <td>
                                {{ $project->expected_completion_date
? \Carbon\Carbon::parse($project->expected_completion_date)->format('d M Y')
: '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Notes</th>
                            <td>{{ $project->notes ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        {{-- APPLICATION IDS --}}
        <div class="col-md-6">

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white">
                    <strong>Government Application IDs</strong>
                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="40%">PARIVESH ID</th>
                            <td>{{ $project->application_id_parivesh ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>MPPCB ID</th>
                            <td>{{ $project->application_id_mppcb ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

            </div>

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">
                    <strong>Client Information</strong>
                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="35%">Client Name</th>
                            <td>{{ $project->client->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $project->client->email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Mobile</th>
                            <td>{{ $project->client->mobile ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- COMPANY INFORMATION --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">
            <strong>Company Information</strong>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <table class="table table-borderless">

                        <tr>
                            <th width="35%">Company</th>
                            <td>{{ $project->company->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>CIN</th>
                            <td>{{ $project->company->cin ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>GSTIN</th>
                            <td>{{ $project->company->gstin ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Industry Type</th>
                            <td>{{ $project->company->industry_type ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <table class="table table-borderless">

                        <tr>
                            <th width="35%">Contact Person</th>
                            <td>{{ $project->company->contact_person ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Mobile</th>
                            <td>{{ $project->company->contact_mobile ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $project->company->contact_email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td>
                                {{ $project->company->address ?? '-' }},
                                {{ $project->company->district ?? '' }},
                                {{ $project->company->state ?? '' }}
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- ASSIGNED STAFF --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <strong>Assigned Staff</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Role</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($assignedStaffs as $staff)

                        <tr>
                            <td>{{ $staff->name }}</td>
                            <td>{{ $staff->email }}</td>
                            <td>{{ $staff->mobile }}</td>
                            <td>{{ $staff->role->role ?? '-' }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                No staff assigned
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>