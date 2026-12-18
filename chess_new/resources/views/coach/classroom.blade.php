<!DOCTYPE html>
<html lang="en">
<x-admin-header />
<x-admin-sidebar />

<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            
            <div class="row mb-3 align-items-center">
                <div class="col-md-8">
                    <h4 class="font-weight-bold text-dark mb-1">
                        <i class="fa fa-chalkboard text-info"></i> Classroom: {{ $schedule->batch->batch_name ?? 'Unknown Batch' }}
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">
                        Session: {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }} at {{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}
                    </p>
                </div>
                <div class="col-md-4 text-right d-flex align-items-center justify-content-end" style="gap: 10px;">
                    @if(!$schedule->class_ended_at)
                        <!-- Zoom Launch Button -->
                        <a href="{{ route('schedule.start', $schedule->id) }}" target="_blank" class="btn btn-primary shadow-sm" style="font-weight: bold; font-size: 14px;" onclick="unlockZoom()">
                            <i class="fa fa-video-camera"></i> LAUNCH ZOOM MEETING
                        </a>

                        <!-- END CLASS Button - only show after Zoom is launched -->
                        @if($schedule->is_started)
                        <form action="{{ route('coach.end_class', $schedule->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Are you sure you want to end the class? Assign Homework will be unlocked after this.')">
                            @csrf
                            <button type="submit" class="btn btn-danger shadow-sm" style="font-weight: bold; font-size: 14px;">
                                <i class="fa fa-stop-circle"></i> END CLASS
                            </button>
                        </form>
                        @endif
                    @else
                        <!-- Class Ended State -->
                        <span class="badge badge-secondary" style="font-size: 13px; padding: 8px 14px;">
                            <i class="fa fa-check-circle"></i> Class Ended at {{ \Carbon\Carbon::parse($schedule->class_ended_at)->format('h:i A') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="row">
                <!-- Left Panel: Curriculum & Study Materials -->
                <div class="col-md-4">
                    <div class="card shadow border-0" style="height: 75vh; overflow-y: auto;">
                        <div class="card-header bg-white border-bottom sticky-top py-2">
                            <h5 class="card-title font-weight-bold mb-0" style="font-size: 16px;">
                                <i class="fa fa-book text-warning"></i> Study Materials
                            </h5>
                            <small class="text-muted" style="font-size: 12px;">Level: {{ $schedule->batch->level ?? 'Beginner' }}</small>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush" style="font-size: 14px;">
                                @forelse($studyMaterials as $material)
                                    <li class="list-group-item list-group-item-action cursor-pointer py-2" onclick="loadMaterial('{{ $material->puzzle_file ? asset('assets/study_materials/'.$material->puzzle_file) : '' }}', '{{ $material->solution_file ? asset('assets/study_materials/'.$material->solution_file) : '' }}', '{{ $material->topic }}')">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong>{{ $material->topic }}</strong>
                                            <i class="fa fa-chevron-right text-muted" style="font-size: 12px;"></i>
                                        </div>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center text-muted py-4">
                                        No study materials available for this level.
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Right Panel: Teaching Board -->
                <div class="col-md-8">
                    <div class="card shadow border-0" style="height: 75vh;">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2">
                            <h5 class="card-title font-weight-bold mb-0" id="boardTitle" style="font-size: 16px;">
                                <i class="fa fa-desktop text-success"></i> Teaching Board
                            </h5>
                            
                            <!-- Assign Homework Button -->
                            <form action="{{ route('coach.assign_homework', $schedule->id) }}" method="POST" id="assignHomeworkForm" style="display:none; margin: 0;">
                                @csrf
                                <input type="hidden" name="topic" id="homeworkTopic">
                                @if($schedule->class_ended_at)
                                    {{-- Class ended via END CLASS button → fully unlocked --}}
                                    <button type="submit" id="assignHomeworkBtn" class="btn btn-warning btn-sm shadow-sm font-weight-bold" onclick="return confirm('Assign this topic as homework to all students in the batch?')">
                                        <i class="fa fa-tasks"></i> Assign Homework <i class="fa fa-unlock" id="hwLockIcon"></i>
                                    </button>
                                @else
                                    {{-- Not ended yet → locked --}}
                                    <button type="submit" id="assignHomeworkBtn" class="btn btn-warning btn-sm shadow-sm font-weight-bold" onclick="return confirm('Assign this topic as homework to all students in the batch?')" disabled title="Please end the class first">
                                        <i class="fa fa-tasks"></i> Assign Homework <i class="fa fa-lock" id="hwLockIcon"></i>
                                    </button>
                                @endif
                            </form>
                        </div>
                        
                        <div class="card-body p-0 d-flex flex-column h-100">
                            @if(session('success'))
                                <div class="alert alert-success m-2">{{ session('success') }}</div>
                            @endif
                            <!-- Nav tabs for Puzzle / Solution -->
                            <style>
                                #materialTabs .nav-link {
                                    color: #333 !important;
                                    background-color: #e9ecef !important;
                                    border: 1px solid #dee2e6 !important;
                                    margin-right: 5px;
                                    border-radius: 5px 5px 0 0;
                                }
                                #materialTabs .nav-link.active {
                                    color: #fff !important;
                                    background-color: #c19b6c !important; /* Theme brown/gold */
                                    border-color: #c19b6c !important;
                                }
                            </style>
                            <ul class="nav nav-tabs nav-justified border-0" id="materialTabs" role="tablist" style="display:none;">
                                <li class="nav-item">
                                    <a class="nav-link active font-weight-bold" id="puzzle-tab" data-toggle="tab" href="#puzzle" role="tab">Puzzle PDF</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link font-weight-bold" id="solution-tab" data-toggle="tab" href="#solution" role="tab">Solution PDF</a>
                                </li>
                            </ul>

                            <div class="tab-content flex-grow-1 p-3 text-center" id="materialTabContent">
                                <!-- Default Empty State -->
                                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted" id="emptyState">
                                    <i class="fa fa-hand-pointer-o fa-4x mb-3"></i>
                                    <h5>Select a topic from the left to start teaching.</h5>
                                    <p>You can screen share this area in your Zoom meeting.</p>
                                </div>
                                
                                <!-- Puzzle Tab -->
                                <div class="tab-pane fade show active h-100" id="puzzle" role="tabpanel">
                                    <iframe id="puzzleFrame" src="" class="w-100 h-100 border-0" style="display:none;"></iframe>
                                    <div id="noPuzzleMsg" class="d-none mt-5">No puzzle available for this topic.</div>
                                </div>
                                
                                <!-- Solution Tab -->
                                <div class="tab-pane fade h-100" id="solution" role="tabpanel">
                                    <iframe id="solutionFrame" src="" class="w-100 h-100 border-0" style="display:none;"></iframe>
                                    <div id="noSolutionMsg" class="d-none mt-5">No solution available for this topic.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    let zoomLaunched = sessionStorage.getItem('zoom_launched_{{ $schedule->id }}') === 'true';

    function unlockHomework() {
        zoomLaunched = true;
        sessionStorage.setItem('zoom_launched_{{ $schedule->id }}', 'true');
        let btn = document.getElementById('assignHomeworkBtn');
        let icon = document.getElementById('hwLockIcon');
        if(btn) {
            btn.disabled = false;
            btn.title = "";
            if(icon) icon.className = "fa fa-unlock";
        }
    }

    function loadMaterial(puzzleUrl, solutionUrl, topic, saveState = true) {
        document.getElementById('emptyState').style.display = 'none';
        document.getElementById('materialTabs').style.display = 'flex';
        
        document.getElementById('boardTitle').innerHTML = '<i class="fa fa-desktop text-success"></i> Teaching Board: ' + topic;
        
        // Setup Homework form
        document.getElementById('assignHomeworkForm').style.display = 'inline-block';
        document.getElementById('homeworkTopic').value = topic;

        // Apply Zoom launch restriction on Assign Homework button
        let hwBtn = document.getElementById('assignHomeworkBtn');
        let hwIcon = document.getElementById('hwLockIcon');
        if (hwBtn) {
            if (zoomLaunched) {
                hwBtn.disabled = false;
                hwBtn.title = "";
                if(hwIcon) hwIcon.className = "fa fa-unlock";
            } else {
                hwBtn.disabled = true;
                hwBtn.title = "Please Launch Zoom Meeting first";
                if(hwIcon) hwIcon.className = "fa fa-lock";
            }
        }

        // Puzzle
        let pFrame = document.getElementById('puzzleFrame');
        let pMsg = document.getElementById('noPuzzleMsg');
        if (puzzleUrl) {
            pFrame.src = puzzleUrl + '#toolbar=0';
            pFrame.style.display = 'block';
            pMsg.classList.add('d-none');
        } else {
            pFrame.style.display = 'none';
            pMsg.classList.remove('d-none');
        }

        // Solution
        let sFrame = document.getElementById('solutionFrame');
        let sMsg = document.getElementById('noSolutionMsg');
        if (solutionUrl) {
            sFrame.src = solutionUrl + '#toolbar=0';
            sFrame.style.display = 'block';
            sMsg.classList.add('d-none');
        } else {
            sFrame.style.display = 'none';
            sMsg.classList.remove('d-none');
        }

        // Switch to Puzzle tab automatically
        $('.nav-tabs a[href="#puzzle"]').tab('show');

        // Save state so it survives page reload (e.g. after assigning homework)
        if (saveState) {
            sessionStorage.setItem('classroom_topic_{{ $schedule->id }}', JSON.stringify({
                puzzleUrl: puzzleUrl,
                solutionUrl: solutionUrl,
                topic: topic
            }));
        }
    }

    // Auto-load last selected topic on page refresh
    document.addEventListener('DOMContentLoaded', function() {
        let savedData = sessionStorage.getItem('classroom_topic_{{ $schedule->id }}');
        if(savedData) {
            let data = JSON.parse(savedData);
            loadMaterial(data.puzzleUrl, data.solutionUrl, data.topic, false); // false = no need to save again
        }

        // Prevent hash in URL on tab click
        $('.nav-tabs a').on('click', function (e) {
            e.preventDefault();
            $(this).tab('show');
        });
    });
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .list-group-item-action:hover {
        background-color: #f8f9fa;
        color: #007bff;
        border-left: 4px solid #007bff;
    }
</style>
</html>
