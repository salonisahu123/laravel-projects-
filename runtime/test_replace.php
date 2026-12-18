<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$content = file_get_contents($file);

// 1. Add Quick Replace button next to Recalculate
$searchBtn = '<button type="button" class="btn btn-warning btn-sm">Recalculate</button>';
if (strpos($content, 'data-bs-target="#quickReplaceModal"') === false) {
    $replaceBtn = '<button type="button" class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#quickReplaceModal{{ $employee->id }}"><i class="ri-flashlight-line align-bottom me-1"></i> Quick Replace</button>' . "\n" . '                                <button type="button" class="btn btn-info btn-sm">Recalculate</button>';
    // Actually the button is inside a loop for each employee? No, let's see. 
    // Is Recalculate inside a loop? Yes, likely since it's next to the calendar.
}
?>
