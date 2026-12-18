<meta name="csrf-token" content="{{ csrf_token() }}">
@php

$patientComponents = [];
if (!empty($patient) && $patient->components && $patient->components->count()) {
$patientComponents = $patient->components->map(fn($c) => [
'name' => $c->component,
'volume' => $c->volume,
]);
}

// Default placeholder
$bagPlaceholder = '';

// Check if the journey has allocations with a non-null bagbarcode

if (isset($PatientJourney) && $PatientJourney->relationLoaded('allocations') &&
$PatientJourney->allocations->isNotEmpty()) {
$bagBarcode = $PatientJourney->allocations->firstWhere('bagbarcode', '!=', null)?->bagbarcode;
if (!empty($bagBarcode)) {
$bagPlaceholder = $bagBarcode;
}
}

@endphp
<style>
.same-btn-width{
    min-width: 100px !important;
    text-align: center;
}

.uniform-badge-btn {
    width: 130px !important;
    height: 38px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    border-radius: 6px !important;
    margin: 0 auto !important;
    white-space: normal !important;
    line-height: 1.2 !important;
    text-align: center !important;
    padding: 0 8px !important;
}

/**/
    /* Increase Select2 input height */
    .select2-container .select2-selection--single {
        height: 40px !important;
        display: flex;
        align-items: center;
        font-size: 16px;
        color: black;
    }

    .select2-results__option {
        padding: 6px;
        user-select: none;
        color: black !important;
        -webkit-user-select: none;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        margin-top: -3px !important;
    }

    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #e7211c !important;
        color: white !important;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 44px;
        padding: 4px;
        line-height: 16px;
    }

    .select2-container .select2-search--inline .select2-search__field {
        box-sizing: border-box;
        border: none;
        font-size: 100%;
        margin-top: 5px !important;
        margin-left: 5px;
        padding: 5px !important;
        max-width: 100%;
        resize: none;
        height: 26px !important;
        vertical-align: bottom;
        font-family: sans-serif;
        overflow: hidden;
        word-break: keep-all;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-top: 7px;
    }

    /* Style only for blood bag dropdown clear option */
    .select2-container--open .blood-bag-clear-option {
        color: #000 !important;
        /* black text */
        background: #f8f9fa !important;
        /* light gray background */
        cursor: pointer;
        text-align: center;
        /* centered text */
        font-weight: 600 !important;
        /* bold */
        list-style: none;
        padding: 6px 8px;
        border-bottom: 1px solid #ddd;
        /* subtle separator */
    }

    /* Hover effect for clarity */
    .select2-container--open .blood-bag-clear-option:hover {
        background: #e7211c !important;
        /* red background */
        color: #fff !important;
        /* white text */
    }

    /* ==========================
   Basic Form & Layout Styles
   ========================== */
    .form-group {
        margin-bottom: 15px;
    }

    label {
        font-weight: 500 !important;
        margin-bottom: 3px !important;
        font-size: 14px !important;
        font-family: 'PT Sans', sans-serif !important;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .row {
        display: flex;
        /*gap: 15px;*/
        flex-wrap: wrap;
    }

    .col {
        flex: 1;
        min-width: 200px;
    }

    /* ==========================
   Button Styles
   ========================== */
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        margin: 5px;
    }

    .btn-primary {
        background: #dc2626;
        color: white;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
    }

    /* ==========================
   Section Toggle Styles
   ========================== */
    .section {
        display: none;
    }

    .section.active {
        display: block;
    }

    .text-danger {
        color: #dc2626;
    }

    h2,
    h3 {
        color: #333;
    }

    hr {
        border: none;
        border-top: 1px solid #eee;
        margin: 20px 0;
    }

    .card {
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .section {
        padding: 1rem;
        background: #fff;
    }

    .form-label {
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    /* ==========================
   Stepper Styles
   ========================== */
    .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        margin: 20px 0;
        position: relative;
    }


    .stepper-item {
        position: relative;
        flex: 1;
        text-align: center;
    }

    .stepper-item::before,
    .stepper-item::after {
        content: "";
        position: absolute;
        top: 18px;
        border-top: 2px solid #dcdcdc;
        width: 100%;
        z-index: 1;
    }

    .stepper-item::before {
        left: -50%;
    }

    .stepper-item::after {
        left: 50%;
    }

    .stepper-item:first-child::before,
    .stepper-item:last-child::after {
        content: none;
    }

    .step-counter {
        position: relative;
        z-index: 2;
        width: 36px;
        height: 36px;
        margin: 0 auto;
        border-radius: 50%;
        background: #dcdcdc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: #555;
    }

    .step-name {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #6c757d;
    }

    .stepper-item.active .step-counter {
        background: #3399ff;
        color: #fff;
    }

    .stepper-item.active .step-name {
        color: #3399ff;
    }

    .stepper-item.completed .step-counter {
        background: #28a745;
        color: #fff;
    }

    .stepper-item.completed .step-name {
        color: #28a745;
    }

    .stepper-item.completed::after {
        border-top-color: #28a745;
    }
</style>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- jQuery (if not already included) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@php
$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<body>

    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">

        <x-header />
        <x-sidebar />

        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="stepper-wrapper mb-4">
                                    @foreach([
                                    'BG Testing',
                                    'BG Validation',
                                    'Bag Allocation',
                                    'CM Testing',
                                    'CM Validation',
                                    'Bag Issue',
                                    'Reports'
                                    ] as $index => $name)
                                    @php $stepNum = $index + 1; @endphp
                                    <div class="stepper-item" data-step="{{ $stepNum }}">
                                        <div class="step-counter">{{ $stepNum }}</div>
                                        <div class="step-name">{{ $name }}</div>
                                    </div>
                                    @endforeach
                                </div>
                                <!--<h4 class="card-title">Patient Blood Group</h4>-->
                                <!--<hr>-->

                                <!-- ==================== Stepper ==================== -->


                                <!-- ===================== Multi-step Form ===================== -->
                                <form id="bloodTestForm"
                                    action="{{ route('testing.serology.store', ['company' => $company]) }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" id="current_step" name="current_step"
                                        value="{{ $currentStep }}">
                                    <input type="hidden" id="patient_journey_id" name="patient_journey_id"
                                        value="{{ $PatientJourney->id ?? '' }}">
                                    <input type="hidden" name="patient_id" value="{{ request()->query('patient') }}">


                                    <!-- Section 1 -->
                                    <!-- Section 1 -->
                                    <div id="section1" class="section {{ $currentStep == 1 ? 'active' : '' }}"
                                        data-step="1">
                                        @include('testing_serology.patient-journey.createSections.section1')

                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="button" class="btn btn-primary px-4 py-2 fw-semibold" onclick="nextSection('section2')">
                                                Save & Next
                                            </button>
                                        </div>

                                    </div>

                                    <!-- Section 2 -->
                                    <div id="section2" class="section {{ $currentStep == 2 ? 'active' : '' }}"
                                        data-step="2">
                                        @include('testing_serology.patient-journey.createSections.section2')
                                        <div class="d-flex justify-content-end gap-3 mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold"
                                                onclick="prevSection('section1')">Back</button>

                                            <button type="button" class="btn btn-primary px-4 py-2 fw-semibold"
                                                onclick="nextSection('section3')">Validate & Next</button>
                                        </div>
                                    </div>

                                    <!-- Section 3 -->
                                    <div id="section3" class="section {{ $currentStep == 3 ? 'active' : '' }}"
                                        data-step="3">
                                        @include('testing_serology.patient-journey.createSections.section3')
                                        <div class="d-flex justify-content-end gap-3 mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold"
                                                onclick="prevSection('section2')">Back</button>
                                            <button type="button" class="btn btn-primary px-4 py-2 fw-semibold"
                                                onclick="nextSection('section4')">Save Allocation & Next</button>
                                        </div>
                                    </div>

                                    <!-- Section 4 -->
                                    <div id="section4" class="section {{ $currentStep == 4 ? 'active' : '' }}"
                                        data-step="4">
                                        @include('testing_serology.patient-journey.createSections.section4')
                                        <div class="d-flex justify-content-end gap-3 mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold"
                                                onclick="prevSection('section3')">Back</button>
                                            <button type="button" class="btn btn-primary px-4 py-2 fw-semibold"
                                                onclick="nextSection('section5')">Save Cross Match & Next</button>
                                        </div>
                                    </div>

                                    <!-- Section 5 -->
                                    <div id="section5" class="section {{ $currentStep == 5 ? 'active' : '' }}"
                                        data-step="5">
                                        <h4 class="card-title">Cross Match Validation</h4>
                                        <hr>
                                        @include('testing_serology.patient-journey.createSections.section5')
                                        <div class="d-flex justify-content-end gap-3 mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold"
                                                onclick="prevSection('section4')">Back</button>
                                            <button type="button" class="btn btn-primary px-4 py-2 fw-semibold"
                                                onclick="nextSection('section6')">Validate & Next</button>
                                        </div>
                                    </div>


                                    <!-- Section 6 -->


                                    <div id="section6" class="section" data-step="6">
                                        <h3>Bag Issue</h3>
                                        <hr>

                                        <div id="section6-container">

                                            <div class="row mb-3">
                                                <div class="col-12 col-md-6 mb-3">
                                                    <label class="fw-semibold">Patient <span class="text-danger">*</span></label>

                                                    <input type="text" class="form-control" readonly
                                                        value="{{ $patient ? $patient->first_name.' '.$patient->surname.' (Validated)' : '' }}">

                                                    <input type="hidden" name="bag_issue[patient_id]"
                                                        value="{{ $patient? $patient->id : '' }}" id="bag_patient_id">

                                                </div>
                                            </div>

                                            <hr>

                                            @php
                                                $validAllocations = $existingAllocations->whereNotNull('cross_match_validate_at')->values();
                                            @endphp
                                            @foreach($validAllocations as $i => $alloc)
                               
                                            @php
                                            $status = strtolower($alloc->allocation_status ?? '');
                                            
                                            $readonly = in_array($status, ['cancelled', 'returned']);
                                            
                                            $isIssued = !empty($alloc->bag_issue_at);
                                            
                                            // FINAL CONTROL
                                            $isDisabled = $readonly || $isIssued;
                                            
                                            @endphp
                                            <div class="card p-3 mb-3">

                                                <input type="hidden"
                                                    name="bag_issue[allocations][{{$i}}][allocation_id]"
                                                    value="{{ $alloc->id }}">

                                                <div class="row">

                                                    <div class="col-12 col-md-6 mb-3">

                                                        <label class="fw-semibold">Scan / Enter Bag Number</label>

                                                        <input type="text"
                                                            name="bag_issue[allocations][{{$i}}][bag_number]"
                                                            class="form-control bag-input"
                                                            placeholder="{{ $alloc->bagbarcode }}"
                                                            data-expected="{{ $alloc->bagbarcode }}"
                                                            data-component="{{ $alloc->component ?? '' }}"
                                                            data-volume="{{ $alloc->volume ?? '' }}"
                                                           value="{{ $isIssued ? $alloc->bagbarcode : '' }}" 
{{ $isDisabled ? 'readonly' : '' }}>

                                                        @if(!$isIssued)
                                                        <small class="text-danger bag-error" style="display:none">
                                                            Bag number does not match expected barcode
                                                        </small>
                                                        @endif

                                                        <div class="mt-2">
                                                            <label class="fw-semibold" style="font-size: 12px;">Issue Date & Time</label>
                                                            <input type="datetime-local" class="form-control form-control-sm" name="bag_issue[allocations][{{$i}}][issue_date]" value="{{ $alloc->bag_issue_at ? \Carbon\Carbon::parse($alloc->bag_issue_at)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}">
                                                        </div>
                                                        @if(in_array($status, ['cancelled', 'returned']))
    <small class="text-danger">
        {{ ucfirst($status) }}
    </small>
@endif

                                                    </div>


                                                    <div class="col-12 col-md-3 mb-3">
                                                        <label class="fw-semibold">Component Details</label>
                                                        <input type="text" class="form-control bg-light component-info" readonly placeholder="Auto-filled after scan" value="{{ $isIssued ? ($alloc->component . ' - ' . $alloc->volume . ' ml') : '' }}">
                                                    </div>

                                                    <div class="col-12 col-md-3 mb-3">

                                                        <label class="fw-semibold">Visual Inspection</label>

                                                        <select name="bag_issue[allocations][{{$i}}][visual_inspection]"
                                                            class="form-control" {{ $isDisabled ? 'disabled' : '' }}>

                                                            <option value="">-- Select --</option>

                                                            <option value="all" {{ $alloc->bag_visual_inspection ==
                                                                'all' ? 'selected' : '' }}>
                                                                All
                                                            </option>

                                                            <option value="no_clots" {{ $alloc->bag_visual_inspection ==
                                                                'no_clots' ? 'selected' : '' }}>
                                                                No Clots
                                                            </option>

                                                            <option value="no_hemolysis" {{ $alloc->
                                                                bag_visual_inspection == 'no_hemolysis' ? 'selected' :
                                                                '' }}>
                                                                No Hemolysis
                                                            </option>

                                                            <option value="no_discolouration" {{ $alloc->
                                                                bag_visual_inspection == 'no_discolouration' ?
                                                                'selected' : '' }}>
                                                                No Discolouration
                                                            </option>

                                                        </select>

                                                    </div>

                                                </div>

                                            </div>
                                            @endforeach

                                        </div>
                                        <div class="d-flex justify-content-end gap-3 mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold"
                                                onclick="prevSection('section5')">Back</button>
                                            <button class="btn btn-primary px-4 py-2 fw-semibold" type="button" onclick="submitBagIssue()">
                                                Save & Submit
                                            </button>
                                        </div>

                                    </div>

                                    <div id="section7" class="section" data-step="7">

    <h3 >Issued Reports</h3>
    <hr>

    @php
   
    $patientId = request()->query('patient');
    $patient = $patientId ? \App\Models\Patient::find($patientId) : null;

    $issuedGroups = $issuedGroups ?? collect();
    @endphp


    {{-- ================= PATIENT INFO ================= --}}
    <div class="row mb-3">
        <div class="col-12 col-md-6 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Patient <span class="text-danger">*</span></label>
                <input type="text" class="form-control"
                    value="{{ $patient ? $patient->first_name.' '.$patient->surname.' (Validated)' : '' }}"
                    readonly>
            </div>
        </div>
    </div>

    <hr>


    {{-- ================= EACH ISSUE (TABLE) ================= --}}
    <div class="card p-3 mb-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-info">
                    <tr>
                        <th>Issue No</th>
                        <th>Bag</th>
                        <th>Component</th>
                         <th>Sub Component </th>
                        <th>Issued At</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                   
@if($PatientJourney && $issuedGroups->isNotEmpty()) 

                    @forelse($issuedGroups as $issueNo => $allocations)

                   
                    @php
       $latest = $allocations->sortByDesc('bag_issue_at')->first();

        // 🔥 Check if any allocation is returned
        $isReturned = $allocations->contains(function ($a) {
            return strtolower($a->allocation_status) === 'returned';
        });
    @endphp

                    <tr>
                        <td class="{{ $isReturned ? 'text-danger' : '' }}">
        <b class="{{ $isReturned ? 'text-danger' : '' }}">
            {{ $PatientJourney->report_unique_issue_no }}
        </b>

        @if($isReturned)
            <br>
            <small class="text-danger">Returned</small>
        @endif
    </td>

                        <td class="{{ $isReturned ? 'text-danger' : '' }}">
                            {{ $allocations->pluck('bagbarcode')->implode(', ') }}
                        </td>

                        <td class="{{ $isReturned ? 'text-danger' : '' }}">
                            {{ $allocations->pluck('component')->implode(', ') }}
                        </td>
    <td class="{{ $isReturned ? 'text-danger' : '' }}">
                            {{ $allocations->pluck('sub_component_name')->implode(', ') }}
                        </td>
                     

    <td  class="{{ $isReturned ? 'text-danger' : '' }}">
        {{ $latest->bag_issue_at 
            ? \Carbon\Carbon::parse($latest->bag_issue_at)->format('d M Y, h:i A')  
            : '-' }}
    </td>
                    @if($PatientJourney != null)
                        <td>
                         <div class="d-flex flex-column align-items-center gap-2">

        <a href="{{ route('patientIndex.showstiker1', [
            'company' => $company,
            'id' => $PatientJourney->id,
            'issue' => (string) $issueNo
        ]) }}"
        class="btn btn-success btn-sm fw-semibold text-center"
        style="width: 110px;"
        target="_blank">
            Issue Label
        </a>

        <a href="{{ route('patientIndex.showstiker2', [
            'company' => $company,
            'id' => $PatientJourney->id,
            'issue' => (string) $issueNo
        ]) }}"
        class="btn btn-warning btn-sm fw-semibold text-center"
        style="width: 110px;"
        target="_blank">
            CM Label
        </a>

        <a href="{{ route('patientIndex.isssue-report', [
            'company' => $company,
            'id' => $PatientJourney->id,
            'issue' => (string) $issueNo
        ]) }}"
        class="btn btn-primary btn-sm fw-semibold text-center"
        style="width: 110px;"
        target="_blank">
            Issue Report
        </a>

    </div>
                        </td>
                        @endif
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No issued bags found
                        </td>
                    </tr>
                    @endforelse
                @endif
                </tbody>
            </table>
        </div>



