@extends('layouts.master')

@section('title', 'Executive Dashboard | SRGI College of Pharmacy')

@section('content')
{{-- 1. EXECUTIVE HERO BANNER --}}
<div class="exec-hero mb-4">
   <div class="exec-hero-left">
      <div class="exec-hero-eyebrow">
         <span class="exec-session-pill"><i class="fa-solid fa-calendar-check mr-1"></i> Academic Session 2026&ndash;27</span>
         <span class="exec-accred-pill"><i class="fa-solid fa-shield-halved mr-1"></i> PCI Approved &bull; AKTU &amp; BTE UP Affiliated</span>
      </div>
      <h2>Welcome back, {{ Auth::user()->name }}</h2>
      <p>SR Group of Institutions (College of Pharmacy), Jhansi &mdash; NH-75, Gwalior Road, Uttar Pradesh</p>
      <div class="exec-hero-meta">
         <span><i class="fa-solid fa-graduation-cap"></i> {{ $stats['courses'] }} PCI Programs ({{ $stats['total_intake'] }} Intake)</span>
         <span><i class="fa-solid fa-flask-vial"></i> {{ $stats['lab_rooms'] }} Specialized Laboratories</span>
         <span><i class="fa-solid fa-book-open-reader"></i> {{ $stats['book_copies'] }} Library Copies</span>
      </div>
   </div>

   <div class="exec-hero-actions">
      <a href="{{ route('admin.pending-tasks') }}" class="btn btn-warning btn-sm px-3 py-2">
         <i class="fa-solid fa-list-check mr-1"></i> Pending Tasks Board
      </a>
      <a href="{{ route('admin.enquiries.index') }}" class="btn exec-btn-glass btn-sm px-3 py-2">
         <i class="fa-solid fa-user-plus mr-1"></i> Admissions ({{ $stats['enquiries'] }})
      </a>
      <a href="{{ route('admin.students.index') }}" class="btn exec-btn-glass btn-sm px-3 py-2">
         <i class="fa-solid fa-id-card mr-1"></i> Students &amp; Barcode
      </a>
      <a href="{{ route('admin.lab-inventory.index') }}" class="btn exec-btn-glass btn-sm px-3 py-2">
         <i class="fa-solid fa-flask mr-1"></i> Lab Stock
      </a>
      @if (Auth::user()->role?->slug === 'super-admin')
         <a href="{{ route('admin.clubs.index') }}" class="btn exec-btn-glass btn-sm px-3 py-2">
            <i class="fa-solid fa-people-group mr-1"></i> Manage Clubs
         </a>
      @endif
      <a href="{{ route('home') }}" target="_blank" class="btn exec-btn-glass btn-sm px-3 py-2">
         <i class="fa-solid fa-globe mr-1"></i> Live Website
      </a>
   </div>
</div>

