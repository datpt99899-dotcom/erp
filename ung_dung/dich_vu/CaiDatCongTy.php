<?php
declare(strict_types=1);

/** Cài đặt riêng từng công ty (bảng cai_dat), luôn theo công ty hiện tại. */
final class CaiDatCongTy
{
    /** Khóa được phép cấu hình, kèm giá trị mặc định khi tạo công ty. */
    public const MAC_DINH = [
        'cho_phep_ton_am'         => '0',
        'so_le_so_luong'          => '2',
        'so_le_don_gia'           => '0',
        'chan_vuot_han_muc'       => 'canh_bao',
        'so_ngay_bao_truoc_giao'  => '3',
        'so_ngay_bao_truoc_no'    => '7',
        'phuong_phap_gia_von'     => 'binh_quan',
        'thue_suat_tndn'          => '20',
    ];

    /** @var array<int,array<string,string>> */
    private static array $bo_nho = [];

    public static function lay(string $khoa, ?string $mac_dinh = null, ?int $cong_ty_id = null): ?string
    {
        $ct = $cong_ty_id ?? CongTyHienTai::bat_buoc();
        if (!isset(self::$bo_nho[$ct])) {
            self::$bo_nho[$ct] = [];
            foreach (CoSoDuLieu::lay_tat_ca('SELECT khoa, gia_tri FROM cai_dat WHERE cong_ty_id = ?', [$ct]) as $d) {
                self::$bo_nho[$ct][$d['khoa']] = (string) $d['gia_tri'];
            }
        }
        return self::$bo_nho[$ct][$khoa] ?? $mac_dinh ?? (self::MAC_DINH[$khoa] ?? null);
    }

    public static function dat(string $khoa, string $gia_tri, ?int $cong_ty_id = null): void
    {
        $ct = $cong_ty_id ?? CongTyHienTai::bat_buoc();
        CoSoDuLieu::thuc_thi(
            'INSERT INTO cai_dat (cong_ty_id, khoa, gia_tri) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE gia_tri = VALUES(gia_tri)',
            [$ct, $khoa, $gia_tri]
        );
        unset(self::$bo_nho[$ct]);
    }
}
