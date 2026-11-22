source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
KH=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1")
echo "## 37a. Trùng mã, XSS"
MA=$(sql "select ma from doi_tac where id=$KH"); n=$(sql "select count(*) from doi_tac")
PL d1 /khach-hang/tao-moi /khach-hang/tao-moi -d "ma=$MA" -d "ten=Trung ma" >/dev/null; eq "trùng mã khách bị chặn" "$(sql "select count(*)-$n from doi_tac")" 0
MM=$(sql "select ma from mat_hang where id=$MH"); n=$(sql "select count(*) from mat_hang")
PL d1 /mat-hang/tao-moi /mat-hang/tao-moi -d "ma=$MM" -d "ten=Trung" -d loai=hang_hoa >/dev/null; eq "trùng mã hàng bị chặn" "$(sql "select count(*)-$n from mat_hang")" 0
PL d1 /khach-hang/tao-moi /khach-hang/tao-moi -d "ma=XSS1" -d 'ten=<script>alert(1)</script>' >/dev/null
G d1 "/khach-hang?q=XSS1" >/dev/null; eq "XSS được escape" "$(grep -c '<script>alert(1)' $S/page.html)" 0
echo "## 37b. Số liệu xấu trên đơn hàng"
n=$(sql "select count(*) from don_hang_khach")
for v in -5 0 abc 1e30 99999999999999; do PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=$v" -d "dong[0][don_gia]=1000" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null; done; eq "số lượng xấu không tạo đơn" "$(sql "select count(*)-$n from don_hang_khach")" 0
for v in -1 abc 1e30; do PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=$v" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null; done; eq "đơn giá xấu không tạo đơn" "$(sql "select count(*)-$n from don_hang_khach")" 0
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1000" -d "dong[0][chiet_khau_phan_tram]=150" >/dev/null; eq "chiết khấu >100% bị chặn" "$(sql "select count(*)-$n from don_hang_khach")" 0
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=2999-01-01 -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1000" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null; echo "(đơn ngày 2999: tạo được? $(sql "select count(*)-$n from don_hang_khach"))"
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=999999 -d kho_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1000" >/dev/null; eq "khách không tồn tại bị chặn" "$(sql "select count(*)-$n from don_hang_khach")" "0"
echo "## 37c. Xóa dữ liệu đang được dùng"
K2=$(sql "select khach_hang_id from don_hang_khach where cong_ty_id=1 and da_xoa=0 limit 1"); PL d1 /khach-hang /khach-hang/$K2/xoa >/dev/null; eq "không xóa khách đã có đơn" "$(sql "select da_xoa from doi_tac where id=$K2")" 0
M2=$(sql "select mat_hang_id from don_hang_khach_dong limit 1"); PL d1 /mat-hang /mat-hang/$M2/xoa >/dev/null; eq "không xóa mặt hàng đã có đơn" "$(sql "select da_xoa from mat_hang where id=$M2")" 0
echo "## 37d. Xuất quá tồn"
SL=$(sql "select coalesce(sum(so_luong),0) from ton_kho where mat_hang_id=$MH and cong_ty_id=1")
echo "tồn $MH = $SL"
ketqua
