<style>
.btn{
    margin-left:15px;
}
</style>

@php
$crossmatch = $PatientJourney ?? null;
@endphp


{{-- Patient Info --}}
<div class="row mb-3">

<div class="col-12 col-md-6 mb-3">
<div class="form-group mb-0">

<label class="fw-semibold">
Patient <span class="text-danger">*</span>
</label>

@if($patient)

<input type="text" class="form-control"
value="{{ $patient->first_name }} {{ $patient->surname }} (Validated)" readonly>

<input type="hidden" name="patient_id" value="{{ $patient->id }}">

@endif

</div>
</div>

</div>


<hr>


{{-- LOOP EACH ALLOCATED BAG --}}
@foreach($existingAllocations as $alloc)

    @if($alloc->cross_match_test_at != null)
<input type="hidden" name="allocations[]" value="{{ $alloc->id }}">
@php

$testedBy = $alloc->crossMatchTestBy->name ?? 'N/A';

$testedDate = $alloc->cross_match_test_at
? \Carbon\Carbon::parse($alloc->cross_match_test_at)->format('Y-m-d')
: 'N/A';

$testedTime = $alloc->cross_match_test_at
? \Carbon\Carbon::parse($alloc->cross_match_test_at)->format('H:i')
: 'N/A';


$validatedById = $alloc->cross_match_validate_by ?? Auth::id();

$validatedByName = \App\Models\User::find($validatedById)->name ?? 'N/A';

$validatedDate = $alloc->cross_match_validate_at
? \Carbon\Carbon::parse($alloc->cross_match_validate_at)->format('Y-m-d')
: now()->format('Y-m-d');

$validatedTime = $alloc->cross_match_validate_at
? \Carbon\Carbon::parse($alloc->cross_match_validate_at)->format('H:i')
: now()->format('H:i');

@endphp


<div class="card p-3 mb-3">

<h5>



<br>

</h5>


{{-- METHOD + COMPONENT --}}
<div class="row">

<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Bag Bar Code
</label>

<input type="text" class="form-control"
value="{{ $alloc->bagbarcode }}" readonly>

</div>

</div>

<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Method
</label>

<input type="text" class="form-control"
value="{{ $alloc->patient_cross_method }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Component
</label>

<input type="text" class="form-control"
value="{{ $alloc->component }}" readonly>

</div>

</div>

</div>



{{-- RT RESULTS --}}
<div class="row">

<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Major RT
</label>

<input type="text" class="form-control"
value="{{ $alloc->patient_cross_major_rt }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Minor RT
</label>

<input type="text" class="form-control"
value="{{ $alloc->patient_cross_minor_rt }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Compatibility
</label>

<input type="text" class="form-control"
value="{{ $alloc->patient_cross_compatibility }}" readonly>

</div>

</div>

</div>



{{-- TEST INFORMATION --}}
<div class="row">

<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Tested By
</label>

<input type="text" class="form-control"
value="{{ $testedBy }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Test Date
</label>

<input type="text" class="form-control"
value="{{ $testedDate }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Test Time
</label>

<input type="text" class="form-control"
value="{{ $testedTime }}" readonly>

</div>

</div>

</div>



{{-- VALIDATION INFORMATION --}}
<div class="row">

<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Validated By
</label>

<input type="text" class="form-control"
value="{{ $validatedByName }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Validation Date
</label>

<input type="text" class="form-control"
value="{{ $validatedDate }}" readonly>

</div>

</div>


<div class="col-12 col-md-4 mb-3">

<div class="form-group mb-0">

<label class="fw-semibold">
Validation Time
</label>

<input type="text" class="form-control"
value="{{ $validatedTime }}" readonly>

</div>

</div>

</div>


</div>
@endif
@endforeach