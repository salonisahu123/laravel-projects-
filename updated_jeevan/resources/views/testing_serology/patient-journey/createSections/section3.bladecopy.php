<style>
    /* Fix table bottom border issue */
    .table> :not(:last-child)> :last-child>* {
        border-bottom-color: #040c14 !important;
    }

    /* Icon color */
    .fa {
        color: #fff;
    }

    /* Table header black border */
    table thead th {
        border-bottom: 2px solid #040c14 !important;

    }
</style>

<style>
    /* Old CSS:
.component-table th, .component-table td {
    padding: 4px 6px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
}
*/

    /* ✅ Updated CSS: Add vertical line (border-right) */
    .component-table th,
    .component-table td {
        padding: 4px 6px;
        border-bottom: 1px solid #dee2e6;
        vertical-align: middle;
        /* --- ADDED FOR VERTICAL LINES --- */
        border-right: 1px solid #dee2e6;
        /* Remove the right border on the last column to prevent a double border on the edge of the table */
    }

    /* New rule to remove the right border on the last column/cell */
    .component-table th:last-child,
    .component-table td:last-child {
        border-right: none;
    }

    /* ✅ Modern Table Layout for Bag Allocation */
    .component-section {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0px;
        padding: 6px;
        margin-bottom: 25px;
    }

    .component-section h6 {
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 10px;
    }

    .component-table {
        width: 100%;
        border-collapse: collapse;
    }



    .component-table th {
        background: #8dd3ec;
        font-size: 12px;
        font-weight: 600;
        color: #333;
        text-align: center;
    }

    .component-table td {
        text-align: center;
    }

    .component-table input,
    .component-table select {
        width: 100%;
        height: 36px;
        border-radius: 2px;
        font-size: 12px;
    }



    .allocation-type {
        /* Existing layout styles for the container */
        display: flex;
        justify-content: center;
        align-items: center;
        /* Center items vertically within the cell */
        gap: 4px;
        /* Increased gap slightly for better separation */
    }

    .allocation-type label {
        /* Style for the label text */
        font-size: 12px;
        margin: 0;
        display: flex;
        /* Use flex to align the input and text */
        align-items: center;
        cursor: pointer;
        /* Indicate it's clickable */
        white-space: nowrap;
    }

    /* 🎯 CORRECTION: Explicitly style the radio input for consistent size */
    .allocation-type input[type="radio"] {
        /* Reset default appearance which can vary widely by browser */
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;

        /* Set explicit size */
        width: 14px;
        height: 14px;
        margin-right: 4px;
        /* Space between the radio button and its label text */

        /* Custom circle styling */
        border: 1px solid #0d6efd;
        border-radius: 50%;
        outline: none;
        cursor: pointer;
        position: relative;
        top: 0;
        /* Ensures vertical alignment is clean */
    }

    /* Custom visual for the checked state (blue dot) */
    .allocation-type input[type="radio"]:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    /* Add a white center for a better visual look (optional, but clean) */
    .allocation-type input[type="radio"]:checked::before {
        content: '';
        display: block;
        width: 6px;
        height: 6px;
        background-color: white;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .volume-status {
        font-size: 10px;
        /* Reduced from 11px to 10px */
        font-weight: 600;
        margin-top: 2px;
        display: block;
        text-align: left;
        /* 👈 Aligns text to the left */
        padding-left: 2px;
        /* Add a tiny bit of left padding for spacing inside the cell */
    }

    .volume-ok {
        color: green;
    }

    .volume-over {
        color: red;
    }

    .sub-component-visible {
        display: block;
        /* shown by default */
    }

    .sub-component-hidden {
        display: none;
        /* hide when full */
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #aaa;
        border-radius: 2px;
    }

    .select2-container .select2-selection--single {
        height: 36px !important;
        display: flex;
        align-items: center;
        font-size: 16px;
        color: black;
    }

    @media (max-width: 768px) {

        .component-table th,
        .component-table td {
            font-size: 12px;
        }
    }

    /* ✅ Make component table responsive on small screens */
    .component-section {
        overflow-x: auto;
        /* allows horizontal scroll on small screens */
    }

    .component-table {
        min-width: 700px;
        /* ensures table keeps layout but scrolls instead of squishing */
    }

    /* ✅ Optional: make headers and inputs smaller on narrow screens */
    @media (max-width: 768px) {

        .component-table th,
        .component-table td {
            font-size: 11px;
            padding: 3px;
        }

        .component-table input,
        .component-table select {
            height: 30px;
            font-size: 11px;
        }

        .allocation-type label {
            font-size: 11px;
        }

        /* Let table scroll smoothly inside section */
        .component-section {
            padding: 4px;
            margin-bottom: 15px;
        }
    }

    /* ✅ Optional: visually indicate scrollable area on mobile */
    .component-section::-webkit-scrollbar {
        height: 6px;
    }

    .component-section::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }

    /* ✅ Make sub-component column collapse cleanly when hidden */
    .sub-component-col {
        display: table-cell;
        /* default visible state */
    }

    .sub-component-col.hidden {
        display: none !important;
        /* completely remove the cell */
    }

    .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-top: -2px !important;
    }
