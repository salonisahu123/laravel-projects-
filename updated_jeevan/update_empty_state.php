<?php
$filePath = 'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php';
$content = file_get_contents($filePath);

$emptyBlock = '
            @empty
                <div class="alert alert-warning text-center  py-4 mb-4">
                    <i data-feather="alert-triangle" class="text-warning mr-2" style="width: 24px; height: 24px;"></i>
                    <strong class="text-dark">Testing & Components Not Started!</strong> This unit is currently in progress. Below are the registration details available for this unit.
                </div>
                
                <div class="row">
                    <!-- Unit Information -->
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                            <div class="card-header bg-white border-bottom pt-3 pb-2">
                                <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="box" class="mr-2 text-primary" style="width:20px;"></i> Unit Registration Details</h5>
                            </div>
                            <div class="card-body py-3 px-4">
                                <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                    <tbody>
                                        <tr><td width="45%" class="text-muted ">Unit Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->unique_number ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Collection Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->donation_date ? \Carbon\Carbon::parse($donorJourney->donor->donation_date)->format(\'d M Y\') : \'N/A\' }} &nbsp;|&nbsp; {{ $donorJourney->donor->donation_time ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Collection Centre</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->blood_bank_name ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Blood Group</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Segment / Tube Number</td><td class="text-info">{{ $donorJourney->donor->segment ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Bag/Lot Number</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->batch_number ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Bag Manufacturer</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->manufacturer ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Volume Collected</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->donor->ml ?? \'N/A\' }} ml</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Donor Information -->
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                            <div class="card-header bg-white border-bottom pt-3 pb-2">
                                <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="user" class="mr-2 text-success" style="width:20px;"></i> Donor Information</h5>
                            </div>
                            <div class="card-body py-3 px-4">
                                <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                    <tbody>
                                        <tr><td width="40%" class="text-muted ">Donor ID</td><td class="text-primary">{{ $donorJourney->donor->donor_id ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Donor Name</td><td class="">{{ $donorJourney->donor->first_name ?? \'\' }} {{ $donorJourney->donor->last_name ?? \'\' }}</td></tr>
                                        <tr><td class="text-muted ">Gender / Age</td><td class="">{{ $donorJourney->donor->gender ?? \'N/A\' }} / {{ $donorJourney->donor->age ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Donor Type</td><td class=""><span class="badge bg-secondary px-3 py-1">{{ $donorJourney->donor->donor_type ?? \'N/A\' }}</span></td></tr>
                                        <tr><td class="text-muted ">Medical Officer</td><td class="text-info">{{ $donorJourney->donor->medical_officer ?? \'N/A\' }}</td></tr>
                                        <tr><td class="text-muted ">Technician Name</td><td class="text-info">{{ $donorJourney->donor->technician_name ?? \'N/A\' }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
';

// Using preg_replace to replace everything from @empty to @endforelse
$content = preg_replace('/@empty[\s\S]*?@endforelse/', $emptyBlock, $content);

file_put_contents($filePath, $content);
echo "Updated empty state successfully.";
