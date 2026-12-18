
<style>
/* ==================== Component Processing Form Styling ==================== */

.card {
  border-radius: 10px;
  border: 1px solid #e0e0e0;
  background: #fff;
}

/* Grid layout: auto-fit ensures flexible resizing */
#componentProcessingForm {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 16px 22px; /* vertical and horizontal gaps */
}

/* Input and select consistency */
#componentProcessingForm .form-control,
#componentProcessingForm .form-select {
  font-size: 13px !important;
  padding: 6px 8px;
  border-radius: 6px;
  height: 32px;
}

#componentProcessingForm label {
  font-size: 13.5px !important;
  font-weight: 500;
  color: #333;
  margin-bottom: 3px;
  font-family: 'PT Sans', sans-serif !important;
}

/* Add button styling */
#componentProcessingFormbutton {
  padding: 5px 14px;
  font-size: 14px;
  font-weight: 500;
  border-radius: 6px;
  transition: 0.3s ease;
}
#componentProcessingFormbutton:hover {
  background-color: #0056b3;
}

/* ==================== Component Entries Table ==================== */
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.table {
  font-size: 13px;
  border-collapse: collapse;
  width: 100%;
}

.table th {
  background-color: #f8f9fa;
  font-weight: 600;
  white-space: nowrap;
  text-align: center;
  font-size: 13px;
  vertical-align: middle;
}

.table td {
  vertical-align: middle;
  text-align: center;
  padding: 6px 8px;
}

/* Input field in table (MB Vol) */
.table input[type="number"] {
  width: 90px;
  font-size: 13px;
  padding: 4px 6px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

/* Update button styling */
#componentChildrenFormButton {
  padding: 6px 18px;
  font-size: 14px;
  border-radius: 6px;
  transition: 0.3s;
}
#componentChildrenFormButton:hover {
  background-color: #0056b3;
}

/* ==================== Responsive Layout ==================== */

/* Tablets */
@media (max-width: 992px) {
  #componentProcessingForm {
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  }

  .table th,
  .table td {
    font-size: 12.5px;
    padding: 6px;
  }

  #componentProcessingFormbutton {
    width: 100%;
  }
}

/* Mobiles */
@media (max-width: 600px) {
  #componentProcessingForm {
    grid-template-columns: 1fr 1fr; /* 2 per row for small screens */
    gap: 12px;
  }

  .table {
    font-size: 12px;
  }

  .table th,
  .table td {
    white-space: nowrap;
  }

  #componentProcessingFormbutton,
  #componentChildrenFormButton {
    width: 100%;
    margin-top: 6px;
  }

  h4 {
    font-size: 1rem !important;
  }
}

/* Very small devices (like 360px width) */
@media (max-width: 420px) {
  #componentProcessingForm {
    grid-template-columns: 1fr; /* 1 field per row */
  }

  .table td input[type="number"] {
    width: 70px;
  }
}
</style>

