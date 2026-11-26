<?php
declare(strict_types=1);

/** Bảng định tuyến: địa chỉ => Controller@hàm, kèm quyền cần có. */
return static function (Router $r): void {
    // Cài đặt lần đầu
    $r->get('/cai-dat', 'CaiDatController@form', ['xac_thuc' => 'khach']);
    $r->post('/cai-dat', 'CaiDatController@form', ['xac_thuc' => 'khach']);

    // Đăng nhập, đăng ký, tài khoản
    $r->get('/dang-nhap', 'DangNhapController@dang_nhap', ['xac_thuc' => 'khach']);
    $r->post('/dang-nhap', 'DangNhapController@dang_nhap', ['xac_thuc' => 'khach']);
    $r->get('/dang-ky', 'DangNhapController@dang_ky', ['xac_thuc' => 'khach']);
    $r->post('/dang-ky', 'DangNhapController@dang_ky', ['xac_thuc' => 'khach']);
    $r->post('/dang-xuat', 'DangNhapController@dang_xuat');
    $r->get('/tai-khoan/doi-mat-khau', 'DangNhapController@doi_mat_khau');
    $r->post('/tai-khoan/doi-mat-khau', 'DangNhapController@doi_mat_khau');

    // Trang chủ
    $r->get('/', 'BangDieuKhienController@index');
    $r->get('/bang-dieu-khien', 'BangDieuKhienController@index');
    $r->get('/sap-ra-mat/{khoa}', 'TrangController@sap_ra_mat');

    // Thanh biểu tượng bên phải
    $r->get('/thanh-phai/tim', 'ThanhPhaiController@tim');
    $r->get('/thanh-phai/lich-su', 'ThanhPhaiController@lich_su');
    $r->get('/thanh-phai/yeu-thich', 'ThanhPhaiController@yeu_thich');
    $r->post('/thanh-phai/yeu-thich', 'ThanhPhaiController@chuyen_yeu_thich');
    $r->get('/thanh-phai/thong-bao', 'ThanhPhaiController@thong_bao');
    $r->post('/thanh-phai/doc-het', 'ThanhPhaiController@doc_het');

    // khach-hang
    $r->get('/khach-hang', 'DoiTacController@ds', ['quyen' => 'khach_hang.xem', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->get('/khach-hang/tim-goi-y', 'DoiTacController@tim_goi_y', ['quyen' => 'khach_hang.xem', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->get('/khach-hang/tao-moi', 'DoiTacController@tao_moi', ['quyen' => 'khach_hang.tao', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->post('/khach-hang/tao-moi', 'DoiTacController@tao_moi', ['quyen' => 'khach_hang.tao', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->get('/khach-hang/{id}/sua', 'DoiTacController@sua', ['quyen' => 'khach_hang.sua', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->post('/khach-hang/{id}/sua', 'DoiTacController@sua', ['quyen' => 'khach_hang.sua', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->post('/khach-hang/{id}/ngung', 'DoiTacController@chuyen_ngung', ['quyen' => 'khach_hang.sua', 'co_dinh' => ['loai' => 'khach_hang']]);
    $r->post('/khach-hang/{id}/xoa', 'DoiTacController@xoa', ['quyen' => 'khach_hang.xoa', 'co_dinh' => ['loai' => 'khach_hang']]);
    // nha-cung-cap
    $r->get('/nha-cung-cap', 'DoiTacController@ds', ['quyen' => 'nha_cung_cap.xem', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->get('/nha-cung-cap/tim-goi-y', 'DoiTacController@tim_goi_y', ['quyen' => 'nha_cung_cap.xem', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->get('/nha-cung-cap/tao-moi', 'DoiTacController@tao_moi', ['quyen' => 'nha_cung_cap.tao', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->post('/nha-cung-cap/tao-moi', 'DoiTacController@tao_moi', ['quyen' => 'nha_cung_cap.tao', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->get('/nha-cung-cap/{id}/sua', 'DoiTacController@sua', ['quyen' => 'nha_cung_cap.sua', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->post('/nha-cung-cap/{id}/sua', 'DoiTacController@sua', ['quyen' => 'nha_cung_cap.sua', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->post('/nha-cung-cap/{id}/ngung', 'DoiTacController@chuyen_ngung', ['quyen' => 'nha_cung_cap.sua', 'co_dinh' => ['loai' => 'nha_cung_cap']]);
    $r->post('/nha-cung-cap/{id}/xoa', 'DoiTacController@xoa', ['quyen' => 'nha_cung_cap.xoa', 'co_dinh' => ['loai' => 'nha_cung_cap']]);

    // mặt hàng
    $r->get('/mat-hang', 'MatHangController@ds', ['quyen' => 'mat_hang.xem']);
    $r->get('/mat-hang/tim-goi-y', 'MatHangController@tim_goi_y', ['quyen' => 'mat_hang.xem']);
    $r->get('/mat-hang/tao-moi', 'MatHangController@tao_moi', ['quyen' => 'mat_hang.tao']);
    $r->post('/mat-hang/tao-moi', 'MatHangController@tao_moi', ['quyen' => 'mat_hang.tao']);
    $r->get('/mat-hang/{id}/sua', 'MatHangController@sua', ['quyen' => 'mat_hang.sua']);
    $r->post('/mat-hang/{id}/sua', 'MatHangController@sua', ['quyen' => 'mat_hang.sua']);
    $r->post('/mat-hang/{id}/ngung', 'MatHangController@chuyen_ngung', ['quyen' => 'mat_hang.sua']);
    $r->post('/mat-hang/{id}/xoa', 'MatHangController@xoa', ['quyen' => 'mat_hang.xoa']);

    // Đơn hàng của khách
    $r->get('/don-hang-khach', 'DonHangKhachController@ds', ['quyen' => 'don_hang_khach.xem']);
    $r->get('/don-hang-khach/tao-moi', 'DonHangKhachController@tao_moi', ['quyen' => 'don_hang_khach.tao']);
    $r->post('/don-hang-khach/tao-moi', 'DonHangKhachController@tao_moi', ['quyen' => 'don_hang_khach.tao']);
    $r->get('/don-hang-khach/{id}', 'DonHangKhachController@xem', ['quyen' => 'don_hang_khach.xem']);
    $r->get('/don-hang-khach/{id}/sua', 'DonHangKhachController@sua', ['quyen' => 'don_hang_khach.sua']);
    $r->post('/don-hang-khach/{id}/sua', 'DonHangKhachController@sua', ['quyen' => 'don_hang_khach.sua']);
    $r->post('/don-hang-khach/{id}/xac-nhan', 'DonHangKhachController@xac_nhan', ['quyen' => 'don_hang_khach.sua']);
    $r->post('/don-hang-khach/{id}/huy', 'DonHangKhachController@huy', ['quyen' => 'don_hang_khach.sua']);
    $r->post('/don-hang-khach/{id}/san-xuat-xong', 'DonHangKhachController@san_xuat_xong', ['quyen' => 'don_hang_khach.danh_dau_san_xuat']);
    $r->post('/don-hang-khach/{id}/ghi-so', 'DonHangKhachController@ghi_so', ['quyen' => 'don_hang_khach.ghi_so']);
    $r->post('/don-hang-khach/{id}/bo-ghi-so', 'DonHangKhachController@bo_ghi_so', ['quyen' => 'don_hang_khach.ghi_so']);
    $r->post('/don-hang-khach/{id}/xoa', 'DonHangKhachController@xoa', ['quyen' => 'don_hang_khach.xoa']);
    $r->post('/don-hang-khach/{id}/sao-chep', 'DonHangKhachController@sao_chep', ['quyen' => 'don_hang_khach.tao']);

    // don-dat-ncc
    $r->get('/don-dat-ncc', 'DonDatNccController@ds', ['quyen' => 'don_dat_ncc.xem']);
    $r->get('/don-dat-ncc/tao-moi', 'DonDatNccController@tao_moi', ['quyen' => 'don_dat_ncc.tao']);
    $r->post('/don-dat-ncc/tao-moi', 'DonDatNccController@tao_moi', ['quyen' => 'don_dat_ncc.tao']);
    $r->get('/don-dat-ncc/{id}', 'DonDatNccController@xem', ['quyen' => 'don_dat_ncc.xem']);
    $r->get('/don-dat-ncc/{id}/sua', 'DonDatNccController@sua', ['quyen' => 'don_dat_ncc.sua']);
    $r->post('/don-dat-ncc/{id}/sua', 'DonDatNccController@sua', ['quyen' => 'don_dat_ncc.sua']);
    $r->post('/don-dat-ncc/{id}/xac-nhan', 'DonDatNccController@xac_nhan', ['quyen' => 'don_dat_ncc.sua']);
    $r->post('/don-dat-ncc/{id}/huy', 'DonDatNccController@huy', ['quyen' => 'don_dat_ncc.sua']);
    $r->post('/don-dat-ncc/{id}/ghi-so', 'DonDatNccController@ghi_so', ['quyen' => 'don_dat_ncc.ghi_so']);
    $r->post('/don-dat-ncc/{id}/bo-ghi-so', 'DonDatNccController@bo_ghi_so', ['quyen' => 'don_dat_ncc.ghi_so']);
    $r->post('/don-dat-ncc/{id}/xoa', 'DonDatNccController@xoa', ['quyen' => 'don_dat_ncc.xoa']);
    $r->post('/don-dat-ncc/{id}/sao-chep', 'DonDatNccController@sao_chep', ['quyen' => 'don_dat_ncc.tao']);

    // hoa-don-nhan-hang
    $r->get('/hoa-don-nhan-hang', 'HoaDonNhanHangController@ds', ['quyen' => 'hoa_don_nhan_hang.xem']);
    $r->get('/hoa-don-nhan-hang/tao-moi', 'HoaDonNhanHangController@tao_moi', ['quyen' => 'hoa_don_nhan_hang.tao']);
    $r->post('/hoa-don-nhan-hang/tao-moi', 'HoaDonNhanHangController@tao_moi', ['quyen' => 'hoa_don_nhan_hang.tao']);
    $r->get('/hoa-don-nhan-hang/{id}', 'HoaDonNhanHangController@xem', ['quyen' => 'hoa_don_nhan_hang.xem']);
    $r->get('/hoa-don-nhan-hang/{id}/sua', 'HoaDonNhanHangController@sua', ['quyen' => 'hoa_don_nhan_hang.sua']);
    $r->post('/hoa-don-nhan-hang/{id}/sua', 'HoaDonNhanHangController@sua', ['quyen' => 'hoa_don_nhan_hang.sua']);
    $r->post('/hoa-don-nhan-hang/{id}/ghi-so', 'HoaDonNhanHangController@ghi_so', ['quyen' => 'hoa_don_nhan_hang.ghi_so']);
    $r->post('/hoa-don-nhan-hang/{id}/bo-ghi-so', 'HoaDonNhanHangController@bo_ghi_so', ['quyen' => 'hoa_don_nhan_hang.ghi_so']);
    $r->post('/hoa-don-nhan-hang/{id}/xoa', 'HoaDonNhanHangController@xoa', ['quyen' => 'hoa_don_nhan_hang.xoa']);
    $r->get('/cong-no-nha-cung-cap', 'CongNoNccController@ds', ['quyen' => 'phieu_thu_chi.xem']);
    $r->get('/cong-no-nha-cung-cap/{id}', 'CongNoNccController@chi_tiet', ['quyen' => 'phieu_thu_chi.xem']);

    // tra-lai-hang-khach
    $r->get('/tra-lai-hang-khach', 'TraLaiHangKhachController@ds', ['quyen' => 'tra_lai_hang_khach.xem']);
    $r->get('/tra-lai-hang-khach/tao-moi', 'TraLaiHangKhachController@tao_moi', ['quyen' => 'tra_lai_hang_khach.tao']);
    $r->post('/tra-lai-hang-khach/tao-moi', 'TraLaiHangKhachController@tao_moi', ['quyen' => 'tra_lai_hang_khach.tao']);
    $r->get('/tra-lai-hang-khach/{id}', 'TraLaiHangKhachController@xem', ['quyen' => 'tra_lai_hang_khach.xem']);
    $r->get('/tra-lai-hang-khach/{id}/sua', 'TraLaiHangKhachController@sua', ['quyen' => 'tra_lai_hang_khach.sua']);
    $r->post('/tra-lai-hang-khach/{id}/sua', 'TraLaiHangKhachController@sua', ['quyen' => 'tra_lai_hang_khach.sua']);
    $r->post('/tra-lai-hang-khach/{id}/ghi-so', 'TraLaiHangKhachController@ghi_so', ['quyen' => 'tra_lai_hang_khach.ghi_so']);
    $r->post('/tra-lai-hang-khach/{id}/bo-ghi-so', 'TraLaiHangKhachController@bo_ghi_so', ['quyen' => 'tra_lai_hang_khach.ghi_so']);
    $r->post('/tra-lai-hang-khach/{id}/xoa', 'TraLaiHangKhachController@xoa', ['quyen' => 'tra_lai_hang_khach.xoa']);

    // dieu-chinh-cong-no
    $r->get('/dieu-chinh-cong-no', 'DieuChinhCongNoController@ds', ['quyen' => 'dieu_chinh_cong_no.xem']);
    $r->get('/dieu-chinh-cong-no/tao-moi', 'DieuChinhCongNoController@tao_moi', ['quyen' => 'dieu_chinh_cong_no.tao']);
    $r->post('/dieu-chinh-cong-no/tao-moi', 'DieuChinhCongNoController@tao_moi', ['quyen' => 'dieu_chinh_cong_no.tao']);
    $r->get('/dieu-chinh-cong-no/{id}', 'DieuChinhCongNoController@xem', ['quyen' => 'dieu_chinh_cong_no.xem']);
    $r->get('/dieu-chinh-cong-no/{id}/sua', 'DieuChinhCongNoController@sua', ['quyen' => 'dieu_chinh_cong_no.sua']);
    $r->post('/dieu-chinh-cong-no/{id}/sua', 'DieuChinhCongNoController@sua', ['quyen' => 'dieu_chinh_cong_no.sua']);
    $r->post('/dieu-chinh-cong-no/{id}/ghi-so', 'DieuChinhCongNoController@ghi_so', ['quyen' => 'dieu_chinh_cong_no.ghi_so']);
    $r->post('/dieu-chinh-cong-no/{id}/bo-ghi-so', 'DieuChinhCongNoController@bo_ghi_so', ['quyen' => 'dieu_chinh_cong_no.ghi_so']);
    $r->post('/dieu-chinh-cong-no/{id}/xoa', 'DieuChinhCongNoController@xoa', ['quyen' => 'dieu_chinh_cong_no.xoa']);
    $r->get('/co-hoi-ban-hang', 'CoHoiBanHangController@ds', ['quyen' => 'crm.xem']);
    $r->get('/co-hoi-ban-hang/tao-moi', 'CoHoiBanHangController@tao_moi', ['quyen' => 'crm.tao']);
    $r->post('/co-hoi-ban-hang/tao-moi', 'CoHoiBanHangController@tao_moi', ['quyen' => 'crm.tao']);
    $r->get('/co-hoi-ban-hang/{id}', 'CoHoiBanHangController@xem', ['quyen' => 'crm.xem']);
    $r->get('/co-hoi-ban-hang/{id}/sua', 'CoHoiBanHangController@sua', ['quyen' => 'crm.sua']);
    $r->post('/co-hoi-ban-hang/{id}/sua', 'CoHoiBanHangController@sua', ['quyen' => 'crm.sua']);
    $r->post('/co-hoi-ban-hang/{id}/giai-doan', 'CoHoiBanHangController@giai_doan', ['quyen' => 'crm.sua']);
    $r->post('/co-hoi-ban-hang/{id}/xoa', 'CoHoiBanHangController@xoa', ['quyen' => 'crm.xoa']);
    $r->get('/su-kien-crm', 'SuKienCrmController@ds', ['quyen' => 'crm.xem']);
    $r->get('/su-kien-crm/tao-moi', 'SuKienCrmController@tao_moi', ['quyen' => 'crm.tao']);
    $r->post('/su-kien-crm/tao-moi', 'SuKienCrmController@tao_moi', ['quyen' => 'crm.tao']);
    $r->get('/su-kien-crm/{id}/sua', 'SuKienCrmController@sua', ['quyen' => 'crm.sua']);
    $r->post('/su-kien-crm/{id}/sua', 'SuKienCrmController@sua', ['quyen' => 'crm.sua']);
    $r->post('/su-kien-crm/{id}/hoan-thanh', 'SuKienCrmController@hoan_thanh', ['quyen' => 'crm.sua']);
    $r->post('/su-kien-crm/{id}/xoa', 'SuKienCrmController@xoa', ['quyen' => 'crm.xoa']);
    $r->get('/dinh-muc', 'DinhMucController@ds', ['quyen' => 'san_xuat.xem']);
    $r->get('/dinh-muc/tao-moi', 'DinhMucController@tao_moi', ['quyen' => 'san_xuat.tao']);
    $r->post('/dinh-muc/tao-moi', 'DinhMucController@tao_moi', ['quyen' => 'san_xuat.tao']);
    $r->get('/dinh-muc/{id}', 'DinhMucController@xem', ['quyen' => 'san_xuat.xem']);
    $r->get('/dinh-muc/{id}/sua', 'DinhMucController@sua', ['quyen' => 'san_xuat.sua']);
    $r->post('/dinh-muc/{id}/sua', 'DinhMucController@sua', ['quyen' => 'san_xuat.sua']);
    $r->post('/dinh-muc/{id}/xoa', 'DinhMucController@xoa', ['quyen' => 'san_xuat.xoa']);
    $r->get('/lenh-san-xuat', 'LenhSanXuatController@ds', ['quyen' => 'san_xuat.xem']);
    $r->get('/lenh-san-xuat/tao-moi', 'LenhSanXuatController@tao_moi', ['quyen' => 'san_xuat.tao']);
    $r->post('/lenh-san-xuat/tao-moi', 'LenhSanXuatController@tao_moi', ['quyen' => 'san_xuat.tao']);
    $r->get('/lenh-san-xuat/{id}', 'LenhSanXuatController@xem', ['quyen' => 'san_xuat.xem']);
    $r->get('/lenh-san-xuat/{id}/sua', 'LenhSanXuatController@sua', ['quyen' => 'san_xuat.sua']);
    $r->post('/lenh-san-xuat/{id}/sua', 'LenhSanXuatController@sua', ['quyen' => 'san_xuat.sua']);
    $r->post('/lenh-san-xuat/{id}/ghi-so', 'LenhSanXuatController@ghi_so', ['quyen' => 'san_xuat.ghi_so']);
    $r->post('/lenh-san-xuat/{id}/bo-ghi-so', 'LenhSanXuatController@bo_ghi_so', ['quyen' => 'san_xuat.ghi_so']);
    $r->post('/lenh-san-xuat/{id}/xoa', 'LenhSanXuatController@xoa', ['quyen' => 'san_xuat.xoa']);
    $r->get('/nhan-vien', 'NhanVienController@ds', ['quyen' => 'tien_luong.xem']);
    $r->get('/nhan-vien/tao-moi', 'NhanVienController@tao_moi', ['quyen' => 'tien_luong.tao']);
    $r->post('/nhan-vien/tao-moi', 'NhanVienController@tao_moi', ['quyen' => 'tien_luong.tao']);
    $r->get('/nhan-vien/{id}/sua', 'NhanVienController@sua', ['quyen' => 'tien_luong.sua']);
    $r->post('/nhan-vien/{id}/sua', 'NhanVienController@sua', ['quyen' => 'tien_luong.sua']);
    $r->post('/nhan-vien/{id}/xoa', 'NhanVienController@xoa', ['quyen' => 'tien_luong.xoa']);
    $r->get('/thong-so-luong', 'ThongSoLuongController@sua', ['quyen' => 'tien_luong.xem']);
    $r->post('/thong-so-luong', 'ThongSoLuongController@sua', ['quyen' => 'tien_luong.sua']);
    $r->get('/cham-cong', 'ChamCongController@ds', ['quyen' => 'tien_luong.xem']);
    $r->post('/cham-cong/luu', 'ChamCongController@luu', ['quyen' => 'tien_luong.sua']);
    $r->get('/bao-cao/tong-hop-cham-cong', 'BaoCaoController@chay', ['quyen' => 'tien_luong.xem', 'co_dinh' => ['bao_cao' => 'tong-hop-cham-cong']]);
    $r->get('/bang-luong/{id}/phieu-luong/{dong}', 'BangLuongController@phieu_luong', ['quyen' => 'tien_luong.xem']);
    $r->get('/bang-luong', 'BangLuongController@ds', ['quyen' => 'tien_luong.xem']);
    $r->get('/bang-luong/tao-moi', 'BangLuongController@tao_moi', ['quyen' => 'tien_luong.tao']);
    $r->post('/bang-luong/tao-moi', 'BangLuongController@tao_moi', ['quyen' => 'tien_luong.tao']);
    $r->get('/bang-luong/{id}', 'BangLuongController@xem', ['quyen' => 'tien_luong.xem']);
    $r->get('/bang-luong/{id}/sua', 'BangLuongController@sua', ['quyen' => 'tien_luong.sua']);
    $r->post('/bang-luong/{id}/sua', 'BangLuongController@sua', ['quyen' => 'tien_luong.sua']);
    $r->post('/bang-luong/{id}/ghi-so', 'BangLuongController@ghi_so', ['quyen' => 'tien_luong.ghi_so']);
    $r->post('/bang-luong/{id}/bo-ghi-so', 'BangLuongController@bo_ghi_so', ['quyen' => 'tien_luong.ghi_so']);
    $r->post('/bang-luong/{id}/phieu-chi', 'BangLuongController@tao_phieu_chi', ['quyen' => 'tien_luong.tao']);
    $r->post('/bang-luong/{id}/xoa', 'BangLuongController@xoa', ['quyen' => 'tien_luong.xoa']);
    $r->get('/to-khai-thue', 'ToKhaiThueController@xem', ['quyen' => 'nop_thue.xem']);
    $r->get('/nop-thue', 'NopThueController@ds', ['quyen' => 'nop_thue.xem']);
    $r->get('/nop-thue/goi-y', 'NopThueController@goi_y', ['quyen' => 'nop_thue.tao']);
    $r->get('/nop-thue/tao-moi', 'NopThueController@tao_moi', ['quyen' => 'nop_thue.tao']);
    $r->post('/nop-thue/tao-moi', 'NopThueController@tao_moi', ['quyen' => 'nop_thue.tao']);
    $r->post('/nop-thue/{id}/xoa', 'NopThueController@xoa', ['quyen' => 'nop_thue.xoa']);
    $r->get('/bang-gia-ban', 'BangGiaController@ds', ['quyen' => 'bang_gia_ban.xem', 'co_dinh' => ['loai' => 'ban']]);
    $r->get('/bang-gia-ban/tao-moi', 'BangGiaController@tao_moi', ['quyen' => 'bang_gia_ban.tao', 'co_dinh' => ['loai' => 'ban']]);
    $r->post('/bang-gia-ban/tao-moi', 'BangGiaController@tao_moi', ['quyen' => 'bang_gia_ban.tao', 'co_dinh' => ['loai' => 'ban']]);
    $r->get('/bang-gia-ban/{id}/sua', 'BangGiaController@sua', ['quyen' => 'bang_gia_ban.sua', 'co_dinh' => ['loai' => 'ban']]);
    $r->post('/bang-gia-ban/{id}/sua', 'BangGiaController@sua', ['quyen' => 'bang_gia_ban.sua', 'co_dinh' => ['loai' => 'ban']]);
    $r->post('/bang-gia-ban/{id}/xoa', 'BangGiaController@xoa', ['quyen' => 'bang_gia_ban.xoa', 'co_dinh' => ['loai' => 'ban']]);
    $r->get('/bang-gia-mua', 'BangGiaController@ds', ['quyen' => 'bang_gia_mua.xem', 'co_dinh' => ['loai' => 'mua']]);
    $r->get('/bang-gia-mua/tao-moi', 'BangGiaController@tao_moi', ['quyen' => 'bang_gia_mua.tao', 'co_dinh' => ['loai' => 'mua']]);
    $r->post('/bang-gia-mua/tao-moi', 'BangGiaController@tao_moi', ['quyen' => 'bang_gia_mua.tao', 'co_dinh' => ['loai' => 'mua']]);
    $r->get('/bang-gia-mua/{id}/sua', 'BangGiaController@sua', ['quyen' => 'bang_gia_mua.sua', 'co_dinh' => ['loai' => 'mua']]);
    $r->post('/bang-gia-mua/{id}/sua', 'BangGiaController@sua', ['quyen' => 'bang_gia_mua.sua', 'co_dinh' => ['loai' => 'mua']]);
    $r->post('/bang-gia-mua/{id}/xoa', 'BangGiaController@xoa', ['quyen' => 'bang_gia_mua.xoa', 'co_dinh' => ['loai' => 'mua']]);
    $r->get('/bang-gia/tra-gia', 'BangGiaController@tra_gia', ['quyen' => ['don_hang_khach.tao', 'don_hang_khach.sua', 'don_dat_ncc.tao', 'don_dat_ncc.sua'], 'co_dinh' => ['loai' => 'ban']]);
    $r->get('/hoa-don-gtgt', 'HoaDonGtgtController@ds', ['quyen' => 'hoa_don_gtgt.xem']);
    $r->get('/hoa-don-gtgt/tao-moi', 'HoaDonGtgtController@tao_moi', ['quyen' => 'hoa_don_gtgt.tao']);
    $r->post('/hoa-don-gtgt/tao-moi', 'HoaDonGtgtController@tao_moi', ['quyen' => 'hoa_don_gtgt.tao']);
    $r->get('/hoa-don-gtgt/{id}', 'HoaDonGtgtController@xem', ['quyen' => 'hoa_don_gtgt.xem']);
    $r->get('/hoa-don-gtgt/{id}/sua', 'HoaDonGtgtController@sua', ['quyen' => 'hoa_don_gtgt.sua']);
    $r->post('/hoa-don-gtgt/{id}/sua', 'HoaDonGtgtController@sua', ['quyen' => 'hoa_don_gtgt.sua']);
    $r->post('/hoa-don-gtgt/{id}/phat-hanh', 'HoaDonGtgtController@phat_hanh', ['quyen' => 'hoa_don_gtgt.ghi_so']);
    $r->post('/hoa-don-gtgt/{id}/huy', 'HoaDonGtgtController@huy', ['quyen' => 'hoa_don_gtgt.ghi_so']);
    $r->post('/hoa-don-gtgt/{id}/xoa', 'HoaDonGtgtController@xoa', ['quyen' => 'hoa_don_gtgt.xoa']);
    $r->get('/chi-phi-bo-sung', 'ChiPhiBoSungController@ds', ['quyen' => 'chi_phi_bo_sung.xem']);
    $r->get('/chi-phi-bo-sung/tao-moi', 'ChiPhiBoSungController@tao_moi', ['quyen' => 'chi_phi_bo_sung.tao']);
    $r->post('/chi-phi-bo-sung/tao-moi', 'ChiPhiBoSungController@tao_moi', ['quyen' => 'chi_phi_bo_sung.tao']);
    $r->get('/chi-phi-bo-sung/{id}', 'ChiPhiBoSungController@xem', ['quyen' => 'chi_phi_bo_sung.xem']);
    $r->get('/chi-phi-bo-sung/{id}/sua', 'ChiPhiBoSungController@sua', ['quyen' => 'chi_phi_bo_sung.sua']);
    $r->post('/chi-phi-bo-sung/{id}/sua', 'ChiPhiBoSungController@sua', ['quyen' => 'chi_phi_bo_sung.sua']);
    $r->post('/chi-phi-bo-sung/{id}/ghi-so', 'ChiPhiBoSungController@ghi_so', ['quyen' => 'chi_phi_bo_sung.ghi_so']);
    $r->post('/chi-phi-bo-sung/{id}/bo-ghi-so', 'ChiPhiBoSungController@bo_ghi_so', ['quyen' => 'chi_phi_bo_sung.ghi_so']);
    $r->post('/chi-phi-bo-sung/{id}/xoa', 'ChiPhiBoSungController@xoa', ['quyen' => 'chi_phi_bo_sung.xoa']);
    $r->get('/nhap-du-lieu', 'NhapDuLieuController@ds', ['quyen' => 'nhap_du_lieu.xem']);
    $r->get('/nhap-du-lieu/mau', 'NhapDuLieuController@mau', ['quyen' => 'nhap_du_lieu.xem']);
    $r->post('/nhap-du-lieu/kiem-tra', 'NhapDuLieuController@kiem_tra', ['quyen' => 'nhap_du_lieu.tao']);
    $r->post('/nhap-du-lieu/xac-nhan', 'NhapDuLieuController@xac_nhan', ['quyen' => 'nhap_du_lieu.tao']);
    $r->get('/ty-gia', 'TyGiaController@ds', ['quyen' => 'ty_gia.xem']);
    $r->get('/ty-gia/tra', 'TyGiaController@tra', ['quyen' => ['ty_gia.xem', 'don_hang_khach.tao', 'don_hang_khach.sua', 'don_dat_ncc.tao', 'don_dat_ncc.sua']]);
    $r->post('/ty-gia/tao-moi', 'TyGiaController@tao', ['quyen' => 'ty_gia.tao']);
    $r->post('/ty-gia/{id}/xoa', 'TyGiaController@xoa', ['quyen' => 'ty_gia.xoa']);
    $r->get('/ke-toan/tai-khoan', 'KeToanController@tai_khoan', ['quyen' => 'ke_toan.xem']);
    $r->post('/ke-toan/tai-khoan/tao-moi', 'KeToanController@tai_khoan_tao', ['quyen' => 'ke_toan.tao']);
    $r->post('/ke-toan/tai-khoan/{id}/doi', 'KeToanController@tai_khoan_doi', ['quyen' => 'ke_toan.sua']);
    $r->post('/ke-toan/tai-khoan/{id}/xoa', 'KeToanController@tai_khoan_xoa', ['quyen' => 'ke_toan.xoa']);
    $r->get('/ke-toan/ket-chuyen', 'KeToanController@ket_chuyen', ['quyen' => 'ke_toan.xem']);
    $r->post('/ke-toan/ket-chuyen', 'KeToanController@ket_chuyen', ['quyen' => 'ke_toan.tao']);
    $r->get('/ke-toan/but-toan', 'KeToanController@but_toan', ['quyen' => 'ke_toan.xem']);
    $r->get('/ke-toan/but-toan/tao-moi', 'KeToanController@but_toan_tao', ['quyen' => 'ke_toan.tao']);
    $r->post('/ke-toan/but-toan/tao-moi', 'KeToanController@but_toan_tao', ['quyen' => 'ke_toan.tao']);
    $r->post('/ke-toan/but-toan/{id}/xoa', 'KeToanController@but_toan_xoa', ['quyen' => 'ke_toan.xoa']);
    $r->get('/cong-viec', 'CongViecController@ds', ['quyen' => 'cong_viec.xem']);
    $r->get('/cong-viec-cua-toi', 'CongViecController@ds', ['quyen' => 'cong_viec.xem', 'co_dinh' => ['toi' => true]]);
    $r->get('/cong-viec/tao-moi', 'CongViecController@tao_moi', ['quyen' => 'cong_viec.tao']);
    $r->post('/cong-viec/tao-moi', 'CongViecController@tao_moi', ['quyen' => 'cong_viec.tao']);
    $r->get('/cong-viec/{id}', 'CongViecController@xem', ['quyen' => 'cong_viec.xem']);
    $r->get('/cong-viec/{id}/sua', 'CongViecController@sua', ['quyen' => 'cong_viec.sua']);
    $r->post('/cong-viec/{id}/sua', 'CongViecController@sua', ['quyen' => 'cong_viec.sua']);
    $r->post('/cong-viec/{id}/trang-thai', 'CongViecController@trang_thai', ['quyen' => 'cong_viec.sua']);
    $r->post('/cong-viec/{id}/xoa', 'CongViecController@xoa', ['quyen' => 'cong_viec.xoa']);
    $r->get('/crm/khach-hang-goi-y', 'DoiTacController@tim_goi_y', ['quyen' => ['crm.xem', 'cong_viec.xem'], 'co_dinh' => ['loai' => 'khach_hang']]);
    // tra-lai-hang-ncc
    $r->get('/tra-lai-hang-ncc', 'TraLaiHangNccController@ds', ['quyen' => 'tra_lai_hang_ncc.xem']);
    $r->get('/tra-lai-hang-ncc/tao-moi', 'TraLaiHangNccController@tao_moi', ['quyen' => 'tra_lai_hang_ncc.tao']);
    $r->post('/tra-lai-hang-ncc/tao-moi', 'TraLaiHangNccController@tao_moi', ['quyen' => 'tra_lai_hang_ncc.tao']);
    $r->get('/tra-lai-hang-ncc/{id}', 'TraLaiHangNccController@xem', ['quyen' => 'tra_lai_hang_ncc.xem']);
    $r->get('/tra-lai-hang-ncc/{id}/sua', 'TraLaiHangNccController@sua', ['quyen' => 'tra_lai_hang_ncc.sua']);
    $r->post('/tra-lai-hang-ncc/{id}/sua', 'TraLaiHangNccController@sua', ['quyen' => 'tra_lai_hang_ncc.sua']);
    $r->post('/tra-lai-hang-ncc/{id}/ghi-so', 'TraLaiHangNccController@ghi_so', ['quyen' => 'tra_lai_hang_ncc.ghi_so']);
    $r->post('/tra-lai-hang-ncc/{id}/bo-ghi-so', 'TraLaiHangNccController@bo_ghi_so', ['quyen' => 'tra_lai_hang_ncc.ghi_so']);
    $r->post('/tra-lai-hang-ncc/{id}/xoa', 'TraLaiHangNccController@xoa', ['quyen' => 'tra_lai_hang_ncc.xoa']);

    // phieu-xuat-kho
    $r->get('/phieu-xuat-kho', 'PhieuXuatKhoController@ds', ['quyen' => 'phieu_xuat_kho.xem']);
    $r->get('/phieu-xuat-kho/tao-moi', 'PhieuXuatKhoController@tao_moi', ['quyen' => 'phieu_xuat_kho.tao']);
    $r->post('/phieu-xuat-kho/tao-moi', 'PhieuXuatKhoController@tao_moi', ['quyen' => 'phieu_xuat_kho.tao']);
    $r->get('/phieu-xuat-kho/{id}', 'PhieuXuatKhoController@xem', ['quyen' => 'phieu_xuat_kho.xem']);
    $r->get('/phieu-xuat-kho/{id}/sua', 'PhieuXuatKhoController@sua', ['quyen' => 'phieu_xuat_kho.sua']);
    $r->post('/phieu-xuat-kho/{id}/sua', 'PhieuXuatKhoController@sua', ['quyen' => 'phieu_xuat_kho.sua']);
    $r->post('/phieu-xuat-kho/{id}/ghi-so', 'PhieuXuatKhoController@ghi_so', ['quyen' => 'phieu_xuat_kho.ghi_so']);
    $r->post('/phieu-xuat-kho/{id}/bo-ghi-so', 'PhieuXuatKhoController@bo_ghi_so', ['quyen' => 'phieu_xuat_kho.ghi_so']);
    $r->post('/phieu-xuat-kho/{id}/xoa', 'PhieuXuatKhoController@xoa', ['quyen' => 'phieu_xuat_kho.xoa']);
    // phieu-kho
    $r->get('/phieu-kho', 'PhieuKhoController@ds', ['quyen' => 'phieu_kho.xem']);
    $r->get('/phieu-kho/tao-moi', 'PhieuKhoController@tao_moi', ['quyen' => 'phieu_kho.tao']);
    $r->post('/phieu-kho/tao-moi', 'PhieuKhoController@tao_moi', ['quyen' => 'phieu_kho.tao']);
    $r->get('/phieu-kho/{id}', 'PhieuKhoController@xem', ['quyen' => 'phieu_kho.xem']);
    $r->get('/phieu-kho/{id}/sua', 'PhieuKhoController@sua', ['quyen' => 'phieu_kho.sua']);
    $r->post('/phieu-kho/{id}/sua', 'PhieuKhoController@sua', ['quyen' => 'phieu_kho.sua']);
    $r->post('/phieu-kho/{id}/ghi-so', 'PhieuKhoController@ghi_so', ['quyen' => 'phieu_kho.ghi_so']);
    $r->post('/phieu-kho/{id}/bo-ghi-so', 'PhieuKhoController@bo_ghi_so', ['quyen' => 'phieu_kho.ghi_so']);
    $r->post('/phieu-kho/{id}/xoa', 'PhieuKhoController@xoa', ['quyen' => 'phieu_kho.xoa']);
    // phieu-chuyen-kho
    $r->get('/phieu-chuyen-kho', 'PhieuChuyenKhoController@ds', ['quyen' => 'phieu_kho.xem']);
    $r->get('/phieu-chuyen-kho/tao-moi', 'PhieuChuyenKhoController@tao_moi', ['quyen' => 'phieu_kho.tao']);
    $r->post('/phieu-chuyen-kho/tao-moi', 'PhieuChuyenKhoController@tao_moi', ['quyen' => 'phieu_kho.tao']);
    $r->get('/phieu-chuyen-kho/{id}', 'PhieuChuyenKhoController@xem', ['quyen' => 'phieu_kho.xem']);
    $r->get('/phieu-chuyen-kho/{id}/sua', 'PhieuChuyenKhoController@sua', ['quyen' => 'phieu_kho.sua']);
    $r->post('/phieu-chuyen-kho/{id}/sua', 'PhieuChuyenKhoController@sua', ['quyen' => 'phieu_kho.sua']);
    $r->post('/phieu-chuyen-kho/{id}/ghi-so', 'PhieuChuyenKhoController@ghi_so', ['quyen' => 'phieu_kho.ghi_so']);
    $r->post('/phieu-chuyen-kho/{id}/bo-ghi-so', 'PhieuChuyenKhoController@bo_ghi_so', ['quyen' => 'phieu_kho.ghi_so']);
    $r->post('/phieu-chuyen-kho/{id}/xoa', 'PhieuChuyenKhoController@xoa', ['quyen' => 'phieu_kho.xoa']);
    // phieu-kiem-ke
    $r->get('/phieu-kiem-ke', 'PhieuKiemKeController@ds', ['quyen' => 'phieu_kho.xem']);
    $r->get('/phieu-kiem-ke/tao-moi', 'PhieuKiemKeController@tao_moi', ['quyen' => 'phieu_kho.tao']);
    $r->post('/phieu-kiem-ke/tao-moi', 'PhieuKiemKeController@tao_moi', ['quyen' => 'phieu_kho.tao']);
    $r->get('/phieu-kiem-ke/{id}', 'PhieuKiemKeController@xem', ['quyen' => 'phieu_kho.xem']);
    $r->get('/phieu-kiem-ke/{id}/sua', 'PhieuKiemKeController@sua', ['quyen' => 'phieu_kho.sua']);
    $r->post('/phieu-kiem-ke/{id}/sua', 'PhieuKiemKeController@sua', ['quyen' => 'phieu_kho.sua']);
    $r->post('/phieu-kiem-ke/{id}/ghi-so', 'PhieuKiemKeController@ghi_so', ['quyen' => 'phieu_kho.ghi_so']);
    $r->post('/phieu-kiem-ke/{id}/bo-ghi-so', 'PhieuKiemKeController@bo_ghi_so', ['quyen' => 'phieu_kho.ghi_so']);
    $r->post('/phieu-kiem-ke/{id}/xoa', 'PhieuKiemKeController@xoa', ['quyen' => 'phieu_kho.xoa']);
    // in chứng từ
    $r->get('/in/don-hang-khach/{id}', 'InChungTuController@in', ['quyen' => 'don_hang_khach.xem', 'co_dinh' => ['loai' => 'don_hang_khach']]);
    $r->get('/in/bao-gia/{id}', 'InChungTuController@in', ['quyen' => 'don_hang_khach.xem', 'co_dinh' => ['loai' => 'bao_gia']]);
    $r->get('/in/don-dat-ncc/{id}', 'InChungTuController@in', ['quyen' => 'don_dat_ncc.xem', 'co_dinh' => ['loai' => 'don_dat_ncc']]);
    $r->get('/in/hoa-don-nhan-hang/{id}', 'InChungTuController@in', ['quyen' => 'hoa_don_nhan_hang.xem', 'co_dinh' => ['loai' => 'hoa_don_nhan_hang']]);
    $r->get('/in/phieu-xuat-kho/{id}', 'InChungTuController@in', ['quyen' => 'phieu_xuat_kho.xem', 'co_dinh' => ['loai' => 'phieu_xuat_kho']]);
    $r->get('/in/phieu-kho/{id}', 'InChungTuController@in', ['quyen' => 'phieu_kho.xem', 'co_dinh' => ['loai' => 'phieu_kho']]);
    $r->get('/in/phieu-chuyen-kho/{id}', 'InChungTuController@in', ['quyen' => 'phieu_kho.xem', 'co_dinh' => ['loai' => 'phieu_chuyen_kho']]);
    $r->get('/in/phieu-kiem-ke/{id}', 'InChungTuController@in', ['quyen' => 'phieu_kho.xem', 'co_dinh' => ['loai' => 'phieu_kiem_ke']]);
    $r->get('/in/phieu-thu-chi/{id}', 'InChungTuController@in', ['quyen' => 'phieu_thu_chi.xem', 'co_dinh' => ['loai' => 'phieu_thu_chi']]);
    $r->get('/in/hoa-don-gtgt/{id}', 'InChungTuController@in', ['quyen' => 'hoa_don_gtgt.xem', 'co_dinh' => ['loai' => 'hoa_don_gtgt']]);
    $r->get('/in/chi-phi-bo-sung/{id}', 'InChungTuController@in', ['quyen' => 'chi_phi_bo_sung.xem', 'co_dinh' => ['loai' => 'chi_phi_bo_sung']]);
    // bao-cao
    $r->get('/bao-cao/lai-gop', 'BaoCaoController@chay', ['quyen' => 'bao_cao_gia_von.xem', 'co_dinh' => ['bao_cao' => 'lai-gop']]);
    $r->get('/bao-cao/gia-tri-ton-kho', 'BaoCaoController@chay', ['quyen' => 'bao_cao_gia_von.xem', 'co_dinh' => ['bao_cao' => 'gia-tri-ton-kho']]);
    $r->get('/bao-cao/doi-chieu-kho-so-cai', 'BaoCaoController@chay', ['quyen' => 'ke_toan.xem', 'co_dinh' => ['bao_cao' => 'doi-chieu-kho-so-cai']]);
    $r->get('/bao-cao/doanh-thu-thang', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'doanh-thu-thang']]);
    $r->get('/bao-cao/doanh-thu-nhan-vien', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'doanh-thu-nhan-vien']]);
    $r->get('/bao-cao/mua-hang-ncc', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'mua-hang-ncc']]);
    $r->get('/bao-cao/so-quy', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'so-quy']]);
    $r->get('/bao-cao/thu-chi-ly-do', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'thu-chi-ly-do']]);
    $r->get('/bao-cao/chenh-lech-ty-gia', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'chenh-lech-ty-gia']]);
    $r->get('/bao-cao/ket-qua-kinh-doanh', 'BaoCaoController@chay', ['quyen' => 'bao_cao_gia_von.xem', 'co_dinh' => ['bao_cao' => 'ket-qua-kinh-doanh']]);
    $r->get('/bao-cao/nhat-ky-chung', 'BaoCaoController@chay', ['quyen' => 'ke_toan.xem', 'co_dinh' => ['bao_cao' => 'nhat-ky-chung']]);
    $r->get('/bao-cao/so-cai', 'BaoCaoController@chay', ['quyen' => 'ke_toan.xem', 'co_dinh' => ['bao_cao' => 'so-cai']]);
    $r->get('/bao-cao/can-doi-ke-toan', 'BaoCaoController@chay', ['quyen' => 'ke_toan.xem', 'co_dinh' => ['bao_cao' => 'can-doi-ke-toan']]);
    $r->get('/bao-cao/can-doi-phat-sinh', 'BaoCaoController@chay', ['quyen' => 'ke_toan.xem', 'co_dinh' => ['bao_cao' => 'can-doi-phat-sinh']]);
    $r->get('/bao-cao/de-xuat-mua', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'de-xuat-mua']]);
    $r->get('/bao-cao/don-cho-giao', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'don-cho-giao']]);
    $r->get('/bao-cao/don-mua-cho-nhan', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'don-mua-cho-nhan']]);
    $r->get('/bao-cao/ton-cham', 'BaoCaoController@chay', ['quyen' => 'bao_cao_gia_von.xem', 'co_dinh' => ['bao_cao' => 'ton-cham']]);
    $r->get('/bao-cao', 'BaoCaoController@ds', ['quyen' => 'bao_cao.xem']);
    $r->get('/bao-cao/doanh-thu-khach-hang', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'doanh-thu-khach-hang']]);
    $r->get('/bao-cao/doanh-thu-mat-hang', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'doanh-thu-mat-hang']]);
    $r->get('/bao-cao/nhap-xuat-ton', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'nhap-xuat-ton']]);
    $r->get('/bao-cao/tuoi-no-phai-thu', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'tuoi-no-phai-thu']]);
    $r->get('/bao-cao/tuoi-no-phai-tra', 'BaoCaoController@chay', ['quyen' => 'bao_cao.xem', 'co_dinh' => ['bao_cao' => 'tuoi-no-phai-tra']]);
    // dong-thang
    $r->get('/dong-thang', 'DongThangController@ds');
    $r->post('/dong-thang/{id}/dong', 'DongThangController@dong');
    $r->post('/dong-thang/{id}/mo', 'DongThangController@mo');
    // ton-kho
    $r->get('/ton-kho/nhanh', 'TonKhoController@nhanh', ['quyen' => 'phieu_kho.xem']);
    $r->get('/ton-kho', 'TonKhoController@ds', ['quyen' => 'phieu_kho.xem']);
    $r->get('/ton-kho/{id}/the-kho', 'TonKhoController@the_kho', ['quyen' => 'phieu_kho.xem']);

    // phiếu thu chi, công nợ
    $r->get('/phieu-thu-chi', 'PhieuThuChiController@ds', ['quyen' => 'phieu_thu_chi.xem']);
    $r->get('/phieu-thu-chi/tao-moi', 'PhieuThuChiController@tao_moi', ['quyen' => 'phieu_thu_chi.tao']);
    $r->post('/phieu-thu-chi/tao-moi', 'PhieuThuChiController@tao_moi', ['quyen' => 'phieu_thu_chi.tao']);
    $r->get('/phieu-thu-chi/{id}', 'PhieuThuChiController@xem', ['quyen' => 'phieu_thu_chi.xem']);
    $r->get('/phieu-thu-chi/{id}/sua', 'PhieuThuChiController@sua', ['quyen' => 'phieu_thu_chi.sua']);
    $r->post('/phieu-thu-chi/{id}/sua', 'PhieuThuChiController@sua', ['quyen' => 'phieu_thu_chi.sua']);
    $r->post('/phieu-thu-chi/{id}/ghi-so', 'PhieuThuChiController@ghi_so', ['quyen' => 'phieu_thu_chi.ghi_so']);
    $r->post('/phieu-thu-chi/{id}/bo-ghi-so', 'PhieuThuChiController@bo_ghi_so', ['quyen' => 'phieu_thu_chi.ghi_so']);
    $r->post('/phieu-thu-chi/{id}/xoa', 'PhieuThuChiController@xoa', ['quyen' => 'phieu_thu_chi.xoa']);
    $r->get('/cong-no-khach-hang', 'CongNoController@ds', ['quyen' => 'phieu_thu_chi.xem']);
    $r->get('/cong-no-khach-hang/nhanh', 'CongNoController@nhanh', ['quyen' => 'don_hang_khach.xem']);
    $r->get('/cong-no-khach-hang/{id}', 'CongNoController@chi_tiet', ['quyen' => 'phieu_thu_chi.xem']);
    $r->get('/doi-tac/tim-goi-y', 'DoiTacController@tim_goi_y', ['quyen' => 'phieu_thu_chi.xem', 'co_dinh' => ['loai' => 'tat_ca']]);

    // Người dùng
    $r->get('/nguoi-dung', 'NguoiDungController@ds', ['quyen' => 'nguoi_dung.xem']);
    $r->get('/nguoi-dung/tao-moi', 'NguoiDungController@tao_moi', ['quyen' => 'nguoi_dung.tao']);
    $r->post('/nguoi-dung/tao-moi', 'NguoiDungController@tao_moi', ['quyen' => 'nguoi_dung.tao']);
    $r->get('/nguoi-dung/{id}/sua', 'NguoiDungController@sua', ['quyen' => 'nguoi_dung.sua']);
    $r->post('/nguoi-dung/{id}/sua', 'NguoiDungController@sua', ['quyen' => 'nguoi_dung.sua']);
    $r->post('/nguoi-dung/{id}/khoa', 'NguoiDungController@chuyen_khoa', ['quyen' => 'nguoi_dung.sua']);
    $r->post('/nguoi-dung/{id}/dat-lai-mat-khau', 'NguoiDungController@dat_lai_mat_khau', ['quyen' => 'nguoi_dung.sua']);
    $r->post('/nguoi-dung/{id}/xoa', 'NguoiDungController@xoa', ['quyen' => 'nguoi_dung.xoa']);

    // Vai trò và quyền
    $r->get('/vai-tro', 'VaiTroController@ds', ['quyen' => 'vai_tro.xem']);
    $r->get('/vai-tro/tao-moi', 'VaiTroController@tao_moi', ['quyen' => 'vai_tro.tao']);
    $r->post('/vai-tro/tao-moi', 'VaiTroController@tao_moi', ['quyen' => 'vai_tro.tao']);
    $r->get('/vai-tro/{id}/sua', 'VaiTroController@sua', ['quyen' => 'vai_tro.xem']);
    $r->post('/vai-tro/{id}/sua', 'VaiTroController@sua', ['quyen' => 'vai_tro.sua']);
    $r->post('/vai-tro/{id}/xoa', 'VaiTroController@xoa', ['quyen' => 'vai_tro.xoa']);

    // Danh mục chung (quyền kiểm tra bên trong Controller theo từng danh mục)
    $r->get('/danh-muc', 'DanhMucChungController@index');
    $r->get('/danh-muc/{khoa}', 'DanhMucChungController@ds');
    $r->get('/danh-muc/{khoa}/tao-moi', 'DanhMucChungController@tao_moi');
    $r->post('/danh-muc/{khoa}/tao-moi', 'DanhMucChungController@tao_moi');
    $r->get('/danh-muc/{khoa}/{id}/sua', 'DanhMucChungController@sua');
    $r->post('/danh-muc/{khoa}/{id}/sua', 'DanhMucChungController@sua');
    $r->post('/danh-muc/{khoa}/{id}/xoa', 'DanhMucChungController@xoa');
    $r->post('/danh-muc/{khoa}/{id}/ngung', 'DanhMucChungController@chuyen_ngung');
    $r->post('/danh-muc/{khoa}/{id}/gop', 'DanhMucChungController@gop');
    $r->post('/danh-muc/{khoa}/{id}/thu-tu', 'DanhMucChungController@thu_tu');

    // Cài đặt công ty
    $r->get('/cai-dat/cong-ty', 'CaiDatCongTyController@cong_ty', ['quyen' => 'cai_dat_cong_ty.xem']);
    $r->post('/cai-dat/cong-ty', 'CaiDatCongTyController@cong_ty', ['quyen' => 'cai_dat_cong_ty.sua']);
    $r->get('/cai-dat/day-so', 'CaiDatCongTyController@day_so', ['quyen' => 'day_so_chung_tu.xem']);
    $r->post('/cai-dat/day-so', 'CaiDatCongTyController@day_so', ['quyen' => 'day_so_chung_tu.sua']);
    $r->get('/nhat-ky', 'CaiDatCongTyController@nhat_ky', ['quyen' => 'nhat_ky.xem']);

    // Quản trị hệ thống
    $ht = ['xac_thuc' => 'he_thong'];
    $r->get('/he-thong/dang-nhap', 'DangNhapController@he_thong_dang_nhap', ['xac_thuc' => 'khach']);
    $r->post('/he-thong/dang-nhap', 'DangNhapController@he_thong_dang_nhap', ['xac_thuc' => 'khach']);
    $r->post('/he-thong/dang-xuat', 'DangNhapController@he_thong_dang_xuat', $ht);
    $r->get('/he-thong', 'HeThongController@tong_quan', $ht);
    $r->get('/he-thong/cong-ty', 'HeThongController@cong_ty_ds', $ht);
    $r->get('/he-thong/cong-ty/tao-moi', 'HeThongController@cong_ty_tao', $ht);
    $r->post('/he-thong/cong-ty/tao-moi', 'HeThongController@cong_ty_tao', $ht);
    $r->get('/he-thong/cong-ty/{id}/sua', 'HeThongController@cong_ty_sua', $ht);
    $r->post('/he-thong/cong-ty/{id}/sua', 'HeThongController@cong_ty_sua', $ht);
    $r->post('/he-thong/cong-ty/{id}/duyet', 'HeThongController@doi_trang_thai', $ht + ['co_dinh' => ['den' => 'hoat_dong']]);
    $r->post('/he-thong/cong-ty/{id}/khoa', 'HeThongController@doi_trang_thai', $ht + ['co_dinh' => ['den' => 'tam_khoa']]);
    $r->post('/he-thong/cong-ty/{id}/mo-khoa', 'HeThongController@doi_trang_thai', $ht + ['co_dinh' => ['den' => 'hoat_dong']]);
    $r->post('/he-thong/cong-ty/{id}/ngung', 'HeThongController@doi_trang_thai', $ht + ['co_dinh' => ['den' => 'ngung']]);
    $r->post('/he-thong/cong-ty/{id}/gia-han', 'HeThongController@gia_han', $ht);
    $r->post('/he-thong/cong-ty/{id}/dat-lai-mat-khau', 'HeThongController@dat_lai_mat_khau_quan_tri', $ht);
    $r->get('/he-thong/cai-dat', 'HeThongController@cai_dat', $ht);
    $r->post('/he-thong/cai-dat', 'HeThongController@cai_dat', $ht);
    $r->post('/he-thong/dong-bo-quyen', 'HeThongController@dong_bo_quyen', $ht);
    $r->get('/he-thong/sao-luu', 'SaoLuuController@ds', $ht);
    $r->post('/he-thong/sao-luu/tao', 'SaoLuuController@tao', $ht);
    $r->get('/he-thong/sao-luu/tai', 'SaoLuuController@tai', $ht);
    $r->post('/he-thong/sao-luu/xoa', 'SaoLuuController@xoa', $ht);
    $r->post('/he-thong/sao-luu/tai-len', 'SaoLuuController@tai_len', $ht);
    $r->post('/he-thong/sao-luu/khoi-phuc', 'SaoLuuController@khoi_phuc', $ht);

    $dm = $ht + ['co_dinh' => ['pham_vi' => 'he_thong']];
    $r->get('/he-thong/danh-muc', 'DanhMucChungController@index', $dm);
    $r->get('/he-thong/danh-muc/{khoa}', 'DanhMucChungController@ds', $dm);
    $r->get('/he-thong/danh-muc/{khoa}/tao-moi', 'DanhMucChungController@tao_moi', $dm);
    $r->post('/he-thong/danh-muc/{khoa}/tao-moi', 'DanhMucChungController@tao_moi', $dm);
    $r->get('/he-thong/danh-muc/{khoa}/{id}/sua', 'DanhMucChungController@sua', $dm);
    $r->post('/he-thong/danh-muc/{khoa}/{id}/sua', 'DanhMucChungController@sua', $dm);
    $r->post('/he-thong/danh-muc/{khoa}/{id}/xoa', 'DanhMucChungController@xoa', $dm);
    $r->post('/he-thong/danh-muc/{khoa}/{id}/ngung', 'DanhMucChungController@chuyen_ngung', $dm);
    $r->post('/he-thong/danh-muc/{khoa}/{id}/thu-tu', 'DanhMucChungController@thu_tu', $dm);
};
