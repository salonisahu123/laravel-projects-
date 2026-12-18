@extends('layouts.business_master')

@section('title', 'Add Business')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .page-title {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
    }
    
    .page-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 24px;
    }

    .user-info {
        font-size: 13px;
        color: #374151;
        margin-bottom: 24px;
    }
    
    .user-info i {
        color: #6b7280;
        margin-right: 6px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }
    
    .form-label span.text-danger {
        color: #ef4444;
    }
    
    .form-control, .select2-container .select2-selection--single {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        color: #111827;
        height: auto;
        box-shadow: none;
    }
    
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
    }
    
    .select2-container--default .select2-selection--single {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        height: 38px;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        color: #111827;
        padding-left: 12px;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    
    .btn-submit {
        background: #3b82f6;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 20px;
    }
    
    .btn-submit:hover {
        background: #2563eb;
    }
</style>
@endsection

@section('content')

<h1 class="page-title"><i class="ri-lock-2-line text-primary me-2"></i> Add Business (Step 2 of 3)</h1>
<p class="page-subtitle">Verify billing details, make changes if necessary and click on 'Save & Continue' to proceed.</p>

<div class="user-info">
    <div><i class="ri-user-line"></i> {{ Auth::user()->name }}</div>
    <div><i class="ri-mail-line"></i> {{ Auth::user()->email }}</div>
    <div class="text-muted mt-2" style="font-size:12px;">You can change the billing details after account creation.</div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('business.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Business Name <span class="text-danger">*</span></label>
                <input type="text" name="business_name" class="form-control" value="{{ old('business_name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">PAN <span class="text-danger">*</span> (10-digit)</label>
                <input type="text" name="pan_number" class="form-control" value="{{ old('pan_number') }}" required maxlength="10">
            </div>

            <div class="form-group">
                <label class="form-label">Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label">City <span class="text-danger">*</span></label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label">Pincode <span class="text-danger">*</span></label>
                    <input type="text" name="pincode" class="form-control" value="{{ old('pincode') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">State <span class="text-danger">*</span></label>
                <select name="state" id="state" class="form-control select2" required>
                    <option value="">- Select -</option>
                    @foreach($statesData['states'] as $state)
                        <option value="{{ $state['state'] }}">{{ $state['state'] }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group" style="display:none;">
                <!-- Hidden District field as it's required by controller but not explicitly requested in screenshot layout, we will auto-fill or just show it if needed -->
                <label class="form-label">District <span class="text-danger">*</span></label>
                <select name="district" id="district" class="form-control select2">
                    <option value="">- Select -</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Business Constitution <span class="text-danger">*</span></label>
                <select name="business_constitution" class="form-control select2" required>
                    <option value="">- Select -</option>
                    <option value="Proprietorship">Proprietorship</option>
                    <option value="Partnership">Partnership</option>
                    <option value="LLP">LLP</option>
                    <option value="Private Limited">Private Limited</option>
                    <option value="Public Limited">Public Limited</option>
                </select>
            </div>

            <div class="form-group mt-3">
                <label class="form-label">Business Logo</label>
                <input type="file" name="logo" class="form-control" accept="image/*">
            </div>

            <div class="mt-4 mb-3 border-bottom pb-2">
                <h5 class="fs-15 fw-bold">Email Configuration (Hostinger SMTP)</h5>
                <p class="text-muted fs-13 mb-0">Enter the email credentials from which emails will be sent for this business.</p>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label">SMTP Email</label>
                    <input type="email" name="smtp_email" class="form-control" value="{{ old('smtp_email') }}" placeholder="e.g. info@yourdomain.com">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label">SMTP Password</label>
                    <input type="password" name="smtp_password" class="form-control" value="{{ old('smtp_password') }}" placeholder="Enter password">
                </div>
            </div>

            <button type="submit" class="btn-submit">Save & Continue &rarr;</button>
        </form>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    $('.select2').select2({
        width: '100%',
        minimumResultsForSearch: Infinity // hides search box for cleaner look if few options
    });
    
    // For state we might want search
    $('#state').select2({
        width: '100%'
    });

    let statesData = @json($statesData['states']);

    $('#state').on('change', function () {
        let selectedState = $(this).val();
        $('#district').html('<option value="">- Select -</option>');

        let stateObj = statesData.find(function(item){
            return item.state === selectedState;
        });

        if(stateObj){
            $.each(stateObj.districts, function(index, district){
                $('#district').append('<option value="' + district + '">' + district + '</option>');
            });
            // Automatically select first district to bypass validation error seamlessly
            if (stateObj.districts.length > 0) {
                $('#district').val(stateObj.districts[0]).trigger('change');
            }
        }
        $('#district').trigger('change');
    });
});
</script>
@endsection
