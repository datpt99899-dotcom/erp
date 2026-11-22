<?php
declare(strict_types=1);

/** Sao lưu và khôi phục dữ liệu toàn hệ thống (chỉ quản trị hệ thống). */
final class SaoLuuController extends Controller
{
    public function ds(array $t): void
    {
        $this->hien('he_thong/sao_luu', ['tieu_de' => 'Sao lưu và khôi phục', 'ds' => SaoLuu::ds(), 'tu_dong' => SaoLuu::cai_dat_tu_dong(), 'lan_cuoi' => SaoLuu::lan_tu_dong_cuoi()]);
    }

    public function tao(array $t): void
    {
        try {
            $ten = SaoLuu::tao();
        } catch (Throwable $e) {
            $this->cu_xu_ly_loi(['Không sao lưu được: ' . $e->getMessage()], '/he-thong/sao-luu');
        }
        NhatKy::ghi('sao_luu', null, null, null, ['tep' => $ten], null, null, (int) $_SESSION['qt_id']);
        Flash::thanh_cong("Đã tạo bản sao lưu $ten.");
        $this->chuyen_huong('/he-thong/sao-luu');
    }

    public function tai(array $t): void
    {
        $p = SaoLuu::duong_dan($this->nhap('tep')) ?? $this->khong_tim_thay();
        NhatKy::ghi('tai_sao_luu', null, null, null, ['tep' => basename($p)], null, null, (int) $_SESSION['qt_id']);
        header('Content-Type: application/gzip');
        header('Content-Disposition: attachment; filename="' . basename($p) . '"');
        header('Content-Length: ' . filesize($p));
        header('X-Content-Type-Options: nosniff');
        readfile($p);
        exit;
    }

    public function xoa(array $t): void
    {
        $p = SaoLuu::duong_dan($this->nhap('tep')) ?? $this->khong_tim_thay();
        unlink($p);
        NhatKy::ghi('xoa_sao_luu', null, null, null, ['tep' => basename($p)], null, null, (int) $_SESSION['qt_id']);
        Flash::thanh_cong('Đã xóa bản sao lưu.');
        $this->chuyen_huong('/he-thong/sao-luu');
    }

    public function tai_len(array $t): void
    {
        $f = $_FILES['tep'] ?? null;
        if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $f['tmp_name'])) {
            $this->cu_xu_ly_loi(['Hãy chọn tệp sao lưu (.sql.gz).'], '/he-thong/sao-luu');
        }
        try {
            SaoLuu::kiem_tra((string) $f['tmp_name']);
        } catch (Throwable $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/he-thong/sao-luu');
        }
        $ten = 'sao_luu_' . date('Ymd_His') . '_tailen.sql.gz';
        move_uploaded_file((string) $f['tmp_name'], SaoLuu::thu_muc() . '/' . $ten);
        Flash::thanh_cong("Đã tải lên $ten. Bấm \"Khôi phục\" nếu muốn dùng bản này.");
        $this->chuyen_huong('/he-thong/sao-luu');
    }

    public function khoi_phuc(array $t): void
    {
        $p = SaoLuu::duong_dan($this->nhap('tep')) ?? $this->khong_tim_thay();
        if ($this->nhap('xac_nhan') !== 'KHOI PHUC') {
            $this->cu_xu_ly_loi(['Hãy gõ đúng chữ KHOI PHUC để xác nhận.'], '/he-thong/sao-luu');
        }
        set_time_limit(0);
        try {
            $an_toan = SaoLuu::khoi_phuc($p);
        } catch (Throwable $e) {
            $this->cu_xu_ly_loi([$e->getMessage()], '/he-thong/sao-luu');
        }
        try {
            NhatKy::ghi('khoi_phuc', null, null, null, ['tep' => basename($p), 'ban_an_toan' => $an_toan], null, null, (int) $_SESSION['qt_id']);
        } catch (Throwable) {
        }
        Flash::thanh_cong('Đã khôi phục từ ' . basename($p) . '. Dữ liệu trước đó được lưu trong ' . $an_toan . '.');
        $this->chuyen_huong('/he-thong/sao-luu');
    }
}
