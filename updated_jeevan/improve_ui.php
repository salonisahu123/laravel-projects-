<?php
$filePath = 'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php';
$content = file_get_contents($filePath);

// Step 1: Remove the existing "Unit Registration Details" and "Donor Information" from the @empty block
$content = preg_replace('/<div class="row">\s*<!-- Unit Information -->\s*<div class="col-lg-6 mb-4">.*?<!-- Donor Information -->.*?<\/div>\s*<\/div>\s*<\/div>/s', '', $content);

// Step 2: Extract "Unit Registration Details" and inject it BEFORE the Donor Information card globally
$unitInfoGlobal = '
        <div class="row">
            <div class="col-12">
                <!-- Highlighted Blood Bank & Blood Group Alert -->
                <div class="alert shadow-sm border-0 d-flex align-items-center justify-content-between mb-4" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border-radius: 8px;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px;">
                            <i data-feather="home" class="text-primary" style="width:24px; height:24px;"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-white-50 font-14">Collection Centre (Blood Bank)</p>
                            <h4 class="mb-0 text-white font-weight-bold">{{ $donorJourney->donor->blood_bank_name ?? \'N/A\' }}</h4>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-right">
                        <div class="mr-3">
                            <p class="mb-0 text-white-50 font-14">Blood Group</p>
                            <h4 class="mb-0 text-white font-weight-bold">{{ $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? \'N/A\' }}</h4>
                        </div>
                        <div class="bg-white rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <strong class="text-danger font-18">{{ $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? \'N/A\' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Unit Registration Details (Global) -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                    <div class="card-header bg-white border-bottom pt-3 pb-2">
                        <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="box" class="mr-2 text-primary" style="width:20px;"></i> Unit Registration Details</h5>
                    </div>
                    <div class="card-body py-3 px-4">
                        <table class="table table-sm table-borderless table-striped align-middle mb-0">
                            <tbody>
                                <tr><td width="45%" class="text-muted ">Unit Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->unique_number ?? \'N/A\' }}</td></tr>
                                <tr><td class="text-muted ">Collection Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->donation_date ? \Carbon\Carbon::parse($donorJourney->donor->donation_date)->format(\'d M Y\') : \'N/A\' }} &nbsp;|&nbsp; {{ $donorJourney->donor->donation_time ?? \'N/A\' }}</td></tr>
                                <tr><td class="text-muted ">Segment / Tube Number</td><td class="text-info">{{ $donorJourney->donor->segment ?? \'N/A\' }}</td></tr>
                                <tr><td class="text-muted ">Bag/Lot Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->batch_number ?? \'N/A\' }}</td></tr>
                                <tr><td class="text-muted ">Bag Manufacturer</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->manufacturer ?? \'N/A\' }}</td></tr>
                                <tr><td class="text-muted ">Volume Collected</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->ml ?? \'N/A\' }} ml</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
';

$content = str_replace('<!-- Global Journey Information (Always Visible) -->
        <div class="row">
            <!-- Donor Information -->', '<!-- Global Journey Information (Always Visible) -->' . "\n" . $unitInfoGlobal . "\n" . '            <!-- Donor Information -->', $content);
            
// Also change Donor Information to col-md-6 so it sits next to Unit Info
$content = str_replace('<div class="col-md-12 mb-4">
                                    <div class="card h-100 ">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="user" class="mr-2 text-success" style="width:20px;"></i> Donor Information</h5>', '<div class="col-md-6 mb-4">
                                    <div class="card h-100 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="user" class="mr-2 text-success" style="width:20px;"></i> Donor Information</h5>', $content);

// Step 3: Simplify the accordion Unit Information (lines 330-356)
$accordionUnitInfo = '<!-- Component Processing Details -->
                                <div class="col-lg-12 mb-4">
                                    <div class="card shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="droplet" class="mr-2 text-danger" style="width:20px;"></i> Component Details</h5>
                                        </div>
                                        <div class="card-body py-3 px-4">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="45%" class="text-muted ">Component Name</td><td class="text-dark" style="font-weight: 500;">{{ $comp->component }}</td></tr>
                                                            <tr><td class="text-muted ">Volume</td><td class="text-dark" style="font-weight: 500;">{{ $comp->mb_vol ?? \'N/A\' }} ml</td></tr>
                                                            <tr><td class="text-muted ">Preparation Date</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->component_processing_date ? \Carbon\Carbon::parse($donorJourney->component_processing_date)->format(\'d M Y\') : \'N/A\' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="45%" class="text-muted ">Expiry Date</td><td class="text-danger" style="font-weight: bold;">{{ $comp->expired_date ? \Carbon\Carbon::parse($comp->expired_date)->format(\'d M Y\') : \'N/A\' }}</td></tr>
                                                            <tr><td class="text-muted ">Processed By</td><td class="text-primary">{{ is_numeric($comp->validated_by) ? (\App\Models\User::find($comp->validated_by)->name ?? $comp->validated_by) : ($comp->validated_by ?? \'N/A\') }}</td></tr>
                                                            <tr><td class="text-muted ">Validation Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $comp->validated_date ? \Carbon\Carbon::parse($comp->validated_date)->format(\'d M Y\') : \'N/A\' }} {{ $comp->validated_time ?? \'\' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>';

$content = preg_replace('/<!-- Unit Information -->.*?<!-- Patient Information -->/s', $accordionUnitInfo . "\n" . '<!-- Patient Information -->', $content);

file_put_contents($filePath, $content);
echo "UI successfully improved.\n";
