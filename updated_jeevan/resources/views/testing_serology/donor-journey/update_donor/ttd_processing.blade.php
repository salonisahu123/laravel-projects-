<style>
/* ===== Responsive Scrollable Table ===== */
.ttd-error {
    color: #e63946;   /* Red text */
    font-size: 12px;
    margin-top: 3px;
    font-weight: 500;
}

.ttd-table-wrapper {
  width: 100%;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  border-radius: 8px;
  background: #fff;
}

/* ===== Table Design ===== */
#ttdTable {
  width: 100%;
  min-width: 700px;
  border-collapse: separate;
  border-spacing: 0;
  font-family: 'Roboto', sans-serif;
  font-size: 14px;
  text-align: center;
}

#ttdTable th, #ttdTable td {
  white-space: nowrap;
  padding: 8px 10px;
  vertical-align: middle;
}

#ttdTable thead {
  position: sticky;
  top: 0;
  z-index: 2;
  background: #f8f9fa;
}

.ttd-method-select {
  width: 100%;
  font-size: 13px;
}

/* ===== Mobile & Tablet Adjustments ===== */
@media (max-width: 1024px) {
  #ttdTable {
    min-width: 600px;
  }
}

@media (max-width: 768px) {
  #ttdTable {
    min-width: 550px;
  }

  #ttdTable th, #ttdTable td {
    font-size: 12.5px;
    padding: 6px 8px;
  }
}

@media (max-width: 480px) {
  #ttdTable {
    min-width: 500px;
  }

  .ttd-method-select {
    font-size: 12px;
  }
}
</style>

