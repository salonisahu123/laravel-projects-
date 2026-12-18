<?php

$file = 'routes/web.php';
$content = file_get_contents($file);

if (strpos($content, 'daily-details') === false) {
    $routes = <<<PHP
    Route::get('daily-details', [\App\Http\Controllers\AttendanceDailyController::class, 'getDailyDetails'])->name('attendance.daily-details');
    Route::post('update-daily', [\App\Http\Controllers\AttendanceDailyController::class, 'updateDailyDetails'])->name('attendance.update-daily');
PHP;
    
    $search = "Route::post('monthly/quick-replace', [\App\Http\Controllers\AttendanceDailyController::class, 'quickReplace'])->name('attendance.monthly.quick-replace');";
    $content = str_replace($search, $search . "\n" . $routes, $content);
    file_put_contents($file, $content);
    echo "Added routes to web.php\n";
} else {
    echo "Routes already in web.php\n";
}

$blade = 'resources/views/admin/employee/attendance/monthly.blade.php';
$bContent = file_get_contents($blade);
// Fix the AJAX URLs in blade
$bContent = str_replace("url: '/admin/attendance/daily-details'", "url: '{{ route(\"attendance.daily-details\") }}'", $bContent);
$bContent = str_replace("url: '/admin/attendance/update-daily'", "url: '{{ route(\"attendance.update-daily\") }}'", $bContent);
file_put_contents($blade, $bContent);
echo "Fixed routes in blade\n";

?>
