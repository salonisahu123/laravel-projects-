<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\MIS-report\tables_sbtc_report.blade.php';
$lines = file($file);

// Find the line that has "    html body table th { white-space: normal !important; }"
$targetIndex = -1;
foreach($lines as $i => $line) {
    if (strpos($line, 'html body table th { white-space: normal !important; }') !== false) {
        $targetIndex = $i;
        break;
    }
}

if ($targetIndex !== -1) {
    // We want to delete from $targetIndex + 1 up to the line before "$testKits = ["
    $testKitsIndex = -1;
    for ($i = $targetIndex; $i < count($lines); $i++) {
        if (strpos($lines[$i], '$testKits = [') !== false) {
            $testKitsIndex = $i;
            break;
        }
    }

    if ($testKitsIndex !== -1) {
        // Splice out the damaged section and insert the correct one
        $correctCode = [
            "</style>\n\n",
            "@php\n",
            "\$user = Auth::user();\n\n",
            "if (strtolower(\$user->is_admin) === 'staff') {\n",
            "    \$getbloodbank = DB::table('users')\n",
            "        ->whereRaw(\"REPLACE(LOWER(blood_bank_name), ' ', '') = ?\", [str_replace(' ', '', strtolower(\$user->blood_bank_name))])\n",
            "        ->whereRaw(\"LOWER(is_admin) = 'blood_bank'\")\n",
            "        ->first();\n",
            "} else {\n",
            "    \$getbloodbank = \$user;\n",
            "}\n\n",
            "\$bloodBankName = optional(\$getbloodbank)->blood_bank_name ?? 'Parakh Voluntary Blood Bank';\n",
            "\$address = optional(\$getbloodbank)->address ?? 'Run by Samagra Vikas Jan Kalyan Samiti, Karguvaji Road';\n",
            "\$licenceNo = optional(\$getbloodbank)->licence_no ?? 'DR BHANU KUMAR GUPTA';\n",
            "\$mobile = optional(\$getbloodbank)->mobile ?? '';\n\n",
            "\$heads = [\n",
            "    'Estimated Requirement for the Month (Number of test)',\n",
            "    'Balance at the beginning of the Month (Number of test)',\n",
            "    'Number Received During the Month (Number of test)',\n",
            "    'Number Used during the Month (Number of test)',\n",
            "    'Number damaged/Wasted during Month (Number Of Test)',\n",
            "    'total balance',\n",
            "    'upar stock',\n",
            "    'store stock',\n",
            "];\n\n"
        ];
        
        array_splice($lines, $targetIndex + 1, $testKitsIndex - $targetIndex - 1, $correctCode);
        file_put_contents($file, implode("", $lines));
        echo "Fixed successfully!";
    } else {
        echo "Could not find testKits index.";
    }
} else {
    echo "Could not find target index.";
}
