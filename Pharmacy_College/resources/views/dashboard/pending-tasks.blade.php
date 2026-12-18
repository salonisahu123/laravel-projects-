@extends('layouts.master')

@section('title', 'Pending Tasks Board | SRGI College of Pharmacy')

@section('css')
<style>
.dashboard-page { width: 100%; padding: 0; min-height: 82vh; }
.dashboard-top { width: 100%; margin-bottom: 18px; }
.dashboard-top-inner {
    width: 100%; background: var(--color-bg-surface); border-radius: var(--radius-lg); padding: 18px var(--space-6);
    border: 1px solid var(--color-border); border-left: 5px solid var(--color-primary);
    display: flex; justify-content: space-between; align-items: center; gap: var(--space-4);
    box-shadow: var(--shadow-sm); flex-wrap: wrap;
}
.greeting-box h6 { margin: 0; font-size: var(--fs-body-sm); color: var(--color-text-muted); font-weight: var(--fw-semibold); text-transform: uppercase; letter-spacing: 0.5px; }
.greeting-box h4 { margin: 3px 0 0; font-size: var(--fs-h2); font-weight: var(--fw-bold); color: var(--color-primary-dark); font-family: var(--font-heading); }
.right-side { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.filter-select {
    height: 42px; border: 1px solid var(--color-border-strong); border-radius: var(--radius-sm); padding: 0 var(--space-3);
    min-width: 180px; background: var(--color-bg-surface); font-size: var(--fs-body); color: var(--color-primary-dark); font-weight: var(--fw-medium);
}

.legend-card {
    display: flex; align-items: center; gap: 18px; flex-wrap: wrap;
    padding: 13px 18px; background: var(--color-bg-surface); border: 1px solid var(--color-border);
    border-radius: var(--radius-md); box-shadow: var(--shadow-xs); margin-bottom: 14px;
}
.legend-item { display: flex; align-items: center; gap: var(--space-2); font-size: var(--fs-body-sm); font-weight: var(--fw-semibold); color: var(--color-text-body); }
.legend-swatch { width: 14px; height: 14px; border-radius: var(--radius-xs); display: inline-block; flex-shrink: 0; }

.refresh-strip {
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    padding: var(--space-3) 18px; background: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md);
    box-shadow: var(--shadow-xs); margin-bottom: var(--space-5);
}
.timer-pill {
    display: inline-flex; align-items: center; gap: var(--space-2); padding: 7px 14px;
    background: var(--color-bg-muted); border: 1px solid var(--color-border); border-radius: var(--radius-sm);
    font-size: 14px; font-weight: var(--fw-semibold); color: var(--color-primary-dark);
}

/* Balanced 3-Column Grid (6 columns = 2 neat rows of 3) */
.board-wrapper {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: var(--space-6);
}
@media (max-width: 1199px) { .board-wrapper { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 767px) { .board-wrapper { grid-template-columns: 1fr; } }

.task-list {
    background: var(--color-bg-surface); border-radius: var(--radius-lg); border: 1px solid var(--color-border);
    box-shadow: var(--shadow-sm);
    display: flex; flex-direction: column; overflow: hidden;
    min-height: 290px; max-height: 410px;
}
.task-list .header {
    padding: 14px 18px; border-bottom: 2px solid var(--color-primary-light);
    display: flex; justify-content: space-between; align-items: center; background: var(--color-bg-surface);
}
.task-list .header h2 { margin: 0; font-size: 1.05rem; font-weight: var(--fw-bold); color: var(--color-primary-dark); font-family: var(--font-heading); }
.task-list .header .badge {
    min-width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;
    border-radius: var(--radius-full); background: var(--color-primary); color: var(--color-text-inverse); font-size: 13px; font-weight: var(--fw-bold); padding: 0 var(--space-2);
}
.list { list-style: none; margin: 0; padding: 14px; overflow-y: auto; flex: 1; }
.list::-webkit-scrollbar { width: 5px; }
.list::-webkit-scrollbar-thumb { background: var(--color-border-strong); border-radius: 10px; }

.task-item {
    width: 100%; background: var(--color-bg-subtle); border: 1px solid var(--color-border); border-radius: 10px;
    padding: 13px 15px; margin-bottom: 10px; transition: transform var(--transition-fast), box-shadow var(--transition-fast);
    height: auto !important; min-height: 0 !important; display: block !important;
}
.task-item:last-child { margin-bottom: 0; }
.task-item:hover { transform: translateY(-2px); box-shadow: var(--shadow-sm); }
.task-title { font-size: var(--fs-body); font-weight: var(--fw-bold); color: var(--color-primary-dark); line-height: var(--lh-snug); display: block; text-decoration: none; }
.task-title:hover { color: var(--color-primary); text-decoration: none; }
.task-meta { display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-2); margin-top: var(--space-2); font-size: 12.5px; color: var(--color-text-secondary); }
.task-loc { margin-top: 6px; font-size: 12.5px; font-weight: var(--fw-semibold); color: var(--color-primary); }
.empty-task { padding: 55px var(--space-3); text-align: center; font-size: 14px; color: var(--color-text-subtle); font-weight: var(--fw-medium); }

