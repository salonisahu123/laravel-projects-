<style>
/* Clean, compact headers */
.section-title {
    font-size: 15px !important;
    font-weight: 600 !important;
    margin-top: 15px;
    margin-bottom: 8px;
    color: #333;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 4px;
}
.sub-heading {
    font-size: 14px !important;
    font-weight: 600 !important;
    margin-bottom: 4px;
    color: #555;
    margin-top: 5px;
}

/* Sizing specific to content */
.input-sm-content {
    height: 30px !important;
    padding: 2px 6px !important;
    font-size: 13px !important;
}

/* Very tiny width for +, 0, NA */
.input-micro {
    width: 65px !important;
    min-width: 65px !important;
}

/* Medium width for Date/Time/Patient Age */
.input-medium {
    width: 140px !important;
}

/* Flex grouping for rows */
.inline-group {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: flex-start;
}

.inline-item {
    display: flex;
    flex-direction: column;
}
.inline-item label {
    font-size: 13px !important;
    margin-bottom: 2px !important;
    font-weight: 500;
}
</style>

<h4 class="section-title" style="margin-top:0;">Blood Group Validation</h4>

<!-- METHOD + BLOOD GROUP -->
<div class="inline-group mb-3">
    <div class="inline-item" style="width: 200px;">
        <label>Patient Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control input-sm-content" readonly value="{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}">
    </div>
    <div class="inline-item input-medium">
        <label>Age <span class="text-danger">*</span></label>
        <input type="text" class="form-control input-sm-content" readonly value="{{ $patient->age }} {{ $patient->age_unit }}">
    </div>
    <div class="inline-item input-medium">
        <label>Method</label>
        <input type="text" class="form-control input-sm-content" readonly value="{{ $PatientJourney->method ?? '' }}">
    </div>
    <div class="inline-item" style="width: 180px;">
        <label>Blood Group</label>
        <select class="form-select input-sm-content" disabled>
            @php
                $bg_options = [
                    "A+"=>"A Rh Positive","A-"=>"A Rh Negative","B+"=>"B Rh Positive",
                    "B-"=>"B Rh Negative","AB+"=>"AB Rh Positive","AB-"=>"AB Rh Negative",
                    "O+"=>"O Rh Positive","O-"=>"O Rh Negative","A"=>"A Rh Du Positive",
                    "BomO+"=>"Bom O Rh Positive","BomO-"=>"Bom O Rh Negative",
                    "A2B+"=>"A2B Rh Positive","A2B-"=>"A2B Rh Negative",
                    "A2+"=>"A2 Rh Positive","A2-"=>"A2 Rh Negative"
                ];
            @endphp
            <option value="">-- Select --</option>
            @foreach($bg_options as $val => $label)
                <option value="{{ $val }}" {{ ($PatientJourney->blood_group ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @if($patient->request_type == 'NEONATE')
    <div class="inline-item" style="width: 180px;">
        <label>Mother Blood Group</label>
        <select class="form-select input-sm-content" disabled>
            <option value="">-- Select --</option>
            @foreach($bg_options as $val => $label)
                <option value="{{ $val }}" {{ ($PatientJourney->mother_blood_group ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @endif
</div>

<!-- CELL GROUPING (Single Row) -->
<h4 class="section-title">Cell Grouping</h4>
<div class="inline-group mb-3">
    @foreach(['anti_a','anti_b','anti_ab','anti_d1','anti_d2','anti_a1','anti_h'] as $cell)
    <div class="inline-item">
        <label>{{ strtoupper(str_replace('_',' ', $cell)) }}</label>
        <input type="text" class="form-control input-sm-content input-micro" readonly value="{{ $PatientJourney?->$cell }}">
    </div>
    @endforeach
</div>

<!-- WEAK D + REVERSE (Single Row combined) -->
<div class="inline-group mb-0" style="gap: 95px;">
    <!-- Weak D Container -->
    <div>
        <h5 class="sub-heading">Weak D</h5>
        <div class="inline-group">
            @foreach(['igg_m1','igg_m2','igg_m'] as $w)
            <div class="inline-item">
                <label>{{ strtoupper(str_replace('_',' ', $w)) }}</label>
                <input type="text" name="validate[weakd][{{ $w }}]" class="form-control input-sm-content input-micro" readonly value="{{ old('blood_group.weakd.'.$w, $donorJourney->$w ?? $PatientJourney?->$w) }}">
            </div>
            @endforeach
        </div>
    </div>
    <!-- Reverse Grouping Container -->
    <div>
        <h5 class="sub-heading">Reverse Grouping</h5>
        <div class="inline-group">
            @foreach(['a_cell','b_cell','o_cell'] as $rev)
            <div class="inline-item">
                <label>{{ strtoupper(str_replace('_',' ', $rev)) }}</label>
                <input type="text" name="validate[reverse][{{ $rev }}]" class="form-control input-sm-content input-micro" readonly value="{{ old('blood_group.reverse.'.$rev, $PatientJourney?->$rev) }}">
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- ANTI BODY SCREEN -->
@php
    $opt = $PatientJourney->antibody_option ?? old('antibody_option');
@endphp
<div class="d-flex align-items-center mb-2 mt-4" style="border-bottom: 1px solid #eaeaea; padding-bottom: 4px;">
    <h5 class="sub-heading mb-0" style="margin-top:0; margin-right: 20px;">Anti Body Screen</h5>
    <div class="d-inline-flex align-items-center">
        <label class="form-check-inline mb-0" style="font-size:13px; font-weight:500; cursor:pointer; margin-right: 20px;">
            <input type="radio" id="antibody_one_radio" class="form-check-input" name="antibody_option" value="one" disabled style="margin-right: 5px; margin-top:2px;" {{ $opt=='one' ? 'checked' : '' }}>
            One
        </label>
        <label class="form-check-inline mb-0" style="font-size:13px; font-weight:500; cursor:pointer;">
            <input type="radio" id="antibody_three_radio" class="form-check-input" name="antibody_option" value="three" disabled style="margin-right: 5px; margin-top:2px;" {{ $opt=='three' ? 'checked' : '' }}>
            Three
        </label>
    </div>
</div>

<div id="antibody-dropdowns" class="mb-3" style="{{ $opt ? 'display:block':'display:none' }}">
    <!-- ONE -->
    <div id="dropdown-one" style="{{ $opt=='one' ? 'display:block' : 'display:none' }}">
        <div class="inline-group">
            <div class="inline-item">
                <input type="text" class="form-control input-sm-content input-micro" readonly value="{{ $PatientJourney->antibody_1 ?? '-' }}">
            </div>
        </div>
    </div>
    <!-- THREE -->
    <div id="dropdown-three" style="{{ $opt=='three' ? 'display:block' : 'display:none' }}">
        <div class="inline-group">
            @for($i=1;$i<=3;$i++)
            <div class="inline-item">
                <input type="text" class="form-control input-sm-content input-micro" readonly value="{{ $PatientJourney->{'antibody_'.$i} ?? '-' }}">
            </div>
            @endfor
        </div>
    </div>
</div>

<h4 class="section-title">Date, Time & Remark</h4>
<div class="inline-group mb-2">
    <div class="inline-item input-medium">
        <label>Date</label>
        <input type="date" class="form-control input-sm-content" readonly value="{{ $PatientJourney->date ?? date('Y-m-d') }}">
    </div>
    <div class="inline-item" style="width: 100px;">
        <label>Time</label>
        <input type="time" class="form-control input-sm-content" readonly value="{{ $PatientJourney->time ?? date('H:i') }}">
    </div>
    <div class="inline-item" style="flex: 1; min-width: 250px;">
        <label>Remark</label>
        <input type="text" class="form-control input-sm-content" readonly value="{{ $PatientJourney->remark ?? '' }}">
    </div>
</div>

@php
    $validatedBy = $PatientJourney->validatedBy?->name ?? Auth::user()->name;
    $validationDate = $PatientJourney->validated_date ?? date('Y-m-d');
    $validationTime = $PatientJourney->validated_time ?? date('H:i');
@endphp
<h4 class="section-title">Validation Details</h4>
<div class="inline-group mb-2">
    <div class="inline-item" style="width: 180px;">
        <label>Validated By</label>
        <input type="text" class="form-control input-sm-content" readonly value="{{ $validatedBy }}">
        <input type="hidden" name="validated_by" value="{{ Auth::id() }}">
    </div>
    <div class="inline-item input-medium">
        <label>Validation Date</label>
        <input type="date" name="validated_date" class="form-control input-sm-content" readonly value="{{ $validationDate }}">
    </div>
    <div class="inline-item input-medium">
        <label>Validation Time</label>
        <input type="time" name="validated_time" class="form-control input-sm-content" readonly value="{{ $validationTime }}">
    </div>
</div>
