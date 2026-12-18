<?php
$dir = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && strpos($file->getFilename(), '.blade.php') !== false) {
        $content = file_get_contents($file->getPathname());
        
        // Find the previous strong injection and replace it
        $old_injection = "\n    html body table th, html body .print-table-only th, html body .report-table th { white-space: nowrap !important; /* strong injected nowrap */ }\n</style>";
        
        $new_injection = "\n    /* Fix overlapping/collapsing columns when there is no data */\n    html body table.print-table-only, html body table.report-table { table-layout: auto !important; }\n    html body table th, html body .print-table-only th, html body .report-table th { white-space: normal !important; }\n</style>";

        if (strpos($content, $old_injection) !== false) {
            $content = str_replace($old_injection, $new_injection, $content);
            file_put_contents($file->getPathname(), $content);
            $count++;
        } else if (strpos($content, '</style>') !== false && strpos($content, 'table-layout: auto !important;') === false) {
            // Fallback in case it wasn't injected correctly before
            $content = str_replace('</style>', $new_injection, $content);
            file_put_contents($file->getPathname(), $content);
            $count++;
        }
    }
}
echo "Total files layout auto fixed: $count\n";
?>
