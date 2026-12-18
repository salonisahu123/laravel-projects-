@extends('layouts.app')
@section('title')
    @lang('translation.profile')
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
@endsection

@section('content')
     <div class="profile-foreground position-relative mx-n4 mt-n4">
        <div class="profile-wid-bg">
            <!-- <img src="{{ URL::asset('build/images/profile-bg.jpg') }}" alt="" class="profile-wid-img" /> -->
        </div>
    </div>

    <div class="pt-4 mb-4 mb-lg-3 pb-lg-4 profile-wrapper">
        <div class="row g-4">
         
            <div class="col">
                <div class="p-2">
                    <h3 class="text-dark mb-1">{{ $leadConverted->lead->name }}</h3>
                    <p class="text-dark text-opacity-75">{{ $leadConverted->lead->company_name ?? 'No Company' }}</p>
                    <div class="hstack text-dark-50 gap-1">
                        <div class="me-2">
                            <i class="ri-map-pin-user-line me-1 text-dark text-opacity-75 fs-16 align-middle"></i>
                            {{ $leadConverted->lead->city }}, {{ $leadConverted->lead->state }}, {{ $leadConverted->lead->country }}
                        </div>
                        <div>
                            <i class="ri-building-line me-1 text-dark text-opacity-75 fs-16 align-middle"></i>
                            {{ $leadConverted->lead->website ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- ============================
     Main Profile Wrapper & Tabs
============================= -->
<div class="row">
    <div class="col-lg-12">
        <div>
            <!-- Nav Tabs (Overview & Activities) -->
            <div class="d-flex profile-wrapper">
                <ul class="nav nav-pills animation-nav profile-nav gap-2 gap-lg-3 flex-grow-1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link fs-14 active" data-bs-toggle="tab" href="#overview-tab" role="tab">
                            <i class="ri-airplay-fill d-inline-block d-md-none"></i>
                            <span class="d-none d-md-inline-block">Overview</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" data-bs-toggle="tab" href="#activities" role="tab">
                            <i class="ri-list-unordered d-inline-block d-md-none"></i>
                            <span class="d-none d-md-inline-block">Activities</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- ==============
                 Tab Content
            =================== -->
            <div class="tab-content pt-4 text-muted">
                <!-- ===============
                     Overview Tab
                =================== -->
                <div class="tab-pane active" id="overview-tab" role="tabpanel">
                    <div class="row">
                        <!-- ================
                             LEFT COLUMN
                        ==================== -->
                        <div class="col-xxl-3">

                            <!-- Lead Info Card -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Lead Information</h5>
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <th>Lead Type:</th>
                                                <td>{{ ucfirst($leadConverted->lead->lead_type) }}</td>
                                            </tr>

                                            <!-- Source with Dynamic Icon -->
                                            <tr>
                                                <th>Source:</th>
                                                <td>
                                                    @php
                                                        $source = strtolower($leadConverted->lead->source->source_name ?? 'N/A');
                                                        $icons = [
                                                            'facebook' => 'fab fa-facebook text-primary',
                                                            'google' => 'fab fa-google text-danger',
                                                            'instagram' => 'fab fa-instagram text-pink',
                                                            'linkedin' => 'fab fa-linkedin text-info',
                                                            'twitter' => 'fab fa-twitter text-info',
                                                            'youtube' => 'fab fa-youtube text-danger',
                                                            'referral' => 'fas fa-user-friends text-secondary',
                                                            'gmail' => 'fas fa-envelope text-danger',
                                                        ];
                                                        $iconClass = $icons[$source] ?? 'fas fa-globe';
                                                    @endphp
                                                    <i class="{{ $iconClass }}"></i> {{ ucfirst($source) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>Label:</th>
                                                <td>{{ $leadConverted->lead->label->label_name ?? 'N/A' }}</td>
                                            </tr>

                                            <tr>
                                                <th>Phone:</th>
                                                <td>{{ $leadConverted->lead->phone }}</td>
                                            </tr>

                                            <!-- Website Link -->
                                            <tr>
                                                <th>Website:</th>
                                                <td>
                                                    @if ($leadConverted->lead->website)
                                                        <a href="{{ $leadConverted->lead->website }}" target="_blank">{{ $leadConverted->lead->website }}</a>
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>

                                            <!-- Full Address -->
                                            <tr>
                                                <th>Address:</th>
                                                <td>
                                                    📍 {{ $leadConverted->lead->address }},
                                                    {{ $leadConverted->lead->city }},
                                                    {{ $leadConverted->lead->district }},
                                                    {{ $leadConverted->lead->state }},
                                                    {{ $leadConverted->lead->country }}
                                                </td>
                                            </tr>

                                            <!-- Description -->
                                            <tr>
                                                <th>Description:</th>
                                                <td>{!! $leadConverted->lead->description !!}</td>
                                            </tr>

                                            <!-- Due Date -->
                                            <tr>
                                                <th>Due Date:</th>
                                                <td>{{ $leadConverted->due_date }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Status Card -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="flex-grow-1">
                                            <h5 class="card-title mb-0">Status</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 fs-15">
                                        @php
                                            $status = strtolower($leadConverted->status ?? 'N/A');
                                            $statusClass = match ($status) {
                                                'pending' => 'warning',
                                                'won' => 'success',
                                                'lost' => 'danger',
                                                default => 'primary',
                                            };
                                        @endphp
                                        <a href="javascript:void(0);" class="badge bg-{{ $statusClass }}-subtle text-primary">{{ ucfirst($status) }}</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Lost Reason (Only if status is 'lost') -->
                            @if(strtolower($leadConverted->status) === 'lost')
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title mb-0">Lost Reason</h5>
                                        <div class="d-flex flex-wrap gap-2 fs-15">
                                            <a href="javascript:void(0);" class="badge bg-danger-subtle text-danger text-wrap" style="white-space: normal; word-break: break-word;">
                                                {!! $leadConverted->lost_reason !!}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Owners Card -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0 mb-3">Owners</h5>

                                    @foreach (['user' => 'Assigned To', 'auth' => 'Authenticated By'] as $type => $label)
                                        @php $person = $leadConverted->$type; @endphp
                                        @if($person)
                                            <div class="d-flex align-items-center py-3">
                                                <div class="avatar-xs flex-shrink-0 me-3">
                                                    @if ($person->avatar ?? false)
                                                        <img src="{{ $person->avatar != '' ? URL::asset('build/images/' . $person->avatar) : URL::asset('build/images/logonewsrgi.png') }}" alt="{{ $person->name }}" class="img-fluid rounded-circle material-shadow" />
                                                    @else
                                                        <div class="avatar-xs acitivity-avatar">
                                                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle material-shadow">
                                                                {{ strtoupper(substr($person->name ?? 'U', 0, 1)) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <a href="{{route('employees.show', $person->id)}}">
                                                        <h5 class="fs-14 mb-1" style="color:blue;">{{ $person->name }}</h5>
                                                    </a>
                                                    <p class="fs-13 text-muted mb-0">{{ $label }}<br><small>{{ $person->email }}</small></p>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- ================
                             RIGHT COLUMN
                        ==================== -->
                        <div class="col-xxl-9">

                            <!-- About Section -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">About</h5>

                                    <!-- Radio Buttons for Status -->
                                    <div class="row g-3 mt-3">
                                        <div class="col-md-8">
                                            <div class="arrow-radio-group d-flex align-items-center">
                                                <label><input type="radio" name="status" value="pending" class="arrow-radio" data-label="Qualify"></label>
                                                <label><input type="radio" name="status" value="negotiation" class="arrow-radio" data-label="Negotiation"></label>
                                                <label><input type="radio" name="status" value="closed" class="arrow-radio" data-label="Closed"></label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons (Task, Call, Note) -->
                                    <div class="row g-3 mt-2">
                                        <div class="col-md-4">
                                            <button class="btn btn-outline-warning w-100 d-flex align-items-center justify-content-start" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                                                <i class="ri-task-line me-2"></i> Add Task
                                            </button>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-outline-success w-100 d-flex align-items-center justify-content-start" data-bs-toggle="modal" data-bs-target="#addCallModal">
                                                <i class="ri-phone-line me-2"></i> Add Call
                                            </button>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-outline-info w-100 d-flex align-items-center justify-content-start" data-bs-toggle="modal" data-bs-target="#addNoteModal">
                                                <i class="ri-sticky-note-line me-2"></i> Add Note
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Task, Call, Note Panels -->
                                    <div class="row mt-3">
                                        @foreach (['task' => 'Tasks', 'Call' => 'Calls', 'Note' => 'Notes'] as $type => $title)
                                            <div class="col-lg-4">
                                                <div class="card">
                                                    <div class="card-body position-relative">
                                                        <h5 class="card-title mb-3 d-flex justify-content-between align-items-center">
                                                            All {{ $title }}
                                                            <button id="toggleAll{{ $title }}Btn" class="btn btn-sm btn-light">Expand All</button>
                                                        </h5>
                                                        <div id="{{ $type }}Container" class="timeline-container position-relative ps-3 task-scroll"></div>
                                                        <div id="{{ strtolower($type) }}ViewAllWrapper" class="mt-3 text-center d-none">
                                                            <button id="{{ strtolower($type) }}ViewAllBtn" class="btn btn-outline-primary btn-sm">View All</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activities by Time Range -->
                            <div class="card">
                                <div class="card-header d-flex align-items-center">
                                    <h4 class="card-title mb-0 me-2">Recent Activity</h4>
                                    <div class="ms-auto">
                                        <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0">
                                            @foreach (['todayTab' => 'Today', 'weeklyTab' => 'Weekly', 'monthlyTab' => 'Monthly'] as $tabId => $label)
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#{{ $tabId }}" role="tab">{{ $label }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="tab-content text-muted">
                                        @foreach(['todayTab' => $today, 'weeklyTab' => $week, 'monthlyTab' => $month] as $tabId => $fromDate)
                                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $tabId }}" role="tabpanel">
                                                <div class="acitivity-timeline">
                                                    @php
                                                        $filteredLogs = $activity->filter(fn($log) => $log->created_at >= $fromDate);
                                                    @endphp
                                                    @forelse($filteredLogs as $log)
                                                        <div class="acitivity-item py-3 d-flex">
                                                            <div class="flex-shrink-0">
                                                                @if($log->user && $log->user->avatar)
    <img src="{{ $log->user->avatar != '' ? URL::asset('build/images/' . $log->user->avatar) : URL::asset('build/images/logonewsrgi.png') }}" class="avatar-xs rounded-circle acitivity-avatar material-shadow" />
@else
                                                                    <div class="avatar-xs acitivity-avatar">
                                                                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle material-shadow">
                                                                            {{ strtoupper(substr($log->user->name ?? 'U', 0, 1)) }}
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h6 class="mb-1">
                                                                    {{ $log->user->name ?? 'Unknown User' }}
                                                                    <span class="badge bg-info-subtle text-info align-middle">{{ ucfirst($log->operation) }}</span>
                                                                </h6>
                                                                <p class="text-muted mb-2">{{ $log->description }}</p>
                                                                <small class="text-muted">{{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('d M Y, h:i A') }})</small>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <p class="text-muted">No activity for this period.</p>
                                                    @endforelse
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===============
                     Activities Tab
                =================== -->
                <div class="tab-pane fade" id="activities" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Activities</h5>
                            <div class="acitivity-timeline">
                                @forelse($activity as $log)
                                    <div class="acitivity-item py-3 d-flex">
                                        <div class="flex-shrink-0">
                                            @if($log->user && $log->user->avatar)
    <img src="{{ $log->user->avatar != '' ? URL::asset('build/images/' . $log->user->avatar) : URL::asset('build/images/logonewsrgi.png') }}" class="avatar-xs rounded-circle acitivity-avatar material-shadow" />
@else
                                                <div class="avatar-xs acitivity-avatar">
                                                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle material-shadow">
                                                        {{ strtoupper(substr($log->user->name ?? 'U', 0, 1)) }}
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">
                                                {{ $log->user->name ?? 'Unknown User' }}
                                                <span class="badge bg-info-subtle text-info align-middle">{{ ucfirst($log->operation) }}</span>
                                            </h6>
                                            <p class="text-muted mb-2">{{ $log->description }}</p>
                                            <small class="text-muted">{{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('d M Y, h:i A') }})</small>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No activity logged for this lead yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end tab-content -->
        </div>
    </div>
</div>

    
    <!--end row-->
    <!-- ============================ -->
<!-- ✅ Add Task Modal -->
<!-- ============================ -->
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" enctype="multipart/form-data" class="modal-content" id="addTaskForm">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="addTaskModalLabel">Add New Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">

          <!-- Task Title -->
          <div class="col-md-6">
            <label class="form-label">Title *</label>
            <input type="text" name="title" class="form-control" required>
          </div>

          <!-- Hidden Inputs: User ID & Project ID -->
          <input type="hidden" name="user_id" value="{{ Auth::id() }}">
          <input type="hidden" name="project_id" value="{{ $leadConverted->lead_id }}">

          <!-- Related To -->
          <div class="col-md-6">
            <label class="form-label">Related To *</label>
            <select name="related_to" class="form-select" required>
              <option value="lead">Lead</option>
            </select>
          </div>

          <!-- Assign To -->
          <div class="col-md-6">
            <label class="form-label">Assign To</label>
            <select name="assign_to" class="form-select">
              <option value="{{ $leadConverted->user->id }}">{{ $leadConverted->user->name }}</option>
            </select>
          </div>

          <!-- Collaborator -->
          <div class="col-md-6">
            <label class="form-label">Collaborator</label>
            <select name="collaborator[]" class="form-select">
              <option value="{{ $leadConverted->user->id }}">{{ $leadConverted->user->name }}</option>
            </select>
          </div>

          <!-- Status -->
          <div class="col-md-6">
            <label class="form-label">Status *</label>
            <select name="status" class="form-select" required>
              <option value="">-- Select Status --</option>
              <option value="Pending">Pending</option>
              <option value="In Progress">In Progress</option>
              <option value="Completed">Completed</option>
            </select>
          </div>

          <!-- Label -->
          <div class="col-md-6">
            <label class="form-label">Label</label>
            <select name="label_id" class="form-select">
              <option value="">-- Select Label --</option>
              @foreach($labels as $label)
                <option value="{{ $label->id }}" {{ old('label_id') == $label->id ? 'selected' : '' }}>
                  {{ $label->label_name }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- From & To Dates -->
          <div class="col-md-6">
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" class="form-control" value="{{ now()->toDateString() }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" class="form-control" value="{{ now()->toDateString() }}">
          </div>

          <!-- Description -->
          <div class="col-md-12">
            <label class="form-label">Description</label>
            <textarea name="description" rows="3" class="form-control"></textarea>
          </div>

          <!-- File Upload -->
          <div class="col-md-12">
            <label class="form-label">File Upload</label>
            <input type="file" name="file" class="form-control">
          </div>

        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save Task</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- ============================ -->
<!-- ✅ Add Call Modal -->
<!-- ============================ -->
<div class="modal fade" id="addCallModal" tabindex="-1" aria-labelledby="addCallModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" id="addCallForm" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="addCallModalLabel">Add Call Detail</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <!-- Hidden Fields -->
        <input type="hidden" name="lead_converted_id" value="{{ $leadConverted->id }}">
        <input type="hidden" name="auth_id" value="{{ auth()->id() }}">
        <input type="hidden" name="call_id" value=""> <!-- For editing existing calls -->

        <!-- Subject -->
        <div class="mb-3">
          <label class="form-label">Subject</label>
          <input type="text" class="form-control" name="subject">
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea class="form-control" name="description" rows="3"></textarea>
        </div>

        <!-- Date & Time -->
        <div class="mb-3">
          <label class="form-label">Date</label>
          <input type="date" class="form-control" name="date">
        </div>
        <div class="mb-3">
          <label class="form-label">Time</label>
          <input type="time" class="form-control" name="time">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save Call</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- ============================ -->
<!-- ✅ Add Note Modal -->
<!-- ============================ -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="addNoteForm">
      <input type="hidden" name="note_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Note</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <textarea name="note" class="form-control" rows="4" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Note</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ============================ -->
<!-- ✅ Convert to Client Modal -->
<!-- ============================ -->

<!-- Step 1: Confirm Conversion -->
<div class="modal fade" id="convertClientModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Convert to Client</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Do you want to convert this opportunity into a client?</p>
      </div>
      <div class="modal-footer">
        <button id="confirmConvert" class="btn btn-primary">Yes, Convert</button>
        <button id="noConvert" class="btn btn-secondary" data-bs-dismiss="modal">No, Just Update</button>
      </div>
    </div>
  </div>
</div>

<!-- Step 2: Email & Password Modal -->
<div class="modal fade" id="clientCredentialsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Client Credentials</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="clientEmail" class="form-label">Email</label>
          <input type="email" id="clientEmail" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="clientPassword" class="form-label">Password</label>
          <div class="input-group">
            <input type="password" id="clientPassword" class="form-control" required>
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
              <i class="bi bi-eye-slash" id="toggleIcon"></i>
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="submitCredentials" class="btn btn-primary">Submit</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- ============================ -->
<!-- ✅ Reason for Lost Modal -->
<!-- ============================ -->
<div class="modal fade" id="lostReasonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reason for Lost</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <textarea id="lostReasonInput" class="form-control" placeholder="Enter reason..." rows="4"></textarea>
      </div>
      <div class="modal-footer">
        <button id="submitLostReason" class="btn btn-danger">Submit</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- ============================ -->
<!-- ✅ Negotiation Modal -->
<!-- ============================ -->
<div class="modal fade" id="negotiationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Close This Opportunity</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" id="negotiationCancelBtn"></button>
      </div>
      <div class="modal-body">
        <select class="form-select" id="negotiationOutcome">
          <option value="">-- Select Outcome --</option>
          <option value="won">Lead Won</option>
          <option value="lost">Lead Lost</option>
        </select>
      </div>
    </div>
  </div>
</div>

<!-- ============================ -->
<!-- ✅ Closed Opportunity Modal -->
<!-- ============================ -->
<div class="modal fade" id="closedModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Close This Opportunity</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" id="closedCancelBtn"></button>
      </div>
      <div class="modal-body">
        <select class="form-select" id="closedOutcome">
          <option value="">-- Select Outcome --</option>
          <option value="won">Lead Won</option>
          <option value="lost">Lead Lost</option>
        </select>
      </div>
    </div>
  </div>
</div>

    
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/swiper/swiper-bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ URL::asset('build/js/pages/profile.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <!-- jQuery (Required for Bootstrap JS) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS (for modal handling) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  


<script>
document.addEventListener("DOMContentLoaded", function () {
    const taskForm = document.querySelector('#addTaskForm');
    const leadId = "{{ $leadConverted->lead_id }}";
    const assignTo = "{{ $leadConverted->lead->owner_id }}";
    const viewAllBtn = document.getElementById('viewAllTasksBtn');
    const viewAllWrapper = document.getElementById('viewAllTasksWrapper');
    const toggleAllBtn = document.getElementById('toggleAllTasksBtn');
    let allTaskCards = [];

    loadLeadTasks(leadId, assignTo);

    taskForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(taskForm);

        taskForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        taskForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

        fetch("{{ route('apitask.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(async res => {
            const data = await res.json();

            if (res.ok) {
                const modalElement = document.getElementById('addTaskModal');
                const bsModal = bootstrap.Modal.getInstance(modalElement);
                bsModal?.hide();
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';
                taskForm.reset();
                loadLeadTasks(leadId, assignTo);
            } else {
                if (data.errors) {
                    for (const [fieldName, messages] of Object.entries(data.errors)) {
                        const field = taskForm.querySelector(`[name="${fieldName}"]`);
                        if (field) {
                            field.classList.add('is-invalid');
                            const feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            feedback.innerText = messages[0];
                            field.parentNode.appendChild(feedback);
                        }
                    }
                } else {
                    alert(data.message || 'Something went wrong.');
                }
            }
        })
        .catch(err => {
            alert('Unexpected error occurred.');
            console.error('Fatal error:', err);
        });
    });

    function loadLeadTasks(leadId, assignTo) {
        fetch(`/api/fetch-tasks?lead_id=${leadId}&assign_to=${assignTo}`)
            .then(res => res.json())
            .then(res => {
                const container = document.querySelector('#taskContainer');
                container.innerHTML = '';
                allTaskCards = [];

                if (res.success && res.data.length) {
                    res.data.forEach((task, index) => {
                        const card = createTaskCard(task);
                        container.appendChild(card);
                        allTaskCards.push(card);
                    });

                    // show only first 2 by default
                    if (res.data.length > 2) {
                        viewAllWrapper.classList.remove('d-none');
                        allTaskCards.slice(2).forEach(card => card.style.display = 'none');
                    } else {
                        viewAllWrapper.classList.add('d-none');
                    }

                } else {
                    container.innerHTML = '<p class="text-muted">No tasks found.</p>';
                    viewAllWrapper.classList.add('d-none');
                }
            })
            .catch(err => {
                console.error("Task fetch error:", err);
            });
    }

    viewAllBtn?.addEventListener('click', () => {
        allTaskCards.forEach(card => card.style.display = 'block');
        viewAllWrapper.classList.add('d-none');
    });

    toggleAllBtn?.addEventListener('click', () => {
        const expanding = toggleAllBtn.textContent === 'Expand All';
        allTaskCards.forEach(card => {
            const collapse = card.querySelector('.collapse');
            const icon = card.querySelector('.toggle-icon');
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            expanding ? instance.show() : instance.hide();
            icon.textContent = expanding ? '−' : '+';
        });
        toggleAllBtn.textContent = expanding ? 'Collapse All' : 'Expand All';
    });

    function createTaskCard(task) {
        const collapseId = `task-${task.id}`;
        const badgeColor = {
            'Pending': 'warning',
            'In Progress': 'primary',
            'Completed': 'success'
        };
        const card = document.createElement('div');
        card.className = "position-relative mb-4 ps-4";

        card.innerHTML = `
            <div class="timeline-icon text-info">
                <i class="ri-task-line fs-5"></i>
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">${task.title}</h6>
                        <small class="text-muted">${task.from_date} - ${task.to_date}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm toggle-task" type="button"
                            style="background: transparent; border: none;" data-target="${collapseId}">
                            <span class="toggle-icon">+</span>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="${collapseId}">
                    <div class="card-body">
                        <p><strong>Status:</strong> <span class="badge bg-${badgeColor[task.status] || 'secondary'}">${task.status}</span></p>
                        <p><strong>Assigned To:</strong> ${task.assignee?.name ?? 'N/A'}</p>
                        <p><strong>Label:</strong> ${task.label?.label_name ?? 'N/A'}</p>
                        <p><strong>Description:</strong> ${task.description}</p>
                    </div>
                </div>
            </div>
        `;

        const toggleBtn = card.querySelector('.toggle-task');
        const collapse = card.querySelector('.collapse');
        const icon = card.querySelector('.toggle-icon');

        toggleBtn.addEventListener('click', () => {
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            instance.toggle();
        });

        collapse.addEventListener('shown.bs.collapse', () => icon.textContent = '−');
        collapse.addEventListener('hidden.bs.collapse', () => icon.textContent = '+');

        return card;
    }
});
</script>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const callForm = document.getElementById('addCallForm');
    const leadConvertedId = "{{ $leadConverted->id }}";
    const authId = "{{ auth()->id() }}";
    const viewAllBtn = document.getElementById('viewAllBtn');
    const viewAllWrapper = document.getElementById('viewAllWrapper');
    const toggleAllBtn = document.getElementById('toggleAllBtn');
    const container = document.getElementById('CallContainer');
    let allCards = [];

    loadCallDetails();

    // 🔁 Load Call Details
    function loadCallDetails() {
        fetch(`{{ route('api.call-details.index') }}?lead_converted_id=${leadConvertedId}`)
            .then(res => res.json())
            .then(data => {
                container.innerHTML = '';
                allCards = [];

                if (data.success && data.data.length) {
                    data.data.forEach((call, index) => {
                        const card = createCallCard(call);
                        container.appendChild(card);
                        allCards.push(card);
                    });

                    if (data.data.length > 2) {
                        viewAllWrapper.classList.remove('d-none');
                        allCards.slice(2).forEach(card => card.style.display = 'none');
                    } else {
                        viewAllWrapper.classList.add('d-none');
                    }
                } else {
                    container.innerHTML = '<p class="text-muted">No calls found.</p>';
                    viewAllWrapper.classList.add('d-none');
                }
            })
            .catch(err => console.error("Load Error:", err));
    }

    // ➕ Submit Form (Store/Update)
    callForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(callForm);
        formData.append('lead_converted_id', leadConvertedId);
        formData.append('auth_id', authId);

        const callId = callForm.querySelector('[name="call_id"]').value;
        const isEdit = !!callId;
        const url = isEdit
            ? "{{ route('api.call-details.update', ':id') }}".replace(':id', callId)
            : "{{ route('api.call-details.store') }}";
        const method = 'POST';
        if (isEdit) formData.append('_method', 'PUT');

        fetch(url, {
            method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('addCallModal'));
                modal.hide();
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';
                callForm.reset();
                callForm.querySelector('[name="call_id"]').value = '';
                loadCallDetails();
            } else {
                Swal.fire('Validation Error', data.message || 'Failed to save call.', 'warning');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Something went wrong.', 'error');
        });
    });

    // 🔽 View All
    viewAllBtn.addEventListener('click', () => {
        allCards.forEach(card => card.style.display = 'block');
        viewAllWrapper.classList.add('d-none');
    });

    // ⬇️ Expand/Collapse All
    toggleAllBtn.addEventListener('click', () => {
        const expanding = toggleAllBtn.textContent === 'Expand All';
        allCards.forEach(card => {
            const collapse = card.querySelector('.collapse');
            const icon = card.querySelector('.toggle-icon');
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            expanding ? instance.show() : instance.hide();
            icon.textContent = expanding ? '-' : '+';
        });
        toggleAllBtn.textContent = expanding ? 'Collapse All' : 'Expand All';
    });

    // 🧱 Create Call Card
    function createCallCard(call) {
        const collapseId = `call-${call.id}`;
        const card = document.createElement('div');
        card.className = "position-relative mb-4 ps-4";

        card.innerHTML = `
            <div class="timeline-icon text-primary">
                <i class="ri-phone-line fs-5"></i>
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">${call.subject}</h6>
                        <small class="text-muted">${call.date}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm edit-btn" style="background: transparent; border: none;"
                            data-id="${call.id}"
                            data-subject="${call.subject}"
                            data-description="${call.description}"
                            data-date="${call.date}"
                            data-time="${call.time}">
                            ✏️
                        </button>
                        <button class="btn btn-sm delete-btn" style="background: transparent; border: none;" data-id="${call.id}">🗑️</button>
                        <button class="btn btn-sm toggle-btn" type="button" style="background: transparent; border: none;">
                            <span class="toggle-icon">+</span>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="${collapseId}">
                    <div class="card-body">
                        <p class="mb-2"><strong>Description:</strong> ${call.description}</p>
                        <span class="badge bg-secondary me-2"><i class="ri-calendar-line me-1"></i>${call.date}</span>
                        <span class="badge bg-info text-dark"><i class="ri-time-line me-1"></i>${call.time}</span>
                    </div>
                </div>
            </div>
        `;

        // ⏬ Collapse Toggle
        const toggleBtn = card.querySelector('.toggle-btn');
        const icon = card.querySelector('.toggle-icon');
        const collapse = card.querySelector('.collapse');
        toggleBtn.addEventListener('click', () => {
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            instance.toggle();
        });
        collapse.addEventListener('shown.bs.collapse', () => icon.textContent = '-');
        collapse.addEventListener('hidden.bs.collapse', () => icon.textContent = '+');

        // ✏️ Edit
        card.querySelector('.edit-btn').addEventListener('click', function () {
            callForm.querySelector('[name="call_id"]').value = this.dataset.id;
            callForm.querySelector('[name="subject"]').value = this.dataset.subject;
            callForm.querySelector('[name="description"]').value = this.dataset.description;
            callForm.querySelector('[name="date"]').value = this.dataset.date;
            callForm.querySelector('[name="time"]').value = this.dataset.time;
            new bootstrap.Modal(document.getElementById('addCallModal')).show();
        });

        // 🗑️ Delete with SweetAlert
        card.querySelector('.delete-btn').addEventListener('click', function () {
            const callId = this.dataset.id;
            Swal.fire({
                title: 'Are you sure?',
                text: 'This call will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("{{ route('api.call-details.destroy', ':id') }}".replace(':id', callId), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            loadCallDetails();
                            Swal.fire('Deleted!', 'Call has been deleted.', 'success');
                        } else {
                            Swal.fire('Failed!', 'Unable to delete the call.', 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    });
                }
            });
        });

        return card;
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const noteForm = document.getElementById('addNoteForm');
    const leadConvertedId = "{{ $leadConverted->id }}";
    const authId = "{{ auth()->id() }}";
    const viewAllBtn = document.getElementById('noteViewAllBtn');
    const viewAllWrapper = document.getElementById('noteViewAllWrapper');
   const toggleAllBtn = document.getElementById('toggleAllNotesBtn');

    const container = document.getElementById('NoteContainer');
    const noteModalEl = document.getElementById('addNoteModal');
    let allCards = [];

    let noteModal = null;
    if (typeof bootstrap !== 'undefined' && noteModalEl) {
        noteModal = new bootstrap.Modal(noteModalEl);
    }

    loadNotes();

    function loadNotes() {
        fetch(`/api/opportunity-notes?lead_converted_id=${leadConvertedId}`)
            .then(res => res.json())
            .then(data => {
                console.log(data);
                container.innerHTML = '';
                allCards = [];

                if (data.success && data.data.length) {
                    data.data.forEach(note => {
                        const card = createNoteCard(note);
                        container.appendChild(card);
                        allCards.push(card);
                    });

                    if (data.data.length > 2) {
                        viewAllWrapper.classList.remove('d-none');
                        allCards.slice(2).forEach(card => card.style.display = 'none');
                    } else {
                        viewAllWrapper.classList.add('d-none');
                    }

                } else {
                    container.innerHTML = '<p class="text-muted">No notes found.</p>';
                    viewAllWrapper.classList.add('d-none');
                }
            })
            .catch(err => {
                console.error("Load Error:", err);
                container.innerHTML = '<p class="text-danger">Failed to load notes.</p>';
            });
    }

    // ➕ Store or Update Note
    noteForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(noteForm);
        formData.append('lead_converted_id', leadConvertedId);
        formData.append('auth_id', authId);

        const noteId = noteForm.querySelector('[name="note_id"]').value;
        const isEdit = !!noteId;
        const url = isEdit
            ? `/api/opportunity-notes/update/${noteId}`
            : `/api/opportunity-notes/store`;

        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    noteModal.hide();
                    noteForm.reset();
                    noteForm.querySelector('[name="note_id"]').value = '';
                    loadNotes();
                } else {
                    Swal.fire('Validation Error', data.message || 'Failed to save note.', 'warning');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Something went wrong.', 'error');
            });
    });

    // 👁 Show All
    viewAllBtn?.addEventListener('click', () => {
        allCards.forEach(card => card.style.display = 'block');
        viewAllWrapper.classList.add('d-none');
    });

    // 🔁 Expand/Collapse All
    toggleAllBtn?.addEventListener('click', () => {
        const expanding = toggleAllBtn.textContent === 'Expand All';
        allCards.forEach(card => {
            const collapse = card.querySelector('.collapse');
            const icon = card.querySelector('.toggle-icon');
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            expanding ? instance.show() : instance.hide();
            icon.textContent = expanding ? '-' : '+';
        });
        toggleAllBtn.textContent = expanding ? 'Collapse All' : 'Expand All';
    });

    // 🧱 Create Card
    function createNoteCard(note) {
        const collapseId = `note-${note.id}`;
        const card = document.createElement('div');
        card.className = "position-relative mb-4 ps-4";

        card.innerHTML = `
            <div class="timeline-icon text-info">
                <i class="ri-sticky-note-line fs-5"></i>
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Note #${note.id}</h6>
                        <small class="text-muted">${note.created_at}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm edit-btn" style="background: transparent; border: none;" 
                            data-id="${note.id}" data-note="${note.note}">
                            ✏️
                        </button>
                        <button class="btn btn-sm delete-btn" style="background: transparent; border: none;" data-id="${note.id}">
                            🗑️
                        </button>
                        <button class="btn btn-sm toggle-btn" type="button" style="background: transparent; border: none;">
                            <span class="toggle-icon">+</span>
                        </button>
                    </div>
                </div>
                <div class="collapse" id="${collapseId}">
                    <div class="card-body">
                        <p class="mb-2"><strong>Note:</strong> ${note.note}</p>
                    </div>
                </div>
            </div>
        `;

        // Toggle Collapse
        const toggleBtn = card.querySelector('.toggle-btn');
        const icon = card.querySelector('.toggle-icon');
        const collapse = card.querySelector('.collapse');
        toggleBtn.addEventListener('click', () => {
            const instance = bootstrap.Collapse.getOrCreateInstance(collapse);
            instance.toggle();
        });
        collapse.addEventListener('shown.bs.collapse', () => icon.textContent = '-');
        collapse.addEventListener('hidden.bs.collapse', () => icon.textContent = '+');

        // Edit
        card.querySelector('.edit-btn').addEventListener('click', function () {
            noteForm.querySelector('[name="note_id"]').value = this.dataset.id;
            noteForm.querySelector('[name="note"]').value = this.dataset.note;
            noteModal.show();
        });

        // Delete
        card.querySelector('.delete-btn').addEventListener('click', function () {
            const noteId = this.dataset.id;
            Swal.fire({
                title: 'Are you sure?',
                text: 'This note will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/api/opportunity-notes/destroy/${noteId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                loadNotes();
                                Swal.fire('Deleted!', 'Note has been deleted.', 'success');
                            } else {
                                Swal.fire('Failed!', 'Unable to delete the note.', 'error');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        });
                }
            });
        });

        return card;
    }
});
</script>


