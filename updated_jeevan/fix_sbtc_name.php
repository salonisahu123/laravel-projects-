<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\MIS-report\tables_sbtc_report.blade.php';
$lines = file($file);

$targetIndex = -1;
foreach($lines as $i => $line) {
    if (strpos($line, '<th colspan="2">camp donor</th>') !== false && strpos($lines[$i-1] ?? '', '<col style="width:8%">') !== false) {
        $targetIndex = $i;
        break;
    }
}

if ($targetIndex !== -1) {
    $insert = [
        "                    <col style=\"width:8%\">\n",
        "                    <col style=\"width:8%\">\n",
        "                    <col style=\"width:15%\">\n",
        "                </colgroup>\n",
        "                <tbody>\n",
        "                    <tr>\n",
        "                        <td colspan=\"2\" class=\"left\">Name of Blood Bank:</td>\n",
        "                        <td colspan=\"5\" class=\"left\"><input type=\"text\" value=\"{{ \$bloodBankName }}\"></td>\n",
        "                        <td colspan=\"4\" class=\"left\">name of month (................)</td>\n",
        "                    </tr>\n\n",
        "                    <tr>\n",
        "                        <th rowspan=\"2\">Type of Blood Donation</th>\n",
        "                        <th rowspan=\"2\">Type of Blood Donors</th>\n",
        "                        <th colspan=\"2\">inhouse</th>\n"
    ];
    
    array_splice($lines, $targetIndex, 0, $insert);
    file_put_contents($file, implode("", $lines));
    echo "Restored and fixed Blood Bank Name!";
} else {
    echo "Could not find target index to patch.";
}
