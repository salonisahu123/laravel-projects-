<style>
/* ===== Card Container ===== */
.card {
  border-radius: 12px;
  background: #ffffff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  padding: 1.5rem;
}

/* ===== Heading ===== */
.card h3 {
  font-family: 'Roboto', sans-serif;
  font-size: 22px;
  font-weight: 600;
  color: #2a2a2a;
  margin-bottom: 10px;
  text-align: left;
}

/* ===== Responsive Table Wrapper ===== */
.table-responsive {
  width: 100%;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  border-radius: 10px;
  background: #fff;
  margin-top: 10px;
}

/* ===== Table Base ===== */
.table {
  width: 100%;
  min-width: 850px; /* Ensures columns don't cut off */
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
  font-family: 'Roboto', sans-serif;
  font-size: 14px;
  text-align: center;
}

/* ===== Header ===== */
.table thead th {
 background-color: #8dd3ec !important;
  font-weight: 600;
  color: #333;
  padding: 10px 12px;
  border-bottom: 2px solid #dee2e6;
  white-space: nowrap;
}

/* ===== Table Cells ===== */
.table td {
  background: #fff;
  padding: 8px 10px;
  vertical-align: middle;
  white-space: nowrap;
}

/* ===== Hover Effect ===== */
.table tbody tr:hover {
  background: #f1f8ff;
  transition: 0.2s;
}