<script>
// document.addEventListener('DOMContentLoaded', function () {
//   const currentStatus = "{{ strtolower($leadConverted->status) }}";
//   const statusOrder = ['pending', 'negotiation', 'won', 'lost'];
//   const currentIndex = statusOrder.indexOf(currentStatus);
//   const isLost = currentStatus === 'lost';
//   const radios = document.querySelectorAll('.arrow-radio');

//   function applyRadioStyles(selectedStatus = currentStatus) {
//     const selectedIndex = statusOrder.indexOf(selectedStatus);
//     const isSelectedLost = selectedStatus === 'lost';

//     radios.forEach((radio) => {
//       const value = radio.value.toLowerCase();
//       const index = statusOrder.indexOf(value);
//       radio.classList.remove('bg-success', 'bg-danger', 'bg-primary');

//       if (isSelectedLost) {
//         // All red if lost
//         radio.classList.add('bg-danger');
//         radio.checked = (value === selectedStatus);
//       } else {
//         if (index < selectedIndex) {
//           radio.classList.add('bg-success');
//         } else if (index === selectedIndex) {
//           radio.classList.add('bg-primary');
//           radio.checked = true;
//         }
//         // Future = neutral
//       }
//     });
//   }

//   // Initial paint
//   applyRadioStyles();

