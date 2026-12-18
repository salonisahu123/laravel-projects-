@extends('layouts.app')

@section('title', $client->name . ' — Client Profile & Support Analysis')

@section('content')

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
@endphp

@if(Auth::user()->is_admin == 'ADM' || ($permission && ($permission->client_show == 2 || $permission->all_client_view == 2)))

<style>
.profile-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    border-radius: 16px;
    padding: 25px 30px;
    color: #fff;
    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.12);
}

.profile-card {
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    background: #ffffff;
}

.profile-table td {
    padding: 10px 0;
    font-size: 14px;
}

.about-box {
    background: #f8fafc;
    padding: 16px;
    border-radius: 10px;
    min-height: 80px;
    border: 1px solid #e2e8f0;
    font-size: 14px;
    color: #475569;
}

.stat-pill-card {
    border-radius: 12px;
    padding: 14px 18px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
</style>

<div class="container-fluid">

    <!-- ACTION / BACK BAR -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
            <i class="ri-arrow-left-line me-1"></i> Back to Client Directory
        </a>
        <div class="d-flex align-items-center gap-2">
            @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))
                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm px-3 fw-semibold">
                    <i class="ri-pencil-line me-1"></i> Edit Client
                </a>
            @endif
        </div>
    </div>

    <!-- ATTENTION RISK BANNER FOR MANAGERS & ADMINS -->
    @if(($attentionLevel ?? 'healthy') === 'high')
        <div class="alert alert-danger border border-danger-subtle d-flex flex-wrap align-items-center justify-content-between p-3 rounded-3 shadow-sm mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px; height:42px;">
                    <i class="ri-alarm-warning-fill fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-danger">⚠️ High Attention Required: Frequent / Critical Support Load</h6>
                    <div class="small text-muted">This client has <strong>{{ $openTickets ?? 0 }} open ticket(s)</strong> ({{ $criticalTickets ?? 0 }} critical priority). Proactive manager communication is strongly recommended.</div>
                </div>
            </div>
            <a href="#client-tickets-section" class="btn btn-sm btn-danger fw-semibold px-3 py-1">
                <i class="ri-ticket-2-line me-1"></i> Review Open Tickets
            </a>
        </div>
    @elseif(($attentionLevel ?? 'healthy') === 'moderate')
        <div class="alert alert-warning border border-warning-subtle d-flex flex-wrap align-items-center justify-content-between p-3 rounded-3 shadow-sm mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning text-dark p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px; height:42px;">
                    <i class="ri-alert-fill fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-warning-emphasis">🟡 Moderate Watchlist: Active Support Inquiries</h6>
                    <div class="small text-muted">This client currently has <strong>{{ $openTickets ?? 0 }} active open ticket(s)</strong>. Ensure engineering team addresses them promptly.</div>
                </div>
            </div>
            <a href="#client-tickets-section" class="btn btn-sm btn-warning text-dark fw-semibold px-3 py-1">
                <i class="ri-eye-line me-1"></i> View Tickets
            </a>
        </div>
    @else
        <div class="alert alert-success border border-success-subtle d-flex align-items-center gap-3 p-3 rounded-3 shadow-sm mb-4">
            <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px; height:36px;">
                <i class="ri-checkbox-circle-fill fs-5"></i>
            </div>
            <div>
                <strong class="text-success small">Account Health: Optimal</strong>
                <div class="small text-muted">Zero pending open support tickets. All previous project deliveries and queries are satisfied.</div>
            </div>
        </div>
    @endif

    <!-- HEADER PROFILE CARD -->
    <div class="profile-header mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                @if($client->image && file_exists(public_path('uploads/client/' . $client->image)))
                    <img src="{{ asset('uploads/client/' . $client->image) }}"
                         class="rounded-circle border border-2 border-white shadow-sm"
                         width="80" height="80" style="object-fit:cover;">
                @else
                    <div class="rounded-circle bg-white text-primary fw-bold d-flex align-items-center justify-content-center fs-2 shadow-sm" style="width:80px; height:80px;">
                        {{ strtoupper(substr($client->name, 0, 2)) }}
                    </div>
                @endif

                <div>
                    <h3 class="mb-1 fw-bold text-white">{{ $client->name }}</h3>
                    <p class="mb-1 text-white-50 small">
                        <i class="ri-user-star-line me-1"></i> Client ID: #{{ $client->id }} • Joined {{ $client->created_at ? $client->created_at->format('d M Y') : '-' }}
                    </p>
                    <small class="text-white-50">
                        <i class="ri-map-pin-line me-1"></i> {{ $client->address ?: 'No address specified' }}
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if(($attentionLevel ?? 'healthy') === 'high')
                    <span class="badge bg-danger fs-6 px-3 py-2 shadow-sm">
                        <i class="ri-alarm-warning-line me-1"></i> High Attention Needed
                    </span>
                @elseif(($attentionLevel ?? 'healthy') === 'moderate')
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2 shadow-sm">
                        <i class="ri-alert-line me-1"></i> Watchlist
                    </span>
                @else
                    <span class="badge bg-success fs-6 px-3 py-2 shadow-sm">
                        <i class="ri-shield-check-line me-1"></i> Account Healthy
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- STATS ROW -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-pill-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Total Projects</div>
                    <h4 class="mb-0 fw-bold text-dark mt-1">{{ $clientProjects->count() }}</h4>
                </div>
                <div class="rounded-3 p-2 bg-primary-subtle text-primary fs-4">
                    <i class="ri-folder-line"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-pill-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Total Tickets Logged</div>
                    <h4 class="mb-0 fw-bold text-dark mt-1">{{ $totalTickets ?? 0 }}</h4>
                </div>
                <div class="rounded-3 p-2 bg-secondary-subtle text-secondary fs-4">
                    <i class="ri-ticket-2-line"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-pill-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-danger small fw-bold text-uppercase" style="font-size:11px;">Active Open Tickets</div>
                    <h4 class="mb-0 fw-bold text-danger mt-1">{{ $openTickets ?? 0 }}</h4>
                </div>
                <div class="rounded-3 p-2 bg-danger-subtle text-danger fs-4">
                    <i class="ri-time-line"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-pill-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-warning-emphasis small fw-bold text-uppercase" style="font-size:11px;">Critical Priority</div>
                    <h4 class="mb-0 fw-bold text-warning-emphasis mt-1">{{ $criticalTickets ?? 0 }}</h4>
                </div>
                <div class="rounded-3 p-2 bg-warning-subtle text-warning fs-4">
                    <i class="ri-flashlight-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT ROW -->
    <div class="row g-4 mb-4">
        <!-- LEFT INFO -->
        <div class="col-lg-4">
            <div class="card profile-card p-4 h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="ri-information-line text-primary me-2"></i>Client Details</h5>

                <table class="table table-borderless profile-table mb-0">
                    <tr>
                        <td class="text-muted" style="width:110px;">Name</td>
                        <td><strong class="text-dark">{{ $client->name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td><a href="mailto:{{ $client->email }}" class="text-primary text-decoration-none">{{ $client->email }}</a></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Mobile</td>
                        <td><strong class="text-dark">{{ $client->mobile_no }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Role</td>
                        <td><span class="badge bg-light text-dark border">{{ optional($client->role)->role_name ?? 'Client' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Address</td>
                        <td class="text-dark">{{ $client->address ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- RIGHT ABOUT & ACTIVE PROJECTS -->
        <div class="col-lg-8">
            <div class="card profile-card p-4 mb-4">
                <h5 class="fw-bold text-dark mb-2"><i class="ri-file-text-line text-primary me-2"></i>About Client &amp; Business Notes</h5>
                <div class="about-box">
                    {{ $client->bio ?: 'No bio or additional background information provided.' }}
                </div>
            </div>

            <div class="card profile-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="ri-folders-line text-primary me-2"></i>Linked Projects ({{ $clientProjects->count() }})</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Project Name</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th class="text-end">Workspace</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientProjects as $cp)
                                <tr>
                                    <td><strong>{{ $cp->project_name }}</strong></td>
                                    <td><span class="badge bg-light text-dark border">{{ ucfirst(str_replace('_', ' ', $cp->project_category ?? 'general')) }}</span></td>
                                    <td><span class="badge bg-info-subtle text-info">{{ ucfirst($cp->status ?? 'Active') }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('projects.workspace', $cp->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                            <i class="ri-external-link-line me-1"></i> Workspace
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">No projects linked to this client yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- CLIENT & EMPLOYEE DOCUMENTS VAULT SECTION -->
    <div class="card profile-card p-4 mb-4" id="client-documents-section">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">
                    <i class="ri-file-text-line text-primary me-2"></i>Client &amp; Employee Documents Vault
                </h5>
                <small class="text-muted">Agreements, contracts, employee/staff verification docs, KYC, GST, and project onboarding files.</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ count($clientDocuments ?? []) }} Document(s)
                </span>
                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))
                    <button type="button" class="btn btn-sm btn-primary px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadDocModalShow">
                        <i class="ri-upload-2-line me-1"></i> Upload Document
                    </button>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Document Title</th>
                        <th>Category / Type</th>
                        <th>File Details</th>
                        <th>Uploaded By</th>
                        <th>Upload Date</th>
                        <th class="text-center" style="width:180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientDocuments ?? [] as $doc)
                        <tr id="show-doc-row-{{ $doc->id }}">
                            <td>
                                <div class="fw-semibold text-dark">
                                    <i class="{{ $doc->icon_class }} me-1 fs-6"></i>
                                    {{ $doc->document_title }}
                                </div>
                                @if($doc->notes)
                                    <small class="text-muted d-block" style="font-size:11.5px;">{{ $doc->notes }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $doc->badge_class }}">{{ $doc->formatted_type }}</span>
                            </td>
                            <td>
                                <div class="text-truncate text-secondary" style="max-width:200px;" title="{{ $doc->original_name }}">{{ $doc->original_name }}</div>
                                <small class="text-muted" style="font-size:11px;">{{ $doc->file_size }}</small>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $doc->uploader?->name ?? 'System' }}</span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $doc->created_at ? $doc->created_at->format('d M Y, h:i A') : '-' }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-info py-0.5 px-2 btn-preview-doc text-white"
                                            data-id="{{ $doc->id }}"
                                            data-title="{{ $doc->document_title }}"
                                            data-type="{{ $doc->formatted_type }}"
                                            data-client-name="{{ $client->name }}"
                                            data-client-mobile="{{ $client->mobile_no }}"
                                            data-file-name="{{ $doc->original_name }}"
                                            data-file-size="{{ $doc->file_size }}"
                                            data-url="{{ asset($doc->file_path) }}"
                                            data-ext="{{ strtolower($doc->file_extension ?: pathinfo($doc->file_path, PATHINFO_EXTENSION)) }}"
                                            title="View Document Photo / File">
                                        <i class="ri-eye-line me-1"></i> View
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-primary py-0.5 px-1.5 btn-share-chat shadow-none"
                                            data-id="{{ $doc->id }}"
                                            data-title="{{ $doc->document_title }}"
                                            data-type="{{ $doc->formatted_type }}"
                                            data-client-name="{{ $client->name }}"
                                            data-file-name="{{ $doc->original_name }}"
                                            data-file-size="{{ $doc->file_size }}"
                                            data-url="{{ asset($doc->file_path) }}"
                                            data-ext="{{ strtolower($doc->file_extension ?: pathinfo($doc->file_path, PATHINFO_EXTENSION)) }}"
                                            title="Share / Forward Document">
                                        <i class="ri-share-forward-line"></i>
                                    </button>
                                    <a href="{{ asset($doc->file_path) }}" target="_blank" download class="btn btn-sm btn-outline-secondary py-0.5 px-1.5" title="Download Document">
                                        <i class="ri-download-2-line"></i>
                                    </a>
                                    @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0.5 px-1.5 btn-show-delete-doc" data-id="{{ $doc->id }}" title="Delete Document">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="ri-file-upload-line fs-2 text-primary d-block mb-1 opacity-50"></i>
                                No documents uploaded for this client yet.
                                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadDocModalShow">
                                            <i class="ri-upload-2-line me-1"></i> Upload First Document
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TICKET HISTORY & ISSUES SECTION -->
    <div class="card profile-card p-4 mb-4" id="client-tickets-section">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">
                    <i class="ri-customer-service-2-line text-primary me-2"></i>Support Ticket History &amp; Issues
                </h5>
                <small class="text-muted">All technical queries and service tickets submitted by or linked to this client.</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-secondary-subtle text-secondary border">{{ $totalTickets }} Total</span>
                <span class="badge bg-danger">{{ $openTickets }} Open</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width:140px;">Ticket ID</th>
                        <th>Subject / Issue</th>
                        <th>Project</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date Logged</th>
                        <th class="text-center" style="width:90px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientTickets as $t)
                        @php
                            $isTicketOpen = in_array($t->status, ['pending', 'assigned', 'in_progress', 'reopen']);
                            $prio = strtolower((string)$t->priority);
                            $prioBadge = $prio === 'high' || $prio === 'urgent' ? 'bg-danger text-white' : ($prio === 'average' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-muted border');
                            $statusBadge = match($t->status) {
                                'closed', 'resolved' => 'bg-success',
                                'in_progress'        => 'bg-info',
                                'assigned'           => 'bg-primary',
                                default              => 'bg-warning text-dark',
                            };
                        @endphp
                        <tr class="{{ $isTicketOpen && ($prio === 'high' || $prio === 'urgent') ? 'table-danger bg-opacity-10' : '' }}">
                            <td>
                                <strong class="text-primary">{{ $t->ticket_id }}</strong>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $t->subject ?: $t->title }}</div>
                                <div class="text-muted text-truncate" style="max-width:320px; font-size:11.5px;">{{ $t->description }}</div>
                            </td>
                            <td>
                                {{ $t->project->project_name ?? ($t->project_name ?: '-') }}
                            </td>
                            <td>
                                <span class="badge {{ $prioBadge }}">{{ ucfirst($t->priority ?: 'Normal') }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $t->status)) }}</span>
                            </td>
                            <td>
                                {{ $t->created_at ? $t->created_at->format('d M Y, h:i A') : '-' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('ticket.show', $t->id) }}" class="btn btn-sm btn-primary py-0 px-2" title="Open ticket to view and reply">
                                    <i class="ri-eye-line me-1"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="ri-checkbox-circle-line fs-2 text-success d-block mb-1 opacity-50"></i>
                                No support tickets logged for this client.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ================= MODAL: UPLOAD DOCUMENT IN SHOW PROFILE ================= --}}
