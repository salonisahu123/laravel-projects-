<?php
$filePath = 'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php';
$content = file_get_contents($filePath);

// Remove inline styles from common elements
$content = preg_replace('/ style="[^"]*border-left:[^"]*"/', '', $content);
$content = preg_replace('/ style="[^"]*border-radius:[^"]*"/', '', $content);
$content = preg_replace('/ style="[^"]*background-color:[^"]*"/', '', $content);
$content = preg_replace('/ style="[^"]*color: #[^"]*"/', '', $content);
$content = str_replace(' style="border: 1px solid #ced4da; overflow: hidden;"', '', $content);

// Clean up table header backgrounds
$content = str_replace('style="background-color: #343a40;"', '', $content);
$content = str_replace('style="background-color: #475569;"', '', $content);
$content = str_replace('class="text-white"', 'class="bg-primary text-white"', $content);

// Clean up font weights
$content = str_replace('font-weight-bold text-dark mb-1', 'card-title', $content);
$content = str_replace('font-weight-bold text-dark mb-2', 'card-title', $content);
$content = str_replace('font-weight-bold text-dark mb-3', 'card-title', $content);
$content = str_replace('font-weight-bold mb-0', 'card-title', $content);
$content = str_replace('font-weight-bold text-dark', '', $content);
$content = str_replace('font-weight-bold text-primary', 'text-primary', $content);
$content = str_replace('font-weight-bold text-danger', 'text-danger', $content);
$content = str_replace('font-weight-bold text-success', 'text-success', $content);
$content = str_replace('font-weight-bold text-info', 'text-info', $content);
$content = str_replace('font-weight-bold', '', $content);
$content = str_replace('fw-bold', '', $content);
$content = str_replace('text-muted  ', 'text-muted ', $content);

// Clean up card shadows and borders to match theme
$content = str_replace('shadow-sm border-0', '', $content);
$content = str_replace('border-0 shadow', '', $content);
$content = str_replace('shadow-sm', '', $content);
$content = str_replace('shadow', '', $content);

// Clean up page-title
$content = str_replace('class="page-title text-truncate text-dark mb-1"', 'class="page-title"', $content);
$content = str_replace('class="page-title text-truncate text-dark  mb-1"', 'class="page-title"', $content);
$content = str_replace('class="page-title text-truncate text-dark card-title"', 'class="page-title"', $content);

// Remove the <style> block at the end
$content = preg_replace('/<style>.*?<\/style>/s', '', $content);

file_put_contents($filePath, $content);

echo "Cleaned up view\n";