{{-- ================= WORKFLOW STATUS TABLE ================= --}}
<div class="card p-3 mb-3">

    <h5 style="font-weight:700; font-size:20px;">Workflow Status</h5>
    <hr>

    @php

        $stepNames = [
            1 => 'BG Testing',
            2 => 'BG Validation',
            3 => 'Bag Allocation',
            4 => 'CM Testing',
            5 => 'CM Validation',
            6 => 'Bag Issue',
            7 => 'Reports',
        ];

        // Existing allocations indexed by patient_component_id
        $allocationsMap = collect(
            optional($PatientJourney)->allocations ?? []
        )->keyBy('patient_component_id');

    @endphp

    <div class="table-responsive">
    <table class="table table-bordered align-middle">

        <thead class="table-warning">
            <tr>
                <th>Component</th>
                <th>Bag</th>
                <th>Status</th>
                <th>Current Stage</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

       @forelse($patient->components ?? [] as $component)

    @php

        // ===============================
        // CHECK CANCELLED COMPONENT
        // ===============================
       $isCancelled = strtolower(
    $component->p_component_status ?? ''
) === 'cancelled';

        // ===============================
        // GET ALLOCATION
        // ===============================
        $alloc = $allocationsMap[$component->id] ?? null;

        // 🚫 Hide issued entries completely
        if($alloc && strtolower($alloc->allocation_status) === 'issued') {
            continue;
        }

        // ===============================
        // DEFAULT VALUES
        // ===============================
        $status = $isCancelled ? 'cancelled' : 'requested';

        $step = 3;

        $bag = '-';

        // ===============================
        // IF ALLOCATION EXISTS
        // ===============================
        if($alloc){

            $status = strtolower(
                $alloc->allocation_status ?? $status
            );

            $step = (int)($alloc->allocation_step ?? 3);

            // redirect next step
            $step = ($step + 1) > 7 ? 7 : ($step + 1);

            $bag = $alloc->bagbarcode ?? '-';
        }

        // ===============================
        // STATUS COLORS
        // ===============================
        $statusClass = match($status){

            'cancelled' => 'text-danger',

            'returned'  => 'text-danger',

            'validated' => 'text-primary',

            'allocated' => 'text-warning',

            'requested' => 'text-dark',

            default => 'text-dark'
        };

    @endphp

    <tr>

        {{-- COMPONENT --}}
        <td class="{{ $statusClass }}">

            <b>
                {{ $component->component ?? $component->name }}
            </b>

        </td>

        {{-- BAG --}}
        <td class="{{ $statusClass }}">

            {{ $bag }}

        </td>

        {{-- STATUS --}}
        <td class="{{ $statusClass }}">

            @if($status === 'requested')

                <span class="badge bg-secondary uniform-badge-btn">
                    Requested
                </span>

            @elseif($status === 'allocated')

                <span class="badge bg-warning text-dark uniform-badge-btn">
                    Allocated
                </span>

            @elseif($status === 'validated')

                <span class="badge bg-primary uniform-badge-btn">
                    Validated
                </span>

            @elseif($status === 'returned')

                <span class="badge bg-danger uniform-badge-btn">
                    Returned
                </span>

            @elseif($status === 'cancelled')

                <span class="badge bg-danger uniform-badge-btn">
                    Cancelled
                </span>

            @else

                <span class="badge bg-dark uniform-badge-btn">
                    {{ ucfirst($status) }}
                </span>

            @endif

        </td>

        {{-- CURRENT STEP --}}
        <td>

            <span class="badge bg-info uniform-badge-btn text-dark">

                {{ $stepNames[$step] ?? '-' }}

            </span>

        </td>

        {{-- ACTION --}}
        <td>

            <div class="d-flex flex-column gap-2">

                {{-- OPEN STEP --}}
                @if(!$isCancelled)

                    <button type="button"
                        class="btn btn-primary uniform-badge-btn"
                        onclick="goToAllocationStep({{ $step }})">

                        Step {{ $step }}

                    </button>

                @endif

                {{-- CANCEL BUTTON --}}
                @if(
                    !in_array($status, [
                        'issued',
                        'returned',
                        'cancelled'
                    ])
                )

                    {{-- IF ALLOCATION EXISTS --}}
                    @if($alloc)

                        <button type="button"
                            class="btn btn-danger cancel_button uniform-badge-btn"
                            data-patient="{{ $alloc->patient_id }}"
                            data-bag-bar-code="{{ $alloc->bagbarcode }}"
                            data-patient-component-id="{{ $alloc->patient_component_id }}">

                            Cancel

                        </button>

                    @else

                        {{-- REQUESTED ONLY --}}
                        <button type="button"
                            class="btn btn-danger pre_cancel_button uniform-badge-btn"
                            data-patient-component-id="{{ $component->id }}">

                            Cancel

                        </button>

                    @endif

                @endif

            </div>

        </td>

    </tr>

