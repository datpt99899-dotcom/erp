<?php
declare(strict_types=1);

/** Sao lưu / khôi phục toàn bộ CSDL bằng PHP thuần (không cần mysqldump). Tệp .sql.gz nằm ngoài thư mục public. */
final class SaoLuu
{
    private const DAU = '-- ERP-SAO-LUU v1';
    private const NGAT = "\n-- @@\n";
    private const MAU_TEN = '/^sao_luu_\d{8}_\d{6}(_[a-z0-9]{1,12})?\.sql\.gz$/';

    public static function thu_muc(): string
    {
        $d = GOC . '/luu_tru/sao_luu';
        if (!is_dir($d)) {
            mkdir($d, 0775, true);
        }
        if (!is_file($d . '/.htaccess')) {
            file_put_contents($d . '/.htaccess', "Require all denied\n");
        }
        return $d;
    }

    public static function ten_hop_le(string $ten): bool
    {
        return (bool) preg_match(self::MAU_TEN, $ten);
    }

    public static function duong_dan(string $ten): ?string
    {
        if (!self::ten_hop_le($ten)) {
            return null;
        }
        $p = self::thu_muc() . '/' . $ten;
        return is_file($p) ? $p : null;
    }

    /** @return array<int,array{ten:string,byte:int,luc:int}> mới nhất trước */
    public static function ds(): array
    {
        $kq = [];
        foreach (glob(self::thu_muc() . '/sao_luu_*.sql.gz') ?: [] as $f) {
            if (self::ten_hop_le(basename($f))) {
                $kq[] = ['ten' => basename($f), 'byte' => (int) filesize($f), 'luc' => (int) filemtime($f)];
            }
        }
        usort($kq, static fn(array $a, array $b): int => $b['luc'] <=> $a['luc'] ?: strcmp($b['ten'], $a['ten']));
        return $kq;
    }

    public static function tao(string $hau_to = ''): string
    {
        $pdo = CoSoDuLieu::ket_noi_moi(CoSoDuLieu::cau_hinh_ket_noi());
        $ten = 'sao_luu_' . date('Ymd_His') . ($hau_to !== '' ? '_' . $hau_to : '') . '.sql.gz';
        $dich = self::thu_muc() . '/' . $ten;
        $tam = $dich . '.tmp';
        $gz = gzopen($tam, 'wb6');
        if ($gz === false) {
            throw new RuntimeException('Không ghi được thư mục sao lưu.');
        }
        $ghi = static function (string $s) use ($gz): void {
            gzwrite($gz, $s . self::NGAT);
        };
        try {
            gzwrite($gz, self::DAU . ' ' . date('c') . "\n");
            $ghi('SET FOREIGN_KEY_CHECKS=0');
            $bang = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE' ORDER BY table_name")->fetchAll(PDO::FETCH_COLUMN);
            // Chụp nhất quán giữa các bảng
            $pdo->exec('SET SESSION TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT');
            foreach ($bang as $b) {
                $b = (string) $b;
                if (!preg_match('/^[A-Za-z0-9_]+$/', $b)) {
                    continue;
                }
                $ct = $pdo->query("SHOW CREATE TABLE `$b`")->fetch(PDO::FETCH_NUM)[1];
                $ghi("DROP TABLE IF EXISTS `$b`");
                $ghi((string) $ct);
                $rs = $pdo->query("SELECT * FROM `$b`");
                $cot = null;
                $lo = [];
                $kich = 0;
                while ($d = $rs->fetch(PDO::FETCH_NUM)) {
                    if ($cot === null) {
                        $n = [];
                        for ($i = 0; $i < $rs->columnCount(); $i++) {
                            $n[] = '`' . $rs->getColumnMeta($i)['name'] . '`';
                        }
                        $cot = implode(',', $n);
                    }
                    $v = '(' . implode(',', array_map(static fn($x): string => $x === null ? 'NULL' : $pdo->quote((string) $x), $d)) . ')';
                    $lo[] = $v;
                    $kich += strlen($v);
                    if (count($lo) >= 300 || $kich > 400000) {
                        $ghi("INSERT INTO `$b` ($cot) VALUES " . implode(',', $lo));
                        $lo = [];
                        $kich = 0;
                    }
                }
                if ($lo) {
                    $ghi("INSERT INTO `$b` ($cot) VALUES " . implode(',', $lo));
                }
            }
            $pdo->exec('COMMIT');
            $ghi('SET FOREIGN_KEY_CHECKS=1');
            gzwrite($gz, '-- HET' . "\n");
            gzclose($gz);
            rename($tam, $dich);
        } catch (Throwable $e) {
            @gzclose($gz);
            @unlink($tam);
            throw $e;
        }
        return $ten;
    }

    /** Kiểm tra toàn bộ tệp trước khi chạy: chỉ cho phép DROP/CREATE/INSERT/SET FOREIGN_KEY_CHECKS. Trả về số lệnh. */
    public static function kiem_tra(string $duong_dan): int
    {
        $n = 0;
        $co_het = false;
        foreach (self::doc_lenh($duong_dan, $co_het) as $l) {
            self::lenh_hop_le($l);
            $n++;
        }
        if (!$co_het) {
            throw new RuntimeException('Tệp sao lưu bị cắt dở (thiếu phần kết thúc).');
        }
        if ($n < 3) {
            throw new RuntimeException('Tệp sao lưu rỗng.');
        }
        return $n;
    }

