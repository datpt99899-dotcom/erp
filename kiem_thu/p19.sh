source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
echo "## 19a. Tờ khai GTGT"
UID1=$(sql "select id from nguoi_dung where ten_dang_nhap='admin' and cong_ty_id=1")
sql "SET FOREIGN_KEY_CHECKS=0;
insert into don_hang_khach (cong_ty_id,so,ngay,chi_nhanh_id,khach_hang_id,nguoi_phu_trach_id,trang_thai,tong_tien_hang,tong_chiet_khau,tong_thue,nguoi_tao_id) values
 (1,'T1','2026-09-10',1,1,$UID1,'dang_xu_ly',100000000,10000000,9000000,$UID1),
 (1,'T2','2026-09-11',1,1,$UID1,'nhap',50000000,0,5000000,$UID1),
 (1,'T3','2026-09-12',1,1,$UID1,'da_huy',50000000,0,5000000,$UID1),
 (1,'T4','2026-10-05',1,1,$UID1,'dang_xu_ly',20000000,0,2000000,$UID1);
insert into tra_lai_hang_khach (cong_ty_id,so,ngay,chi_nhanh_id,kho_id,don_id,doi_tac_id,tong_tien_hang,tong_chiet_khau,tong_thue,da_ghi_so,nguoi_tao_id) values
 (1,'TK1','2026-09-15',1,1,1,1,10000000,0,1000000,1,$UID1),(1,'TK2','2026-09-16',1,1,1,1,5000000,0,500000,0,$UID1);
insert into hoa_don_nhan_hang (cong_ty_id,so,ngay,chi_nhanh_id,kho_id,don_id,nha_cung_cap_id,tong_tien_hang,tong_chiet_khau,tong_thue,da_ghi_so,nguoi_tao_id) values
 (1,'M1','2026-09-20',1,1,1,1,60000000,0,6000000,1,$UID1),(1,'M2','2026-09-21',1,1,1,1,30000000,0,3000000,0,$UID1);
insert into tra_lai_hang_ncc (cong_ty_id,so,ngay,chi_nhanh_id,kho_id,don_id,doi_tac_id,tong_tien_hang,tong_chiet_khau,tong_thue,da_ghi_so,nguoi_tao_id) values
 (1,'N1','2026-09-25',1,1,1,1,10000000,0,1000000,1,$UID1);"