@empty

    <tr>
        <td colspan="5" class="text-center text-muted">

            No workflow entries found

        </td>
    </tr>

@endforelse

        </tbody>

    </table>

</div>

    {{-- ================= FOOTER ================= --}}
 <div class="d-flex flex-wrap justify-content-end gap-3 mt-4">

    <!-- Back -->
    <button type="button"
        class="btn btn-secondary px-4 py-2 fw-semibold"
        onclick="prevSection('section6')">
        Back
    </button>

@if($PatientJourney && $issuedGroups->isNotEmpty())
    <!-- All Issue Labels -->
    <a href="{{ route('patientIndex.showstiker1', [
        'company' => $company,
        'id' => $PatientJourney->id ,
            'issue' => 'all'
    ]) }}"
    class="btn btn-success px-4 py-2 fw-semibold"
    target="_blank">
        All Issue Labels
    </a>

    <!-- All CM Labels -->
    <a href="{{ route('patientIndex.showstiker2', [
        'company' => $company,
        'id' => $PatientJourney->id,
            'issue' => 'all'
    ]) }}"
    class="btn btn-warning px-4 py-2 fw-semibold"
    target="_blank">
        All CM Labels
    </a>

    <!-- Full Issue Report -->
    <a href="{{ route('patientIndex.isssue-report', [
        'company' => $company,
        'id' => $PatientJourney->id,
            'issue' => 'all'
    ]) }}"
    class="btn btn-primary px-4 py-2 fw-semibold"
    target="_blank">
        Full Issue Report
    </a>
