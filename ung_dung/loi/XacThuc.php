<?php
declare(strict_types=1);

/** Phiên đăng nhập, kiểm tra quyền, khóa tài khoản. Có hai khu vực: người dùng công ty và quản trị hệ thống. */
final class XacThuc
{
    private const LOI_CHUNG = 'Thông tin đăng nhập không đúng hoặc tài khoản không thể sử dụng.';
    private const LOI_IP = 'Có quá nhiều lần đăng nhập sai từ địa chỉ mạng của bạn. Hãy thử lại sau ít phút.';

    private static bool $da_tai_nd = false;
    private static ?array $nd = null;
    private static bool $da_tai_qt = false;
    private static ?array $qt = null;
    /** @var array<string,bool>|null */
    private static ?array $quyen = null;

    public static function khoi_dong_phien(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $goc = duong_dan_goc();
        if (str_ends_with($goc, '/public')) {
            $goc = substr($goc, 0, -7);
        }
        session_name('ERPSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => $goc === '' ? '/' : $goc,
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => la_https() || (bool) cau_hinh('bat_buoc_https', false),
        ]);
        session_start();
    }

    private static function het_phien(): bool
    {
        $phut = (int) CaiDatHeThong::lay('thoi_gian_het_phien_phut', (string) cau_hinh('thoi_gian_het_phien_phut', 120));
        $cuoi = (int) ($_SESSION['hoat_dong_cuoi'] ?? time());
        return $phut > 0 && (time() - $cuoi) > $phut * 60;
    }

    private static function huy_phien(string $thong_bao): void
    {
        unset($_SESSION['nd_id'], $_SESSION['nd_ct'], $_SESSION['qt_id'], $_SESSION['hoat_dong_cuoi']);
        session_regenerate_id(true);
        Flash::canh_bao($thong_bao);
    }

    // ---------------------------------------------------------------- Người dùng công ty

    public static function nguoi_dung(): ?array
    {
        if (self::$da_tai_nd) {
            return self::$nd;
        }
        self::$da_tai_nd = true;
        $id = (int) ($_SESSION['nd_id'] ?? 0);
        $ct = (int) ($_SESSION['nd_ct'] ?? 0);
        if ($id === 0 || $ct === 0) {
            return null;
        }
        if (self::het_phien()) {
            self::huy_phien('Phiên làm việc đã hết hạn do không hoạt động. Hãy đăng nhập lại.');
            return null;
        }
        $nd = CoSoDuLieu::lay_mot(
            'SELECT nd.*, vt.ten AS ten_vai_tro, vt.la_quan_tri, vt.pham_vi_du_lieu,
                    ct.ma_cong_ty, ct.ten AS ten_cong_ty, ct.ten_hien_thi, ct.logo, ct.goi_id,
                    ct.trang_thai AS trang_thai_cong_ty, ct.ngay_het_han
               FROM nguoi_dung nd
               JOIN vai_tro vt ON vt.id = nd.vai_tro_id AND vt.cong_ty_id = nd.cong_ty_id
               JOIN cong_ty ct ON ct.id = nd.cong_ty_id
              WHERE nd.id = ? AND nd.cong_ty_id = ? AND nd.da_xoa = 0',
            [$id, $ct]
        );
        $ly_do = null;
        if (!$nd || !(int) $nd['dang_hoat_dong']) {
            $ly_do = 'Tài khoản của bạn đã bị khóa hoặc không còn tồn tại.';
        } elseif ($nd['trang_thai_cong_ty'] !== 'hoat_dong') {
            $ly_do = 'Công ty hiện không hoạt động.';
        } elseif (!empty($nd['ngay_het_han']) && $nd['ngay_het_han'] < date('Y-m-d')) {
            $ly_do = 'Gói dịch vụ của công ty đã hết hạn.';
        }
        if ($ly_do !== null) {
            self::huy_phien($ly_do);
            return null;
        }
        $_SESSION['hoat_dong_cuoi'] = time();
        self::$nd = $nd;
        return $nd;
    }

    /** @return array{ok:bool,loi?:string,phai_doi_mat_khau?:bool} */
    public static function dang_nhap(string $ma_cong_ty, string $ten_dang_nhap, string $mat_khau): array
    {
        $that_bai = ['ok' => false, 'loi' => self::LOI_CHUNG];
        if (self::ip_bi_chan()) {
            self::bam_gia($mat_khau);
            return ['ok' => false, 'loi' => self::LOI_IP, 'bi_chan' => true];
        }
        $ct = CoSoDuLieu::lay_mot('SELECT * FROM cong_ty WHERE ma_cong_ty = ?', [$ma_cong_ty]);
        $nd = $ct ? CoSoDuLieu::lay_mot(
            'SELECT * FROM nguoi_dung WHERE cong_ty_id = ? AND ten_dang_nhap = ? AND da_xoa = 0',
            [$ct['id'], $ten_dang_nhap]
        ) : null;

        if (!$ct || !$nd) {
            self::bam_gia($mat_khau); // giữ thời gian xử lý như nhau để không lộ công ty hoặc tài khoản có tồn tại
            self::ghi_nhan_sai_ip();
            return $that_bai;
        }
        if (!empty($nd['khoa_den']) && strtotime((string) $nd['khoa_den']) > time()) {
            self::bam_gia($mat_khau);
            self::ghi_nhan_sai_ip();
            return $that_bai;
        }
        if (!password_verify($mat_khau, (string) $nd['mat_khau_bam'])) {
            self::ghi_nhan_sai_ip();
            self::ghi_nhan_sai('nguoi_dung', (int) $nd['id'], (int) $nd['so_lan_sai']);
            NhatKy::ghi('dang_nhap_sai', 'nguoi_dung', (int) $nd['id'], null, null, (int) $ct['id'], (int) $nd['id']);
            return $that_bai;
        }

        // Đúng mật khẩu: lúc này mới báo lý do cụ thể.
        if (!(int) $nd['dang_hoat_dong']) {
            return ['ok' => false, 'loi' => 'Tài khoản đã bị khóa. Hãy liên hệ quản trị công ty.'];
        }
        $loi_cong_ty = match ($ct['trang_thai']) {
            'cho_duyet' => 'Công ty đang chờ quản trị hệ thống duyệt.',
            'tam_khoa'  => 'Công ty đang bị tạm khóa. Hãy liên hệ nhà cung cấp hệ thống.',
            'ngung'     => 'Công ty đã ngừng sử dụng hệ thống.',
            default     => null,
        };
        if ($loi_cong_ty === null && !empty($ct['ngay_het_han']) && $ct['ngay_het_han'] < date('Y-m-d')) {
            $loi_cong_ty = 'Gói dịch vụ của công ty đã hết hạn. Hãy liên hệ nhà cung cấp hệ thống để gia hạn.';
        }
        if ($loi_cong_ty !== null) {
            return ['ok' => false, 'loi' => $loi_cong_ty];
        }

        CoSoDuLieu::thuc_thi(
            'UPDATE nguoi_dung SET so_lan_sai = 0, khoa_den = NULL, lan_dang_nhap_cuoi = NOW() WHERE id = ?',
            [$nd['id']]
        );
        session_regenerate_id(true);
        $_SESSION['nd_id'] = (int) $nd['id'];
        $_SESSION['nd_ct'] = (int) $ct['id'];
        unset($_SESSION['qt_id']);
        $_SESSION['hoat_dong_cuoi'] = time();
        self::$da_tai_nd = false;
        self::$nd = null;
        self::$quyen = null;
        NhatKy::ghi('dang_nhap', 'nguoi_dung', (int) $nd['id'], null, null, (int) $ct['id'], (int) $nd['id']);
        return ['ok' => true, 'phai_doi_mat_khau' => (bool) $nd['phai_doi_mat_khau']];
    }

    public static function dang_xuat(): void
    {
        $nd = self::nguoi_dung();
        if ($nd) {
            NhatKy::ghi('dang_xuat', 'nguoi_dung', (int) $nd['id']);
        }
        unset($_SESSION['nd_id'], $_SESSION['nd_ct'], $_SESSION['hoat_dong_cuoi'], $_SESSION['qt_id']);
        session_regenerate_id(true);
        self::$nd = null;
        self::$da_tai_nd = true;
        self::$quyen = null;
    }

    public static function co_quyen(string $ma): bool
    {
        $nd = self::nguoi_dung();
        if (!$nd) {
            return false;
        }
        if ((int) $nd['la_quan_tri']) {
            return true;
        }
        if (self::$quyen === null) {
            self::$quyen = [];
            foreach (CoSoDuLieu::lay_tat_ca(
                'SELECT q.ma FROM vai_tro_quyen vq JOIN quyen q ON q.id = vq.quyen_id WHERE vq.vai_tro_id = ?',
                [$nd['vai_tro_id']]
            ) as $dong) {
                self::$quyen[$dong['ma']] = true;
            }
        }
        return isset(self::$quyen[$ma]);
    }

    /** @param string|array<int,string> $ma có quyền nếu thỏa MỘT trong các mã. */
    public static function co_mot_trong(string|array $ma): bool
    {
        foreach ((array) $ma as $m) {
            if (self::co_quyen($m)) {
                return true;
            }
        }
        return false;
    }

    // ---------------------------------------------------------------- Quản trị hệ thống

    public static function quan_tri(): ?array
    {
        if (self::$da_tai_qt) {
            return self::$qt;
        }
        self::$da_tai_qt = true;
        $id = (int) ($_SESSION['qt_id'] ?? 0);
        if ($id === 0) {
            return null;
        }
        if (self::het_phien()) {
            self::huy_phien('Phiên làm việc đã hết hạn do không hoạt động. Hãy đăng nhập lại.');
            return null;
        }
        $qt = CoSoDuLieu::lay_mot('SELECT * FROM quan_tri_vien_he_thong WHERE id = ? AND dang_hoat_dong = 1 AND da_xoa = 0', [$id]);
        if (!$qt) {
            self::huy_phien('Tài khoản quản trị đã bị khóa hoặc không còn tồn tại.');
            return null;
        }
        $_SESSION['hoat_dong_cuoi'] = time();
        self::$qt = $qt;
        return $qt;
    }

    /** @return array{ok:bool,loi?:string} */
    public static function dang_nhap_he_thong(string $ten_dang_nhap, string $mat_khau): array
    {
        $that_bai = ['ok' => false, 'loi' => self::LOI_CHUNG];
        if (self::ip_bi_chan()) {
            self::bam_gia($mat_khau);
            return ['ok' => false, 'loi' => self::LOI_IP, 'bi_chan' => true];
        }
        $qt = CoSoDuLieu::lay_mot('SELECT * FROM quan_tri_vien_he_thong WHERE ten_dang_nhap = ? AND da_xoa = 0', [$ten_dang_nhap]);
        if (!$qt || (!empty($qt['khoa_den']) && strtotime((string) $qt['khoa_den']) > time())) {
            self::bam_gia($mat_khau);
            self::ghi_nhan_sai_ip();
            return $that_bai;
        }
        if (!password_verify($mat_khau, (string) $qt['mat_khau_bam']) || !(int) $qt['dang_hoat_dong']) {
            self::ghi_nhan_sai_ip();
            if ((int) $qt['dang_hoat_dong']) {
                self::ghi_nhan_sai('quan_tri_vien_he_thong', (int) $qt['id'], (int) $qt['so_lan_sai']);
            }
            return $that_bai;
        }
        CoSoDuLieu::thuc_thi(
            'UPDATE quan_tri_vien_he_thong SET so_lan_sai = 0, khoa_den = NULL, lan_dang_nhap_cuoi = NOW() WHERE id = ?',
            [$qt['id']]
        );
        session_regenerate_id(true);
        $_SESSION['qt_id'] = (int) $qt['id'];
        unset($_SESSION['nd_id'], $_SESSION['nd_ct']);
        $_SESSION['hoat_dong_cuoi'] = time();
        self::$da_tai_qt = false;
        self::$qt = null;
        NhatKy::ghi('dang_nhap_he_thong', 'quan_tri_vien_he_thong', (int) $qt['id'], null, null, null, null, (int) $qt['id']);
        return ['ok' => true];
    }

    public static function dang_xuat_he_thong(): void
    {
        unset($_SESSION['qt_id'], $_SESSION['hoat_dong_cuoi']);
        session_regenerate_id(true);
        self::$qt = null;
        self::$da_tai_qt = true;
    }

    // ---------------------------------------------------------------- Dùng chung

    /**
     * Giới hạn theo địa chỉ IP: quá `so_lan_sai_toi_da_theo_ip` lần đăng nhập sai trong `thoi_gian_khoa_phut` phút
     * thì mọi lần đăng nhập từ IP đó bị từ chối (kể cả đúng mật khẩu) cho tới khi các lần sai cũ hết hạn.
     * Chỉ tin REMOTE_ADDR, không tin X-Forwarded-For. Đặt giới hạn bằng 0 để tắt. Lỗi CSDL (chưa nâng cấp) không chặn đăng nhập.
     */
    private static function ip_bi_chan(): bool
    {
        $toi_da = (int) CaiDatHeThong::lay('so_lan_sai_toi_da_theo_ip', (string) cau_hinh('so_lan_sai_toi_da_theo_ip', 20));
        if ($toi_da <= 0) {
            return false;
        }
        $phut = max(1, (int) CaiDatHeThong::lay('thoi_gian_khoa_phut', (string) cau_hinh('thoi_gian_khoa_phut', 15)));
        try {
            return (int) CoSoDuLieu::lay_gia_tri(
                'SELECT COUNT(*) FROM lan_dang_nhap_sai WHERE dia_chi_ip = ? AND ngay_tao > DATE_SUB(NOW(), INTERVAL ' . $phut . ' MINUTE)',
                [ip_khach()]
            ) >= $toi_da;
        } catch (\Throwable) {
            return false;
        }
    }

    private static function ghi_nhan_sai_ip(): void
    {
        try {
            CoSoDuLieu::thuc_thi('INSERT INTO lan_dang_nhap_sai (dia_chi_ip) VALUES (?)', [ip_khach()]);
            if (random_int(1, 50) === 1) {
                CoSoDuLieu::thuc_thi('DELETE FROM lan_dang_nhap_sai WHERE ngay_tao < DATE_SUB(NOW(), INTERVAL 1 DAY)');
            }
        } catch (\Throwable) {
            // chưa nâng cấp cơ sở dữ liệu: bỏ qua, vẫn còn khóa theo tài khoản
        }
    }

    private static function ghi_nhan_sai(string $bang, int $id, int $so_lan_sai_cu): void
    {
        $toi_da = (int) CaiDatHeThong::lay('so_lan_sai_toi_da', (string) cau_hinh('so_lan_sai_toi_da', 5));
        $khoa_phut = (int) CaiDatHeThong::lay('thoi_gian_khoa_phut', (string) cau_hinh('thoi_gian_khoa_phut', 15));
        $moi = $so_lan_sai_cu + 1;
        if ($toi_da > 0 && $moi >= $toi_da) {
            CoSoDuLieu::thuc_thi(
                "UPDATE `$bang` SET so_lan_sai = 0, khoa_den = DATE_ADD(NOW(), INTERVAL $khoa_phut MINUTE) WHERE id = ?",
                [$id]
            );
        } else {
            CoSoDuLieu::thuc_thi("UPDATE `$bang` SET so_lan_sai = ? WHERE id = ?", [$moi, $id]);
        }
    }

    /** Băm mật khẩu giả để thời gian phản hồi không tiết lộ tài khoản có tồn tại hay không. */
    private static function bam_gia(string $mat_khau): void
    {
        password_verify($mat_khau, '$2y$10$usesomesillystringforsalt$2y$10$abcdefghijklmnopqrstuuABCDEFGHIJKLMNOPQRSTUVWXYZ012');
    }
}
