<body class="">
<div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
        <x-admin-header />

        <div class="content">
            <div class="row">
                <div class="col-md-11 mx-auto">
                    <div class="card main-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title mb-0">
                                    <i class="fa fa-user-circle mr-2"></i>Staff Details
                                </h4>
                                <p class="text-muted small mb-0">Profile and employment record for {{ $staff->staffDetail->first_name ?? '' }} {{ $staff->staffDetail->last_name ?? '' }}</p>
                            </div>

                            <a href="{{ route('staff.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Back to Staff List
                            </a>
                        </div>

                        <div class="card-body">
                            <!-- Basic & Account Info -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <table class="table unified-table table-bordered mb-0">
                                        <tr>
                                            <th style="width: 180px; background-color: var(--theme-table-th-bg, #f8fafc);">First Name</th>
                                            <td><strong>{{ $staff->staffDetail->first_name ?? '—' }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Last Name</th>
                                            <td><strong>{{ $staff->staffDetail->last_name ?? '—' }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Email</th>
                                            <td><a href="mailto:{{ $staff->email }}" class="text-primary">{{ $staff->email }}</a></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Mobile No</th>
                                            <td>{{ $staff->staffDetail->mobile_no ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Role</th>
                                            <td><span class="badge badge-info">{{ $staff->staffDetail->role->name ?? '—' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Status</th>
                                            <td>
                                                @if($staff->status == 'active')
                                                    <span class="badge badge-success">ACTIVE</span>
                                                @else
                                                    <span class="badge badge-danger">INACTIVE</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <table class="table unified-table table-bordered mb-0">
                                        <tr>
                                            <th style="width: 180px; background-color: var(--theme-table-th-bg, #f8fafc);">Gender</th>
                                            <td>{{ $staff->staffDetail->gender ?? '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Date Of Birth</th>
                                            <td>{{ $staff->staffDetail->dob ? \Carbon\Carbon::parse($staff->staffDetail->dob)->format('d M Y') : '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Joining Date</th>
                                            <td>{{ $staff->staffDetail->joining_date ? \Carbon\Carbon::parse($staff->staffDetail->joining_date)->format('d M Y') : '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Created At</th>
                                            <td>{{ $staff->created_at ? $staff->created_at->format('d M Y, h:i A') : '—' }}</td>
                                        </tr>
                                        <tr>
                                            <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Updated At</th>
                                            <td>{{ $staff->updated_at ? $staff->updated_at->format('d M Y, h:i A') : '—' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Address Information -->
                            <div class="mb-4">
                                <h6 class="font-weight-bold text-dark mb-2">
                                    <i class="fa fa-map-marker-alt text-primary mr-1"></i> Address Information
                                </h6>
                                <table class="table unified-table table-bordered mb-0">
                                    <tr>
                                        <th style="width: 180px; background-color: var(--theme-table-th-bg, #f8fafc);">Address</th>
                                        <td>{{ $staff->staffDetail->address ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: var(--theme-table-th-bg, #f8fafc);">City / State</th>
                                        <td>{{ $staff->staffDetail->city ?? '—' }}{{ ($staff->staffDetail->state ?? null) ? ', ' . $staff->staffDetail->state : '' }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Country / Pincode</th>
                                        <td>{{ $staff->staffDetail->country ?? '—' }}{{ ($staff->staffDetail->pincode ?? null) ? ' - ' . $staff->staffDetail->pincode : '' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Emergency Contact -->
                            <div class="mb-4">
                                <h6 class="font-weight-bold text-dark mb-2">
                                    <i class="fa fa-phone-alt text-danger mr-1"></i> Emergency Contact
                                </h6>
                                <table class="table unified-table table-bordered mb-0">
                                    <tr>
                                        <th style="width: 180px; background-color: var(--theme-table-th-bg, #f8fafc);">Contact Name</th>
                                        <td>{{ $staff->staffDetail->emergency_contact_name ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: var(--theme-table-th-bg, #f8fafc);">Contact Mobile</th>
                                        <td>{{ $staff->staffDetail->emergency_contact_mobile ?? '—' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Mutual Condition -->
                            <div class="mb-4">
                                <h6 class="font-weight-bold text-dark mb-2">
                                    <i class="fa fa-handshake-o text-primary mr-1"></i> Mutual Condition
                                </h6>
                                <table class="table unified-table table-bordered mb-0">
                                    <tr>
                                        <th style="width: 180px; background-color: var(--theme-table-th-bg, #f8fafc);">Mutual Condition</th>
                                        <td>{{ $staff->staffDetail->mutual_condition ?: 'No mutual conditions specified.' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('staff.edit', $staff->id) }}" class="btn text-white px-4 py-2" style="background-color: var(--theme-btn-edit, #d97706); border-radius: 8px;">
                                    <i class="fa fa-edit mr-1"></i> Edit Staff
                                </a>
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
