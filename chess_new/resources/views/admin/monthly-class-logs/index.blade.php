<body>
  <div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
      <x-admin-header />
      <div class="content">
        <div class="container-fluid">

          {{-- Summary Stats --}}
          <div class="row mb-4">
            <div class="col-6 col-md-3 mb-2">
              <div class="stat-card">
                <div class="stat-label">Total Logs</div>
                <div class="stat-value text-dark">{{ $totalLogs }}</div>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
              <div class="stat-card">
                <div class="stat-label">Completed</div>
                <div class="stat-value text-success">{{ $completedLogs }}</div>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
              <div class="stat-card">
                <div class="stat-label">Pending</div>
                <div class="stat-value text-warning">{{ $pendingLogs }}</div>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
              <div class="stat-card">
                <div class="stat-label">Cancelled</div>
                <div class="stat-value text-danger">{{ $cancelledLogs }}</div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card main-card">
                <div class="card-header">
                  <h4 class="card-title mb-1">
                    <i class="fa fa-calendar-alt mr-2"></i>Monthly Class Logs
                  </h4>
                  <p class="text-muted small mb-0">Track coach sessions, batch classes and monthly activities.</p>
                </div>
                <div class="card-body">

                  {{-- Filters --}}
                  <div class="filter-container mb-4">
                    <form method="GET" action="{{ route('monthly-class-logs.index') }}">
                      <div class="row align-items-end">

                        <div class="col-lg-2 col-md-4 mb-2">
                          <label class="font-weight-bold small">Month</label>
                          <select name="month" class="form-control">
                            <option value="">All Months</option>
                            @for($i = 1; $i <= 12; $i++)
                              <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                              </option>
                            @endfor
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-4 mb-2">
                          <label class="font-weight-bold small">Year</label>
                          <select name="year" class="form-control">
                            <option value="">All Years</option>
                            @foreach($years as $year)
                              <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                          </select>
                        </div>

                        @if(auth()->user()->user_type != 'coach')
                        <div class="col-lg-2 col-md-4 mb-2">
                          <label class="font-weight-bold small">Coach</label>
                          <select name="coach" class="form-control">
                            <option value="">All Coaches</option>
                            @foreach($coaches as $coach)
                              <option value="{{ $coach->id }}" {{ request('coach') == $coach->id ? 'selected' : '' }}>
                                {{ $coach->name }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                        @endif

                        <div class="col-lg-2 col-md-4 mb-2">
                          <label class="font-weight-bold small">Batch</label>
                          <select name="batch" class="form-control">
                            <option value="">All Batches</option>
                            @foreach($batches as $batch)
                              <option value="{{ $batch->id }}" {{ request('batch') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->batch_name }}
                              </option>
                            @endforeach
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-4 mb-2">
                          <label class="font-weight-bold small">Status</label>
                          <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled_by_coach" {{ request('status') == 'cancelled_by_coach' ? 'selected' : '' }}>Cancelled (Coach)</option>
                            <option value="cancelled_by_student" {{ request('status') == 'cancelled_by_student' ? 'selected' : '' }}>Cancelled (Student)</option>
                          </select>
                        </div>

                        <div class="col-lg-2 col-md-4 mb-2">
                          <label class="font-weight-bold small">Session Date</label>
                          <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                        </div>

                        <div class="col-md-12 mt-2 d-flex" style="gap: 10px;">
                          <button type="submit" class="btn btn-apply-filter" style="margin: 0 !important;">
                            <i class="fa fa-filter mr-1"></i> Filter
                          </button>
                          <a href="{{ route('monthly-class-logs.index') }}" class="btn btn-reset-filter" style="margin: 0 0 0 10px !important;">
                            <i class="fa fa-undo mr-1"></i> Reset
                          </a>
                        </div>
                      </div>
                    </form>
                  </div>

                  {{-- Table --}}
                  <div class="table-responsive">
                    <table class="table unified-table table-hover" id="classLogTable">
                      <thead>
                        <tr>
                          <th style="width: 50px;">S.No</th>
                          <th>Coach</th>
                          <th>Batch</th>
                          <th>Class Name</th>
                          <th>Session Date</th>
                          <th>Class Time</th>
                          <th>Session Duration</th>
                          <th>Assigned By</th>
                          <th style="text-align: center;">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($logs as $log)
                        <tr>
                          <td>{{ $logs->firstItem() + $loop->index }}</td>

                          <td><strong class="text-dark">{{ $log->user->name ?? '-' }}</strong></td>

                          <td>
                            <span class="badge badge-info" title="{{ optional($log->batch)->batch_name }}">
                              {{ optional($log->batch)->batch_name ?? $log->batch_name ?? 'Deleted Batch' }}
                            </span>
                          </td>

                          <td>{{ $log->class_name ?? optional($log->class)->class_name ?? '-' }}</td>

                          <td>{{ \Carbon\Carbon::parse($log->schedule_date)->format('d M Y') }}</td>

                          <td>{{ \Carbon\Carbon::parse($log->schedule_time)->format('g:i A') }}</td>

                          <td>
                            @php
                              $dayOfWeek = \Carbon\Carbon::parse($log->schedule_date)->format('D');
                              $batchSchedule = \App\Models\BatchSchedule::where('batch_id', $log->batch_id)
                                                ->where('day', $dayOfWeek)->first();
                              $durationStr = '-';
                              if ($batchSchedule && $batchSchedule->start_time && $batchSchedule->end_time) {
                                $start = \Carbon\Carbon::parse($batchSchedule->start_time);
                                $end   = \Carbon\Carbon::parse($batchSchedule->end_time);
                                $diff  = $start->diffInMinutes($end);
                                $hours = floor($diff / 60); $mins = $diff % 60;
                                if ($hours > 0 && $mins > 0) $durationStr = $hours.'h '.$mins.'m';
                                elseif ($hours > 0) $durationStr = $hours.' Hr';
                                else $durationStr = $mins.' Min';
                              }
                            @endphp
                            {{ $durationStr }}
                          </td>

                          <td>Admin</td>

                          <td style="text-align: center;">
                            @if($log->status == 'completed')
                              <span class="badge badge-active">Completed</span>
                            @elseif(in_array($log->status, ['cancelled_by_coach','cancelled_by_student','admin_cancelled']))
                              <span class="badge badge-inactive">Cancelled</span>
                            @else
                              <span class="badge badge-pending">Scheduled</span>
                            @endif
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="9" class="text-center text-muted py-4">No Monthly Logs Found</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>

                    <div class="d-flex justify-content-end mt-4">
                      {{ $logs->links() }}
                    </div>
                  </div>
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