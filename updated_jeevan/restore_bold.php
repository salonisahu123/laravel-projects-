<?php
$filePath = 'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php';
$content = file_get_contents($filePath);

// Enhance table values visibility
$content = preg_replace('/<td class="">\{\{/', '<td class="text-dark" style="font-weight: 500;">{{', $content);
$content = preg_replace('/<td class="">/', '<td class="text-dark" style="font-weight: 500;">', $content);

// Enhance headers
$content = str_replace('<h4 class="page-title">Search Results</h4>', '<h3 class="page-title text-truncate text-dark font-weight-bold mb-1">Search Results</h3>', $content);
$content = str_replace('<h3 class="card-title">Search Result for:', '<h4 class="card-title text-dark font-weight-bold">Search Result for:', $content);
$content = str_replace('<h5 class="text-muted mb-0">Found Unit ID:', '<h6 class="text-muted mb-0">Found Unit ID:', $content);
$content = str_replace('<h5 class="card-title">', '<h5 class="card-title text-dark font-weight-bold mb-3">', $content);
$content = str_replace('<h6 class="card-title border-bottom pb-1">', '<h6 class="card-title text-dark font-weight-bold border-bottom pb-2 mb-3">', $content);
$content = str_replace('<h6 class="card-title">', '<h6 class="card-title text-dark font-weight-bold mb-3">', $content);

// Make the cards pop out nicely matching dashboard style
$content = str_replace('<div class="card mb-4 ">', '<div class="card mb-4 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0; border-left: 4px solid #F44336;">', $content);
$content = str_replace('<div class="card  mb-4">', '<div class="card mb-4 shadow-sm" style="border-radius: 8px; border: 1px solid #e3e6f0;">', $content);

// Blood Bank Prominent Details at the top
$bloodBankInfo = '<div class="alert mt-3 d-flex align-items-center" style="background-color: #f8f9fa; border: 1px solid #e3e6f0;">
    <i data-feather="home" class="mr-2 text-primary"></i>
    <span style="font-size: 15px;"><strong>Collection Centre:</strong> {{ $donorJourney->donor->blood_bank_name ?? \'N/A\' }}</span>
    <span class="ml-4" style="font-size: 15px;"><i data-feather="droplet" class="mr-1 text-danger" style="width: 16px;"></i> <strong>Blood Group:</strong> <span class="text-danger">{{ $donorJourney->blood_group ?? \'N/A\' }}</span></span>
</div>';

$content = str_replace('<h6 class="text-muted mb-0">Found Unit ID: <strong class="text-dark">{{ $donorJourney->unique_number ?? \'N/A\' }}</strong></h6>', '<h6 class="text-muted mb-0">Found Unit ID: <strong class="text-dark">{{ $donorJourney->unique_number ?? \'N/A\' }}</strong></h6>' . "\n" . $bloodBankInfo, $content);

file_put_contents($filePath, $content);
echo "Restored bold formatting successfully.\n";
