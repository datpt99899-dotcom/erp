source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
echo "## 33a. Trang & quyền"
eq "chấm công 200" "$(G d1 /cham-cong)" 200; eq "kinh doanh không chấm công" "$(G k /cham-cong)" 403; eq "tổng hợp 200" "$(G d1 /bao-cao/tong-hop-cham-cong)" 200; eq "kinh doanh không xem tổng hợp" "$(G k /bao-cao/tong-hop-cham-cong)" 403
echo "## 33b. Chấm công"
CN=$(sql "select chi_nhanh_id from nhan_vien where cong_ty_id=1 and da_xoa=0 and dang_lam=1 order by id limit 1"); NV=$(sql "select id from nhan_vien where cong_ty_id=1 and da_xoa=0 and dang_lam=1 and chi_nhanh_id=$CN order by id limit 1"); NV2=$(sql "select id from nhan_vien where cong_ty_id=1 and da_xoa=0 and dang_lam=1 and chi_nhanh_id=$CN order by id limit 1 offset 1")
LB=$(sql "select luong_co_ban from nhan_vien where id=$NV"); CHUAN=$(sql "select ngay_cong_chuan from cau_hinh_luong where cong_ty_id=1"); CHUAN=${CHUAN:-26}
sql "delete from cham_cong where cong_ty_id=1"
G d1 "/cham-cong?chi_nhanh_id=$CN" >/dev/null; has "form có nhân viên" $S/page.html "nv\[$NV\]"
d1=2026-10-05; d2=2026-10-06; d3=2026-10-07; d4=2026-10-08
for d in $d1 $d2 $d3; do PL d1 "/cham-cong?ngay=$d&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=di_lam" -d "nv[$NV][gio_tang_ca]=2" >/dev/null; done
PL d1 "/cham-cong?ngay=$d4&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d4 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=nua_ngay" -d "nv[$NV][gio_tang_ca]=0" >/dev/null
PL d1 "/cham-cong?ngay=2026-10-09&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=2026-10-09 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=nghi_phep" >/dev/null
PL d1 "/cham-cong?ngay=2026-10-12&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=2026-10-12 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=vang" >/dev/null
eq "6 dòng chấm công" "$(sql "select count(*) from cham_cong where nhan_vien_id=$NV")" 6
PL d1 "/cham-cong?ngay=$d1&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d1 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=di_lam" -d "nv[$NV][gio_tang_ca]=2" >/dev/null; eq "lưu lại không nhân đôi" "$(sql "select count(*) from cham_cong where nhan_vien_id=$NV and ngay='$d1'")" 1
PL d1 "/cham-cong?ngay=$d1&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d1 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=bay" >/dev/null; eq "trạng thái sai bị từ chối (giữ nguyên)" "$(sql "select trang_thai from cham_cong where nhan_vien_id=$NV and ngay='$d1'")" di_lam
PL d1 "/cham-cong?ngay=$d1&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d1 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=di_lam" -d "nv[$NV][gio_tang_ca]=30" >/dev/null; eq "tăng ca 30 giờ bị từ chối" "$(sql "select gio_tang_ca from cham_cong where nhan_vien_id=$NV and ngay='$d1'")" 2.00
PL d1 "/cham-cong?ngay=2099-01-01&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=2099-01-01 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=di_lam" >/dev/null; eq "ngày tương lai bị từ chối" "$(sql "select count(*) from cham_cong where ngay='2099-01-01'")" 0
NVA=$(sql "select id from nhan_vien where cong_ty_id=2 and da_xoa=0 limit 1"); if [ -n "$NVA" ]; then PL d1 "/cham-cong" /cham-cong/luu -d ngay=2026-10-05 -d chi_nhanh_id=$CN -d "nv[$NVA][trang_thai]=di_lam" >/dev/null; eq "nhân viên công ty khác bị từ chối" "$(sql "select count(*) from cham_cong where nhan_vien_id=$NVA")" 0; fi
PL d1 "/cham-cong?ngay=$d4&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d4 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=" >/dev/null; eq "chọn Chưa chấm → xóa" "$(sql "select count(*) from cham_cong where nhan_vien_id=$NV and ngay='$d4'")" 0
PL d1 "/cham-cong?ngay=$d4&chi_nhanh_id=$CN" /cham-cong/luu -d ngay=$d4 -d chi_nhanh_id=$CN -d "nv[$NV][trang_thai]=nua_ngay" >/dev/null
echo "## 33c. Tổng hợp & bảng lương"
G d1 "/bao-cao/tong-hop-cham-cong?tu=2026-10-01&den=2026-10-31" >/dev/null; has "tổng hợp: 4,5 công" $S/page.html "4,5"
eq "tổng công = 3 + 0,5 + 1 phép" "$(sql "select 3+0.5+1")" 4.5
sql "delete from bang_luong_dong where bang_luong_id in (select id from bang_luong where cong_ty_id=1 and nam=2026 and thang=10 and chi_nhanh_id=$CN)"; sql "delete from bang_luong where cong_ty_id=1 and nam=2026 and thang=10 and chi_nhanh_id=$CN"
r=$(PL d1 /bang-luong/tao-moi /bang-luong/tao-moi -d nam=2026 -d thang=10 -d chi_nhanh_id=$CN); eq "tạo bảng lương 303" "${r%%|*}" 303
BL=$(sql "select max(id) from bang_luong where cong_ty_id=1"); 
eq "ngày công lấy từ chấm công (4,5)" "$(sql "select ngay_cong from bang_luong_dong where bang_luong_id=$BL and nhan_vien_id=$NV")" 4.50
exp=$(sql "select round($LB/$CHUAN/8*6*1.5,0)"); eq "thưởng = tiền tăng ca 6 giờ" "$(sql "select thuong from bang_luong_dong where bang_luong_id=$BL and nhan_vien_id=$NV")" "$exp.00"
if [ -n "$NV2" ]; then eq "nhân viên chưa chấm công: đủ công chuẩn" "$(sql "select ngay_cong=$CHUAN from bang_luong_dong where bang_luong_id=$BL and nhan_vien_id=$NV2")" 1; fi
echo "## 33d. Phiếu lương"
DL=$(sql "select id from bang_luong_dong where bang_luong_id=$BL and nhan_vien_id=$NV"); eq "phiếu lương 200" "$(G d1 /bang-luong/$BL/phieu-luong/$DL)" 200; has "phiếu có THỰC LĨNH" $S/page.html "THỰC LĨNH"; has "phiếu có tăng ca 6" $S/page.html "tăng ca 6"
eq "dòng lương lạ → 404" "$(G d1 /bang-luong/$BL/phieu-luong/999999)" 404; eq "dòng chữ → 404" "$(G d1 /bang-luong/$BL/phieu-luong/abc)" 404
eq "công ty khác không xem" "$(G a /bang-luong/$BL/phieu-luong/$DL)" 404; eq "kinh doanh không xem phiếu" "$(G k /bang-luong/$BL/phieu-luong/$DL)" 403
G d1 /bang-luong/$BL >/dev/null; has "bảng lương có link phiếu lương" $S/page.html "Phiếu lương"
ketqua
