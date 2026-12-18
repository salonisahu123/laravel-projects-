@php
use App\Helpers\PermissionHelper;

$currentStage = (int) ($project->stage_id ?? 1);
$totalStages = $stages->count();
$progress = $totalStages > 0 ? round(($currentStage / $totalStages) * 100) : 0;

$allowedStageIds = [];

if ($currentStage < 9) {
    $allowedStageIds[] = $currentStage + 1;

    if ($currentStage != 9) {
        $allowedStageIds[] = 9;
    }
}

$allowedStageIds = array_unique($allowedStageIds);

$openQueries = isset($queries) ? $queries->where('status', 'open')->count() : 0;
$respondedQueries = isset($queries) ? $queries->where('status', 'responded')->count() : 0;

$reviewCompleted = isset($projectTasks)
    ? $projectTasks->where('status', 'completed')->filter(function($task){
        return str_contains(strtolower($task->title), 'review');
    })->count()
    : 0;
@endphp

<div class="tab-pane fade" id="workflow">

    {{-- SUMMARY --}}
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Current Stage</h6>
                    <h5>{{ $project->stageRelation->stage_name ?? '-' }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Project Status</h6>
                    <h5>{{ ucwords(str_replace('_',' ',$project->status)) }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Progress</h6>
                    <h5>{{ $progress }}%</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Review</h6>
                    @if($reviewCompleted)
                        <span class="badge badge-success">Completed</span>
                    @else
                        <span class="badge badge-warning">Pending</span>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- STAGE TRACKING --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <strong>Project Workflow Stages</strong>
                <br>
                <small class="text-muted">Sequential stage movement as per compliance workflow</small>
            </div>

            @if(
                PermissionHelper::hasPermission('Projects', 'change_stage') &&
                $currentStage < 9 &&
                !in_array($project->status, ['completed', 'rejected'])
            )
                <button type="button" class="btn btn-dark btn-sm" id="change-stage-btn">
                    <i class="fa fa-exchange-alt"></i> Change Stage
                </button>
            @endif
        </div>

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start flex-wrap position-relative">

                @foreach($stages as $stage)

                    @php
                        $completed = $stage->id < $currentStage;
                        $current = $stage->id == $currentStage;
                    @endphp

                    <div class="text-center flex-fill position-relative mb-4">

                        @if(!$loop->last)
                            <div style="
                                position:absolute;
                                top:20px;
                                left:50%;
                                width:100%;
                                height:3px;
                                background: {{ $completed ? '#28a745' : '#dee2e6' }};
                                z-index:0;">
                            </div>
                        @endif

                        <div style="
                            width:42px;
                            height:42px;
                            line-height:42px;
                            margin:auto;
                            border-radius:50%;
                            color:#fff;
                            font-weight:bold;
                            position:relative;
                            z-index:1;
                            background: {{ $completed ? '#28a745' : ($current ? '#007bff' : '#adb5bd') }};
                        ">
                            {{ $stage->id }}
                        </div>

                        <small class="d-block mt-2 fw-bold">
                            {{ $stage->stage_name }}
                        </small>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

    {{-- PORTAL DETAILS --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-white">
            <strong>Portal Submission & Decision Details</strong>
            <br>
            <small class="text-muted">Automatic daily and on-demand portal tracking with manual fallback</small>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Submission Portal</label>
                    <p>{{ $project->submission_portal ?? '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Submitted Date</label>
                    <p>{{ $project->submitted_at ? $project->submitted_at->format('d M Y') : '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Submitted By</label>
                    <p>{{ $project->submittedBy->name ?? '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">PARIVESH ID</label>
                    <p>{{ $project->application_id_parivesh ?? '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">MPPCB ID</label>
                    <p>{{ $project->application_id_mppcb ?? '-' }}</p>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Other Portal Reference ID</label>
                    <p>{{ $project->portal_reference_id ?? '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Portal Status</label>
                    <p>{{ $project->portal_status ?? '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Last Updated</label>
                    <p>{{ $project->portal_status_updated_at ? $project->portal_status_updated_at->format('d M Y h:i A') : '-' }}</p>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="fw-bold">Portal Remarks</label>
                    <p>{{ $project->portal_remarks ?? '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Final Decision</label>
                    <p>
                        @if($project->final_decision == 'approved')
                            <span class="badge badge-success">Approved</span>
                        @elseif($project->final_decision == 'rejected')
                            <span class="badge badge-danger">Rejected</span>
                        @else
                            -
                        @endif
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Decision Date</label>
                    <p>{{ $project->decision_date ? $project->decision_date->format('d M Y') : '-' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Decision Remarks</label>
                    <p>{{ $project->decision_remarks ?? '-' }}</p>
                </div>

                <div class="col-md-12 mt-2">
                    @if($project->submission_receipt)
                        <a href="{{ asset($project->submission_receipt) }}" target="_blank" class="btn btn-info btn-sm">
                            <i class="fa fa-file"></i> View Portal Submission Receipt
                        </a>
                    @endif

                    @if($project->decision_file)
                        <a href="{{ asset($project->decision_file) }}" target="_blank" class="btn btn-success btn-sm">
                            <i class="fa fa-file"></i> View Decision File
                        </a>
                    @endif
                    
                 @if(
                    $project->stage_id == 9 &&
                    $project->status === 'rejected' &&
                    PermissionHelper::hasPermission('Projects', 'reopen_project')
                )
                    <button type="button"
                            class="btn btn-warning btn-sm"
                            id="reopen-project-btn">
                        <i class="fa fa-undo"></i>
                        Reopen Project
                    </button>
                @endif
                </div>

            </div>

        </div>

    </div>

{{-- PORTAL STATUS SYNC --}}
@php
    $submittedPortal = strtolower(trim((string) $project->submission_portal));

    $portalKey = match ($submittedPortal) {
        'parivesh', 'parivesh / moefcc' => 'parivesh',
        'mpseiaa', 'mpseiaa portal' => 'mpseiaa',
        'mppcb xgn', 'mppcb-xgn', 'mppcb_xgn' => 'mppcb_xgn',
        default => 'manual',
    };

    $isAutomatedPortal = in_array(
        $portalKey,
        ['parivesh', 'mpseiaa', 'mppcb_xgn'],
        true
    );

    $portalLabel = match ($portalKey) {
        'parivesh' => 'PARIVESH / MoEFCC',
        'mpseiaa' => 'MPSEIAA Portal',
        'mppcb_xgn' => 'MPPCB XGN',
        default => 'Manual / Other State Portal',
    };

    $applicationId = match ($portalKey) {
        'parivesh', 'mpseiaa' => $project->application_id_parivesh,
        'mppcb_xgn' => $project->application_id_mppcb,
        default => $project->portal_reference_id,
    };

    $hasRequiredIds = $portalKey === 'mppcb_xgn'
        ? !empty($project->application_id_mppcb) && !empty($project->mppcb_pcb_id)
        : !empty($applicationId);
@endphp

@if(
    in_array((int) $project->stage_id, [5, 6, 7, 8], true) &&
    !in_array($project->status, ['completed', 'rejected', 'cancelled'], true)
)
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">
        <strong>
            <i class="fa fa-refresh"></i>
            Portal Status Sync
        </strong>
        <br>
        <small class="text-muted">
            Automatic daily sync and on-demand status check for supported portals.
        </small>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="fw-bold">Portal</label>
                <p>{{ $portalLabel }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <label class="fw-bold">Application ID</label>
                <p>{{ $applicationId ?: '-' }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <label class="fw-bold">Sync Type</label>
                <p>
                    @if($isAutomatedPortal)
                        <span class="badge badge-primary">
                            Automated + On-Demand
                        </span>
                    @else
                        <span class="badge badge-secondary">
                            Manual Only
                        </span>
                    @endif
                </p>
            </div>

        </div>

        @if(!$isAutomatedPortal)

    <div class="alert alert-info">
        This portal supports manual status updates only.
    </div>

    @if(PermissionHelper::hasPermission('Projects', 'edit'))

        <form method="POST"
              action="{{ route('admin.projects.manual-portal-status', $project->id) }}">

            @csrf

            <div class="form-group">
                <label class="fw-bold">
                    Portal Status <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="portal_status"
                       class="form-control"
                       value="{{ old('portal_status', $project->portal_status) }}"
                       placeholder="Example: Under Review / Query Raised"
                       required>
            </div>

            <div class="form-group">
                <label class="fw-bold">Portal Remarks</label>

                <textarea name="portal_remarks"
                          rows="3"
                          class="form-control"
                          placeholder="Enter latest portal remarks">{{ old('portal_remarks', $project->portal_remarks) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Manual Status
            </button>

        </form>

    @endif

        @elseif(!$hasRequiredIds)

            <div class="alert alert-warning mb-0">
                Required portal IDs are missing.
            </div>

        @elseif(PermissionHelper::hasPermission('Projects', 'edit'))

            <form method="POST"
                  action="{{ route('admin.projects.sync-portal-status', $project->id) }}"
                  onsubmit="this.querySelector('button').disabled = true;">

                @csrf

                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-refresh"></i>
                    Check Status Now
                </button>

                <small class="text-muted d-block mt-2">
                    Status check starts in the background. Refresh after a few minutes.
                </small>

            </form>

        @else

            <div class="alert alert-warning mb-0">
                You do not have permission to run portal status sync.
            </div>

        @endif

    </div>

</div>
@endif

    {{-- QUERY SNAPSHOT --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-white">
            <strong>Query & Compliance Snapshot</strong>
        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-4">
                    <h6 class="text-muted">Open Queries</h6>
                    <h4>{{ $openQueries }}</h4>
                </div>

                <div class="col-md-4">
                    <h6 class="text-muted">Responded Queries</h6>
                    <h4>{{ $respondedQueries }}</h4>
                </div>

                <div class="col-md-4">
                    <h6 class="text-muted">Compliance Status</h6>
                    @if($currentStage >= 8)
                        <span class="badge badge-success">Submitted</span>
                    @else
                        <span class="badge badge-secondary">Pending</span>
                    @endif
                </div>

            </div>

        </div>

    </div>

    {{-- HISTORY --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-white">
            <strong>Stage History</strong>
            <br>
            <small class="text-muted">Complete history of all workflow stage changes</small>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered mb-0">

                    <thead class="bg-light">
                        <tr>
                            <th>Date</th>
                            <th>Changed By</th>
                            <th>From Stage</th>
                            <th>To Stage</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stageLogs as $log)

                            <tr>
                                <td>{{ $log->created_at ? $log->created_at->format('d M Y h:i A') : '-' }}</td>
                                <td>{{ $log->user->name ?? '-' }}</td>
                                <td>{{ $log->oldStage->stage_name ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-primary">
                                        {{ $log->newStage->stage_name ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ $log->remarks ?? '-' }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No stage history found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- RULES --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header bg-white">
            <strong>Workflow Rules</strong>
        </div>

        <div class="card-body">

            <ul class="mb-0">
                <li>Stage can move forward sequentially only. Skipping is not allowed.</li>
                <li>Approved / Rejected can be selected directly only for emergency/final decision.</li>
                <li>Verification requires at least 80% mandatory documents uploaded.</li>
                <li>Submitted to Portal requires all mandatory documents verified, form generated and review completed.</li>
                <li>Query Raised is entered from Under Review when authority raises query.</li>
                <li>Compliance Submitted requires query response submitted.</li>
                <li>Approved / Rejected requires final decision and decision date.</li>
            </ul>

        </div>

    </div>

</div>

{{-- REOPEN PROJECT MODAL --}}
@if(
    $project->stage_id == 9 &&
    $project->status === 'rejected' &&
    PermissionHelper::hasPermission('Projects', 'reopen_project')
)
<div class="modal fade" id="reopenProjectModal" tabindex="-1">

    <div class="modal-dialog">

        <form action="{{ route('admin.projects.reopen', $project->id) }}"
              method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0">
                        Reopen Rejected Project
                    </h5>

                    <button type="button"
                            class="close"
                            id="closeReopenProjectModal"
                            style="outline:none;border:none;background:none;font-size:30px;">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-warning">
                        This project was rejected. Select the stage from where correction work should restart.
                    </div>

                    <div class="form-group">
                        <label class="fw-bold">
                            Restart From Stage <span class="text-danger">*</span>
                        </label>

                        <select name="reopened_stage_id"
                                class="form-control"
                                required>
                            <option value="">Select Restart Stage</option>

                            @foreach($stages as $stage)
                                @if($stage->id >= 1 && $stage->id <= 8)
                                    <option value="{{ $stage->id }}">
                                        Stage {{ $stage->id }} - {{ $stage->stage_name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-0">
                        <label class="fw-bold">
                            Reopen Reason <span class="text-danger">*</span>
                        </label>

                        <textarea name="reopen_reason"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter rejection correction reason and required next action..."
                                  required></textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light border"
                            id="cancelReopenProjectModal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-warning">
                        <i class="fa fa-undo"></i>
                        Reopen Project
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
@endif

{{-- CHANGE STAGE MODAL --}}
<div class="modal fade" id="changeStageModal" tabindex="-1">

    <div class="modal-dialog">

        <form action="{{ route('admin.projects.saveStageUpdate') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="project_id" value="{{ $project->id }}">

            <div class="modal-content">

                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0">Change Stage</h5>

                    <button type="button"
                            class="close"
                            id="closeChangeStageModal"
                            style="outline:none;border:none;background:none;font-size:30px;">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label class="fw-bold">Select Next Stage</label>

                        <select name="stage_id" id="stageSelect" class="form-control" required>
                            <option value="">Select Stage</option>

                            @foreach($stages as $stage)
                                @if(in_array($stage->id, $allowedStageIds))
                                    <option value="{{ $stage->id }}">
                                        {{ $stage->stage_name }}
                                        @if($stage->id == 9)
                                            (Emergency / Final)
                                        @endif
                                    </option>
                                @endif
                            @endforeach

                        </select>

                        <small class="text-muted">
                            Only valid next stage is shown as per workflow rules.
                        </small>
                    </div>

                    {{-- STAGE 5 --}}
                    <div id="stage5Fields" style="display:none;">

                        <hr>
                        <h6 class="fw-bold">Submitted to Portal Details</h6>

                        <div class="form-group">
                            <label>Portal Name</label>
                            <select name="submission_portal" id="submissionPortal" class="form-control">
                                <option value="">Select Portal</option>
                                <option value="PARIVESH">PARIVESH</option>
                                <option value="MPSEIAA">MPSEIAA</option>
                                <option value="MPPCB XGN">MPPCB XGN</option>
                                <option value="Punjab PCB">Punjab PCB</option>
                                <option value="Rajasthan PCB">Rajasthan PCB</option>
                                <option value="Gujarat PCB">Gujarat PCB</option>
                                <option value="Maharashtra PCB">Maharashtra PCB</option>
                                <option value="CPCB">CPCB</option>
                                <option value="Other State PCB">Other State PCB</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Submitted Date</label>
                            <input type="date" name="submitted_at" class="form-control">
                        </div>
                        
                     <div class="form-group" id="pariveshIdField">
                        <label>PARIVESH / MPSEIAA Application ID</label>
                        <input type="text"
                               name="application_id_parivesh"
                               class="form-control"
                               placeholder="Enter PARIVESH / MPSEIAA application ID">
                    </div>
                    
                    <div class="form-group" id="mppcbIdField" style="display:none;">
                        <label>MPPCB XGN Application ID <span class="text-danger">*</span></label>
                        <input type="text"
                               name="application_id_mppcb"
                               class="form-control"
                               placeholder="Enter MPPCB XGN application ID">
                    </div>

                    <div class="form-group" id="mppcbPcbIdField" style="display:none;">
                    <label>
                        MPPCB PCB ID <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="mppcb_pcb_id"
                        class="form-control"
                        value="{{ old('mppcb_pcb_id', $project->mppcb_pcb_id) }}"
                        placeholder="Enter MPPCB PCB ID">

                    <small class="text-muted">
                        Required for MPPCB XGN public application status search.
                    </small>
                </div>
                
                <div class="form-group" id="otherPortalReferenceField" style="display:none;">
                    <label>
                        Portal Application / Reference ID
                        <span class="text-danger">*</span>
                    </label>
                
                    <input type="text"
                           name="portal_reference_id"
                           class="form-control"
                           value="{{ old('portal_reference_id', $project->portal_reference_id) }}"
                           placeholder="Enter portal application or reference ID">
                </div>

                        <div class="form-group">
                            <label>Submission Receipt / Acknowledgement</label>
                            <input type="file" name="submission_receipt" class="form-control">
                        </div>

                    </div>

                    {{-- STAGE 6 --}}
                    <div id="stage6Fields" style="display:none;">

                        <hr>
                        <h6 class="fw-bold">Under Review / Portal Status</h6>

                        <div class="form-group">
                            <label>Portal Status</label>
                            <input type="text"
                                   name="portal_status"
                                   class="form-control"
                                   placeholder="Example: Under Review / Under Scrutiny">
                        </div>

                        <div class="form-group">
                            <label>Portal Remarks</label>
                            <textarea name="portal_remarks"
                                      rows="2"
                                      class="form-control"
                                      placeholder="Enter Portal Remarks"></textarea>
                        </div>

                    </div>

                    {{-- STAGE 9 --}}
                    <div id="stage9Fields" style="display:none;">

                        <hr>
                        <h6 class="fw-bold">Final Decision Details</h6>

                        <div class="form-group">
                            <label>Final Decision</label>
                            <select name="final_decision" class="form-control">
                                <option value="">Select Decision</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Decision Date</label>
                            <input type="date" name="decision_date" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Approval / Rejection Letter</label>
                            <input type="file" name="decision_file" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Decision Remarks</label>
                            <textarea name="decision_remarks"
                                      rows="2"
                                      class="form-control"
                                      placeholder="Enter Decision Remarks"></textarea>
                        </div>

                    </div>

                    <div class="form-group">
                        <label class="fw-bold">Stage Remarks</label>

                        <textarea name="remarks"
                                  rows="2"
                                  class="form-control"
                                  placeholder="Enter stage remarks"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light border"
                            id="cancelChangeStageModal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-dark">
                        Update Stage
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

@push('scripts')
<script>
const projectType = "{{ $project->project_type }}";

$(document).on('click', '#change-stage-btn', function () {
    $('#changeStageModal').modal('show');
});

$(document).on('click', '#closeChangeStageModal, #cancelChangeStageModal', function () {
    $('#changeStageModal').modal('hide');
});

$(document).on('change', '#stageSelect', function () {

    let stageId = $(this).val();

    $('#stage5Fields').hide();
    $('#stage6Fields').hide();
    $('#stage9Fields').hide();
    
    if (stageId == 7) {

    // Reset stage selection so workflow form cannot submit Stage 7 directly
    $('#stageSelect').val('');

    // Close Change Stage modal
    $('#changeStageModal').modal('hide');

    // Open Queries tab
    $('a[href="#queries"]').tab('show');

    // Open Raise Query modal
    setTimeout(function () {
        $('#queryModal').modal('show');
    }, 300);

    return;
}

if (stageId == 5) {
    $('#stage5Fields').show();

    const portalSelect = $('select[name="submission_portal"]');

    if (projectType === 'EC') {
        portalSelect.val('');

        portalSelect.find('option[value="PARIVESH"]').show();
        portalSelect.find('option[value="MPSEIAA"]').show();
        portalSelect.find('option[value="MPPCB XGN"]').hide();

        portalSelect.find('option[value="Punjab PCB"]').show();
        portalSelect.find('option[value="Rajasthan PCB"]').show();
        portalSelect.find('option[value="Gujarat PCB"]').show();
        portalSelect.find('option[value="Maharashtra PCB"]').show();
        portalSelect.find('option[value="CPCB"]').show();
        portalSelect.find('option[value="Other State PCB"]').show();

        $('#pariveshIdField').show();
        $('#mppcbIdField').hide();
        $('#mppcbPcbIdField').hide();
        $('#otherPortalReferenceField').hide();
    } else {
        portalSelect.val('');

        portalSelect.find('option[value="PARIVESH"]').hide();
        portalSelect.find('option[value="MPSEIAA"]').hide();

        portalSelect.find('option[value="MPPCB XGN"]').show();
        portalSelect.find('option[value="Punjab PCB"]').show();
        portalSelect.find('option[value="Rajasthan PCB"]').show();
        portalSelect.find('option[value="Gujarat PCB"]').show();
        portalSelect.find('option[value="Maharashtra PCB"]').show();
        portalSelect.find('option[value="CPCB"]').show();
        portalSelect.find('option[value="Other State PCB"]').show();

        $('#pariveshIdField').hide();
        $('#mppcbIdField').hide();
        $('#mppcbPcbIdField').hide();
        $('#otherPortalReferenceField').hide();
    }
}
    

    if (stageId == 6) {
        $('#stage6Fields').show();
    }
    

    if (stageId == 9) {
        $('#stage9Fields').show();
    }
});

//////////////// Reopen model ///////////////////////////////
$(document).on('click', '#reopen-project-btn', function () {
    $('#reopenProjectModal').modal('show');
});

$(document).on(
    'click',
    '#closeReopenProjectModal, #cancelReopenProjectModal',
    function () {
        $('#reopenProjectModal').modal('hide');
    }
);

////////////////////////////////////////////////////////////
$(document).on('change', '#submissionPortal', function () {
    const selectedPortal = $(this).val();

    const otherPortals = [
        'Punjab PCB',
        'Rajasthan PCB',
        'Gujarat PCB',
        'Maharashtra PCB',
        'CPCB',
        'Other State PCB'
    ];

    if (otherPortals.includes(selectedPortal)) {
        $('#pariveshIdField').hide();
        $('#mppcbIdField').hide();
        $('#mppcbPcbIdField').hide();
        $('#otherPortalReferenceField').show();
    } else if (selectedPortal === 'MPPCB XGN') {
        $('#pariveshIdField').hide();
        $('#mppcbIdField').show();
        $('#mppcbPcbIdField').show();
        $('#otherPortalReferenceField').hide();
    } else {
        $('#pariveshIdField').show();
        $('#mppcbIdField').hide();
        $('#mppcbPcbIdField').hide();
        $('#otherPortalReferenceField').hide();
    }
});
</script>
@endpush