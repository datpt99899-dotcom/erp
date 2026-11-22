<?php
declare(strict_types=1);

final class TrangController extends Controller
{
    public function sap_ra_mat(array $t): void
    {
        $ten = '';
        $quyen = null;
        foreach (require GOC . '/ung_dung/cau_hinh/menu.php' as $nhom) {
            foreach ($nhom['cot'] as $cot) {
                foreach ($cot['muc'] as $m) {
                    if ($m['khoa'] === ($t['khoa'] ?? '')) {
                        $ten = $m['ten'];
                        $quyen = $m['quyen'] ?? null;
                    }
                }
            }
        }
        if ($ten === '') {
            $this->khong_tim_thay();
        }
        if ($quyen) {
            $this->yeu_cau_quyen($quyen);
        }
        $this->hien('trang/sap_ra_mat', ['tieu_de' => $ten, 'ten' => $ten]);
    }
}
