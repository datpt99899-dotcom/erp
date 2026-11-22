source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
USD=$(sql "select id from tien_te where cong_ty_id=1 and ma='USD'"); USDA=$(sql "select id from tien_te where cong_ty_id=2 and ma='USD'")
KH=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); NC=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_nha_cung_cap=1 order by id limit 1"); MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1")
echo "## 27a. Tỷ giá"
eq "trang tỷ giá 200" "$(G d1 /ty-gia)" 200; has "có USD" $S/page.html "USD"; eq "kinh doanh không vào /ty-gia" "$(G k /ty-gia)" 403
eq "danh mục tiền tệ 200" "$(G d1 /danh-muc/tien_te)" 200
r=$(PL d1 /ty-gia /ty-gia/tao-moi -d tien_te_id=$USD -d ngay=2026-11-01 -d ty_gia=25.000); eq "lưu tỷ giá 303" "${r%%|*}" 303
PL d1 /ty-gia /ty-gia/tao-moi -d tien_te_id=$USD -d ngay=2026-11-10 -d ty_gia=25.400,5 >/dev/null
eq "giá trị 25.000" "$(sql "select ty_gia from ty_gia where tien_te_id=$USD and ngay='2026-11-01'")" 25000.0000; eq "giá trị 25.400,5" "$(sql "select ty_gia from ty_gia where tien_te_id=$USD and ngay='2026-11-10'")" 25400.5000
PL d1 /ty-gia /ty-gia/tao-moi -d tien_te_id=$USD -d ngay=2026-11-10 -d ty_gia=25500 >/dev/null; eq "cập nhật cùng ngày không nhân đôi" "$(sql "select count(*) from ty_gia where tien_te_id=$USD and ngay='2026-11-10'")" 1
PL d1 /ty-gia /ty-gia/tao-moi -d tien_te_id=$USD -d ngay=2026-11-11 -d ty_gia=0 >/dev/null; eq "tỷ giá 0 bị từ chối" "$(sql "select count(*) from ty_gia where ngay='2026-11-11'")" 0
PL d1 /ty-gia /ty-gia/tao-moi -d tien_te_id=$USD -d ngay=2026-11-11 -d ty_gia=abc >/dev/null; eq "chữ bị từ chối" "$(sql "select count(*) from ty_gia where ngay='2026-11-11'")" 0
PL d1 /ty-gia /ty-gia/tao-moi -d tien_te_id=$USDA -d ngay=2026-11-11 -d ty_gia=1 >/dev/null; eq "tiền tệ công ty khác bị từ chối" "$(sql "select count(*) from ty_gia where ngay='2026-11-11'")" 0
G d1 "/ty-gia/tra?tien_te_id=$USD&ngay=2026-11-05"; eq "tra 5/11 → 25000" "$(grep -o '"ty_gia":[0-9.]*' $S/page.html)" '"ty_gia":25000'
G d1 "/ty-gia/tra?tien_te_id=$USD&ngay=2026-10-01"; has "trước mọi tỷ giá → null" $S/page.html 'null'
G a "/ty-gia/tra?tien_te_id=$USD&ngay=2026-11-05"; has "công ty khác không thấy" $S/page.html 'null'
eq "tra bởi kinh doanh (có quyền lập đơn)" "$(G k "/ty-gia/tra?tien_te_id=$USD&ngay=2026-11-05")" 200
echo "## 27b. Đơn bán bằng USD"
r=$(PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USD -d ty_gia=25.000 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=2" -d "dong[0][don_gia]=10.5" -d "dong[0][chiet_khau_phan_tram]=0"); eq "lập đơn USD 303" "${r%%|*}" 303
D=$(sql "select max(id) from don_hang_khach")
eq "đơn giá VND = 10,5×25.000" "$(sql "select don_gia from don_hang_khach_dong where don_hang_id=$D")" 262500.00; eq "đơn giá ngoại tệ lưu" "$(sql "select don_gia_ngoai_te from don_hang_khach_dong where don_hang_id=$D")" 10.5000
eq "thành tiền VND" "$(sql "select thanh_tien from don_hang_khach_dong where don_hang_id=$D")" 525000.00; eq "tiền tệ + tỷ giá ở đầu đơn" "$(sql "select concat(tien_te_id=$USD,'|',ty_gia) from don_hang_khach where id=$D")" "1|25000.0000"
eq "tổng VND (cộng thuế)" "$(sql "select tong_thanh_toan>=525000 from don_hang_khach where id=$D")" 1
G d1 /don-hang-khach/$D >/dev/null; has "xem hiển thị USD" $S/page.html "USD"; has "xem hiển thị đơn giá USD" $S/page.html "10,5"
G d1 /don-hang-khach/$D/sua >/dev/null; eq "sửa: hiện 10.5 không phải 262500" "$(grep -cF 'name="dong[0][don_gia]" value="10.5"' $S/page.html)" 1; has "sửa: chọn USD" $S/page.html 'selected>USD'
PL d1 /don-hang-khach/$D/sua /don-hang-khach/$D/sua -g -d phien_ban=1 -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USD -d ty_gia=26000 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=2" -d "dong[0][don_gia]=10" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
eq "sửa tỷ giá → 260.000" "$(sql "select don_gia from don_hang_khach_dong where don_hang_id=$D")" 260000.00
PL d1 /don-hang-khach/$D/sua /don-hang-khach/$D/sua -g -d phien_ban=2 -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id= -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=2" -d "dong[0][don_gia]=300000" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
eq "đổi về VND: không còn ngoại tệ" "$(sql "select concat(coalesce(tien_te_id,'null'),'|',ty_gia) from don_hang_khach where id=$D")" "null|1.0000"; eq "VND giữ nguyên giá" "$(sql "select concat(don_gia,'|',coalesce(don_gia_ngoai_te,'null')) from don_hang_khach_dong where don_hang_id=$D")" "300000.00|null"
echo "## 27c. Lỗi"
n=$(sql "select count(*) from don_hang_khach")
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USD -d ty_gia=0 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1" >/dev/null; eq "tỷ giá 0 → không tạo" "$(sql "select count(*) from don_hang_khach")" $n
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USDA -d ty_gia=25000 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1" >/dev/null; eq "tiền tệ công ty khác → không tạo" "$(sql "select count(*) from don_hang_khach")" $n
sql "update tien_te set dang_hoat_dong=0 where id=$USD"; PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USD -d ty_gia=25000 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" -d "dong[0][don_gia]=1" >/dev/null; eq "tiền tệ ngừng → không tạo" "$(sql "select count(*) from don_hang_khach")" $n; sql "update tien_te set dang_hoat_dong=1 where id=$USD"
echo "## 27d. Đơn mua bằng USD"
r=$(PL d1 /don-dat-ncc/tao-moi /don-dat-ncc/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d nha_cung_cap_id=$NC -d kho_id=1 -d nguoi_phu_trach_id=1 -d tien_te_id=$USD -d ty_gia=25000 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=4" -d "dong[0][don_gia]=3" -d "dong[0][chiet_khau_phan_tram]=0"); eq "lập đơn mua USD 303" "${r%%|*}" 303
N=$(sql "select max(id) from don_dat_ncc"); eq "đơn giá mua VND" "$(sql "select don_gia from don_dat_ncc_dong where don_id=$N")" 75000.00; eq "ngoại tệ" "$(sql "select don_gia_ngoai_te from don_dat_ncc_dong where don_id=$N")" 3.0000
G d1 /don-dat-ncc/$N >/dev/null; has "xem hiển thị USD" $S/page.html "USD"; G d1 /don-dat-ncc/$N/sua >/dev/null; eq "sửa hiện 3" "$(grep -cF 'name="dong[0][don_gia]" value="3"' $S/page.html)" 1
echo "## 27e. Công ty mới có tiền tệ mẫu"
eq "công ty moi có USD" "$(sql "select count(*) from tien_te t join cong_ty c on c.id=t.cong_ty_id where t.ma='USD' and c.id>2")" "$(sql "select count(*) from cong_ty where id>2")"
ketqua
