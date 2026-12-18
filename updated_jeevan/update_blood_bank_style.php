<?php
$filePath = 'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php';
$content = file_get_contents($filePath);

// 1. Add Blood Group mapping logic
$bgMappingCode = <<< 'EOT'
        @php
        $bgMapping = [
            'A+' => 'A Rh Positive',
            'A-' => 'A Rh Negative',
            'B+' => 'B Rh Positive',
            'B-' => 'B Rh Negative',
            'O+' => 'O Rh Positive',
            'O-' => 'O Rh Negative',
            'AB+' => 'AB Rh Positive',
            'AB-' => 'AB Rh Negative',
        ];
        $bg = $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? 'N/A';
        $bgFormatted = $bgMapping[$bg] ?? $bg;
        @endphp
EOT;

// Insert after $colors array
$content = str_replace('];
        @endphp', "];\n        @endphp\n\n" . $bgMappingCode, $content);

// 2. Remove the big blue alert box
$alertBox = <<< 'EOT'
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
                            <h4 class="mb-0 text-white font-weight-bold">{{ $donorJourney->donor->blood_bank_name ?? 'N/A' }}</h4>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-right">
                        <div class="mr-3">
                            <p class="mb-0 text-white-50 font-14">Blood Group</p>
                            <h4 class="mb-0 text-white font-weight-bold">{{ $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? 'N/A' }}</h4>
                        </div>
                        <div class="bg-white rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <strong class="text-danger font-18">{{ $donorJourney->blood_group ?? $donorJourney->donor->blood_group ?? 'N/A' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
EOT;

$content = str_replace($alertBox, '', $content);

// 3. Add Blood Bank Name and Blood Group into the Unit Registration Details table
$tableRows = <<< 'EOT'
                            <tbody>
                                <tr><td width="45%" class="text-muted ">Collection Centre</td><td class="text-primary" style="font-weight: 500;">{{ $donorJourney->donor->blood_bank_name ?? 'N/A' }}</td></tr>
                                <tr><td class="text-muted ">Blood Group</td><td class="text-danger" style="font-weight: bold;">{{ $bgFormatted }}</td></tr>
EOT;

$content = str_replace('<tbody>', $tableRows, $content);

file_put_contents($filePath, $content);
echo "Styling updated!\n";