</style>

@php
$bloodGroupLabels = [
'A+' => 'A Rh Positive', 'A-' => 'A Rh Negative',
'B+' => 'B Rh Positive', 'B-' => 'B Rh Negative',
'AB+' => 'AB Rh Positive', 'AB-' => 'AB Rh Negative',
'O+' => 'O Rh Positive', 'O-' => 'O Rh Negative',
'A' => 'A Rh Du Positive','A2+' => 'A2 Rh Positive',
'A2-' => 'A Rh Negative','BomO+' => 'Bom O Rh Positive',
'BomO-' => 'Bom O Rh Negative','A2B+' => 'A2B Rh Positive',
'A2B-' => 'A2B Rh Negative'
];
$existingAllocations = \App\Models\PatientJourneysAllocation::where('patient_journey_id', $PatientJourney->id ??
0)->get();
@endphp

<h4 style="font-weight:600; font-size:1.2rem;">Bag Allocation</h4>
<hr>

<div class="row mb-3">
    <div class="col-md-6">
        <label class="fw-500 mb-1 fs-14">Validated Patient <span class="text-danger">*</span></label>
        @if(isset($patient))
        <input type="text" class="form-control" value="{{ $patient->first_name }} {{ $patient->surname }} (Validated)"
            readonly>
        <input type="hidden" name="bag_allocation[patient_id]" value="{{ $patient->id }}">
        @endif
    </div>
</div>