{{-- 2. PRIMARY 4-CARD EXECUTIVE KPI ROW --}}
<div class="row">
   <div class="col-md-6 col-xl-3 mb-4">
      <a href="{{ route('admin.students.index') }}" class="exec-kpi-link">
         <div class="exec-kpi exec-kpi-blue">
            <div class="exec-kpi-top">
               <div>
                  <span class="exec-kpi-label">Enrolled Students</span>
                  <h3 class="exec-kpi-value">{{ $stats['students'] }}</h3>
               </div>
               <div class="kpi-icon-box kpi-icon-blue"><i class="fa-solid fa-user-graduate"></i></div>
            </div>
            <div class="exec-kpi-foot">
               <span class="exec-kpi-badge exec-badge-blue">{{ $stats['seat_fill_pct'] }}% of {{ $stats['total_intake'] }} Seats</span>
               <span class="exec-kpi-arrow">View <i class="fa-solid fa-arrow-right"></i></span>
            </div>
         </div>
      </a>
   </div>

   <div class="col-md-6 col-xl-3 mb-4">
      <a href="{{ route('admin.enquiries.index') }}" class="exec-kpi-link">
         <div class="exec-kpi exec-kpi-gold">
            <div class="exec-kpi-top">
               <div>
                  <span class="exec-kpi-label">Admission Enquiries</span>
                  <h3 class="exec-kpi-value">{{ $stats['enquiries'] }}</h3>
               </div>
               <div class="kpi-icon-box kpi-icon-gold"><i class="fa-solid fa-phone-volume"></i></div>
            </div>
            <div class="exec-kpi-foot">
               <span class="exec-kpi-badge exec-badge-gold">{{ $stats['new_enquiries'] }} New &bull; {{ $stats['admitted_enquiries'] }} Admitted</span>
               <span class="exec-kpi-arrow">Pipeline <i class="fa-solid fa-arrow-right"></i></span>
            </div>
         </div>
      </a>
   </div>

   <div class="col-md-6 col-xl-3 mb-4">
      <a href="{{ route('admin.faculty.index') }}" class="exec-kpi-link">
         <div class="exec-kpi exec-kpi-green">
            <div class="exec-kpi-top">
               <div>
                  <span class="exec-kpi-label">Faculty &amp; Infrastructure</span>
                  <h3 class="exec-kpi-value">{{ $stats['faculty'] }} <small style="font-size:15px; font-weight:600; color:#64748b;">Staff</small></h3>
               </div>
               <div class="kpi-icon-box kpi-icon-green"><i class="fa-solid fa-chalkboard-user"></i></div>
            </div>
            <div class="exec-kpi-foot">
               <span class="exec-kpi-badge exec-badge-green">{{ $stats['labs'] }} Campus Labs</span>
               <span class="exec-kpi-arrow">Directory <i class="fa-solid fa-arrow-right"></i></span>
            </div>
         </div>
      </a>
   </div>

   <div class="col-md-6 col-xl-3 mb-4">
      <a href="{{ route('admin.lab-inventory.index') }}" class="exec-kpi-link">
         <div class="exec-kpi exec-kpi-amber">
            <div class="exec-kpi-top">
               <div>
                  <span class="exec-kpi-label">Compliance &amp; Lab Alerts</span>
                  <h3 class="exec-kpi-value">{{ $stats['overdue_tasks'] + $stats['lab_alerts'] }}</h3>
               </div>
               <div class="kpi-icon-box kpi-icon-amber"><i class="fa-solid fa-triangle-exclamation"></i></div>
            </div>
            <div class="exec-kpi-foot">
               <span class="exec-kpi-badge exec-badge-amber">{{ $stats['overdue_tasks'] }} Overdue &bull; {{ $stats['lab_alerts'] }} Stock</span>
               <span class="exec-kpi-arrow">Inspect <i class="fa-solid fa-arrow-right"></i></span>
            </div>
         </div>
      </a>
   </div>
</div>

{{-- 3. VISUAL ANALYTICS CHARTS ROW --}}
<div class="row">
   <div class="col-lg-7">
      <div class="card-panel">
         <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
            <div>
               <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-chart-column text-primary mr-2"></i>Department Resource Distribution</h5>
               <small style="color:#64748b;">Faculty strength, lab assets, and AKTU / BTE subjects per Pharmacy branch</small>
            </div>
            <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-primary btn-sm">Departments</a>
         </div>
         <div style="height:265px; position:relative;">
            <canvas id="deptAnalyticsChart"></canvas>
         </div>
      </div>
   </div>

   <div class="col-lg-5">
      <div class="card-panel">
         <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
            <div>
               <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-chart-pie text-warning mr-2"></i>Operations &amp; PCI Task Health</h5>
               <small style="color:#64748b;">Live breakdown across {{ $stats['pending_tasks'] }} active operations</small>
            </div>
            <a href="{{ route('admin.pending-tasks') }}" class="btn btn-outline-primary btn-sm">Board</a>
         </div>
         <div class="row align-items-center">
            <div class="col-sm-7" style="height:220px; position:relative;">
               <canvas id="taskStatusChart"></canvas>
            </div>
            <div class="col-sm-5">
               <div class="exec-chart-legend">
                  <div class="exec-legend-row"><span class="dot" style="background:#b45309;"></span> Overdue <strong>{{ $taskChart['overdue'] }}</strong></div>
                  <div class="exec-legend-row"><span class="dot" style="background:#f0bb0b;"></span> Pending <strong>{{ $taskChart['pending'] }}</strong></div>
                  <div class="exec-legend-row"><span class="dot" style="background:#163974;"></span> In Progress <strong>{{ $taskChart['in_progress'] }}</strong></div>
                  <div class="exec-legend-row"><span class="dot" style="background:#16a34a;"></span> Completed <strong>{{ $taskChart['completed'] }}</strong></div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

