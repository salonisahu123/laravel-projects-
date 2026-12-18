 <h4 class="card-title">Donor Bag Details</h4>
                  <hr>
<form id="donorBagForm" action="{{ route('donors.update.bag', ['company' => $company]) }}" method="POST">
  @csrf
  <input type="hidden" name="donor_id" value="{{ $donor->id ?? '' }}">

  <div class="row">
          <div class="form-group col-md-4">
      <label>Unique Number</label>
      <input type="text" class="form-control" name="unique_number" id="uniqueNumber" placeholder="Auto-generated upon completion" 
        value="{{ old('unique_number', $donor->unique_number ?? '') }}" readonly>
      <small class="text-muted">Unique number will be generated on final submission</small>
    </div>
  

    <div class="form-group col-md-4">
      <label>Bag Type / Component Type<span class="text-danger"> *</span></label>
      <select class="form-control" id="bag_type" name="bag_type" >
        <option value="">-- Select --</option>
        @foreach(['SDP_250','SINGLE_350','DS_350','DS_450','TBS_350','TBS_450','QBS_350','QBS_450'] as $type)
          <option value="{{ $type }}" class="{{ $type === 'SDP_250' ? 'sdp-option' : '' }}" {{ old('bag_type', $donor->bag_type ?? '') == $type ? 'selected' : '' }}>
            {{ $type === 'SDP_250' ? 'SDP 250' : $type }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="form-group col-md-4">
      <label>Manufacturer</label>
      <select class="form-control" name="manufacturer">
    <option value="">-- Select --</option>

    @php
        $selectedManufacturer = strtoupper(old('manufacturer', $donor->manufacturer ?? ''));
    @endphp

    <option value="BAXTER"      {{ $selectedManufacturer == 'BAXTER' ? 'selected' : '' }}>Baxter</option>
    <!--<option value="FRESENIUS"   {{ $selectedManufacturer == 'FRESENIUS' ? 'selected' : '' }}>Fresenius</option>-->
    <option value="HAEMONETICS" {{ $selectedManufacturer == 'HAEMONETICS' ? 'selected' : '' }}>Haemonetics</option>
    <option value="HLL"         {{ $selectedManufacturer == 'HLL' ? 'selected' : '' }}>Hll</option>
    <option value="JMS"         {{ $selectedManufacturer == 'JMS' ? 'selected' : '' }}>Jms</option>
    <option value="MITRA"       {{ $selectedManufacturer == 'MITRA' ? 'selected' : '' }}>Mitra</option>
    <option value="PENPOL"      {{ $selectedManufacturer == 'PENPOL' ? 'selected' : '' }}>Penpol</option>
    <option value="POLYMED"     {{ $selectedManufacturer == 'POLYMED' ? 'selected' : '' }}>Polymed</option>
    <option value="TERUMO"      {{ $selectedManufacturer == 'TERUMO' ? 'selected' : '' }}>Terumo</option>
</select>

<!--<select class="form-control" name="manufacturer" >-->
<!--    <option value="">-- Select --</option>-->
<!--    <option value="BAXTER" {{ old('manufacturer', $donor->manufacturer ?? '') == 'BAXTER' ? 'selected' : '' }}>Baxter</option>-->
<!--    <option value="FRESENIUS" {{ old('manufacturer', $donor->manufacturer ?? '') == 'FRESENIUS' ? 'selected' : '' }}>Fresenius</option>-->
<!--    <option value="HAEMONETICS" {{ old('manufacturer', $donor->manufacturer ?? '') == 'HAEMONETICS' ? 'selected' : '' }}>Haemonetics</option>-->
<!--    <option value="HLL" {{ old('manufacturer', $donor->manufacturer ?? '') == 'HLL' ? 'selected' : '' }}>Hll</option>-->
<!--    <option value="JMS" {{ old('manufacturer', $donor->manufacturer ?? '') == 'JMS' ? 'selected' : '' }}>Jms</option>-->
<!--    <option value="MITRA" {{ old('manufacturer', $donor->manufacturer ?? '') == 'MITRA' ? 'selected' : '' }}>Mitra</option>-->
<!--    <option value="PENPOL" {{ old('manufacturer', $donor->manufacturer ?? '') == 'PENPOL' ? 'selected' : '' }}>Penpol</option>-->
<!--    <option value="POLYMED" {{ old('manufacturer', $donor->manufacturer ?? '') == 'POLYMED' ? 'selected' : '' }}>Polymed</option>-->
<!--    <option value="TERUMO" {{ old('manufacturer', $donor->manufacturer ?? '') == 'TERUMO' ? 'selected' : '' }}>Terumo</option>-->
<!--</select>-->


    </div>

    <div class="form-group col-md-4">
      <label>Batch Number</label>
      <input type="text" class="form-control" name="batch_number" placeholder="Enter Batch Number" 
        value="{{ old('batch_number', $donor->batch_number ?? '') }}" >
    </div>
    <div class="form-group col-md-4">
      <label>Segment (Tube No.)</label>
      <input type="text" class="form-control" name="segment" placeholder="Enter Segment/Tube No." 
        value="{{ old('segment', $donor->segment ?? '') }}" >
    </div>
    <div class="form-group col-md-4">
      <label>ML</label>
      <input type="text" class="form-control" id="bag_ml" name="ml" placeholder="Auto-filled by Bag Type" 
        value="{{ old('ml', $donor->ml ?? '') }}" readonly>
    </div>

 
        <div class="form-group col-md-4">
      <label>Date</label>
      <input type="date" id="currentDate" class="form-control" name="donation_date" 
        value="{{ $donor->donation_date }}">
    </div>
    <div class="form-group col-md-4">
      <label>Time</label>
      <input type="time" id="currentTime" class="form-control" name="donation_time"
        value="{{ $donor->donation_time }}">
    </div>
       <div class="form-group col-md-4">
      <label>Do you want to print barcode?</label><br>
      <input type="radio" name="print_barcode" value="Yes" {{ old('print_barcode', $donor->print_barcode ?? '') == 'Yes' ? 'checked' : '' }}> Yes
      <input type="radio" name="print_barcode" value="No" class="ml-3" {{ old('print_barcode', $donor->print_barcode ?? '') == 'No' ? 'checked' : '' }}> No
    </div>
     <div class="form-group col-md-4">
      <label>Technician Name</label>
      <input type="text" class="form-control"  value="{{Auth::user()->name}}" readonly>
    </div>
    
  </div>



  <div class="row">
    <div class="col-md-12 text-right">
      <button type="submit" class="btn btn-primary">Update Bag Details</button>
      <button type="button"  class="btn btn-dark" id="backToMedical">Back</button>
    </div>
  </div>
</form>