<!-- ==================== Component Processing Form Start ==================== -->
<div class="card shadow-sm mb-4 p-4">
    <!-- Card Header -->
    <h4 style="font-weight:600 !important;font-size: 1.2rem !important;">Component Processing</h4>
    <hr>

    <!-- Form for Component Processing -->
    <form id="componentProcessingForm">

        <!-- Flex container for inputs -->
        <div class="d-flex flex-wrap align-items-end gap-1 mb-3" style="gap: 14px;">

            <!-- ==================== Validated Donor Dropdown Start ==================== -->
      <div class="flex-grow-1" style="max-width:280px;">

    <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Select Validated Donor <span class="text-danger">*</span></label>
    <select id="validatedDonorSelect" class="form-select">
        <option value="">-- Select Donor --</option>

        @if(isset($donorJourney) && $donorJourney && $donorJourney->component_processing_date != null)
            <!-- Only show this donor -->
            <option value="{{ $donorJourney->id }}"
                data-donor="{{ $donorJourney->donor->first_name }} {{ $donorJourney->donor->middle_name }} {{ $donorJourney->donor->last_name }}"
                data-donor-id="{{ $donorJourney->donor_id }}"
                data-component-type="{{ $donorJourney->components->first()->component_type ?? '' }}"
                data-bag-count="{{ $donorJourney->components->first()->bag_count ?? '' }}"
                data-max-process-hrs="{{ $donorJourney->components->first()->component_max_process_hrs ?? 6 }}"
                data-bag-type="{{ $donorJourney->components->first()->component_bag_type ?? '' }}"
                data-machine="{{ $donorJourney->components->first()->component_machine ?? '' }}"
                selected
            >
                {{ $donorJourney->donor->first_name }} {{ $donorJourney->donor->middle_name }} {{ $donorJourney->donor->last_name }} - ({{ $donorJourney->donor->unique_number }})
            </option>
        @else
            <!-- Show all validated donors -->
            @foreach($allValidatedDonorJourney as $vj)
                <option value="{{ $vj->id }}"
                    data-donor="{{ $vj->donor->first_name }} {{ $vj->donor->middle_name }} {{ $vj->donor->last_name }}"
                    data-donor-id="{{ $vj->donor_id }}"
                    data-component-type="{{ $vj->components->first()->component_type ?? '' }}"
                    data-bag-count="{{ $vj->components->first()->bag_count ?? '' }}"
                    data-max-process-hrs="{{ $vj->components->first()->component_max_process_hrs ?? 6 }}"
                    data-bag-type="{{ $vj->donor->bag_type ?? '' }}"
                    data-machine="{{ $vj->components->first()->component_machine ?? '' }}"
                    {{ isset($donorJourney) && $donorJourney->id == $vj->id ? 'selected' : '' }}
                >
                    {{ $vj->donor->first_name }} {{ $vj->donor->middle_name }} {{ $vj->donor->last_name }} - ({{ $vj->donor->unique_number }})
                </option>
            @endforeach
        @endif
    </select>
</div>

            <!-- ==================== Validated Donor Dropdown End ==================== -->

            <!-- ==================== Hidden Fields for Donor & Journey IDs ==================== -->
            <input type="hidden" name="component_processing[donor_id]" id="donorIdField" 
                   value="{{ $donorJourney->donor_id ?? '' }}">
            <input type="hidden" name="donor_journey_id" id="donorJourneyIdField" 
                   value="{{ $donorJourney->id ?? '' }}">
            <!-- ==================== Hidden Fields End ==================== -->

            <!-- ==================== Component Type Dropdown ==================== -->
    <div class="flex-grow-1" style="width: 200px; max-width: 190px;">
    <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Component Type <span class="text-danger">*</span></label>
    <select name="component_processing[component_type]" id="componentType" class="form-select">
        <!-- Options dynamically populated via JS -->
    </select>
