<?php
require 'vendor/autoload.php';

$d = '20/09/26';
echo "Testing $d\n";
foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y', 'm-d-Y'] as $format) {
    try {
        echo \Carbon\Carbon::createFromFormat($format, $d)->format('Y-m-d') . "\n";
    } catch (Exception $e) {
        echo $e->getMessage() . "\n";
    }
}
