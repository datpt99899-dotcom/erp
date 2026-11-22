source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 11. Công ty tự đăng ký"
eq "mở /dang-ky" "$(curl -s -o /dev/null -w '%{http_code}' $B/dang-ky)" 200
curl -s -c $S/j_r -b $S/j_r $B/dang-ky -o /dev/null
RG(){ PL r /dang-ky /dang-ky -d ma_cong_ty="$1" -d ten="$2" -d ma_so_thue="" -d dien_thoai="" -d email="$3" -d ho_ten="Chủ $1" -d ten_dang_nhap="$4" -d mat_khau="$5" -d mat_khau_2="${6:-$5}"; }
r=$(RG ab "Ngắn" a@b.vn chu 'Dk@123456'); eq "mã công ty quá ngắn bị từ chối" "${r%%|*}" 200
r=$(RG "Có Dấu" "X" a@b.vn chu 'Dk@123456'); eq "mã công ty có dấu/viết hoa bị từ chối" "${r%%|*}" 200
r=$(RG demo "Trùng" a@b.vn chu 'Dk@123456'); eq "mã công ty đã dùng bị từ chối" "${r%%|*}" 200
r=$(RG moi1 "Mới" email-sai chu 'Dk@123456'); eq "email sai bị từ chối" "${r%%|*}" 200
r=$(RG moi1 "Mới" a@b.vn chu '123'); eq "mật khẩu yếu bị từ chối" "${r%%|*}" 200
r=$(RG moi1 "Mới" a@b.vn chu 'Dk@123456' 'Khac@123456'); eq "mật khẩu không khớp bị từ chối" "${r%%|*}" 200
eq "chưa có công ty nào được tạo do lỗi" "$(sql "SELECT COUNT(*) FROM cong_ty WHERE ma_cong_ty IN ('moi1','ab')")" 0
r=$(RG moi1 "<b>Công ty</b> mới" a@b.vn chu 'Dk@123456'); eq "đăng ký hợp lệ" "${r%%|*}" 200; eq "công ty chờ duyệt" "$(sql "SELECT trang_thai FROM cong_ty WHERE ma_cong_ty='moi1'")" cho_duyet
eq "gói dùng thử" "$(sql "SELECT g.ma FROM cong_ty c JOIN goi_dich_vu g ON g.id=c.goi_id WHERE c.ma_cong_ty='moi1'")" dung_thu
eq "có hạn dùng thử" "$(sql "SELECT ngay_het_han IS NOT NULL FROM cong_ty WHERE ma_cong_ty='moi1'")" 1
eq "chờ duyệt: chưa đăng nhập được" "$(DN m moi1 chu 'Dk@123456')" 200
echo "  [ghi nhận] thông báo khi chờ duyệt: $(text $S/out.html | grep -o '[^.]*duyệt[^.]*' | head -1)"
r=$(RG moi2 "Hai" a@b.vn chu2 'Dk@123456'); r=$(RG moi3 "Ba" a@b.vn chu3 'Dk@123456'); r=$(RG moi4 "Bốn" a@b.vn chu4 'Dk@123456'); eq "lần đăng ký thứ 4 trong 1 giờ bị chặn" "$(sql "SELECT COUNT(*) FROM cong_ty WHERE ma_cong_ty='moi4'")" 0
echo "## 12. Quản trị hệ thống: duyệt / khóa / hết hạn / gói"
HT quantri 'Quantri@123' >/dev/null; M1=$(sql "SELECT id FROM cong_ty WHERE ma_cong_ty='moi1'")
curl -s -b $S/j_ht $B/he-thong -o $S/page.html; has "tổng quan hiện công ty chờ duyệt" $S/page.html "moi1"
curl -s -b $S/j_ht $B/he-thong/cong-ty -o $S/page.html; hasnt "tên công ty có HTML được mã hóa" $S/page.html '<b>Công ty</b>'
r=$(PL ht /he-thong/cong-ty /he-thong/cong-ty/$M1/duyet); eq "duyệt" "${r%%|*}" 303; eq "đã hoạt động" "$(sql "SELECT trang_thai FROM cong_ty WHERE id=$M1")" hoat_dong
sql "UPDATE nguoi_dung SET phai_doi_mat_khau=0 WHERE cong_ty_id=$M1"
eq "sau duyệt: đăng nhập được" "$(DN m moi1 chu 'Dk@123456')" 303
r=$(PL ht /he-thong/cong-ty /he-thong/cong-ty/$M1/khoa); eq "khóa công ty" "$(sql "SELECT trang_thai FROM cong_ty WHERE id=$M1")" tam_khoa
c=$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_m $B/bang-dieu-khien); [ "$c" != 200 ] && ok "phiên đang mở của công ty bị khóa bị chặn (mã $c)" 1 || ok "phiên đang mở của công ty bị khóa bị chặn (mã $c)" 0
eq "công ty bị khóa: đăng nhập bị từ chối" "$(DN m moi1 chu 'Dk@123456')" 200
PL ht /he-thong/cong-ty /he-thong/cong-ty/$M1/mo-khoa >/dev/null; eq "mở lại: đăng nhập được" "$(DN m moi1 chu 'Dk@123456')" 303
sql "UPDATE cong_ty SET ngay_het_han='2020-01-01' WHERE id=$M1"; eq "hết hạn: đăng nhập bị từ chối" "$(DN m moi1 chu 'Dk@123456')" 200; echo "  [ghi nhận] thông báo hết hạn: $(text $S/out.html | grep -o '[^.]*hạn[^.]*' | head -1)"
r=$(PL ht /he-thong/cong-ty/$M1/sua /he-thong/cong-ty/$M1/gia-han -d so_ngay=30); eq "gia hạn" "${r%%|*}" 303; eq "ngày hết hạn mới ≈ hôm nay + 30" "$(sql "SELECT ngay_het_han=DATE_ADD(DATE('$(TZ=Asia/Ho_Chi_Minh date +%F)'), INTERVAL 30 DAY) FROM cong_ty WHERE id=$M1")" 1
eq "gia hạn xong: đăng nhập được" "$(DN m moi1 chu 'Dk@123456')" 303
r=$(PL ht /he-thong/cong-ty/$M1/sua /he-thong/cong-ty/$M1/gia-han -d so_ngay=0); eq "gia hạn 0 ngày bị từ chối" "$(sql "SELECT ngay_het_han=DATE_ADD(DATE('$(TZ=Asia/Ho_Chi_Minh date +%F)'), INTERVAL 30 DAY) FROM cong_ty WHERE id=$M1")" 1
r=$(PL ht /he-thong/cong-ty/$M1/sua /he-thong/cong-ty/$M1/gia-han -d so_ngay=99999); eq "gia hạn 99999 ngày bị từ chối" "$(sql "SELECT ngay_het_han=DATE_ADD(DATE('$(TZ=Asia/Ho_Chi_Minh date +%F)'), INTERVAL 30 DAY) FROM cong_ty WHERE id=$M1")" 1
ND=$(sql "SELECT id FROM nguoi_dung WHERE cong_ty_id=$M1 LIMIT 1"); r=$(PL ht /he-thong/cong-ty/$M1/sua /he-thong/cong-ty/$M1/dat-lai-mat-khau -d nguoi_dung_id=$ND); eq "đặt lại mật khẩu quản trị công ty" "${r%%|*}" 303; eq "buộc đổi mật khẩu" "$(sql "SELECT phai_doi_mat_khau FROM nguoi_dung WHERE id=$ND")" 1
r=$(PL ht /he-thong/cong-ty/$M1/sua /he-thong/cong-ty/$M1/dat-lai-mat-khau -d nguoi_dung_id=1); eq "không đặt lại mật khẩu người của công ty khác" "$(sql "SELECT phai_doi_mat_khau FROM nguoi_dung WHERE id=1")" 0
r=$(PL ht /he-thong/cong-ty/$M1/sua /he-thong/cong-ty/$M1/sua -d ten="Sửa tên" -d email=a@b.vn -d goi_id=1); eq "sửa công ty" "${r%%|*}" 303
r=$(PL ht /he-thong/cong-ty/tao-moi /he-thong/cong-ty/tao-moi -d ma_cong_ty=demo -d ten=Trùng -d trang_thai=hoat_dong -d ten_dang_nhap=adm -d ho_ten=A); eq "tạo công ty trùng mã bị từ chối" "${r%%|*}" 200
r=$(PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong="Lộc Việt ERP" -d so_ngay_dung_thu=abc -d dang_ky_toi_da_moi_gio=3 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15); eq "cài đặt hệ thống: số sai bị từ chối" "${r%%|*}" 200
r=$(PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong="ERP Thử" -d so_ngay_dung_thu=15 -d dang_ky_toi_da_moi_gio=3 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15); eq "lưu cài đặt hệ thống" "${r%%|*}" 303; curl -s $B/dang-nhap -o $S/page.html; has "tên hệ thống mới hiện ở trang đăng nhập" $S/page.html "ERP Thử"
r=$(PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong="Lộc Việt ERP" -d cho_phep_tu_dang_ky=1 -d so_ngay_dung_thu=30 -d dang_ky_toi_da_moi_gio=3 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15)
r=$(PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong="Lộc Việt ERP" -d so_ngay_dung_thu=30 -d dang_ky_toi_da_moi_gio=3 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15); eq "tắt tự đăng ký → /dang-ky = 404" "$(curl -s -o /dev/null -w '%{http_code}' $B/dang-ky)" 404
PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong="Lộc Việt ERP" -d cho_phep_tu_dang_ky=1 -d so_ngay_dung_thu=30 -d dang_ky_toi_da_moi_gio=3 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15 >/dev/null
r=$(PL ht /he-thong/cai-dat /he-thong/dong-bo-quyen); eq "đồng bộ quyền" "${r%%|*}" 303; eq "số quyền không đổi/giảm" "$(sql "SELECT COUNT(*)>=209 FROM quyen")" 1
echo "  -- giới hạn gói dùng thử (5 người dùng, 1 chi nhánh)"
H=$(php -r 'echo password_hash("Dk@123456", PASSWORD_DEFAULT);'); sql "UPDATE nguoi_dung SET mat_khau_bam='$H', phai_doi_mat_khau=0 WHERE cong_ty_id=$M1"; DN m moi1 chu 'Dk@123456' >/dev/null; VTM=$(sql "SELECT id FROM vai_tro WHERE cong_ty_id=$M1 AND la_quan_tri=0 LIMIT 1"); CNM=$(sql "SELECT id FROM chi_nhanh WHERE cong_ty_id=$M1 LIMIT 1")
sql "UPDATE nguoi_dung SET phai_doi_mat_khau=0 WHERE cong_ty_id=$M1"; DN m moi1 chu 'Dk@123456' >/dev/null
for i in 1 2 3 4 5; do PL m /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv$i -d ho_ten="NV $i" -d mat_khau='Xem@123456' -d vai_tro_id=$VTM -d "chi_nhanh[]=$CNM" >/dev/null; done
eq "tổng số người dùng bị chặn ở 5" "$(sql "SELECT COUNT(*) FROM nguoi_dung WHERE cong_ty_id=$M1 AND da_xoa=0")" 5
r=$(PL m /danh-muc/chi_nhanh/tao-moi /danh-muc/chi_nhanh/tao-moi -d ma=CN2 -d ten="Chi nhánh 2"); eq "chi nhánh thứ 2 bị chặn bởi gói" "$(sql "SELECT COUNT(*) FROM chi_nhanh WHERE cong_ty_id=$M1 AND da_xoa=0")" 1
ketqua
