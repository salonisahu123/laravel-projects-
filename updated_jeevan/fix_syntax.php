<?php

$filePath = 'resources/views/report-analytics/Counter-report/daily_cash_report.blade.php';
$lines = file($filePath);

// We want to delete lines 824 to 1019 (inclusive).
// Arrays are 0-indexed, so line 824 is index 823, line 1019 is index 1018.

$newLines = array_merge(
    array_slice($lines, 0, 823),
    array_slice($lines, 1019)
);

file_put_contents($filePath, implode("", $newLines));

echo "Success!\n";
