<?php
$filePath = 'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php';
$content = file_get_contents($filePath);

$brokenSection = <<< 'EOT'
                    <div id="collapse{{ $index }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-parent="#componentsAccordion">
                        <div class="card-body bg-light px-4 py-4">
                            
                </div>
            @endforelse

        </div>
    </div>
</div>
</div>
    <x-footer />
</div>
</body>
</html>
EOT;

$fixedSection = <<< 'EOT'
                    <div id="collapse{{ $index }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-parent="#componentsAccordion">
                        <div class="card-body bg-light px-4 py-4">
                            
                                <!-- Component Processing Details -->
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
                                                            <tr><td class="text-muted ">Volume</td><td class="text-dark" style="font-weight: 500;">{{ $comp->mb_vol ?? 'N/A' }} ml</td></tr>
                                                            <tr><td class="text-muted ">Preparation Date</td><td class="text-dark" style="font-weight: 500;">{{ $donorJourney->component_processing_date ? \Carbon\Carbon::parse($donorJourney->component_processing_date)->format('d M Y') : 'N/A' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="45%" class="text-muted ">Expiry Date</td><td class="text-danger" style="font-weight: bold;">{{ $comp->expired_date ? \Carbon\Carbon::parse($comp->expired_date)->format('d M Y') : 'N/A' }}</td></tr>
                                                            <tr><td class="text-muted ">Processed By</td><td class="text-primary">{{ is_numeric($comp->validated_by) ? (\App\Models\User::find($comp->validated_by)->name ?? $comp->validated_by) : ($comp->validated_by ?? 'N/A') }}</td></tr>
                                                            <tr><td class="text-muted ">Validation Date/Time</td><td class="text-dark" style="font-weight: 500;">{{ $comp->validated_date ? \Carbon\Carbon::parse($comp->validated_date)->format('d M Y') : 'N/A' }} {{ $comp->validated_time ?? '' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Patient Information -->
                                <div class="col-md-12 mb-4">
                                    <div class="card shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">
                                        <div class="card-header bg-white border-bottom pt-3 pb-2">
                                            <h5 class="card-title text-dark font-weight-bold mb-3"><i data-feather="activity" class="mr-2 text-info" style="width:20px;"></i> Patient Information</h5>
                                        </div>
                                        <div class="card-body py-3 px-4">
                                            @if($isIssued && $patient)
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">Patient Details</h6>
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="40%" class="text-muted ">Patient Name</td><td class="text-dark" style="font-weight: 500;">{{ $patient->prefix ?? '' }} {{ $patient->first_name ?? '' }} {{ $patient->surname ?? '' }}</td></tr>
                                                            <tr><td class="text-muted ">Gender / Age</td><td class="text-dark" style="font-weight: 500;">{{ $patient->gender ?? 'N/A' }} / {{ $patient->age ?? 'N/A' }}</td></tr>
                                                            <tr><td class="text-muted ">Hospital Name</td><td class="text-dark" style="font-weight: 500;">{{ $patient->hospital ?? 'N/A' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">Issue Details</h6>
                                                    <table class="table table-sm table-borderless table-striped align-middle mb-0">
                                                        <tbody>
                                                            <tr><td width="40%" class="text-muted ">Issue Date/Time</td><td class="text-success">{{ $patientAlloc->bag_issue_at ? \Carbon\Carbon::parse($patientAlloc->bag_issue_at)->format('d M Y - H:i') : 'N/A' }}</td></tr>
                                                            <tr><td class="text-muted ">Issued By</td><td class="text-primary">{{ $patientAlloc->issuedByUser->name ?? (is_numeric($patientAlloc->bag_issue_by) ? (\App\Models\User::find($patientAlloc->bag_issue_by)->name ?? $patientAlloc->bag_issue_by) : ($patientAlloc->bag_issue_by ?? 'N/A')) }}</td></tr>
                                                            <tr><td class="text-muted ">Visual Inspection</td><td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->bag_visual_inspection ?? 'N/A' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            <h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">Cross-Match Testing Details</h6>
                                            <div class="table-responsive mb-3 ">
                                                <table class="table table-bordered table-striped align-middle text-center mb-0">
                                                    <thead class="bg-primary text-white">
                                                        <tr>
                                                            <th class="py-2">Method</th>
                                                            <th class="py-2">Major RT</th>
                                                            <th class="py-2">Minor RT</th>
                                                            <th class="py-2">Compatibility</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody style="background: #fff;">
                                                        <tr>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->patient_cross_method ?? 'N/A' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->patient_cross_major_rt ?? 'N/A' }}</td>
                                                            <td class="text-dark" style="font-weight: 500;">{{ $patientAlloc->patient_cross_minor_rt ?? 'N/A' }}</td>
                                                            <td>
                                                                @if(strtolower($patientAlloc->patient_cross_compatibility) == 'compatible')
                                                                    <span class="badge badge-success px-3 py-1">Compatible</span>
                                                                @else
                                                                    <span class="badge badge-danger px-3 py-1">{{ $patientAlloc->patient_cross_compatibility ?? 'N/A' }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                            <div class="p-2">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-1"><span class="text-muted mr-2">Cross-Match By:</span> <strong class="text-dark">{{ $patientAlloc->crossMatchTestBy->name ?? (is_numeric($patientAlloc->cross_match_test_by) ? (\App\Models\User::find($patientAlloc->cross_match_test_by)->name ?? $patientAlloc->cross_match_test_by) : ($patientAlloc->cross_match_test_by ?? 'N/A')) }}</strong></div>
                                                        <div><span class="text-muted mr-2">Test Date:</span> <strong class="text-dark">{{ $patientAlloc->cross_match_test_at ? \Carbon\Carbon::parse($patientAlloc->cross_match_test_at)->format('d M Y - H:i') : 'N/A' }}</strong></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-1"><span class="text-muted mr-2">Validated By:</span> <strong class="text-dark">{{ $patientAlloc->crossMatchValidateBy->name ?? (is_numeric($patientAlloc->cross_match_validate_by) ? (\App\Models\User::find($patientAlloc->cross_match_validate_by)->name ?? $patientAlloc->cross_match_validate_by) : ($patientAlloc->cross_match_validate_by ?? 'N/A')) }}</strong></div>
                                                        <div><span class="text-muted mr-2">Validation Date:</span> <strong class="text-dark">{{ $patientAlloc->cross_match_validate_at ? \Carbon\Carbon::parse($patientAlloc->cross_match_validate_at)->format('d M Y - H:i') : 'N/A' }}</strong></div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                                <div class="alert alert-light text-center mb-0">
                                                    <i data-feather="info" style="width: 18px; margin-right: 5px;"></i> This component has not been issued to any patient yet.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-warning text-center py-4 mb-4" style="border-radius: 8px;">
                    <i data-feather="alert-triangle" class="text-warning mr-2" style="width: 24px; height: 24px;"></i>
                    <strong class="text-dark">Testing & Components Not Started!</strong> This unit is currently in progress. Registration details are available above.
                </div>
            @endforelse

        </div>
    </div>
</div>
</div>
    <x-footer />
</div>
</body>
</html>
EOT;

$content = str_replace($brokenSection, $fixedSection, $content);
file_put_contents($filePath, $content);
echo "Blade error fixed!\n";