<div class="modal fade" id="uploadDocModalShow" tabindex="-1" aria-labelledby="uploadDocModalShowLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header bg-primary text-white" style="border-top-left-radius:16px; border-top-right-radius:16px;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0" id="uploadDocModalShowLabel">
                        <i class="ri-upload-cloud-2-line me-2"></i> Upload Document
                    </h5>
                    <small class="text-white-50">Upload for: <strong class="text-white">{{ $client->name }}</strong></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('clients.documents.store', $client->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Document Title <span class="text-danger">*</span></label>
                        <input type="text" name="document_title" class="form-control" placeholder="e.g. Employee ID Proof, Service Agreement, GST..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Document Type / Category <span class="text-danger">*</span></label>
                        <select name="document_type" class="form-select" required>
                            <option value="employee_doc" selected>👤 Employee / Staff Document</option>
                            <option value="agreement">📄 Service Agreement</option>
                            <option value="contract">📜 Contract / SOW</option>
                            <option value="kyc">🪪 KYC / ID Proof</option>
                            <option value="gst">🏢 GST / Company Registration</option>
                            <option value="proposal">💼 Proposal / Quotation</option>
                            <option value="general">📁 General Attachment</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Select File <span class="text-danger">*</span></label>
                        <input type="file" name="document" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip" required>
                        <div class="form-text" style="font-size:11px;">Supported: PDF, Word, Excel, JPG, PNG, Zip (up to 25MB).</div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-dark">Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Brief notes or description about this document..."></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-3" style="border-bottom-left-radius:16px; border-bottom-right-radius:16px;">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm">
                        <i class="ri-check-line me-1"></i> Upload Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: PREVIEW DOCUMENT PHOTO / FILE ================= --}}
