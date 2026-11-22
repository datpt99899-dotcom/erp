<?php
declare(strict_types=1);

/** Cài đặt toàn hệ thống (bảng cai_dat_he_thong), do quản trị hệ thống chỉnh. */
final class CaiDatHeThong
{
    /** @var array<string,string>|null */
    private static ?array $bo_nho = null;

    public static function lay(string $khoa, ?string $mac_dinh = null): ?string
    {
        if (self::$bo_nho === null) {
            self::$bo_nho = [];
            try {
                foreach (CoSoDuLieu::lay_tat_ca('SELECT khoa, gia_tri FROM cai_dat_he_thong') as $d) {
                    self::$bo_nho[$d['khoa']] = (string) $d['gia_tri'];
                }
            } catch (\Throwable) {
                // Chưa cài đặt CSDL: dùng giá trị mặc định.
            }
        }
        return self::$bo_nho[$khoa] ?? $mac_dinh;
    }

    public static function dat(string $khoa, string $gia_tri): void
    {
        CoSoDuLieu::thuc_thi(
            'INSERT INTO cai_dat_he_thong (khoa, gia_tri) VALUES (?, ?) ON DUPLICATE KEY UPDATE gia_tri = VALUES(gia_tri)',
            [$khoa, $gia_tri]
        );
        self::$bo_nho = null;
    }

    public static function ten_he_thong(): string
    {
        return self::lay('ten_he_thong', (string) cau_hinh('ten_he_thong')) ?? 'ERP';
    }
}
