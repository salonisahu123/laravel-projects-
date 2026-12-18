<body class="">
  <div class="wrapper">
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
                <h4 class="card-title">Classroom</h4>
              </div>
              <div class="card-body">
              
                @if(session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                  <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <!-- ✅ Tabs for Table & Calendar View -->
                <style>
                  #scheduleTabs {
                    border-bottom: 2px solid #e2e8f0;
                    gap: 8px;
                  }
                  #scheduleTabs .nav-link {
                    color: #334155 !important;
                    background-color: #f1f5f9 !important;
                    border: 1px solid #cbd5e1 !important;
                    border-bottom: none !important;
                    border-radius: 8px 8px 0 0 !important;
                    font-weight: 600 !important;
                    font-size: 0.9rem !important;
                    padding: 9px 18px !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    gap: 6px;
                  }
                  #scheduleTabs .nav-link:hover {
                    background-color: #e2e8f0 !important;
                    color: #0f172a !important;
                  }
                  #scheduleTabs .nav-link.active {
                    background-color: #2563eb !important;
                    border-color: #2563eb !important;
                    color: #ffffff !important;
                  }
                  #studentCalendar .fc-daygrid-event,
                  #studentCalendar .fc-timegrid-event {
                    white-space: normal !important;
                    height: auto !important;
                    overflow: visible !important;
                    align-items: flex-start !important;
                    padding: 4px 6px !important;
                    border-radius: 5px !important;
                    margin-bottom: 3px !important;
                    line-height: 1.25 !important;
                    cursor: pointer;
                  }
                  #studentCalendar .fc-daygrid-event .fc-event-main-frame {
                    display: flex !important;
                    flex-wrap: wrap !important;
                    align-items: baseline !important;
                  }
                  #studentCalendar .fc-daygrid-event .fc-event-main,
                  #studentCalendar .fc-daygrid-event .fc-event-main-frame,
                  #studentCalendar .fc-daygrid-event .fc-event-title,
                  #studentCalendar .fc-daygrid-event .fc-event-title-container,
                  #studentCalendar .fc-daygrid-event .fc-event-time {
                    white-space: normal !important;
                    overflow: visible !important;
                    text-overflow: unset !important;
                    word-break: break-word !important;
                    min-width: 0 !important;
                    font-size: 11px !important;
                    line-height: 1.3 !important;
                  }
                  #studentCalendar .fc-daygrid-event .fc-event-time {
                    font-weight: 700 !important;
                    margin-right: 4px !important;
                  }
                </style>
                <ul class="nav nav-tabs mb-4" id="scheduleTabs" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="table-tab" data-toggle="tab" href="#tableView" role="tab" aria-controls="tableView" aria-selected="true">
                        <i class="fa fa-list mr-1"></i> List View
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="calendar-tab" data-toggle="tab" href="#calendarView" role="tab" aria-controls="calendarView" aria-selected="false">
                        <i class="fa fa-calendar mr-1"></i> My Calendar
                    </a>
                  </li>
                </ul>

                <div class="tab-content" id="scheduleTabsContent">
                  
                  <!-- Calendar View Tab -->
                  <div class="tab-pane fade" id="calendarView" role="tabpanel" aria-labelledby="calendar-tab">
                    
                    <div class="mb-3 d-flex flex-wrap" style="gap: 15px;">
                        <span class="badge" style="background:#ffc107; color:#fff; font-size:13px; padding:6px 10px;">⏳ Upcoming / Pending</span>
                        <span class="badge" style="background:#28a745; color:#fff; font-size:13px; padding:6px 10px;">✅ Attended</span>
                        <span class="badge" style="background:#dc3545; color:#fff; font-size:13px; padding:6px 10px;">🚨 Absent</span>
                        <span class="badge" style="background:#6c757d; color:#fff; font-size:13px; padding:6px 10px;">❌ Cancelled</span>
                    </div>
                    
                    <div id="studentCalendar" style="background: #fff; padding: 15px; border-radius: 8px; border: 1px solid #eee; min-height: 500px;"></div>
                  </div>

                  <!-- Table View Tab -->
                  <div class="tab-pane fade show active" id="tableView" role="tabpanel" aria-labelledby="table-tab">
                    <div class="table-responsive">
                      <table class="table table-hover">
                        <thead class="text-primary">
                      <tr>
                        <th>#</th>
                        <th>Class Name</th>
                        <th>Batch</th>
                        <th>Class Link</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse ($schedules as $index => $schedule)
                      @php

                      $studentCount = \App\Models\Student::where('batch_id', $schedule->batch_id)
                      ->where('status', 'active')
                      ->count();

                      @endphp

                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $schedule->class_name ?? '—' }}</td>
                        <td>{{ $schedule->batch_name ?? '—' }}</td>

                        <td class="meeting-status-cell" 
                            data-schedule-id="{{ $schedule->id }}" 
                            data-status="{{ $schedule->status }}">
                          @if($schedule->status == 'pending')

                          @if($schedule->is_started && $schedule->zoom_join_url)

                          <a href="{{ route('student.schedule.join', $schedule->id) }}"
                            target="_blank"
                            class="btn btn-success btn-sm">
                            Join Class
                          </a>
                          @else

                          <div class="countdown-timer" style="display: inline-block; min-width: 145px;"
                               data-datetime="{{ $schedule->schedule_date }} {{ $schedule->schedule_time }}" 
                               data-url="{{ $schedule->zoom_join_url ? route('student.schedule.join', $schedule->id) : '' }}"
                               data-role="student">
                              <button class="btn btn-dark btn-sm text-nowrap" disabled style="color:#fff; font-weight:bold; background-color:#343a40; border-color:#343a40; min-width:135px; display:inline-block; font-variant-numeric: tabular-nums;">
                                <i class="fa fa-clock-o"></i> <span class="timer-text">--:--:--</span>
                              </button>
                          </div>
                          @endif

                          @elseif($schedule->status == 'cancelled_by_coach' || $schedule->status == 'admin_cancelled')
                          <button class="btn btn-danger btn-sm" disabled>
                            Cancelled by Coach
                          </button>

                          @elseif($schedule->status == 'cancelled_by_student')
                          <button class="btn btn-secondary btn-sm" disabled>
                            Cancelled by You
                          </button>

                          @endif
                        </td>

                        <td>{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}</td>

                        <td>
                          {{-- Cancel class disabled at student level; reserved for admin --}}
                          @if(Auth::user()->user_type == 'admin')
                            @if($studentCount == 1)
                              @if($schedule->status == 'pending')
                                @php
                                    $canCancel = now()->diffInMinutes(
                                        \Carbon\Carbon::parse($schedule->schedule_date . ' ' . $schedule->schedule_time),
                                        false
                                    ) >= 360;
                                @endphp

                                @if($canCancel)
                                <form action="{{ route('student.schedule.cancel', $schedule->id) }}"
                                  method="POST"
                                  class="studentCancelForm"
                                  data-date="{{ $schedule->schedule_date }}"
                                  data-time="{{ $schedule->schedule_time }}"
                                  style="display:inline;">
                                  @csrf
                                  <button type="submit" class="btn btn-warning btn-sm">Cancel Class</button>
                                </form>
                                @else
                                <button class="btn btn-secondary btn-sm" disabled style="opacity: 0.6; cursor: not-allowed; text-transform: uppercase;">
                                    Cancel Class
                                </button>
                                @endif
                              @elseif($schedule->status == 'cancelled_by_student')
                                <button class="btn btn-secondary btn-sm" disabled>Cancelled</button>
                              @endif
                            @endif
                          @else
                            @if(in_array($schedule->status, ['cancelled_by_student', 'cancelled_by_coach', 'admin_cancelled']))
                              <span class="badge badge-secondary">Cancelled</span>
                            @else
                              <span class="text-muted">—</span>
                            @endif
                          @endif
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="7" class="text-center text-muted py-4" style="font-size: 15px; font-weight: 600;">
                          <i class="fa fa-calendar-times-o mr-1 text-secondary"></i> No Class Today
                        </td>
                      </tr>
                      @endforelse
                    </tbody>

                  </table>
                </div>
              </div> <!-- End Table View Tab -->
            </div> <!-- End Tab Content -->

          </div>
        </div>

      </div>
    </div>
  </div>

  <x-admin-footer />
