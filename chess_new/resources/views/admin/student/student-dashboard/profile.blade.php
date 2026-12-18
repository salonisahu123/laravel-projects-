
<body class="">
  <div class="wrapper ">
   <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
    <x-admin-header />
      <!-- End Navbar -->
         <?php
       use App\Models\DashboardSetting;
        $settings = DashboardSetting::first();
      ?>
      <div class="content">
                    <div class="row mt-4">
  <div class="col-md-12">
    <div class="card" style="background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
      <div class="card-body">
        <h6 class="card-title text-primary">VCA Class Coordinator Details</h6>

        <div class="row">
          <div class="col-md-6">
            <label class="text-muted">VCA Coordinator Name</label>
            <p class="font-weight-bold">{{ $studentProfile->stu_coordinator_name ?? $settings->student_coordinator_name ?? '—' }}</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted">VCA Coordinator Contact</label>
            <p class="font-weight-bold">{{ $studentProfile->stu_coordinator_number ?? $settings->student_coordinator_phone ?? '—' }}</p>
          </div>
        </div>

      </div>
    </div>
  </div>
        <div class="row">

         <div class="col-md-12">
  <div class="card card-user shadow-sm border-0">
  

    <div class="card-body">
          <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Student Profile</h4>
                @if(!empty($studentProfile->student_id))
                  <span class="badge badge-info text-white font-weight-bold px-3 py-2" style="font-size: 0.85rem; letter-spacing: 0.5px; background-color: #17a2b8;">
                    <i class="fa fa-id-card-o mr-1"></i> ID: {{ $studentProfile->student_id }}
                  </span>
                @endif
          </div>
      <div class="row g-3">
        <!-- Full Name -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Full Name</label>
            <input type="text" class="form-control" 
                   value="{{ $studentProfile->name ?? '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Parent Name -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Parent's Name</label>
            <input type="text" class="form-control" 
                   value="{{ $studentProfile->parent_name ?? $studentProfile->father_name ?? '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Date of Birth (DOB) -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Date of Birth (DOB)</label>
            <input type="text" class="form-control" 
                   value="{{ !empty($studentProfile->dob) ? \Carbon\Carbon::parse($studentProfile->dob)->format('d M Y') : '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Age -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Age</label>
            <input type="text" class="form-control" 
                   value="{{ !empty($studentProfile->dob) ? \Carbon\Carbon::parse($studentProfile->dob)->age . ' Years' : ($studentProfile->age ?? '—') }}" 
                   disabled>
          </div>
        </div>

        <!-- Level -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Level</label>
            <input type="text" class="form-control" 
                   value="{{ $studentProfile->level ?? '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Batch -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Batch</label>
              <select class="form-control" disabled>
              <option value="">-- Select Batch --</option>
              @foreach($batches as $batch)
                <option value="{{ $batch->id }}" 
                  {{ ($studentProfile && $studentProfile->batch_id == $batch->id) ? 'selected' : '' }}>
                  {{ $batch->batch_name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <!-- Date of Joining -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Date of Joining</label>
            <input type="text" class="form-control" 
                   value="{{ !empty($studentProfile->date_of_joining) ? \Carbon\Carbon::parse($studentProfile->date_of_joining)->format('d M Y') : '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Email -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Email</label>
            <input type="email" class="form-control" 
                   value="{{ $studentProfile->email ?? '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Phone Number -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Phone Number</label>
            <input type="text" class="form-control" 
                   value="{{ $studentProfile->phone_no ?? '—' }}" 
                   disabled>
          </div>
        </div>

        <!-- Address -->
        <div class="col-md-6">
          <div class="form-group">
            <label class="fw-bold">Address</label>
            <input type="text" class="form-control" 
                   value="{{ $studentProfile->address ?? $studentProfile->city ?? '—' }}" 
                   disabled>
          </div>
        </div>
      </div><!-- end row g-3 -->
    </div><!-- end card-body -->
  </div><!-- end card -->
</div><!-- end col-md-12 -->
</div><!-- end row -->

<!-- ✅ Attendance Summary Card -->
<div class="row mt-3">
  <div class="col-md-12">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0"><i class="fa fa-bar-chart text-primary mr-2"></i>My Attendance Summary</h5>
      </div>
      <div class="card-body">
        @php
          $color = $attendancePct >= 90 ? 'success' : ($attendancePct >= 75 ? 'primary' : ($attendancePct >= 50 ? 'warning' : 'danger'));
          $label = $attendancePct >= 90 ? 'Excellent' : ($attendancePct >= 75 ? 'Good' : ($attendancePct >= 50 ? 'Average' : 'Low'));
        @endphp

        <div class="row mb-3">
          <div class="col-md-4">
            <div class="card bg-info text-white text-center p-3 border-0">
              <h6 class="mb-1">Total Classes</h6>
              <h3 class="mb-0 font-weight-bold">{{ $totalClasses }}</h3>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-success text-white text-center p-3 border-0">
              <h6 class="mb-1">Attended</h6>
              <h3 class="mb-0 font-weight-bold">{{ $attended }}</h3>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-danger text-white text-center p-3 border-0">
              <h6 class="mb-1">Absent</h6>
              <h3 class="mb-0 font-weight-bold">{{ $absent }}</h3>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="font-weight-bold text-dark">Attendance Percentage</span>
          <span class="badge badge-{{ $color }} px-3 py-2" style="font-size:14px;">
            {{ $attendancePct }}% — {{ $label }}
          </span>
        </div>
        <div class="progress" style="height: 22px; border-radius: 12px;">
          <div class="progress-bar bg-{{ $color }} progress-bar-striped progress-bar-animated"
               role="progressbar"
               style="width: {{ $attendancePct }}%;"
               aria-valuenow="{{ $attendancePct }}"
               aria-valuemin="0"
               aria-valuemax="100">
            <strong>{{ $attendancePct }}%</strong>
          </div>
        </div>
        @if($totalClasses == 0)
          <p class="text-muted mt-2 mb-0"><small>No attendance data available yet.</small></p>
        @endif
      </div>
    </div>
  </div>
</div>

      </div><!-- end content -->
 <x-admin-footer />
    </div><!-- end main-panel -->
  </div><!-- end wrapper -->
  <!--   Core JS Files   -->
