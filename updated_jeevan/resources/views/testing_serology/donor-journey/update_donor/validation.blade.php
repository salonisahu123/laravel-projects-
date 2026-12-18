@php
// Mapping of blood group codes to full labels
$bloodGroups = [
    'A+' => 'A Rh Positive',
    'A-' => 'A Rh Negative',
    'B+' => 'B Rh Positive',
    'B-' => 'B Rh Negative',
    'AB+' => 'AB Rh Positive',
    'AB-' => 'AB Rh Negative',
    'O+' => 'O Rh Positive',
    'O-' => 'O Rh Negative',
    'A'  => 'A Rh Du Positive',
    'BomO+'  => 'Bom O Rh Positive',
    'BomO-'  => 'Bom O Rh Negative',
    'A2B+'  => 'A2B Rh Positive',
    'A2B-'  => 'A2B Rh Negative',
    'A2+'  => 'A2 Rh Positive',
    'A2-'  => 'A2 Rh Negative',
];

// Default validation date/time if not already set
$validateDate = !empty($donorJourney->blood_group_validate_date) ? \Carbon\Carbon::parse($donorJourney->blood_group_validate_date)->format('Y-m-d') : date('Y-m-d');
$validateTime = !empty($donorJourney->blood_group_validate_time) ? \Carbon\Carbon::parse($donorJourney->blood_group_validate_time)->format('H:i') : date('H:i');
@endphp

<!-- ================= Blood Group Validation ================= -->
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

<div class="card shadow-sm mb-4 p-3 border-0">
    <h4 class="section-title" style="margin-top:0;">Blood Group Validation</h4>

    <!-- METHOD + BLOOD GROUP -->
    <div class="inline-group mb-3">
        <div class="inline-item" style="width: 200px;">
            <label>Donor Name</label>
            <input type="text" name="validate[donor_name]" class="form-control input-sm-content" readonly value="{{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}">
        </div>
        <div class="inline-item input-medium">
            <label>Unique No</label>
            <input type="text" name="validate[donor_id]" class="form-control input-sm-content" readonly value="{{ $donor->unique_number }}">
        </div>
        <div class="inline-item input-medium">
            <label>Method</label>
            <input type="text" name="validate[method]" class="form-control input-sm-content" readonly value="{{ old('blood_group.method', $donorJourney->method ?? '') }}">
        </div>
        <div class="inline-item" style="width: 180px;">
            <label>Blood Group</label>
            <input type="text" name="validate[blood_group]" class="form-control input-sm-content" readonly value="{{ old('blood_group.blood_group', $bloodGroups[$donorJourney->blood_group] ?? $donorJourney->blood_group ?? '') }}">
        </div>
        <div class="inline-item" style="min-width: 170px;">
            <label>Tested Date & Time</label>
            <input type="text" class="form-control input-sm-content bg-light" readonly value="{{ !empty($donorJourney->blood_group_date) ? \Carbon\Carbon::parse($donorJourney->blood_group_date)->format('d-M-Y') : '-' }} {{ !empty($donorJourney->blood_group_time) ? \Carbon\Carbon::parse($donorJourney->blood_group_time)->format('h:i A') : '' }}">
        </div>
    </div>

    <!-- CELL GROUPING -->
    <h4 class="section-title">Cell Grouping</h4>
    <div class="inline-group mb-3">
        @foreach(['anti_a','anti_b','anti_ab','anti_d1','anti_d2','anti_a1','anti_h'] as $cell)
        <div class="inline-item">
            <label>{{ strtoupper(str_replace('_',' ', $cell)) }}</label>
            <input type="text" name="validate[cell][{{ $cell }}]" class="form-control input-sm-content input-micro" value="{{ old('blood_group.cell.'.$cell, $donorJourney->$cell ?? '') }}" readonly>
        </div>
        @endforeach
    </div>

    <!-- WEAK D + REVERSE -->
    <div class="inline-group mb-0" style="gap: 95px;">
        <!-- Weak D -->
        <div>
            <h5 class="sub-heading">Weak D</h5>
            <div class="inline-group">
                @foreach(['igg_m1','igg_m2','igg_m'] as $weakd)
                <div class="inline-item">
                    <label>{{ strtoupper(str_replace('_',' ', $weakd)) }}</label>
                    <input type="text" name="validate[weakd][{{ $weakd }}]" class="form-control input-sm-content input-micro" value="{{ old('blood_group.weakd.'.$weakd, $donorJourney->$weakd ?? '') }}" readonly>
                </div>
                @endforeach
            </div>
        </div>
        <!-- Reverse Grouping -->
        <div>
            <h5 class="sub-heading">Reverse Grouping</h5>
            <div class="inline-group">
                @foreach(['a_cell','b_cell','o_cell'] as $rev)
                <div class="inline-item">
                    <label>{{ strtoupper(str_replace('_',' ', $rev)) }}</label>
                    <input type="text" name="validate[reverse][{{ $rev }}]" class="form-control input-sm-content input-micro" value="{{ old('blood_group.reverse.'.$rev, $donorJourney->$rev ?? '') }}" readonly>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ANTI BODY SCREEN -->
    <h5 class="sub-heading mt-4">Anti Body Screen</h5>
    <div class="d-flex align-items-center mb-2" style="gap: 15px;">
        <label class="form-check-inline mb-0" style="font-size:13px; font-weight:500;">
            <input class="form-check-input" type="radio" disabled {{ ($donorJourney->antibody_option ?? '') == 'one' ? 'checked' : '' }}> One
        </label>
        <label class="form-check-inline mb-0" style="font-size:13px; font-weight:500;">
            <input class="form-check-input" type="radio" disabled {{ ($donorJourney->antibody_option ?? '') == 'three' ? 'checked' : '' }}> Three
        </label>
    </div>

    @if($donorJourney->antibody_option == 'one')
    <div class="inline-group mb-3">
        <div class="inline-item">
            <label>Result</label>
            <input type="text" class="form-control input-sm-content input-micro" readonly value="{{ $donorJourney->antibody_1 ?? '-' }}">
        </div>
    </div>
    @elseif($donorJourney->antibody_option == 'three')
    <div class="inline-group mb-3">
        @for($i=1;$i<=3;$i++)
        <div class="inline-item">
            <label>Result {{ $i }}</label>
            <input type="text" class="form-control input-sm-content input-micro" readonly value="{{ $donorJourney->{'antibody_'.$i} ?? '-' }}">
        </div>
        @endfor
    </div>
    @endif

    <h4 class="section-title">Date, Time & Remark</h4>
    <div class="inline-group mb-2">
        <div class="inline-item input-medium">
            <label>Date</label>
            <input type="date" name="validate[date]" class="form-control input-sm-content" value="{{ old('validate.date', $validateDate) }}">
        </div>
        <div class="inline-item" style="width: 100px;">
            <label>Time</label>
            <input type="time" name="validate[time]" class="form-control input-sm-content" value="{{ old('validate.time', $validateTime) }}">
        </div>
        <div class="inline-item flex-fill" style="min-width: 150px;">
            <label>Validated By</label>
            <input type="text" class="form-control input-sm-content" value="{{ old('validated_by_name', Auth::user()->name) }}" readonly>
            <input type="hidden" name="validated_by" value="{{ old('validated_by', Auth::user()->id) }}">
        </div>
        <div class="inline-item flex-fill" style="min-width: 200px;">
            <label>Remark</label>
            <input type="text" name="validate[remark]" class="form-control input-sm-content" readonly value="{{ old('blood_group.remark', $donorJourney->blood_group_remark ?? '') }}">
        </div>
    </div>
</div>