</div>
</div>

<!-- Calendar Class Detail Modal -->
<div class="modal fade" id="studentCalendarEventModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: 0;">
      <div class="modal-header bg-dark text-white" style="border-radius: 12px 12px 0 0;">
        <h5 class="modal-title font-weight-bold mb-0 text-white">
          <i class="fa fa-calendar-check-o mr-2"></i>Class Details
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-2"><strong>Class Name:</strong> <span id="calModalClassName" class="text-primary font-weight-bold">—</span></div>
        <div class="mb-2"><strong>Batch:</strong> <span id="calModalBatchName">—</span></div>
        <div class="mb-2"><strong>Date:</strong> <span id="calModalDate">—</span></div>
        <div class="mb-2"><strong>Time:</strong> <span id="calModalTime">—</span></div>
        <div><strong>Status:</strong> <span id="calModalStatus" class="badge text-white">—</span></div>
      </div>
      <div class="modal-footer bg-light" style="border-radius: 0 0 12px 12px;">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- FullCalendar JS & CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('studentCalendar');
    if (calendarEl) {
        var calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: 'dayGridMonth',
          showNonCurrentDates: false,
          fixedWeekCount: false,
          eventDisplay: 'block',
          dayMaxEvents: false,
          headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
          },
          events: "{{ route('student.calendarEvents') }}",
          eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: 'short'
          },
          eventDidMount: function(info) {
            var props = info.event.extendedProps || {};
            var tip = (props.time_formatted || '') + ' — ' + (props.class_name || info.event.title);
            if (props.status_label) {
              tip += ' (' + props.status_label + ')';
            }
            info.el.setAttribute('title', tip);
          },
          eventClick: function(info) {
            var props = info.event.extendedProps || {};
            $('#calModalClassName').text(props.class_name || info.event.title || '—');
            $('#calModalBatchName').text(props.batch_name || '—');
            $('#calModalDate').text(props.date_formatted || '—');
            $('#calModalTime').text(props.time_formatted || '—');
            $('#calModalStatus')
              .text(props.status_label || '—')
              .css('background-color', props.status_color || '#334155');
            $('#studentCalendarEventModal').modal('show');
          }
        });

        // Re-render calendar when switching tabs
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
          if (e.target.id === 'calendar-tab') {
            calendar.render();
          }
        });
    }
  });
