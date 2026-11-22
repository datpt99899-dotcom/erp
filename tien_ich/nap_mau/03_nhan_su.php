<?php
declare(strict_types=1);

return static function (MayKhach $u, stdClass $c): void {
    $c->nhan_vien = [];
    foreach (nhan_vien() as [$ten, $cv, $cn, $vao, $luong, $pc, $pt, $dt, $bh, $sinh, $nh, $kd]) {
        [$ok, $lc] = $u->nop('/nhan-vien/tao-moi', [
            'ho_ten' => $ten, 'chuc_vu' => $cv, 'chi_nhanh_id' => $c->cn[$cn], 'ngay_vao_lam' => $vao, 'luong_co_ban' => (string) (round($luong * HE_SO_LUONG / 500000) * 500000), 'phu_cap' => (string) (round($pc * HE_SO_LUONG / 100000) * 100000),
            'so_nguoi_phu_thuoc' => (string) $pt, 'dien_thoai' => $dt, 'dong_bao_hiem' => (string) $bh, 'dang_lam' => '1', 'ngay_sinh' => $sinh,
            'ngan_hang' => $nh === 'VCB' ? 'Vietcombank' : 'Techcombank', 'so_tai_khoan' => '0' . str_pad((string) (abs(crc32($ten)) % 1000000000000), 12, '0', STR_PAD_LEFT),
            'email' => bo_dau_mau($ten) . '@locviet.example.vn',
        ], '/nhan-vien/tao-moi');
        $c->nhan_vien[] = ['id' => $u->id_theo_ma('/nhan-vien', $ten), 'ten' => $ten, 'cn' => $cn, 'kd' => $kd, 'vao' => $vao];
    }
};

function bo_dau_mau(string $s): string
{
    $t = ['à' => 'a', 'á' => 'a', 'ả' => 'a', 'ã' => 'a', 'ạ' => 'a', 'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a', 'ặ' => 'a', 'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ậ' => 'a', 'è' => 'e', 'é' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ẹ' => 'e', 'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ể' => 'e', 'ễ' => 'e', 'ệ' => 'e', 'ì' => 'i', 'í' => 'i', 'ỉ' => 'i', 'ĩ' => 'i', 'ị' => 'i', 'ò' => 'o', 'ó' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ọ' => 'o', 'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ộ' => 'o', 'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ở' => 'o', 'ỡ' => 'o', 'ợ' => 'o', 'ù' => 'u', 'ú' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ụ' => 'u', 'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ử' => 'u', 'ữ' => 'u', 'ự' => 'u', 'ỳ' => 'y', 'ý' => 'y', 'ỷ' => 'y', 'ỹ' => 'y', 'ỵ' => 'y', 'đ' => 'd'];
    $s = strtr(mb_strtolower($s), $t);
    $p = preg_split('/\s+/', trim($s));
    return end($p) . '.' . implode('', array_map(static fn(string $x): string => $x[0], array_slice($p, 0, -1)));
}
