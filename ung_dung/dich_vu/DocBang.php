<?php
declare(strict_types=1);

/** Đọc tệp bảng tính .xlsx hoặc .csv thành mảng dòng (không cần thư viện ngoài, xlsx cần php_zip). */
final class DocBang
{
    public const TOI_DA_DONG = 5000;
    public const TOI_DA_BYTE = 5242880;

    /** @return array<int,array<int,string>> dòng đầu là tiêu đề; ném RuntimeException kèm thông báo tiếng Việt khi lỗi */
    public static function doc(string $duong_dan, string $ten_goc): array
    {
        if (!is_file($duong_dan) || filesize($duong_dan) === 0) {
            throw new RuntimeException('Tệp rỗng.');
        }
        if (filesize($duong_dan) > self::TOI_DA_BYTE) {
            throw new RuntimeException('Tệp quá lớn (tối đa 5 MB).');
        }
        $duoi = strtolower(pathinfo($ten_goc, PATHINFO_EXTENSION));
        $dong = match ($duoi) {
            'xlsx' => self::doc_xlsx($duong_dan),
            'csv', 'txt' => self::doc_csv($duong_dan),
            default => throw new RuntimeException('Chỉ nhận tệp .xlsx hoặc .csv.'),
        };
        $dong = array_values(array_filter($dong, static fn(array $d): bool => trim(implode('', $d)) !== ''));
        if (count($dong) > self::TOI_DA_DONG + 1) {
            throw new RuntimeException('Tối đa ' . self::TOI_DA_DONG . ' dòng dữ liệu mỗi lần nhập.');
        }
        return $dong;
    }

    private static function doc_csv(string $p): array
    {
        $nd = (string) file_get_contents($p);
        if (str_starts_with($nd, "\xEF\xBB\xBF")) {
            $nd = substr($nd, 3);
        }
        if (!mb_check_encoding($nd, 'UTF-8')) {
            $nd = mb_convert_encoding($nd, 'UTF-8', 'Windows-1258');
        }
        $dong1 = strtok($nd, "\n") ?: '';
        $pc = ',';
        $tot = -1;
        foreach ([',', ';', "\t"] as $c) {
            $n = substr_count($dong1, $c);
            if ($n > $tot) {
                $tot = $n;
                $pc = $c;
            }
        }
        $f = fopen('php://temp', 'r+');
        fwrite($f, $nd);
        rewind($f);
        $kq = [];
        while (($d = fgetcsv($f, 0, $pc, '"', '')) !== false) {
            $kq[] = array_map(static fn($x): string => trim((string) $x), $d);
        }
        fclose($f);
        return $kq;
    }

    private static function doc_xlsx(string $p): array
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('Máy chủ chưa bật php_zip nên chưa đọc được .xlsx. Hãy lưu tệp dạng CSV UTF-8.');
        }
        $z = new ZipArchive();
        if ($z->open($p) !== true) {
            throw new RuntimeException('Không mở được tệp .xlsx (tệp hỏng hoặc không đúng định dạng).');
        }
        try {
            $ten_sheet = null;
            for ($i = 0; $i < $z->numFiles; $i++) {
                $n = (string) $z->getNameIndex($i);
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#', $n) && ($ten_sheet === null || strnatcmp($n, $ten_sheet) < 0)) {
                    $ten_sheet = $n;
                }
            }
            if ($ten_sheet === null) {
                throw new RuntimeException('Tệp .xlsx không có bảng tính nào.');
            }
            $ss = [];
            $xml_ss = $z->getFromName('xl/sharedStrings.xml');
            if ($xml_ss !== false) {
                $x = self::xml($xml_ss);
                foreach ($x->si as $si) {
                    $t = '';
                    if (isset($si->t)) {
                        $t = (string) $si->t;
                    } else {
                        foreach ($si->r as $r) {
                            $t .= (string) $r->t;
                        }
                    }
                    $ss[] = $t;
                }
            }
            $sh = self::xml((string) $z->getFromName($ten_sheet));
        } finally {
            $z->close();
        }
        $kq = [];
        foreach ($sh->sheetData->row ?? [] as $row) {
            $d = [];
            foreach ($row->c as $c) {
                $ref = (string) $c['r'];
                $col = 0;
                if (preg_match('/^([A-Z]+)/', $ref, $m)) {
                    foreach (str_split($m[1]) as $ch) {
                        $col = $col * 26 + ord($ch) - 64;
                    }
                    $col--;
                } else {
                    $col = count($d);
                }
                $t = (string) $c['t'];
                if ($t === 's') {
                    $v = $ss[(int) $c->v] ?? '';
                } elseif ($t === 'inlineStr') {
                    $v = isset($c->is->t) ? (string) $c->is->t : '';
                    if ($v === '' && isset($c->is->r)) {
                        foreach ($c->is->r as $r) {
                            $v .= (string) $r->t;
                        }
                    }
                } else {
                    $v = (string) $c->v;
                    if ($t === '' && $v !== '' && is_numeric($v) && str_contains($v, 'E')) {
                        $v = rtrim(rtrim(number_format((float) $v, 6, '.', ''), '0'), '.');
                    }
                }
                while (count($d) < $col) {
                    $d[] = '';
                }
                $d[$col] = trim($v);
            }
            $kq[] = $d;
            if (count($kq) > self::TOI_DA_DONG + 5) {
                break;
            }
        }
        return $kq;
    }

    private static function xml(string $s): SimpleXMLElement
    {
        $x = @simplexml_load_string($s, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOENT * 0);
        if ($x === false || stripos($s, '<!DOCTYPE') !== false) {
            throw new RuntimeException('Nội dung .xlsx không hợp lệ.');
        }
        return $x;
    }
}