{{-- 4. PROGRAMS SEAT UTILIZATION & CRITICAL LAB ALERTS --}}
<div class="row">
   <div class="col-lg-6">
      <div class="card-panel">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
               <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-capsules text-primary mr-2"></i>PCI &amp; University Program Seat Utilization</h5>
               <small style="color:#64748b;">Approved intake vs current active enrollments</small>
            </div>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-primary btn-sm">Manage Courses</a>
         </div>

         @foreach($courses as $course)
            @php
               $pct = $course->intake_capacity > 0 ? min(100, round(($course->students_count / $course->intake_capacity) * 100)) : 0;
            @endphp
            <div class="exec-program-card mb-3">
               <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:8px;">
                  <div>
                     <strong style="color:#0d244c; font-size:15.5px;">{{ $course->short_name }} &mdash; {{ $course->name }}</strong>
                     <div style="font-size:13px; color:#64748b; margin-top:2px;">
                        {{ $course->duration_years }} Years &bull; {{ $course->affiliation }} &bull; {{ $course->approval_body }}
                     </div>
                  </div>
                  <span class="badge badge-info">{{ $course->students_count }} / {{ $course->intake_capacity }} Seats ({{ $pct }}%)</span>
               </div>
               <div class="exec-progress mt-2">
                  <div class="exec-progress-bar" style="width: {{ max(4, $pct) }}%;"></div>
               </div>
            </div>
         @endforeach
      </div>
   </div>

   <div class="col-lg-6">
      <div class="card-panel">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
               <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-flask-vial mr-2" style="color:#b45309;"></i>Lab Chemical &amp; Equipment Alerts</h5>
               <small style="color:#64748b;">Low-stock reagents &amp; approaching expiry dates</small>
            </div>
            <a href="{{ route('admin.lab-inventory.index') }}" class="btn btn-outline-primary btn-sm">View Inventory</a>
         </div>

         @forelse($alertLabItems as $item)
            <div class="exec-alert-row mb-2">
               <div>
                  <div class="d-flex align-items-center" style="gap:8px;">
                     <strong style="color:#0d244c; font-size:14.5px;">{{ $item->name }}</strong>
                     <code>{{ $item->item_code }}</code>
                  </div>
                  <div style="font-size:13px; color:#64748b; margin-top:3px;">
                     <i class="fa-solid fa-location-dot mr-1 text-primary"></i>{{ $item->location->name ?? '-' }} &bull; Qty: <strong>{{ $item->quantity }} {{ $item->unit }}</strong>
                  </div>
               </div>
               <span class="badge badge-{{ $item->condition_status === 'expired' ? 'danger' : 'warning' }}">
                  {{ ucfirst(str_replace('_', ' ', $item->condition_status)) }}
               </span>
            </div>
         @empty
            <div class="text-center text-muted py-4">
               <i class="fa-solid fa-circle-check text-success mb-2" style="font-size:24px;"></i>
               <p class="mb-0">All laboratory stocks and calibrations are healthy.</p>
            </div>
         @endforelse
      </div>
   </div>
</div>

