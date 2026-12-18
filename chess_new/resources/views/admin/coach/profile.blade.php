<body class="">
  <div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <!-- VCA Coordinator Card -->
        <div class="row">
          <div class="col-md-12">
            <div class="card main-card mb-4">
              <div class="card-header">
                <h5 class="card-title mb-0">
                  <i class="fa fa-id-badge text-primary mr-2"></i>VCA Coordinator Details
                </h5>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 mb-2">
                    <label class="text-muted small font-weight-bold text-uppercase">VCA Coordinator Name</label>
                    <p class="font-weight-bold text-dark mb-0">{{ $coachProfile->coach_coordinator_name ?? '—' }}</p>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label class="text-muted small font-weight-bold text-uppercase">Coordinator Contact</label>
                    <p class="font-weight-bold text-dark mb-0">{{ $coachProfile->coach_coordinator_phone ?? '—' }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Coach Profile Details -->
        <div class="row">
          <div class="col-md-12">
            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-0">
                    <i class="fa fa-user-circle mr-2 text-primary"></i>Coach Profile
                  </h4>
                  <p class="text-muted small mb-0">Overview of registered coach details and mutual conditions</p>
                </div>
              </div>

              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">Full Name</label>
                    <input type="text" class="form-control" 
                           value="{{ old('full_name', $coachProfile->full_name ?? '') }}" disabled>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">Email</label>
                    <input type="email" class="form-control" 
                           value="{{ old('email', $coachProfile->email ?? '') }}" disabled>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">Phone</label>
                    <input type="text" class="form-control" 
                           value="{{ old('phone', $coachProfile->phone ?? '') }}" disabled>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">Experience</label>
                    <input type="text" class="form-control" 
                           value="{{ ($coachProfile->experience ?? '') ? $coachProfile->experience . ' Years' : '—' }}" disabled>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">Charges (per hour)</label>
                    <input type="text" class="form-control" 
                           value="{{ ($coachProfile->charges ?? '') ? '₹ ' . $coachProfile->charges : '—' }}" disabled>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">City / Country</label>
                    <input type="text" class="form-control" 
                           value="{{ old('city_country', $coachProfile->city_country ?? '') }}" disabled>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold small">Qualification</label>
                    <input type="text" class="form-control" 
                           value="{{ old('qualification', $coachProfile->qualification ?? '') }}" disabled>
                  </div>

                  <div class="col-md-3 mb-3">
                    <label class="font-weight-bold small">FIDE ID</label>
                    <input type="text" class="form-control" 
                           value="{{ old('fide_id', $coachProfile->fide_id ?? '') }}" disabled>
                  </div>

                  <div class="col-md-3 mb-3">
                    <label class="font-weight-bold small">Rating</label>
                    <input type="text" class="form-control" 
                           value="{{ old('rating', $coachProfile->rating ?? '') }}" disabled>
                  </div>

                  <div class="col-md-12 mb-2">
                    <label class="font-weight-bold small">Mutual Conditions</label>
                    <textarea class="form-control" rows="3" disabled>{{ old('mutual_condition', $coachProfile->mutual_condition ?? '') }}</textarea>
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