</div>
            <!-- ==================== Component Type End ==================== -->

            <!-- ==================== Bag Count Dropdown ==================== -->
            <div class="flex-grow-1" style="width: 200px; max-width: 190px;">
                <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Bag Count</label>
                <select name="component_processing[bag_count]" id="bagCount" class="form-select">
                    <option value="">-- Select --</option>
                    @for($i=1;$i<=10;$i++)
                        <option value="{{ $i }}" 
                            {{ isset($donorJourney) && optional($donorJourney->components->first())->bag_count == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
            <!-- ==================== Bag Count End ==================== -->

            <!-- ==================== Max Process Hrs Input ==================== -->
            <div class="flex-grow-1" style="width: 200px; max-width: 190px;">
                <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;"> Process with in Hrs</label>
                <input type="number" class="form-control" name="component_processing[max_process_hrs]" id="maxProcessHrs"
                       value="{{ isset($donorJourney) ? optional($donorJourney->components->first())->component_max_process_hrs ?? 6 : 6 }}" min="1">
            </div>
            <!-- ==================== Max Process Hrs End ==================== -->

            <!-- ==================== Bag Type Dropdown ==================== -->
            
          <div class="flex-grow-1" style="width: 190px; max-width: 190px;">
    <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Bag Type</label>
    <select id="bagType" class="form-select" disabled>
        @foreach(['SDP_250','SINGLE_350','DS_350','DS_450','TBS_350','TBS_450','QBS_350','QBS_450'] as $bag)
            <option value="{{ $bag }}" {{ isset($donor) && $donor->bag_type == $bag ? 'selected' : '' }}>
                {{ $bag }}
            </option>
        @endforeach
    </select>
    <!-- Hidden input to submit the bag type -->
    <input type="hidden" name="component_processing[bag_type]" id="bagTypeHidden" value="{{ isset($donor) ? $donor->bag_type : '' }}">
</div>
            <!-- ==================== Bag Type End ==================== -->

            <!-- ==================== Machine Input ==================== -->
            <!--<div class="flex-grow-1" style="width: 200px; " >-->
                <!--<label class="form-label">Machine</label>-->
                <input type="hidden" class="form-control" name="component_processing[machine]" id="machine"
                       value="no"
                       placeholder="Enter Machine">
            <!--</div>-->
            <!-- ==================== Machine End ==================== -->

            <!-- ==================== Date Input ==================== -->
            <div class="flex-grow-1" style="width: 198px; max-width: 190px;">
                <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Processing Date</label>
                <input type="date" class="form-control" name="component_processing[date]" id="component_processing_date"
                       value="{{ old('component_processing.date', !empty($donorJourney->component_processing_date) ? \Carbon\Carbon::parse($donorJourney->component_processing_date)->format('Y-m-d') : (!empty(optional($donorJourney->components->first())->component_date) ? \Carbon\Carbon::parse(optional($donorJourney->components->first())->component_date)->format('Y-m-d') : date('Y-m-d'))) }}">
            </div>
            <!-- ==================== Date End ==================== -->

            <!-- ==================== Time Input ==================== -->
            <div class="flex-grow-1" style="width: 195px; max-width: 190px;">
                <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Processing Time</label>
                <input type="time" class="form-control" name="component_processing[time]" id="component_processing_time"
                       value="{{ old('component_processing.time', !empty($donorJourney->component_processing_time) ? \Carbon\Carbon::parse($donorJourney->component_processing_time)->format('H:i') : (!empty(optional($donorJourney->components->first())->component_time) ? \Carbon\Carbon::parse(optional($donorJourney->components->first())->component_time)->format('H:i') : date('H:i'))) }}">
            </div>
            <!-- ==================== Time End ==================== -->

            <!-- ==================== Technician Input ==================== -->
      <div class="flex-grow-1" style="width: 185px; max-width: 190px;">
    <label class="form-label" style="font-weight: 500; margin-bottom: 3px; font-size:14px !important; font-family: 'PT Sans', sans-serif !important;">Technician</label>
    <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
    <input type="hidden" name="component_processing[technician]" value="{{ Auth::user()->id }}">
</div>

</div>
<div class="flex-grow-1 mb-3" style="text-align:end">
    <button type="button" class="btn btn-primary" 
            id="componentProcessingFormbutton" 
            style="min-width: 60px;">
      Add
    </button>
            <!-- ==================== Technician End ==================== -->
       
        </div>
        
            </form>
        <!-- ==================== Form Inputs Flex Container End ==================== -->

        <!-- ==================== Component Entries Table Start ==================== -->
<form id="componentProcessingEach">
    <div class="card shadow-sm mb-1 p-2">
        <h4 >Component Entries</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Bag Barcode</th>
                        <th>Collection Date & Time</th>
                        <th>Gender</th>
                        <th>Component</th>
                        <th>Segment No / Tube No</th>
                        <th>MB Vol</th>
                    </tr>
                </thead>
                <tbody>
@php $hasChildren = false; @endphp

{{-- First, try to show allValidatedDonorJourney children --}}
@forelse($allValidatedDonorJourney as $vj)
    @foreach($vj->components as $component)
        @forelse($component->children as $child)
            @php $hasChildren = true; @endphp
            <tr>
                <td>{{ $child->bagbarcode }}</td>
                <td>{{ \Carbon\Carbon::parse($child->collection_date . ' ' . $child->collection_time)->format('d-M-Y h:i A') }}</td>
                <td>{{ $child->gender }}</td>
                <td>{{ $child->component }}</td>
                <td>{{ $child->segment_tube_no }}</td>
                <td>
<div style="
  display: flex; 
  align-items: center;         /* 👈 vertically center text & input */
  gap: 8px;                    /* 👈 small spacing between them */
">
  <span style="
    font-size: 14px; 
    font-weight: 500;
    white-space: nowrap;       /* prevent wrapping */
  ">
    {{ explode('_', $component->component_bag_type ?? '')[1] ?? '' }}
  </span>

  <div>
    <input type="hidden" name="component_processing_journey[]" value="{{ $child->donor_journey_id }}">
    <input type="hidden" name="component_child[]" value="{{ $child->id }}">
    <input 
      type="number" 
      name="mb_vol[{{ $child->id }}]" 
      value="{{ $child->mb_vol }}" 
      class="form-control form-control-sm" 
      min="0"
      style="width: 90px; padding: 4px 6px; font-size: 13px;"  
    >
  </div>
</div>
 
                </td>
            </tr>
        @empty
            {{-- No children for this component, do nothing --}}
        @endforelse
    @endforeach
@empty
    {{-- Do nothing here, will check $donorJourney later --}}
@endforelse

{{-- If no children found in allValidatedDonorJourney, fallback to donorJourney --}}
@if(!$hasChildren && isset($donorJourney) && $donorJourney && $donorJourney->components)
    @foreach($donorJourney->components as $component)
        @foreach($component->children as $child)
            <tr>
                <td>{{ $child->bagbarcode }}</td>
                <td>{{ \Carbon\Carbon::parse($child->collection_date . ' ' . $child->collection_time)->format('d-M-Y h:i A') }}</td>
                <td>{{ $child->gender }}</td>
                <td>{{ $child->component }}</td>
                <td>{{ $child->segment_tube_no }}</td>
                <td>
                    <input type="hidden" name="component_processing_journey[]" value="{{ $child->donor_journey_id }}">
                    <input type="hidden" name="component_child[]" value="{{ $child->id }}">
                   <input type="number" name="mb_vol[{{ $child->id }}]" 
                           value="{{ $child->mb_vol ?? 0}}" 
                           class="form-control form-control-sm" min="0">
                </td>
            </tr>
        @endforeach
    @endforeach
@endif

{{-- Show no data row if nothing at all --}}
@if(!$hasChildren && (!isset($donorJourney) || !$donorJourney || !$donorJourney->components))
    <tr>
        <td colspan="6" class="text-center">No component data found.</td>
    </tr>
@endif
</tbody>


            </table>
        </div>

        <div class="mt-2">
            <button type="button" class="btn btn-primary" id="componentChildrenFormButton">Update</button>
        </div>
    </div>
</form>
<div id="componentSDPForm" style="display:none;">
    <div class="card shadow-sm mb-1 p-2">
        <h4>TEST</h4>
        <div class="d-flex flex-wrap align-items-end gap-1 mb-3" style="gap: 14px;">
            
            <!-- PLT -->
            <div class="flex-grow-1" style="max-width: 190px;">
                <label class="form-label">
                    PLT (10&sup3;/&micro;L)
                </label>
<input type="number" class="form-control"
       name="component_processing[plt]"
       id="component_processing_plt"
       value="{{ isset($donorJourney) ? ($donorJourney->component_plt ?? '') : '' }}"
       min="1.5" step="0.1">

            </div>

            <!-- HB -->
            <div class="flex-grow-1" style="max-width: 190px;">
                <label class="form-label">
                    HB (gm/dl)
                </label>
                <input type="number" class="form-control"
                       name="component_processing[hb]"   value="{{ isset($donorJourney) ? ($donorJourney->component_hb ?? '') : '' }}"
                       id="component_processing_hb"
                       min="12" step="0.1">
            </div>

        </div>
    </div>
</div>



</div>
<!-- ==================== Component Processing Form End ==================== -->
<script>
    
</script>
