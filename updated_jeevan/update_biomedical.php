<?php
$file = 'resources/views/report-analytics/component-report/tables-bio_medical_discard_register.blade.php';
$content = file_get_contents($file);

$new_header = '<thead>
    <tr>
        <th>Sr. No.</th>
        <th>Unit No.</th>
        <th>Component</th>
        <th>Discard Date</th>
        <th>Method</th>
        <th>Handed Over To</th>
        <th>Reason for Discard</th>
        <th>Sign of Tech Sup</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>';
$content = preg_replace('/<thead>\s*<tr>.*?<\/tr>\s*<\/thead>/is', $new_header, $content);

$new_tr = '<tr>
    <td style="text-align:center;">{{ $index + 1 }}</td>
    <td style="text-align:center;">{{ $row->bagbarcode }}</td>
    <td style="text-align:center;">{{ $row->component_name }}</td>
    <td style="text-align:center;">{{ optional($row->created_at)->format(\'d-m-Y\') }}</td>
    <td style="text-align:center;">Bio-Medical</td>
    <td style="text-align:center;">{{ $row->handed_over_to_mpcc_by ?? \'-\' }}</td>
    <td style="text-align:center;">{{ $row->reason ?? \'-\' }}</td>
    <td></td>
    <td></td>
</tr>';

$content = preg_replace('/<tr>\s*\{\{-- Sr No --\}\}.*?\{\{-- Signature --\}\}\s*<td><\/td>\s*<\/tr>/is', $new_tr, $content);

file_put_contents($file, $content);
echo "Done\n";
