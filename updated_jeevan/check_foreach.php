<?php
$dir = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

foreach ($iterator as $file) {
    if ($file->isFile() && strpos($file->getFilename(), '.blade.php') !== false) {
        $c = file_get_contents($file->getPathname());
        // Simple heuristic: if there's a @foreach before <table, but not immediately closed by @endforeach before <table
        // Easiest check: does <table appear inside @foreach without an @if wrapper?
        if (preg_match('/@foreach.*?\s*<table/is', $c)) {
            // Check if there's an @if before it that handles empty data
            if (strpos($c, '@if(empty($') === false && strpos($c, '@if(isset($') === false) {
                echo "Potential missing empty state: " . $file->getPathname() . "\n";
            }
        }
    }
}
?>
