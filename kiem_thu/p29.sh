source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
USD=$(sql "select id from tien_te where cong_ty_id=1 and ma='USD'")
KH=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1")
Q=$(sql "select id from tai_khoan_quy where cong_ty_id=1 and da_xoa=0 and dang_hoat_dong=1 order by id limit 1")
sql "insert ignore into ty_gia(cong_ty_id,tien_te_id,ngay,ty_gia) values (1,$USD,'$HN',25000)"
echo "## 29a. Đơn USD tỷ giá 25.000, thành tiền 1.000 USD"
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USD -d ty_gia=25000 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1000" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
D=$(sql "select max(id) from don_hang_khach"); sql "update don_hang_khach_dong set ty_le_thue=0 where don_hang_id=$D" 2>/dev/null; sql "update don_hang_khach set tong_thue=0,tong_thanh_toan=tong_tien_hang-tong_chiet_khau where id=$D"
PL d1 /don-hang-khach/$D /don-hang-khach/$D/xac-nhan >/dev/null; eq "đơn đã xác nhận" "$(sql "select trang_thai from don_hang_khach where id=$D")" dang_xu_ly
G d1 "/phieu-thu-chi/tao-moi?loai=thu&don_hang_id=$D" >/dev/null; has "form gợi ý USD" $S/page.html 'selected>USD'; has "gợi ý 1000 ngoại tệ" $S/page.html 'name="so_tien_ngoai_te"[^>]*value="[0-9.]*"'
echo "## 29b. Thu 400 USD ở tỷ giá 26.000"
N0=$(sql "select count(*) from phieu_thu_chi")
r=$(PL d1 /phieu-thu-chi/tao-moi /phieu-thu-chi/tao-moi -d loai=thu -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=$Q -d don_hang_id=$D -d tien_te_id=$USD -d ty_gia=26000 -d so_tien_ngoai_te=400 -d so_tien=1 -d dien_giai=t); eq "tạo phiếu 303" "${r%%|*}" 303
P1=$(sql "select max(id) from phieu_thu_chi")
eq "VND thực = 400×26.000" "$(sql "select so_tien from phieu_thu_chi where id=$P1")" 10400000.00; eq "công nợ = 400×25.000" "$(sql "select so_tien_cong_no from phieu_thu_chi where id=$P1")" 10000000.00
eq "ngoại tệ lưu" "$(sql "select concat(so_tien_ngoai_te,'|',ty_gia) from phieu_thu_chi where id=$P1")" "400.0000|26000.0000"
PL d1 /phieu-thu-chi/$P1 /phieu-thu-chi/$P1/ghi-so >/dev/null
eq "đơn đã thu theo tỷ giá đơn" "$(sql "select (select sum(so_tien_cong_no) from phieu_thu_chi where don_hang_id=$D and da_ghi_so=1)")" 10000000.00
G d1 /phieu-thu-chi/$P1 >/dev/null; has "xem: ngoại tệ" $S/page.html 'USD'; has "xem: lãi chênh lệch" $S/page.html 'Lãi'; has "xem: 400.000 chênh" $S/page.html '400.000'
echo "## 29c. Thu nốt 600 USD cùng tỷ giá đơn → đủ"
PL d1 /phieu-thu-chi/tao-moi /phieu-thu-chi/tao-moi -d loai=thu -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=$Q -d don_hang_id=$D -d tien_te_id=$USD -d ty_gia=24000 -d so_tien_ngoai_te=600 >/dev/null
P2=$(sql "select max(id) from phieu_thu_chi"); PL d1 /phieu-thu-chi/$P2 /phieu-thu-chi/$P2/ghi-so >/dev/null
eq "tổng công nợ đã thu = 25.000.000" "$(sql "select sum(so_tien_cong_no) from phieu_thu_chi where don_hang_id=$D and da_ghi_so=1")" 25000000.00
eq "quỹ nhận VND thực 10,4tr+14,4tr" "$(sql "select sum(so_tien) from phieu_thu_chi where don_hang_id=$D and da_ghi_so=1")" 24800000.00
G d1 /phieu-thu-chi/$P2 >/dev/null; has "lỗ chênh lệch" $S/page.html 'Lỗ'
echo "## 29d. Lỗi & VND thường"
n=$(sql "select count(*) from phieu_thu_chi")
PL d1 /phieu-thu-chi/tao-moi /phieu-thu-chi/tao-moi -d loai=thu -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=$Q -d tien_te_id=$USD -d ty_gia=0 -d so_tien_ngoai_te=5 >/dev/null; eq "tỷ giá 0 bị từ chối" "$(sql "select count(*) from phieu_thu_chi")" $n
PL d1 /phieu-thu-chi/tao-moi /phieu-thu-chi/tao-moi -d loai=thu -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=$Q -d tien_te_id=$USD -d ty_gia=25000 -d so_tien_ngoai_te=0 >/dev/null; eq "ngoại tệ 0 bị từ chối" "$(sql "select count(*) from phieu_thu_chi")" $n
PL d1 /phieu-thu-chi/tao-moi /phieu-thu-chi/tao-moi -d loai=chi -d ngay=$HN -d chi_nhanh_id=1 -d tai_khoan_id=$Q -d so_tien=500000 >/dev/null
P3=$(sql "select max(id) from phieu_thu_chi"); eq "VND thường: cong_no = so_tien" "$(sql "select concat(so_tien,'|',so_tien_cong_no,'|',coalesce(tien_te_id,'null'))from phieu_thu_chi where id=$P3")" "500000.00|500000.00|null"
PL d1 /phieu-thu-chi/$P1 /phieu-thu-chi/$P1/bo-ghi-so >/dev/null; eq "bỏ ghi sổ: công nợ hoàn" "$(sql "select sum(so_tien_cong_no) from phieu_thu_chi where don_hang_id=$D and da_ghi_so=1")" 15000000.00
eq "công nợ 200" "$(G d1 /cong-no-khach-hang)" 200; eq "phiếu ds 200" "$(G d1 /phieu-thu-chi)" 200; eq "công nợ NCC 200" "$(G d1 /cong-no-nha-cung-cap)" 200
ketqua