</script>

<script>
  $(document).on('submit', '.studentCancelForm', function(e) {

      var scheduleDate = $(this).data('date');
      var scheduleTime = $(this).data('time');

      var classDateTime = new Date(scheduleDate + ' ' + scheduleTime);
      var now = new Date();

      var diffMinutes = (classDateTime - now) / (1000 * 60);

      if (diffMinutes < 60) {
        e.preventDefault();
        alert("You cannot cancel the class within 1 hour of the scheduled time.");
        return false;
      }

      if (!confirm("Are you sure you want to cancel this class?")) {
        e.preventDefault();
        return false;
      }
    });

    $(document).ready(function() {

      function checkMeetingStatus() {

        $('.meeting-status-cell').each(function() {

          const cell = $(this);

          const scheduleId = cell.data('schedule-id');
          const status = cell.data('status');

          // Cancelled class ko check karne ki zarurat nahi
          if (status !== 'pending') {
            return;
          }

          $.ajax({
            url: '/student-schedule/' + scheduleId + '/status',
            type: 'GET',

            success: function(response) {

              const joinUrl = response.join_url || response.zoom_join_url;
              if (response.is_started && joinUrl) {

                cell.html(`
                            <a href="${joinUrl}"
                               target="_blank"
                               class="btn btn-success btn-sm">
                                Join Class
                            </a>
                        `);

              }

            },

            error: function(xhr) {
              console.log(
                'Meeting status check failed:',
                xhr.status
              );
            }
          });

        });

      }

      // Check every 5 seconds
      setInterval(checkMeetingStatus, 5000);

      // Countdown Timer Logic
      function startCountdownTimers() {
        $('.countdown-timer').each(function() {
          const el = $(this);
          const datetimeStr = el.data('datetime').replace(' ', 'T'); 
          const url = el.data('url');
          const role = el.data('role');
          
          const classDate = new Date(datetimeStr);
          
          function updateTimer() {
            const now = new Date();
            const distance = classDate.getTime() - now.getTime();
            
            // Show Join Class button only when scheduled class time is reached (distance <= 0)
            if (distance <= 0) {
              if (timerInterval) {
                clearInterval(timerInterval);
              }
              if (role === 'student' && url) {
                el.html(`<a href="${url}" target="_blank" class="btn btn-success btn-sm font-weight-bold">Join Class</a>`);
              }
              return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const paddedHours = String(hours).padStart(2, '0');
            const paddedMinutes = String(minutes).padStart(2, '0');
            const paddedSeconds = String(seconds).padStart(2, '0');
            
            let btnClass = 'btn-dark';
            let btnStyle = 'color: #fff; font-weight: bold; background-color: #343a40; border-color: #343a40; font-variant-numeric: tabular-nums; min-width: 135px; display: inline-block;';
            if (distance <= 10 * 60 * 1000) {
                btnClass = 'btn-danger';
                btnStyle = 'color: #fff; font-weight: bold; font-variant-numeric: tabular-nums; min-width: 135px; display: inline-block;';
            }
            
            const btn = el.find('button');
            btn.removeClass('btn-secondary btn-info btn-danger btn-dark').addClass(btnClass);
            btn.attr('style', btnStyle);
            
            let timeString = '';
            if (days > 0) {
              timeString = days + 'd ' + paddedHours + ':' + paddedMinutes + ':' + paddedSeconds;
            } else {
              timeString = paddedHours + ':' + paddedMinutes + ':' + paddedSeconds;
            }
            
            el.find('.timer-text').text(timeString);
          }

          let timerInterval = setInterval(updateTimer, 1000);
          updateTimer();
        });
      }
      startCountdownTimers();

    });
  </script>
</body>