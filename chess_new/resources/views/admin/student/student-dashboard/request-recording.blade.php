
<body class="">
  <div class="wrapper ">
 <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
    <x-admin-header />
      <!-- End Navbar -->
      <div class="content">
        <div class="row">
          <div class="col-md-12">
          <div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title">Recordings</h4>
    <a href="{{ route('student.recordings.create') }}" class="btn btn-success btn-sm">Request Recordings</a>
  </div>

  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<div class="table-responsive">
<table class="table table-hover align-middle">
  <thead class="table-primary text-center">
    <tr>
      <th>#</th>
      <th>Class / Schedule</th>
      <th>Reason</th>
      <th>Status</th>
      <th>Requested At</th>
      <th>Pass Code</th>
      <th>Action</th>
    </tr>
  </thead>

<tbody class="text-center">
  @forelse ($recordings as $index => $record)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>
        <strong>{{ $record->class_name ?? '—' }}</strong><br>
        <small class="text-muted">
          {{ \Carbon\Carbon::parse($record->schedule_date)->format('d M Y') }}
          {{ \Carbon\Carbon::parse($record->schedule_time)->format('h:i A') }}
        </small>
      </td>
      <td>{{ $record->reason ?? '—' }}</td>
      <td>
        @if($record->status === 'pending')
          <span class="badge bg-warning text-dark">Pending</span>
        @elseif($record->status === 'approved')
          <span class="badge bg-success">Approved</span>
        @elseif($record->status === 'uploaded')
          <span class="badge bg-info text-dark">Uploaded</span>
        @else
          <span class="badge bg-danger">Rejected</span>
        @endif
      </td>
      <td>{{ \Carbon\Carbon::parse($record->created_at)->format('d M Y, h:i A') }}</td>
         <td>{{ $record->passcode ?? '—' }}</td>
      <!-- ✅ New Column: View Recording Button -->
      <td>
        @if($record->status === 'uploaded' && $record->recording_path)
          <a href="{{ $record->recording_path}}"
             target="_blank"
             class="btn btn-info btn-sm">
            <i class="bi bi-play-circle"></i> View Recording
          </a>
        @else
          <span class="text-muted">—</span>
        @endif
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="6" class="text-muted text-center">No recording requests found.</td>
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
