<?php
declare(strict_types=1);

/** Tạo và khởi tạo một công ty mới: chi nhánh, vai trò, quyền, dãy số, danh mục mẫu, cài đặt, quản trị đầu tiên. */
final class CongTyService
{
    private const DAY_SO = [
        ['don_hang_khach', 'Đơn hàng của khách', 'DHK-'], ['phieu_xuat_kho', 'Phiếu xuất kho bán hàng', 'PXK-'],
        ['tra_lai_hang_khach', 'Trả lại hàng của khách', 'TLK-'], ['don_dat_ncc', 'Đơn đặt nhà cung cấp', 'DNC-'],
        ['hoa_don_nhan_hang', 'Hóa đơn nhận hàng', 'HNH-'], ['tra_lai_hang_ncc', 'Trả lại hàng cho nhà cung cấp', 'TLN-'],
        ['phieu_nhap_kho', 'Phiếu nhập kho', 'PNK-'], ['phieu_xuat_kho_khac', 'Phiếu xuất kho khác', 'PXC-'],
        ['phieu_chuyen_kho', 'Phiếu chuyển kho', 'PCK-'], ['phieu_kiem_ke', 'Phiếu kiểm kê', 'PKK-'],
        ['phieu_thu', 'Phiếu thu', 'PT-'], ['phieu_chi', 'Phiếu chi', 'PC-'],
        ['dieu_chinh_cong_no', 'Điều chỉnh công nợ', 'DCN-'], ['co_hoi_ban_hang', 'Cơ hội bán hàng', 'CH-'], ['dinh_muc', 'Định mức sản xuất', 'DM-', 4], ['lenh_san_xuat', 'Lệnh sản xuất', 'LSX-'], ['nhan_vien', 'Mã nhân viên', 'NV', 4], ['bang_luong', 'Bảng lương', 'BL-'], ['nop_thue', 'Nộp thuế', 'NT-'], ['hoa_don_gtgt', 'Hóa đơn GTGT', 'HDG-'], ['chi_phi_bo_sung', 'Chi phí bổ sung', 'CPB-'], ['bang_gia', 'Bảng giá', 'BG-'],
        ['khach_hang', 'Mã khách hàng', 'KH', 4], ['nha_cung_cap', 'Mã nhà cung cấp', 'NCC', 4], ['mat_hang', 'Mã mặt hàng', 'SP', 4],
    ];

    private const MAU = [
        'don_vi_tinh' => [['cai', 'Cái'], ['hop', 'Hộp'], ['thung', 'Thùng'], ['kg', 'Ki-lô-gam'], ['met', 'Mét'], ['bo', 'Bộ']],
        'tien_te' => [['USD', 'Đô la Mỹ', '$'], ['EUR', 'Euro', '€'], ['JPY', 'Yên Nhật', '¥']],
        'dieu_khoan_thanh_toan' => [['tra_ngay', 'Trả ngay', 0], ['15_ngay', 'Trả sau 15 ngày', 15], ['30_ngay', 'Trả sau 30 ngày', 30], ['45_ngay', 'Trả sau 45 ngày', 45]],
        'thue_suat' => [['kct', 'Không chịu thuế', 0, 0], ['0', '0%', 0, 1], ['5', '5%', 5, 1], ['8', '8%', 8, 1], ['10', '10%', 10, 1]],
        'nhom_doi_tac' => [['khach_le', 'Khách lẻ'], ['dai_ly', 'Đại lý'], ['nha_cung_cap', 'Nhà cung cấp']],
        'phan_khuc' => [['vip', 'Khách quan trọng'], ['thuong', 'Khách thường']],
        'nguon_khach_hang' => [['gioi_thieu', 'Được giới thiệu'], ['website', 'Trang web'], ['tiep_thi', 'Tiếp thị trực tiếp']],
        'ly_do_tra_hang' => [['loi_hang', 'Hàng lỗi'], ['sai_quy_cach', 'Giao sai quy cách'], ['khach_doi_y', 'Khách đổi ý']],
        'loai_su_kien' => [['goi_dien', 'Gọi điện'], ['gap_mat', 'Gặp mặt'], ['gui_bao_gia', 'Gửi báo giá']],
    ];

