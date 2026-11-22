source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
HN=$(date +%F); DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a abc admin 'Abc@12345' >/dev/null
sql "insert into mat_hang (cong_ty_id,ma,ten,don_vi_id,loai,gia_ban,gia_mua,dang_hoat_dong) values (1,'CK1','Hàng chuyển',1,'hang_hoa',10,5,1),(1,'CK2','Hàng chuyển 2',1,'hang_hoa',10,5,1),(1,'DVK','Dịch vụ K',1,'dich_vu',10,5,1)"
sql "insert into kho (cong_ty_id,chi_nhanh_id,ma,ten,thu_tu,dang_hoat_dong) values (1,1,'KP','Kho phụ',2,1)"
K1=$(sql "select min(id) from kho where cong_ty_id=1 and da_xoa=0"); K2=$(sql "select id from kho where cong_ty_id=1 and ma='KP'")
M1=$(sql "select id from mat_hang where ma='CK1'"); M2=$(sql "select id from mat_hang where ma='CK2'"); MD=$(sql "select id from mat_hang where ma='DVK'")
TK(){ sql "select coalesce(sum(so_luong),0) from ton_kho where kho_id=$1 and mat_hang_id=$2"; }
echo "## 11a. Chuyển kho"
for u in /phieu-chuyen-kho /phieu-chuyen-kho/tao-moi /phieu-kiem-ke /phieu-kiem-ke/tao-moi "/phieu-kiem-ke/tao-moi?nap_kho=$K1"; do eq "GET $u" "$(G d1 $u)" 200; done
sql "insert into ton_kho (cong_ty_id,kho_id,mat_hang_id,so_luong) values (1,$K1,$M1,10) on duplicate key update so_luong=10"
ck(){ PL d1 /phieu-chuyen-kho/tao-moi /phieu-chuyen-kho/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d kho_di_id=$1 -d kho_den_id=$2 -d "dong[0][mat_hang_id]=$3" -d "dong[0][so_luong]=$4" >/dev/null; sql "select max(id) from phieu_chuyen_kho"; }
n0=$(sql "select count(*) from phieu_chuyen_kho"); ck $K1 $K1 $M1 1 >/dev/null; ck $K1 $K2 $MD 1 >/dev/null; ck $K1 $K2 $M1 0 >/dev/null; ck $K1 $K2 $M1 -3 >/dev/null
eq "dữ liệu sai bị chặn (cùng kho, dịch vụ, SL 0/âm)" "$(sql 'select count(*) from phieu_chuyen_kho')" $n0
C=$(ck $K1 $K2 $M1 15); eq "tạo nháp" "$(sql "select da_ghi_so from phieu_chuyen_kho where id=$C")" 0; eq "nháp không đổi tồn" "$(TK $K1 $M1)" 10.000
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/ghi-so >/dev/null; eq "chuyển quá tồn bị chặn" "$(sql "select da_ghi_so from phieu_chuyen_kho where id=$C")" 0; eq "tồn kho đi nguyên" "$(TK $K1 $M1)" 10.000
PL d1 /phieu-chuyen-kho/$C/sua /phieu-chuyen-kho/$C/sua -g -d phien_ban=1 -d ngay=$HN -d chi_nhanh_id=1 -d kho_di_id=$K1 -d kho_den_id=$K2 -d "dong[0][mat_hang_id]=$M1" -d "dong[0][so_luong]=4" >/dev/null
eq "sửa nháp" "$(sql "select so_luong from phieu_chuyen_kho_dong where phieu_id=$C")" 4.000
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/ghi-so >/dev/null; eq "kho đi -4" "$(TK $K1 $M1)" 6.000; eq "kho đến +4" "$(TK $K2 $M1)" 4.000
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/ghi-so >/dev/null; eq "ghi 2 lần không đổi" "$(TK $K2 $M1)" 4.000; eq "sổ kho 2 dòng" "$(sql "select count(*) from so_kho where loai_chung_tu like 'chuyen_kho%' and chung_tu_id=$C")" 2
eq "không sửa khi đã ghi" "$(G d1 /phieu-chuyen-kho/$C/sua)" 303
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/xoa >/dev/null; eq "không xóa khi đã ghi" "$(sql "select da_xoa from phieu_chuyen_kho where id=$C")" 0
sql "update ton_kho set so_luong=1 where kho_id=$K2 and mat_hang_id=$M1"
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/bo-ghi-so >/dev/null; eq "bỏ ghi bị chặn nếu kho đến đã dùng hết" "$(sql "select da_ghi_so from phieu_chuyen_kho where id=$C")" 1; eq "tồn kho đi nguyên" "$(TK $K1 $M1)" 6.000
sql "update ton_kho set so_luong=4 where kho_id=$K2 and mat_hang_id=$M1"
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/bo-ghi-so >/dev/null; eq "bỏ ghi: kho đi 10" "$(TK $K1 $M1)" 10.000; eq "kho đến 0" "$(TK $K2 $M1)" 0.000; eq "sổ kho sạch" "$(sql "select count(*) from so_kho where loai_chung_tu like 'chuyen_kho%' and chung_tu_id=$C")" 0
PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/xoa >/dev/null; eq "xóa nháp" "$(sql "select da_xoa from phieu_chuyen_kho where id=$C")" 1
G d1 /phieu-chuyen-kho; hasnt "ds không thấy phiếu xóa" $S/page.html "PCK-0000.*xóa"
echo "## 11b. Kiểm kê"
kk(){ PL d1 /phieu-kiem-ke/tao-moi /phieu-kiem-ke/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d kho_id=$1 -d "dong[0][mat_hang_id]=$2" -d "dong[0][so_luong]=$3" -d "dong[1][mat_hang_id]=$4" -d "dong[1][so_luong]=$5" >/dev/null; sql "select max(id) from phieu_kiem_ke"; }
n0=$(sql "select count(*) from phieu_kiem_ke"); kk $K1 $M1 -1 $M2 1 >/dev/null; kk $K1 $MD 1 $M2 1 >/dev/null; kk $K1 $M1 1 $M1 2 >/dev/null
eq "kiểm kê sai bị chặn (âm, dịch vụ, trùng dòng)" "$(sql 'select count(*) from phieu_kiem_ke')" $n0
sql "insert into ton_kho (cong_ty_id,kho_id,mat_hang_id,so_luong) values (1,$K1,$M2,7) on duplicate key update so_luong=7"
Q=$(kk $K1 $M1 8 $M2 0); eq "nháp" "$(sql "select da_ghi_so from phieu_kiem_ke where id=$Q")" 0; eq "nháp không đổi tồn" "$(TK $K1 $M1)" 10.000
PL d1 /phieu-kiem-ke/$Q /phieu-kiem-ke/$Q/ghi-so >/dev/null
eq "M1 10→8" "$(TK $K1 $M1)" 8.000; eq "M2 7→0 (đếm 0)" "$(TK $K1 $M2)" 0.000
eq "chốt sổ sách M1" "$(sql "select so_luong_so_sach from phieu_kiem_ke_dong where phieu_id=$Q and mat_hang_id=$M1")" 10.000; eq "chênh lệch M1 -2" "$(sql "select chenh_lech from phieu_kiem_ke_dong where phieu_id=$Q and mat_hang_id=$M1")" -2.000; eq "chênh lệch M2 -7" "$(sql "select chenh_lech from phieu_kiem_ke_dong where phieu_id=$Q and mat_hang_id=$M2")" -7.000
G d1 /phieu-kiem-ke/$Q; has "xem có chênh lệch" $S/page.html "Chênh lệch"
PL d1 /phieu-kiem-ke/$Q /phieu-kiem-ke/$Q/ghi-so >/dev/null; eq "ghi 2 lần không đổi" "$(TK $K1 $M1)" 8.000
eq "không sửa khi đã ghi" "$(G d1 /phieu-kiem-ke/$Q/sua)" 303
PL d1 /phieu-kiem-ke/$Q /phieu-kiem-ke/$Q/bo-ghi-so >/dev/null; eq "bỏ ghi: M1 về 10" "$(TK $K1 $M1)" 10.000; eq "M2 về 7" "$(TK $K1 $M2)" 7.000; eq "xóa chốt" "$(sql "select count(*) from phieu_kiem_ke_dong where phieu_id=$Q and so_luong_so_sach is not null")" 0
Q2=$(kk $K1 $M1 12 $M2 7); PL d1 /phieu-kiem-ke/$Q2 /phieu-kiem-ke/$Q2/ghi-so >/dev/null; eq "kiểm kê thừa M1 +2" "$(TK $K1 $M1)" 12.000; eq "M2 khớp: không sinh sổ kho" "$(sql "select count(*) from so_kho where loai_chung_tu='kiem_ke' and chung_tu_id=$Q2 and mat_hang_id=$M2")" 0
sql "update ton_kho set so_luong=1 where kho_id=$K1 and mat_hang_id=$M1"
PL d1 /phieu-kiem-ke/$Q2 /phieu-kiem-ke/$Q2/bo-ghi-so >/dev/null; eq "bỏ ghi chặn nếu hàng đã xuất" "$(sql "select da_ghi_so from phieu_kiem_ke where id=$Q2")" 1
sql "update ton_kho set so_luong=12 where kho_id=$K1 and mat_hang_id=$M1"; PL d1 /phieu-kiem-ke/$Q2 /phieu-kiem-ke/$Q2/bo-ghi-so >/dev/null; PL d1 /phieu-kiem-ke/$Q2 /phieu-kiem-ke/$Q2/xoa >/dev/null; eq "xóa nháp" "$(sql "select da_xoa from phieu_kiem_ke where id=$Q2")" 1
G d1 "/phieu-kiem-ke/tao-moi?nap_kho=$K1"; has "nạp tồn có hàng" $S/page.html "CK1"
echo "## bảo mật"
CC=$(ck $K1 $K2 $M1 1); eq "kinhdoanh 403 tạo chuyển kho" "$(G k /phieu-chuyen-kho/tao-moi)" 403; eq "kinhdoanh 403 tạo kiểm kê" "$(G k /phieu-kiem-ke/tao-moi)" 403
eq "kinhdoanh POST 403" "$(P k /bang-dieu-khien /phieu-chuyen-kho/$CC/ghi-so)" 403
eq "công ty khác 404 chuyển kho" "$(G a /phieu-chuyen-kho/$CC)" 404; eq "công ty khác 404 kiểm kê" "$(G a /phieu-kiem-ke/$Q)" 404
eq "công ty khác POST 404" "$(P a /phieu-chuyen-kho /phieu-chuyen-kho/$CC/ghi-so)" 404
eq "CSRF 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/phieu-kiem-ke/$Q/ghi-so)" 419
eq "kho của công ty khác bị từ chối" "$(ck $K1 99999 $M1 1 | wc -c | tr -d ' ')" "$(echo $CC | wc -c | tr -d ' ')"
ketqua