@endif
    <!-- Complete -->
    <button type="button"
        class="btn btn-success px-4 py-2 fw-semibold"
        onclick="completeStatus('{{ $PatientJourney->id ?? '' }}')">
        Mark as Completed
    </button>

</div>

</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <x-footer />
        </div>
    </div>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- ✅ JavaScript (Start) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-fill logic for Blood Issue
$(document).on('input change', '.bag-input', function() {
    let input = $(this);
    let val = input.val().trim();
    let expected = input.data('expected');
    let infoField = input.closest('.row').find('.component-info');
    
    if(val === expected && val !== "") {
        let comp = input.data('component');
        let vol = input.data('volume');
        infoField.val(comp + " - " + vol + " ml");
    } else {
        infoField.val("");
    }
});


    function goToAllocationStep(stepNumber)
    {
        // remove active class from all sections
        document.querySelectorAll('.section').forEach(sec => {
            sec.classList.remove('active');
        });

        // find target section
        const target = document.querySelector(
            `.section[data-step="${stepNumber}"]`
        );

        if(target)
        {
            target.classList.add('active');

            // update hidden current step
            document.getElementById('current_step').value = stepNumber;

            // update stepper UI
            updateStepper();

            // smooth scroll
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

</script>

    <script>
        document.querySelectorAll('.bag-input').forEach(function (input) {

            input.addEventListener('keyup', function () {

                let expected = this.dataset.expected
                    .replace(/[-\s]/g, '')
                    .toUpperCase();

                let typed = this.value
                    .replace(/[-\s]/g, '')
                    .toUpperCase();

                let error = this.parentElement.querySelector('.bag-error');

                if (typed === expected) {

                    error.style.display = 'none'
                    this.classList.remove('is-invalid')
                    this.classList.add('is-valid')

                } else {

                    error.style.display = 'block'
                    this.classList.remove('is-valid')
                    this.classList.add('is-invalid')

                }

            });

        });
        function checkBagVolumeValid() {
            let grouped = {};

            // Group required volumes by bagbarcode
            $('.component-row').each(function () {

                let bag = $(this).find('.bagbarcode-input').val();
                let available = parseFloat($(this).find('.avl-vol-input').val() || 0);
                let required = parseFloat($(this).find('.required-volume').val() || 0);

                if (!bag) return; // skip rows without selected bag

                if (!grouped[bag]) {
                    grouped[bag] = { available: available, required: 0 };
                }

                grouped[bag].required += required;
            });

            // Validate combined volume per bag
            for (let bag in grouped) {
                if (grouped[bag].required > grouped[bag].available) {
                    return {
                        ok: false,
                        bag: bag,
                        required: grouped[bag].required,
                        available: grouped[bag].available
                    };
                }
            }

            return { ok: true };
        }


        /* ==============================================
           STEP NAVIGATION + SAVE BUTTONS
           ============================================== */

        // Global navigation (Next / Back)
        // window.nextSection = function(nextId) {
        //     const currentSection = document.querySelector(".section.active");
        //     if (!currentSection) return;
        //     const currentStep = currentSection.dataset.step;

        //     // Save current step before moving on
        //     saveStepAndNext(currentSection.id, nextId);
        // };
        // window.nextSection = function (nextId) {

        //     const currentSection = document.querySelector(".section.active");
        //     if (!currentSection) return;

        //     const currentStep = parseInt(currentSection.dataset.step);

        //     // ✅ ONLY RUN VOLUME CHECK WHEN GOING FROM SECTION 3 → SECTION 4
        //     if (currentStep === 3 && nextId === 'section4') {

        //         const volumeCheck = checkBagVolumeValid();

        //         if (!volumeCheck.ok) {
        //             Swal.fire({
        //                 icon: "error",
        //                 title: "Bag Volume Not Sufficient",
        //                 html: `
        //     <b>Bag:</b> ${volumeCheck.bag}<br>
        //     <b>Required:</b> ${volumeCheck.required} ml<br>
        //     <b>Available:</b> ${volumeCheck.available} ml<br><br>
        //     Please choose another bag.
        // `,
        //             });
        //             return; // stop navigation
        //         }

        //     }

        //     // Proceed normally for all other sections
        //     saveStepAndNext(currentSection.id, nextId);
        // };
        
//         window.nextSection = function (nextId) {

//     const currentSection = document.querySelector(".section.active");
//     if (!currentSection) return;

//     const currentStep = parseInt(currentSection.dataset.step);

//     // ✅ STEP 3 VALIDATION
//     if (currentStep === 3 && nextId === 'section4') {

//         let hasExistingAllocation = false;
//         let hasNewSelection = false;

//         // Check existing allocated bags
//         $('.component-row').each(function () {

//             let existingBag = $(this).find('.bag-select').val();

//             if (existingBag && existingBag !== '') {
//                 hasExistingAllocation = true;
//             }
//         });

//         // Check current selections
//         $('.component-row').each(function () {

//             let selectedBag = $(this).find('.bag-select').val();

//             if (selectedBag && selectedBag !== '') {
//                 hasNewSelection = true;
//             }
//         });

//         // ❌ No old allocation + no new selection
//         if (!hasExistingAllocation && !hasNewSelection) {

//             Swal.fire({
//                 icon: "error",
//                 title: "Blood Bag Required",
//                 text: "Please allocate at least one blood bag before proceeding."
//             });

//             return;
//         }

//         // ✅ Volume validation only if bag selected
//         if (hasNewSelection) {

//             const volumeCheck = checkBagVolumeValid();

//             if (!volumeCheck.ok) {

//                 Swal.fire({
//                     icon: "error",
//                     title: "Bag Volume Not Sufficient",
//                     html: `
//                         <b>Bag:</b> ${volumeCheck.bag}<br>
//                         <b>Required:</b> ${volumeCheck.required} ml<br>
//                         <b>Available:</b> ${volumeCheck.available} ml
//                     `,
//                 });

//                 return;
//             }
//         }
//     }

//     // Continue
//     saveStepAndNext(currentSection.id, nextId);
// };

// window.nextSection = function (nextId) {

//     const currentSection = document.querySelector(".section.active");
//     if (!currentSection) return;

//     const currentStep = parseInt(currentSection.dataset.step);

//     // ✅ STEP 3 VALIDATION
//     if (currentStep === 3 && nextId === 'section4') {

//         let hasExistingAllocation = false;
//         let hasNewSelection = false;

//         // ===============================
//         // CHECK ALREADY ALLOCATED BAGS
//         // ===============================
//         $('.allocated-bag-row').each(function () {

//             let status = $(this).data('status');

//             if (
//                 status === 'allocated' ||
//                 status === 'validated' ||
//                 status === 'issued'
//             ) {
//                 hasExistingAllocation = true;
//             }
//         });

//         // ===============================
//         // CHECK CURRENT NEW SELECTIONS
//         // ===============================
//         $('.component-row').each(function () {

//             let selectedBag = $(this).find('.bag-select').val();

//             if (selectedBag && selectedBag !== '') {
//                 hasNewSelection = true;
//             }
//         });

//         // ❌ IF NOTHING EXISTS + NOTHING SELECTED
//         if (!hasExistingAllocation && !hasNewSelection) {

//             Swal.fire({
//                 icon: "error",
//                 title: "Blood Bag Required",
//                 text: "Please allocate at least one blood bag before proceeding."
//             });

//             return;
//         }

//         // ===============================
//         // VOLUME VALIDATION
//         // ===============================
//         if (hasNewSelection) {

//             const volumeCheck = checkBagVolumeValid();

//             if (!volumeCheck.ok) {

//                 Swal.fire({
//                     icon: "error",
//                     title: "Bag Volume Not Sufficient",
//                     html: `
//                         <b>Bag:</b> ${volumeCheck.bag}<br>
//                         <b>Required:</b> ${volumeCheck.required} ml<br>
//                         <b>Available:</b> ${volumeCheck.available} ml
//                     `,
//                 });

//                 return;
//             }
//         }
//     }

//     // Continue next step
//     saveStepAndNext(currentSection.id, nextId);
// };

window.nextSection = function (nextId) {

    const currentSection = document.querySelector(".section.active");
    if (!currentSection) return;

    const currentStep = parseInt(currentSection.dataset.step);

    // ✅ STEP 3 VALIDATION
    if (currentStep === 3 && nextId === 'section4') {

        let hasExistingAllocation = false;
        let hasNewSelection = false;
        let invalidVolumeRow = null;

        // ===============================
        // CHECK ALREADY ALLOCATED BAGS
        // ===============================
        $('.allocated-bag-row').each(function () {

            let status = $(this).data('status');

            if (
                status === 'allocated' ||
                status === 'validated' ||
                status === 'issued'
            ) {
                hasExistingAllocation = true;
            }
        });

        // ===============================
        // CHECK CURRENT NEW SELECTIONS
        // ===============================
        $('.component-row').each(function () {

            let selectedBag = $(this).find('.bag-select').val();

            if (selectedBag && selectedBag !== '') {

                hasNewSelection = true;

                // ✅ CHECK REQUIRED VOLUME
                let volume = parseFloat(
                    $(this).find('.required-volume').val()
                ) || 0;

                // ❌ INVALID VOLUME
                if (volume <= 0) {

                    invalidVolumeRow = {
                        component: $(this)
                            .find('input[name*="[name]"]')
                            .val(),

                        bag: $(this)
                            .find('.bag-select option:selected')
                            .text()
                    };

                    return false; // break loop
                }
            }
        });

        // ❌ NO BAG ALLOCATED
        if (!hasExistingAllocation && !hasNewSelection) {

            Swal.fire({
                icon: "error",
                title: "Blood Bag Required",
                text: "Please allocate at least one blood bag before proceeding."
            });

            return;
        }

        // ❌ INVALID VOLUME
        if (invalidVolumeRow) {

            Swal.fire({
                icon: "error",
                title: "Invalid Volume",
                html: `
                    <div style="text-align:left">
                        <b>Selected Bag:</b><br>
                        ${invalidVolumeRow.bag}<br><br>

                        <b>Component:</b><br>
                        ${invalidVolumeRow.component}<br><br>

                        Your volume is incorrect.  
                        Please correct the volume before proceeding.
                    </div>
                `
            });

            return;
        }

        // ===============================
        // BAG TOTAL VOLUME VALIDATION
        // ===============================
        if (hasNewSelection) {

            const volumeCheck = checkBagVolumeValid();

            if (!volumeCheck.ok) {

                Swal.fire({
                    icon: "error",
                    title: "Bag Volume Not Sufficient",
                    html: `
                        <b>Bag:</b> ${volumeCheck.bag}<br>
                        <b>Required:</b> ${volumeCheck.required} ml<br>
                        <b>Available:</b> ${volumeCheck.available} ml
                    `,
                });

                return;
            }
        }
    }

    // ✅ Continue next step
    saveStepAndNext(currentSection.id, nextId);
};
        window.prevSection = function (prevId) {
            goToSection(prevId);
        };

        // Move to specific section (helper)
        function goToSection(sectionId) {
            document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
            const next = document.getElementById(sectionId);
            if (next) {
                next.classList.add("active");
                document.getElementById("current_step").value = next.dataset.step;
                updateStepper();
                next.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // AJAX save for each step
        function saveStepAndNext(currentStepId, nextStepId) {
            const form = document.getElementById('bloodTestForm');
            const formData = new FormData(form);
            const token = form.querySelector('input[name="_token"]').value;

            const currentStep = document.getElementById(currentStepId).dataset.step;
            formData.set('current_step', currentStep);

            $.ajax({
                url: form.action,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { "X-CSRF-TOKEN": token },
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: response.message || `Step ${currentStep} saved successfully!`,
                            showConfirmButton: false,
                            timer: 900
                        });

                        goToSection(nextStepId);
                        location.reload();


                    } else {
                        Swal.fire("Error", response.message || "Could not save step data", "error");
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $('.text-danger').remove(); // remove previous errors

                        $.each(errors, function (field, messages) {

                            let htmlName = field.replace(/\.(\w+)/g, '[$1]');

                            let input = $('[name="' + htmlName + '"]');

                            if (input.length) {

                                // If SELECT2 → place error after its visible UI
                                if (input.hasClass('select2-hidden-accessible')) {

                                    let container = input.next('.select2');

                                    container.after(
                                        '<small class="text-danger d-block">' + messages[0] + '</small>'
                                    );
                                }
                                else {
                                    input.after(
                                        '<small class="text-danger d-block">' + messages[0] + '</small>'
                                    );
                                }
                            }
                        });

                        Swal.fire("Validation Error", "Please fix the highlighted fields.", "error");
                    }
                    else {
                        let msg = xhr.responseJSON?.message || "Something went wrong";
                        Swal.fire("Error", msg, "error");
                    }
                }


            });

        }

        // Update stepper UI
        function updateStepper() {
            const sections = document.querySelectorAll('.section');
            const stepperItems = document.querySelectorAll('.stepper-item');
            const activeIndex = [...sections].findIndex(s => s.classList.contains('active'));
            stepperItems.forEach((step, i) => {
                step.classList.remove('active', 'completed');
                if (i < activeIndex) step.classList.add('completed');
                if (i === activeIndex) step.classList.add('active');
            });
        }

        // On page load â€“ activate current step
        document.addEventListener('DOMContentLoaded', function () {
            const currentStep = parseInt(document.getElementById("current_step").value || 1);
            document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
            const activeSection = document.querySelector(`.section[data-step="${currentStep}"]`);
            if (activeSection) activeSection.classList.add('active');
            updateStepper();
        });

        /* ==============================================
           FINAL STEP: BAG ISSUE SUBMIT
           ============================================== */


        function submitBagIssue() {

            const form = document.getElementById("bloodTestForm");
            const formData = new FormData(form);
            const token = form.querySelector('input[name="_token"]').value;

            // -------------------------------
            // 1️⃣ PATIENT VALIDATION
            // -------------------------------
            const patientInput = document.getElementById("bag_patient_id");
            if (!patientInput || !patientInput.value.trim()) {
                return Swal.fire("Error", "Patient is required", "error");
            }
            formData.set("bag_issue[patient_id]", patientInput.value.trim());


            // -------------------------------
            // 2️⃣ COLLECT & VALIDATE EACH ALLOCATION ROW
            // -------------------------------
            const cards = document.querySelectorAll('#section6-container .card');
            let hasValidBag = false;
            let invalidBag = false;
            let visualMissing = false;
            let invalidInspection = false;

            cards.forEach((card, i) => {
                const bagInput = card.querySelector('input[name*="[bag_number]"]');
                const visualSelect = card.querySelector('select[name*="[visual_inspection]"]');
                const issueDateInput = card.querySelector('input[name*="[issue_date]"]');
                const allocIdInput = card.querySelector('input[name*="[allocation_id]"]');

                if (!bagInput) return;

                const typedRaw = bagInput.value.trim();
                const placeholderRaw = (bagInput.placeholder || "").trim();

                // Skip if blank
                if (typedRaw === "") return;

                const typed = typedRaw.replace(/[-\s]/g, "").toUpperCase();
                const expected = placeholderRaw.replace(/[-\s]/g, "").toUpperCase();

                if (typed !== expected) {
                    invalidBag = true;
                    bagInput.style.border = "2px solid red";
                } else {
                    bagInput.style.border = "";
                    hasValidBag = true;
                }

                const visualValue = visualSelect ? visualSelect.value.trim() : "";
                if (visualValue === "") {
                    visualMissing = true;
                    if (visualSelect) visualSelect.style.border = "2px solid red";
                } else if (visualValue !== "all") {
                    invalidInspection = true;
                    if (visualSelect) visualSelect.style.border = "2px solid red";
                } else if (visualSelect) {
                    visualSelect.style.border = "";
                }

                // Explicitly set each field on formData to avoid missed or duplicate keys
                if (allocIdInput && allocIdInput.value) {
                    formData.set(`bag_issue[allocations][${i}][allocation_id]`, allocIdInput.value);
                }
                formData.set(`bag_issue[allocations][${i}][bag_number]`, typedRaw);
                if (visualValue) {
                    formData.set(`bag_issue[allocations][${i}][visual_inspection]`, visualValue);
                }
                if (issueDateInput && issueDateInput.value) {
                    formData.set(`bag_issue[allocations][${i}][issue_date]`, issueDateInput.value);
                }
            });

            // ❌ Wrong bag entered
            if (invalidBag) {
                return Swal.fire(
                    "Error",
                    "Invalid bag number entered. Please type the exact barcode shown.",
                    "error"
                );
            }

            // ❌ If no bag entered
            if (!hasValidBag) {
                return Swal.fire("Error", "At least one bag number is required", "error");
            }

            if (visualMissing) {
                return Swal.fire(
                    "Error",
                    "Visual inspection is required for issued bags",
                    "error"
                );
            }

            if (invalidInspection) {
                return Swal.fire(
                    "Warning",
                    "Only bags with 'All' inspection can be issued",
                    "warning"
                );
            }



            // -------------------------------
            // 4️⃣ AJAX SUBMIT
            // -------------------------------
            $.ajax({
                url: form.action,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { "X-CSRF-TOKEN": token },
                success: function (data) {
                    Swal.fire({
                        icon: "success",
                        title: data.message || "Bag Issue completed successfully!",
                        showConfirmButton: false,
                        timer: 1000
                    });
                    setTimeout(() => location.reload(), 1000);
                },
                error: function (xhr) {
                    Swal.fire(
                        "Error",
                        xhr.responseJSON?.message || "Could not save step data",
                        "error"
                    );
                }
            });
        }



        function completeStatus(patientId) {
            // Extract 'company' segment dynamically from URL
            const company = @json($company);

            $.ajax({
                url: `/${company}/testing-serology/patientjourneycomplete/${patientId}/complete`,
                type: "POST",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') },
                success: function (data) {
                    if (data.success) {
                        Swal.fire({
                            icon: "success",
                            title: data.message,
                            showConfirmButton: false,
                            timer: 1000
                        });
                        if (data.redirect) {
                            setTimeout(() => {
                                window.location.href = data.redirect;
                            }, 1000);
                        }
                    } else {
                        Swal.fire("Error", data.message, "error");
                    }
                },
                error: function (xhr) {
                    let message = xhr.responseJSON?.message || "Could not update status";
                    Swal.fire("Error", message, "error");
                }
            });
        }

    </script>



    <script>

        const bloodGroupData = {
            "A+": { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "A-": { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

            "B+": { anti_a: "0", anti_b: "+", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "NA", anti_h: "NA", a_cell: "+", b_cell: "0", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "B-": { anti_a: "0", anti_b: "+", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "NA", anti_h: "NA", a_cell: "+", b_cell: "0", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

            "AB+": { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "AB-": { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

            "O+": { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "+", anti_d2: "+", anti_a1: "NA", anti_h: "+", a_cell: "+", b_cell: "+", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "O-": { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "0", anti_d2: "0", anti_a1: "NA", anti_h: "+", a_cell: "+", b_cell: "+", o_cell: "+", igg_m: "0", igg_m1: "0", igg_m2: "0" },

            "BomO+": { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "+", anti_d2: "+", anti_a1: "NA", anti_h: "0", a_cell: "+", b_cell: "+", o_cell: "+", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "BomO-": { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "0", anti_d2: "0", anti_a1: "NA", anti_h: "0", a_cell: "+", b_cell: "+", o_cell: "+", igg_m: "0", igg_m1: "0", igg_m2: "0" },

            "A2B+": { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "A2B-": { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

            "A2+": { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

            "A2-": { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" }
        };


        // Function to set dropdown value
        function setDropdownValue(selectName, value) {
            let select = document.querySelector(`select[name="${selectName}"]`);
            if (select) select.value = value;
        }

        // Auto-fill dropdowns on blood group change
        document.querySelector('select[name="blood_group"]').addEventListener('change', function () {
            const group = this.value;
            if (bloodGroupData[group]) {
                let data = bloodGroupData[group];

                // Fill cell grouping
                setDropdownValue("cell[anti_a]", data.anti_a);
                setDropdownValue("cell[anti_b]", data.anti_b);
                setDropdownValue("cell[anti_ab]", data.anti_ab);
                setDropdownValue("cell[anti_d1]", data.anti_d1);
                setDropdownValue("cell[anti_d2]", data.anti_d2);
                setDropdownValue("cell[anti_a1]", data.anti_a1);
                setDropdownValue("cell[anti_h]", data.anti_h);

                // Fill Weak D
                setDropdownValue("weakd[igg_m1]", data.igg_m1);
                setDropdownValue("weakd[igg_m2]", data.igg_m2);
                setDropdownValue("weakd[igg_m]", data.igg_m);

                // Fill reverse grouping
                setDropdownValue("reverse[a_cell]", data.a_cell);
                setDropdownValue("reverse[b_cell]", data.b_cell);
                setDropdownValue("reverse[o_cell]", data.o_cell);
            }
        });
    </script>



    <script>

        $(document).ready(function () {

            // ============ MAKE DROPDOWNS SEARCHABLE ============
            $('#blood_bottle').select2({
                placeholder: "-- Select Blood bag --",
                allowClear: false, // no clear (×) icon
                width: '100%',
                dropdownParent: $('#blood_bottle').closest('.form-group'),
                minimumResultsForSearch: 0 // keep search input always visible
            });

            // Keep "-- Select Blood bag --" option visible at all times
            $('#blood_bottle').on('select2:open', function () {
                let $select = $(this);
                // Target only this dropdown’s results, not others
                let $dropdown = $('.select2-container--open .select2-results');

                setTimeout(() => {
                    if ($dropdown.find('.select2-clear-option').length === 0) {
                        $dropdown.prepend(`
                <li class="select2-results__option select2-clear-option blood-bag-clear-option"
                    role="option" data-select2-id="clear-option">
                    -- Select Blood bag --
                </li>
            `);

                        // Handle click → clear value
                        $dropdown.on('click', '.blood-bag-clear-option', function () {
                            $select.val('').trigger('change');
                            $select.select2('close');
                        });
                    }
                }, 0);
            });
            $('#validated_patient').select2({
                placeholder: "-- Select Patient --",
                allowClear: true,
                width: '100%',
                dropdownParent: $('#validated_patient').closest('.form-group')
            });

            // ============ ALLOCATION LOGIC ============
            const bagSelect = $('#blood_bottle');
            const infoDiv = $('#bag_allocation_info');
            const mbVolSpan = $('#selected_mb_vol');
            const tableWrapper = $('#sub_component_table_wrapper');
            const totalVolumeSpan = $('#total_sub_volume');
            const volumeError = $('#volume_error');
            const tbody = $('#sub_component_table tbody');
            const radios = $('input[name="allocation_type"]');

            let availableVol = 0, bagBarcode = '', componentName = '';

            function getLetterSuffix(index) {
                let result = '';
                index += 1;
                while (index > 0) {
                    let mod = (index - 1) % 26;
                    result = String.fromCharCode(65 + mod) + result;
                    index = Math.floor((index - 1) / 26);
                }
                return result;
            }

            function updateTotalVolume() {
                let total = 0;
                $('.sub_volume_input').each(function () {
                    total += parseFloat($(this).val()) || 0;
                });
                totalVolumeSpan.text(total.toFixed(2));
                const remaining = availableVol - total;
                volumeError.toggle(remaining < 0);
                mbVolSpan.text(`${availableVol} ml (Remaining: ${remaining < 0 ? 0 : remaining} ml)`);
            }

            function addSubComponentRow(index, name = '', volume = '') {
                const suffix = getLetterSuffix(index);
                const defaultName = name || `${bagBarcode}-${componentName}-${suffix}`;
                const row = $(`
            <tr>
                <td><input type="text" name="sub_component_name[]" value="${defaultName}" class="form-control sub_name_input" required></td>
                <td><input type="number" name="sub_component_volume[]" value="${volume}" class="form-control sub_volume_input" min="0" required></td>
                <td><button type="button" class="btn btn-dark btn-sm remove_row"><i class="fa fa-times text-white"></i></button></td>
            </tr>
        `);
                tbody.append(row);

                row.find('.sub_volume_input').on('input', updateTotalVolume);
                row.find('.remove_row').on('click', function () {
                    row.remove();
                    updateTotalVolume();
                });
            }

            function populateSubRows(subs) {
                tbody.empty();
                if (subs && subs.length) {
                    subs.forEach((sub, i) => addSubComponentRow(i, sub.name, sub.volume || sub.vol));
                } else {
                    addSubComponentRow(0);
                }
                updateTotalVolume();
            }

            bagSelect.on('change', function () {
                const selected = this.selectedOptions[0];
                if (!selected || !selected.value) {
                    infoDiv.hide();
                    return;
                }

                availableVol = parseFloat(selected.dataset.componentAvl_vol) || parseFloat(selected.dataset.componentMb_vol) || 0;
                bagBarcode = selected.dataset.componentBagbarcode || '';
                componentName = selected.dataset.component || '';
                infoDiv.show();
                mbVolSpan.text(`${availableVol} ml`);

                if (window.prefillData?.patientComponents?.length) {
                    $('input[name="allocation_type"][value="split"]').prop('checked', true);
                    tableWrapper.show();
                    const subs = window.prefillData.patientComponents.map(pc => ({
                        name: `${bagBarcode}-${pc.name}`,
                        volume: pc.volume
                    }));
                    populateSubRows(subs);
                } else {
                    const allocType = $('input[name="allocation_type"]:checked').val();
                    tableWrapper.toggle(allocType === 'split');
                    if (allocType === 'split') populateSubRows([]);
                }

                updateTotalVolume();
            });

            radios.on('change', function () {
                if (this.value === 'split') {
                    tableWrapper.show();
                    populateSubRows([]);
                } else {
                    tableWrapper.hide();
                }
            });

            // --- PREFILL for existing allocations
            if (window.prefillData?.bagId) {
                bagSelect.val(window.prefillData.bagId).trigger('change');
                const allocType = window.prefillData.allocationType;
                $(`input[name="allocation_type"][value="${allocType}"]`).prop('checked', true);
                if (allocType === 'split') {
                    infoDiv.show();
                    tableWrapper.show();
                    populateSubRows(window.prefillData.subs);
                }
            }
        });
    </script>

</body>