//   // 🔁 Dynamic update on change
//   radios.forEach(radio => {
//     radio.addEventListener('change', function () {
//       if (this.checked) {
//         applyRadioStyles(this.value.toLowerCase());
//       }
//     });
//   });

//   // 📤 Change status handler
//   const changeStatusBtn = document.getElementById('changeStatusBtn');
//   changeStatusBtn.addEventListener('click', function () {
//     const selectedRadio = document.querySelector('input[name="status"]:checked');
//     if (!selectedRadio) return;

//     const newStatus = selectedRadio.value;
//     if (newStatus === currentStatus) {
//       Swal.fire('Info', 'Already at this status.', 'info');
//       return;
//     }

//     fetch(`/api/opportunity-status-change/{{ $leadConverted->id }}`, {
//       method: 'POST',
//       headers: {
//         'Content-Type': 'application/json',
//         'X-CSRF-TOKEN': '{{ csrf_token() }}'
//       },
//       body: JSON.stringify({ status: newStatus })
//     })
//     .then(res => res.json())
//     .then(data => {
//       if (data.success) {
//         Swal.fire('Success', 'Status updated!', 'success')
//           .then(() => location.reload());
//       } else {
//         Swal.fire('Error', data.message || 'Failed to update.', 'error');
//       }
//     })
//     .catch(err => {
//       console.error(err);
//       Swal.fire('Error', 'Request failed.', 'error');
//     });
//   });
// });
</script>