<hr>
@foreach($patientComponentsByBase as $base => $components)
<div class="component-section">
    <h6>{{ $base }}</h6>

    <table class="component-table">
        <thead>
            <tr>
                <th>Component</th>
                <th>Volume (ml)</th>
                <th class="sub-component-col">Sub-Component</th>

                <th>Available Blood Bags</th>
                <th>Allocation Type</th>
            </tr>
        </thead>
        <tbody>
            @foreach($components as $index => $comp)
            @php
            $matchingBags = collect($allAvailableBags)->filter(fn($bag) => strtoupper($bag['base']) ===
            strtoupper($base));
            $existing = $existingAllocations->firstWhere('sub_component_name', $comp['name']);
            $selectedBagId = $existing->donor_blood_group_stock_details_id ?? null;
            $allocationType = $existing->component_type ?? (str_contains(strtoupper($comp['name']), 'ALIQ') ? 'split' :
            'full');
            $requiredVolume = $comp['volume'] ?? 0;
            @endphp
            <tr class="component-row" data-base="{{ $base }}" data-comp-name="{{ $comp['name'] }}"
                data-required-volume="{{ $requiredVolume }}">

                <td style="width:18%;">
                    <div>
                         <input type="hidden" class="form-control" name="components[{{ $base }}][{{ $index }}][patient_component_id]"
                            value="{{ $comp['patient_component_id'] }}" >
                        <input type="text" class="form-control" name="components[{{ $base }}][{{ $index }}][name]"
                            value="{{ $comp['name'] }}" readonly>
                    </div>
                </td>
                <td style="width:9%;">
                    <div>
                        <input type="number" class="form-control required-volume"
                            name="components[{{ $base }}][{{ $index }}][required_volume]"
                            value="{{ $existing->sub_vol ?? $requiredVolume }}" min="1" step="1" readonly>

                        <input type="hidden" name="components[{{ $base }}][{{ $index }}][sub_volume]"
                            value="{{ $existing->sub_vol ?? $requiredVolume }} ">
                    </div>
                </td>

                <td class="sub-component-cell sub-component-col">
                    <div class="sub-component-visible" style="{{ $allocationType === 'full' ? 'display:none;' : '' }}">
                        <input type="text" name="components[{{ $base }}][{{ $index }}][sub_name]"
                            value="{{ $existing->sub_component_name ?? $comp['name'] }}"
                            class="form-control sub-name-input" placeholder="Enter sub name">
                    </div>
                </td>


              


                <td>
                    <div>
                        <select name="components[{{ $base }}][{{ $index }}][bag_id]" class="form-control bag-select"
                            required>
                            <option value="">-- Select Blood Bag --</option>
                            @foreach($matchingBags as $bag)
                            <option value="{{ $bag['stock_detail_id'] }}" data-mb_vol="{{ $bag['mb_vol'] }}"
                                data-avl_vol="{{ $bag['available_vol'] }}" data-segment="{{ $bag['segment'] }}"
                                data-comp="{{ $bag['component_name'] }}" data-bagbarcode="{{ $bag['bagbarcode'] }}" {{
                                $selectedBagId==$bag['stock_detail_id'] ? 'selected' : '' }}>
                                {{ $bag['bagbarcode'] }} - {{ $bloodGroupLabels[$bag['blood_group']] ??
                                $bag['blood_group'] }}
                                (Exp: {{ \Carbon\Carbon::parse($bag['expired_date'])->format('Y-m-d') }} )-(Tube - {{
                                $bag['segment'] }})
                            </option>
                            @endforeach
                        </select>

                        <input type="hidden" name="components[{{ $base }}][{{ $index }}][bagbarcode]"
                            class="bagbarcode-input">
                        <input type="hidden" name="components[{{ $base }}][{{ $index }}][available_vol]"
                            class="avl-vol-input">
                        <input type="hidden" name="components[{{ $base }}][{{ $index }}][mb_vol]" class="mb-vol-input">
                    </div>
                </td>

                <td style="width:8%;">
                    <div class="allocation-type">
                        <label><input type="radio" name="components[{{ $base }}][{{ $index }}][allocation_type]"
                                value="full" {{ $allocationType==='full' ? 'checked' : '' }}> Full</label>
                        <label><input type="radio" name="components[{{ $base }}][{{ $index }}][allocation_type]"
                                value="split" {{ $allocationType==='split' ? 'checked' : '' }}> Split</label>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endforeach
<hr>
@if(!empty($existingAllocations))
<h4 style="font-weight:600; font-size:1.2rem;">Allocated Blood Bags</h4>

<div class="component-section">

<table class="component-table">

<thead>
<tr>
<th>Component</th>
<th>Bag Barcode</th>

<th>Volume</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@foreach($existingAllocations as $alloc)

<tr>

<td>{{ $alloc->component }}</td>

<td>{{ $alloc->bagbarcode }}</td>



<td>{{ $alloc->volume }} ml</td>

<td>

<select class="form-control allocation-status-change"
data-id="{{ $alloc->id }}">

<option value="allocated"
{{ $alloc->allocation_status == 'allocated' ? 'selected' : '' }}>
Allocated
</option>

