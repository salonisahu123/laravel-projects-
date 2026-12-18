<?php
$directory = 'c:/xampp/htdocs/Jeevan-setu/resources/views/report-analytics';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
$files = [];

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $files[] = $file->getPathname();
    }
}

$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $newContent = $content;
    
    // Replace variations of Sign. of MOIC
    $newContent = str_ireplace('Sign. Of MOIC', 'Sign of MO/BTO', $newContent);
    $newContent = str_ireplace('Sign Of MOIC', 'Sign of MO/BTO', $newContent);
    
    if ($content !== $newContent) {
        file_put_contents($file, $newContent);
        echo "Updated: $file\n";
        $count++;
    }
}

echo "Total files updated: $count\n";
?>
