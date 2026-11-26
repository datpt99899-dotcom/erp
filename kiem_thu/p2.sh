source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN a demo admin 'Demo@12345' >/dev/null
echo "## 4. Vai trò"
r=$(PL a /vai-tro/tao-moi /vai-tro/tao-moi -d ten="Chỉ xem khách" -d pham_vi_du_lieu=cua_minh -d mo_ta="thử" -d "quyen[]=khach_hang.xem"); eq "tạo vai trò" "${r%%|*}" 303
VT=$(sql "SELECT id FROM vai_tro WHERE cong_ty_id=1 AND ten='Chỉ xem khách'"); [ -n "$VT" ] && ok "vai trò có trong CSDL" 1 || ok "vai trò có trong CSDL" 0
eq "tạo vai trò chưa gán quyền (chọn ở trang sửa)" "$(sql "SELECT COUNT(*) FROM vai_tro_quyen WHERE vai_tro_id=$VT")" 0
r=$(PL a /vai-tro/tao-moi /vai-tro/tao-moi -d ten="" -d pham_vi_du_lieu=cua_minh); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(PL a /vai-tro/tao-moi /vai-tro/tao-moi -d ten="X" -d pham_vi_du_lieu=hacker); eq "phạm vi sai bị từ chối" "${r%%|*}" 200
r=$(PL a /vai-tro/tao-moi /vai-tro/tao-moi -d ten="Chỉ xem khách" -d pham_vi_du_lieu=cua_minh); echo "  [ghi nhận] vai trò trùng tên: mã ${r%%|*}; số bản ghi cùng tên: $(sql "SELECT COUNT(*) FROM vai_tro WHERE cong_ty_id=1 AND ten='Chỉ xem khách' AND da_xoa=0")"
r=$(PL a /vai-tro/$VT/sua /vai-tro/$VT/sua -d ten="Chỉ xem khách" -d pham_vi_du_lieu=chi_nhanh -d "quyen[]=khach_hang.xem" -d "quyen[]=khach_hang.tao" -d "quyen[]=bang_dieu_khien.xem" -d "quyen[]=khong_ton_tai.xem")
eq "sửa ma trận quyền" "${r%%|*}" 303
eq "ma trận lưu đúng (bỏ quyền không tồn tại)" "$(sql "SELECT COUNT(*) FROM vai_tro_quyen WHERE vai_tro_id=$VT")" 3
eq "phạm vi cập nhật" "$(sql "SELECT pham_vi_du_lieu FROM vai_tro WHERE id=$VT")" chi_nhanh
echo "## 5. Người dùng"
CN=$(sql "SELECT id FROM chi_nhanh WHERE cong_ty_id=1 LIMIT 1")
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_xem -d ho_ten="Nhân viên xem" -d mat_khau='Xem@123456' -d vai_tro_id=$VT -d "chi_nhanh[]=$CN" -d phai_doi_mat_khau=1)
eq "tạo người dùng" "${r%%|*}" 303; NV=$(sql "SELECT id FROM nguoi_dung WHERE ten_dang_nhap='nv_xem'")
eq "mật khẩu băm bcrypt" "$(sql "SELECT LEFT(mat_khau_bam,4) FROM nguoi_dung WHERE id=$NV")" '$2y$'
eq "gắn chi nhánh" "$(sql "SELECT COUNT(*) FROM nguoi_dung_chi_nhanh WHERE nguoi_dung_id=$NV")" 1
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_xem -d ho_ten=Trùng -d mat_khau='Xem@123456' -d vai_tro_id=$VT -d "chi_nhanh[]=$CN"); eq "trùng tên đăng nhập bị từ chối" "${r%%|*}" 200
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_yeu -d ho_ten=Yeu -d mat_khau='123' -d vai_tro_id=$VT -d "chi_nhanh[]=$CN"); eq "mật khẩu yếu bị từ chối" "${r%%|*}" 200
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_cn -d ho_ten=CN -d mat_khau='Xem@123456' -d vai_tro_id=$VT); eq "không chọn chi nhánh bị từ chối" "${r%%|*}" 200
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_xx -d ho_ten=XX -d mat_khau='Xem@123456' -d vai_tro_id=9999 -d "chi_nhanh[]=$CN"); eq "vai trò không tồn tại bị từ chối" "${r%%|*}" 200
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=nv_xx -d ho_ten=XX -d mat_khau='Xem@123456' -d vai_tro_id=$VT -d "chi_nhanh[]=9999"); echo "  [ghi nhận] chi nhánh không tồn tại: mã ${r%%|*}; người dùng tạo: $(sql "SELECT COUNT(*) FROM nguoi_dung WHERE ten_dang_nhap='nv_xx'"); liên kết rác: $(sql "SELECT COUNT(*) FROM nguoi_dung_chi_nhanh WHERE chi_nhanh_id=9999")"
r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap="a b;" -d ho_ten=XX -d mat_khau='Xem@123456' -d vai_tro_id=$VT -d "chi_nhanh[]=$CN"); eq "tên đăng nhập ký tự lạ bị từ chối" "${r%%|*}" 200
echo "  -- người mới đăng nhập"
eq "đăng nhập nv_xem" "$(DN nv demo nv_xem 'Xem@123456')" 303
eq "bị buộc đổi mật khẩu" "$(curl -s -o /dev/null -w '%{redirect_url}' -b $S/j_nv $B/bang-dieu-khien)" "$B/tai-khoan/doi-mat-khau"
r=$(PL nv /tai-khoan/doi-mat-khau /tai-khoan/doi-mat-khau -d mat_khau_cu='Xem@123456' -d mat_khau_moi='123' -d mat_khau_moi_2='123'); eq "đổi sang mật khẩu yếu bị từ chối" "${r%%|*}" 200
r=$(PL nv /tai-khoan/doi-mat-khau /tai-khoan/doi-mat-khau -d mat_khau_cu='SaiCu@1234' -d mat_khau_moi='Moi@123456' -d mat_khau_moi_2='Moi@123456'); eq "mật khẩu cũ sai bị từ chối" "${r%%|*}" 200
r=$(PL nv /tai-khoan/doi-mat-khau /tai-khoan/doi-mat-khau -d mat_khau_cu='Xem@123456' -d mat_khau_moi='Moi@123456' -d mat_khau_moi_2='Khac@123456'); eq "hai lần nhập không khớp bị từ chối" "${r%%|*}" 200
r=$(PL nv /tai-khoan/doi-mat-khau /tai-khoan/doi-mat-khau -d mat_khau_cu='Xem@123456' -d mat_khau_moi='Xem@123456' -d mat_khau_moi_2='Xem@123456'); echo "  [ghi nhận] đổi sang đúng mật khẩu cũ: mã ${r%%|*}"
ketqua
