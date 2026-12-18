<style>
.hidden { display:none; }

.table thead th {
    vertical-align: bottom;
    border-bottom: 2px solid #e8eef3;
    text-align: center !important;
    font-weight: 700 !important;
}

/* Select2 height fix */
.select2-container .select2-selection--single {
    height: 35px !important;
    display: flex;
    align-items: center;
    font-size: 16px;
    color: black;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 35px !important;
}

.select2-results__option {
    padding: 6px;
    color: black !important;
}

.select2-container--default
.select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #e7211c !important;
    color: white !important;
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

@php
use Carbon\Carbon;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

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
    'BomO+' => 'Bombay O Rh Positive',
    'BomO-' => 'Bombay O Rh Negative',
    'A2B+' => 'A2B Rh Positive',
    'A2B-' => 'A2B Rh Negative',
    'A2+'  => 'A2 Rh Positive',
    'A2-'  => 'A2 Rh Negative',
];
@endphp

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
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <h3 class="card-title mb-3"
                                style="font-weight:600;font-size:1.2rem;">
                                Component Discard Register
                            </h3>

                            <form method="POST"
                                  action="{{ route('component.discard.store', $company) }}">
                                @csrf

                                <h5 class="text-primary mb-3">Select Component</h5>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>
                                            Blood Bag / Component
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select class="form-control select2"
                                                name="component_data_id"
                                                id="componentSelect"
                                                >
                                            <option value="">-- Search Blood Bag --</option>

                                            @foreach($components as $component)
                                                @php
                                                    $bgCode  = $component->blood_group;
                                                    $bgName  = $bloodGroups[$bgCode] ?? $bgCode ?? 'NA';
                                                    $isAutoclaved = in_array($component->id, $autoclavedIds ?? []);

                                                    if ($isAutoclaved) {
                                                        $statusText = 'Autoclaved (Pending Bio-Medical)';
                                                    } elseif ($component->valid_or_invalid === 'invalid') {
                                                        $statusText = !empty($component->suggested_reason)
                                                            ? 'Invalid (' . $component->suggested_reason . ')'
                                                            : 'Invalid / Test Positive';
                                                    } elseif ($component->expired_date) {
                                                        $statusText = 'Exp: ' .
                                                            Carbon::parse($component->expired_date)->format('d M Y');
                                                    } else {
                                                        $statusText = 'Valid';
                                                    }
                                                    $cDate = $component->collection_date_formatted 
                                                        ?? ($component->collection_date ? Carbon::parse($component->collection_date)->format('Y-m-d') : '')
                                                        ?? (optional($component->donor)->donation_date ? Carbon::parse($component->donor->donation_date)->format('Y-m-d') : '')
                                                        ?? (optional($component->donor)->created_at ? Carbon::parse($component->donor->created_at)->format('Y-m-d') : '');
                                                @endphp

                                                <option value="{{ $component->id }}"
                                                    data-barcode="{{ $component->bagbarcode }}"
                                                    data-collection-date="{{ $cDate }}"
                                                    data-collection_date="{{ $cDate }}"
                                                    data-group="{{ $bgName }}"
                                                    data-autoclaved="{{ $isAutoclaved ? 'true' : 'false' }}"
                                                    data-suggested-reason="{{ $component->suggested_reason ?? '' }}"
                                                    data-vol="{{ $component->mb_vol }}">
                                                    {{ $component->bagbarcode }}
                                                    -
                                                    {{ $bgName }}
                                                    -
                                                    {{ $component->mb_vol }} ml
                                                    |
                                                    {{ $statusText }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('component_data_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label>Discard Type <span class="text-danger">*</span></label>
                                        <select class="form-control" name="discard_type" >
                                            <option value="">-- Select Discard Type --</option>
                                            <option value="autoclave_discard">Autoclave Discard</option>
                                            <option value="bio_medical_discard">Bio-Medical (Biohazard) Discard</option>
                                        </select>
                                        @error('discard_type')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label>Discard Reason <span class="text-danger">*</span></label>
                                       <select class="form-control" name="discard_reason" required>
                                            <option value="">-- Select Reason --</option>
                                            <option value="Leakage" {{ old('discard_reason') == 'Leakage' ? 'selected' : '' }}>Leakage</option>
                                            <option value="QNS" {{ old('discard_reason') == 'QNS' ? 'selected' : '' }}>QNS</option>
                                            <option value="TTI" {{ old('discard_reason') == 'TTI' ? 'selected' : '' }}>TTI</option>
                                            <option value="TTI - HIV" {{ old('discard_reason') == 'TTI - HIV' ? 'selected' : '' }}>TTI - HIV</option>
                                            <option value="TTI - HBsAG" {{ old('discard_reason') == 'TTI - HBsAG' ? 'selected' : '' }}>TTI - HBsAG</option>
                                            <option value="TTI - HCV" {{ old('discard_reason') == 'TTI - HCV' ? 'selected' : '' }}>TTI - HCV</option>
                                            <option value="TTI - VDRL" {{ old('discard_reason') == 'TTI - VDRL' ? 'selected' : '' }}>TTI - VDRL</option>
                                            <option value="TTI - Malaria" {{ old('discard_reason') == 'TTI - Malaria' ? 'selected' : '' }}>TTI - Malaria</option>
                                            <option value="Expiry" {{ old('discard_reason') == 'Expiry' ? 'selected' : '' }}>Expiry</option>
                                            <option value="Other" {{ old('discard_reason') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                         @error('discard_reason')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- ================= REMARK & DATE (ALWAYS VISIBLE) ================= --}}
                                <div class="row mt-2">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Discard Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="discard_date" value="{{ old('discard_date', \Carbon\Carbon::now()->format('Y-m-d')) }}" max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                            @error('discard_date')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label>Remark</label>
                                            <textarea class="form-control"
                                                      name="remark"
                                                      rows="1"
                                                      placeholder="Any additional remark">{{ old('remark') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                {{-- ================= AUTOCLAVE ROW ================= --}}
                                @php
                                    $showAutoclave = old('validated_by')
                                        || old('auto_clave_start')
                                        || old('auto_clave_end');
                                @endphp

                                <div id="autoclaveFields"
                                     class="row mt-2 {{ $showAutoclave ? '' : 'd-none' }}">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Autoclave Start Time</label>
                                            <input type="time"
                                                   class="form-control"
                                                   name="auto_clave_start"
                                                   value="{{ old('auto_clave_start') }}">
                                                    @error('auto_clave_start')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Autoclave End Time</label>
                                            <input type="time"
                                                   class="form-control"
                                                   name="auto_clave_end"
                                                   value="{{ old('auto_clave_end') }}">
                                                   @error('auto_clave_end')
                                                        <small class="text-danger">{{ $message }}</small>
                                                   @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Autoclave By</label>
                                            <input type="text"
                                                   class="form-control bg-light"
                                                   value="{{ Auth::user()->name }}"
                                                   readonly>
                                            <input type="hidden"
                                                   name="validated_by"
                                                   value="{{ old('validated_by', Auth::id()) }}">
                                                    @error('validated_by')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- ================= BIO MEDICAL DISCARD ================= --}}
                                <div id="bioMedicalFields" class="row mt-2 d-none">

                                    {{-- Collection Date --}}
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Collection Date</label>
                                            <input type="date"
                                                   class="form-control bg-light"
                                                   name="collection_date"
                                                   id="collectionDate"
                                                   value="{{ old('collection_date') }}">
                                                     @error('collection_date')
                                                        <small class="text-danger">{{ $message }}</small>
                                                     @enderror
                                        </div>
                                    </div>

                                    {{-- Handed Over to MPCC By --}}
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Handed Over to MPCC By</label>
                                            <input type="text"
                                                   class="form-control"
                                                   name="handed_over_to_mpcc_by"
                                                   placeholder="Enter Name"
                                                   value="{{ old('handed_over_to_mpcc_by') }}">
                                                     @error('handed_over_to_mpcc_by')
                                                        <small class="text-danger">{{ $message }}</small>
                                                     @enderror
                                        </div>
                                    </div>

                                    {{-- Biomedical Waste Discharging Incharge --}}
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Biomedical Waste Discharging Incharge</label>
                                            <input type="text"
                                                   class="form-control bg-light"
                                                   value="{{ Auth::user()->name }}"
                                                   readonly>
                                            <input type="hidden"
                                                   name="waste_discharging_incharge"
                                                   id="wasteIncharge"
                                                   value="{{ old('waste_discharging_incharge', Auth::id()) }}">
                                                    @error('waste_discharging_incharge')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                        </div>
                                    </div>
                                </div>


                                <div class="row mt-4">
                                    <div class="col-md-12 text-right">
                                        <button type="submit"
                                                class="btn btn-primary px-4">
                                            Discard Component
                                        </button>

                                        <a href="{{ route('reportIndex', $company) }}"
                                           class="btn btn-dark px-4">
                                            Back
                                        </a>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <x-footer />
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {

    // Auth user values from Blade (used to re-fill every time)
    const authUserId   = "{{ Auth::id() }}";
    const authUserName = "{{ Auth::user()->name }}";

    $('select[name="discard_type"]').on('change', function () {

        if (this.value === 'bio_medical_discard') {

            /* ===== SHOW BIO MEDICAL ===== */
            $('#bioMedicalFields').removeClass('d-none');

            /* ===== HIDE AUTOCLAVE (DO NOT CLEAR AUTH FIELDS) ===== */
            $('#autoclaveFields').addClass('d-none');

            // Clear ONLY editable autoclave inputs
            $('#autoclaveFields input:not([readonly]):not([type="hidden"])').val('');

            // Re-set auth values (important)
            $('#wasteIncharge').val(authUserId);
            $('#bioMedicalFields input[readonly]').val(authUserName);

            // Auto-fill collection date from selected component
            syncCollectionDate();

        } 
        else if (this.value === 'autoclave_discard') {

            /* ===== SHOW AUTOCLAVE ===== */
            $('#autoclaveFields').removeClass('d-none');

            /* ===== HIDE BIO MEDICAL ===== */
            $('#bioMedicalFields').addClass('d-none');

            // Clear ONLY editable bio-medical inputs
            $('#bioMedicalFields input:not([readonly]):not([type="hidden"])').val('');

            // Re-set auth values
            $('#validatedBy').val(authUserId);
            $('#autoclaveFields input[readonly]').val(authUserName);

        } 
        else {

            /* ===== HIDE BOTH (DO NOT CLEAR AUTH VALUES) ===== */
            $('#autoclaveFields, #bioMedicalFields').addClass('d-none');

            // Clear only editable inputs
            $('#autoclaveFields input:not([readonly]):not([type="hidden"]), ' +
              '#bioMedicalFields input:not([readonly]):not([type="hidden"])').val('');
        }
    });

});
</script>




<script>
$(document).ready(function () {

    // $('#componentSelect').select2({
    //     placeholder: 'Search by Bag Barcode / Blood Group',
    //     allowClear: true,
    //     width: '100%'
    // });
    
    $('#componentSelect').select2({
    placeholder: 'Search by Bag Barcode',
    allowClear: true,
    width: '100%',

    ajax: {
        url: "{{ route('component.discard.search', $company) }}",
        dataType: 'json',
        delay: 300,

        data: function (params) {
            return {
                q: params.term
            };
        },

        processResults: function (data) {
            return data;
        },

        cache: true
    }
});


    $('#componentSelect').on('change', function () {
        let opt = $(this).find(':selected');
        let discardTypeSelect = $('select[name="discard_type"]');

        if (!opt.val()) {
            $('#componentInfo').addClass('d-none');
            // reset options
            discardTypeSelect.find('option[value="autoclave_discard"]').prop('disabled', false);
            return;
        }

        // if this was returned via AJAX, data('autoclaved') might not exist automatically
        // select2 handles custom data attributes differently when loaded via AJAX, but since we are merging
        // we can check the 'autoclaved' property from the select2 data object
        let s2Data = $(this).select2('data')[0];
        let isAutoclaved = (opt.data('autoclaved') === true || opt.data('autoclaved') === 'true' || s2Data.autoclaved === true);

        if (isAutoclaved) {
            discardTypeSelect.find('option[value="autoclave_discard"]').prop('disabled', true);
            
            // if currently selected, reset it
            if (discardTypeSelect.val() === 'autoclave_discard') {
                discardTypeSelect.val('').trigger('change');
            }
        } else {
            discardTypeSelect.find('option[value="autoclave_discard"]').prop('disabled', false);
        }

        let barcode = s2Data.barcode || opt.data('barcode');
        let group = s2Data.group || opt.data('group');
        let vol = s2Data.vol || opt.data('vol');

        $('#infoBarcode').text(barcode);
        $('#infoGroup').text(group);
        $('#infoVol').text(vol);

        $('#componentInfo').removeClass('d-none');

        let suggestedReason = s2Data.suggested_reason || opt.data('suggested-reason');
        if (suggestedReason) {
            $('select[name="discard_reason"]').val(suggestedReason);
        }

        // Auto-fill collection date immediately on bag selection
        syncCollectionDate();
    });

    function syncCollectionDate() {
        let s2Data = $('#componentSelect').select2('data');
        let s2Item = (s2Data && s2Data.length > 0) ? s2Data[0] : {};
        let opt = $('#componentSelect').find(':selected');

        let rawDate = s2Item.collection_date 
            || opt.data('collection-date') 
            || opt.data('collection_date') 
            || opt.attr('data-collection-date') 
            || opt.attr('data-collection_date');

        if (rawDate) {
            let str = String(rawDate).trim();
            let formatted = str.split(' ')[0].split('T')[0];
            $('#collectionDate').val(formatted);
        } else {
            $('#collectionDate').val('');
        }
    }

    // Trigger on ready if already selected
    if ($('#componentSelect').val()) {
        syncCollectionDate();
    }

});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: "{{ session('success') }}",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
});
</script>
@endif
</body>
