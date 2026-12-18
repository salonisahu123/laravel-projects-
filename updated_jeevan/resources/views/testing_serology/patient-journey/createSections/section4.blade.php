<h3>Cross Match Testing</h3>
<hr>
@php
    // Existing crossmatch data (if any)
    $crossmatch = $PatientJourney ?? null;
@endphp

<div class="row mb-3">
    <div class="col-12 col-md-6 mb-3">
        <div class="form-group mb-0">
            <label class="fw-semibold">Patient <span class="text-danger">*</span></label>
            @if($patient)
                <input type="text" class="form-control" value="{{ $patient->first_name }} {{ $patient->surname }} (Validated)" readonly>
                <input type="hidden" name="crossmatch[patient_id]" value="{{ $patient->id }}">
            @else
                <select name="crossmatch[patient_id]"  class="form-control">
                    <option value="">-- Select Patient --</option>
                    @foreach(\App\Models\Patient::all() as $p)
                        <option value="{{ $p->id }}" {{ ($crossmatch && $crossmatch->patient_id == $p->id) ? 'selected' : '' }}>
                            {{ $p->first_name }} {{ $p->surname }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>

    <!-- <div class="col">
        <div class="form-group">
            <label>Method <span class="text-danger">*</span></label>
            <select name="crossmatch[method]" class="form-control">
                <option value="">-- Select Method --</option>
                <option value="coombs" {{ ($crossmatch && $crossmatch->cross_method == 'coombs') ? 'selected' : '' }}>Coombs</option>
                <option value="automation" {{ ($crossmatch && $crossmatch->cross_method == 'automation') ? 'selected' : '' }}>Automation Technique</option>
                <option value="tube" {{ ($crossmatch && $crossmatch->cross_method == 'tube') ? 'selected' : '' }}>Tube Technique Manual</option>
                <option value="gel_card" {{ ($crossmatch && $crossmatch->cross_method == 'gel_card') ? 'selected' : '' }}>Gel Card</option>
            </select>
        </div>
    </div> -->

    @php
    // Full component list (you can store this in config if reused)
    $components = [
        'PRBC', 'WHB', 'WB_ALIQUOT-A', 'WB_ALIQUOT-B', 'WB_ALIQUOT-C', 'WB_ALIQUOT-D',
        'SDP', 'SDP-1', 'SDP-2', 'COV-CVP', 'COV-CVP-1', 'COV-CVP-2',
        'PRP', 'PRBC_ALIQUOT-A', 'PRBC_ALIQUOT-B', 'PRBC_ALIQUOT-C', 'PRBC_ALIQUOT-D',
        'RDP', 'RDP_ALIQUOT-A', 'RDP_ALIQUOT-B',
        'FFP', 'FFP_ALIQUOT-A', 'FFP_ALIQUOT-B',
        'LD-PRBC', 'LD-PRBC_ALIQUOT-A', 'LD-PRBC_ALIQUOT-B', 'LD-PRBC_ALIQUOT-C', 'LD-PRBC_ALIQUOT-D'
    ];

    // Remove duplicates (just in case)
    $components = array_unique($components);
@endphp

<!-- <div class="col">
    <div class="form-group">
        <label>Component <span class="text-danger">*</span></label>
        <select name="crossmatch[component]" class="form-control" required>
            <option value="">-- Select Component --</option>
            @foreach ($components as $component)
                <option value="{{ $component }}"
                    {{ ($crossmatch && $crossmatch->cross_component == $component) ? 'selected' : '' }}>
                    {{ $component }}
                </option>
            @endforeach
        </select>
    </div>
</div> -->

</div>

<!-- <div class="row">
    <div class="col">
        <div class="form-group">
            <label>Major RT</label>
            <select name="crossmatch[major_rt]" class="form-control">
                <option value="">-- Select --</option>
                <option value="Negative" {{ ($crossmatch && $crossmatch->cross_major_rt == 'Negative') ? 'selected' : '' }}>Negative</option>
                <option value="Positive" {{ ($crossmatch && $crossmatch->cross_major_rt == 'Positive') ? 'selected' : '' }}>Positive</option>
            </select>
        </div>
    </div>
    <div class="col">
        <div class="form-group">
            <label>Minor RT</label>
            <select name="crossmatch[minor_rt]" class="form-control">
                <option value="">-- Select --</option>
                <option value="Negative" {{ ($crossmatch && $crossmatch->cross_minor_rt == 'Negative') ? 'selected' : '' }}>Negative</option>
                <option value="Positive" {{ ($crossmatch && $crossmatch->cross_minor_rt == 'Positive') ? 'selected' : '' }}>Positive</option>
            </select>
        </div>
    </div>
    <div class="col">
        <div class="form-group">
            <label>Compatibility</label>
            <select name="crossmatch[compatibility]" class="form-control">
                <option value="">-- Select --</option>
                <option value="Yes" {{ ($crossmatch && $crossmatch->cross_compatibility == 'Yes') ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ ($crossmatch && $crossmatch->cross_compatibility == 'No') ? 'selected' : '' }}>No</option>
            </select>
        </div>
    </div>
</div> -->
<hr>

@foreach($existingAllocations as $i => $alloc)
@php
$status = $alloc->allocation_status ?? '';

$readonly = ($alloc->allocation_step ?? 0) > 4 
    || ($status !== null && in_array(strtolower($status), ['cancelled', 'returned']));
@endphp

<div class="card mb-3 p-3 border">
    

    {{-- hidden identifiers --}}
    <input type="hidden" name="crossmatch[{{ $i }}][allocation_id]" value="{{ $alloc->id }}">
    <input type="hidden" name="crossmatch[{{ $i }}][patient_id]" value="{{ $patient->id }}">

    <div class="row">
        <div class="col-12 col-md-4 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Bag Bar Code</label>
                <input type="text" class="form-control" value="{{ $alloc->bagbarcode }}" readonly>
                 </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Method</label>
                <select name="crossmatch[{{ $i }}][method]" class="form-control" {{ $readonly ? 'disabled' : '' }}>
                    <option value="">-- Select Method --</option>
                    <option value="coombs" {{ ($alloc->patient_cross_method=='coombs')?'selected':'' }}>Coombs</option>
                    <option value="automation" {{ ($alloc->patient_cross_method=='automation')?'selected':'' }}>Automation Technique</option>
                    <option value="tube" {{ ($alloc->patient_cross_method=='tube')?'selected':'' }}>Tube Technique Manual</option>
                    <option value="gel_card" {{ ($alloc->patient_cross_method=='gel_card')?'selected':'' }}>Gel Card</option>
                </select>
                @if($readonly)
                    <input type="hidden" name="crossmatch[{{ $i }}][method]" value="{{ $alloc->patient_cross_method }}">
                @endif
            </div>
        </div>

        <div class="col-12 col-md-4 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Component</label>
                <input type="text" class="form-control" value="{{ $alloc->component }}" readonly>
                <input type="hidden" name="crossmatch[{{ $i }}][component]" value="{{ $alloc->component }}">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-4 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Major RT</label>
                <select name="crossmatch[{{ $i }}][major_rt]" class="form-control" {{ $readonly ? 'disabled' : '' }}>
                    <option value="">-- Select --</option>
                    <option value="Negative" {{ ($alloc->patient_cross_major_rt=='Negative')?'selected':'' }}>Negative</option>
                    <option value="Positive" {{ ($alloc->patient_cross_major_rt=='Positive')?'selected':'' }}>Positive</option>
                </select>
                @if($readonly)
                    <input type="hidden" name="crossmatch[{{ $i }}][major_rt]" value="{{ $alloc->patient_cross_major_rt }}">
                @endif
            </div>
        </div>

        <div class="col-12 col-md-4 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Minor RT</label>
                <select name="crossmatch[{{ $i }}][minor_rt]" class="form-control" {{ $readonly ? 'disabled' : '' }}>
                    <option value="">-- Select --</option>
                    <option value="Negative" {{ ($alloc->patient_cross_minor_rt=='Negative')?'selected':'' }}>Negative</option>
                    <option value="Positive" {{ ($alloc->patient_cross_minor_rt=='Positive')?'selected':'' }}>Positive</option>
                </select>
                @if($readonly)
                    <input type="hidden" name="crossmatch[{{ $i }}][minor_rt]" value="{{ $alloc->patient_cross_minor_rt }}">
                @endif
            </div>
        </div>

        <div class="col-12 col-md-4 mb-3">
            <div class="form-group mb-0">
                <label class="fw-semibold">Compatibility</label>
                <select name="crossmatch[{{ $i }}][compatibility]" class="form-control" {{ $readonly ? 'disabled' : '' }}>
                    <option value="">-- Select --</option>
                    <option value="Yes" {{ ($alloc->patient_cross_compatibility=='Yes')?'selected':'' }}>Yes</option>
                    <option value="No" {{ ($alloc->patient_cross_compatibility=='No')?'selected':'' }}>No</option>
                </select>
                @if($readonly)
                    <input type="hidden" name="crossmatch[{{ $i }}][compatibility]" value="{{ $alloc->patient_cross_compatibility }}">
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach