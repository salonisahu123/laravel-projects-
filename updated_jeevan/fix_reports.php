<?php
$dir = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && strpos($file->getFilename(), '.blade.php') !== false) {
        $content = file_get_contents($file->getPathname());
        
        // If the file contains </style> and hasn't been fixed yet
        if (strpos($content, '</style>') !== false && strpos($content, '/* injected nowrap */') === false) {
            
            // Add a global rule for th elements inside these reports
            $injection = "\n    th { white-space: nowrap !important; /* injected nowrap */ }\n</style>";
            $content = str_replace('</style>', $injection, $content);
            
            file_put_contents($file->getPathname(), $content);
            echo "Fixed: " . $file->getFilename() . "\n";
            $count++;
        }
    }
}
echo "Total files fixed: $count\n";
?>
