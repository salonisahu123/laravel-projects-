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
    
    /* Vitals Box */
    .vitals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 15px;
    }
    .vital-box {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }
    .vital-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: #fee2e2;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    .vital-data {
        display: flex;
        flex-direction: column;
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
    
    /* Blood Group Testing Grid Refactor */
    .bg-test-wrapper {
        overflow-x: auto;
        padding: 5px;
    }
    .bg-test-grid {
        display: grid;
        grid-template-columns: repeat(10, minmax(90px, 1fr));
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #e2e8f0;
        min-width: 900px;
    }
    .bg-test-grid .head {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        text-align: center;
        padding: 12px 8px;
        border-right: 1px solid #e2e8f0;
        border-bottom: 2px solid #cbd5e1;
        font-size: 13px;
    }
    .bg-test-grid .head:last-child { border-right: none; }
    .bg-test-grid .cell {
        text-align: center;
        padding: 12px 8px;
        font-weight: 600;
        color: #0f172a;
        background: #fff;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .bg-test-grid .cell:last-child { border-right: none; }
    .bg-test-grid .white-cell {
        background: #f8fafc;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Badges */
    .badge-soft-success { background: #dcfce7 !important; color: #166534 !important; border: 1px solid #bbf7d0; font-weight: 600; padding: 6px 10px; }
    .badge-soft-danger { background: #fee2e2 !important; color: #991b1b !important; border: 1px solid #fecaca; font-weight: 600; padding: 6px 10px; }
    .badge-soft-secondary { background: #f1f5f9 !important; color: #475569 !important; border: 1px solid #e2e8f0; font-weight: 600; padding: 6px 10px; }
    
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

@php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

    function ttdBadgeClass($result) {
        $r = strtolower(trim($result));
        if (in_array($r, ['reactive','positive','detected','+'])) return 'badge-danger';
        if (in_array($r, ['non-reactive','negative','not detected','-'])) return 'badge-success';
        return 'badge-secondary';
    }
@endphp

<body>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
      <x-header />
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
      <x-sidebar />
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
   
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- basic table -->
                <div class="row">
                    <div class="col-12">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title"> Donor Details</h4>
                   <a href="{{route('donorSerology.CompletedDonorIndex', ['company' => $company])}}" class="btn btn-primary">Back</a>
            </div>

<!-- DONOR BASIC -->
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="user"></i> Donor Registration Details</h5>
    </div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-box">
                <span class="info-label">Unique Number</span>
                <span class="info-value">{{ $donor->unique_number }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Full Name</span>
                <span class="info-value">{{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Donor Type</span>
                <span class="info-value">{{ $donor->donor_type }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Age & Gender</span>
                <span class="info-value">{{ $donor->age }} {{ $donor->age_type }} / {{ ucfirst($donor->gender) }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">DOB</span>
                <span class="info-value">{{ $donor->dob ?? '-' }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Mobile</span>
                <span class="info-value">{{ $donor->mobile }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Profession</span>
                <span class="info-value">{{ $donor->profession ?? '-' }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Address</span>
                <span class="info-value">{{ $donor->address }}, {{ $donor->district }}, {{ $donor->state }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Blood Bank</span>
                <span class="info-value">{{ $donor->blood_bank_name }}</span>
            </div>
        </div>
    </div>
</div>

<!-- CONSENT -->
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="check-circle"></i> Consent & Counselling</h5>
    </div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-box">
                <span class="info-label">Consent for SMS/Call</span>
                <span class="info-value">{{ $donor->consent_sms }} / {{ $donor->consent_call }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Willing to Donate For</span>
                <span class="info-value">{{ $donor->donor_for }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Counselling By</span>
                <span class="info-value">{{ $donor->counselling_by }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Donor Status</span>
                <span class="info-value">
                    <span class="badge badge-soft-success">{{ $donor->donor_approve }}</span>
                </span>
            </div>
        </div>
    </div>
</div>
<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="activity"></i> Medical Examination</h5>
    </div>
    <div class="card-body">
        
        <!-- Vitals Highlight -->
        <div class="vitals-grid mb-4">
            <div class="vital-box border-danger">
                <div class="vital-icon bg-danger text-white"><i data-feather="droplet"></i></div>
                <div class="vital-data">
                    <span class="info-label text-danger">Blood Group</span>
                    <span class="info-value" style="font-size: 18px;">{{ $donor->blood_group }}</span>
                </div>
            </div>
            <div class="vital-box">
                <div class="vital-icon text-danger"><i data-feather="heart"></i></div>
                <div class="vital-data">
                    <span class="info-label">Blood Pressure</span>
                    <span class="info-value">{{ $donor->bp }}</span>
                </div>
            </div>
            <div class="vital-box">
                <div class="vital-icon text-danger"><i data-feather="activity"></i></div>
                <div class="vital-data">
                    <span class="info-label">Hemoglobin (HB)</span>
                    <span class="info-value">{{ $donor->hb }}</span>
                </div>
            </div>
            <div class="vital-box">
                <div class="vital-icon"><i class="fa fa-weight"></i></div>
                <div class="vital-data">
                    <span class="info-label">Weight</span>
                    <span class="info-value">{{ $donor->weight }} Kg</span>
                </div>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <span class="info-label">Pulse</span>
                <span class="info-value">{{ $donor->pulse }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Body Temp</span>
                <span class="info-value">{{ $donor->body_temp }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Height</span>
                <span class="info-value">{{ $donor->height ?? '-' }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Vein OK</span>
                <span class="info-value">Ok</span>
            </div>
            <div class="info-box">
                <span class="info-label">Apheresis Donor</span>
                <span class="info-value">{{ $donor->apheresis_donor }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Pre-Screening</span>
                <span class="info-value">Yes</span>
            </div>
            <div class="info-box">
                <span class="info-label">Arms Inspected</span>
                <span class="info-value">{{ $donor->arms_inspected }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Post Donation Tips</span>
                <span class="info-value">{{ $donor->post_tips }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Technician</span>
                <span class="info-value">{{ $donor->technician_name }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Medical Officer</span>
                <span class="info-value">{{ $donor->medical_officer }}</span>
            </div>
        </div>
    </div>
</div>

<div class="premium-card">
    <div class="premium-header">
        <h5 class="section-title"><i data-feather="package"></i> Donation & Bag Details</h5>
    </div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-box">
                <span class="info-label">Donation Date & Time</span>
                <span class="info-value">{{ $donor->donation_date }} {{ $donor->donation_time }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Bag Type</span>
                <span class="info-value">{{ $donor->bag_type }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Manufacturer</span>
                <span class="info-value">{{ $donor->manufacturer }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Batch No</span>
                <span class="info-value">{{ $donor->batch_number }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Segment</span>
                <span class="info-value">{{ $donor->segment }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Volume</span>
                <span class="info-value">{{ $donor->ml }}</span>
            </div>
            <div class="info-box">
                <span class="info-label">Barcode Printed</span>
                <span class="info-value">{{ $donor->print_barcode }}</span>
            </div>
        </div>
    </div>
</div>


@foreach($donor->donorJourneys as $journey)

<!-- BLOOD GROUP TESTING -->
<div class="premium-card">
    <div class="premium-header d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="section-title mb-0"><i data-feather="droplet"></i> Blood Group Testing ({{ $journey->method }})</h5>
        <div class="text-muted small">
            @if($journey->blood_group_date)
                <span class="me-3"><strong>Tested:</strong> {{ \Carbon\Carbon::parse($journey->blood_group_date)->format('d M Y') }} {{ $journey->blood_group_time ? \Carbon\Carbon::parse($journey->blood_group_time)->format('h:i A') : '' }}</span>
            @endif
            @if($journey->blood_group_validate_date)
                <span><strong>Validated:</strong> {{ \Carbon\Carbon::parse($journey->blood_group_validate_date)->format('d M Y') }} {{ $journey->blood_group_validate_time ? \Carbon\Carbon::parse($journey->blood_group_validate_time)->format('h:i A') : '' }}</span>
            @endif
        </div>
    </div>
    <div class="card-body">
        <div class="bg-test-wrapper">
            <div class="bg-test-grid">
                {{-- HEADER --}}
                <div class="head">Anti-A</div>
                <div class="head">Anti-B</div>
                <div class="head">Anti-AB</div>
                <div class="head">Anti-A1</div>
                <div class="head">Anti-H</div>
                <div class="head">Anti-D1</div>
                <div class="head">Anti-D2</div>
                <div class="head">A Cell</div>
                <div class="head">B Cell</div>
                <div class="head">O Cell</div>

                {{-- ROW 1 --}}
                <div class="cell">{{ $journey->anti_a }}</div>
                <div class="cell">{{ $journey->anti_b }}</div>
                <div class="cell">{{ $journey->anti_ab }}</div>
                <div class="cell">{{ $journey->anti_a1 }}</div>
                <div class="cell">{{ $journey->anti_h }}</div>
                <div class="cell">{{ $journey->anti_d1 }}</div>
                <div class="cell">{{ $journey->anti_d2 }}</div>
                <div class="cell">{{ $journey->a_cell }}</div>
                <div class="cell">{{ $journey->b_cell }}</div>
                <div class="cell">{{ $journey->o_cell }}</div>
            </div>

            {{-- SECOND ROW (ANTIBODY / IGG) --}}
            <div class="bg-test-grid mt-3">
                <div class="head">IGG-M1</div>
                <div class="head">IGG-M2</div>
                <div class="head">IGG-M</div>
                <div class="head">Ab-1</div>
                <div class="head">Ab-2</div>
                <div class="head">Ab-3</div>
                <div class="white-cell"></div>
                <div class="white-cell"></div>
                <div class="white-cell"></div>
                <div class="white-cell"></div>

                <div class="cell">{{ $journey->igg_m1 }}</div>
                <div class="cell">{{ $journey->igg_m2 }}</div>
                <div class="cell">{{ $journey->igg_m }}</div>
                <div class="cell">{{ $journey->antibody_1 }}</div>
                <div class="cell">{{ $journey->antibody_2 }}</div>
                <div class="cell">{{ $journey->antibody_3 }}</div>
                <div class="white-cell"></div>
                <div class="white-cell"></div>
                <div class="white-cell"></div>
                <div class="white-cell"></div>
            </div>
        </div>
    </div>
</div>

<!-- COMPONENTS -->
<div class="premium-card">
    <div class="premium-header d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="section-title mb-0"><i data-feather="layers"></i> Component Details</h5>
        @if($journey->component_processing_date)
        <div class="text-muted small">
            <span><strong>Processing Date:</strong> {{ \Carbon\Carbon::parse($journey->component_processing_date)->format('d M Y') }} {{ $journey->component_processing_time ? \Carbon\Carbon::parse($journey->component_processing_time)->format('h:i A') : '' }}</span>
        </div>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Bag Barcode</th>
                        <th>Collected On</th>
                        <th>Expiry Date</th>
                        <th>Component</th>
                        <th>Volume</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($journey->componentsData as $c)
                    <tr>
                        <td><span class="badge badge-soft-secondary">{{ $c->bagbarcode }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($c->donor->created_at)->format('d M Y, h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($c->expired_date)->format('d M Y') }}</td>
                        <td><strong>{{ $c->component }}</strong></td>
                        <td>{{ $c->mb_vol }} ml</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TTD TEST -->
@php $tests = $journey->formatted_tests; @endphp
<div class="premium-card">
    <div class="premium-header d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="section-title mb-0"><i data-feather="shield"></i> TTD Test Results</h5>
        <div class="text-muted small">
            @if($journey->ttd_processing_date)
                <span class="me-3"><strong>Tested:</strong> {{ \Carbon\Carbon::parse($journey->ttd_processing_date)->format('d M Y') }} {{ $journey->ttd_processing_time ? \Carbon\Carbon::parse($journey->ttd_processing_time)->format('h:i A') : '' }}</span>
            @endif
            @if($journey->ttd_validation_date)
                <span><strong>Validated:</strong> {{ \Carbon\Carbon::parse($journey->ttd_validation_date)->format('d M Y') }} {{ $journey->ttd_validation_time ? \Carbon\Carbon::parse($journey->ttd_validation_time)->format('h:i A') : '' }}</span>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="premium-table text-center">
                <thead>
                    <tr>
                        <th class="text-left">Bag Barcode</th>
                        <th>HIV</th>
                        <th>HCV</th>
                        <th>HBsAg</th>
                        <th>VDRL</th>
                        <th>MP</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background: #f8fafc;">
                        <td class="text-left text-muted"><strong>Method</strong></td>
                        <td class="text-muted">{{ $tests['HIV']->method ?? '-' }}</td>
                        <td class="text-muted">{{ $tests['HCV']->method ?? '-' }}</td>
                        <td class="text-muted">{{ $tests['HBSAG']->method ?? '-' }}</td>
                        <td class="text-muted">{{ $tests['VDRL']->method ?? '-' }}</td>
                        <td class="text-muted">{{ $tests['MP']->method ?? '-' }}</td>
                    </tr>
                    @foreach($journey->componentsData as $c)
                    <tr>
                        <td class="text-left"><span class="badge badge-soft-secondary">{{ $c->bagbarcode }}</span></td>
                        <td>
                            <span class="badge {{ str_replace('badge-', 'badge-soft-', ttdBadgeClass($tests['HIV']->test_result ?? '')) }}">{{ $tests['HIV']->test_result ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ str_replace('badge-', 'badge-soft-', ttdBadgeClass($tests['HCV']->test_result ?? '')) }}">{{ $tests['HCV']->test_result ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ str_replace('badge-', 'badge-soft-', ttdBadgeClass($tests['HBSAG']->test_result ?? '')) }}">{{ $tests['HBSAG']->test_result ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ str_replace('badge-', 'badge-soft-', ttdBadgeClass($tests['VDRL']->test_result ?? '')) }}">{{ $tests['VDRL']->test_result ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ str_replace('badge-', 'badge-soft-', ttdBadgeClass($tests['MP']->test_result ?? '')) }}">{{ $tests['MP']->test_result ?? '-' }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endforeach

</div>
</div>
</div> </div>
</div>
<x-footer />
</div>
</div>
</body>


