@extends('layouts.master')

@section('content')

<div class="setup-page">
    <div class="setup-top border-bottom pb-3 mb-4">
        <div class="breadcrumb text-muted mb-2" style="font-size: 13px; font-weight: 500;">
            <a href="{{ route('setup') }}" class="text-decoration-none text-muted">Setup</a> / Integrations / Biometric Sync
        </div>
        <div class="d-flex align-items-start gap-3">
            <div>
                <h2 class="mb-1" style="font-size: 22px; font-weight: 700; color: #133C5A;">Biometric Sync</h2>
                <p class="text-muted mb-0" style="font-size: 14px;">Biometric sync licenses allow you to sync attendance from your biometric database to Runtime HRMS.</p>
            </div>
        </div>
    </div>

    <!-- Biometric Machine Hardware Setup Guide -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="ri-settings-4-line text-primary fs-4"></i>
                <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">Biometric Machine (ADMS / Cloud Server) Setup Guide</h5>
                <span class="badge bg-success-subtle text-success border border-success-subtle ms-auto">Auto-Device Enrollment Enabled</span>
            </div>
            <p class="text-muted mb-3" style="font-size: 13px;">
                Your machine will automatically register in the system upon first connection. Both <strong>HTTP</strong> and <strong>HTTPS</strong> requests are accepted directly without redirection.
            </p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 bg-white rounded-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge bg-primary text-white">Option A: Machine WITH "HTTPS / SSL" Setting</span>
                        </div>
                        <ul class="list-unstyled mb-0 mt-2 text-muted" style="font-size: 13px; line-height: 1.8;">
                            <li><strong>Server Address / Domain:</strong> <code class="text-primary">{{ request()->getHost() }}</code></li>
                            <li><strong>Server Port:</strong> <code class="text-success fw-bold">443</code></li>
                            <li><strong>Enable HTTPS / SSL:</strong> <span class="badge bg-success">ON (Yes)</span></li>
                            <li><strong>Enable Domain Name:</strong> <span class="badge bg-info text-dark">ON (Yes)</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-white rounded-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge bg-secondary text-white">Option B: Machine WITHOUT "HTTPS" Setting (HTTP Only)</span>
                        </div>
                        <ul class="list-unstyled mb-0 mt-2 text-muted" style="font-size: 13px; line-height: 1.8;">
                            <li><strong>Server Address / Domain:</strong> <code class="text-primary">{{ request()->getHost() }}</code></li>
                            <li><strong>Server Port:</strong> <code class="text-warning fw-bold">80</code></li>
                            <li><strong>Enable HTTPS / SSL:</strong> <span class="badge bg-secondary">OFF / Not Available</span></li>
                            <li><strong>Enable Domain Name:</strong> <span class="badge bg-info text-dark">ON (Yes)</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-3 text-muted" style="font-size: 12px;">
                <i class="ri-check-double-line text-success"></i> <strong>Note:</strong> Serial Number check is active. If your machine connects, its serial number is automatically detected and added. Punches automatically match employee codes (e.g. machine ID <code>243</code> matches <code>MSO243</code>).
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <h5 class="mb-0 text-danger" style="font-size: 15px;"><i class="ri-error-warning-line"></i> Total Devices: {{ count($devices) }}</h5>
                <form method="GET" action="{{ route('setup.integrations.biometric.index') }}" class="d-flex align-items-center gap-1">
                    <label class="text-muted small mb-0 fw-medium">Branch:</label>
                    <select name="business_id" class="form-select form-select-sm rounded-3 shadow-none border-secondary-subtle" onchange="this.form.submit()" style="min-width: 220px; font-size: 12px;">
                        <option value="all" {{ ($selectedBiz ?? 'all') === 'all' ? 'selected' : '' }}>🌐 All Branches (Misrod, Indore, etc.)</option>
                        @foreach($allBusinesses as $biz)
                            <option value="{{ $biz->id }}" {{ ($selectedBiz ?? '') == $biz->id ? 'selected' : '' }}>
                                {{ $biz->business_name }} ({{ $biz->city }})
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div>
                <button type="button" class="btn btn-danger btn-sm px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#addDeviceModal">
                    <i class="ri-add-line"></i> Add Device
                </button>
                <a href="#" class="btn btn-success btn-sm px-3 rounded-3 ms-2">
                    <i class="ri-book-read-line"></i> Read Help
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4 fw-medium text-uppercase" style="font-size: 12px;">Device Name</th>
                            <th class="fw-medium text-uppercase" style="font-size: 12px;">Branch / Business</th>
                            <th class="fw-medium text-uppercase" style="font-size: 12px;">IP Address & Port</th>
                            <th class="fw-medium text-uppercase" style="font-size: 12px;">Serial Number (SN)</th>
                            <th class="fw-medium text-uppercase" style="font-size: 12px;">Last Seen</th>
                            <th class="fw-medium text-uppercase" style="font-size: 12px;">Mode / Status</th>
                            <th class="fw-medium text-uppercase text-end pe-4" style="font-size: 12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($devices as $device)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">
                                {{ $device->device_name }}
                            </td>
                            <td>
                                @if($device->business)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 11px;">
                                        {{ $device->business->business_name }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border" style="font-size: 11px;">All Branches</span>
                                @endif
                            </td>
                            <td>
                                @if($device->ip_address)
                                    <div class="d-flex align-items-center gap-2">
                                        <code class="text-primary fw-bold" style="font-size: 13px;">{{ $device->ip_address }}:{{ $device->port ?? 4370 }}</code>
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 rounded-pill test-ip-btn" style="font-size: 11px;" data-id="{{ $device->id }}">
                                            <i class="ri-radar-line"></i> Test IP
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted fst-italic" style="font-size: 12px;">Not configured</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1" style="font-family: monospace; font-size: 12px;">{{ $device->sync_code }}</span>
                            </td>
                            <td>
                                @if($device->last_seen)
                                    <span class="text-dark">{{ \Carbon\Carbon::parse($device->last_seen)->format('d-m-Y H:i') }}</span>
                                    <br><small class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($device->last_seen)->diffForHumans() }}</small>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Never</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $device->app_version ?? 'ADMS-Push' }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light text-primary rounded-circle p-1 edit-device" data-bs-toggle="modal" data-bs-target="#editDeviceModal{{ $device->id }}" title="Edit">
                                    <i class="ri-pencil-line"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-dark rounded-circle p-1 ms-1 view-code" data-bs-toggle="modal" data-bs-target="#viewCodeModal{{ $device->id }}" title="View Serial Number">
                                    <i class="ri-information-line"></i>
                                </button>
                                <div class="dropdown d-inline-block ms-1">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle py-1 px-2 rounded-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Options
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li>
                                            <form action="{{ route('setup.integrations.biometric.reset', $device->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-warning" onclick="return confirm('Are you sure you want to reset this device registration?');"><i class="ri-refresh-line me-2"></i>Reset registration</button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('setup.integrations.biometric.destroy', $device->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this device?');"><i class="ri-delete-bin-line me-2"></i>Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Device Modal -->
                        <div class="modal fade" id="editDeviceModal{{ $device->id }}" tabindex="-1" aria-labelledby="editDeviceModalLabel{{ $device->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold" id="editDeviceModalLabel{{ $device->id }}">Edit Biometric Device</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('setup.integrations.biometric.update', $device->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label text-muted" style="font-size: 13px;">Branch / Business</label>
                                                <select name="business_id" class="form-select">
                                                    @foreach($allBusinesses as $b)
                                                        <option value="{{ $b->id }}" {{ $device->business_id == $b->id ? 'selected' : '' }}>
                                                            {{ $b->business_name }} ({{ $b->city }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted" style="font-size: 13px;">Device Name <span class="text-danger">*</span></label>
                                                <input type="text" name="device_name" class="form-control" value="{{ $device->device_name }}" required>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-8">
                                                    <label class="form-label text-muted" style="font-size: 13px;">Static IP Address (Optional)</label>
                                                    <input type="text" name="ip_address" class="form-control" value="{{ $device->ip_address }}" placeholder="e.g. 103.231.45.178">
                                                </div>
                                                <div class="col-4">
                                                    <label class="form-label text-muted" style="font-size: 13px;">Port</label>
                                                    <input type="number" name="port" class="form-control" value="{{ $device->port ?? 4370 }}" placeholder="4370">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted" style="font-size: 13px;">Serial Number (SN) <span class="text-danger">*</span></label>
                                                <input type="text" name="sync_code" class="form-control" value="{{ $device->sync_code }}" required>
                                            </div>
                                            <input type="hidden" name="timezone_offset" value="+05:30">
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn text-secondary fw-medium" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary px-4 rounded-3">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- View Code Modal -->
                        <div class="modal fade" id="viewCodeModal{{ $device->id }}" tabindex="-1" aria-labelledby="viewCodeModalLabel{{ $device->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold" id="viewCodeModalLabel{{ $device->id }}">Device Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold text-dark">Branch / Business</label>
                                            <input type="text" class="form-control" value="{{ $device->business ? $device->business->business_name : 'All Branches' }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold text-dark">Device Name</label>
                                            <input type="text" class="form-control" value="{{ $device->device_name }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold text-dark">Static IP & Port</label>
                                            <input type="text" class="form-control" value="{{ $device->ip_address ? $device->ip_address . ':' . ($device->port ?? 4370) : 'Not configured' }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold text-dark">Serial Number (SN)</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" value="{{ $device->sync_code }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn text-secondary fw-medium" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No biometric devices found for this branch.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Device Modal -->
<div class="modal fade" id="addDeviceModal" tabindex="-1" aria-labelledby="addDeviceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="addDeviceModalLabel">Add Biometric Device</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('setup.integrations.biometric.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted" style="font-size: 13px;">Branch / Business <span class="text-danger">*</span></label>
                        <select name="business_id" class="form-select" required>
                            @foreach($allBusinesses as $b)
                                <option value="{{ $b->id }}" {{ ($activeBusiness?->id ?? 1) == $b->id ? 'selected' : '' }}>
                                    {{ $b->business_name }} ({{ $b->city }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted" style="font-size: 13px;">Device Name <span class="text-danger">*</span></label>
                        <input type="text" name="device_name" class="form-control" required placeholder="e.g. Misrod (Showroom & WS)">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label text-muted" style="font-size: 13px;">Static IP Address (Optional)</label>
                            <input type="text" name="ip_address" class="form-control" placeholder="e.g. 103.231.45.178">
                        </div>
                        <div class="col-4">
                            <label class="form-label text-muted" style="font-size: 13px;">Port</label>
                            <input type="number" name="port" class="form-control" value="4370">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted" style="font-size: 13px;">Serial Number (SN) <span class="text-danger">*</span></label>
                        <input type="text" name="sync_code" class="form-control" required placeholder="e.g. CRJP231160049">
                        <div class="form-text" style="font-size: 11px;">
                            <i class="ri-information-line"></i> Enter the exact Serial Number from the back of device or menu.
                        </div>
                    </div>
                    <input type="hidden" name="timezone_offset" value="+05:30">
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn text-secondary fw-medium" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3">Save Device</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const testButtons = document.querySelectorAll('.test-ip-btn');
    testButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const deviceId = this.dataset.id;
            const originalHtml = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Testing...';
            this.disabled = true;

            fetch(`{{ url('setup/integrations/biometric') }}/${deviceId}/test-connection`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
            })
            .catch(err => {
                alert('Connection test failed: ' + err.message);
            })
            .finally(() => {
                this.innerHTML = originalHtml;
                this.disabled = false;
            });
        });
    });
});
</script>

@endsection
