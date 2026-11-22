<?php
declare(strict_types=1);

/** Hiển thị giao diện: nội dung trang được đặt vào bố cục chung. */
final class View
{
    /**
     * @param string $tep     đường dẫn tương đối trong ung_dung/giao_dien, không có .php
     * @param string $bo_cuc  chinh (công ty, có tab) | he_thong | khach (đăng nhập, cài đặt)
     */
    public static function hien(string $tep, array $du_lieu = [], string $bo_cuc = 'chinh'): void
    {
        $du_lieu += ['tieu_de' => (string) cau_hinh('ten_he_thong')];
        $noi_dung = self::dung_tep($tep, $du_lieu);
        $flash = Flash::lay_het();

        // Ghi lịch sử các trang đã mở (mục Lịch sử ở thanh bên phải).
        if ($bo_cuc === 'chinh' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && empty($du_lieu['khong_ghi_lich_su'])) {
            LichSu::ghi((string) $du_lieu['tieu_de']);
        }

        if ($bo_cuc === 'chinh' && la_yeu_cau_tab()) {
            // Yêu cầu từ hệ thống tab: chỉ trả phần nội dung, không kèm bố cục.
            header('Content-Type: text/html; charset=utf-8');
            header('Cache-Control: no-store');
            echo '<div class="noi-dung-trang" data-tieu-de="' . e($du_lieu['tieu_de']) . '">';
            self::in_flash($flash);
            echo $noi_dung . '</div>';
            return;
        }

        $du_lieu['noi_dung'] = $noi_dung;
        $du_lieu['flash'] = $flash;
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store');
        $tep_bo_cuc = GOC . '/ung_dung/giao_dien/bo_cuc/' . $bo_cuc . '.php';
        (static function (string $__tep, array $__dl): void {
            extract($__dl, EXTR_SKIP);
            require $__tep;
        })($tep_bo_cuc, $du_lieu);
    }

    /** Dựng một phần giao diện thành chuỗi (dùng cho các hộp nhỏ). */
    public static function dung_tep(string $tep, array $du_lieu = []): string
    {
        $duong_dan = GOC . '/ung_dung/giao_dien/' . $tep . '.php';
        if (!is_file($duong_dan)) {
            throw new \RuntimeException('Không tìm thấy giao diện: ' . $tep);
        }
        ob_start();
        try {
            (static function (string $__tep, array $__dl): void {
                extract($__dl, EXTR_SKIP);
                require $__tep;
            })($duong_dan, $du_lieu);
        } catch (\Throwable $loi) {
            ob_end_clean();
            throw $loi;
        }
        return (string) ob_get_clean();
    }

    public static function in_flash(array $flash): void
    {
        foreach ($flash as $f) {
            echo '<div class="thong-bao-noi" data-loai="' . e($f['loai']) . '">' . e($f['nd']) . '</div>';
        }
    }
}
