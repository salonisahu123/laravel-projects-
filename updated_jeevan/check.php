<?php
$dir = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && strpos($file->getFilename(), '.blade.php') !== false) {
        $c = file_get_contents($file->getPathname());
        if (strpos($c, '<table') !== false && strpos($c, '</style>') === false) {
            echo 'NO STYLE BLOCK: ' . $file->getPathname() . "\n";
            $count++;
        }
    }
}
echo "Total files with tables but no style block: $count\n";
?>
