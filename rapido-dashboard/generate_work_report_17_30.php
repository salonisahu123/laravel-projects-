
<?php
$dir = __DIR__ . '/public/reports';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$xlsxFile = $dir . '/Work_Report_17_to_30_Nov_2026.xlsx';
$zip = new ZipArchive();
if ($zip->open($xlsxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
    // [Content_Types].xml
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>');

    // _rels/.rels
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

    // xl/_rels/workbook.xml.rels
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

    // xl/workbook.xml
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets><sheet name="Work Report (17-30 Nov)" sheetId="1" r:id="rId1"/></sheets>
</workbook>');

    // xl/styles.xml
    $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="5">
        <font><sz val="10"/><color rgb="FF0F172A"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
        <font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10"/><color rgb="FF15803D"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10"/><color rgb="FF0F172A"/><name val="Segoe UI"/></font>
    </fonts>
    <fills count="6">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FF1E293B"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FF0F172A"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>
    </fills>
    <borders count="2">
        <border><left/><right/><top/><bottom/><diagonal/></border>
        <border>
            <left style="thin"><color rgb="FFCBD5E1"/></left>
            <right style="thin"><color rgb="FFCBD5E1"/></right>
            <top style="thin"><color rgb="FFCBD5E1"/></top>
            <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>
        </border>
    </borders>
    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="6">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
        <xf numFmtId="0" fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
        <xf numFmtId="0" fontId="2" fillId="3" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
        <xf numFmtId="0" fontId="3" fillId="4" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>
        <xf numFmtId="0" fontId="4" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>
        <xf numFmtId="0" fontId="0" fillId="5" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
    </cellXfs>
</styleSheet>');

    // Read data from CSV
    $csv = array_map('str_getcsv', file($dir . '/Work_Report_17_to_30_Nov_2026.csv'));
    $header = array_shift($csv);

    $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <cols>
        <col min="1" max="1" width="8" customWidth="1"/>
        <col min="2" max="2" width="13" customWidth="1"/>
        <col min="3" max="3" width="15" customWidth="1"/>
        <col min="4" max="4" width="25" customWidth="1"/>
        <col min="5" max="5" width="32" customWidth="1"/>
        <col min="6" max="6" width="20" customWidth="1"/>
        <col min="7" max="7" width="56" customWidth="1"/>
        <col min="8" max="8" width="56" customWidth="1"/>
        <col min="9" max="9" width="40" customWidth="1"/>
        <col min="10" max="10" width="14" customWidth="1"/>
    </cols>
    <sheetData>';

    // Row 1: Title
    $sheetXml .= '<row r="1" ht="32" customHeight="1">
        <c r="A1" s="2" t="inlineStr"><is><t>Work Report | Projects: Rapido, Runtime &amp; Jeevan Setu | Dates: 17/11/26 - 30/11/26</t></is></c>
        <c r="B1" s="2"/><c r="C1" s="2"/><c r="D1" s="2"/><c r="E1" s="2"/><c r="F1" s="2"/><c r="G1" s="2"/><c r="H1" s="2"/><c r="I1" s="2"/><c r="J1" s="2"/>
    </row>';

    // Row 2: Header
    $sheetXml .= '<row r="2" ht="26" customHeight="1">
        <c r="A2" s="1" t="inlineStr"><is><t>S.No.</t></is></c>
        <c r="B2" s="1" t="inlineStr"><is><t>Date</t></is></c>
        <c r="C2" s="1" t="inlineStr"><is><t>Project</t></is></c>
        <c r="D2" s="1" t="inlineStr"><is><t>Module</t></is></c>
        <c r="E2" s="1" t="inlineStr"><is><t>Feature / Task</t></is></c>
        <c r="F2" s="1" t="inlineStr"><is><t>Category</t></is></c>
        <c r="G2" s="1" t="inlineStr"><is><t>Work Description / Details</t></is></c>
        <c r="H2" s="1" t="inlineStr"><is><t>Key Changes &amp; Technical Implementation</t></is></c>
        <c r="I2" s="1" t="inlineStr"><is><t>Files Modified / Created</t></is></c>
        <c r="J2" s="1" t="inlineStr"><is><t>Status</t></is></c>
    </row>';

    $cols = ['A','B','C','D','E','F','G','H','I','J'];
    $rowNum = 3;
    foreach ($csv as $row) {
        $cellStyle = ($rowNum % 2 === 1) ? '0' : '5';
        $sheetXml .= '<row r="' . $rowNum . '" ht="60" customHeight="1">';
        $sheetXml .= '<c r="A' . $rowNum . '" s="4" t="n"><v>' . $row[0] . '</v></c>';
        $sheetXml .= '<c r="B' . $rowNum . '" s="4" t="inlineStr"><is><t>' . htmlspecialchars($row[1]) . '</t></is></c>';
        $sheetXml .= '<c r="C' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[2]) . '</t></is></c>';
        $sheetXml .= '<c r="D' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[3]) . '</t></is></c>';
        $sheetXml .= '<c r="E' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[4]) . '</t></is></c>';
        $sheetXml .= '<c r="F' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[5]) . '</t></is></c>';
        $sheetXml .= '<c r="G' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[6]) . '</t></is></c>';
        $sheetXml .= '<c r="H' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[7]) . '</t></is></c>';
        $sheetXml .= '<c r="I' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[8]) . '</t></is></c>';
        $sheetXml .= '<c r="J' . $rowNum . '" s="3" t="inlineStr"><is><t>' . htmlspecialchars($row[9]) . '</t></is></c>';
        $sheetXml .= '</row>';
        $rowNum++;
    }

    $sheetXml .= '</sheetData>
    <mergeCells count="1"><mergeCell ref="A1:J1"/></mergeCells>
</worksheet>';

    $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
    $zip->close();
    echo "SUCCESS: XLSX generated at " . $xlsxFile . "\n";
} else {
    echo "FAILED to create zip\n";
}
