<?php
declare(strict_types=1);

/** Nhập dữ liệu từ Excel/CSV: tải mẫu → tải lên kiểm tra → xem trước → xác nhận. */
final class NhapDuLieuController extends Controller
{
    private const NHOM = ['khach_hang' => 'Khách hàng', 'nha_cung_cap' => 'Nhà cung cấp'];

    private function thu_muc(): string
    {
        $d = GOC . '/luu_tru/tam';
        if (!is_dir($d)) {
            mkdir($d, 0775, true);
        }
        foreach (glob($d . '/nhap_*.json') ?: [] as $f) {
            if (filemtime($f) < time() - 3600) {
                @unlink($f);
            }
        }
        return $d;
    }

    private function kiem_quyen(string $loai): array
    {
        $ds = NhapDuLieu::loai();
        if (!isset($ds[$loai])) {
            $this->khong_tim_thay();
        }
        $this->yeu_cau_quyen($ds[$loai][1]);
        return $ds[$loai];
    }

    public function ds(array $t): void
    {
        $ds = array_filter(NhapDuLieu::loai(), static fn(array $d): bool => XacThuc::co_quyen($d[1]));
        $this->hien('nhap_du_lieu/index', ['tieu_de' => 'Nhập dữ liệu từ Excel', 'loai' => $ds, 'chi_nhanh' => PhamViDuLieu::chi_nhanh_duoc_dung(), 'kho' => PhamViDuLieu::kho_hoat_dong(), 'NHOM' => self::NHOM]);
    }

    public function mau(array $t): void
    {
        $loai = $this->nhap('loai');
        $d = $this->kiem_quyen($loai);
        $cot = array_map(static fn(array $c): string => $c[0] . ($c[1] ? ' *' : ''), array_values($d[2]));
        $vd = array_map(static fn(array $c): string => $c[2] === '' ? '' : preg_replace('/ \(.*$/u', '', $c[2]), array_values($d[2]));
        XuatExcel::gui('mau_nhap_' . $loai, 'Dữ liệu', $cot, [$vd]);
    }

    public function kiem_tra(array $t): void
    {
        $loai = $this->nhap('loai');
        $d = $this->kiem_quyen($loai);
        $loi = [];
        $tham_so = [];
        if (in_array($loai, ['ton_dau_ky', 'cong_no_dau_ky'], true)) {
            $tham_so['ngay'] = $this->nhap('ngay');
            if (!KiemTra::ngay($tham_so['ngay'])) {
                $loi[] = 'Ngày không hợp lệ.';
            } else {
                try {
                    KhoaSo::bat_buoc($tham_so['ngay']);
                } catch (Throwable $e) {
                    $loi[] = $e->getMessage();
                }
            }
            $cn = $this->nhap_so('chi_nhanh_id');
            if (!in_array($cn, array_map('intval', array_column(PhamViDuLieu::chi_nhanh_duoc_dung(), 'id')), true)) {
                $loi[] = 'Chi nhánh không hợp lệ.';
            }
            $tham_so['chi_nhanh_id'] = $cn;
            if ($loai === 'ton_dau_ky') {
                $kho = $this->nhap_so('kho_id');
                if (!in_array($kho, array_map('intval', array_column(PhamViDuLieu::kho_hoat_dong(), 'id')), true)) {
                    $loi[] = 'Kho không hợp lệ.';
                }
                $tham_so['kho_id'] = $kho;
            } else {
                $nhom = $this->nhap('nhom');
                if (!isset(self::NHOM[$nhom])) {
                    $loi[] = 'Nhóm công nợ không hợp lệ.';
                }
                $tham_so['nhom'] = $nhom;
            }
        }
        $tep = $_FILES['tep'] ?? null;
        if (!$tep || !is_array($tep) || ($tep['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $tep['tmp_name'])) {
            $loi[] = 'Hãy chọn tệp .xlsx hoặc .csv để tải lên.';
        }
        if ($loi) {
            $this->cu_xu_ly_loi($loi, '/nhap-du-lieu');
        }
        try {
            $bang = DocBang::doc((string) $tep['tmp_name'], (string) $tep['name']);
        } catch (RuntimeException $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/nhap-du-lieu');
        }
        [$ds, $loi_dong, $tom] = NhapDuLieu::kiem_tra($loai, $bang, $tham_so);
        $token = null;
        if (!$loi_dong && $ds) {
            $token = bin2hex(random_bytes(16));
            file_put_contents($this->thu_muc() . "/nhap_$token.json", json_encode(['cong_ty' => CongTyHienTai::bat_buoc(), 'nguoi' => (int) XacThuc::nguoi_dung()['id'], 'loai' => $loai, 'tham_so' => $tham_so, 'bang' => $bang], JSON_UNESCAPED_UNICODE));
        }
        $this->hien('nhap_du_lieu/xem_truoc', ['tieu_de' => 'Kết quả kiểm tra tệp', 'ten_loai' => $d[0], 'loai' => $loai, 'cot' => $d[2], 'ds' => $ds, 'loi' => $loi_dong, 'token' => $token, 'tong' => count($bang) - 1, 'ten_tep' => (string) $tep['name']]);
    }

    public function xac_nhan(array $t): void
    {
        $token = $this->nhap('token');
        if (!preg_match('/^[a-f0-9]{32}$/', $token) || !is_file($f = $this->thu_muc() . "/nhap_$token.json")) {
            $this->cu_xu_ly_loi(['Phiên nhập đã hết hạn hoặc đã dùng. Hãy tải tệp lên lại.'], '/nhap-du-lieu');
        }
        $p = json_decode((string) file_get_contents($f), true) ?: [];
        if ((int) ($p['cong_ty'] ?? 0) !== CongTyHienTai::bat_buoc() || (int) ($p['nguoi'] ?? 0) !== (int) XacThuc::nguoi_dung()['id']) {
            $this->khong_tim_thay();
        }
        $loai = (string) $p['loai'];
        $this->kiem_quyen($loai);
        @unlink($f); // dùng một lần, chặn bấm hai lần
        [$ds, $loi_dong] = NhapDuLieu::kiem_tra($loai, $p['bang'], $p['tham_so']);
        if ($loi_dong || !$ds) {
            $this->cu_xu_ly_loi(['Dữ liệu đã thay đổi từ lúc kiểm tra nên không nhập được. Hãy tải tệp lên kiểm tra lại.'], '/nhap-du-lieu');
        }
        try {
            [$n, $ten, $di] = NhapDuLieu::ghi($loai, $ds, $p['tham_so']);
        } catch (Throwable $e) {
            $this->cu_xu_ly_loi(['Không nhập được: ' . ($e instanceof KhoLoi ? $e->getMessage() : 'lỗi hệ thống, chưa có dữ liệu nào được ghi.')], '/nhap-du-lieu');
        }
        Flash::thanh_cong("Đã nhập $n $ten.");
        $this->chuyen_huong($di);
    }
}