{{-- 5. BOTTOM OPERATIONS ROW: ENQUIRIES + GRIEVANCES & NOTICES --}}
<div class="row">
   <div class="col-lg-7">
      <div class="card-panel">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-user-plus text-warning mr-2"></i>Recent Admission Enquiries</h5>
            <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-primary btn-sm">Open Pipeline</a>
         </div>
         <div class="table-responsive">
            <table class="table table-hover mb-0">
               <thead class="thead-light">
                  <tr>
                     <th>Enquiry No</th>
                     <th>Applicant</th>
                     <th>Course</th>
                     <th>Stream</th>
                     <th>Status</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($recentEnquiries as $enq)
                     <tr>
                        <td><code>{{ $enq->enquiry_no }}</code></td>
                        <td>
                           <strong style="color:#0d244c;">{{ $enq->student_name }}</strong>
                           <div style="font-size:12.5px; color:#64748b;">{{ $enq->phone }}</div>
                        </td>
                        <td>{{ $enq->course_name }}</td>
                        <td>{{ $enq->stream_12th ?? '-' }}</td>
                        <td><span class="badge badge-primary">{{ ucfirst(str_replace('_', ' ', $enq->status)) }}</span></td>
                     </tr>
                  @empty
                     <tr><td colspan="5" class="text-center text-muted">No enquiries yet.</td></tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>

   <div class="col-lg-5">
      <div class="card-panel">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-weight-bold mb-0"><i class="fa-solid fa-bullhorn text-primary mr-2"></i>Notices &amp; Active Tickets</h5>
            <div class="d-flex" style="gap:6px;">
               <a href="{{ route('admin.notices.index') }}" class="btn btn-outline-primary btn-sm">Notices</a>
               <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-primary btn-sm">Tickets ({{ $stats['open_tickets'] }})</a>
            </div>
         </div>

         @foreach($upcomingNotices as $notice)
            <div class="exec-feed-item mb-2">
               <div class="d-flex justify-content-between align-items-start" style="gap:8px;">
                  <strong style="color:#0d244c; font-size:14px;">{{ $notice->title }}</strong>
                  <span class="badge badge-info">{{ ucfirst($notice->event_type) }}</span>
               </div>
               <small style="color:#64748b;"><i class="fa-regular fa-calendar mr-1"></i>{{ $notice->event_date ?? 'Ongoing' }}</small>
            </div>
         @endforeach

         @foreach($recentTickets as $t)
            <div class="exec-feed-item exec-feed-ticket mb-2">
               <div class="d-flex justify-content-between align-items-start" style="gap:8px;">
                  <strong style="color:#0d244c; font-size:14px;">{{ $t->title }}</strong>
                  <span class="badge badge-{{ $t->priority === 'high' ? 'danger' : 'secondary' }}">{{ strtoupper($t->priority) }}</span>
               </div>
               <div style="font-size:12.5px; color:#475569; margin-top:4px;">
                  <code>{{ $t->ticket_no }}</code> &bull; {{ $t->location->name ?? 'General' }}
               </div>
            </div>
         @endforeach
      </div>
   </div>
</div>
@endsection

@section('script')
<script src="{{ asset('admin/js/Chart.bundle.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
   if (typeof Chart === 'undefined') return;

   const deptCtx = document.getElementById('deptAnalyticsChart');
   if (deptCtx) {
      new Chart(deptCtx, {
         type: 'bar',
         data: {
            labels: @json($deptChart['labels']),
            datasets: [
               {
                  label: 'Faculty',
                  data: @json($deptChart['faculty']),
                  backgroundColor: '#163974',
                  borderRadius: 4
               },
               {
                  label: 'Lab Items',
                  data: @json($deptChart['lab_items']),
                  backgroundColor: '#f0bb0b',
                  borderRadius: 4
               },
               {
                  label: 'Subjects',
                  data: @json($deptChart['subjects']),
                  backgroundColor: '#16a34a',
                  borderRadius: 4
               }
            ]
         },
         options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14, fontSize: 12, fontColor: '#334155' } },
            scales: {
               yAxes: [{
                  ticks: { beginAtZero: true, maxTicksLimit: 6, precision: 0, fontColor: '#64748b', fontSize: 11, padding: 8 },
                  gridLines: { color: '#f1f5f9', drawBorder: false }
               }],
               xAxes: [{
                  gridLines: { display: false },
                  ticks: { fontSize: 11, fontColor: '#475569' }
               }]
            }
         }
      });
   }

   const taskCtx = document.getElementById('taskStatusChart');
   if (taskCtx) {
      new Chart(taskCtx, {
         type: 'doughnut',
         data: {
            labels: ['Overdue', 'Pending', 'In Progress', 'Completed'],
            datasets: [{
               data: [
                  {{ $taskChart['overdue'] }},
                  {{ $taskChart['pending'] }},
                  {{ $taskChart['in_progress'] }},
                  {{ $taskChart['completed'] }}
               ],
               backgroundColor: ['#b45309', '#f0bb0b', '#163974', '#16a34a'],
               borderWidth: 2,
               borderColor: '#ffffff'
            }]
         },
         options: {
            responsive: true,
            maintainAspectRatio: false,
            cutoutPercentage: 68,
            legend: { display: false }
         }
      });
   }
});
</script>
@endsection
