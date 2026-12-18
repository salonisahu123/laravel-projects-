<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-8 mx-auto">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Request Recordings</h4>
                <a href="{{ route('student.recordings') }}" class="btn btn-secondary btn-sm">Back to List</a>
              </div>

              <div class="card-body">
                @if ($errors->any())
                  <div class="alert alert-danger">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif
<form action="{{ route('student.recordings.store') }}" method="POST">
    @csrf


        <div class="form-group mb-3">
            <label for="schedule_id">Select Class</label>
            <select name="schedule_id" id="schedule_id" class="form-control" required>
                <option value="">-- Select Class --</option>
                @foreach($schedules as $schedule)
                    <option value="{{ $schedule->id }}">
                        {{ $schedule->class_name ?? 'Unnamed Class' }} 
                        ({{ $schedule->schedule_date }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="reason">Reason (optional)</label>
            <textarea name="reason" id="reason" class="form-control" placeholder="Why do you need this recording?"></textarea>
        </div>
        
        <div class="alert alert-info mb-3">
    <h6 class="mb-2"><strong>Recorded Class Policy – Veerangna Chess Academy</strong></h6>
    <ul class="mb-0">
        <li>Recorded class is provided only if a student misses a live class</li>
        <li>Request must be made within 7 days</li>
        <li>Video access is available for 15 days only</li>
        <li>Sharing or forwarding is strictly prohibited</li>
    </ul>
</div>

<div class="form-group mb-3">
    <div class="d-flex align-items-center">
        <input type="checkbox" id="policy_agree" name="policy_agree" required
               class="me-2" style="width:18px; height:18px;">&nbsp;
        <label class="mb-0" for="policy_agree">
            I have read and agree to the Recorded Class Policy
        </label>
    </div>
</div>




        <button type="submit" class="btn btn-success">Submit Request</button>
    </form>
              </div>
            </div>
          </div> <!-- /col -->
        </div> <!-- /row -->
      </div> <!-- /content -->

      <x-admin-footer />
    </div>
  </div>
</body>
