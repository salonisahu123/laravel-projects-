<?php
require 'vendor/autoload.php';
$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load('public/assets/admin_excel/employee_bulk/runtime_hrms_employee_import.xlsx');
$worksheet = $spreadsheet->getActiveSheet();
$headers = [];
foreach ($worksheet->getRowIterator() as $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(FALSE);
    foreach ($cellIterator as $cell) {
        $headers[] = $cell->getValue();
    }
    break;
}
file_put_contents('headers.txt', implode(',', $headers));
echo "Done";
