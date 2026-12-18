
@extends('admin.employee.profile.layout')

@section('profile_title', 'Identity & Addresses')
@section('profile_description', 'Manage Identity records, verifications, and addresses.')



@section('profile_content')
@php
    $identity = $employee->identity;
@endphp
<div class="row">
    <!-- Main Content (Left) -->
    <div class="col-lg-8 pe-lg-4 border-end">
        
        <!-- Bank Details -->
        <div class="mb-4 pb-3 border-bottom">
            <h6 class="fw-bold fs-14 text-dark mb-3">Bank Details</h6>
            <form action="{{ route('employee.profile.identity.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $employee->id }}">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">Bank Name</label></div>
                    <div class="col-md-8">
                        <input type="text" name="bank_name" class="form-control form-control-sm" value="{{ $identity->bank_name ?? '' }}" placeholder="e.g. HDFC Bank">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">IFSC Code</label></div>
                    <div class="col-md-8">
                        <input type="text" name="ifsc" class="form-control form-control-sm text-uppercase" value="{{ $identity->ifsc ?? '' }}" placeholder="HDFC0001234">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">Account Number</label></div>
                    <div class="col-md-8">
                        <input type="text" name="account_number" class="form-control form-control-sm" value="{{ $identity->account_number ?? '' }}" placeholder="01234567890">
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn-hrms-crimson"><i class="ri-save-line"></i> Save</button>
                    @if(isset($identity) && $identity->is_bank_verified)
                        <span class="badge bg-success-subtle text-success border border-success d-inline-flex align-items-center px-2 py-1"><i class="ri-checkbox-circle-line me-1"></i> Verified</span>
                    @else
                        <button type="submit" name="action" value="verify_bank" class="btn btn-sm btn-outline-success px-3"><i class="ri-shield-check-line me-1"></i> Verify Now</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Aadhar Number -->
        <div class="mb-4 pb-3 border-bottom">
            <h6 class="fw-bold fs-14 text-dark mb-3">Aadhaar Number</h6>
            <form action="{{ route('employee.profile.identity.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $employee->id }}">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">Aadhaar (12-digit)</label></div>
                    <div class="col-md-8">
                        <input type="text" name="aadhaar_number" class="form-control form-control-sm" maxlength="12" value="{{ $identity->aadhaar_number ?? '' }}" placeholder="1234 5678 9012">
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn-hrms-crimson"><i class="ri-save-line"></i> Save</button>
                    @if(isset($identity) && $identity->is_aadhaar_verified)
                        <span class="badge bg-success-subtle text-success border border-success d-inline-flex align-items-center px-2 py-1"><i class="ri-checkbox-circle-line me-1"></i> Verified</span>
                    @else
                        <button type="submit" name="action" value="verify_aadhaar" class="btn btn-sm btn-outline-success px-3"><i class="ri-shield-check-line me-1"></i> Verify Now</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Income Tax PAN -->
        <div class="mb-4 pb-3 border-bottom">
            <h6 class="fw-bold fs-14 text-dark mb-3">Income Tax PAN</h6>
            <form action="{{ route('employee.profile.identity.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $employee->id }}">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">PAN (10-digit)</label></div>
                    <div class="col-md-8">
                        <input type="text" name="pan_number" class="form-control form-control-sm text-uppercase" maxlength="10" value="{{ $identity->pan_number ?? '' }}" placeholder="ABCDE1234F">
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn-hrms-crimson"><i class="ri-save-line"></i> Save</button>
                    @if(isset($identity) && $identity->is_pan_verified)
                        <span class="badge bg-success-subtle text-success border border-success d-inline-flex align-items-center px-2 py-1"><i class="ri-checkbox-circle-line me-1"></i> Verified</span>
                    @else
                        <button type="submit" name="action" value="verify_pan" class="btn btn-sm btn-outline-success px-3"><i class="ri-shield-check-line me-1"></i> Verify Now</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- General Information -->
        <div class="mb-2">
            <h6 class="fw-bold fs-14 text-dark mb-3">General Information</h6>
            <form action="{{ route('employee.profile.identity.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $employee->id }}">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">Passport #</label></div>
                    <div class="col-md-8">
                        <input type="text" name="passport" class="form-control form-control-sm" value="{{ $identity->passport ?? '' }}">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">Driving License #</label></div>
                    <div class="col-md-8">
                        <input type="text" name="driving_license" class="form-control form-control-sm" value="{{ $identity->driving_license ?? '' }}">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">Blood Group</label></div>
                    <div class="col-md-8">
                        <select name="blood_group" class="form-select form-select-sm">
                            <option value="">- Select -</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                <option value="{{ $bg }}" {{ isset($identity) && $identity->blood_group == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">PF UAN</label></div>
                    <div class="col-md-8">
                        <input type="text" name="pf_uan" class="form-control form-control-sm" value="{{ $identity->pf_uan ?? '' }}">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4"><label class="mb-0 fs-13 text-muted">ESI IP Number</label></div>
                    <div class="col-md-8">
                        <input type="text" name="esi_number" class="form-control form-control-sm" value="{{ $identity->esi_number ?? '' }}">
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn-hrms-crimson"><i class="ri-save-line"></i> Save Information</button>
                </div>
            </form>
        </div>
        
    </div>
    
    <!-- Sidebar (Right) -->
    <div class="col-lg-4 ps-lg-4 mt-4 mt-lg-0">
        <div class="p-3 bg-light rounded border">
            <h6 class="fw-bold fs-14 mb-2 text-dark">KYC Status</h6>
            <p class="text-muted small mb-3">If you have completed KYC of the employee as per your company policy, mark the KYC done below.</p>
            <form action="{{ route('employee.profile.identity.update') }}" method="POST" id="kycForm">
                @csrf
                <input type="hidden" name="id" value="{{ $employee->id }}">
                <input type="hidden" name="is_kyc_done_submit" value="1">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_kyc_done" id="is_kyc_done" value="1" {{ isset($identity) && $identity->is_kyc_done ? 'checked' : '' }} onchange="document.getElementById('kycForm').submit();">
                    <label class="form-check-label fs-13 fw-semibold" for="is_kyc_done">KYC Completed</label>
                </div>
            </form>
            @if(isset($identity) && $identity->is_kyc_done)
                <div class="text-success small fw-bold"><i class="ri-checkbox-circle-fill me-1"></i> Status: KYC Verified</div>
            @else
                <div class="text-warning small fw-bold"><i class="ri-time-line me-1"></i> Status: KYC Pending</div>
            @endif
        </div>
        
        <!-- Addresses -->
        <div class="mt-4 p-3 bg-light rounded border">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold fs-14 text-dark mb-0">Addresses</h6>
                <button type="button" class="btn-hrms-crimson" style="padding: 4px 10px; font-size: 12px; border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#addressModal" onclick="resetAddressForm()">
                    <i class="ri-add-line"></i> Add
                </button>
            </div>
            
            @if($employee->addresses->count() == 0)
            <div class="text-center text-muted p-4 border rounded bg-white">
                <i class="ri-map-pin-line" style="font-size: 24px;"></i>
                <p class="mt-2 mb-0 small">No addresses saved</p>
            </div>
            @else
            <div class="row">
                @foreach($employee->addresses as $address)
                <div class="col-12 mb-3">
                    <div class="card shadow-none border h-100 mb-0">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-light text-dark border">{{ $address->type }}</span>
                                <div>
                                    <a href="javascript:void(0)" class="text-primary me-2" onclick="editAddress({{ $address }})"><i class="ri-pencil-line"></i></a>
                                    <a href="javascript:void(0)" class="text-danger" onclick="confirmDelete(event, 'delete-address-{{ $address->id }}', 'Are you sure you want to delete this address?');"><i class="ri-delete-bin-line"></i></a>
                                    <form id="delete-address-{{ $address->id }}" action="{{ route('employee.profile.address.destroy', $address->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </div>
                            <p class="mb-1 text-dark fs-13">{{ $address->address1 }} {{ $address->address2 }}</p>
                            <p class="mb-0 text-muted small">{{ $address->city }}, {{ $address->state }} {{ $address->zipcode }}</p>
                            <p class="mb-0 text-muted small">{{ $address->country }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        
    </div>
</div>

<!-- Address Modal -->
<div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom-0">
                <h6 class="modal-title fw-bold" id="addressModalLabel">Update Address</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('employee.profile.address.store') }}" method="POST" id="addressForm">
                @csrf
                <input type="hidden" name="_method" value="POST" id="addressMethod">
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <div class="modal-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="mb-0 fs-6">Address Type <span class="text-danger">*</span></label></div>
                        <div class="col-md-8">
                            <select name="type" id="type" class="form-select form-select-sm" required>
                                <option value="Permanent">Permanent</option>
                                <option value="Current">Current</option>
                                <option value="Emergency">Emergency</option>
                                <option value="Work">Work</option>
                                <option value="Temporary">Temporary</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4">
                            <label class="mb-0 fs-6">Address Line 1 <span class="text-danger">*</span></label>
                            <br>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-1" onclick="getCurrentLocation()" id="locateBtn" style="font-size: 0.75rem;">
                                <i class="ri-map-pin-2-line"></i> Locate Me
                            </button>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="address1" id="address1" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="mb-0 fs-6">Address Line 2</label></div>
                        <div class="col-md-8">
                            <input type="text" name="address2" id="address2" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="mb-0 fs-6">City & Pincode <span class="text-danger">*</span></label></div>
                        <div class="col-md-4">
                            <input type="text" name="city" id="city" class="form-control form-control-sm" placeholder="City" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="zipcode" id="zipcode" class="form-control form-control-sm" placeholder="Pincode">
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="mb-0 fs-6">State <span class="text-danger">*</span></label></div>
                        <div class="col-md-8">
                            <select name="state" id="state" class="form-select form-select-sm" required>
                                <option value="">- Select -</option>
                                @foreach($states as $state)
                                    <option value="{{ $state }}">{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="mb-0 fs-6">Country</label></div>
                        <div class="col-md-8">
                            <input type="text" name="country" id="country" class="form-control form-control-sm" value="India">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-sm btn-light text-primary fw-bold px-3 border-0" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4"><i class="ri-save-line me-1"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('page_script')
<script>
    function resetAddressForm() {
        document.getElementById('addressForm').reset();
        document.getElementById('addressForm').action = "{{ route('employee.profile.address.store') }}";
        document.getElementById('addressMethod').value = "POST";
        document.getElementById('addressModalLabel').innerText = "Add Address";
        document.getElementById('country').value = "India";
    }

    function editAddress(address) {
        document.getElementById('addressModalLabel').innerText = "Update Address";
        document.getElementById('addressForm').action = "/business/employee/profile/address/update/" + address.id;
        document.getElementById('addressMethod').value = "PUT";
        
        // Select matching type (case-insensitive)
        const typeSelect = document.getElementById('type');
        let matched = false;
        if (address.type) {
            for (let i = 0; i < typeSelect.options.length; i++) {
                if (typeSelect.options[i].value.toLowerCase() === address.type.toString().toLowerCase().trim()) {
                    typeSelect.selectedIndex = i;
                    matched = true;
                    break;
                }
            }
            if (!matched) {
                let opt = document.createElement('option');
                opt.value = address.type;
                opt.text = address.type;
                typeSelect.add(opt);
                typeSelect.value = address.type;
            }
        }
        
        document.getElementById('address1').value = address.address1 || '';
        document.getElementById('address2').value = address.address2 || '';
        document.getElementById('city').value = address.city || '';
        document.getElementById('zipcode').value = address.zipcode || '';
        
        // Match state
        const stateSelect = document.getElementById('state');
        if (address.state) {
            let stateMatched = false;
            for (let i = 0; i < stateSelect.options.length; i++) {
                if (stateSelect.options[i].value.toLowerCase() === address.state.toString().toLowerCase().trim()) {
                    stateSelect.selectedIndex = i;
                    stateMatched = true;
                    break;
                }
            }
            if (!stateMatched) {
                stateSelect.value = address.state;
            }
        } else {
            stateSelect.selectedIndex = 0;
        }

        document.getElementById('country').value = address.country || 'India';
        
        var addressModal = new bootstrap.Modal(document.getElementById('addressModal'));
        addressModal.show();
    }

    function getCurrentLocation() {
        if (navigator.geolocation) {
            const btn = document.getElementById('locateBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Locating...';
            btn.disabled = true;

            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.address) {
                            const addr = data.address;
                            
                            let address1 = [];
                            if (addr.house_number) address1.push(addr.house_number);
                            if (addr.road) address1.push(addr.road);
                            if (addr.neighbourhood) address1.push(addr.neighbourhood);
                            if (addr.suburb) address1.push(addr.suburb);
                            
                            document.getElementById('address1').value = address1.join(', ') || data.display_name.split(',')[0];
                            document.getElementById('city').value = addr.city || addr.town || addr.village || addr.county || '';
                            document.getElementById('zipcode').value = addr.postcode || '';
                            
                            if (addr.state) {
                                const stateSelect = document.getElementById('state');
                                for (let i = 0; i < stateSelect.options.length; i++) {
                                    if (stateSelect.options[i].text.toLowerCase() === addr.state.toLowerCase() || 
                                        stateSelect.options[i].text.toLowerCase().includes(addr.state.toLowerCase())) {
                                        stateSelect.selectedIndex = i;
                                        break;
                                    }
                                }
                            }
                            
                            document.getElementById('country').value = addr.country || 'India';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Could not fetch address details from coordinates.');
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }, function(error) {
                console.error("Geolocation error:", error);
                alert("Please allow location access to use this feature.");
                const btn = document.getElementById('locateBtn');
                btn.innerHTML = '<i class="ri-map-pin-2-line"></i> Locate Me';
                btn.disabled = false;
            }, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
@endsection