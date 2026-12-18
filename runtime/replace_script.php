<?php
$file = 'app/Http/Controllers/Api/DailyAttendanceApiController.php';
$content = file_get_contents($file);
$start = '    public function monthlyAttendance(Request $request)';
$end = '    }';

$startPos = strpos($content, $start);
$endPos = strpos($content, $end, $startPos) + 5;
$newFunc = file_get_contents('new_func.txt');

$content = substr_replace($content, $newFunc, $startPos, $endPos - $startPos);
file_put_contents($file, $content);
echo "Replaced successfully!\n";
?>
