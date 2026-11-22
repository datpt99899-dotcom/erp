<?php
declare(strict_types=1);

/** Xuất bảng dữ liệu ra tệp .xlsx (không cần thư viện ngoài, chỉ cần php_zip). */
final class XuatExcel
{
    /**
     * @param string[] $cot tiêu đề cột
     * @param array<int,array<int,string|int|float|null>> $dong số được ghi dạng số, chuỗi ghi dạng chữ
     */
    public static function gui(string $ten_tep, string $ten_sheet, array $cot, array $dong): never
    {
        if (!class_exists('ZipArchive')) {
            http_response_code(500);
            exit('Máy chủ chưa bật phần mở rộng php_zip nên chưa xuất được Excel. Hãy bật extension=zip trong php.ini.');
        }
        $ten_tep = preg_replace('/[^A-Za-z0-9_\-]/', '_', $ten_tep) . '_' . date('Ymd_His') . '.xlsx';
        $cot_ten = static function (int $i): string {
            $s = '';
            for ($n = $i + 1; $n > 0; $n = intdiv($n - 1, 26)) {
                $s = chr(65 + ($n - 1) % 26) . $s;
            }
            return $s;
        };
        $o = static fn(mixed $v, int $c, int $r, int $kieu): string => is_int($v) || is_float($v)
            ? '<c r="' . $cot_ten($c) . $r . '" s="' . ($kieu === 1 ? 1 : 2) . '"><v>' . (is_float($v) ? rtrim(rtrim(number_format($v, 4, '.', ''), '0'), '.') : $v) . '</v></c>'
            : ($v === null || $v === '' ? '' : '<c r="' . $cot_ten($c) . $r . '" t="inlineStr"' . ($kieu === 1 ? ' s="1"' : '') . '><is><t xml:space="preserve">'
                . htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $v), ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></is></c>');
        $hang = '<row r="1">';
        foreach ($cot as $c => $t) {
            $hang .= $o((string) $t, $c, 1, 1);
        }
        $xml = $hang . '</row>';
        foreach (array_values($dong) as $i => $d) {
            $xml .= '<row r="' . ($i + 2) . '">';
            foreach (array_values($d) as $c => $v) {
                $xml .= $o($v, $c, $i + 2, 0);
            }
            $xml .= '</row>';
        }
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols><col min="1" max="' . max(1, count($cot)) . '" width="18" customWidth="1"/></cols><sheetData>' . $xml . '</sheetData></worksheet>';
        $ten_sheet = mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', $ten_sheet), 0, 31) ?: 'Dữ liệu';
        $tam = tempnam(sys_get_temp_dir(), 'erp_xlsx_');
        $z = new ZipArchive();
        if ($z->open($tam, ZipArchive::OVERWRITE) !== true) {
            http_response_code(500);
            exit('Không tạo được tệp Excel.');
        }
        $z->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $z->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $z->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="' . htmlspecialchars($ten_sheet, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $z->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $z->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0.00"/></numFmts><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF7A1C2E"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/><xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs></styleSheet>');
        $z->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $z->close();
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $ten_tep . '"');
        header('Content-Length: ' . filesize($tam));
        header('Cache-Control: private, no-store');
        readfile($tam);
        @unlink($tam);
        exit;
    }
}