<div class="card shadow-sm mb-4 p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
        <h3 class="mb-0">TTD Processing</h3>
        @if(!empty($donorJourney->component_processing_date))
        <div class="text-muted small">
            <strong>Component Processed:</strong> 
            {{ \Carbon\Carbon::parse($donorJourney->component_processing_date)->format('d-M-Y') }} 
            {{ !empty($donorJourney->component_processing_time) ? \Carbon\Carbon::parse($donorJourney->component_processing_time)->format('h:i A') : '' }}
        </div>
        @endif
    </div>
    <hr class="mt-2 mb-3">

    <!-- Date, Time & Search Bar -->
    <div class="row mb-3 align-items-end g-2">
        <div class="col-md-3 col-sm-6">
            <label class="form-label fw-semibold" style="font-size: 13px;">TTD Testing Date</label>
            <input type="date" id="ttd_processing_date" name="ttd_processing_date" class="form-control"
                value="{{ !empty($donorJourney->ttd_processing_date) ? \Carbon\Carbon::parse($donorJourney->ttd_processing_date)->format('Y-m-d') : date('Y-m-d') }}">
        </div>
        <div class="col-md-2 col-sm-6">
            <label class="form-label fw-semibold" style="font-size: 13px;">TTD Testing Time</label>
            <input type="time" id="ttd_processing_time" name="ttd_processing_time" class="form-control"
                value="{{ !empty($donorJourney->ttd_processing_time) ? \Carbon\Carbon::parse($donorJourney->ttd_processing_time)->format('H:i') : date('H:i') }}">
        </div>
        <div class="col-md-4 col-sm-6">
            <label class="form-label fw-semibold" style="font-size: 13px;">Search Bag Barcode</label>
            <input type="text" id="bagSearch" placeholder="Search by Bag Barcode" class="form-control">
        </div>
    </div>

    @php
    
        $hasDonorBags = isset($groupedBags) && $groupedBags->isNotEmpty() && $groupedBags->flatten()->contains(function($item) use ($donorID) {
            return $item->donor_id == $donorID;
        });
      
    @endphp

    @if($hasDonorBags)
        @foreach($groupedBags as $pattern => $bags)
            @if($bags->first()->donor_id == $donorID)
                @php
                    $methods = json_decode($pattern, true);
                    $now = \Carbon\Carbon::now();
                @endphp

                <div class="table-responsive">
                    <table class="table table-bordered mb-4 align-middle text-center" id="ttdTable">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center fw-bold">
                                    <input type="checkbox" id="selectAllBags">
                                </th>
                                <th class="text-center fw-bold">Bag Barcode/Test</th>
                                <th class="text-center fw-bold">HIV</th>
                                <th class="text-center fw-bold">HCV</th>
                                <th class="text-center fw-bold">HBSAG</th>
                                <th class="text-center fw-bold">VDRL</th>
                                <th class="text-center fw-bold">MP</th>
                                <!--<th class="text-center fw-bold">Action</th>-->
                            </tr>
                            <tr>
                                <th>Select</th>
                                <th>Method</th>
                                @foreach(['HIV','HCV','HBSAG','VDRL','MP'] as $testType)
                                    <th>
                                        @php
                                            $methodOptions = ['Rapid', 'Elisa', 'CLIA', 'NAT'];
                                            if ($testType === 'MP') {
                                                $methodOptions[] = 'By Slide';
                                            }
                                            if ($testType === 'VDRL') {
                                                $methodOptions[] = 'RPR';
                                            }
                                        @endphp
                                        <select class="form-select ttd-method-select" data-test="{{ strtolower($testType) }}"
                                                {{ $bags->first()->valid_or_invalid === 'moved' ? 'disabled' : '' }}>
                                            <option value="">-- Select --</option>
                                            @foreach($methodOptions as $val)
                                                <option value="{{ $val }}" {{ ($methods[$testType] ?? '') === $val ? 'selected' : '' }}>
                                                    {{ $val }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </th>
                                @endforeach
                                <!--<th></th>-->
                            </tr>
                        </thead>

                       <tbody>
@foreach($bags as $bag)
    @if($bag->donor_id == $donorID)

        @php
            $tests = [];
            foreach(['HIV','HCV','HBSAG','VDRL','MP'] as $t) {
                $tests[$t] = $bag->ttdTests->firstWhere('test_type', $t);
            }
            $isMoved = $bag->valid_or_invalid === 'moved' && $bag->stock_wait === 'moved';
        @endphp

        <tr class="ttd-bag-row" data-bag-id="{{ $bag->id }}">

            <!-- COLUMN 1: CHECKBOX (NOW FIXED & CORRECT POSITION) -->
            <td>
                <input type="checkbox" class="bag-select-checkbox" data-bag-id="{{ $bag->id }}">
            </td>

            <!-- COLUMN 2: BAG BARCODE -->
            <td>
                {{ $bag->bagbarcode }}

                <!-- Hidden journey fields MUST be inside td, not break td -->
                <input type="hidden" class="donor-journey-id" value="{{ $bag->donor_journey_id }}">
                <input type="hidden" class="donor-journey-data-id" value="{{ $bag->id }}">
            </td>

            <!-- COLUMN 3–7: TEST RESULTS -->
            @foreach(['HIV','HCV','HBSAG','VDRL','MP'] as $t)
                <td>
                    <select class="form-select ttd-bag-select"
                            data-test="{{ strtolower($t) }}"
                            {{ $isMoved ? 'disabled' : '' }}>
                        <option value="">-- Select --</option>

                        @if(in_array($t, ['HIV','HCV','HBSAG','VDRL']))
                            <option value="Reactive" {{ ($tests[$t]->test_result ?? '') === 'Reactive' ? 'selected' : '' }}>Reactive</option>
                            <option value="Non-Reactive" {{ ($tests[$t]->test_result ?? '') === 'Non-Reactive' ? 'selected' : '' }}>Non-Reactive</option>
                        @else
                            <option value="Positive" {{ ($tests[$t]->test_result ?? '') === 'Positive' ? 'selected' : '' }}>Positive</option>
                            <option value="Negative" {{ ($tests[$t]->test_result ?? '') === 'Negative' ? 'selected' : '' }}>Negative</option>
                        @endif

                    </select>
                </td>
            @endforeach

            <!-- COLUMN 8: EMPTY ACTION COLUMN -->
<!--           <td class="text-center">-->
<!--    <button type="button" class="btn btn-dark btn-sm remove-bag-btn" data-id="{{ $bag->donor_journey_data_id }}">-->
<!--        <i class="fa fa-times text-white"></i>-->
<!--    </button>-->
<!--</td>-->

        </tr>

    @endif
@endforeach
</tbody>


                    </table>
                </div>
            @endif
        @endforeach
    @else
        <!-- Fallback table when no groupedBags exist -->
        <div class="table-responsive">
            <table class="table table-bordered" id="ttdTable">
                <thead class="table-light">
                    <tr>
                        <th> Select</th>
                        <th>Bag Barcode / Test</th>
                        <th>HIV</th>
                        <th>HCV</th>
                        <th>HBSAG</th>
                        <th>VDRL</th>
                        <th>MP</th>
                        <!--<th>Action</th>-->
                    </tr>
                    <tr id="methodRow">
                        <th><input type="checkbox" id="selectAllBags"></th>
                        <td>Method</td>
                        @foreach(['hiv','hcv','hbsag','vdrl','mp'] as $test)
                            <td>
                                @php
                                    $methodOptions = ['Rapid','Elisa','CLIA','NAT'];
                                    if ($test === 'vdrl') {
                                        $methodOptions[] = 'RPR';
                                    }
                                    if ($test === 'mp') {
                                        $methodOptions[] = 'By Slide';
                                    }
                                @endphp
                                <select class="form-select ttd-method-select" data-test="{{ $test }}">
                                    <option value="">-- Select --</option>
                                    @foreach($methodOptions as $val)
                                        <option value="{{ $val }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>
                        @endforeach
                        <!--<td></td>-->
                    </tr>
                </thead>
                <tbody id="ttdTableBody">
                    {{-- dynamically added rows should follow same structure:
                         <tr class="ttd-bag-row">
                              <td><input type="checkbox" class="bag-select-checkbox"></td>
                              <td>bagbarcode + hidden .donor-journey-id / .donor-journey-data-id</td>
                              ...
                         </tr>
                    --}}
                </tbody>
            </table>
        </div>
    @endif
</div>