<option value="returned"
{{ $alloc->allocation_status == 'returned' ? 'selected' : '' }}>
Returned
</option>

<option value="cancelled"
{{ $alloc->allocation_status == 'cancelled' ? 'selected' : '' }}>
Cancelled
</option>

</select>

</td>

<td>

@if($alloc->allocation_status == 'allocated')
<span class="badge bg-success">Allocated</span>
@elseif($alloc->allocation_status == 'returned')
<span class="badge bg-warning">Returned</span>
@elseif($alloc->allocation_status == 'issued')
<span class="badge bg-success">Issued</span>
@elseif($alloc->allocation_status == 'cancelled')
<span class="badge bg-danger">Cancelled</span>
@elseif($alloc->allocation_status == 'validated')
<span class="badge bg-success">Allocated</span>
@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
@endif

{{-- ✅ JavaScript (Start) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Call on page load.
        $('.component-table').each(function () { toggleSubComponentColumn(this); });

        // 🎯 NEW/MODIFIED: Bind to radio button change for ROW-LEVEL visibility
        // The input field shows immediately when 'Split' is selected.
        $(document).on('change', '.allocation-type input', function () {
            const table = $(this).closest('table');
            const row = $(this).closest('.component-row');
            const type = $(this).val();

            if (type === 'split') {
                // Show the sub-component input when split is selected
                row.find('.sub-component-visible').show();
            } else {
                // Hide the sub-component input when full is selected
                row.find('.sub-component-visible').hide();
            }

            // Re-check column visibility after a radio change
            toggleSubComponentColumn(table);
        });

        // Bind to bag select change for COLUMN-LEVEL visibility
        $(document).on('change', '.bag-select', function () {
            const table = $(this).closest('table');
            toggleSubComponentColumn(table);
        });

        // 🎯 CORRECTED FUNCTION: Only manages COLUMN visibility (not row input visibility)
        function toggleSubComponentColumn(table) {
            const rows = $(table).find('.component-row');

            // Check if AT LEAST ONE row has 'split' selected. 
            // We removed the dependency on bag selection for showing the column.
            const hasSplit = rows.toArray().some(row => {
                const $row = $(row);
                const type = $row.find('input[name*="[allocation_type]"]:checked').val();
                return type === 'split';
            });

            const subComponentCol = $(table).find('.sub-component-col');

            if (hasSplit) {
                // Show the entire column header/cells if any row has 'split' selected
                subComponentCol.removeClass('hidden').show();
            } else {
                // Hide the entire column if NO row has 'split' selected
                subComponentCol.addClass('hidden').hide();
            }

            // Note: The row-level visibility of the input is handled in the radio change event
        }


        // ✅ Initialize Select2 properly
        if ($.fn.select2) {
            $('.bag-select').select2({
                placeholder: "-- Select Blood Bag --",
                allowClear: true,
                width: '100%'
            });
        }

        // ✅ Helper: Get letter suffix (A, B, C...)
        function getLetter(index) {
            return String.fromCharCode(65 + index);
        }

        // ✅ Helper: Update volume status (remaining / exceeded)
        function updateVolumeStatus(base, bagBarcode) {
            // Find all rows using same bag
            const rows = $(`.component-row[data-base="${base}"]`).filter(function () {
                return $(this).find('.bagbarcode-input').val() === bagBarcode;
            });

            if (!rows.length) return;

            // Get available volume from first row (same for all)
            const availableVol = parseFloat(rows.first().find('.avl-vol-input').val() || 0);
            let totalAllocated = 0;

            rows.each(function () {
                totalAllocated += parseFloat($(this).find('.required-volume').val() || 0);
            });

            const remaining = availableVol - totalAllocated;

            // ✅ Update volume status for each row
            rows.each(function () {
                let status = $(this).find('.volume-status');
                if (!status.length) {
                    // Ensure status element is in the correct column (Allocation Type cell)
                    status = $('<span class="volume-status"></span>');
                    $(this).find('td').last().append(status);
                }

                if (remaining >= 0) {
                    status.text(`Left: ${remaining.toFixed(1)} ml`).removeClass('volume-over').addClass('volume-ok');
                } else {
                    status.text(`Over ${Math.abs(remaining).toFixed(1)} ml`).removeClass('volume-ok').addClass('volume-over');
                }
            });
        }

        // ✅ Bag selection behavior
        $(document).on('change', '.bag-select', function () {
            const selected = this.selectedOptions[0];
            if (!selected) return;

            const row = $(this).closest('.component-row');
            const base = row.data('base');
            const compName = row.data('comp-name');
            const bagBarcode = selected.dataset.bagbarcode;
            const availableVol = parseFloat(selected.dataset.avl_vol || 0);

            // Fill hidden values
            row.find('.bagbarcode-input').val(bagBarcode);
            row.find('.avl-vol-input').val(availableVol);
            row.find('.mb-vol-input').val(selected.dataset.mb_vol || '');

            const isAliquot = compName.toUpperCase().includes('ALIQ');
            const allocationType = isAliquot ? 'split' : 'full';

            // ✅ If full → set required volume = available volume
            if (!isAliquot) {
                row.find('.required-volume').val(availableVol);
            }

            // ✅ Set allocation type
            row.find(`input[value="${allocationType}"]`).prop('checked', true).trigger('change'); // Trigger change to update sub-component visibility

            if (isAliquot) {

                const aliquotRows = $(`.component-row[data-base="${base}"]`)
                    .filter(function () {
                        return $(this).data('comp-name').toUpperCase().includes('ALIQ');
                    });

                // --- Sync same bag across all ALIQUOT rows ---
                aliquotRows.each(function () {
                    const r = $(this);
                    const bagSelect = r.find(".bag-select");

                    if (bagSelect.val() !== selected.value) {
                        bagSelect.val(selected.value).trigger("change.select2");
                    }

                    r.find(".bagbarcode-input").val(bagBarcode);
                    r.find(".avl-vol-input").val(availableVol);
                });

                // --- Fetch DB next sub-number ---
                $.ajax({
                    url: "/allocation/next-subname",
                    method: "GET",
                    data: { bagbarcode: bagBarcode },
                    success: function (res) {

                        let nextName = res.next;   // e.g. "PVBC25-RBC-115-E"

                        let baseSuffix = nextName.split("-").pop();
                        let basePrefix = nextName.replace("-" + baseSuffix, "");

                        function suffixToNumber(s) {
                            let n = 0;
                            for (let i = 0; i < s.length; i++) {
                                n = n * 26 + (s.charCodeAt(i) - 64);
                            }
                            return n;
                        }

                        function numberToSuffix(num) {
                            let s = '';
                            while (num > 0) {
                                num--;
                                s = String.fromCharCode(65 + (num % 26)) + s;
                                num = Math.floor(num / 26);
                            }
                            return s;
                        }

                        let startNum = suffixToNumber(baseSuffix);

                        // Assign incremental values (F, G, H, ...)
                        aliquotRows.each(function (i) {
                            const newSuffix = numberToSuffix(startNum + i);
                            $(this).find(".sub-name-input").val(basePrefix + "-" + newSuffix);
                        });
                    }
                });

            } else {
                row.find(".sub-name-input").val(bagBarcode);
            }






            // ✅ Update remaining volume display
            updateVolumeStatus(base, bagBarcode);
        });

        // ✅ When user edits volume → recalculate dynamically
        $(document).on('input', '.required-volume', function () {
            const row = $(this).closest('.component-row');
            const base = row.data('base');
            const bagBarcode = row.find('.bagbarcode-input').val();
            if (bagBarcode) {
                updateVolumeStatus(base, bagBarcode);
            }
        });
    });
</script>
{{-- ✅ JavaScript (End) --}}