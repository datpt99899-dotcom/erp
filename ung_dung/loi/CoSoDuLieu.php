<?php
declare(strict_types=1);

/** Lớp bọc PDO. Mọi truy vấn đều dùng câu lệnh chuẩn bị sẵn (prepared statements). */
final class CoSoDuLieu
{
    private static ?PDO $pdo = null;
    /** @var array<string,bool> */
    private static array $co_cot = [];

    public static function cau_hinh_ket_noi(): array
    {
        return (array) require GOC . '/ung_dung/cau_hinh/co_so_du_lieu.php';
    }

    /** Tạo một kết nối riêng (dùng cho trình cài đặt, chưa chắc đã có CSDL). */
    public static function ket_noi_moi(array $ch, bool $khong_chon_csdl = false): PDO
    {
        $dsn = 'mysql:host=' . $ch['may_chu'] . ';port=' . (int) $ch['cong']
            . ($khong_chon_csdl ? '' : ';dbname=' . $ch['ten_csdl']) . ';charset=utf8mb4';
        return new PDO($dsn, (string) $ch['nguoi_dung'], (string) $ch['mat_khau'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4, time_zone = '+07:00'",
        ]);
    }

    public static function ket_noi(): PDO
    {
        return self::$pdo ??= self::ket_noi_moi(self::cau_hinh_ket_noi());
    }

    /** Dùng sau khi cài đặt để các lớp khác chạy trên cùng một kết nối. */
    public static function dat_ket_noi(PDO $pdo): void
    {
        self::$pdo = $pdo;
        self::$co_cot = [];
    }

    /** Tên bảng, tên cột chỉ được gồm chữ, số, dấu gạch dưới. */
    public static function ten_hop_le(string $ten): bool
    {
        return (bool) preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $ten);
    }

    public static function co_cot(string $bang, string $cot): bool
    {
        $khoa = $bang . '.' . $cot;
        if (!isset(self::$co_cot[$khoa])) {
            self::$co_cot[$khoa] = (int) self::lay_gia_tri(
                'SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
                [$bang, $cot]
            ) > 0;
        }
        return self::$co_cot[$khoa];
    }

    public static function co_bang(string $bang): bool
    {
        return (int) self::lay_gia_tri(
            'SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$bang]
        ) > 0;
    }

    private static function chay(string $sql, array $tham_so): PDOStatement
    {
        $cau = self::ket_noi()->prepare($sql);
        $i = 1;
        foreach ($tham_so as $khoa => $gia_tri) {
            $vi_tri = is_int($khoa) ? $i++ : (string) $khoa;
            if ($gia_tri === null) {
                $cau->bindValue($vi_tri, null, PDO::PARAM_NULL);
            } elseif (is_int($gia_tri) || is_bool($gia_tri)) {
                $cau->bindValue($vi_tri, (int) $gia_tri, PDO::PARAM_INT);
            } else {
                $cau->bindValue($vi_tri, (string) $gia_tri, PDO::PARAM_STR);
            }
        }
        $cau->execute();
        return $cau;
    }

    /** @return array<int,array<string,mixed>> */
    public static function lay_tat_ca(string $sql, array $tham_so = []): array
    {
        return self::chay($sql, $tham_so)->fetchAll();
    }

    public static function lay_mot(string $sql, array $tham_so = []): ?array
    {
        $dong = self::chay($sql, $tham_so)->fetch();
        return $dong === false ? null : $dong;
    }

    public static function lay_gia_tri(string $sql, array $tham_so = []): mixed
    {
        $dong = self::chay($sql, $tham_so)->fetch(PDO::FETCH_NUM);
        return $dong === false ? null : $dong[0];
    }

    /** Chạy câu lệnh ghi; trả về số dòng bị ảnh hưởng. */
    public static function thuc_thi(string $sql, array $tham_so = []): int
    {
        return self::chay($sql, $tham_so)->rowCount();
    }

    /** Chạy INSERT; trả về id mới. */
    public static function chen(string $sql, array $tham_so = []): int
    {
        self::chay($sql, $tham_so);
        return (int) self::ket_noi()->lastInsertId();
    }

    /** Chạy một nhóm thao tác trong một giao dịch; lỗi thì hoàn tác tất cả. */
    public static function giao_dich(callable $viec): mixed
    {
        $pdo = self::ket_noi();
        if ($pdo->inTransaction()) {
            return $viec();
        }
        $pdo->beginTransaction();
        try {
            $kq = $viec();
            $pdo->commit();
            return $kq;
        } catch (\Throwable $loi) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $loi;
        }
    }
}