<!-- Include the modals (client + lost reason) you already have -->
<!-- Make sure these modals exist in your HTML:
     #convertClientModal, #clientCredentialsModal, #lostReasonModal -->

<!-- Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const currentStatus = "{{ strtolower($leadConverted->status) }}";
  const radios = document.querySelectorAll('.arrow-radio');

  const negotiationOutcome = document.getElementById('negotiationOutcome');
  const closedOutcome = document.getElementById('closedOutcome');

  const statusStages = ['pending', 'negotiation', 'closed'];
  const isWon = currentStatus === 'won';
  const isLost = currentStatus === 'lost';

  function updateStageStyles(selectedStatus) {
    const selectedIndex = statusStages.indexOf(selectedStatus);
    radios.forEach((radio, index) => {
      const value = radio.value.toLowerCase();
      radio.classList.remove('done', 'checked', 'next', 'current', 'closed-lost');
      radio.setAttribute('data-label', value.charAt(0).toUpperCase() + value.slice(1));
      radio.setAttribute('data-value', value);

      if (value === 'closed') {
        if (isWon || selectedStatus === 'won') {
          radio.classList.add('done');
          radio.setAttribute('data-label', 'Closed (Won)');
        } else if (isLost || selectedStatus === 'lost') {
          radio.classList.add('closed-lost');
          radio.setAttribute('data-label', 'Closed (Lost)');
        } else if (selectedIndex === index) {
          radio.classList.add('current');
        } else if (selectedIndex > index) {
          radio.classList.add('done');
        } else {
          radio.classList.add('next');
        }
      } else {
        if (isWon || isLost) {
          if (index < statusStages.indexOf('closed')) {
            radio.classList.add('done');
          }
        } else if (selectedIndex > index) {
          radio.classList.add('done');
        } else if (selectedIndex === index) {
          radio.classList.add('current');
        } else {
          radio.classList.add('next');
        }
      }
    });
  }

  radios.forEach(radio => {
    radio.addEventListener('change', function () {
      const selected = this.value.toLowerCase();
      if (selected === 'negotiation') {
        new bootstrap.Modal(document.getElementById('negotiationModal')).show();
      } else if (selected === 'closed') {
        new bootstrap.Modal(document.getElementById('closedModal')).show();
      } else {
        sendStatusChange(selected);
        updateStageStyles(selected);
      }
    });
  });

  negotiationOutcome.addEventListener('change', function () {
    const outcome = this.value;
    bootstrap.Modal.getInstance(document.getElementById('negotiationModal')).hide();
    if (outcome === 'won') {
      new bootstrap.Modal(document.getElementById('convertClientModal')).show();
    } else if (outcome === 'lost') {
      new bootstrap.Modal(document.getElementById('lostReasonModal')).show();
    }
  });

  closedOutcome.addEventListener('change', function () {
    const outcome = this.value;
    bootstrap.Modal.getInstance(document.getElementById('closedModal')).hide();
    if (outcome === 'won') {
      new bootstrap.Modal(document.getElementById('convertClientModal')).show();
    } else if (outcome === 'lost') {
      new bootstrap.Modal(document.getElementById('lostReasonModal')).show();
    }
  });

  document.getElementById('confirmConvert').addEventListener('click', function () {
    bootstrap.Modal.getInstance(document.getElementById('convertClientModal')).hide();
    new bootstrap.Modal(document.getElementById('clientCredentialsModal')).show();
  });

  document.getElementById('noConvert').addEventListener('click', function () {
    sendStatusChange('won', { make_client: false });
  });

  document.getElementById('submitCredentials').addEventListener('click', function () {
    const email = document.getElementById('clientEmail').value.trim();
    const password = document.getElementById('clientPassword').value.trim();
    if (!email || !password) {
      alert('Please enter both email and password.');
      return;
    }
    bootstrap.Modal.getInstance(document.getElementById('clientCredentialsModal')).hide();
    sendStatusChange('won', { make_client: true, email, password });
  });

  document.getElementById('submitLostReason').addEventListener('click', function () {
    const reason = document.getElementById('lostReasonInput').value.trim();
    if (!reason) {
      alert('Please enter a reason.');
      return;
    }
    bootstrap.Modal.getInstance(document.getElementById('lostReasonModal')).hide();
    sendStatusChange('lost', { reason });
  });

  function sendStatusChange(status, additionalData = {}) {
    const payload = { status, ...additionalData };
    fetch(`/api/opportunity-status-change/{{ $leadConverted->id }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Status updated successfully!');
        location.reload();
      } else {
        alert(data.message || 'Failed to update status.');
      }
    })
    .catch(err => {
      console.error(err);
      alert('Request failed.');
    });
  }

  updateStageStyles(currentStatus);
});
</script>








@endsection
