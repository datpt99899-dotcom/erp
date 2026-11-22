<?php
declare(strict_types=1);

/** Controller gốc: hiển thị, chuyển hướng, đọc dữ liệu gửi lên. */
abstract class Controller
{
    /** @param array $co_dinh tham số cố định khai báo ở tuyến đường */
    public function __construct(protected array $co_dinh = [])
    {
    }

    protected function hien(string $tep, array $du_lieu = [], ?string $bo_cuc = null): void
    {
        $bo_cuc ??= match ($GLOBALS['KHU_VUC'] ?? 'khach') {
            'cong_ty'  => 'chinh',
            'he_thong' => 'he_thong',
            default    => 'khach',
        };
        View::hien($tep, $du_lieu, $bo_cuc);
    }

    protected function chuyen_huong(string $duong_dan): never
    {
        http_response_code(303);
        header('Location: ' . url($duong_dan));
        exit;
    }

    protected function json(array $du_lieu, int $ma = 200): never
    {
        http_response_code($ma);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($du_lieu, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Giá trị văn bản gửi lên (POST trước, GET sau), đã bỏ khoảng trắng hai đầu. */
    protected function nhap(string $khoa, string $mac_dinh = ''): string
    {
        $v = $_POST[$khoa] ?? $_GET[$khoa] ?? $mac_dinh;
        return is_string($v) ? trim($v) : $mac_dinh;
    }

    protected function nhap_so(string $khoa, int $mac_dinh = 0): int
    {
        return (int) ($_POST[$khoa] ?? $_GET[$khoa] ?? $mac_dinh);
    }

    /** @return array<int,mixed> */
    protected function nhap_mang(string $khoa): array
    {
        $v = $_POST[$khoa] ?? [];
        return is_array($v) ? $v : [];
    }

    protected function cu_xu_ly_loi(array $loi, string $quay_lai): never
    {
        foreach ($loi as $nd) {
            Flash::loi($nd);
        }
        $this->chuyen_huong($quay_lai);
    }

    protected function yeu_cau_quyen(string|array $ma): void
    {
        if (!XacThuc::co_mot_trong($ma)) {
            Loi::hien(403);
        }
    }

    /** Xuất danh sách đang lọc ra Excel. Cần quyền *.xuat; việc xuất được ghi vào nhật ký. */
    protected function xuat_excel(string $quyen, string $ten_tep, string $sheet, array $cot, array $dong): never
    {
        $this->yeu_cau_quyen($quyen);
        NhatKy::ghi('xuat_excel', explode('.', $quyen)[0], null, null, ['so_dong' => count($dong)]);
        XuatExcel::gui($ten_tep, $sheet, $cot, $dong);
    }

    protected function khong_tim_thay(): never
    {
        Loi::hien(404);
    }
}
