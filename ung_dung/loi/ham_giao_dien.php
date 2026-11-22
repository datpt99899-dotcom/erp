<?php
declare(strict_types=1);

/** Hàm dựng các mảnh giao diện dùng lại nhiều nơi. */

function hop_loi(array $loi): string
{
    if (!$loi) {
        return '';
    }
    $li = implode('', array_map(static fn(string $l): string => '<li>' . e($l) . '</li>', $loi));
    return '<div class="thong-bao-hop loi"><strong>Chưa lưu được. Hãy kiểm tra lại:</strong><ul>' . $li . '</ul></div>';
}

/** Nút bấm gửi POST (kèm CSRF), có thể hỏi xác nhận trước khi chạy. */
function nut_post(string $duong_dan, string $nhan, string $lop = 'nut nut-nho', ?string $xac_nhan = null, array $them = []): string
{
    $an = '';
    foreach ($them as $k => $v) {
        $an .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    }
    return '<form class="dong" method="post" action="' . e(url($duong_dan)) . '"' . ($xac_nhan ? ' data-xac-nhan="' . e($xac_nhan) . '"' : '') . '>'
        . csrf_input() . $an . '<button type="submit" class="' . e($lop) . '">' . $nhan . '</button></form>';
}

function phan_trang_html(PhanTrang $pt): string
{
    $html = '<div class="chan-bang"><span>' . ($pt->tong === 0 ? 'Không có dòng nào' : 'Dòng ' . $pt->tu() . ' đến ' . $pt->den() . ' trên tổng ' . $pt->tong) . '</span>';
    if ($pt->tong_trang > 1) {
        $html .= '<div class="phan-trang">';
        $html .= $pt->trang > 1 ? '<a href="' . e($pt->lien_ket($pt->trang - 1)) . '">‹</a>' : '<span class="tat">‹</span>';
        $tu = max(1, $pt->trang - 2);
        $den = min($pt->tong_trang, $pt->trang + 2);
        for ($i = $tu; $i <= $den; $i++) {
            $html .= $i === $pt->trang ? '<span class="dang">' . $i . '</span>' : '<a href="' . e($pt->lien_ket($i)) . '">' . $i . '</a>';
        }
        $html .= $pt->trang < $pt->tong_trang ? '<a href="' . e($pt->lien_ket($pt->trang + 1)) . '">›</a>' : '<span class="tat">›</span>';
        $html .= '</div>';
    }
    return $html . '</div>';
}

/** Menu theo quyền của người dùng: bỏ mục không có quyền, gắn địa chỉ. */
function menu_hien_thi(): array
{
    $kq = [];
    foreach (require GOC . '/ung_dung/cau_hinh/menu.php' as $nhom) {
        $cot_moi = [];
        foreach ($nhom['cot'] as $cot) {
            $muc = [];
            foreach ($cot['muc'] as $m) {
                if (!XacThuc::co_quyen($m['quyen'])) {
                    continue;
                }
                $m['dia_chi'] = url($m['url'] ?? ('/sap-ra-mat/' . $m['khoa']));
                $m['sap_ra_mat'] = empty($m['url']);
                $muc[] = $m;
            }
            if ($muc) {
                $cot['muc'] = $muc;
                $cot_moi[] = $cot;
            }
        }
        if ($cot_moi) {
            $nhom['cot'] = $cot_moi;
            $kq[] = $nhom;
        }
    }
    return $kq;
}

/** Trạng thái hoạt động dạng chấm màu + chữ. */
function cham_trang_thai(bool $dang_hoat_dong, string $nhan_bat = 'Đang dùng', string $nhan_tat = 'Ngừng dùng'): string
{
    return '<span class="cham ' . ($dang_hoat_dong ? 'xanh' : '') . '"></span>' . e($dang_hoat_dong ? $nhan_bat : $nhan_tat);
}
