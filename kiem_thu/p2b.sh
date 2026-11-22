source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN a demo admin 'Demo@12345' >/dev/null
VT=$(sql "SELECT MIN(id) FROM vai_tro WHERE cong_ty_id=1 AND ten='Chỉ xem khách'"); NV=$(sql "SELECT id FROM nguoi_dung WHERE ten_dang_nhap='nv_xem'"); CN=$(sql "SELECT id FROM chi_nhanh WHERE cong_ty_id=1 LIMIT 1")
echo "VT=$VT NV=$NV CN=$CN"
DN nv demo nv_xem "Xem@123456" >/dev/null
r=$(PL nv /tai-khoan/doi-mat-khau /tai-khoan/doi-mat-khau -d mat_khau_cu='Xem@123456' -d mat_khau_moi='Moi@123456' -d mat_khau_moi_2='Moi@123456'); eq "đổi mật khẩu đúng" "${r%%|*}" 303
eq "cờ buộc đổi đã tắt" "$(sql "SELECT phai_doi_mat_khau FROM nguoi_dung WHERE id=$NV")" 0
eq "đăng nhập bằng mật khẩu mới" "$(DN nv demo nv_xem 'Moi@123456')" 303
eq "mật khẩu cũ không dùng được" "$(DN z demo nv_xem 'Xem@123456')" 200
echo "  -- phân quyền theo ma trận (khach_hang.xem/tao + bang_dieu_khien.xem)"
DN nv demo nv_xem 'Moi@123456' >/dev/null
for p in /bang-dieu-khien /sap-ra-mat/khach_hang; do eq "nv_xem được vào $p" "$(G nv $p)" 200; done
for p in /nguoi-dung /vai-tro /cai-dat/cong-ty /cai-dat/day-so /nhat-ky /nguoi-dung/tao-moi /vai-tro/tao-moi; do eq "nv_xem bị chặn $p" "$(G nv $p)" 403; done
r=$(PL nv /bang-dieu-khien /nguoi-dung/1/khoa); eq "POST khóa người khác khi không có quyền" "${r%%|*}" 403
eq "…quản trị vẫn hoạt động" "$(sql "SELECT dang_hoat_dong FROM nguoi_dung WHERE id=1")" 1
r=$(PL nv /bang-dieu-khien /danh-muc/don_vi_tinh/tao-moi -d ma=ZZ -d ten=ZZ); eq "tạo danh mục khi không có quyền: không ghi" "$(sql "SELECT COUNT(*) FROM don_vi_tinh WHERE ma='ZZ'")" 0; echo "     (mã trả về ${r%%|*})"
echo "  -- đổi quyền → hiệu lực ngay"
PL a /vai-tro/$VT/sua /vai-tro/$VT/sua -d ten="Chỉ xem khách" -d pham_vi_du_lieu=chi_nhanh -d "quyen[]=nguoi_dung.xem" -d "quyen[]=bang_dieu_khien.xem" >/dev/null
eq "cấp nguoi_dung.xem → vào được" "$(G nv /nguoi-dung)" 200
hasnt "ẩn nút Thêm khi không có quyền tạo" $S/page.html 'nguoi-dung/tao-moi'
eq "…vẫn không tạo được" "$(G nv /nguoi-dung/tao-moi)" 403
echo "  -- sửa / khóa / đặt lại / xóa"
r=$(PL a /nguoi-dung/$NV/sua /nguoi-dung/$NV/sua -d ho_ten="Nhân viên xem (đã sửa)" -d email=nv@x.vn -d vai_tro_id=$VT -d "chi_nhanh[]=$CN"); eq "sửa người dùng" "${r%%|*}" 303
eq "tên đăng nhập giữ nguyên" "$(sql "SELECT ten_dang_nhap FROM nguoi_dung WHERE id=$NV")" nv_xem
r=$(PL a /nguoi-dung/$NV/sua /nguoi-dung/$NV/sua -d ho_ten=X -d email=khongphaiemail -d vai_tro_id=$VT -d "chi_nhanh[]=$CN"); eq "email sai bị từ chối" "${r%%|*}" 200
r=$(PL a /nguoi-dung /nguoi-dung/$NV/khoa); eq "khóa" "${r%%|*}" 303; eq "trạng thái khóa" "$(sql "SELECT dang_hoat_dong FROM nguoi_dung WHERE id=$NV")" 0
eq "đăng nhập tài khoản khóa bị từ chối" "$(DN z demo nv_xem 'Moi@123456')" 200
c=$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_nv $B/bang-dieu-khien); [ "$c" != "200" ] && ok "phiên đang mở của người bị khóa bị chặn (mã $c)" 1 || ok "phiên đang mở của người bị khóa bị chặn (mã $c)" 0
PL a /nguoi-dung /nguoi-dung/$NV/khoa >/dev/null; eq "mở khóa" "$(sql "SELECT dang_hoat_dong FROM nguoi_dung WHERE id=$NV")" 1
r=$(PL a /nguoi-dung /nguoi-dung/$NV/dat-lai-mat-khau); eq "đặt lại mật khẩu" "${r%%|*}" 303; eq "buộc đổi sau khi đặt lại" "$(sql "SELECT phai_doi_mat_khau FROM nguoi_dung WHERE id=$NV")" 1
curl -s -b $S/j_a -c $S/j_a $B/nguoi-dung -o $S/page.html; has "mật khẩu tạm hiện ra" $S/page.html "chỉ hiện một lần"; curl -s -b $S/j_a $B/nguoi-dung -o $S/page2.html; hasnt "…và biến mất ở lần sau" $S/page2.html "chỉ hiện một lần"
PL a /nguoi-dung /nguoi-dung/1/khoa >/dev/null; eq "không khóa được quản trị đầu tiên" "$(sql "SELECT dang_hoat_dong FROM nguoi_dung WHERE id=1")" 1
PL a /nguoi-dung /nguoi-dung/1/xoa >/dev/null; eq "không xóa được quản trị đầu tiên" "$(sql "SELECT da_xoa FROM nguoi_dung WHERE id=1")" 0
PL a /vai-tro /vai-tro/$VT/xoa >/dev/null; eq "vai trò đang có người dùng: không xóa được" "$(sql "SELECT da_xoa FROM vai_tro WHERE id=$VT")" 0
PL a /vai-tro /vai-tro/1/xoa >/dev/null; eq "vai trò quản trị: không xóa được" "$(sql "SELECT da_xoa FROM vai_tro WHERE id=1")" 0
r=$(PL a /nguoi-dung /nguoi-dung/$NV/xoa); eq "xóa người dùng" "${r%%|*}" 303; eq "xóa mềm" "$(sql "SELECT da_xoa FROM nguoi_dung WHERE id=$NV")" 1
eq "tài khoản đã xóa không đăng nhập được" "$(DN z demo nv_xem 'Moi@123456')" 200
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_xem -d ho_ten="Tạo lại" -d mat_khau='Xem@123456' -d vai_tro_id=$VT -d "chi_nhanh[]=$CN"); eq "dùng lại tên đăng nhập đã xóa" "${r%%|*}" 303
echo "  -- nhật ký"; eq "có nhật ký thao tác" "$(sql "SELECT COUNT(*)>5 FROM nhat_ky WHERE cong_ty_id=1")" 1
eq "trang nhật ký" "$(G a /nhat-ky)" 200
ketqua
