<style>
    /* Premium Cards */
    .premium-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 1.5rem;
        background: #fff;
    }
    .premium-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .premium-header {
        background: linear-gradient(135deg, #fcfcfc 0%, #f4f5f7 100%);
        border-bottom: 1px solid #eef0f2;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px 22px;
    }
    .section-title {
        font-weight: 700;
        font-size: 16px;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 0;
    }
    .section-title i {
        color: #e7211c;
        font-size: 18px;
    }
    
    /* Info Pills / Data Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    .info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .info-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 15px;
        font-weight: 600;
        color: #0f172a;
    }
    
    /* Custom Tables */
    .premium-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .premium-table thead {
        background: #f1f5f9;
    }
    .premium-table th {
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        padding: 14px 15px;
        border-bottom: 1px solid #e2e8f0;
    }
    .premium-table td {
        padding: 14px 15px;
        color: #334155;
        font-weight: 500;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .premium-table tbody tr:last-child td {
        border-bottom: none;
    }
    .premium-table tbody tr:hover td {
        background: #f8fafc;
    }

    /* Badges */
    .badge-soft-success { background: #dcfce7 !important; color: #166534 !important; border: 1px solid #bbf7d0; font-weight: 600; padding: 6px 10px; }
    .badge-soft-danger { background: #fee2e2 !important; color: #991b1b !important; border: 1px solid #fecaca; font-weight: 600; padding: 6px 10px; }
    .badge-soft-warning { background: #fef3c7 !important; color: #92400e !important; border: 1px solid #fde68a; font-weight: 600; padding: 6px 10px; }
    .badge-soft-info { background: #dbeafe !important; color: #1e40af !important; border: 1px solid #bfdbfe; font-weight: 600; padding: 6px 10px; }
    .badge-soft-secondary { background: #f1f5f9 !important; color: #475569 !important; border: 1px solid #e2e8f0; font-weight: 600; padding: 6px 10px; }

    /* Timeline Enhancement */
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        width: 2px;
        height: 100%;
        background: #e2e8f0;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 25px;
    }
    .timeline-dot {
        position: absolute;
        left: -26px;
        top: 5px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #cbd5e1;
    }
    .timeline-content {
        background: #f8fafc;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease;
    }
    .timeline-content:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .action-type {
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
    }
    .user-name {
        color: #64748b;
        font-weight: 500;
    }
    .timeline-time {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
    }
    .remark {
        font-size: 13px;
        color: #475569;
        background: #fff;
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        margin-top: 10px;
    }
    
    /* Bag Wrapper */
    .bag-wrapper {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .bag-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }

    /* Print styles: hide sidebar, header, footer */
    @media print {
        .left-sidebar,
        aside,
        .topbar,
        header,
        .footer,
        footer,
        .navbar,
        .page-breadcrumb,
        .breadcrumb,
        .btn,
        button {
            display: none !important;
            visibility: hidden !important;
        }

        #main-wrapper,
        #main-wrapper .page-wrapper,
        .page-wrapper {
            margin: 0 !important;
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            left: 0 !important;
        }
    }
</style>

<body>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">

<x-header />
<x-sidebar />

<div class="page-wrapper">
<div class="container-fluid">

<!-- HEADER -->
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Completed Patient Details</h4>
        <a href="{{ route('completed.patientIndex', ['company' => $company ?? '']) }}" class="btn btn-sm btn-primary">← Back</a>
    </div>
</div>

<!-- ================= PATIENT BASIC DETAILS ================= -->
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="user"></i> Patient Information</h5>
    </div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-box">
                <span class="info-label">Patient Unique No</span>
                <span class="info-value">{{ $patient->unique_no }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Full Name</span>
                <span class="info-value">{{ $patient->prefix }} {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->surname }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Gender / Age</span>
                <span class="info-value">{{ ucfirst($patient->gender) }} / {{ $patient->age }} {{ $patient->age_unit }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Mobile</span>
                <span class="info-value">{{ $patient->mobile_number }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Mother Name</span>
                <span class="info-value">{{ $patient->mother_name ?? '-' }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Hospital</span>
                <span class="info-value">{{ $patient->hospital }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Request Type</span>
                <span class="info-value">{{ $patient->request_type }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Transfusion Indication</span>
                <span class="info-value">{{ $patient->transfusion_indication }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Payment Mode</span>
                <span class="info-value">{{ $patient->payment_mode }}</span>
            </div>
        </div>
    </div>
</div>

<!-- ================= REQUESTED COMPONENTS ================= -->
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="layers"></i> Requested Components</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Quantity</th>
                        <th>Testing</th>
                        <th>Component Amount</th>
                        <th>Testing Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patient->components as $component)
                    <tr>
                        <td><strong>{{ $component->component }}</strong></td>
                        <td>{{ $component->quantity }}</td>
                        <td>{{ $component->testing }}</td>
                        <td>₹ {{ number_format($component->component_price,2) }}</td>
                        <td>₹ {{ number_format($component->testing_price,2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= PATIENT JOURNEYS ================= -->
@foreach($patient->journeys as $journey)
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="activity"></i> Patient Journey</h5>
    </div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-box text-center align-items-center">
                <span class="info-label">Blood Group</span>
                <span class="info-value text-danger" style="font-size: 18px;">{{ $journey->blood_group }}</span>
            </div>
            <div class="info-box text-center align-items-center">
                <span class="info-label">Method</span>
                <span class="info-value">{{ $journey->method }}</span>
            </div>
            <div class="info-box text-center align-items-center">
                <span class="info-label">Status</span>
                <span class="info-value"><span class="badge badge-soft-success">{{ strtoupper($journey->status) }}</span></span>
            </div>
            <div class="info-box text-center align-items-center">
                <span class="info-label">Cross Match Method</span>
                <span class="info-value">Yes</span>
            </div>
            <div class="info-box text-center align-items-center">
                <span class="info-label">Compatibility</span>
                <span class="info-value">Yes</span>
            </div>
            <div class="info-box text-center align-items-center">
                <span class="info-label">Validated</span>
                <span class="info-value">{{ $journey->validation_date }} {{ $journey->validation_time }}</span>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- ================= STATUS SUMMARY ================= -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <span class="badge badge-soft-success" style="font-size: 14px;">Issued: {{ $statusSummary['issued'] }}</span>
    <span class="badge badge-soft-warning" style="font-size: 14px;">Returned: {{ $statusSummary['returned'] }}</span>
    <span class="badge badge-soft-danger" style="font-size: 14px;">Cancelled: {{ $statusSummary['cancelled'] }}</span>
    <span class="badge badge-soft-secondary" style="font-size: 14px;">Pre-Cancelled: {{ $statusSummary['pre_cancelled'] }}</span>
</div>

<!-- ================= FINAL BLOOD ISSUE TABLE ================= -->
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="droplet"></i> Blood Issue Details</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Bag</th>
                        <th>Component</th>
                        <th>Volume</th>
                        <th>Status</th>
                        <th>Issue No</th>
                        <th>Issued At</th>
                        <th>Return</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $shownBags = []; @endphp

                    {{-- 1. REAL ALLOCATIONS --}}
                    @foreach($allAllocations as $i => $alloc)
                        @php $shownBags[] = $alloc->bagbarcode; @endphp
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td><span class="badge badge-soft-secondary">{{ $alloc->bagbarcode }}</span></td>
                            <td><strong>{{ $alloc->component ?? $alloc->component_name }}</strong></td>
                            <td>{{ $alloc->volume }} ml</td>
                            <td>
                                @php $s = strtolower($alloc->allocation_status); @endphp
                                @if($s=='issued') <span class="badge badge-soft-success">Issued</span>
                                @elseif($s=='returned') <span class="badge badge-soft-warning">Returned</span>
                                @elseif($s=='cancelled') <span class="badge badge-soft-danger">Cancelled</span>
                                @else <span class="badge badge-soft-info">{{ ucfirst($s) }}</span>
                                @endif
                            </td>
                            <td>{{ optional($patient->journeys->first())->report_unique_issue_no ?? '-' }}</td>
                            <td>{{ $alloc->bag_issue_at ? \Carbon\Carbon::parse($alloc->bag_issue_at)->format('d M Y h:i A') : '-' }}</td>
                            <td>{{ $alloc->return_date_time ? \Carbon\Carbon::parse($alloc->return_date_time)->format('d M Y h:i A') : '-' }}</td>
                            <td>
                                @if($s=='issued')
                                    <div class="d-flex flex-column gap-1">
                                        <a href="{{ route('patientIndex.showstiker1', ['company' => $company, 'id' => $alloc->patient_journey_id, 'issue' => (string) $alloc->bag_issue_no_unique]) }}" class="btn btn-success btn-sm" target="_blank">Issue Label</a>
                                        <a href="{{ route('patientIndex.showstiker2', ['company' => $company, 'id' => $alloc->patient_journey_id, 'issue' => (string) $alloc->bag_issue_no_unique]) }}" class="btn btn-warning btn-sm" target="_blank">CM Label</a>
                                        <a href="{{ route('patientIndex.isssue-report', ['company' => $company, 'id' => $alloc->patient_journey_id, 'issue' => (string) $alloc->bag_issue_no_unique]) }}" class="btn btn-primary btn-sm" target="_blank">Issue Report</a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    {{-- 2. TIMELINE FALLBACK (FIX) --}}
                    @foreach($timelineByBag as $bag => $events)
                        @if(!in_array($bag, $shownBags))
                            @php
                            $last = collect($events)->last();
                            $status = strtolower($last->new_status);
                            @endphp
                            <tr style="background: #fffbeb;">
                                <td>-</td>
                                <td><span class="badge badge-soft-secondary">{{ $bag }}</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td>
                                    @if($status == 'issued') <span class="badge badge-soft-success">Issued</span>
                                    @elseif($status == 'returned') <span class="badge badge-soft-warning">Returned</span>
                                    @elseif($status == 'cancelled') <span class="badge badge-soft-danger">Cancelled</span>
                                    @else <span class="badge badge-soft-info">{{ ucfirst($status) }}</span>
                                    @endif
                                </td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        @endif
                    @endforeach

                    {{-- 3. PRE-CANCEL --}}
                    @foreach($patient->components as $comp)
                        @if($comp->p_component_status == 'cancelled')
                            <tr style="background: #fef2f2;">
                                <td>-</td>
                                <td>-</td>
                                <td><strong>{{ $comp->component }}</strong></td>
                                <td>-</td>
                                <td><span class="badge badge-soft-danger">Cancelled Before Allocation</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= BAG TIMELINE ================= -->
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="clock"></i> Bag Timeline</h5>
    </div>
    <div class="card-body">
        @foreach($timelineByBag as $bag => $events)
            <div class="bag-wrapper">
                <div class="bag-title">🩸 Bag: {{ $bag }}</div>
                <div class="timeline">
                    @foreach($events as $t)
                        @php
                            $status = strtolower($t->new_status);
                            
                            // Default fallback color (slate)
                            $color = '#94a3b8';
                            
                            // Map statuses to distinct colors
                            if(str_contains($status, 'allocate')) {
                                $color = '#3b82f6'; // Blue
                            } elseif(str_contains($status, 'crossmatch')) {
                                $color = '#8b5cf6'; // Purple
                            } elseif(str_contains($status, 'validat')) {
                                $color = '#06b6d4'; // Cyan
                            } elseif($status == 'issued') {
                                $color = '#10b981'; // Emerald Green
                            } elseif($status == 'returned') {
                                $color = '#f59e0b'; // Amber
                            } elseif($status == 'cancelled' || $status == 'discarded') {
                                $color = '#ef4444'; // Red
                            } elseif($status == 'pending') {
                                $color = '#64748b'; // Slate Dark
                            }
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background: {{ $color }}"></div>
                            <div class="timeline-content" style="border-left: 4px solid {{ $color }};">
                                <div class="d-flex justify-content-between flex-wrap">
                                    <div>
                                        <strong class="action-type">{{ strtoupper($t->action_type) }}</strong><br>
                                        <small class="user-name">👤 {{ $t->action_user_name ?? 'System' }}</small><br>
                                        <span class="badge badge-status text-white mt-1" style="background: {{ $color }}; padding: 4px 8px; border-radius: 4px;">{{ ucfirst($t->new_status) }}</span>
                                        <span class="text-muted small ml-2">({{ $t->old_status }} → {{ $t->new_status }})</span>
                                    </div>
                                    <div class="timeline-time">
                                        {{ \Carbon\Carbon::parse($t->action_at)->format('d M Y h:i A') }}
                                    </div>
                                </div>
                                @if($t->remark)
                                    <div class="remark mt-2">💬 {{ $t->remark }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

</div>
</div>

<x-footer />
</div>
</body>
