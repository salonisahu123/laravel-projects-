@extends('admin.employee.profile.layout')

@section('profile_title', 'Summary')
@section('profile_description', "Summary of employee's record (read-only mode).")

@section('page_css')
<style>
    /* Summary Cards & Columns */
    .summary-left-card,
    .summary-right-card {
        background: #ffffff;
        border: 1px solid #e8ecf1;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.02);
        height: 100%;
    }

    /* Avatar & Profile Meta */
    .summary-avatar {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background-color: #bde7f4;
        color: #0e3d50;
        font-size: 30px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        letter-spacing: 0.5px;
    }

    .summary-avatar img {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        object-fit: cover;
    }

    .summary-emp-name {
        font-size: 19px;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 2px;
    }

    .summary-emp-code {
        font-size: 13.5px;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 8px;
    }

    .summary-meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 500;
        color: #334155;
        margin-bottom: 5px;
    }

    .summary-meta-item i {
        font-size: 15px;
    }

    /* Section Divider with centered text */
    .summary-section-divider {
        position: relative;
        text-align: center;
        margin: 22px 0 18px 0;
    }

    .summary-section-divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #eef2f6;
        z-index: 1;
    }

    .summary-section-divider span {
        position: relative;
        background: #ffffff;
        padding: 0 16px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        z-index: 2;
    }

    /* Contact Row */
    .summary-contact-grid {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 4px 6px;
    }

    .summary-contact-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
    }

    .summary-contact-item .contact-icon {
        font-size: 15px;
        color: #64748b;
    }

    .summary-contact-email {
        color: #0284c7;
        font-weight: 500;
    }

    .summary-contact-phone {
        color: #d93850;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .btn-copy-mini {
        background: none;
        border: none;
        padding: 0;
        color: #94a3b8;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: color 0.15s;
    }

    .btn-copy-mini:hover {
        color: #d93850;
    }

    /* Manager Boxes */
    .manager-section-label {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .manager-box-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        transition: all 0.15s ease;
    }

    .manager-box-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .manager-box-card.box-undefined {
        background: #f8fafc;
    }

    .manager-avatar-mini {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #bde7f4;
        color: #0e3d50;
        font-size: 12.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .manager-avatar-undefined {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #94a3b8;
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .manager-name-link {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .manager-name-link i {
        color: #d93850;
        font-size: 13px;
    }

    .manager-name-link:hover {
        color: #d93850;
    }

    .manager-code-subtitle {
        font-size: 12px;
        font-weight: 500;
        color: #64748b;
    }

    /* Right Column Sections */
    .summary-group-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .summary-group-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        white-space: nowrap;
        margin-bottom: 0;
    }

    .summary-group-line {
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .summary-field-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 4px;
    }

    .summary-field-value {
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .summary-field-value.val-muted {
        color: #334155;
        font-weight: 500;
    }

    .reportee-item-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 8px;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .reportee-item-card:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }

    /* Beautiful ID Card Styles */
    .id-card-wrapper {
        width: 250px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        position: relative;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
        text-align: center;
        border: 1px solid #e2e8f0;
    }

    .id-card-hole {
        width: 50px;
        height: 8px;
        background: #f1f5f9;
        border-radius: 10px;
        margin: 12px auto 0 auto;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        border: 1px solid #cbd5e1;
    }

    .id-card-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: #ffffff;
        padding: 30px 10px 45px 10px;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
    }

    .id-card-header .company-name {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.5px;
        color: #f8fafc;
        text-transform: uppercase;
    }

    .id-card-photo-container {
        position: relative;
        margin-top: -40px;
        display: flex;
        justify-content: center;
    }

    .id-card-photo {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        background: #ffffff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .id-card-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .id-card-photo .fallback-initials {
        width: 100%;
        height: 100%;
        background-color: #e0f2fe;
        color: #0284c7;
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .id-card-body {
        padding: 15px 20px 5px 20px;
    }

    .emp-name {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 2px 0;
        letter-spacing: -0.3px;
    }

    .emp-designation {
        font-size: 12px;
        font-weight: 600;
        color: #ef4444;
        margin: 0 0 12px 0;
    }

    .emp-meta {
        background: #f8fafc;
        border-radius: 6px;
        padding: 8px 10px;
        margin-bottom: 10px;
    }

    .meta-row {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .meta-row:last-child {
        margin-bottom: 0;
    }

    .meta-label {
        color: #64748b;
        font-weight: 600;
    }

    .meta-value {
        color: #1e293b;
        font-weight: 700;
    }

    .id-card-footer {
        padding: 10px 20px 20px 20px;
    }

    .qr-box {
        display: inline-block;
        padding: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 6px;
    }

    .qr-box img {
        width: 80px;
        height: 80px;
        display: block;
    }

    .qr-hint {
        font-size: 10px;
        color: #94a3b8;
        font-weight: 500;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .id-card-bottom-edge {
        height: 6px;
        width: 100%;
        background: linear-gradient(90deg, #1e293b 0%, #3b82f6 100%);
        position: absolute;
        bottom: 0;
    }

    /* Print specific styles */
    @media print {
        body * {
            visibility: hidden;
        }
        #employee-id-card, #employee-id-card * {
            visibility: visible;
        }
        #employee-id-card {
            position: absolute;
            left: 0;
            top: 0;
            margin: 0;
            box-shadow: none !important;
            border: 1px solid #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endsection

@section('raw_profile_content')
@php
    $currentWork = $employee->workProfiles->where('is_current', true)->first();
    $designationName = $currentWork && $currentWork->designation ? $currentWork->designation->name : ($employee->designation ?? 'Not Assigned');
    $departmentName = $currentWork && $currentWork->department ? $currentWork->department->name : ($employee->department ?? 'Not Assigned');
    $locationName = $currentWork && $currentWork->location ? $currentWork->location->name : 'Not Assigned';

    $repManager = $currentWork && $currentWork->reportingManager ? $currentWork->reportingManager : null;
    $genManager = $currentWork && $currentWork->generalManager ? $currentWork->generalManager : null;
    $hrManager = $currentWork && $currentWork->hrManager ? $currentWork->hrManager : null;
    $indirectManager = $currentWork && $currentWork->indirectManager ? $currentWork->indirectManager : null;

    $joiningDateFormatted = $employee->joining_date 
        ? $employee->joining_date->format('d-M-Y') 
        : ($employee->profile?->joining_date ? \Carbon\Carbon::parse($employee->profile->joining_date)->format('d-M-Y') : 'Not Assigned');

    $confDateFormatted = $employee->confirmation_date 
        ? $employee->confirmation_date->format('d-M-Y') 
        : ($employee->profile?->confirmation_date ? \Carbon\Carbon::parse($employee->profile->confirmation_date)->format('d-M-Y') : 'Not Assigned');

    $dobFormatted = $employee->dob 
        ? $employee->dob->format('d-M-Y') 
        : ($employee->profile?->dob ? \Carbon\Carbon::parse($employee->profile->dob)->format('d-M-Y') : 'Not Assigned');

    $officialEmail = $employee->profile?->official_email ?? $employee->email ?? 'Not added';
    $phoneDisplay = $employee->profile?->office_phone ?? $employee->phone ?? 'Not added';
@endphp

<div class="row g-4 align-items-stretch">
    <!-- Left Column: Employee Profile Card -->
    <div class="col-lg-7 col-md-12">
        <div class="summary-left-card">
            <!-- Header Section with Avatar -->
            <div class="d-flex align-items-center gap-4 mb-4">
                <div class="summary-avatar">
                    @if($employee->profile && $employee->profile->profile_photo)
                        <img src="{{ asset('storage/' . $employee->profile->profile_photo) }}" alt="{{ $employee->first_name }}">
                    @else
                        {{ strtoupper(substr($employee->first_name ?? 'E', 0, 1) . substr($employee->last_name ?? 'M', 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h5 class="summary-emp-name">{{ $employee->first_name }} {{ $employee->last_name }}</h5>
                    <div class="summary-emp-code">{{ $employee->employee_code ?? 'Not Assigned' }}</div>
                    
                    <div class="summary-meta-item">
                        <i class="ri-contacts-book-2-line" style="color: #0d9488;"></i>
                        <span>{{ $designationName }}</span>
                    </div>
                    <div class="summary-meta-item">
                        <i class="ri-building-line" style="color: #7c3aed;"></i>
                        <span>{{ $departmentName }}</span>
                    </div>
                    <div class="summary-meta-item">
                        <i class="ri-map-pin-user-line" style="color: #e11d48;"></i>
                        <span>{{ $locationName }}</span>
                    </div>
                </div>
            </div>

            <!-- Divider: Contact Info -->
            <div class="summary-section-divider">
                <span>Contact Info</span>
            </div>

            <!-- Contact Info Grid -->
            <div class="summary-contact-grid mb-3">
                <div class="summary-contact-item">
                    <span class="contact-icon fw-bold">@</span>
                    <span class="{{ $officialEmail !== 'Not added' ? 'summary-contact-email' : 'text-muted' }}">{{ $officialEmail }}</span>
                    @if($officialEmail !== 'Not added')
                        <button class="btn-copy-mini" title="Copy Email" onclick="copyToClipboard('{{ $officialEmail }}', this)">
                            <i class="ri-file-copy-line"></i>
                        </button>
                    @endif
                </div>
                <div class="summary-contact-item">
                    <i class="ri-smartphone-line contact-icon"></i>
                    <span class="summary-contact-phone">{{ $phoneDisplay }}</span>
                    @if($phoneDisplay !== 'Not added')
                        <button class="btn-copy-mini" title="Copy Phone" onclick="copyToClipboard('{{ $phoneDisplay }}', this)">
                            <i class="ri-file-copy-line"></i>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Divider: Managers -->
            <div class="summary-section-divider">
                <span>Managers</span>
            </div>

            <!-- Managers List -->
            <!-- 1. Reporting Manager -->
            <div class="mb-3">
                <div class="manager-section-label">Reporting Manager</div>
                @if($repManager)
                    @php
                        $repInitials = strtoupper(substr($repManager->first_name ?? 'N', 0, 1) . substr($repManager->last_name ?? 'B', 0, 1));
                    @endphp
                    <div class="manager-box-card">
                        <div class="manager-avatar-mini">{{ $repInitials }}</div>
                        <div>
                            <div>
                                <a href="{{ route('employee.profile.summary', ['id' => $repManager->id]) }}" class="manager-name-link">
                                    {{ strtoupper($repManager->first_name . ' ' . $repManager->last_name) }}
                                    <i class="ri-external-link-line"></i>
                                </a>
                            </div>
                            <div class="manager-code-subtitle">{{ $repManager->employee_code ?? 'Not Assigned' }}</div>
                        </div>
                    </div>
                @else
                    <div class="manager-box-card box-undefined">
                        <div class="manager-avatar-undefined">?</div>
                        <div>
                            <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 2. General Manager -->
            <div class="mb-3">
                <div class="manager-section-label">General Manager</div>
                @if($genManager)
                    @php
                        $genInitials = strtoupper(substr($genManager->first_name ?? 'N', 0, 1) . substr($genManager->last_name ?? 'B', 0, 1));
                    @endphp
                    <div class="manager-box-card">
                        <div class="manager-avatar-mini">{{ $genInitials }}</div>
                        <div>
                            <div>
                                <a href="{{ route('employee.profile.summary', ['id' => $genManager->id]) }}" class="manager-name-link">
                                    {{ strtoupper($genManager->first_name . ' ' . $genManager->last_name) }}
                                    <i class="ri-external-link-line"></i>
                                </a>
                            </div>
                            <div class="manager-code-subtitle">{{ $genManager->employee_code ?? 'Not Assigned' }}</div>
                        </div>
                    </div>
                @else
                    <div class="manager-box-card box-undefined">
                        <div class="manager-avatar-undefined">?</div>
                        <div>
                            <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 3. HR Manager -->
            <div class="mb-3">
                <div class="manager-section-label">HR Manager</div>
                @if($hrManager)
                    @php
                        $hrInitials = strtoupper(substr($hrManager->first_name ?? 'N', 0, 1) . substr($hrManager->last_name ?? 'B', 0, 1));
                    @endphp
                    <div class="manager-box-card">
                        <div class="manager-avatar-mini">{{ $hrInitials }}</div>
                        <div>
                            <div>
                                <a href="{{ route('employee.profile.summary', ['id' => $hrManager->id]) }}" class="manager-name-link">
                                    {{ strtoupper($hrManager->first_name . ' ' . $hrManager->last_name) }}
                                    <i class="ri-external-link-line"></i>
                                </a>
                            </div>
                            <div class="manager-code-subtitle">{{ $hrManager->employee_code ?? 'Not Assigned' }}</div>
                        </div>
                    </div>
                @else
                    <div class="manager-box-card box-undefined">
                        <div class="manager-avatar-undefined">?</div>
                        <div>
                            <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 4. Indirect Manager -->
            <div>
                <div class="manager-section-label">Indirect Manager</div>
                @if($indirectManager)
                    @php
                        $indInitials = strtoupper(substr($indirectManager->first_name ?? 'I', 0, 1) . substr($indirectManager->last_name ?? 'M', 0, 1));
                    @endphp
                    <div class="manager-box-card">
                        <div class="manager-avatar-mini">{{ $indInitials }}</div>
                        <div>
                            <div>
                                <a href="{{ route('employee.profile.summary', ['id' => $indirectManager->id]) }}" class="manager-name-link">
                                    {{ strtoupper($indirectManager->first_name . ' ' . $indirectManager->last_name) }}
                                    <i class="ri-external-link-line"></i>
                                </a>
                            </div>
                            <div class="manager-code-subtitle">{{ $indirectManager->employee_code }}</div>
                        </div>
                    </div>
                @else
                    <div class="manager-box-card box-undefined">
                        <div class="manager-avatar-undefined">?</div>
                        <div>
                            <div class="text-muted fw-semibold" style="font-size: 13.5px;">Not Assigned</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Direct Reports, HR Record, Contact Details in White Card -->
    <div class="col-lg-5 col-md-12">
        <div class="summary-right-card">
            <!-- 1. Direct Reports -->
            <div class="mb-5">
                <div class="summary-group-header">
                    <h6 class="summary-group-title">Direct Reports</h6>
                    <div class="summary-group-line"></div>
                </div>
                @if(isset($directReports) && $directReports->count() > 0)
                    @foreach($directReports as $report)
                        @if($report->employee)
                            <a href="{{ route('employee.profile.summary', ['id' => $report->employee->id]) }}" class="reportee-item-card">
                                <div class="manager-avatar-mini" style="width: 32px; height: 32px; font-size: 11px;">
                                    {{ strtoupper(substr($report->employee->first_name, 0, 1) . substr($report->employee->last_name ?? '', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 13px;">{{ $report->employee->first_name }} {{ $report->employee->last_name }}</div>
                                    <div class="text-muted" style="font-size: 11.5px;">{{ $report->designation ? $report->designation->name : ($report->employee->employee_code ?? '') }}</div>
                                </div>
                            </a>
                        @endif
                    @endforeach
                @else
                    <div class="text-muted fst-italic py-1" style="font-size: 13.5px; color: #64748b;">No direct reports found</div>
                @endif
            </div>

            <!-- 2. HR Record -->
            <div class="mb-5">
                <div class="summary-group-header">
                    <h6 class="summary-group-title">HR Record</h6>
                    <div class="summary-group-line"></div>
                </div>
                <div class="row g-4">
                    <div class="col-6">
                        <div class="summary-field-label">Date of Joining</div>
                        <div class="summary-field-value">
                            <i class="ri-calendar-event-line" style="color: #8b5cf6; font-size: 16px;"></i>
                            <span>{{ $joiningDateFormatted }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-field-label">Date of Conf.</div>
                        <div class="summary-field-value d-flex align-items-center flex-wrap gap-1">
                            <i class="ri-calendar-check-line" style="color: #10b981; font-size: 16px;"></i>
                            <span>{{ $confDateFormatted }}</span>
                            @if($employee->is_confirmed)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 ms-1" style="font-size: 11px; font-weight: 600; border-radius: 4px;">
                                    <i class="ri-checkbox-circle-fill align-middle me-1"></i> Confirmed
                                </span>
                            @else
                                @php
                                    $isOverdue = false;
                                    if ($employee->confirmation_date && \Carbon\Carbon::parse($employee->confirmation_date)->isPast()) {
                                        $isOverdue = true;
                                    }
                                @endphp
                                @if($isOverdue)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 ms-1" style="font-size: 11px; font-weight: 600; border-radius: 4px;">
                                        <i class="ri-alert-fill align-middle me-1"></i> Probation Overdue
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 ms-1" style="font-size: 11px; font-weight: 600; border-radius: 4px;">
                                        <i class="ri-time-line align-middle me-1"></i> On Probation
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-field-label">Date of Birth</div>
                        <div class="summary-field-value">
                            <span>{{ $dobFormatted }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-field-label">Notice Period</div>
                        <div class="summary-field-value">
                            <span>{{ $employee->profile?->notice_period ?? 0 }} day(s)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Contact Details -->
            <div>
                <div class="summary-group-header">
                    <h6 class="summary-group-title">Contact Details</h6>
                    <div class="summary-group-line"></div>
                </div>
                <div class="row g-4">
                    <div class="col-6">
                        <div class="summary-field-label">Office Phone</div>
                        <div class="summary-field-value val-muted">
                            {{ $employee->profile?->office_phone ?? 'Not Added' }}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-field-label">Emergency Contact</div>
                        <div class="summary-field-value val-muted">
                            {{ $employee->profile?->emergency_contact ?? 'Not Added' }}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-field-label">Home Phone</div>
                        <div class="summary-field-value val-muted">
                            {{ $employee->profile?->personal_phone ?? 'Not Added' }}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-field-label">Personal E-Mail</div>
                        <div class="summary-field-value val-muted" style="word-break: break-all;">
                            {{ $employee->profile?->personal_email ?? 'Not Added' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Employee ID Card & QR Code -->
            <div class="mt-5">
                <div class="summary-group-header">
                    <h6 class="summary-group-title">ID Card & QR Code</h6>
                    <div class="summary-group-line"></div>
                </div>
                
                <div class="d-flex flex-column align-items-center mb-4">
                    <!-- Real ID Card Design -->
                    <div class="id-card-wrapper" id="employee-id-card">
                        <!-- Lanyard Hole -->
                        <div class="id-card-hole"></div>
                        
                        <!-- Header / Top Banner -->
                        <div class="id-card-header">
                            <h5 class="company-name text-truncate px-2">{{ $employee->business->name ?? 'SOMYA AUTOCAR' }}</h5>
                        </div>
                        
                        <!-- Profile Photo Area -->
                        <div class="id-card-photo-container">
                            <div class="id-card-photo">
                                @if($employee->profile && $employee->profile->profile_photo)
                                    <img src="{{ asset('storage/' . $employee->profile->profile_photo) }}" alt="{{ $employee->first_name }}">
                                @else
                                    <div class="fallback-initials">
                                        {{ strtoupper(substr($employee->first_name ?? 'E', 0, 1) . substr($employee->last_name ?? 'M', 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Employee Details -->
                        <div class="id-card-body">
                            <h4 class="emp-name text-truncate">{{ strtoupper($employee->first_name . ' ' . $employee->last_name) }}</h4>
                            <p class="emp-designation text-truncate">{{ $designationName }}</p>
                            
                            <div class="emp-meta">
                                <div class="meta-row">
                                    <span class="meta-label">ID No:</span>
                                    <span class="meta-value">{{ $employee->employee_code }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-label">Blood Grp:</span>
                                    <span class="meta-value">{{ $employee->profile->blood_group ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- QR Code Section -->
                        <div class="id-card-footer">
                            @php
                                $qrData = json_encode([
                                    'employee_code' => $employee->employee_code,
                                    'business_code' => $employee->business->business_code ?? 'SOMYAH'
                                ]);
                            @endphp
                            <div class="qr-box">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($qrData) }}&margin=0" alt="QR Code">
                            </div>
                            <p class="qr-hint">Scan for Attendance</p>
                        </div>
                        
                        <!-- Bottom Edge Color -->
                        <div class="id-card-bottom-edge"></div>
                    </div>

                    <div class="mt-4 text-center">
                        <button type="button" class="btn btn-primary shadow-sm px-4 rounded-pill d-inline-flex align-items-center gap-2" onclick="printIdCard()">
                            <i class="ri-printer-line"></i> Print ID Badge
                        </button>
                        <div class="mt-2 text-muted" style="font-size: 11px;">
                            <i class="ri-information-line text-info"></i> ID format designed for CR80 standard badge printers.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('page_script')
<script>
    function printIdCard() {
        var printContents = document.getElementById('employee-id-card').outerHTML;
        var originalContents = document.body.innerHTML;
        
        var printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print ID Card</title>');
        // Include the same styles for the popup window
        printWindow.document.write('<style>');
        printWindow.document.write(`
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
            body { font-family: 'Inter', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-color: #fff; }
            .id-card-wrapper { width: 250px; background: #ffffff; border-radius: 12px; position: relative; overflow: hidden; text-align: center; border: 1px solid #e2e8f0; }
            .id-card-hole { width: 50px; height: 8px; background: #fff; border-radius: 10px; margin: 12px auto 0 auto; position: absolute; top: 0; left: 50%; transform: translateX(-50%); z-index: 10; border: 1px solid #cbd5e1; }
            .id-card-header { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: #ffffff; padding: 30px 10px 45px 10px; clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%); }
            .id-card-header .company-name { font-size: 14px; font-weight: 700; margin: 0; text-transform: uppercase; }
            .id-card-photo-container { position: relative; margin-top: -40px; display: flex; justify-content: center; }
            .id-card-photo { width: 80px; height: 80px; border-radius: 50%; border: 4px solid #ffffff; background: #ffffff; overflow: hidden; display: flex; align-items: center; justify-content: center; }
            .id-card-photo img { width: 100%; height: 100%; object-fit: cover; }
            .id-card-photo .fallback-initials { width: 100%; height: 100%; background-color: #e0f2fe; color: #0284c7; font-size: 28px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
            .id-card-body { padding: 15px 20px 5px 20px; }
            .emp-name { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 2px 0; }
            .emp-designation { font-size: 12px; font-weight: 600; color: #ef4444; margin: 0 0 12px 0; }
            .emp-meta { background: #f8fafc; border-radius: 6px; padding: 8px 10px; margin-bottom: 10px; }
            .meta-row { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 4px; }
            .meta-label { color: #64748b; font-weight: 600; }
            .meta-value { color: #1e293b; font-weight: 700; }
            .id-card-footer { padding: 10px 20px 20px 20px; }
            .qr-box { display: inline-block; padding: 6px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 6px; }
            .qr-box img { width: 80px; height: 80px; display: block; }
            .qr-hint { font-size: 10px; color: #94a3b8; font-weight: 500; margin: 0; text-transform: uppercase; }
            .id-card-bottom-edge { height: 6px; width: 100%; background: linear-gradient(90deg, #1e293b 0%, #3b82f6 100%); position: absolute; bottom: 0; }
            @media print {
                @page { margin: 0; size: auto; }
                body { padding: 20px; align-items: flex-start; justify-content: flex-start; }
            }
        `);
        printWindow.document.write('</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(printContents);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Wait for images to load before printing
        printWindow.onload = function() {
            printWindow.focus();
            printWindow.print();
            setTimeout(function() {
                printWindow.close();
            }, 500);
        };
    }
</script>
@endsection
