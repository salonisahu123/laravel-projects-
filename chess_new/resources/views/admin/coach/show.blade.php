<body class="">
<div class="wrapper">
<x-admin-sidebar />

<div class="main-panel">
<x-admin-header />

<style>
/* PROFILE HEADER */
.profile-header-card {
    display: flex;
    align-items: center;
    gap: 18px;
}
.profile-avatar-circle {
    width: 64px;
    height: 64px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--theme-btn-apply, #2563eb), #1d4ed8);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    flex-shrink: 0;
}

/* INFO BOX */
.info-field-box {
    background: #f8fafc;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid #edf2f7;
}
.info-field-box label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 2px;
    display: block;
}
.info-field-box .info-value {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
}

/* UPCOMING CARD */
.upcoming-item-box {
    padding: 14px 16px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #edf2f7;
    margin-bottom: 12px;
    transition: all 0.2s ease;
}
.upcoming-item-box:hover {
    background: #f1f5f9;
    border-color: #cbd5e0;
}
</style>

<div class="content">
<div class="row">

<!-- PROFILE HEADER & DETAILS -->
<div class="col-md-12">
<div class="card main-card mb-4">
<div class="card-header d-flex justify-content-between align-items-center">
  <div class="profile-header-card">
    <div class="profile-avatar-circle">
      {{ strtoupper(substr($coachProfile->full_name, 0, 1)) }}
    </div>
    <div>
      <h4 class="card-title mb-0">{{ $coachProfile->full_name }}</h4>
      <p class="text-muted small mb-0">{{ $coachProfile->email }}</p>
    </div>
  </div>
  <a href="{{ route('coach.index') }}" class="btn btn-secondary btn-sm">
    <i class="fa fa-arrow-left mr-1"></i> Back to Coaches
  </a>
</div>

<div class="card-body">
<div class="row g-3">
@foreach([
    'Email' => $coachProfile->email,
    'Phone' => $coachProfile->phone ?? '—',
    'Experience' => ($coachProfile->experience ?? 0).' yrs',
    'Charges' => '₹'.($coachProfile->charges ?? 0),
    'City' => $coachProfile->city_country ?? '—',
    'Qualification' => $coachProfile->qualification ?? '—',
    'FIDE ID' => $coachProfile->fide_id ?? '—',
    'Rating' => $coachProfile->rating ?? '—',
    'Coordinator Name'=> $coachProfile->coach_coordinator_name ?? '—',
    'Coordinator Number'=> $coachProfile->coach_coordinator_phone ?? '—',
] as $label => $value)
<div class="col-md-3 mb-3">
  <div class="info-field-box">
    <label>{{ $label }}</label>
    <div class="info-value">{{ $value }}</div>
  </div>
</div>
@endforeach
</div>
</div>
</div>
</div>

<!-- STATS -->
<div class="col-md-12 mb-4">
<div class="row">
  <div class="col-lg-3 col-md-6 mb-3">
    <div class="stat-card">
      <div>
        <div class="stat-title">Total Sessions</div>
        <div class="stat-value">{{ $totalSchedules }}</div>
      </div>
      <div class="stat-icon" style="background: #eff6ff; color: #2563eb;">
        <i class="fa fa-calendar-alt"></i>
      </div>
    </div>
  </div>

  <div class="col-lg-3 col-md-6 mb-3">
    <div class="stat-card">
      <div>
        <div class="stat-title">Completed</div>
        <div class="stat-value" style="color: #10b981;">{{ $completedSchedules }}</div>
      </div>
      <div class="stat-icon" style="background: #ecfdf5; color: #10b981;">
        <i class="fa fa-check-circle"></i>
      </div>
    </div>
  </div>

  <div class="col-lg-3 col-md-6 mb-3">
    <div class="stat-card">
      <div>
        <div class="stat-title">Pending</div>
        <div class="stat-value" style="color: #f59e0b;">{{ $pendingSchedules }}</div>
      </div>
      <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;">
        <i class="fa fa-clock"></i>
      </div>
    </div>
  </div>

  <div class="col-lg-3 col-md-6 mb-3">
    <div class="stat-card">
      <div>
        <div class="stat-title">Completion Rate</div>
        <div class="stat-value" style="color: #6366f1;">{{ $progress }}%</div>
      </div>
      <div class="stat-icon" style="background: #eef2ff; color: #6366f1;">
        <i class="fa fa-chart-line"></i>
      </div>
    </div>
  </div>
</div>
</div>

