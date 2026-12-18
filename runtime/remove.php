<?php
$lines = file('app/Http/Controllers/Api/DailyAttendanceApiController.php');
$out = [];
foreach($lines as $i => $line) {
    if ($i < 247 || $i >= 360) {
        $out[] = $line;
    }
}
file_put_contents('app/Http/Controllers/Api/DailyAttendanceApiController.php', implode('', $out));
echo "Fixed!\n";
?>