    private static function lenh_hop_le(string $l): void
    {
        $ok = preg_match('/^(SET FOREIGN_KEY_CHECKS=[01]|DROP TABLE IF EXISTS `[A-Za-z0-9_]+`)$/', $l)
            || preg_match('/^CREATE TABLE `[A-Za-z0-9_]+` \(/', $l)
            || preg_match('/^INSERT INTO `[A-Za-z0-9_]+` \(/', $l);
        if (!$ok) {
            throw new RuntimeException('Tệp có lệnh không được phép: ' . mb_substr($l, 0, 60) . '…');
        }
    }

    private static function doc_lenh(string $duong_dan, bool &$co_het): Generator
    {
        $gz = gzopen($duong_dan, 'rb');
        if ($gz === false) {
            throw new RuntimeException('Không đọc được tệp (không phải .gz hợp lệ).');
        }
        $dau = (string) gzgets($gz);
        if (!str_starts_with($dau, self::DAU)) {
            gzclose($gz);
            throw new RuntimeException('Đây không phải tệp sao lưu của phần mềm này.');
        }
        $buf = '';
        try {
            while (!gzeof($gz)) {
                $buf .= (string) gzread($gz, 1 << 20);
                while (($i = strpos($buf, self::NGAT)) !== false) {
                    $l = substr($buf, 0, $i);
                    $buf = substr($buf, $i + strlen(self::NGAT));
                    yield $l;
                }
            }
            $co_het = trim($buf) === '-- HET';
        } finally {
            gzclose($gz);
        }
    }

    /** Khôi phục. Tự sao lưu trạng thái hiện tại trước. Trả về tên bản sao lưu an toàn. */
    public static function khoi_phuc(string $duong_dan): string
    {
        self::kiem_tra($duong_dan);
        $an_toan = self::tao('truoc_khoi_phuc');
        $pdo = CoSoDuLieu::ket_noi_moi(CoSoDuLieu::cau_hinh_ket_noi());
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $pdo->exec("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");
        $het = false;
        try {
            foreach (self::doc_lenh($duong_dan, $het) as $l) {
                $pdo->exec($l);
            }
        } catch (Throwable $e) {
            throw new RuntimeException('Khôi phục dừng giữa chừng: ' . $e->getMessage() . '. Dữ liệu trước khi khôi phục đã được lưu trong tệp ' . $an_toan . '.');
        } finally {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        }
        return $an_toan;
    }

    /** Cài đặt sao lưu tự động: [bật, số giờ giữa hai bản, số bản tự động giữ lại]. */
    public static function cai_dat_tu_dong(): array
    {
        $gio = (int) (CaiDatHeThong::lay('sao_luu_moi_gio', '24') ?? 24);
        $giu = (int) (CaiDatHeThong::lay('sao_luu_giu_ban', '7') ?? 7);
        return [(CaiDatHeThong::lay('sao_luu_tu_dong', '1') ?? '1') === '1', max(1, min(720, $gio)), max(1, min(365, $giu))];
    }

    /** Thời điểm bản tự động gần nhất (0 nếu chưa có). */
    public static function lan_tu_dong_cuoi(): int
    {
        $m = 0;
        foreach (self::ds() as $d) {
            if (str_ends_with($d['ten'], '_tudong.sql.gz')) {
                $m = max($m, $d['luc']);
            }
        }
        return $m;
    }

    /**
     * Tạo bản tự động nếu đã đến hạn (hoặc $ep = true). An toàn khi nhiều yêu cầu cùng lúc (khóa tệp).
     * @return ?string tên tệp vừa tạo, null nếu chưa đến hạn / đang tắt / đang có tiến trình khác
     */
    public static function tu_dong(bool $ep = false): ?string
    {
        [$bat, $gio, $giu] = self::cai_dat_tu_dong();
        if (!$bat && !$ep) {
            return null;
        }
        $dau = self::thu_muc() . '/.lan_cuoi';
        if (!$ep && is_file($dau) && filemtime($dau) > time() - 300) {
            return null; // vừa kiểm tra trong 5 phút qua
        }
        $khoa = fopen(self::thu_muc() . '/.khoa', 'c');
        if ($khoa === false || !flock($khoa, LOCK_EX | LOCK_NB)) {
            return null;
        }
        try {
            if (!$ep && self::lan_tu_dong_cuoi() > time() - $gio * 3600) {
                touch($dau);
                return null;
            }
            $ten = self::tao('tudong');
            touch($dau);
            self::don_dep($giu);
            return $ten;
        } finally {
            flock($khoa, LOCK_UN);
            fclose($khoa);
        }
    }

    /** Giữ lại $giu bản tự động mới nhất; bản tạo tay và bản "trước khi khôi phục" không bị xóa. */
    public static function don_dep(int $giu): int
    {
        $xoa = 0;
        $tu_dong = array_values(array_filter(self::ds(), static fn(array $d): bool => str_ends_with($d['ten'], '_tudong.sql.gz')));
        foreach (array_slice($tu_dong, $giu) as $d) {
            if (@unlink(self::thu_muc() . '/' . $d['ten'])) {
                $xoa++;
            }
        }
        return $xoa;
    }
}
