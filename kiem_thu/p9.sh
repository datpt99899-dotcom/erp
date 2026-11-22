source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
HN=$(date +%F); DN d1 demo admin 'Demo@12345' >/dev/null
sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang,la_nha_cung_cap,dang_hoat_dong) values (1,'KH9','Khách Trả Hàng',1,0,1),(1,'NCC9','NCC Trả Hàng',0,1,1); insert into mat_hang (cong_ty_id,ma,ten,don_vi_id,loai,gia_ban,gia_mua,dang_hoat_dong) values (1,'SPT1','Hàng thử',1,'hang_hoa',200,100,1)"
KH=$(sql "select id from doi_tac where ma='KH9'"); NC=$(sql "select id from doi_tac where ma='NCC9'"); MH=$(sql "select id from mat_hang where ma='SPT1'")
sql "update tai_khoan_quy set so_du_dau=100000 where id=1"
T(){ sql "select coalesce(sum(so_luong),0) from ton_kho where mat_hang_id=$MH"; }
echo "## 9a. Mua hàng"
PL d1 /don-dat-ncc/tao-moi /don-dat-ncc/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d nha_cung_cap_id=$NC -d kho_id=1 -d nguoi_phu_trach_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=10" -d "dong[0][don_gia]=100" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
ID=$(sql "select max(id) from don_dat_ncc"); eq "đơn nháp" "$(sql "select trang_thai from don_dat_ncc where id=$ID")" nhap
PL d1 /don-dat-ncc/$ID /don-dat-ncc/$ID/xac-nhan >/dev/null; L=$(sql "select id from don_dat_ncc_dong where don_id=$ID")
rn(){ PL d1 "/hoa-don-nhan-hang/tao-moi?don_id=$ID" "/hoa-don-nhan-hang/tao-moi?don_id=$ID" -g -d ngay=$HN -d kho_id=1 -d "sl[$L]=$1" >/dev/null; sql "select max(id) from hoa_don_nhan_hang"; }
n0=$(sql "select count(*) from hoa_don_nhan_hang"); rn 11 >/dev/null; eq "nhận quá bị chặn" "$(sql 'select count(*) from hoa_don_nhan_hang')" $n0
H1=$(rn 4); PL d1 /hoa-don-nhan-hang/$H1 /hoa-don-nhan-hang/$H1/ghi-so >/dev/null; eq "tồn +4" "$(T)" 4.000; eq "một phần" "$(sql "select tinh_trang_nhan from don_dat_ncc where id=$ID")" mot_phan
PL d1 /hoa-don-nhan-hang/$H1 /hoa-don-nhan-hang/$H1/ghi-so >/dev/null; eq "ghi 2 lần không cộng đôi" "$(T)" 4.000
H2=$(rn 6); PL d1 /hoa-don-nhan-hang/$H2 /hoa-don-nhan-hang/$H2/ghi-so >/dev/null; eq "nhận đủ" "$(sql "select trang_thai from don_dat_ncc where id=$ID")" da_nhan_hang; eq "tồn 10" "$(T)" 10.000
echo "## 9b. Trả hàng NCC"
rt(){ PL d1 "/tra-lai-hang-ncc/tao-moi?don_id=$ID" "/tra-lai-hang-ncc/tao-moi?don_id=$ID" -g -d ngay=$HN -d kho_id=1 -d ly_do="lỗi" -d "sl[$L]=$1" >/dev/null; sql "select max(id) from tra_lai_hang_ncc"; }
r0=$(sql "select count(*) from tra_lai_hang_ncc"); rt 11 >/dev/null; eq "trả quá bị chặn" "$(sql 'select count(*) from tra_lai_hang_ncc')" $r0
R1=$(rt 3); eq "nháp không đổi tồn" "$(T)" 10.000; PL d1 /tra-lai-hang-ncc/$R1 /tra-lai-hang-ncc/$R1/ghi-so >/dev/null
eq "tồn 7" "$(T)" 7.000; eq "tong_tra_lai 300" "$(sql "select tong_tra_lai from don_dat_ncc where id=$ID")" 300.00
PL d1 /tra-lai-hang-ncc/$R1 /tra-lai-hang-ncc/$R1/ghi-so >/dev/null; eq "ghi 2 lần" "$(T)" 7.000
G d1 /cong-no-nha-cung-cap/$NC; has "công nợ NCC 700" $S/page.html "700"
pc(){ PL d1 "/phieu-thu-chi/tao-moi?loai=$2&don_dat_ncc_id=$ID" /phieu-thu-chi/tao-moi -g -d loai=$2 -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=1 -d don_dat_ncc_id=$ID -d so_tien=$1 >/dev/null; sql "select max(id) from phieu_thu_chi"; }
P=$(pc 1000 chi); PL d1 /phieu-thu-chi/$P /phieu-thu-chi/$P/ghi-so >/dev/null; eq "trả vượt net bị chặn" "$(sql "select da_ghi_so from phieu_thu_chi where id=$P")" 0; PL d1 /phieu-thu-chi/$P /phieu-thu-chi/$P/xoa >/dev/null
G d1 "/phieu-thu-chi/tao-moi?loai=chi&don_dat_ncc_id=$ID"; has "gợi ý trả 700" $S/page.html 'value="700'
P=$(pc 700 chi); PL d1 /phieu-thu-chi/$P /phieu-thu-chi/$P/ghi-so >/dev/null; eq "nhận đủ + trả đủ net: hoàn tất" "$(sql "select trang_thai from don_dat_ncc where id=$ID")" hoan_tat
R2=$(rt 7); PL d1 /tra-lai-hang-ncc/$R2 /tra-lai-hang-ncc/$R2/ghi-so >/dev/null; eq "tồn 0" "$(T)" 0.000
PL d1 /hoa-don-nhan-hang/$H2 /hoa-don-nhan-hang/$H2/bo-ghi-so >/dev/null; eq "hóa đơn nhận: không bỏ ghi khi đã trả vượt" "$(sql "select da_ghi_so from hoa_don_nhan_hang where id=$H2")" 1
eq "đã trả 700 > net 0 : đơn" "$(sql "select tinh_trang_thanh_toan from don_dat_ncc where id=$ID")" du
G d1 "/phieu-thu-chi/tao-moi?loai=chi&don_dat_ncc_id=$ID"; has "gợi ý NCC hoàn tiền (thu)" $S/page.html "NCC hoàn tiền"
echo "## 9c. Trả hàng khách"
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=5" -d "dong[0][don_gia]=200" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
D=$(sql "select max(id) from don_hang_khach"); PL d1 /don-hang-khach/$D /don-hang-khach/$D/xac-nhan >/dev/null; DL=$(sql "select id from don_hang_khach_dong where don_hang_id=$D")
sql "update ton_kho set so_luong=so_luong+20 where mat_hang_id=$MH"
PL d1 "/phieu-xuat-kho/tao-moi?don_hang_id=$D" "/phieu-xuat-kho/tao-moi?don_hang_id=$D" -g -d ngay=$HN -d kho_id=1 -d "sl[$DL]=5" >/dev/null; X=$(sql "select max(id) from phieu_xuat_kho"); PL d1 /phieu-xuat-kho/$X /phieu-xuat-kho/$X/ghi-so >/dev/null
PT=$(PL d1 "/phieu-thu-chi/tao-moi?don_hang_id=$D" /phieu-thu-chi/tao-moi -g -d loai=thu -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=1 -d don_hang_id=$D -d so_tien=1000 >/dev/null; sql "select max(id) from phieu_thu_chi"); PL d1 /phieu-thu-chi/$PT /phieu-thu-chi/$PT/ghi-so >/dev/null
eq "khách hoàn tất" "$(sql "select trang_thai from don_hang_khach where id=$D")" hoan_tat; T0=$(T)
rk(){ PL d1 "/tra-lai-hang-khach/tao-moi?don_id=$D" "/tra-lai-hang-khach/tao-moi?don_id=$D" -g -d ngay=$HN -d kho_id=1 -d ly_do="đổi ý" -d "sl[$DL]=$1" >/dev/null; sql "select max(id) from tra_lai_hang_khach"; }
k0=$(sql "select count(*) from tra_lai_hang_khach"); rk 6 >/dev/null; eq "trả 6>5 chặn" "$(sql 'select count(*) from tra_lai_hang_khach')" $k0
K1=$(rk 2); PL d1 /tra-lai-hang-khach/$K1 /tra-lai-hang-khach/$K1/ghi-so >/dev/null
eq "tồn +2" "$(sql "select $(T)-$T0")" 2.000; eq "tong_tra_lai 400" "$(sql "select tong_tra_lai from don_hang_khach where id=$D")" 400.00
G d1 "/phieu-thu-chi/tao-moi?don_hang_id=$D"; has "gợi ý hoàn tiền 400" $S/page.html 'value="400'
PH=$(PL d1 "/phieu-thu-chi/tao-moi?don_hang_id=$D" /phieu-thu-chi/tao-moi -g -d loai=chi -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=1 -d don_hang_id=$D -d so_tien=100 >/dev/null; sql "select max(id) from phieu_thu_chi"); PL d1 /phieu-thu-chi/$PH /phieu-thu-chi/$PH/ghi-so >/dev/null; eq "hoàn tiền một phần ghi được" "$(sql "select da_ghi_so from phieu_thu_chi where id=$PH")" 1
PL d1 /phieu-xuat-kho/$X /phieu-xuat-kho/$X/bo-ghi-so >/dev/null; eq "không bỏ ghi xuất kho khi đã trả" "$(sql "select da_ghi_so from phieu_xuat_kho where id=$X")" 1
PL d1 /tra-lai-hang-khach/$K1 /tra-lai-hang-khach/$K1/bo-ghi-so >/dev/null; eq "bỏ ghi: tồn về" "$(T)" $T0; eq "tra_lai về 0" "$(sql "select tong_tra_lai from don_hang_khach where id=$D")" 0.00
K2=$(rk 1); PL d1 /tra-lai-hang-khach/$K2 /tra-lai-hang-khach/$K2/xoa >/dev/null; eq "xóa nháp" "$(sql "select da_xoa from tra_lai_hang_khach where id=$K2")" 1
echo "## 9d. Bảo mật"
sql "update nguoi_dung set phai_doi_mat_khau=0 where cong_ty_id=2"; DN a abc admin 'Abc@12345' >/dev/null
for u in /don-dat-ncc/$ID /hoa-don-nhan-hang/$H1 /tra-lai-hang-khach/$K1 /tra-lai-hang-ncc/$R1 /cong-no-nha-cung-cap/$NC; do eq "abc 404 $u" "$(G a $u)" 404; done
eq "CSRF trả hàng" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/tra-lai-hang-khach/$K1/ghi-so)" 419
DN k demo kinhdoanh 'Demo@12345' >/dev/null; eq "kinh doanh không có quyền mua: 403" "$(G k /don-dat-ncc)" 403
for u in don-hang-khach don-dat-ncc hoa-don-nhan-hang phieu-thu-chi ton-kho cong-no-khach-hang cong-no-nha-cung-cap tra-lai-hang-khach tra-lai-hang-ncc; do c=$(curl -s -b $S/j_d1 -o $S/xx.xlsx -w "%{http_code} %{content_type}" "$B/$u?xuat=1"); eq "xuất Excel $u" "$c" "200 application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"; done
G d1 /bang-dieu-khien; has "dashboard" $S/page.html "Kinh doanh"
ketqua
