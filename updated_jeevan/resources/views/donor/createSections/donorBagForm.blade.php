 <h4 class="card-title">Donor Bag Details</h4>
                  <hr> 
<form id="donorBagForm" action="{{ route('donors.update.bag', ['company' => $company]) }}" method="POST">
  @csrf

<input type="hidden" name="donor_id" value="{{ $donor->id ?? '' }}">
    
  


  <div class="row">
     <div class="form-group col-md-3">
  <label>Unique Number</label>
  <input type="text" class="form-control" name="unique_number" value="{{ $uniqueNo ?? '' }}" id="uniqueNumber" placeholder="Auto-generated upon completion" readonly>
  <small class="text-muted">Unique number will be generated on final submission</small>
</div>
  
    <div class="form-group col-md-3">
      <label>Bag Type / Component Type<span class="text-danger"> *</span></label>
      <select class="form-control" id="bag_type" name="bag_type" >
        <option value="">-- Select --</option>
        <option value="SDP_250" class="sdp-option">SDP 250</option>
        <option value="SINGLE_350">Single 350</option>
        <option value="DS_350">DS 350</option>
        <option value="DS_450">DS 450</option>
        <option value="TBS_350">TBS 350</option>
        <option value="TBS_450">TBS 450</option>
        <option value="QBS_350">QBS 350</option>
        <option value="QBS_450">QBS 450</option>
      </select>
    </div>
    <div class="form-group col-md-3">
      <label>Manufacturer<span class="text-danger"> *</span></label>
<select class="form-control" name="manufacturer">
    <option value="">-- Select --</option>
    <option value="Baxter">Baxter</option>
    <!--<option value="Fresenius">Fresenius</option>-->
    <option value="Haemonetics">Haemonetics</option>
    <option value="Hll">Hll</option>
    <option value="JMS">JMS</option>
    <option value="Mitra">Mitra</option>
    <option value="Penpol">Penpol</option>
    <option value="Polymed">Polymed</option>
    <option value="Terumo">Terumo</option>
</select>


    </div>

    <div class="form-group col-md-3">
      <label>Batch Number<span class="text-danger"> *</span></label>
      <input type="text" class="form-control" name="batch_number" placeholder="Enter Batch Number" >
    </div>
    <div class="form-group col-md-3">
      <label>Segment (Tube No.)<span class="text-danger"> *</span></label>
      <input type="text" class="form-control" name="segment" placeholder="Enter Segment/Tube No." >
    </div>
    <div class="form-group col-md-3">
      <label>ML<span class="text-danger"> *</span></label>
      <input type="text" class="form-control" id="bag_ml" name="ml" placeholder="Auto-filled by Bag Type" readonly>
    </div>


   
       <div class="form-group col-md-3">
      <label>Date</label>
      <input type="date" id="currentDate" class="form-control" name="donation_date" value="{{ date('Y-m-d') }}">
    </div>
    <div class="form-group col-md-3">
      <label>Time</label>
      <input type="time" id="currentTime" class="form-control" name="donation_time" value="{{ date('H:i') }}">
    </div>
     <div class="form-group col-md-3">
      <label>Do you want to print barcode?</label><br>
      <input type="radio" name="print_barcode" value="Yes"> Yes
      <input type="radio" name="print_barcode" value="No" class="ml-3"> No
    </div>
    <div class="form-group col-md-3">
      <label>Technician Name</label>
      <input type="text" class="form-control"  value="{{Auth::user()->name}}" readonly>
    </div>
  </div>



  <!-- Buttons -->
  <div class="row">
    <div class="col-md-12 text-right">
      <button type="submit" class="btn btn-info">Save Bag Details</button>
      <button type="button" class="btn btn-dark" onclick="showStep(2)">Back</button>
    </div>
  </div>
  <!-- ✅ Client-Side Validation Script -->
 

</form>