<?php

namespace App\Services;

use ZipArchive;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SimpleXlsxExporter
{
    /**
     * Generate an Excel (.xlsx) file and return a download response.
     *
     * @param string $filename
     * @param array $columns
     * @param array $columnWidths
     * @param array $rows
     * @param string $sheetTitle
     * @return BinaryFileResponse
     */
    public static function download(
        string $filename,
        array $columns,
        array $columnWidths,
        array $rows,
        string $sheetTitle = 'Scheduled Classes'
    ): BinaryFileResponse {
        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx_') . '.xlsx';
        self::generate($tempPath, $columns, $columnWidths, $rows, $sheetTitle);

        $headers = [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'max-age=0, no-cache, no-store, must-revalidate',
            'Pragma'              => 'public',
        ];

        return response()->download($tempPath, $filename, $headers)->deleteFileAfterSend(true);
    }

    /**
     * Build the OpenXML .xlsx ZIP package.
     */
    public static function generate(
        string $filePath,
        array $columns,
        array $columnWidths,
        array $rows,
        string $sheetTitle = 'Scheduled Classes'
    ): bool {
        $zip = new ZipArchive();
        if ($zip->open($filePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        // 1. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n"
            . '  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' . "\n"
            . '</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 2. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' . "\n"
            . '  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' . "\n"
            . '  <Default Extension="xml" ContentType="application/xml"/>' . "\n"
            . '  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' . "\n"
            . '  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' . "\n"
            . '  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . "\n"
            . '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n"
            . '  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>' . "\n"
            . '  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' . "\n"
            . '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $safeSheetTitle = htmlspecialchars($sheetTitle, ENT_XML1, 'UTF-8');
        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' . "\n"
            . '  <sheets>' . "\n"
            . '    <sheet name="' . $safeSheetTitle . '" sheetId="1" r:id="rId1"/>' . "\n"
            . '  </sheets>' . "\n"
            . '</workbook>';
        $zip->addFromString('xl/workbook.xml', $workbook);

        // 5. xl/styles.xml
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n"
            . '  <fonts count="2">' . "\n"
            . '    <font><sz val="11"/><name val="Calibri"/><family val="2"/></font>' . "\n"
            . '    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/><family val="2"/></font>' . "\n"
            . '  </fonts>' . "\n"
            . '  <fills count="3">' . "\n"
            . '    <fill><patternFill patternType="none"/></fill>' . "\n"
            . '    <fill><patternFill patternType="gray125"/></fill>' . "\n"
            . '    <fill><patternFill patternType="solid"><fgColor rgb="FF10B981"/><bgColor indexed="64"/></patternFill></fill>' . "\n"
            . '  </fills>' . "\n"
            . '  <borders count="2">' . "\n"
            . '    <border><left/><right/><top/><bottom/><diagonal/></border>' . "\n"
            . '    <border>' . "\n"
            . '      <left style="thin"><color rgb="FFD1D5DB"/></left>' . "\n"
            . '      <right style="thin"><color rgb="FFD1D5DB"/></right>' . "\n"
            . '      <top style="thin"><color rgb="FFD1D5DB"/></top>' . "\n"
            . '      <bottom style="thin"><color rgb="FFD1D5DB"/></bottom>' . "\n"
            . '      <diagonal/>' . "\n"
            . '    </border>' . "\n"
            . '  </borders>' . "\n"
            . '  <cellStyleXfs count="1">' . "\n"
            . '    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>' . "\n"
            . '  </cellStyleXfs>' . "\n"
            . '  <cellXfs count="3">' . "\n"
            . '    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment vertical="center"/></xf>' . "\n"
            . '    <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' . "\n"
            . '    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' . "\n"
            . '  </cellXfs>' . "\n"
            . '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheet1.xml
        $colXml = '';
        if (!empty($columnWidths)) {
            $colXml .= '  <cols>' . "\n";
            foreach ($columnWidths as $idx => $width) {
                $colNum = $idx + 1;
                $colXml .= '    <col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>' . "\n";
            }
            $colXml .= '  </cols>' . "\n";
        }

        $sheetData = '  <sheetData>' . "\n";

        // Header Row (Row 1, style 1: bold white text on green fill)
        $sheetData .= '    <row r="1" ht="28" customHeight="1">' . "\n";
        foreach ($columns as $cIdx => $colName) {
            $cellRef = self::columnLetter($cIdx + 1) . '1';
            $safeText = htmlspecialchars($colName, ENT_XML1, 'UTF-8');
            $sheetData .= '      <c r="' . $cellRef . '" s="1" t="inlineStr"><is><t>' . $safeText . '</t></is></c>' . "\n";
        }
        $sheetData .= '    </row>' . "\n";

        // Data Rows (Row 2+, style 0 for general or 2 for centered)
        $rowNum = 2;
        foreach ($rows as $row) {
            $sheetData .= '    <row r="' . $rowNum . '" ht="22" customHeight="1">' . "\n";
            foreach ($row as $cIdx => $val) {
                $cellRef = self::columnLetter($cIdx + 1) . $rowNum;
                // Center Sr No (0), Schedule Date (4), Schedule Time (5), Status (6), Meeting ID (8), Passcode (11)
                $isCentered = in_array($cIdx, [0, 4, 5, 6, 8, 11]);
                $style = $isCentered ? '2' : '0';

                // Format Sr No as integer number
                if ($cIdx === 0 && is_numeric($val)) {
                    $sheetData .= '      <c r="' . $cellRef . '" s="' . $style . '"><v>' . (int)$val . '</v></c>' . "\n";
                } else {
                    // All other values including Meeting ID and URLs stored as text strings (preserves leading zeros and prevents scientific notation)
                    $cleanVal = self::cleanXmlString((string)($val ?? ''));
                    $sheetData .= '      <c r="' . $cellRef . '" s="' . $style . '" t="inlineStr"><is><t>' . $cleanVal . '</t></is></c>' . "\n";
                }
            }
            $sheetData .= '    </row>' . "\n";
            $rowNum++;
        }
        $sheetData .= '  </sheetData>' . "\n";

        $worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' . "\n"
            . $colXml
            . $sheetData
            . '</worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheet);

        $zip->close();
        return true;
    }

    /**
     * Convert 1-based column number to Excel column letter (e.g., 1 -> A, 27 -> AA).
     */
    public static function columnLetter(int $colNumber): string
    {
        $letter = '';
        while ($colNumber > 0) {
            $modulo = ($colNumber - 1) % 26;
            $letter = chr(65 + $modulo) . $letter;
            $colNumber = (int)(($colNumber - $modulo) / 26);
        }
        return $letter;
    }

    /**
     * Remove non-printable control characters and escape for XML.
     */
    private static function cleanXmlString(string $value): string
    {
        // Strip control characters invalid in XML 1.0
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
        return htmlspecialchars($clean, ENT_XML1, 'UTF-8');
    }
}
