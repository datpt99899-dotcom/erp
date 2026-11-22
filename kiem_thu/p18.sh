source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
echo "## 18a. Thông số và nhân viên"
eq "thông số 200" "$(G d1 /thong-so-luong)" 200; has "mặc định 15.500.000" $S/page.html "15500000"
r=$(PL d1 /thong-so-luong /thong-so-luong -d ngay_cong_chuan=26 -d giam_tru_ban_than=abc -d giam_tru_phu_thuoc=6200000 -d ty_le_bh=10.5 -d tran_bh=50600000); eq "thông số sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /thong-so-luong /thong-so-luong -d ngay_cong_chuan=26 -d giam_tru_ban_than=15500000 -d giam_tru_phu_thuoc=6200000 -d ty_le_bh=10.5 -d tran_bh=50600000); eq "lưu thông số 303" "${r%%|*}" 303
eq "DS nhân viên 200" "$(G d1 /nhan-vien)" 200; eq "form 200" "$(G d1 /nhan-vien/tao-moi)" 200
nv(){ PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi -d ho_ten="$1" -d chi_nhanh_id=1 -d luong_co_ban="$2" -d phu_cap="$3" -d so_nguoi_phu_thuoc=$4 -d dong_bao_hiem=$5 -d dang_lam=1 >/dev/null; }
nv "Nguyễn Văn A" 20,000,000 2,000,000 1 1; nv "Trần Thị B" 10000000 0 0 0; nv "Lê Văn C" 50000000 0 0 1; nv "Phạm Đã Nghỉ" 9000000 0 0 1
sql "update nhan_vien set dang_lam=0 where ho_ten='Phạm Đã Nghỉ'"
eq "4 nhân viên" "$(sql "select count(*) from nhan_vien where cong_ty_id=1")" 4; eq "mã tự sinh" "$(sql "select ma from nhan_vien where ho_ten='Nguyễn Văn A'")" "$(sql "select ma from nhan_vien where ho_ten='Nguyễn Văn A'")"
eq "lương có dấu phẩy lưu đúng" "$(sql "select luong_co_ban from nhan_vien where ho_ten='Nguyễn Văn A'")" 20000000.00
r=$(PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi -d ho_ten="" -d chi_nhanh_id=1); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi -d ho_ten=x -d chi_nhanh_id=999); eq "chi nhánh sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi -d ho_ten=x -d chi_nhanh_id=1 -d luong_co_ban=-5); eq "lương âm bị từ chối" "${r%%|*}" 200
r=$(PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi -d ho_ten=x -d chi_nhanh_id=1 -d so_nguoi_phu_thuoc=99); eq "phụ thuộc 99 bị từ chối" "${r%%|*}" 200
G d1 "/nhan-vien?tt=dang_lam"; hasnt "lọc đang làm bỏ người nghỉ" $S/page.html "Phạm Đã Nghỉ"; has "còn người đang làm" $S/page.html "Nguyễn Văn A"
echo "## 18b. Bảng lương và thuế"
eq "ds 200" "$(G d1 /bang-luong)" 200; eq "form 200" "$(G d1 /bang-luong/tao-moi)" 200
r=$(PL d1 /bang-luong/tao-moi /bang-luong/tao-moi -d thang=13 -d nam=2026 -d chi_nhanh_id=1); eq "tháng 13 bị từ chối" "${r%%|*}" 200
r=$(PL d1 /bang-luong/tao-moi /bang-luong/tao-moi -d thang=8 -d nam=2026 -d chi_nhanh_id=999); eq "chi nhánh sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /bang-luong/tao-moi /bang-luong/tao-moi -d thang=8 -d nam=2026 -d chi_nhanh_id=1); eq "tạo bảng lương 303" "${r%%|*}" 303
L=$(sql "select max(id) from bang_luong"); eq "3 dòng (bỏ người nghỉ)" "$(sql "select count(*) from bang_luong_dong where bang_luong_id=$L")" 3
r=$(PL d1 /bang-luong/tao-moi /bang-luong/tao-moi -d thang=8 -d nam=2026 -d chi_nhanh_id=1); eq "trùng kỳ bị từ chối" "${r%%|*}" 200
IA=$(sql "select id from bang_luong_dong where bang_luong_id=$L and ho_ten='Nguyễn Văn A'"); IB=$(sql "select id from bang_luong_dong where bang_luong_id=$L and ho_ten='Trần Thị B'"); IC=$(sql "select id from bang_luong_dong where bang_luong_id=$L and ho_ten='Lê Văn C'")
eq "form nhập 200" "$(G d1 /bang-luong/$L/sua)" 200
PV=$(sql "select phien_ban from bang_luong where id=$L")
r=$(PL d1 /bang-luong/$L/sua /bang-luong/$L/sua -g -d phien_ban=$PV -d "dong[$IA][ngay_cong]=40" -d "dong[$IA][thuong]=0" -d "dong[$IA][khau_tru_khac]=0"); eq "ngày công 40 bị từ chối" "${r%%|*}" 200
r=$(PL d1 /bang-luong/$L/sua /bang-luong/$L/sua -g -d phien_ban=$PV -d "dong[$IA][ngay_cong]=26" -d "dong[$IA][thuong]=-1" ); eq "thưởng âm bị từ chối" "${r%%|*}" 200
r=$(PL d1 /bang-luong/$L/sua /bang-luong/$L/sua -g -d phien_ban=$PV -d "dong[$IA][ngay_cong]=26" -d "dong[$IA][thuong]=3,000,000" -d "dong[$IA][khau_tru_khac]=100000" -d "dong[$IB][ngay_cong]=13" -d "dong[$IB][thuong]=0" -d "dong[$IB][khau_tru_khac]=0" -d "dong[$IC][ngay_cong]=26" -d "dong[$IC][thuong]=0" -d "dong[$IC][khau_tru_khac]=0"); eq "lưu 303" "${r%%|*}" 303
d(){ sql "select $2 from bang_luong_dong where id=$1"; }
eq "A: lương theo công 20.000.000" "$(d $IA luong_theo_cong)" 20000000.00; eq "A: tổng thu nhập 25.000.000" "$(d $IA tong_thu_nhap)" 25000000.00; eq "A: BH 2.100.000" "$(d $IA bh_nv)" 2100000.00
eq "A: TN tính thuế 1.200.000" "$(d $IA thu_nhap_tinh_thue)" 1200000.00; eq "A: thuế 60.000" "$(d $IA thue_tncn)" 60000.00; eq "A: thực lĩnh 22.740.000" "$(d $IA thuc_linh)" 22740000.00
eq "B: nửa công 5.000.000" "$(d $IB luong_theo_cong)" 5000000.00; eq "B: không BH" "$(d $IB bh_nv)" 0.00; eq "B: không thuế" "$(d $IB thue_tncn)" 0.00; eq "B: thực lĩnh 5.000.000" "$(d $IB thuc_linh)" 5000000.00
eq "C: BH 5.250.000" "$(d $IC bh_nv)" 5250000.00; eq "C: thuế 5 bậc 2.425.000" "$(d $IC thue_tncn)" 2425000.00; eq "C: thực lĩnh 42.325.000" "$(d $IC thuc_linh)" 42325000.00
eq "tổng thu nhập 80.000.000" "$(sql "select tong_thu_nhap from bang_luong where id=$L")" 80000000.00; eq "tổng BH 7.350.000" "$(sql "select tong_bh from bang_luong where id=$L")" 7350000.00
eq "tổng thuế 2.485.000" "$(sql "select tong_thue from bang_luong where id=$L")" 2485000.00; eq "tổng thực lĩnh 70.065.000" "$(sql "select tong_thuc_linh from bang_luong where id=$L")" 70065000.00
r=$(PL d1 /bang-luong/$L/sua /bang-luong/$L/sua -g -d phien_ban=$PV -d "dong[$IA][ngay_cong]=1"); eq "phiên bản cũ bị từ chối" "${r%%|*}" 200
G d1 /bang-luong/$L; eq "xem 200" "$?" 0; has "xem có tên" $S/page.html "Lê Văn C"
eq "excel bảng lương" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/bang-luong/$L?xuat=1" | grep -ci spreadsheetml)" 1
echo "## 18c. Biểu thuế cũ (trước 01/07/2026)"
PL d1 /bang-luong/tao-moi /bang-luong/tao-moi -d thang=5 -d nam=2026 -d chi_nhanh_id=1 >/dev/null; L5=$(sql "select max(id) from bang_luong"); eq "bảng 5/2026" "$(sql "select thang from bang_luong where id=$L5")" 5
eq "C tháng 5: thuế 7 bậc 4.200.000" "$(sql "select thue_tncn from bang_luong_dong where bang_luong_id=$L5 and ho_ten='Lê Văn C' and ngay_cong=26")" 4200000.00
echo "## 18d. Ghi sổ, phiếu chi lương"
G d1 /bang-luong/$L/sua; PL d1 /bang-luong/$L /bang-luong/$L/ghi-so >/dev/null; eq "ghi sổ" "$(sql "select da_ghi_so from bang_luong where id=$L")" 1
eq "đã ghi sổ không sửa được (303 về xem)" "$(G d1 /bang-luong/$L/sua)" 303
r=$(PL d1 /bang-luong/$L/xoa /bang-luong/$L/xoa); eq "không xóa bảng đã ghi sổ" "$(sql "select da_xoa from bang_luong where id=$L")" 0
QUY=$(sql "select id from tai_khoan_quy where cong_ty_id=1 and dang_hoat_dong=1 order by thu_tu limit 1")
PL d1 /bang-luong/$L /bang-luong/$L/phieu-chi >/dev/null; eq "thiếu quỹ không tạo phiếu chi" "$(sql "select ifnull(phieu_chi_id,0) from bang_luong where id=$L")" 0
PL d1 /bang-luong/$L /bang-luong/$L/phieu-chi -d tai_khoan_id=$QUY >/dev/null; PC=$(sql "select phieu_chi_id from bang_luong where id=$L"); eq "tạo phiếu chi nháp" "$(sql "select concat(loai,da_ghi_so,so_tien) from phieu_thu_chi where id=$PC")" "chi070065000.00"
eq "diễn giải chi lương" "$(sql "select dien_giai from phieu_thu_chi where id=$PC" | grep -c "Chi lương tháng 8/2026")" 1
PL d1 /bang-luong/$L /bang-luong/$L/phieu-chi -d tai_khoan_id=$QUY >/dev/null; eq "không tạo phiếu chi thứ hai" "$(sql "select count(*) from phieu_thu_chi where dien_giai like 'Chi lương tháng 8/2026%'")" 1
PL d1 /bang-luong/$L /bang-luong/$L/bo-ghi-so >/dev/null; eq "có phiếu chi thì không bỏ ghi sổ" "$(sql "select da_ghi_so from bang_luong where id=$L")" 1
G d1 /bang-luong/$L; has "xem hiện số phiếu chi" $S/page.html "/phieu-thu-chi/$PC"
sql "update tai_khoan_quy set so_du_dau=500000000 where id=$QUY"; SD0=500000000
PL d1 /phieu-thu-chi/$PC /phieu-thu-chi/$PC/ghi-so >/dev/null; eq "ghi sổ phiếu chi" "$(sql "select da_ghi_so from phieu_thu_chi where id=$PC")" 1
PL d1 /phieu-thu-chi/$PC /phieu-thu-chi/$PC/bo-ghi-so >/dev/null; PL d1 /phieu-thu-chi/$PC /phieu-thu-chi/$PC/xoa >/dev/null; eq "xóa phiếu chi nháp" "$(sql "select da_xoa from phieu_thu_chi where id=$PC")" 1
PL d1 /bang-luong/$L /bang-luong/$L/bo-ghi-so >/dev/null; eq "hết phiếu chi thì bỏ ghi sổ được" "$(sql "select da_ghi_so from bang_luong where id=$L")" 0; eq "xóa liên kết phiếu chi" "$(sql "select ifnull(phieu_chi_id,0) from bang_luong where id=$L")" 0
PL d1 /bang-luong/$L /bang-luong/$L/ghi-so >/dev/null
echo "## 18e. Đóng tháng, thông số chụp lại"
sql "insert into ky_khoa_so (cong_ty_id,nam,thang,da_dong) values (1,2026,5,1)"
PL d1 /bang-luong/$L5 /bang-luong/$L5/ghi-so >/dev/null; eq "tháng đã đóng chặn ghi sổ bảng lương" "$(sql "select da_ghi_so from bang_luong where id=$L5")" 0
sql "update ky_khoa_so set da_dong=0 where nam=2026 and thang=5"
PL d1 /thong-so-luong /thong-so-luong -d ngay_cong_chuan=22 -d giam_tru_ban_than=1 -d giam_tru_phu_thuoc=1 -d ty_le_bh=10.5 -d tran_bh=50600000 >/dev/null
eq "bảng cũ giữ thông số lúc tạo" "$(sql "select concat(ngay_cong_chuan,'/',giam_tru_ban_than) from bang_luong where id=$L")" "26.00/15500000.00"
echo "## 18f. Nhân viên đã vào bảng lương, phân quyền, công ty khác"
PL d1 /nhan-vien /nhan-vien/$(sql "select id from nhan_vien where ho_ten='Lê Văn C'")/xoa >/dev/null; eq "không xóa nhân viên đã có trong bảng lương" "$(sql "select da_xoa from nhan_vien where ho_ten='Lê Văn C'")" 0
eq "kinh doanh 403 nhân viên" "$(G k /nhan-vien)" 403; eq "kinh doanh 403 bảng lương" "$(G k /bang-luong)" 403; eq "kinh doanh 403 thông số" "$(G k /thong-so-luong)" 403
eq "abc không thấy bảng lương demo 404" "$(G a /bang-luong/$L)" 404; G a /nhan-vien; hasnt "abc ds không lộ nhân viên" $S/page.html "Nguyễn Văn A"
PL a /bang-luong /bang-luong/$L/ghi-so >/dev/null; PL a /bang-luong /bang-luong/$L/bo-ghi-so >/dev/null; eq "abc không đổi được trạng thái" "$(sql "select da_ghi_so from bang_luong where id=$L")" 1
eq "abc: thông số riêng" "$(G a /thong-so-luong)" 200; has "abc thông số mặc định" $S/page.html "26"
r=$(PL a /bang-luong/tao-moi /bang-luong/tao-moi -d thang=8 -d nam=2026 -d chi_nhanh_id=1); eq "abc không tạo bảng cho chi nhánh demo" "${r%%|*}" 200
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/bang-luong/$L/ghi-so)" 419
G d1 /; has "menu Bảng lương" $S/page.html "/bang-luong"; has "menu Nhân viên" $S/page.html "/nhan-vien"
ketqua