    /**
     * @param array{ma_cong_ty:string,ten:string,ma_so_thue?:?string,dia_chi?:?string,dien_thoai?:?string,email?:?string,goi_id?:?int,ngay_het_han?:?string,trang_thai?:string,ghi_chu?:?string} $ct
     * @param array{ten_dang_nhap:string,mat_khau:string,ho_ten:string,email?:?string} $qt
     * @return int id công ty
     */
    public static function tao(array $ct, array $qt, bool $phai_doi_mat_khau = true): int
    {
        return CoSoDuLieu::giao_dich(static function () use ($ct, $qt, $phai_doi_mat_khau): int {
            $id = CoSoDuLieu::chen(
                'INSERT INTO cong_ty (ma_cong_ty, ten, ma_so_thue, dia_chi, dien_thoai, email, goi_id, ngay_het_han, trang_thai, ghi_chu)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $ct['ma_cong_ty'], $ct['ten'], $ct['ma_so_thue'] ?? null, $ct['dia_chi'] ?? null, $ct['dien_thoai'] ?? null,
                    $ct['email'] ?? null, $ct['goi_id'] ?? null, $ct['ngay_het_han'] ?? null, $ct['trang_thai'] ?? 'hoat_dong', $ct['ghi_chu'] ?? null,
                ]
            );
            self::khoi_tao($id, $qt, $phai_doi_mat_khau);
            return $id;
        });
    }

    private static function khoi_tao(int $ct, array $qt, bool $phai_doi): void
    {
        // Chi nhánh chính
        $cn = CoSoDuLieu::chen(
            "INSERT INTO chi_nhanh (cong_ty_id, ma, ten, la_chinh, la_mac_dinh, la_he_thong, thu_tu) VALUES (?, 'chinh', 'Chi nhánh chính', 1, 1, 1, 1)",
            [$ct]
        );

        // Quyền (bảo đảm đã đồng bộ), vai trò mẫu và quyền của từng vai trò
        $id_quyen = [];
        foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ma FROM quyen') as $q) {
            $id_quyen[$q['ma']] = (int) $q['id'];
        }
        $quyen_xem_dm = array_filter(array_keys($id_quyen), static fn(string $m): bool => str_starts_with($m, 'danh_muc_chung.') && str_ends_with($m, '.xem'));
        $vai_tro_quan_tri = 0;
        foreach (require GOC . '/ung_dung/cau_hinh/vai_tro_mau.php' as $ma => $vt) {
            $vt_id = CoSoDuLieu::chen(
                'INSERT INTO vai_tro (cong_ty_id, ma, ten, mo_ta, pham_vi_du_lieu, la_quan_tri) VALUES (?, ?, ?, ?, ?, ?)',
                [$ct, $ma, $vt['ten'], $vt['mo_ta'], $vt['pham_vi'], $vt['la_quan_tri']]
            );
            if ($vt['la_quan_tri']) {
                $vai_tro_quan_tri = $vt_id;
                continue;
            }
            $ma_quyen = $quyen_xem_dm;
            foreach ($vt['quyen'] as $phan_he => $dac_ta) {
                array_push($ma_quyen, ...DongBoQuyen::mo_rong($phan_he, $dac_ta));
            }
            foreach (array_unique($ma_quyen) as $m) {
                if (isset($id_quyen[$m])) {
                    CoSoDuLieu::thuc_thi('INSERT IGNORE INTO vai_tro_quyen (vai_tro_id, quyen_id) VALUES (?, ?)', [$vt_id, $id_quyen[$m]]);
                }
            }
        }

        // Quản trị đầu tiên
        $nd = CoSoDuLieu::chen(
            'INSERT INTO nguoi_dung (cong_ty_id, ten_dang_nhap, mat_khau_bam, ho_ten, email, vai_tro_id, phai_doi_mat_khau, la_nguoi_tao_cong_ty)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)',
            [$ct, $qt['ten_dang_nhap'], password_hash($qt['mat_khau'], PASSWORD_DEFAULT), $qt['ho_ten'], $qt['email'] ?? null, $vai_tro_quan_tri, (int) $phai_doi]
        );
        CoSoDuLieu::thuc_thi('INSERT INTO nguoi_dung_chi_nhanh (nguoi_dung_id, chi_nhanh_id, la_mac_dinh) VALUES (?, ?, 1)', [$nd, $cn]);

        // Dãy số chứng từ, cài đặt, danh mục mẫu
        foreach (self::DAY_SO as $d) {
            [$loai, $ten, $tien_to] = $d;
            CoSoDuLieu::thuc_thi(
                'INSERT INTO day_so_chung_tu (cong_ty_id, loai_chung_tu, ten, tien_to, do_dai_so, dat_lai_theo_nam) VALUES (?, ?, ?, ?, ?, 0)',
                [$ct, $loai, $ten, $tien_to, $d[3] ?? 6]
            );
        }
        foreach (CaiDatCongTy::MAC_DINH as $khoa => $gia_tri) {
            CaiDatCongTy::dat($khoa, $gia_tri, $ct);
        }
        self::nap_danh_muc_mau($ct);
    }

    private static function nap_danh_muc_mau(int $ct): void
    {
        $them = static function (string $bang, array $cot, array $dong) use ($ct): void {
            foreach ($dong as $i => $d) {
                $cot_sql = array_merge(['cong_ty_id', 'thu_tu', 'la_he_thong'], $cot);
                CoSoDuLieu::thuc_thi(
                    'INSERT INTO `' . $bang . '` (`' . implode('`,`', $cot_sql) . '`) VALUES (' . implode(',', array_fill(0, count($cot_sql), '?')) . ')',
                    array_merge([$ct, $i + 1, 0], $d)
                );
            }
        };
        foreach (self::MAU as $bang => $dong) {
            $cot = match ($bang) {
                'dieu_khoan_thanh_toan' => ['ma', 'ten', 'so_ngay'],
                'thue_suat' => ['ma', 'ten', 'ty_le', 'chiu_thue'],
                'tien_te' => ['ma', 'ten', 'ky_hieu'],
                default => ['ma', 'ten'],
            };
            $them($bang, $cot, $dong);
        }
        CoSoDuLieu::thuc_thi(
            "INSERT INTO kho (cong_ty_id, chi_nhanh_id, ma, ten, thu_tu, la_mac_dinh, la_he_thong)
             SELECT ?, id, 'chinh', 'Kho chính', 1, 1, 1 FROM chi_nhanh WHERE cong_ty_id = ? AND la_chinh = 1 LIMIT 1",
            [$ct, $ct]
        );
        CoSoDuLieu::thuc_thi(
            "INSERT INTO tai_khoan_quy (cong_ty_id, ma, ten, loai, thu_tu, la_mac_dinh, la_he_thong) VALUES (?, 'tien_mat', 'Tiền mặt', 'tien_mat', 1, 1, 1)", [$ct]
        );
        $them('ly_do_thu_chi', ['ma', 'ten', 'loai', 'nhom'], [
            ['thu_tien_hang', 'Thu tiền hàng của khách', 'thu', 'thu_tien_hang'], ['thu_khac', 'Thu khác', 'thu', 'khac'],
            ['tra_tien_hang', 'Trả tiền cho nhà cung cấp', 'chi', 'tra_tien_hang'], ['nop_thue', 'Nộp thuế', 'chi', 'nop_thue'],
            ['tra_luong', 'Trả lương', 'chi', 'tra_luong'], ['chi_khac', 'Chi khác', 'chi', 'khac'],
        ]);
        $them('ly_do_kho', ['ma', 'ten', 'loai'], [
            ['nhap_khac', 'Nhập khác', 'nhap'], ['xuat_huy', 'Xuất hủy', 'xuat'], ['xuat_dung_noi_bo', 'Xuất dùng nội bộ', 'xuat'],
        ]);
        $them('giai_doan_co_hoi', ['ma', 'ten', 'xac_suat', 'ket_qua'], [
            ['moi', 'Mới tiếp cận', 10, 'dang_xu_ly'], ['bao_gia', 'Đã gửi báo giá', 50, 'dang_xu_ly'],
            ['thang', 'Thắng', 100, 'thang'], ['thua', 'Thua', 0, 'thua'],
        ]);
        $them('nhan_danh_dau', ['ma', 'ten', 'mau'], [['quan_trong', 'Quan trọng', '#7A1C2E'], ['theo_doi', 'Cần theo dõi', '#2F7D4A']]);
    }
}
