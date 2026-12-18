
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

  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 🔴 Today's New Homework Notification Banner --}}
    @php
      $todayAssignments = $assignments->filter(function($a) {
          return \Carbon\Carbon::parse($a->assignment_date)->isToday();
      });
    @endphp

    @if($todayAssignments->count() > 0)
      <div class="alert" style="background: linear-gradient(135deg, #ff416c, #ff4b2b); color: #fff; border: none; border-radius: 10px; padding: 14px 20px; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(255,65,108,0.3);">
        <div class="d-flex align-items-center">
          <i class="fa fa-bell fa-lg mr-3" style="animation: pulse 1s infinite;"></i>
          <div>
            <strong style="font-size: 15px;">🆕 New Homework Assigned Today!</strong>
            <ul class="mb-0 mt-1" style="font-size: 13px; padding-left: 18px;">
              @foreach($todayAssignments as $ta)
                <li>
                  <strong>{{ $ta->assignment_name }}</strong> — Batch: {{ $ta->batch_name }}
                  &nbsp;|&nbsp; <i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($ta->assignment_time)->format('h:i A') }}
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    @endif

    <style>
      @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.5;} }
      .new-assignment-row { background-color: #fff8e1 !important; border-left: 4px solid #ff9800; }
      .new-assignment-row td { font-weight: 600; }
      .badge-new { background: #ff416c; color: #fff; font-size: 11px; padding: 2px 7px; border-radius: 20px; margin-left: 6px; vertical-align: middle; }
    </style>

    <div class="table-responsive">
      <table class="table table-striped">
        <thead class="text-primary">
          <tr>
              <th>#</th>
          <th>Assignment Name</th>
          <th>Batch</th>
          <th>Assignment PDF</th>
          <th>Date</th>
          <th>Time</th>
          </tr>
        </thead>
          <tbody>
        @forelse ($assignments as $index => $assignment)
          @php $isToday = \Carbon\Carbon::parse($assignment->assignment_date)->isToday(); @endphp
          <tr class="{{ $isToday ? 'new-assignment-row' : '' }}">
            <td>{{ $index + 1 }}</td>
            <td>
              {{ $assignment->assignment_name ?? '—' }}
              @if($isToday)<span class="badge-new">NEW</span>@endif
            </td>
            <td>{{ $assignment->batch_name ?? '—' }}</td>
            <td>
              @if($assignment->assignment_pdf)
                <a href="{{ asset('assets/assignments/' . $assignment->assignment_pdf) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                  <i class="fa fa-file-pdf-o"></i> View PDF
                </a>
              @else
                —
              @endif
            </td>
            <td>{{ \Carbon\Carbon::parse($assignment->assignment_date)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($assignment->assignment_time)->format('h:i A') }}</td>
          
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted">No assignments scheduled yet</td>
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