<!-- PROGRESS BAR -->
<div class="col-md-12 mb-4">
<div class="card main-card">
<div class="card-body py-3">
  <div class="d-flex justify-content-between mb-2">
    <span class="font-weight-bold text-dark small">Overall Schedule Completion</span>
    <span class="font-weight-bold text-primary small">{{ $progress }}%</span>
  </div>
  <div class="progress" style="height: 10px; border-radius: 6px; background-color: #f1f5f9;">
    <div class="progress-bar" style="width: {{ $progress }}%; background-color: var(--theme-btn-add, #10b981); border-radius: 6px;"></div>
  </div>
</div>
</div>
</div>

<!-- UPCOMING CLASSES -->
<div class="col-md-12 mb-4">
<div class="card main-card">
<div class="card-header d-flex justify-content-between align-items-center">
  <h5 class="card-title mb-0"><i class="fa fa-calendar-check mr-2 text-primary"></i>Upcoming Classes</h5>
  <span class="badge badge-info">{{ $upcomingSchedules->count() }} Classes</span>
</div>

<div class="card-body">
@forelse($upcomingSchedules as $schedule)
  <div class="upcoming-item-box d-flex justify-content-between align-items-center">
    <div>
      <strong class="text-dark">{{ $schedule->class->class_name ?? 'Class' }}</strong>
      <div class="text-muted small mt-1">
        <i class="fa fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}
        &bull;
        <i class="fa fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}
      </div>
      <div class="text-muted small">
        {{ \Carbon\Carbon::parse($schedule->schedule_date)->diffForHumans() }}
      </div>
    </div>
    <span class="badge badge-warning text-dark font-weight-bold">Upcoming</span>
  </div>
@empty
  <p class="text-muted text-center py-3 mb-0">No upcoming classes scheduled.</p>
@endforelse
</div>
</div>
</div>

<!-- ASSIGNED BATCHES -->
<div class="col-md-12 mb-4">
<div class="card main-card">
<div class="card-header">
  <h5 class="card-title mb-0"><i class="fa fa-layer-group mr-2 text-primary"></i>Assigned Batches</h5>
</div>
<div class="card-body">
  @forelse($coachProfile->batches as $batch)
    <span class="badge badge-primary px-3 py-2 mr-2 mb-2" style="font-size: 0.85rem; border-radius: 8px;">
      <i class="fa fa-check mr-1"></i> {{ $batch->batch_name }}
    </span>
  @empty
    <p class="text-muted mb-0">No batches currently assigned.</p>
  @endforelse
</div>
</div>
</div>

<!-- CLASSES TABLE -->
<div class="col-md-12 mb-4">
<div class="card main-card">
<div class="card-header">
  <h5 class="card-title mb-0"><i class="fa fa-chalkboard-teacher mr-2 text-primary"></i>Coach Classes</h5>
</div>
<div class="card-body">
<div class="table-responsive">
  <table class="table unified-table table-hover align-middle">
    <thead>
      <tr>
        <th>Class Name</th>
        <th>Date</th>
        <th>Time</th>
      </tr>
    </thead>
    <tbody>
      @forelse($coachProfile->classes as $class)
        <tr>
          <td><strong class="text-dark">{{ $class->class_name }}</strong></td>
          <td>{{ \Carbon\Carbon::parse($class->class_date)->format('d M Y') }}</td>
          <td>{{ \Carbon\Carbon::parse($class->class_time)->format('h:i A') }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="3" class="text-center text-muted py-3">No classes assigned.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
</div>
</div>
</div>

<!-- BATCH HISTORY TABLE -->
<div class="col-md-12 mb-4">
<div class="card main-card">
<div class="card-header">
  <h5 class="card-title mb-0"><i class="fa fa-history mr-2 text-primary"></i>Batch Assignment History</h5>
</div>
<div class="card-body">
<div class="table-responsive">
  <table class="table unified-table table-hover align-middle">
    <thead>
      <tr>
        <th>Batch Name</th>
        <th>Assigned</th>
        <th>Removed</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($coachProfile->batchHistory as $row)
        <tr>
          <td><strong>{{ $row->batch->batch_name ?? '—' }}</strong></td>
          <td>{{ \Carbon\Carbon::parse($row->assigned_at)->diffForHumans() }}</td>
          <td>{{ $row->removed_at ? \Carbon\Carbon::parse($row->removed_at)->diffForHumans() : '—' }}</td>
          <td>
            @if($row->removed_at)
              <span class="badge badge-danger">Removed</span>
            @else
              <span class="badge badge-success">Active</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center text-muted py-3">No batch assignment history recorded.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
</div>
</div>
</div>

</div>
</div>

<x-admin-footer />
</div>
</div>
</body>