/* 6-Color Urgency Highlights */
.task-item.overdue-highlight { background: var(--color-danger-tint) !important; border-color: var(--color-rose-border) !important; border-left: 5px solid var(--color-danger) !important; }
.task-item.inprogress-overdue-highlight { background: var(--color-purple-soft) !important; border-color: var(--color-purple-border) !important; border-left: 5px solid var(--color-purple) !important; }
.task-item.due-today-highlight { background: var(--color-orange-soft) !important; border-color: var(--color-orange-border) !important; border-left: 5px solid var(--color-orange) !important; }
.task-item.inprogress-neardue-highlight { background: var(--color-warning-tint) !important; border-color: var(--color-warning-light) !important; border-left: 5px solid var(--color-warning-strong) !important; }
.task-item.in-progress-highlight { background: var(--color-secondary-tint) !important; border-color: var(--color-success-border) !important; border-left: 5px solid var(--color-secondary) !important; }
.task-item.recent-highlight { background: var(--color-info-soft) !important; border-color: var(--color-border-info) !important; border-left: 5px solid var(--color-info) !important; }
</style>
@endsection

@section('content')
<div class="dashboard-page">
    <div class="dashboard-top">
        <div class="dashboard-top-inner">
            <div class="greeting-box">
                <h6>Welcome Back</h6>
                <h4>{{ Auth::user()->name }}</h4>
            </div>

            <div class="right-side">
                <form method="GET" action="{{ route('admin.pending-tasks') }}" class="d-flex align-items-center flex-wrap" style="gap:10px;">
                    <select name="filter_type" id="filterType" class="filter-select">
                        <option value="location" {{ $filterType === 'location' ? 'selected' : '' }}>Location / Lab</option>
                        <option value="department" {{ $filterType === 'department' ? 'selected' : '' }}>Department</option>
                    </select>

                    <div id="locationBox" style="{{ $filterType === 'department' ? 'display:none;' : '' }}">
                        <select name="location_id" class="filter-select" onchange="this.form.submit()">
                            <option value="">Select Location</option>
                            <option value="all" {{ $locationId === 'all' ? 'selected' : '' }}>All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ (string)$locationId === (string)$loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="departmentBox" style="{{ $filterType === 'department' ? '' : 'display:none;' }}">
                        <select name="department_id" class="filter-select" onchange="this.form.submit()">
                            <option value="">Select Department</option>
                            <option value="all" {{ $departmentId === 'all' ? 'selected' : '' }}>All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string)$departmentId === (string)$dept->id ? 'selected' : '' }}>{{ $dept->dept_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <button type="button" class="btn btn-outline-primary d-inline-flex align-items-center" style="height:40px; font-weight:600; gap:7px;" onclick="window.location.reload();">
                    <i class="fa-solid fa-rotate-right"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </div>

    {{-- 6-Color Urgency Legend --}}
    <div class="legend-card">
        <div class="legend-item"><span class="legend-swatch" style="background:#dc2626;"></span> Without Starting - Already Over Due</div>
        <div class="legend-item"><span class="legend-swatch" style="background:#7c3aed;"></span> In Progress - Already Over Due</div>
        <div class="legend-item"><span class="legend-swatch" style="background:#ea580c;"></span> Without Starting - Today/Tomorrow Due</div>
        <div class="legend-item"><span class="legend-swatch" style="background:#eab308;"></span> In Progress - Today/Tomorrow Due</div>
        <div class="legend-item"><span class="legend-swatch" style="background:#16a34a;"></span> In Progress</div>
        <div class="legend-item"><span class="legend-swatch" style="background:#2563eb;"></span> Recently Added</div>
    </div>

    {{-- Auto-Refresh Bar --}}
    <div class="refresh-strip">
        <span class="timer-pill">
            <i class="fa-solid fa-clock text-primary"></i>
            Next Refresh in: <span id="nextRefreshTime" class="text-primary font-weight-bold">05:00</span>
        </span>
        <div class="d-flex align-items-center" style="gap:10px;">
            <a href="{{ route('admin.tasks.index') }}" class="btn btn-warning btn-sm px-3">
                <i class="fa-solid fa-plus mr-1"></i> Manage Tasks
            </a>
            <button type="button" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center" onclick="window.location.reload();" style="gap:6px;">
                <i class="fa-solid fa-rotate-right"></i> Refresh Now
            </button>
        </div>
    </div>

    {{-- Balanced 3x2 Kanban Grid --}}
    <div class="board-wrapper" id="board">
        @foreach($categories as $category)
            @php $catTasks = $category->tasks; @endphp
            <div class="task-list">
                <div class="header">
                    <h2>{{ $category->name }}</h2>
                    <span class="badge">{{ $catTasks->count() }}</span>
                </div>

                <ul class="list">
                    @forelse($catTasks as $task)
                        @php
                            $today = \Carbon\Carbon::today();
                            $toDate = \Carbon\Carbon::parse($task->to_date)->startOfDay();
                            $status = trim(strtolower($task->status));
                            $isPending = $status === 'pending';
                            $isInProgress = $status === 'in_progress';
                            $isOverdue = $toDate->lessThan($today);
                            $isNearDue = $toDate->equalTo($today) || $toDate->equalTo($today->copy()->addDay());
                            $isRecent = $task->created_at ? $task->created_at->greaterThanOrEqualTo(now()->subHours(24)) : false;

                            $highlightClass = '';
                            if ($isPending && $isOverdue) {
                                $highlightClass = 'overdue-highlight';
                            } elseif ($isInProgress && $isOverdue) {
                                $highlightClass = 'inprogress-overdue-highlight';
                            } elseif ($isInProgress && $isNearDue) {
                                $highlightClass = 'inprogress-neardue-highlight';
                            } elseif ($isPending && $isNearDue) {
                                $highlightClass = 'due-today-highlight';
                            } elseif ($isInProgress) {
                                $highlightClass = 'in-progress-highlight';
                            } elseif ($isRecent) {
                                $highlightClass = 'recent-highlight';
                            }
                        @endphp
                        <li class="task-item {{ $highlightClass }}">
                            <a href="{{ route('admin.tasks.index') }}" class="task-title">{{ $task->title }}</a>
                            <div class="task-meta">
                                <span><i class="fa-regular fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($task->from_date)->format('d M') }} &ndash; {{ \Carbon\Carbon::parse($task->to_date)->format('d M Y') }}</span>
                                <span class="badge badge-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }}" style="font-size:10px; padding:2px 7px;">
                                    {{ strtoupper($task->priority) }}
                                </span>
                            </div>
                            @if($task->location)
                                <div class="task-loc">
                                    <i class="fa-solid fa-map-location-dot mr-1"></i>{{ $task->location->name }}
                                </div>
                            @endif
                        </li>
                    @empty
                        <li class="empty-task">
                            <i class="fa-regular fa-folder-open d-block mb-2" style="font-size:22px; color:#cbd5e1;"></i>
                            No pending tasks
                        </li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const filterType = document.getElementById("filterType");
    if (filterType) {
        filterType.addEventListener("change", function () {
            let url = new URL(window.location.href);
            url.searchParams.delete("location_id");
            url.searchParams.delete("department_id");
            url.searchParams.set("filter_type", this.value);
            window.location.href = url.toString();
        });
    }

    let refreshSeconds = 300;
    function updateRefreshTimer() {
        let m = Math.floor(refreshSeconds / 60);
        let s = refreshSeconds % 60;
        const el = document.getElementById('nextRefreshTime');
        if (el) {
            el.innerText = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        }
        if (refreshSeconds <= 0) {
            window.location.reload();
            return;
        }
        refreshSeconds--;
    }
    updateRefreshTimer();
    setInterval(updateRefreshTimer, 1000);
});
</script>
@endsection
