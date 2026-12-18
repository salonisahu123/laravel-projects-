<!DOCTYPE html>
<html dir="ltr" lang="en">
<head></head>
<body>

<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed"
     data-boxed-layout="full">
     
    <x-header />

    <x-sidebar />
<div class="page-wrapper">
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h3 class="page-title text-truncate text-dark font-weight-bold mb-1">Search Results</h3>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index', ['company' => $company]) }}" class="text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item text-muted active" aria-current="page">Search Unit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-5 align-self-center">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @php
        $bgMapping = [
            'A+' => 'A Rh Positive',
            'A-' => 'A Rh Negative',
            'B+' => 'B Rh Positive',
            'B-' => 'B Rh Negative',
            'O+' => 'O Rh Positive',
            'O-' => 'O Rh Negative',
            'AB+' => 'AB Rh Positive',
            'AB-' => 'AB Rh Negative',
        ];
        $bg = $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? 'N/A';
        $bgFormatted = $bgMapping[$bg] ?? $bg;
        
        $searchedComponent = $donorJourney->componentsData->firstWhere('bagbarcode', $query);
        $hasReactiveTTD = false;
        if (isset($donorJourney->ttdTests) && $donorJourney->ttdTests->isNotEmpty()) {
            $hasReactiveTTD = $donorJourney->ttdTests->contains(function($ttd) {
                return in_array(strtolower(trim($ttd->test_result ?? '')), ['reactive', 'positive']);
            });
        }

        $getComponentStatus = function($comp, $hasReactiveTTD) {
            $isIssued = $comp->patientAllocations && $comp->patientAllocations->isNotEmpty();
            $isDiscarded = ($comp->discardRegister !== null) 
                || ($comp->valid_or_invalid === 'discarded') 
                || ($comp->stock_wait === 'discarded');

            $isCompInvalid = ($comp->valid_or_invalid === 'invalid')
                || ($comp->stock_wait === 'invalid')
                || $hasReactiveTTD
                || in_array(strtolower($comp->status ?? ''), ['invalid', 'reactive'])
                || ($comp->ttdTests && $comp->ttdTests->contains(function($t) {
                    return in_array(strtolower(trim($t->test_result ?? '')), ['reactive', 'positive']);
                }));

            $isExpired = ($comp->status === 'expired')
                || (!empty($comp->expired_date) && \Carbon\Carbon::parse($comp->expired_date)->endOfDay()->isPast());

            $isInStock = ($comp->stock_wait === 'moved' || $comp->valid_or_invalid === 'moved');

            if ($isIssued) {
                return ['status' => 'ISSUED', 'class' => 'badge-success'];
            }
            if ($isDiscarded) {
                return ['status' => 'DISCARDED', 'class' => 'badge-dark'];
            }
            if ($isCompInvalid) {
                return ['status' => 'INVALID', 'class' => 'badge-danger'];
            }
            if ($isExpired) {
                return ['status' => 'EXPIRED', 'class' => 'badge-danger'];
            }
            if ($isInStock) {
                return ['status' => 'IN-STOCK', 'class' => 'badge-primary'];
            }
            if ($comp->valid_or_invalid === 'valid') {
                return ['status' => 'VALIDATED', 'class' => 'badge-warning text-dark'];
            }
            return ['status' => 'IN PROCESS', 'class' => 'badge-secondary'];
        };
        @endphp
        <!-- Main Search Result Header -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h4 class="card-title text-dark font-weight-bold mb-2">Search Result for: <span class="text-danger">{{ $query }}</span></h4>
                                <h6 class="text-muted mb-0">Found Unit ID: <strong class="text-dark">{{ $donorJourney->donor->unique_number ?? 'N/A' }}</strong> &nbsp;|&nbsp; Donor ID: <strong class="text-dark">{{ $donorJourney->donor->donor_id ?? 'N/A' }}</strong></h6>
                            </div>
                            <div class="d-flex align-items-center mt-2 mt-md-0">
                                <div class="mr-3 shadow-sm" style="height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 0 18px; background-color: #fff8f8; border: 1.5px solid #fecaca; border-radius: 8px; font-size: 14px; font-weight: 600; color: #1f2937;">
                                    <span>Blood Group:</span> <strong class="text-danger ml-2" style="font-size: 16px; font-weight: 800;">{{ $bgFormatted }}</strong>
                                </div>
                                <div class="dropdown">
                                <button class="btn btn-success dropdown-toggle border-0 shadow-sm font-weight-bold" type="button" id="componentsDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 0 18px; border-radius: 8px; font-size: 14px;">
                                    <i data-feather="layers" class="mr-2" style="width:18px; height:18px;"></i> {{ count($donorJourney->componentsData) }} Components Associated
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow border-0" aria-labelledby="componentsDropdown" style="min-width: 250px; border-radius: 8px;">
                                    @forelse($donorJourney->componentsData as $index => $comp)
                                        @php
                                            $compState = $getComponentStatus($comp, $hasReactiveTTD);
                                        @endphp
                                        <a class="dropdown-item d-flex justify-content-between align-items-center py-2 border-bottom component-dropdown-link" href="#heading{{ $index }}" data-target="#collapse{{ $index }}" style="cursor: pointer;">
                                            <div>
                                                <span class="font-weight-bold text-dark d-block">{{ $comp->component ?? 'N/A' }}</span>
                                                <small class="text-muted font-weight-bold">Expiry: {{ $comp->expired_date ? \Carbon\Carbon::parse($comp->expired_date)->format('d M Y') : 'N/A' }}</small>
                                            </div>
                                            <span class="badge {{ $compState['class'] }} ml-3 px-2 py-1">{{ $compState['status'] }}</span>
                                        </a>
                                    @empty
                                        <div class="dropdown-item text-muted text-center py-2">No components</div>
                                    @endforelse
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
        $colors = [
            'PRBC'          => 'background:#ffedd5; color:#c2410c; border:1px solid #fdba74;', // Light Orange
            'FFP'           => 'background:#fce7f3; color:#be185d; border:1px solid #f9a8d4;', // Light Pink
            'Platelets'     => 'background:#dbeafe; color:#1d4ed8; border:1px solid #93c5fd;', // Light Blue
            'SDP'           => 'background:#d1fae5; color:#047857; border:1px solid #6ee7b7;', // Light Emerald
            'RDP'           => 'background:#ede9fe; color:#6d28d9; border:1px solid #c4b5fd;', // Light Purple
            'WHB'           => 'background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5;', // Light Red
            'PRP'           => 'background:#e0e7ff; color:#4338ca; border:1px solid #a5b4fc;', // Light Indigo
            'LDPRBC'        => 'background:#f3f4f6; color:#374151; border:1px solid #d1d5db;', // Light Gray
            'RDP Aliqout A' => 'background:#ccfbf1; color:#0f766e; border:1px solid #5eead4;', // Light Teal
            'RDP Aliqout B' => 'background:#fef3c7; color:#b45309; border:1px solid #fcd34d;', // Light Amber
            'Cryo'          => 'background:#cffafe; color:#0e7490; border:1px solid #67e8f9;', // Light Cyan
            'Plasma'        => 'background:#ecfccb; color:#4d7c0f; border:1px solid #bef264;', // Light Lime
            'WB'            => 'background:#f5f3ff; color:#5b21b6; border:1px solid #ddd6fe;', // Light Violet
            'PCV'           => 'background:#ffe4e6; color:#be123c; border:1px solid #fda4af;', // Light Rose
            'Buffy Coat'    => 'background:#dcfce7; color:#15803d; border:1px solid #86efac;', // Light Green
        ];
        @endphp



        
        <!-- Global Journey Information (Always Visible) -->



        <div class="row">
            <!-- Unit Registration Details (Global) -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center">
                        <h5 class="card-title text-dark font-weight-bold mb-0"><i data-feather="box" class="mr-2 text-primary" style="width:20px;"></i> Unit Registration Details</h5>
                    </div>
                    <div class="card-body py-3 px-4">
                        <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                @php
                                    $bbSlug = $donorJourney->donor->blood_bank_name ?? '';
                                    $bbSlugNormalized = strtolower(str_replace([' ', '_'], '', $bbSlug));
                                    
                                    $actualBBName = 'N/A';
                                    if ($bbSlugNormalized) {
                                        $bloodBankUser = \App\Models\User::where('is_admin', 'Blood_Bank')
                                            ->whereRaw("REPLACE(REPLACE(LOWER(blood_bank_name),' ',''),'_','') = ?", [$bbSlugNormalized])
                                            ->first();
                                        
                                        $actualBBName = $bloodBankUser ? $bloodBankUser->name : ucwords(str_replace('_', ' ', $bbSlug));
                                    }
                                @endphp
                                <tr><td width="45%" class="text-dark font-weight-bold">Collection Centre</td><td class="text-dark" style="font-weight: 500;">{{ $actualBBName }}</td></tr>
                                <tr><td class="text-dark font-weight-bold">Blood Group</td><td class="text-danger" style="font-weight: bold;">{{ $bgFormatted }}</td></tr>
                                <tr><td width="45%" class="text-dark font-weight-bold">Unit Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->unique_number ?? 'N/A' }}</td></tr>
                                <tr><td class="text-dark font-weight-bold">Collection Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->donation_date ? \Carbon\Carbon::parse($donorJourney->donor->donation_date)->format('d M Y') : 'N/A' }} &nbsp;|&nbsp; {{ $donorJourney->donor->donation_time ?? 'N/A' }}</td></tr>
                                <tr><td class="text-dark font-weight-bold">Segment / Tube Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->segment ?? 'N/A' }}</td></tr>
                                <tr><td class="text-dark font-weight-bold">Batch/Lot Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->batch_number ?? 'N/A' }}</td></tr>
                                <tr><td class="text-dark font-weight-bold">Bag Manufacturer</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->manufacturer ?? 'N/A' }}</td></tr>
                                @php
                                    $volCollected = $donorJourney->donor->ml ?? 'N/A';
                                    if ($volCollected && $volCollected !== 'N/A') {
                                        $volCollected = trim(str_ireplace('ml', '', (string)$volCollected)) . ' ml';
                                    }
                                @endphp
                                <tr><td class="text-dark font-weight-bold">Volume Collected</td><td class="text-dark" style="font-weight: 500;">{{ $volCollected }}</td></tr>
                                <tr><td class="text-dark font-weight-bold">Expiry Date</td><td class="text-danger" style="font-weight: bold;">
                                    @if($searchedComponent && $searchedComponent->expired_date)
                                        {{ \Carbon\Carbon::parse($searchedComponent->expired_date)->format('d M Y') }}
                                    @elseif($donorJourney->componentsData->first() && $donorJourney->componentsData->first()->expired_date)
                                        {{ \Carbon\Carbon::parse($donorJourney->componentsData->first()->expired_date)->format('d M Y') }}
                                    @else
                                        N/A
                                    @endif
                                </td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Donor Information -->
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center">
                                            <h5 class="card-title text-dark font-weight-bold mb-0"><i data-feather="user" class="mr-2 text-success" style="width:20px;"></i> Donor Information</h5>
                                        </div>
                                        <div class="card-body py-3 px-4">
                                            <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                                            <tbody>
                                                    <tr><td width="40%" class="text-dark font-weight-bold">Donor ID</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->donor_id ?? 'N/A' }}</td></tr>
                                                    <tr><td class="text-dark font-weight-bold">Donor Name</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->first_name ?? '' }} {{ $donorJourney->donor->last_name ?? '' }}</td></tr>
                                                    <tr><td class="text-dark font-weight-bold">Mobile Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->mobile ?? 'N/A' }}</td></tr>
                                                    <tr><td class="text-dark font-weight-bold">Gender / Age</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->gender ?? 'N/A' }} / {{ $donorJourney->donor->age ?? 'N/A' }}</td></tr>
                                                    <tr><td class="text-dark font-weight-bold">Donor Type</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->donor_type ?? 'N/A' }}</td></tr>
                                                    <tr><td class="text-dark font-weight-bold">Medical Officer</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->medical_officer ?? 'N/A' }}</td></tr>
                                                    <tr><td class="text-dark font-weight-bold">Technician Name</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->technician_name ?? 'N/A' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
        </div>
        <div class="row">
            <!-- Serology Details -->
                                <div class="col-md-12 mb-4">
                                    <div class="card mb-4 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap">
                                            <h5 class="card-title text-dark font-weight-bold mb-0"><i data-feather="droplet" class="mr-2 text-danger" style="width:20px;"></i> Blood Group Serology Details</h5>
                                            <div class="shadow-sm mt-2 mt-sm-0" style="height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 0 18px; background-color: #fff8f8; border: 1.5px solid #fecaca; border-radius: 8px; font-size: 14px; font-weight: 600; color: #1f2937;">
                                                <span>Final Blood Group:</span> <strong class="text-danger ml-2" style="font-size: 17px; font-weight: 800;">{{ $donorJourney->blood_group ?? 'N/A' }}</strong>
                                            </div>
                                        </div>
                                        <div class="card-body py-4 px-4">
                                            
                                            <!-- Cell Grouping -->
                                            <h6 class="card-title text-dark font-weight-bold mb-3">Cell Grouping</h6>
                                            <div class="table-responsive mb-4 ">
                                                <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                    <thead class="bg-primary text-white">
                                                        <tr>
                                                            <th class="py-2">ANTI A</th>
                                                            <th class="py-2">ANTI B</th>
                                                            <th class="py-2">ANTI AB</th>
                                                            <th class="py-2">ANTI D1</th>
                                                            <th class="py-2">ANTI D2</th>
                                                            <th class="py-2">ANTI A1</th>
                                                            <th class="py-2">ANTI H</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody style="background: #fff;">
                                                        <tr>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_a ?? '-' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_b ?? '-' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_ab ?? '-' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_d1 ?? '-' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_d2 ?? '-' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_a1 ?? '-' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->anti_h ?? '-' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="row">
                                                <!-- Weak D -->
                                                <div class="col-md-4">
                                                    <h6 class="card-title text-dark font-weight-bold mb-3">Weak D</h6>
                                                    <div class="table-responsive mb-4 ">
                                                        <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                            <thead class="bg-primary text-white">
                                                                <tr>
                                                                    <th class="py-2">IGG M1</th>
                                                                    <th class="py-2">IGG M2</th>
                                                                    <th class="py-2">IGG M</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="background: #fff;">
                                                                <tr>
                                                                    <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->igg_m1 ?? '-' }}</td>
                                                                    <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->igg_m2 ?? '-' }}</td>
                                                                    <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->igg_m ?? '-' }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <!-- Reverse Grouping -->
                                                <div class="col-md-4">
                                                    <h6 class="card-title text-dark font-weight-bold mb-3">Reverse Grouping</h6>
                                                    <div class="table-responsive mb-4 ">
                                                        <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                            <thead class="bg-primary text-white">
                                                                <tr>
                                                                    <th class="py-2">A CELL</th>
                                                                    <th class="py-2">B CELL</th>
                                                                    <th class="py-2">O CELL</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="background: #fff;">
                                                                <tr>
                                                                    <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->a_cell ?? '-' }}</td>
                                                                    <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->b_cell ?? '-' }}</td>
                                                                    <td class="text-dark" style="font-weight: 500;">{{ $donorJourney->o_cell ?? '-' }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <!-- Anti Body Screen -->
                                                <div class="col-md-4">
                                                    <h6 class="card-title text-dark font-weight-bold mb-3">Anti Body Screen</h6>
                                                    <div class="table-responsive mb-4 ">
                                                        <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                            <thead class="bg-primary text-white">
                                                                <tr>
                                                                    <th class="py-2">Screening Result</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="background: #fff;">
                                                                <tr>
                                                                    <td class="text-dark" style="font-weight: 500;">
                                                                        {{ $donorJourney->antibody_option ?? 'Negative' }}
                                                                        @if(!empty($donorJourney->antibody_1)) ({{ $donorJourney->antibody_1 }}) @endif
                                                                        @if(!empty($donorJourney->antibody_2)) ({{ $donorJourney->antibody_2 }}) @endif
                                                                        @if(!empty($donorJourney->antibody_3)) ({{ $donorJourney->antibody_3 }}) @endif
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
        </div>
        <div class="row">
            <!-- TTD Testing Summary -->
                                <div class="col-md-12">
                                    <div class="card mb-4 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center">
                                            <h5 class="card-title text-dark font-weight-bold mb-0"><i data-feather="clipboard" class="mr-2 text-warning" style="width:20px;"></i> TTD Testing Summary</h5>
                                        </div>
                                        <div class="card-body py-4 px-4">
                                            <div class="table-responsive mb-4 ">
                                                <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                    <thead class="bg-primary text-white">
                                                        <tr>
                                                            <th class="py-3">Test Name</th>
                                                            <th class="py-3">Result</th>
                                                            <th class="py-3">Method</th>
                                                            <th class="py-3">Tested On</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody style="background: #fff;">
                                                        @php
                                                            $tests = collect($donorJourney->ttdTests)->keyBy('test_type');
                                                            $testList = ['HIV', 'HCV', 'HBSAG', 'VDRL', 'MP'];
                                                            
                                                            // Find "Other" tests
                                                            $otherTests = collect($donorJourney->ttdTests)->filter(function($t) use ($testList) {
                                                                return !in_array($t->test_type, $testList);
                                                            });
                                                        @endphp
                                                        @foreach($testList as $t)
                                                        <tr>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $t }}</td>
                                                            <td>
                                                                @if(isset($tests[$t]))
                                                                    @if(strtolower($tests[$t]->test_result) == 'non-reactive' || strtolower($tests[$t]->test_result) == 'negative')
                                                                        <span class="badge badge-success shadow-sm" style="width: 135px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 12.5px; font-weight: 700; letter-spacing: 0.3px;">
                                                                            <i data-feather="check-circle" class="mr-1" style="width:14px; height:14px;"></i> {{ $tests[$t]->test_result }}
                                                                        </span>
                                                                    @else
                                                                        <span class="badge badge-danger shadow-sm" style="width: 135px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 12.5px; font-weight: 700; letter-spacing: 0.3px;">
                                                                            <i data-feather="alert-circle" class="mr-1" style="width:14px; height:14px;"></i> {{ $tests[$t]->test_result }}
                                                                        </span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted" style="font-style: italic;">Not Tested</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-dark">{{ isset($tests[$t]) ? ($tests[$t]->method ?? '-') : '-' }}</td>
                                                            <td class="text-dark">
                                                                {{ isset($tests[$t]) && $tests[$t]->validated_date ? \Carbon\Carbon::parse($tests[$t]->validated_date)->format('d M Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        
                                                        @foreach($otherTests as $t)
                                                        <tr>
                                                            <td class="text-dark" style="font-weight: 500;">Other ({{ $t->test_type }})</td>
                                                            <td>
                                                                @if(strtolower($t->test_result) == 'non-reactive' || strtolower($t->test_result) == 'negative')
                                                                    <span class="badge badge-success shadow-sm" style="width: 135px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 12.5px; font-weight: 700; letter-spacing: 0.3px;">
                                                                        <i data-feather="check-circle" class="mr-1" style="width:14px; height:14px;"></i> {{ $t->test_result }}
                                                                    </span>
                                                                @else
                                                                    <span class="badge badge-danger shadow-sm" style="width: 135px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 12.5px; font-weight: 700; letter-spacing: 0.3px;">
                                                                        <i data-feather="alert-circle" class="mr-1" style="width:14px; height:14px;"></i> {{ $t->test_result }}
                                                                    </span>
                                                                @endif
                                                            </td>
                                                            <td class="text-dark">{{ $t->method ?? '-' }}</td>
                                                            <td class="text-dark">
                                                                {{ $t->validated_date ? \Carbon\Carbon::parse($t->validated_date)->format('d M Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                            <div class="row mb-4">
                                                <div class="col-md-12">
                                                    <div class="p-3">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="mb-1"><strong class="text-dark font-weight-bold mr-2">Tested By:</strong> <span class="text-dark">{{ is_numeric($donorJourney->ttd_test_by) ? (\App\Models\User::find($donorJourney->ttd_test_by)->name ?? $donorJourney->ttd_test_by) : ($donorJourney->ttd_test_by ?? 'N/A') }}</span></div>
                                                                <div><strong class="text-dark font-weight-bold mr-2">Test Date:</strong> <span class="text-dark">{{ $donorJourney->ttd_processing_date ? \Carbon\Carbon::parse($donorJourney->ttd_processing_date)->format('d M Y') : 'N/A' }} {{ $donorJourney->ttd_processing_time ?? '' }}</span></div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-1"><strong class="text-dark font-weight-bold mr-2">Validated By:</strong> <span class="text-dark">{{ is_numeric($donorJourney->ttd_validated_by) ? (\App\Models\User::find($donorJourney->ttd_validated_by)->name ?? $donorJourney->ttd_validated_by) : ($donorJourney->ttd_validated_by ?? 'N/A') }}</span></div>
                                                                <div><strong class="text-dark font-weight-bold mr-2">Validation Date:</strong> <span class="text-dark">{{ $donorJourney->ttd_validation_date ? \Carbon\Carbon::parse($donorJourney->ttd_validation_date)->format('d M Y') : 'N/A' }} {{ $donorJourney->ttd_validation_time ?? '' }}</span></div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-1"><strong class="text-dark font-weight-bold mr-2">Reaction Reported:</strong> <span class="{{ !empty($donorJourney->blood_group_remark) ? 'text-danger font-weight-bold' : 'text-dark' }}">{{ !empty($donorJourney->blood_group_remark) ? 'Yes' : 'No' }}</span></div>
                                                                <div><strong class="text-dark font-weight-bold mr-2">Reaction Remarks:</strong> <span class="text-dark">{{ !empty($donorJourney->blood_group_remark) ? $donorJourney->blood_group_remark : 'None' }}</span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
        </div>

        <h4 class="mb-3 mt-4 text-dark font-weight-bold"><i data-feather="layers" class="mr-2 text-primary" style="width:24px;"></i> Associated Components</h4>

        <!-- Accordion for Components -->
        <div class="accordion" id="componentsAccordion">
            @forelse($donorJourney->componentsData as $index => $comp)
                @php
                    $compState = $getComponentStatus($comp, $hasReactiveTTD);
                    $isIssued = $comp->patientAllocations->isNotEmpty();
                    $patientAlloc = $isIssued ? $comp->patientAllocations->first() : null;
                    $patient = $patientAlloc ? $patientAlloc->patient : null;
                @endphp
                <div class="card mb-4 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0; border-left: 4px solid #F44336;">
                    <div class="card-header bg-white py-3 px-4" id="heading{{ $index }}" data-toggle="collapse" data-target="#collapse{{ $index }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}" style="cursor: pointer; border-bottom: 2px solid #f1f3f5;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <h4 class="mb-0 d-flex align-items-center">
                                <span class="badge font-weight-bold mr-3 shadow-sm" style="{{ $colors[$comp->component] ?? 'background:#f1f5f9; color:#475569; border:1px solid #cbd5e1;' }} width: 135px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 13px; font-weight: 700; letter-spacing: 0.5px;">
                                    {{ $comp->component ?? 'N/A' }}
                                </span>
                                <span class="text-secondary" style="font-size: 16px;">
                                    Barcode: <strong class="text-dark">{{ $comp->bagbarcode }}</strong>
                                </span>
                            </h4>
                            <div class="d-flex align-items-center mt-2 mt-sm-0">
                                <span class="badge {{ $compState['class'] }} shadow-sm" style="min-width: 120px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 12.5px; font-weight: 700; letter-spacing: 0.5px;">{{ $compState['status'] }}</span>
                                <i data-feather="chevron-down" class="ml-3 text-muted" style="width: 22px; height: 22px;"></i>
                            </div>
                        </div>
                    </div>

                    <div id="collapse{{ $index }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-parent="#componentsAccordion">
                        <div class="card-body bg-light px-4 py-4">
                            
                                <!-- Component Processing Details -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="droplet" class="mr-2 text-danger" style="width:20px;"></i> Component Details</h5>
                                        </div>
                                        <div class="card-body py-3 px-4">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                                                    <tbody>
                                                            <tr><td width="45%" class="text-dark font-weight-bold">Component Name</td><td class="text-dark" style="font-weight: 500;">{{ $comp->component }}</td></tr>
                                                            @php
                                                                $compVol = $comp->mb_vol ?? 'N/A';
                                                                if ($compVol && $compVol !== 'N/A') {
                                                                    $compVol = trim(str_ireplace('ml', '', (string)$compVol)) . ' ml';
                                                                }
                                                            @endphp
                                                            <tr><td class="text-dark font-weight-bold">Volume</td><td class="text-dark" style="font-weight: 500;">{{ $compVol }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Preparation Date</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->component_processing_date ? \Carbon\Carbon::parse($donorJourney->component_processing_date)->format('d M Y') : 'N/A' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                                                    <tbody>
                                                            <tr><td width="45%" class="text-dark font-weight-bold">Expiry Date</td><td class="text-danger" style="font-weight: bold;">{{ $comp->expired_date ? \Carbon\Carbon::parse($comp->expired_date)->format('d M Y') : 'N/A' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Processed By</td><td class="text-dark" style="font-weight: 500;">{{ is_numeric($comp->validated_by) ? (\App\Models\User::find($comp->validated_by)->name ?? $comp->validated_by) : ($comp->validated_by ?? 'N/A') }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Validation Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $comp->validated_date ? \Carbon\Carbon::parse($comp->validated_date)->format('d M Y') : 'N/A' }} {{ $comp->validated_time ?? '' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Status</td><td><span class="badge {{ $compState['class'] }} px-2 py-1 font-weight-bold">{{ $compState['status'] }}</span></td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Discard Information -->
                                @if($comp->discardRegister || $compState['status'] === 'DISCARDED')
                                <div class="col-md-12 mb-4">
                                    <div class="card shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0; border-left: 4px solid #343a40;">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="trash-2" class="mr-2 text-danger" style="width:20px;"></i> Discard Information</h5>
                                        </div>
                                        <div class="card-body py-3 px-4">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="45%" class="text-dark font-weight-bold">Discard Status</td><td><span class="badge badge-dark px-2 py-1 font-weight-bold">DISCARDED</span></td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Discard Reason</td><td class="text-danger font-weight-bold">{{ $comp->discardRegister->reason ?? 'Discarded' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Discard Type</td><td class="text-dark" style="font-weight: 500;">{{ ucwords(str_replace('_', ' ', $comp->discardRegister->discard_type ?? 'N/A')) }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="45%" class="text-dark font-weight-bold">Discard Date</td><td class="text-dark" style="font-weight: 500;">{{ $comp->discardRegister && $comp->discardRegister->created_at ? \Carbon\Carbon::parse($comp->discardRegister->created_at)->format('d M Y - H:i') : 'N/A' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Discarded By</td><td class="text-dark" style="font-weight: 500;">{{ is_numeric($comp->discardRegister->user_id ?? null) ? (\App\Models\User::find($comp->discardRegister->user_id)->name ?? $comp->discardRegister->user_id) : ($comp->discardRegister->user_id ?? 'N/A') }}</td></tr>
                                                            @if(!empty($comp->discardRegister->remark))
                                                            <tr><td class="text-dark font-weight-bold">Remarks</td><td class="text-dark" style="font-weight: 500;">{{ $comp->discardRegister->remark }}</td></tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Patient Information -->
                                <div class="col-md-12 mb-4">
                                    <div class="card shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="activity" class="mr-2 text-info" style="width:20px;"></i> Patient Information</h5>
                                        </div>
                                        <div class="card-body py-3 px-4">
                                            @if($isIssued && $patient)
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">Patient Details</h6>
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                                                    <tbody>
                                                            <tr><td width="40%" class="text-dark font-weight-bold">Patient Name</td><td class="text-dark" style="font-weight: 500;">{{ $patient->prefix ?? '' }} {{ $patient->first_name ?? '' }} {{ $patient->surname ?? '' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Gender / Age</td><td class="text-dark" style="font-weight: 500;">{{ $patient->gender ?? 'N/A' }} / {{ $patient->age ?? 'N/A' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Hospital Name</td><td class="text-dark" style="font-weight: 500;">{{ $patient->hospital ?? 'N/A' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">Issue Details</h6>
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                                                    <tbody>
                                                            <tr><td width="40%" class="text-dark font-weight-bold">Issue Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->bag_issue_at ? \Carbon\Carbon::parse($patientAlloc->bag_issue_at)->format('d M Y - H:i') : 'N/A' }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Issued By</td><td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->issuedByUser->name ?? (is_numeric($patientAlloc->bag_issue_by) ? (\App\Models\User::find($patientAlloc->bag_issue_by)->name ?? $patientAlloc->bag_issue_by) : ($patientAlloc->bag_issue_by ?? 'N/A')) }}</td></tr>
                                                            <tr><td class="text-dark font-weight-bold">Visual Inspection</td><td class="text-dark text-uppercase" style="font-weight: 500;">{{ $patientAlloc->bag_visual_inspection ?? 'N/A' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            <h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">Cross-Match Testing Details</h6>
                                            <div class="table-responsive mb-3 ">
                                                <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                    <thead class="bg-primary text-white">
                                                        <tr>
                                                            <th class="py-2">Method</th>
                                                            <th class="py-2">Major RT</th>
                                                            <th class="py-2">Minor RT</th>
                                                            <th class="py-2">Compatibility</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody style="background: #fff;">
                                                        <tr>
                                                            <td class="text-dark" style="font-weight: 500; text-transform: capitalize;">{{ $patientAlloc->patient_cross_method ?? 'N/A' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->patient_cross_major_rt ?? 'N/A' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->patient_cross_minor_rt ?? 'N/A' }}</td>
                                                            <td>
                                                                @if(strtolower($patientAlloc->patient_cross_compatibility) == 'compatible')
                                                                    <span class="badge badge-success px-3 py-1">Compatible</span>
                                                                @else
                                                                    <span class="badge badge-danger px-3 py-1">{{ $patientAlloc->patient_cross_compatibility ?? 'N/A' }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                            <div class="p-2">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-1"><span class="text-dark font-weight-bold mr-2">Cross-Match By:</span> <strong class="text-dark">{{ $patientAlloc->crossMatchTestBy->name ?? (is_numeric($patientAlloc->cross_match_test_by) ? (\App\Models\User::find($patientAlloc->cross_match_test_by)->name ?? $patientAlloc->cross_match_test_by) : ($patientAlloc->cross_match_test_by ?? 'N/A')) }}</strong></div>
                                                        <div><span class="text-dark font-weight-bold mr-2">Test Date:</span> <strong class="text-dark">{{ $patientAlloc->cross_match_test_at ? \Carbon\Carbon::parse($patientAlloc->cross_match_test_at)->format('d M Y - H:i') : 'N/A' }}</strong></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-1"><span class="text-dark font-weight-bold mr-2">Validated By:</span> <strong class="text-dark">{{ $patientAlloc->crossMatchValidateBy->name ?? (is_numeric($patientAlloc->cross_match_validate_by) ? (\App\Models\User::find($patientAlloc->cross_match_validate_by)->name ?? $patientAlloc->cross_match_validate_by) : ($patientAlloc->cross_match_validate_by ?? 'N/A')) }}</strong></div>
                                                        <div><span class="text-dark font-weight-bold mr-2">Validation Date:</span> <strong class="text-dark">{{ $patientAlloc->cross_match_validate_at ? \Carbon\Carbon::parse($patientAlloc->cross_match_validate_at)->format('d M Y - H:i') : 'N/A' }}</strong></div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                                <div class="alert alert-light text-center mb-0">
                                                    <i data-feather="info" style="width: 18px; margin-right: 5px;"></i> This component has not been issued to any patient yet.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-warning text-center py-4 mb-4" style="border-radius: 8px;">
                    <i data-feather="alert-triangle" class="text-warning mr-2" style="width: 24px; height: 24px;"></i>
                    <strong class="text-dark">Testing & Components Not Started!</strong> This unit is currently in progress. Registration details are available above.
                </div>
            @endforelse

        </div>
    </div>
</div>
</div>
    <x-footer />
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.component-dropdown-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            let targetHref = this.getAttribute('href');
            let collapseId = this.getAttribute('data-target');
            
            let headerElement = document.querySelector(targetHref);
            
            if (headerElement) {
                headerElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            if (collapseId && typeof $ !== 'undefined') {
                $(collapseId).collapse('show');
            }
        });
    });
});
</script>
</body>
</html>