/* ===== Select Dropdowns ===== */
.ttd-method-select {
  width: 100%;
  min-width: 120px;
  border-radius: 6px;
  padding: 4px 6px;
  font-size: 13px;
  border: 1px solid #ccc;
  background-color: #fff;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* ===== Buttons ===== */
.btn {
  border-radius: 6px !important;
  font-size: 0.75rem !important;
  padding: 6px 10px !important;
  font-weight: 500;
}

.validate-btn {
  background-color: #28a745;
  border: none;
}
.invalidate-btn {
  background-color: #dc3545;
  border: none;
}
.move-stock-btn {
  background-color: #0d6efd;
  border: none;
}
.move-selected-stock-btn {
  background-color: #007bff;
  border: none;
  color: #fff;
  font-weight: 500;
  padding: 10px 20px;
  border-radius: 8px;
}

/* ===== Checkbox Styling ===== */
.select-bag-checkbox,
.select-all-valid {
  width: 18px;
  height: 18px;
  cursor: pointer;
}

/* ===== Scrollbar Styling ===== */
.table-responsive::-webkit-scrollbar {
  height: 5px;
}
.table-responsive::-webkit-scrollbar-thumb {
  background-color: rgba(0,0,0,0.25);
  border-radius: 8px;
}
.table-responsive::-webkit-scrollbar-track {
  background: transparent;
}

/* ===== Date, Time, Technician Row ===== */
.d-flex.align-items-center.mb-3 {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  justify-content: space-between;
  margin-top: 15px;
}

.d-flex.flex-wrap.gap-3.col-md-8 {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  flex: 1;
}

.d-flex.flex-wrap.gap-3.col-md-8 input {
  flex: 1 1 calc(33.33% - 10px);
}

/* ===== RESPONSIVE MEDIA QUERIES ===== */
@media (max-width: 1024px) {
  .table {
    min-width: 750px;
  }

  .card {
    padding: 1.2rem;
  }

  .move-selected-stock-btn {
    width: 100%;
    margin-top: 8px;
  }
}

/* ===== Tablet View ===== */
@media (max-width: 768px) {
  .card {
    padding: 1rem;
  }

  .card h3 {
    text-align: center;
    font-size: 18px;
  }

  .table {
    min-width: 650px;
  }

  .table th, .table td {
    font-size: 13px;
    padding: 6px 8px;
  }

  .d-flex.align-items-center.mb-3 {
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
  }

  .d-flex.flex-wrap.gap-3.col-md-8 {
    width: 100%;
  }

  .d-flex.flex-wrap.gap-3.col-md-8 input {
    width: 100%;
  }

  .col-md-4.text-end {
    text-align: center !important;
    width: 100%;
  }

  .move-selected-stock-btn {
    width: 100%;
    font-size: 14px;
    padding: 10px;
  }
  .section{
    padding:0 !important;
}
}

/* ===== Mobile View ===== */
/* ===== Mobile View ===== */
@media (max-width: 480px) {
  .card {
    padding: 0; /* ✅ No padding on mobile for edge-to-edge layout */
    border-radius: 0; /* optional: remove round corners for full width look */
    box-shadow: none; /* optional: reduce shadow for cleaner mobile appearance */
  }
.section{
    padding:0 !important;
}
  .card h3 {
    font-size: 17px;
    text-align: center;
    margin-bottom: 0.5rem;
    padding: 10px; /* keep some padding only for heading */
  }

  .table-responsive {
    margin-top: 0;
    border-radius: 0; /* match full width layout */
  }

  .table {
    min-width: 550px;
  }

  .table th, .table td {
    font-size: 12px;
    padding: 6px 6px;
  }

  .ttd-method-select {
    font-size: 12px;
    padding: 3px 5px;
  }

  .validate-btn, .invalidate-btn {
    font-size: 12px !important;
    padding: 4px 6px !important;
  }

  .move-selected-stock-btn {
    width: 100%;
    font-size: 13px;
    margin-top: 8px;
  }

  .d-flex.flex-wrap.gap-3.col-md-8 input {
    width: 100%;
    font-size: 13px;
  }
}

</style>

<div class="card shadow-sm mb-4 p-4">
    <h3>TTD Validation</h3>
    <hr>

    @php
        $now = \Carbon\Carbon::now();
    @endphp

    @if($groupedBags->isNotEmpty())
        @foreach($groupedBags as $pattern => $bags)
            @php
                $methods = json_decode($pattern, true);
                // ✅ All bags for this donor (valid, invalid, or pending)
                $uniqueBags = $bags
                    ->where('donor_id', $donorID)
                    ->values();
            @endphp

            @if($uniqueBags->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered mb-4 align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th></th>
                            <th>Bag Barcode/Test</th>
                            <th>HIV</th>
                            <th>HCV</th>
                            <th>HBSAG</th>
                            <th>MP</th>
                            <th>VDRL</th>
                            <th>Action</th>
                        </tr>
                        <tr>
                            <th> <input type="checkbox" class="select-all-valid" title="Select All Valid Bags" checked>
                          </th>
                            <th>Method</th>
                            @foreach(['HIV','HCV','HBSAG','MP','VDRL','NAT'] as $testType)
                                <th>{{ $methods[$testType] ?? '' }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($uniqueBags as $bag)
                            @php
                                $tests = [];
                                foreach(['HIV','HCV','HBSAG','MP','VDRL'] as $t) {
                                    $tests[$t] = $bag->ttdTests->firstWhere('test_type', $t);
                                }
                                $isMoved = $bag->valid_or_invalid === 'moved' || $bag->stock_wait === 'moved';
                            @endphp

                            <tr class="ttd-bag-row" 
                                data-bag-id="{{ $bag->id }}" 
                                data-bag-status="{{ $bag->valid_or_invalid }}"
                                data-donor-journey="{{ $bag->donor_journey_id }}">

                                <td>
                                    @if($bag->valid_or_invalid === 'valid')
                                        <input type="checkbox" class="select-bag-checkbox" value="{{ $bag->id }}" data-bag-barcode="{{ $bag->bagbarcode }}" checked>
                                    @elseif($bag->valid_or_invalid === 'invalid')
                                        <i class="fa fa-times-circle text-danger" title="Invalid (Sero-Reactive)"></i>
                                    @endif
                                </td>

                                <td>{{ $bag->bagbarcode }}</td>

                                @foreach(['HIV','HCV','HBSAG','MP','VDRL'] as $t)
                                    @php
                                        $result = trim($tests[$t]->test_result ?? '');
                                        $isReactive = preg_match('/^(positive|reactive)$/i', $result);
                                    @endphp
                                    <td class="{{ $isReactive ? 'text-danger fw-bold' : '' }}">{{ $result }}</td>
                                @endforeach

                                <td class="action-td">
                                    <input type="hidden" name="tdd_validated[{{ $bag->id }}][donor_journey_id]" value="{{ $bag->donor_journey_id }}">
                                    <input type="hidden" name="tdd_validated[{{ $bag->id }}][date]" value="{{ $bag->validated_date ?? $now->format('Y-m-d') }}">
                                    <input type="hidden" name="tdd_validated[{{ $bag->id }}][time]" value="{{ $bag->validated_time ?? $now->format('H:i') }}">
                                    <input type="hidden" name="tdd_validated[{{ $bag->id }}][technician]" value="{{ $bag->validated_by ?? Auth::user()->id }}">
@php
    // Check if any test is positive or reactive
    $hasReactive = collect(['HIV','HCV','HBSAG','MP','VDRL'])
        ->some(fn($t) => preg_match('/^(positive|reactive)$/i', trim($tests[$t]->test_result ?? '')));
@endphp
                                    @if(is_null($bag->valid_or_invalid))
                                        <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
        @if(!$hasReactive)
            <button type="button" 
                class="btn btn-sm btn-success validate-btn" 
                data-bag-id="{{ $bag->id }}" 
                data-bag-barcode="{{ $bag->bagbarcode }}" 
                data-status="valid"
                style="min-width:100px; padding:6px 12px; font-size:0.675rem;">
                Validate
            </button>
        @endif

    <button type="button" 
        class="btn btn-sm btn-danger invalidate-btn" 
        data-bag-id="{{ $bag->id }}" 
        data-bag-barcode="{{ $bag->bagbarcode }}"
        data-status="invalid"
        style="min-width:100px; padding:6px 12px; font-size:0.675rem;">
        Invalidate
    </button>
</div>


                                    @elseif($bag->valid_or_invalid === 'valid')
                                       <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                            <span class="badge bg-success" style="font-size: 11px; padding: 6px 10px;">Valid</span>
                                            <button type="button" class="btn btn-sm btn-primary move-stock-btn" 
                                                data-bag-id="{{ $bag->id }}" data-bag-barcode="{{ $bag->bagbarcode }}" style="padding: 5px 12px; font-size: 12px;">
                                                <i class="fa fa-boxes me-1"></i> Move to Stock
                                            </button>
                                        </div>
                                    @elseif($bag->valid_or_invalid === 'moved' || $bag->stock_wait === 'moved')
                                        <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                            <span class="badge bg-secondary" style="font-size: 11px; padding: 6px 10px;">Moved to Stock</span>
                                        </div>
                                    @elseif($bag->valid_or_invalid === 'invalid')
                                        <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                            <span class="badge bg-danger" style="font-size: 11px; padding: 6px 10px;">
                                                <i class="fa fa-ban me-1"></i> Invalid (Discarded)
                                            </span>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        @endforeach

        @php
            $allDonorBags = $groupedBags->flatten(1)->where('donor_id', $donorID);
            $hasValidBags = $allDonorBags->contains('valid_or_invalid', 'valid');
            $allInvalid = $allDonorBags->isNotEmpty() && $allDonorBags->every(fn($b) => $b->valid_or_invalid === 'invalid');
            $allMoved = $allDonorBags->isNotEmpty() && $allDonorBags->every(fn($b) => in_array($b->valid_or_invalid, ['moved']) || $b->stock_wait === 'moved');
            $firstBag = $allDonorBags->firstWhere('validated_by') ?? $allDonorBags->first();
            $valDateVal = !empty($firstBag->validated_date) 
                ? \Carbon\Carbon::parse($firstBag->validated_date)->format('Y-m-d') 
                : (!empty($donorJourney->ttd_validation_date) ? \Carbon\Carbon::parse($donorJourney->ttd_validation_date)->format('Y-m-d') : $now->format('Y-m-d'));
            $valTimeVal = !empty($firstBag->validated_time) 
                ? \Carbon\Carbon::parse($firstBag->validated_time)->format('H:i') 
                : (!empty($donorJourney->ttd_validation_time) ? \Carbon\Carbon::parse($donorJourney->ttd_validation_time)->format('H:i') : $now->format('H:i'));
            $techName = ($firstBag && $firstBag->validated_by && $firstBag->validatedBy) 
                ? $firstBag->validatedBy->name 
                : (!empty($donorJourney->ttdValidatedBy) ? $donorJourney->ttdValidatedBy->name : Auth::user()->name);
        @endphp
        <!-- ✅ Validation Date, Time & Technician Controls -->
        <div class="d-flex align-items-center mb-3">
            <div class="d-flex flex-wrap gap-3 col-md-8 align-items-center">
                <div class="d-flex align-items-center gap-1">
                    <label class="mb-0 fw-bold small text-nowrap">Date:</label>
                    <input type="date" id="ttd_validation_common_date" class="form-control form-control-sm" 
                        value="{{ $valDateVal }}">
                </div>
                <div class="d-flex align-items-center gap-1">
                    <label class="mb-0 fw-bold small text-nowrap">Time:</label>
                    <input type="time" id="ttd_validation_common_time" class="form-control form-control-sm" 
                        value="{{ $valTimeVal }}">
                </div>
                <div class="d-flex align-items-center gap-1">
                    <label class="mb-0 fw-bold small text-nowrap">Technician:</label>
                    <input type="text" readonly class="form-control form-control-sm" 
                        value="{{ $techName }}">
                </div>
                @if(!empty($donorJourney->ttd_processing_date))
                <div class="d-flex align-items-center">
                    <span class="badge bg-secondary p-1 small" style="font-size: 11px;">
                        Tested: {{ \Carbon\Carbon::parse($donorJourney->ttd_processing_date)->format('d-M-Y') }} {{ !empty($donorJourney->ttd_processing_time) ? \Carbon\Carbon::parse($donorJourney->ttd_processing_time)->format('h:i A') : '' }}
                    </span>
                </div>
                @endif
            </div>

            <div class="col-md-4 text-end">
                @if($hasValidBags)
                    <button type="button" class="btn btn-primary move-selected-stock-btn">
                        Move Selected Bags to Stock
                    </button>
                @elseif($allInvalid)
                    <span class="badge bg-danger p-2" style="font-size: 12px;">
                        <i class="fa fa-ban me-1"></i> All Bags Invalid (Discarded)
                    </span>
                @elseif($allMoved)
                    <span class="badge bg-success p-2" style="font-size: 12px;">
                        <i class="fa fa-check me-1"></i> All Bags Moved to Stock
                    </span>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-info">No TTD bags found for this donor or unvalidated bags.</div>
    @endif
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAllCheckbox = document.querySelector('.select-all-valid');
    const rowCheckboxes = document.querySelectorAll('.select-bag-checkbox');

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            rowCheckboxes.forEach(cb => cb.checked = this.checked);
        });

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                const allChecked = Array.from(rowCheckboxes).every(c => c.checked);
                selectAllCheckbox.checked = allChecked;
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const tables = document.querySelectorAll('.table-responsive table');

    tables.forEach(table => {
        const rows = Array.from(table.querySelectorAll('tbody tr'));

        // Group rows by donor_journey_id
        const donorGroups = {};
        rows.forEach(row => {
            const donorJourneyId = row.dataset.donorJourney;
            if (!donorGroups[donorJourneyId]) donorGroups[donorJourneyId] = [];
            donorGroups[donorJourneyId].push(row);
        });

        // Merge last td for each donor journey
        Object.values(donorGroups).forEach(groupRows => {
            if (groupRows.length > 1) {
                const lastTdIndex = groupRows[0].children.length - 1;
                const firstRow = groupRows[0];

                // Set rowspan for the first row's last td
                firstRow.children[lastTdIndex].rowSpan = groupRows.length;

                // Remove last td from other rows
                groupRows.slice(1).forEach(r => r.children[lastTdIndex].remove());
            }
        });
    });
});
</script>
