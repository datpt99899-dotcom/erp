source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
UI=$(sql "select id from nguoi_dung where ten_dang_nhap='admin' and cong_ty_id=1"); KH=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); NCC=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_nha_cung_cap=1 order by id limit 1"); KHO=$(sql "select id from kho where cong_ty_id=1 and da_xoa=0 order by id limit 1")
MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1"); DV=$(sql "select don_vi_id from mat_hang where id=$MH"); MA=$(sql "select ma from mat_hang where id=$MH")
echo "## 23a. Lãi gộp trừ hàng trả"
sql "SET FOREIGN_KEY_CHECKS=0;
insert into tra_lai_hang_khach (cong_ty_id,so,ngay,chi_nhanh_id,kho_id,don_id,doi_tac_id,tong_tien_hang,tong_thue,da_ghi_so,nguoi_tao_id) values (1,'TLG1','2025-03-10',1,$KHO,1,$KH,2000000,0,1,$UI);"
TL=$(sql "select id from tra_lai_hang_khach where so='TLG1'")
sql "insert into tra_lai_hang_khach_dong (cong_ty_id,phieu_id,so_dong,don_dong_id,mat_hang_id,so_luong,thanh_tien,tien_thue) values (1,$TL,1,1,$MH,2,2000000,0); insert into so_kho (cong_ty_id,kho_id,mat_hang_id,ngay,loai_chung_tu,chung_tu_id,so_luong,gia_von) values (1,$KHO,$MH,'2025-03-10','tra_lai_hang_khach',$TL,2,600000)"
eq "báo cáo lãi gộp 200" "$(G d1 '/bao-cao/lai-gop?tu=2025-03-01&den=2025-03-31')" 200; T=$(text $S/page.html)
echo "$T" | grep -q "$MA" && ok "có dòng mặt hàng trả" 1 || ok "có dòng mặt hàng trả" 0
echo "$T" | grep -q "\-2.000.000\|-2,000,000" && ok "doanh thu âm 2 triệu" 1 || ok "doanh thu âm 2 triệu" 0
echo "$T" | grep -q "\-1.200.000\|-1,200,000" && ok "giá vốn âm 1,2 triệu" 1 || ok "giá vốn âm 1,2 triệu" 0
echo "## 23b. Tờ khai theo thuế suất (kỳ 08/2026)"
sql "insert into don_hang_khach (cong_ty_id,so,ngay,chi_nhanh_id,khach_hang_id,nguoi_phu_trach_id,trang_thai,tong_tien_hang,tong_chiet_khau,tong_thue,tong_thanh_toan,nguoi_tao_id) values (1,'TS1','2026-08-10',1,$KH,$UI,'dang_xu_ly',30000000,0,2600000,32600000,$UI)"
D=$(sql "select id from don_hang_khach where so='TS1'")
sql "insert into don_hang_khach_dong (cong_ty_id,don_hang_id,so_dong,mat_hang_id,so_luong,don_vi_id,don_gia,chiet_khau_phan_tram,thue_gtgt,thanh_tien) values (1,$D,1,$MH,10,$DV,1000000,0,10,10000000),(1,$D,2,$MH,20,$DV,1000000,0,8,20000000)"
DD1=$(sql "select min(id) from don_hang_khach_dong where don_hang_id=$D"); DD2=$(sql "select max(id) from don_hang_khach_dong where don_hang_id=$D")
sql "insert into tra_lai_hang_khach (cong_ty_id,so,ngay,chi_nhanh_id,kho_id,don_id,doi_tac_id,tong_tien_hang,tong_thue,da_ghi_so,nguoi_tao_id) values (1,'TLG2','2026-08-15',1,$KHO,$D,$KH,1000000,100000,1,$UI)"
TL2=$(sql "select id from tra_lai_hang_khach where so='TLG2'"); sql "insert into tra_lai_hang_khach_dong (cong_ty_id,phieu_id,so_dong,don_dong_id,mat_hang_id,so_luong,thanh_tien,tien_thue) values (1,$TL2,1,$DD1,$MH,1,1000000,100000)"
G d1 '/to-khai-thue?nam=2026&loai_ky=thang&ky=8'; T=$(text $S/page.html)
has "có phần phân tích thuế suất" $S/page.html "Phân tích theo thuế suất"
# 10%: 10.000.000-1.000.000 = 9.000.000 / thuế 900.000 ; 8%: 20.000.000 / 1.600.000
echo "$T" | grep -q "9[.,]000[.,]000" && ok "10%: tiền 9 triệu" 1 || ok "10%: tiền 9 triệu" 0
echo "$T" | grep -q "1[.,]600[.,]000" && ok "8%: thuế 1,6 triệu" 1 || ok "8%: thuế 1,6 triệu" 0
echo "$T" | grep -q "20[.,]000[.,]000" && ok "8%: tiền 20 triệu" 1 || ok "8%: tiền 20 triệu" 0
eq "excel có thuế suất" "$(curl -s -b $S/j_d1 "$B/to-khai-thue?nam=2026&loai_ky=thang&ky=8&xuat=1" | wc -c | awk '{print ($1>2000)?1:0}')" 1
echo "## 23c. Hóa đơn GTGT trừ hàng trả"
sql "update don_hang_khach set tong_tien_hang=30000000,tong_thue=2600000 where id=$D"
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D -d ngay=2026-11-17); eq "lập 303" "${r%%|*}" 303
H=$(sql "select max(id) from hoa_don_gtgt")
eq "dòng 1 còn 9" "$(sql "select so_luong from hoa_don_gtgt_dong where hoa_don_id=$H and so_dong=1")" 9.000; eq "dòng 1 thành tiền 9.000.000" "$(sql "select thanh_tien from hoa_don_gtgt_dong where hoa_don_id=$H and so_dong=1")" 9000000.00
eq "thuế tổng 900.000+1.600.000" "$(sql "select tong_thue from hoa_don_gtgt where id=$H")" 2500000.00; eq "thanh toán" "$(sql "select tong_thanh_toan from hoa_don_gtgt where id=$H")" 31500000.00
eq "ghi chú đã trừ" "$(sql "select count(*) from hoa_don_gtgt where id=$H and ghi_chu like '%trả lại%'")" 1
PL d1 /hoa-don-gtgt/$H /hoa-don-gtgt/$H/xoa >/dev/null
sql "update tra_lai_hang_khach_dong set so_luong=10 where phieu_id=$TL2 and don_dong_id=$DD1"; sql "insert into tra_lai_hang_khach_dong (cong_ty_id,phieu_id,so_dong,don_dong_id,mat_hang_id,so_luong,thanh_tien,tien_thue) values (1,$TL2,2,$DD2,$MH,20,1,0)"
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D -d ngay=2026-11-17); eq "trả hết thì không lập" "${r%%|*}" 303; eq "đã chuyển về trang tạo kèm lỗi" "$(sql "select count(*) from hoa_don_gtgt where don_hang_id=$D and da_xoa=0")" 0
echo "## 23d. Giá trị tồn kho đến ngày"
sql "create temporary table t_mh as select * from mat_hang where id=$MH; update t_mh set id=null, ma='TKX1', ten='Test ton den ngay'; insert into mat_hang select * from t_mh" 2>/dev/null || true
MX=$(sql "select id from mat_hang where ma='TKX1' and cong_ty_id=1"); echo "MX=$MX"
if [ -n "$MX" ]; then
sql "insert into so_kho (cong_ty_id,kho_id,mat_hang_id,ngay,loai_chung_tu,chung_tu_id,so_luong,gia_von) values (1,$KHO,$MX,'2024-01-05','phieu_kho',9001,10,100),(1,$KHO,$MX,'2024-01-10','phieu_kho',9002,10,200),(1,$KHO,$MX,'2024-02-01','phieu_xuat_kho',9003,-5,150),(1,$KHO,$MX,'2024-02-15','chi_phi_bo_sung',9004,0,10)"
MXA=$(sql "select ma from mat_hang where id=$MX")
G d1 '/bao-cao/gia-tri-ton-kho?den=2024-01-31'; T=$(text $S/page.html); echo "$T" | grep -q "$MXA" && ok "có mặt hàng" 1 || ok "có mặt hàng" 0; echo "$T" | grep -q "3[.,]000[.,]000\|3[.,]000 " && ok "31/01: 20 × 150 = 3000" 1 || ok "31/01: 20 × 150 = 3000" 0
G d1 '/bao-cao/gia-tri-ton-kho?den=2024-02-29'; T=$(text $S/page.html); echo "$T" | grep -q "2[.,]400" && ok "29/02: 15 × 160 = 2400" 1 || ok "29/02: 15 × 160 = 2400" 0
fi
G d1 '/bao-cao/gia-tri-ton-kho?den=rac'; eq "ngày rác không lỗi" "$?" 0
echo "## 23e. Chụp tồn khi đóng tháng"
sql "delete from ky_khoa_so where cong_ty_id=1"; sql "delete from ky_khoa_so_ton"
MD=$(sql "select min(ngay) from (select ngay from so_kho where cong_ty_id=1 union select '2026-10-15') x"); echo "min=$MD"
G d1 /dong-thang; has "trang đóng tháng 200" $S/page.html "Đóng"
ketqua