<div class="modal fade" id="modalPreviewDoc" tabindex="-1" aria-labelledby="modalPreviewDocLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4" style="border-top-left-radius:16px; border-top-right-radius:16px;">
                <div class="d-flex align-items-center gap-3 text-truncate">
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center shadow-sm me-3" style="width:40px; height:40px; flex-shrink:0;">
                        <i class="ri-image-line fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0 text-truncate" id="modalPreviewDocTitle">Document Photo Preview</h6>
                        <small class="text-muted" style="font-size:11px;">Document Preview</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center" style="min-height:350px; background-color:#f8fafc; display:flex; align-items:center; justify-content:center;">
                <div id="modalPreviewContent" class="w-100 d-flex flex-column align-items-center justify-content-center">
                    <!-- Dynamic preview loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

{{-- WhatsApp Forward Modal (Exact WhatsApp Design) --}}
@include('chat.partials.whatsapp_forward_modal')

@else

{{-- ❌ NO PERMISSION --}}
<div class="container-fluid">
    <div class="alert alert-danger text-center mt-5">
        You do not have permission to view this client.
    </div>
</div>

@endif

@endsection

@section('script')
<script>
// DOCUMENT PREVIEW HANDLER (PHOTO / PDF / FILE)
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-preview-doc');
    if (!btn) return;

    const title = btn.getAttribute('data-title') || 'Document Preview';
    const url = btn.getAttribute('data-url');
    let ext = (btn.getAttribute('data-ext') || '').toLowerCase().replace('.', '');
    if (!ext && url) {
        ext = url.split('.').pop().split(/[#?]/)[0].toLowerCase();
    }

    const titleEl = document.getElementById('modalPreviewDocTitle');
    const container = document.getElementById('modalPreviewContent');

    if (titleEl) titleEl.textContent = title;

    const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'];

    if (container) {
        if (imageExts.includes(ext)) {
            container.innerHTML = `
                <div class="text-center w-100 p-2">
                    <img src="${url}" alt="${title}" class="img-fluid rounded-3 shadow-sm bg-white p-1" style="max-height:75vh; max-width:100%; object-fit:contain; border:1px solid #e2e8f0;">
                    <div class="mt-2 text-dark fw-bold small">${title}</div>
                </div>
            `;
        } else if (ext === 'pdf') {
            container.innerHTML = `
                <iframe src="${url}" style="width:100%; height:75vh; border:none; border-radius:12px;" class="shadow-sm bg-white"></iframe>
            `;
        } else {
            container.innerHTML = `
                <div class="py-5 text-center bg-white rounded-3 p-4 shadow-sm border w-100" style="max-width:500px;">
                    <div class="mb-3 text-secondary" style="font-size:3.5rem;">
                        <i class="ri-file-text-line"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">${title}</h6>
                    <p class="text-muted small mb-3">Direct inline preview is not supported for <code>.${ext || 'this'}</code> format. You can download or open it in a new tab.</p>
                    <a href="${url}" target="_blank" download class="btn btn-primary px-4 shadow-sm">
                        <i class="ri-download-2-line me-1"></i> Open / Download File
                    </a>
                </div>
            `;
        }
    }

    const modalEl = document.getElementById('modalPreviewDoc');
    if (modalEl) {
        modalEl.setAttribute('data-current-id', btn.getAttribute('data-id') || '');
        modalEl.setAttribute('data-current-title', title);
        modalEl.setAttribute('data-current-type', btn.getAttribute('data-type') || 'Document');
        modalEl.setAttribute('data-current-client-name', btn.getAttribute('data-client-name') || '');
        modalEl.setAttribute('data-current-client-mobile', btn.getAttribute('data-client-mobile') || '');
        modalEl.setAttribute('data-current-file-name', btn.getAttribute('data-file-name') || '');
        modalEl.setAttribute('data-current-file-size', btn.getAttribute('data-file-size') || '');
        modalEl.setAttribute('data-current-url', url);

        const previewModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        previewModal.show();
    }
});

// ==========================================
// 💬 CHAT MODULE SHARE (EXACT WHATSAPP FORWARD MODAL)
// ==========================================
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-share-chat');
    if (!btn) return;
    e.preventDefault();
    openWhatsAppForwardModal({
        id: btn.getAttribute('data-id'),
        title: btn.getAttribute('data-title') || 'Document',
        type: btn.getAttribute('data-type') || 'Document',
        clientName: btn.getAttribute('data-client-name') || '',
        fileName: btn.getAttribute('data-file-name') || '',
        fileSize: btn.getAttribute('data-file-size') || '',
        url: btn.getAttribute('data-url') || '',
        ext: btn.getAttribute('data-ext') || ''
    });
});

// DOCUMENT DELETE HANDLER
document.querySelectorAll('.btn-show-delete-doc').forEach(btn => {
    btn.addEventListener('click', function() {
        const docId = this.getAttribute('data-id');
        if (!confirm('Are you sure you want to delete this document?')) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        fetch(`/clients/documents/${docId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`show-doc-row-${docId}`);
                if (row) row.remove();
            } else {
                alert(data.message || 'Failed to delete document.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred while deleting the document.');
        });
    });
});
</script>
@endsection
