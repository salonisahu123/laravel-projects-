<?php
$file = 'resources/views/report-analytics/component-report/tables-autoclave_register.blade.php';
$content = file_get_contents($file);

$new_header = '<thead>
    <tr>
        <th>Sr. No.</th>
        <th>Unit No.</th>
        <th>Component</th>
        <th>Autoclave Date</th>
        <th>Autoclave Start Time</th>
        <th>Autoclave Stop Time</th>
        <th>Method</th>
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
    <td style="text-align:center;">{{ $row->auto_clave_start ? \Carbon\Carbon::createFromFormat(\'H:i\', $row->auto_clave_start)->format(\'h:i A\') : \'-\' }}</td>
    <td style="text-align:center;">{{ $row->auto_clave_end ? \Carbon\Carbon::createFromFormat(\'H:i\', $row->auto_clave_end)->format(\'h:i A\') : \'-\' }}</td>
    <td style="text-align:center;">Autoclave</td>
    <td style="text-align:center;">{{ $row->reason ?? \'-\' }}</td>
    <td></td>
    <td></td>
</tr>';

$content = preg_replace('/<tr>\s*\{\{-- Sr No --\}\}.*?\{\{-- Signature --\}\}\s*<td><\/td>\s*<\/tr>/is', $new_tr, $content);

file_put_contents($file, $content);
echo "Done\n";
