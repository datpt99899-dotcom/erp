<?php
declare(strict_types=1);

/** Bộ định tuyến: khớp địa chỉ với Controller, kiểm tra đăng nhập, quyền và CSRF trước khi chạy. */
final class Router
{
    /** @var array<int,array{pp:string,regex:string,dich:string,tuy:array}> */
    private array $tuyen = [];

    /**
     * @param array $tuy xac_thuc: cong_ty (mặc định) | he_thong | khach
     *                   quyen: mã quyền (hoặc mảng, đủ một trong các quyền)
     *                   co_dinh: tham số cố định chuyển vào Controller
     *                   bo_csrf: true để bỏ kiểm tra CSRF
     */
    public function get(string $mau, string $dich, array $tuy = []): void
    {
        $this->them('GET', $mau, $dich, $tuy);
    }

    public function post(string $mau, string $dich, array $tuy = []): void
    {
        $this->them('POST', $mau, $dich, $tuy);
    }

    private function them(string $pp, string $mau, string $dich, array $tuy): void
    {
        $regex = preg_replace_callback(
            '#\{(\w+)\}#',
            static fn(array $m): string => $m[1] === 'id' ? '(?P<id>\d+)' : '(?P<' . $m[1] . '>[A-Za-z0-9_\-]+)',
            $mau
        );
        $this->tuyen[] = ['pp' => $pp, 'regex' => '#^' . $regex . '$#', 'dich' => $dich, 'tuy' => $tuy];
    }

    public function chay(string $pp, string $duong_dan): void
    {
        $khop_duong_dan = false;
        foreach ($this->tuyen as $t) {
            if (!preg_match($t['regex'], $duong_dan, $m)) {
                continue;
            }
            $khop_duong_dan = true;
            if ($t['pp'] !== $pp) {
                continue;
            }
            $tham_so = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            $this->thuc_hien($t, $tham_so, $pp, $duong_dan);
            return;
        }
        $GLOBALS['KHU_VUC'] = $GLOBALS['KHU_VUC'] ?? (XacThuc::nguoi_dung() ? 'cong_ty' : 'khach');
        Loi::hien($khop_duong_dan ? 405 : 404);
    }

    private function thuc_hien(array $t, array $tham_so, string $pp, string $duong_dan): void
    {
        $tuy = $t['tuy'] + ['xac_thuc' => 'cong_ty'];
        $GLOBALS['KHU_VUC'] = match ($tuy['xac_thuc']) {
            'cong_ty'  => 'cong_ty',
            'he_thong' => 'he_thong',
            default    => 'khach',
        };

        if ($tuy['xac_thuc'] === 'cong_ty') {
            $nd = XacThuc::nguoi_dung();
            if (!$nd) {
                $this->yeu_cau_dang_nhap('/dang-nhap');
            }
            // Tài khoản mới hoặc vừa được đặt lại mật khẩu thì bắt buộc đổi trước khi làm việc.
            if ((int) $nd['phai_doi_mat_khau'] && !in_array($duong_dan, ['/tai-khoan/doi-mat-khau', '/dang-xuat'], true)) {
                header('Location: ' . url('/tai-khoan/doi-mat-khau'));
                exit;
            }
        } elseif ($tuy['xac_thuc'] === 'he_thong') {
            if (!XacThuc::quan_tri()) {
                $this->yeu_cau_dang_nhap('/he-thong/dang-nhap');
            }
        }

        if ($pp === 'POST' && empty($tuy['bo_csrf'])) {
            Csrf::kiem_tra();
        }
        if (isset($tuy['quyen']) && !XacThuc::co_mot_trong($tuy['quyen'])) {
            Loi::hien(403);
        }

        [$lop, $ham] = explode('@', $t['dich']);
        $controller = new $lop($tuy['co_dinh'] ?? []);
        $controller->$ham($tham_so);
    }

    private function yeu_cau_dang_nhap(string $trang_dang_nhap): never
    {
        if (la_yeu_cau_tab() || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
            http_response_code(401);
            header('X-Vi-Tri: ' . url($trang_dang_nhap));
            exit;
        }
        header('Location: ' . url($trang_dang_nhap));
        exit;
    }
}
