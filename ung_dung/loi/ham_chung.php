<?php
declare(strict_types=1);

/** Các hàm tiện ích dùng chung cho cả mã nguồn và giao diện. */

function e(mixed $gia_tri): string
{
    if (is_array($gia_tri) || (is_object($gia_tri) && !method_exists($gia_tri, '__toString'))) {
        return '';
    }
    return htmlspecialchars((string) $gia_tri, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function duong_dan_goc(): string
{
    return $GLOBALS['DUONG_DAN_GOC'] ?? '';
}

/** Tạo địa chỉ nội bộ, ví dụ url('/khach-hang') => /erp/khach-hang */
function url(string $duong_dan = '/'): string
{
    return duong_dan_goc() . $duong_dan;
}

function cau_hinh(string $khoa, mixed $mac_dinh = null): mixed
{
    static $bo_nho = null;
    if ($bo_nho === null) {
        $bo_nho = require GOC . '/ung_dung/cau_hinh/ung_dung.php';
        // Cấu hình riêng của máy chủ (không đưa lên git, không bị ghi đè khi nâng cấp): ung_dung.local.php trả về mảng ghi đè.
        $rieng = GOC . '/ung_dung/cau_hinh/ung_dung.local.php';
        if (is_file($rieng) && is_array($ghi_de = require $rieng)) {
            $bo_nho = $ghi_de + $bo_nho;
        }
    }
    return $bo_nho[$khoa] ?? $mac_dinh;
}

function la_yeu_cau_tab(): bool
{
    return ($_SERVER['HTTP_X_YEU_CAU_TAB'] ?? '') === '1';
}

/** 1234567.5 => 1.234.567,5 ₫ (bỏ phần thập phân nếu là số nguyên) */
function tien(float|int|string|null $gia_tri, bool $kem_don_vi = true): string
{
    $so = (float) $gia_tri;
    $chuoi = abs($so - round($so)) < 0.005
        ? number_format($so, 0, ',', '.')
        : number_format($so, 2, ',', '.');
    return $kem_don_vi ? $chuoi . ' ₫' : $chuoi;
}

function so_luong(float|int|string|null $gia_tri, int $le = 2): string
{
    $chuoi = number_format((float) $gia_tri, $le, ',', '.');
    return $le > 0 ? rtrim(rtrim($chuoi, '0'), ',') : $chuoi;
}

/** 2026-05-12 => 12.05.2026 */
function ngay(?string $gia_tri): string
{
    if ($gia_tri === null || $gia_tri === '' || str_starts_with($gia_tri, '0000')) {
        return '';
    }
    $t = strtotime($gia_tri);
    return $t ? date('d.m.Y', $t) : '';
}

function ngay_gio(?string $gia_tri): string
{
    if ($gia_tri === null || $gia_tri === '' || str_starts_with($gia_tri, '0000')) {
        return '';
    }
    $t = strtotime($gia_tri);
    return $t ? date('d.m.Y H:i', $t) : '';
}

/** Bỏ dấu tiếng Việt và đưa về dạng a-z0-9 nối bằng dấu gạch dưới. */
function bo_dau(string $chuoi): string
{
    $chuoi = mb_strtolower($chuoi, 'UTF-8');
    $chuoi = str_replace(['đ'], ['d'], $chuoi);
    if (class_exists('Normalizer')) {
        $chuoi = \Normalizer::normalize($chuoi, \Normalizer::FORM_D) ?: $chuoi;
        $chuoi = preg_replace('/\p{Mn}+/u', '', $chuoi) ?? $chuoi;
    } else {
        $chuoi = strtr($chuoi, [
            'à' => 'a', 'á' => 'a', 'ả' => 'a', 'ã' => 'a', 'ạ' => 'a', 'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a', 'ặ' => 'a',
            'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ậ' => 'a', 'è' => 'e', 'é' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ẹ' => 'e',
            'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ể' => 'e', 'ễ' => 'e', 'ệ' => 'e', 'ì' => 'i', 'í' => 'i', 'ỉ' => 'i', 'ĩ' => 'i', 'ị' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ọ' => 'o', 'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ộ' => 'o',
            'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ở' => 'o', 'ỡ' => 'o', 'ợ' => 'o', 'ù' => 'u', 'ú' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ụ' => 'u',
            'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ử' => 'u', 'ữ' => 'u', 'ự' => 'u', 'ỳ' => 'y', 'ý' => 'y', 'ỷ' => 'y', 'ỹ' => 'y', 'ỵ' => 'y',
        ]);
    }
    $chuoi = preg_replace('/[^a-z0-9]+/', '_', $chuoi) ?? '';
    return trim($chuoi, '_');
}

function mat_khau_ngau_nhien(int $do_dai = 10): string
{
    $chu = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ';
    $so = '23456789';
    $kq = $chu[random_int(0, strlen($chu) - 1)] . $so[random_int(0, strlen($so) - 1)];
    $tat_ca = $chu . $so;
    for ($i = strlen($kq); $i < $do_dai; $i++) {
        $kq .= $tat_ca[random_int(0, strlen($tat_ca) - 1)];
    }
    return str_shuffle($kq);
}

function ip_khach(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

function la_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (cau_hinh('tin_cay_x_forwarded_proto', true) && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

/** Huy hiệu trạng thái: loai = xam, do, xanh, vang, do_nhat, xanh_nhat */
function huy_hieu(string $nhan, string $loai = 'xam'): string
{
    return '<span class="huy-hieu huy-hieu-' . e($loai) . '">' . e($nhan) . '</span>';
}

/** Biểu tượng SVG dạng nét (24x24). */
function bieu_tuong(string $ten, int $kich_thuoc = 20, string $lop = ''): string
{
    static $ds = [
        'menu' => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'crm' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'ban_hang' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'mua_hang' => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>',
        'kho' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'cong_viec' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
        'san_xuat' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'tien' => '<circle cx="12" cy="12" r="10"/><path d="M15 9.5a3 3 0 0 0-3-1.5c-1.7 0-3 .9-3 2.2 0 3.1 6 1.7 6 4.6 0 1.3-1.3 2.2-3 2.2a3 3 0 0 1-3-1.5"/><line x1="12" y1="6" x2="12" y2="8"/><line x1="12" y1="16" x2="12" y2="18"/>',
        'tien_luong' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'nop_thue' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/>',
        'cong_ty' => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/>',
        'bao_cao' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'thu_gon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/>',
        'tim' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'chuong' => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'lich_su' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'sao' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'loc' => '<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>',
        'tai_khoan' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'nha' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'dong' => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'cap_nhat' => '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>',
        'cai_dat' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        'them' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'sua' => '<path d="M17 3a2.83 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>',
        'xoa' => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m5 0V4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2"/>',
        'mui_ten' => '<polyline points="9 18 15 12 9 6"/>',
        'khoa' => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'ba_cham' => '<circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/>',
        'tick' => '<polyline points="20 6 9 17 4 12"/>',
        'canh_bao' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'thong_tin' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'sao_chep' => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'dang_xuat' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'toa_nha' => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><line x1="8" y1="6" x2="8.01" y2="6"/><line x1="12" y1="6" x2="12.01" y2="6"/><line x1="16" y1="6" x2="16.01" y2="6"/><line x1="8" y1="10" x2="8.01" y2="10"/><line x1="12" y1="10" x2="12.01" y2="10"/><line x1="16" y1="10" x2="16.01" y2="10"/>',
        'keo' => '<circle cx="9" cy="6" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="18" r="1"/>',
        'tai_xuong' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
    ];
    $noi_dung = $ds[$ten] ?? $ds['thong_tin'];
    return '<svg class="bt ' . e($lop) . '" width="' . $kich_thuoc . '" height="' . $kich_thuoc
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $noi_dung . '</svg>';
}

/** Đọc số tiền (đồng) thành chữ tiếng Việt, ví dụ 1.250.000 → "Một triệu hai trăm năm mươi nghìn đồng". */
function doc_so_tien(float|int|string|null $so): string
{
    $n = (int) round((float) $so);
    if ($n === 0) {
        return 'Không đồng';
    }
    $dau = $n < 0 ? 'Âm ' : '';
    $n = abs($n);
    $chu = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
    $ba = static function (int $x, bool $day_du) use ($chu): string {
        $tram = intdiv($x, 100);
        $chuc = intdiv($x % 100, 10);
        $dv = $x % 10;
        $s = '';
        if ($tram > 0 || $day_du) {
            $s .= $chu[$tram] . ' trăm ';
        }
        if ($chuc > 1) {
            $s .= $chu[$chuc] . ' mươi ';
        } elseif ($chuc === 1) {
            $s .= 'mười ';
        } elseif ($dv > 0 && ($tram > 0 || $day_du)) {
            $s .= 'lẻ ';
        }
        if ($dv > 0) {
            $s .= ($dv === 1 && $chuc > 1) ? 'mốt' : (($dv === 5 && $chuc > 0) ? 'lăm' : $chu[$dv]);
        }
        return trim($s);
    };
    $don_vi = ['', ' nghìn', ' triệu', ' tỷ'];
    $nhom = [];
    while ($n > 0) {
        $nhom[] = $n % 1000;
        $n = intdiv($n, 1000);
    }
    $kq = [];
    for ($i = count($nhom) - 1; $i >= 0; $i--) {
        if ($nhom[$i] === 0) {
            continue;
        }
        $day_du = $i < count($nhom) - 1;
        $kq[] = $ba($nhom[$i], $day_du) . ($don_vi[$i % 4] ?? '') . ($i >= 4 ? str_repeat(' tỷ', intdiv($i, 3) - 1) : '');
    }
    $s = trim(implode(' ', $kq));
    return $dau . mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1) . ' đồng';
}
