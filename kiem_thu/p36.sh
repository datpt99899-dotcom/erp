source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
KH=$(sql "select ma from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); SO=$(sql "select so from don_hang_khach where cong_ty_id=1 and da_xoa=0 order by id limit 1")
eq "tìm 200" "$(G d1 "/thanh-phai/tim?q=$KH")" 200; has "thấy khách" $S/page.html "$KH"
G d1 "/thanh-phai/tim?q=$SO" >/dev/null; has "thấy đơn" $S/page.html "don-hang-khach"
eq "q ngắn rỗng" "$(G d1 '/thanh-phai/tim?q=a'; cat $S/page.html)" '200{"muc":[]}'
G d1 '/thanh-phai/tim?q=%25' >/dev/null; has "ký tự % không khớp tất cả" $S/page.html '"muc":\[\]'
G a "/thanh-phai/tim?q=$SO" >/dev/null; eq "công ty khác không thấy" "$(grep -c "$SO" $S/page.html)" 0
G a "/thanh-phai/tim?q=$KH" >/dev/null; eq "công ty khác không thấy khách" "$(grep -c "$KH" $S/page.html)" 0
eq "chưa đăng nhập bị chặn" "$(curl -s -o /dev/null -w %{http_code} "$B/thanh-phai/tim?q=$KH")" 302
ketqua
