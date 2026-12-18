<?php

$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\MIS-report\tables_sbtc_report.blade.php';
$content = file_get_contents($file);

// Remove the hardcoded arrays
$findArrays = "\$testKits = [
    ['HIV CLIA (Number of tests)', '', '443', '500', '407', '45', '407', '87', '400'],
    ['HIV Rapid Test Kit (Number of tests)', '', '126', '0', '10', '0', '116', '16', '100'],
    ['Hepatitis B CLIA (Number of tests)', '', '417', '500', '407', '65', '441', '41', '400'],
    ['Hepatitis B Rapid Test Kit', '', '209', '500', '327', '0', '382', '32', '350'],
    ['Hepatitis C CLIA (Number of tests)', '', '514', '400', '407', '28', '479', '79', '400'],
    ['Hepatitis C Rapid Test Kit', '', '05', '100', '10', '01', '94', '44', '50'],
    ['Syphilis (RPR) Test Kit(Number of tests)', '', '349', '1000', '417', '94', '838', '338', '500'],
    ['Malaria Test Kit(Number of tests)', '', '0', '350', '116', '0', '134', '34', '100'],
];

\$consumables = [
    ['Single Blood bags', '', '580', '00', '39', '1cc', '540', '40', '500'],
    ['Double sagam 350 bag', '', '263', '220', '256', '1cc', '226', '26', '200'],
    ['Double sagam 450 bag', '', '97', '00', '96', '1cc', '00', '00', '00'],
    ['triple sagam 350 bag', '', '79', '00', '09', '1cc', '69', '29', '40'],
    ['Leukodepleted sagam 450', '', '15', '00', '01', '1cc', '13', '13', '00'],
    ['triple sagam 450 bag', '', '211', '00', '05', '1cc', '205', '05', '200'],
    ['TRANSFER BAG', '', '110', '300', '180', '', '230', '80', '150'],
    ['Anti-A (10 ml)', '', '6', '15', '7', '', '14', '', ''],
    ['Anti-B (10 ml)', '', '6', '15', '7', '', '14', '', ''],
    ['Anti-D (10 ml)', '', '6', '15', '7', '', '14', '', ''],
    ['Anti-AB (10 ml)', '', '1', '0', '1', '', '0', '', ''],
    ['Anti Human Globulin', '', '1', '3', '2', '', '2', '', ''],
    ['22% Bovine Albumin', '', '1', '3', '2', '', '2', '', ''],
    ['Anti A1 (5 ml)', '', '0', '2', '1', '', '1', '', ''],
    ['Anti H(5ml)', '', '1', '2', '1', '', '2', '', ''],
];

\$donorRows = [
    ['Voluntary Blood Donation','Voluntary Blood Donor','198','6','0','0','198','97.05%','6','2.94%','204'],
    ['Voluntary Blood Donation','Family Blood Donor','126','3','0','0','126','97.64%','3','2.32%','129'],
    ['Replacement Blood Donation','Replacement Blood Donor','71','2','0','0','71','97.26%','2','2.73%','73'],
    ['Grand Total','','395','11','0','0','395','97.29%','11','2.70%','406'],
];

\$extraRows = [
    ['Number of Donors coming for repeat donation','18','','','',''],
    ['Number of Blood Donors Counseled before Donation','406','','','',''],
    ['Number of Blood Donors Deferred because of following reasons (Total)','0','','0','','0'],
    ['Anemia','1','','','','0'],
    ['Under weight / under age','1','','','','0'],
    ['Medical/surgical causes','18','','','','0'],
    ['High risk history','4','','','','0'],
    ['Others','7','','','','0'],
    ['Number of Voluntary Blood Donation Camps Organized','5','','','',''],
];

\$testingRows = [
    ['HIV','344','','','','','73','','','',''],
    ['hbsag','344','2','','','','73','','','',''],
    ['HCV','344','','','','','73','','','',''],
    ['VDRL','344','','','','','73','','','',''],
    ['Malaria','344','','','','','73','','','',''],
];

\$componentRows = [
    ['Whole Blood','01','39','40','00','00'],
    ['Packed Cells','195','367','395','02','165'],
    ['Platelet Concentrate','01','15','14','02','00'],
    ['Fresh Frozen Plasma','294','367','456','02','192'],
];";

$content = str_replace($findArrays, "", $content);

// Replace loop variables
$content = str_replace('@foreach($testKits as $rowIndex => $row)', '@foreach($sbtcTestKits ?? [] as $rowIndex => $row)', $content);
$content = str_replace('@foreach($consumables as $rowIndex => $row)', '@foreach($sbtcConsumables ?? [] as $rowIndex => $row)', $content);
$content = str_replace('@foreach($donorRows as $row)', '@foreach($sbtcDonorRows ?? [] as $row)', $content);
$content = str_replace('@foreach($extraRows as $row)', '@foreach($sbtcExtraRows ?? [] as $row)', $content);
$content = str_replace('@foreach($testingRows as $row)', '@foreach($sbtcTestingRows ?? [] as $row)', $content);
$content = str_replace('@foreach($componentRows as $row)', '@foreach($sbtcComponentRows ?? [] as $row)', $content);

file_put_contents($file, $content);
echo "Patched blade view successfully!";
