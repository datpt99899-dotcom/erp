source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
UI=$(sql "select id from nguoi_dung where ten_dang_nhap='admin' and cong_ty_id=1"); NCC=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_nha_cung_cap=1 order by id limit 1"); KHO=$(sql "select id from kho where cong_ty_id=1 and da_xoa=0 order by id limit 1")
M1=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1"); M2=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1 offset 1")
echo "M1=$M1 M2=$M2 KHO=$KHO"
sql "SET FOREIGN_KEY_CHECKS=0; insert into hoa_don_nhan_hang (cong_ty_id,so,ngay,chi_nhanh_id,kho_id,don_id,nha_cung_cap_id,tong_tien_hang,tong_thue,da_ghi_so,nguoi_tao_id) values (1,'HNHX1','2026-11-10',1,$KHO,1,$NCC,10000000,0,1,$UI),(1,'HNHX2','2026-11-10',1,$KHO,1,$NCC,1,0,0,$UI);
 insert into ton_kho (cong_ty_id,kho_id,mat_hang_id,so_luong,gia_von) values (1,$KHO,$M1,100,1000),(1,$KHO,$M2,50,2000) on duplicate key update so_luong=100, gia_von=if(mat_hang_id=$M1,1000,2000);"
HD=$(sql "select id from hoa_don_nhan_hang where so='HNHX1'"); HD2=$(sql "select id from hoa_don_nhan_hang where so='HNHX2'")
sql "update ton_kho set so_luong=100, gia_von=1000 where kho_id=$KHO and mat_hang_id=$M1; update ton_kho set so_luong=50, gia_von=2000 where kho_id=$KHO and mat_hang_id=$M2"
sql "insert into hoa_don_nhan_hang_dong (cong_ty_id,phieu_id,so_dong,don_dong_id,mat_hang_id,so_luong,thanh_tien) values (1,$HD,1,1,$M1,100,6000000),(1,$HD,2,1,$M2,50,4000000)"
gv(){ sql "select gia_von from ton_kho where kho_id=$KHO and mat_hang_id=$1"; }
echo "## 22a. Lập"
eq "ds 200" "$(G d1 /chi-phi-bo-sung)" 200; eq "form 200" "$(G d1 /chi-phi-bo-sung/tao-moi)" 200; has "form có HNHX1" $S/page.html "HNHX1"; hasnt "không có hóa đơn nháp" $S/page.html "HNHX2"
cp(){ PL d1 /chi-phi-bo-sung/tao-moi /chi-phi-bo-sung/tao-moi -d hoa_don_id="$1" -d ngay=2026-11-16 -d ten_chi_phi="$2" -d so_tien="$3" -d cach_phan_bo="$4"; }
r=$(cp $HD2 "Cuoc" 1000 gia_tri); eq "hóa đơn nháp bị từ chối" "${r%%|*}" 200
r=$(cp $HD "" 1000 gia_tri); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(cp $HD "Cuoc" 0 gia_tri); eq "số tiền 0 bị từ chối" "${r%%|*}" 200
r=$(cp $HD "Cuoc" abc gia_tri); eq "số tiền rác bị từ chối" "${r%%|*}" 200
r=$(cp $HD "Cuoc" 1000 xyz); eq "cách sai bị từ chối" "${r%%|*}" 200
eq "chưa tạo" "$(sql "select count(*) from chi_phi_bo_sung")" 0
r=$(cp $HD "Cước vận chuyển" 1,000,000 gia_tri); eq "tạo 303" "${r%%|*}" 303
C=$(sql "select max(id) from chi_phi_bo_sung"); eq "nháp, số tiền" "$(sql "select concat(da_ghi_so,so_tien) from chi_phi_bo_sung where id=$C")" "01000000.00"
eq "xem nháp 200" "$(G d1 /chi-phi-bo-sung/$C)" 200; has "xem trước 600.000" $S/page.html "600,000\|600.000"
eq "giá vốn chưa đổi" "$(gv $M1)" 1000.0000
echo "## 22b. Ghi sổ theo giá trị"
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/ghi-so >/dev/null; eq "ghi sổ" "$(sql "select da_ghi_so from chi_phi_bo_sung where id=$C")" 1
eq "M1 nhận 600.000" "$(sql "select so_tien from chi_phi_bo_sung_dong where chi_phi_id=$C and mat_hang_id=$M1")" 600000.00; eq "M2 nhận 400.000" "$(sql "select so_tien from chi_phi_bo_sung_dong where chi_phi_id=$C and mat_hang_id=$M2")" 400000.00
eq "M1 giá vốn 1000 + 6000 = 7000" "$(gv $M1)" 7000.0000; eq "M2 giá vốn 2000 + 8000 = 10000" "$(gv $M2)" 10000.0000
eq "ghi sổ kho 2 dòng điều chỉnh" "$(sql "select count(*) from so_kho where loai_chung_tu='chi_phi_bo_sung' and chung_tu_id=$C and so_luong=0")" 2
eq "thẻ kho 200" "$(G d1 /ton-kho/$M1/the-kho)" 200; has "thẻ kho hiện chi phí bổ sung" $S/page.html "Chi phí bổ sung"
eq "tồn không đổi" "$(sql "select so_luong from ton_kho where kho_id=$KHO and mat_hang_id=$M1")" 100.000
eq "không sửa khi đã ghi sổ" "$(G d1 /chi-phi-bo-sung/$C/sua)" 303
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/xoa >/dev/null; eq "không xóa khi đã ghi sổ" "$(sql "select da_xoa from chi_phi_bo_sung where id=$C")" 0
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/ghi-so >/dev/null; eq "ghi sổ lần 2 không cộng đôi" "$(gv $M1)" 7000.0000
echo "## 22c. Chặn bỏ ghi sổ hóa đơn gốc, bỏ ghi sổ chi phí"
PL d1 /hoa-don-nhan-hang/$HD /hoa-don-nhan-hang/$HD/bo-ghi-so >/dev/null; eq "hóa đơn gốc không bỏ ghi sổ được" "$(sql "select da_ghi_so from hoa_don_nhan_hang where id=$HD")" 1
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/bo-ghi-so >/dev/null; eq "bỏ ghi sổ" "$(sql "select da_ghi_so from chi_phi_bo_sung where id=$C")" 0
eq "xóa dòng điều chỉnh kho" "$(sql "select count(*) from so_kho where loai_chung_tu='chi_phi_bo_sung' and chung_tu_id=$C")" 0
eq "M1 về 1000" "$(gv $M1)" 1000.0000; eq "M2 về 2000" "$(gv $M2)" 2000.0000; eq "xóa dòng phân bổ" "$(sql "select count(*) from chi_phi_bo_sung_dong where chi_phi_id=$C")" 0
echo "## 22d. Sửa, phân bổ theo số lượng, làm tròn"
PV=$(sql "select phien_ban from chi_phi_bo_sung where id=$C")
r=$(PL d1 /chi-phi-bo-sung/$C/sua /chi-phi-bo-sung/$C/sua -d phien_ban=$PV -d ngay=2026-11-16 -d ten_chi_phi=Boc -d so_tien=1000 -d cach_phan_bo=so_luong); eq "sửa 303" "${r%%|*}" 303
r=$(PL d1 /chi-phi-bo-sung/$C/sua /chi-phi-bo-sung/$C/sua -d phien_ban=$PV -d ngay=2026-11-16 -d ten_chi_phi=Cu -d so_tien=5 -d cach_phan_bo=gia_tri); eq "phiên bản cũ bị từ chối" "${r%%|*}" 200
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/ghi-so >/dev/null
# 1000 chia theo SL 100:50 => 666,67 và 333,33 ; M1 +6,6667 ; M2 +6,6667
eq "SL: M1 666.67" "$(sql "select so_tien from chi_phi_bo_sung_dong where chi_phi_id=$C and mat_hang_id=$M1")" 666.67; eq "SL: M2 333.33" "$(sql "select so_tien from chi_phi_bo_sung_dong where chi_phi_id=$C and mat_hang_id=$M2")" 333.33
eq "tổng phân bổ = 1000" "$(sql "select sum(so_tien) from chi_phi_bo_sung_dong where chi_phi_id=$C")" 1000.00
eq "M1 giá vốn 1006.6667" "$(gv $M1)" 1006.6667
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/bo-ghi-so >/dev/null; eq "hoàn M1" "$(gv $M1)" 1000.0000
echo "## 22e. Hết tồn, khóa sổ"
sql "update ton_kho set so_luong=0 where kho_id=$KHO and mat_hang_id=$M2"
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/ghi-so >/dev/null; eq "hết tồn M2 thì không ghi sổ" "$(sql "select da_ghi_so from chi_phi_bo_sung where id=$C")" 0; eq "không để lại dòng nửa chừng" "$(sql "select count(*) from chi_phi_bo_sung_dong where chi_phi_id=$C")" 0; eq "M1 không bị đổi" "$(gv $M1)" 1000.0000
sql "update ton_kho set so_luong=50 where kho_id=$KHO and mat_hang_id=$M2"
sql "insert into ky_khoa_so (cong_ty_id,nam,thang,da_dong) values (1,2026,11,1) on duplicate key update da_dong=1"
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/ghi-so >/dev/null; eq "tháng đóng chặn ghi sổ" "$(sql "select da_ghi_so from chi_phi_bo_sung where id=$C")" 0
sql "update ky_khoa_so set da_dong=0 where nam=2026 and thang=11"
echo "## 22f. Phân quyền, công ty khác"
eq "kinhdoanh 403" "$(G k /chi-phi-bo-sung)" 403
eq "abc ds 200" "$(G a /chi-phi-bo-sung)" 200; hasnt "abc không thấy chi phí demo" $S/page.html "Boc"
eq "abc 404 xem" "$(G a /chi-phi-bo-sung/$C)" 404
PL a /chi-phi-bo-sung /chi-phi-bo-sung/$C/ghi-so >/dev/null; eq "abc không ghi sổ được" "$(sql "select da_xoa+da_ghi_so from chi_phi_bo_sung where id=$C")" 0
G a /chi-phi-bo-sung/tao-moi; hasnt "abc không thấy hóa đơn demo" $S/page.html "HNHX1"
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/chi-phi-bo-sung/$C/ghi-so)" 419
PL d1 /chi-phi-bo-sung/$C /chi-phi-bo-sung/$C/xoa >/dev/null; eq "xóa nháp" "$(sql "select da_xoa from chi_phi_bo_sung where id=$C")" 1
G d1 /; has "menu" $S/page.html "/chi-phi-bo-sung"
ketqua
