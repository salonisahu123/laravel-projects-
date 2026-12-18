<?php
$dir = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && strpos($file->getFilename(), '.blade.php') !== false) {
        $content = file_get_contents($file->getPathname());
        
        // Remove my previous weak injection
        $content = str_replace("    th { white-space: nowrap !important; /* injected nowrap */ }\n", "", $content);
        
        // Add a HIGH SPECIFICITY injection that will definitely override the existing !important rules
        if (strpos($content, '</style>') !== false && strpos($content, '/* strong injected nowrap */') === false) {
            $injection = "\n    html body table th, html body .print-table-only th, html body .report-table th { white-space: nowrap !important; /* strong injected nowrap */ }\n</style>";
            $content = str_replace('</style>', $injection, $content);
            file_put_contents($file->getPathname(), $content);
            $count++;
        }
    }
}
echo "Total files powerfully fixed: $count\n";
?>
