source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
KO=$(sql "select id from kho where cong_ty_id=1 and da_xoa=0 limit 1"); MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 limit 1")
sql "insert into ton_kho (cong_ty_id,kho_id,mat_hang_id,so_luong) values (1,$KO,$MH,7) on duplicate key update so_luong=7"
eq "tồn nhanh 200" "$(G d1 "/ton-kho/nhanh?kho=$KO&mh=$MH")" 200; has "ton 7" $S/page.html '"ton":7'
G d1 "/ton-kho/nhanh?kho=999999&mh=$MH" >/dev/null; has "kho lạ ok=false" $S/page.html '"ok":false'
eq "rác không lỗi" "$(G d1 '/ton-kho/nhanh?kho=x&mh=-1')" 200
DN a abc admin 'Abc@12345' >/dev/null; G a "/ton-kho/nhanh?kho=$KO&mh=$MH" >/dev/null; has "công ty khác không thấy" $S/page.html '"ok":false'
eq "form kiểm kê 200" "$(G d1 /phieu-kiem-ke/tao-moi)" 200; has "có cột tồn sổ sách" $S/page.html 'Tồn sổ sách'
ketqua
