<body class="">
    <div class="wrapper">
        <x-admin-sidebar />

        <div class="main-panel">
            <x-admin-header />

            <div class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card main-card">
                            <div class="card-header">
                                <h4 class="card-title mb-1">
                                    <i class="fa fa-calendar-times mr-2"></i>My Non Availability
                                </h4>
                                <p class="text-muted small mb-0">Manage and log your weekly coaching non-availability schedules and time off</p>
                            </div>

                            <div class="card-body">
                                {{-- Alerts --}}
                                @if(session('success'))
                                    <div class="alert alert-success shadow-sm">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if(session('error'))
                                    <div class="alert alert-danger shadow-sm">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger shadow-sm">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- Add / Update Form in Filter Container --}}
                                <div class="filter-container mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="font-weight-bold text-dark mb-0">
                                            <i class="fa fa-clock text-primary mr-1"></i> Add / Update Non Availability
                                        </h6>
                                        <span class="badge badge-info" style="font-size: 11px;">Weekly Schedule</span>
                                    </div>

                                    <form id="availabilityForm" action="{{ route('coach.availability.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" id="availability_id">

                                        <div class="row">
                                            <!-- Date -->
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group mb-0">
                                                    <label class="font-weight-bold small">Date <span class="text-danger">*</span></label>
                                                    <input type="date"
                                                           id="date"
                                                           name="date"
                                                           min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                                                           class="form-control"
                                                           required>
                                                    <small class="text-muted" style="font-size: 11px;">Must be a future date</small>
                                                </div>
                                            </div>

                                            <!-- Start Time -->
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group mb-0">
                                                    <label class="font-weight-bold small">Start Time <span class="text-danger">*</span></label>
                                                    <input type="time"
                                                           id="start_time"
                                                           name="start_time"
                                                           class="form-control"
                                                           required>
                                                </div>
                                            </div>

                                            <!-- End Time -->
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group mb-0">
                                                    <label class="font-weight-bold small">End Time <span class="text-danger">*</span></label>
                                                    <input type="time"
                                                           id="end_time"
                                                           name="end_time"
                                                           class="form-control"
                                                           required>
                                                </div>
                                            </div>

                                            <!-- Reason -->
                                            <div class="col-md-3 mb-2">
                                                <div class="form-group mb-0">
                                                    <label class="font-weight-bold small">Reason <small class="text-muted">(Optional)</small></label>
                                                    <input type="text"
                                                           id="reason"
                                                           name="reason"
                                                           class="form-control"
                                                           placeholder="e.g. Personal travel">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <button id="submitBtn" type="submit" class="btn btn-unified-add">
                                                <i class="fa fa-save mr-1"></i> Save Non Availability
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                {{-- Existing Non Availability Table --}}
                                <div class="table-responsive">
                                    <table class="table unified-table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Day</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Status</th>
                                                <th>Reason</th>
                                                <th style="width: 100px; text-align: center;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($availabilities as $availability)
                                                <tr>
                                                    <td><strong>{{ \Carbon\Carbon::parse($availability->date)->format('d M Y') }}</strong></td>
                                                    <td>{{ \Carbon\Carbon::parse($availability->date)->format('l') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($availability->start_time)->format('h:i A') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($availability->end_time)->format('h:i A') }}</td>
                                                    <td>
                                                        <span class="badge badge-danger">
                                                            Not Available
                                                        </span>
                                                    </td>
                                                    <td>{{ $availability->reason ?? '—' }}</td>
                                                    <td style="text-align: center;">
                                                        <button class="btn btn-action action-edit edit-btn mr-1"
                                                                data-id="{{ $availability->id }}"
                                                                data-date="{{ $availability->date }}"
                                                                data-start="{{ $availability->start_time }}"
                                                                data-end="{{ $availability->end_time }}"
                                                                data-reason="{{ $availability->reason }}"
                                                                title="Edit Non-Availability">
                                                            <i class="fa fa-edit"></i>
                                                        </button>

                                                        <form action="{{ route('coach.availability.destroy', $availability->id) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('Delete this non-availability?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-action action-delete" title="Delete">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted">
                                                        No Non Availability Records Found.
                                                    </td>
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

    <script>
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                let id = this.dataset.id;
                let date = this.dataset.date;
                let start = this.dataset.start;
                let end = this.dataset.end;
                let reason = this.dataset.reason;

                document.getElementById('availability_id').value = id;
                document.getElementById('date').value = date;
                document.getElementById('start_time').value = start;
                document.getElementById('end_time').value = end;
                document.getElementById('reason').value = reason ?? '';

                let form = document.getElementById('availabilityForm');
                form.action = "/admin/coach/availability/" + id;

                let oldMethod = document.getElementById('methodField');
                if (oldMethod) {
                    oldMethod.remove();
                }

                let method = document.createElement('input');
                method.type = "hidden";
                method.name = "_method";
                method.value = "PUT";
                method.id = "methodField";
                form.appendChild(method);

                let submitBtn = document.getElementById('submitBtn');
                submitBtn.innerHTML = '<i class="fa fa-check mr-1"></i> Update Non Availability';
                submitBtn.className = 'btn btn-apply-filter';

                window.scrollTo({
                    top: form.offsetTop - 100,
                    behavior: "smooth"
                });
            });
        });
    </script>
</body>