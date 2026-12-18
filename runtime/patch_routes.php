<?php
$file = 'routes/web.php';
$content = file_get_contents($file);
$search = "Route::get('/bulk-upload-work-profile'";
$replace = "Route::get('/bulk-upload-salary', [\App\Http\Controllers\Employee\BulkSalaryUploadController::class, 'index'])->name('bulk-upload-salary');\n        Route::post('/bulk-upload-salary', [\App\Http\Controllers\Employee\BulkSalaryUploadController::class, 'store'])->name('bulk-upload-salary.store');\n\n        " . $search;
$content = str_replace($search, $replace, $content);

// Also add to sidebar
$sidebar = 'resources/views/layouts/sidebar.blade.php';
$sidebarContent = file_get_contents($sidebar);
$sidebarSearch = "<li class=\"nav-item\"><a href=\"#\" class=\"nav-link\">Salary</a></li>";
$sidebarReplace = "<li class=\"nav-item\"><a href=\"{{ route('bulk-upload-salary') }}\" class=\"nav-link {{ request()->routeIs('bulk-upload-salary') ? 'active' : '' }}\">Salary</a></li>";
$sidebarContent = str_replace($sidebarSearch, $sidebarReplace, $sidebarContent);
file_put_contents($sidebar, $sidebarContent);

file_put_contents($file, $content);
echo "Routes updated\n";