eq "tờ khai 200" "$(G d1 '/to-khai-thue?nam=2026&loai_ky=thang&ky=9')" 200
T=$(text $S/page.html)
# ra: 9.000.000 - 1.000.000 = 8.000.000 ; vào: 6.000.000 - 1.000.000 = 5.000.000 ; phải nộp 3.000.000
echo "$T" | grep -q "8,000,000\|8.000.000" && ok "đầu ra 8 triệu" 1 || ok "đầu ra 8 triệu" 0
echo "$T" | grep -q "5,000,000\|5.000.000" && ok "đầu vào 5 triệu" 1 || ok "đầu vào 5 triệu" 0
echo "$T" | grep -q "3,000,000\|3.000.000" && ok "phải nộp 3 triệu" 1 || ok "phải nộp 3 triệu" 0
G d1 '/to-khai-thue?nam=2026&loai_ky=quy&ky=3'; T=$(text $S/page.html); echo "$T" | grep -q "Kỳ từ" && ok "quý hiển thị khoảng" 1 || ok "quý hiển thị khoảng" 0
eq "tháng 13 không lỗi" "$(G d1 '/to-khai-thue?nam=2026&loai_ky=thang&ky=13')" 200
eq "rác không lỗi" "$(G d1 '/to-khai-thue?nam=abc&ky=-5&loai_ky=x')" 200
eq "excel tờ khai" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/to-khai-thue?nam=2026&ky=9&xuat=1" | grep -ci spreadsheetml)" 1
echo "## 19b. Nộp thuế"
eq "ds 200" "$(G d1 /nop-thue)" 200; eq "form 200" "$(G d1 '/nop-thue/tao-moi?loai_thue=gtgt&nam=2026&thang=9')" 200
has "gợi ý số tiền 3.000.000" $S/page.html 'value="3000000"'
QUY=$(sql "select id from tai_khoan_quy where cong_ty_id=1 and dang_hoat_dong=1 order by thu_tu limit 1"); sql "update tai_khoan_quy set so_du_dau=500000000 where id=$QUY"
np(){ PL d1 /nop-thue/tao-moi /nop-thue/tao-moi -d loai_thue="$1" -d ngay=2026-11-15 -d thang="$2" -d nam=2026 -d so_tien="$3" -d tai_khoan_id="$4" -d chi_nhanh_id="$5" -d ghi_chu=kiem_thu; }
r=$(np gtgt 9 0 $QUY 1); eq "số tiền 0 bị từ chối" "${r%%|*}" 200
r=$(np gtgt 13 1000 $QUY 1); eq "tháng 13 bị từ chối" "${r%%|*}" 200
r=$(np gtgt 9 1000 "" 1); eq "thiếu quỹ bị từ chối" "${r%%|*}" 200
r=$(np gtgt 9 1000 $QUY 999); eq "chi nhánh sai bị từ chối" "${r%%|*}" 200
r=$(np xyz 9 1000 $QUY 1); eq "loại thuế sai bị từ chối" "${r%%|*}" 200
eq "chưa tạo gì" "$(sql "select count(*) from nop_thue")" 0
r=$(np gtgt 9 3,000,000 $QUY 1); eq "tạo 303" "${r%%|*}" 303
NT=$(sql "select max(id) from nop_thue"); PC=$(sql "select phieu_chi_id from nop_thue where id=$NT")
eq "có số chứng từ" "$(sql "select count(*) from nop_thue where id=$NT and so<>''")" 1
eq "phiếu chi nháp đúng" "$(sql "select concat(loai,da_ghi_so,so_tien) from phieu_thu_chi where id=$PC")" "chi03000000.00"
G d1 '/to-khai-thue?nam=2026&ky=9'; T=$(text $S/page.html); echo "$T" | grep -q "Lập khoản nộp" && ok "còn nút lập khoản nộp vì chưa ghi sổ" 1 || ok "còn nút lập khoản nộp vì chưa ghi sổ" 0
eq "ds hiện chưa nộp" "$(G d1 '/nop-thue?tt=chua_nop')" 200; has "ds có khoản" $S/page.html "Chưa nộp"
PL d1 /phieu-thu-chi/$PC /phieu-thu-chi/$PC/ghi-so >/dev/null; eq "ghi sổ phiếu chi" "$(sql "select da_ghi_so from phieu_thu_chi where id=$PC")" 1
G d1 '/nop-thue?tt=da_nop'; has "lọc đã nộp" $S/page.html "Đã nộp"
G d1 '/to-khai-thue?nam=2026&ky=9'; T=$(text $S/page.html); echo "$T" | grep -q "Lập khoản nộp" && ok "hết nút khi đã nộp đủ" 0 || ok "hết nút khi đã nộp đủ" 1
r=$(PL d1 /nop-thue /nop-thue/$NT/xoa); eq "không xóa khi phiếu chi đã ghi sổ" "$(sql "select da_xoa from nop_thue where id=$NT")" 0
PL d1 /phieu-thu-chi/$PC /phieu-thu-chi/$PC/bo-ghi-so >/dev/null
PL d1 /nop-thue /nop-thue/$NT/xoa >/dev/null; eq "xóa khi phiếu chi nháp" "$(sql "select da_xoa from nop_thue where id=$NT")" 1; eq "phiếu chi cũng xóa" "$(sql "select da_xoa from phieu_thu_chi where id=$PC")" 1
echo "## 19c. TNCN từ bảng lương, khóa sổ"
sql "insert into bang_luong (cong_ty_id,so,thang,nam,chi_nhanh_id,tong_thue,da_ghi_so,ngay_cong_chuan,giam_tru_ban_than,giam_tru_phu_thuoc,ty_le_bh,tran_bh) values (1,'BLT1',9,2026,1,2485000,1,26,15500000,6200000,10.5,50600000)" 2>&1 | head -2
G d1 '/to-khai-thue?nam=2026&ky=9'; T=$(text $S/page.html); echo "$T" | grep -q "2,485,000\|2.485.000" && ok "TNCN 2.485.000 từ bảng lương" 1 || ok "TNCN 2.485.000 từ bảng lương" 0
echo "## 19d. Phân quyền và công ty khác"
eq "kinhdoanh 403 tờ khai" "$(G k /to-khai-thue)" 403; eq "kinhdoanh 403 nộp thuế" "$(G k /nop-thue)" 403
eq "abc ds 200" "$(G a /nop-thue)" 200; hasnt "abc không thấy dữ liệu demo" $S/page.html "kiem_thu"
G a '/to-khai-thue?nam=2026&ky=9'; T=$(text $S/page.html); echo "$T" | grep -q "8,000,000\|2,485,000" && ok "abc không thấy số liệu demo" 0 || ok "abc không thấy số liệu demo" 1
r=$(PL d1 /nop-thue/tao-moi /nop-thue/tao-moi -d loai_thue=tncn -d ngay=2026-11-15 -d thang=9 -d nam=2026 -d so_tien=1000 -d tai_khoan_id=$QUY -d chi_nhanh_id=1); np2=$(sql "select max(id) from nop_thue"); PL a /nop-thue /nop-thue/$np2/xoa >/dev/null; eq "abc không xóa được của demo" "$(sql "select da_xoa from nop_thue where id=$np2")" 0
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/nop-thue/$np2/xoa)" 419
G d1 /; has "menu Tờ khai thuế" $S/page.html "/to-khai-thue"; has "menu Nộp thuế" $S/page.html "/nop-thue"
ketqua
