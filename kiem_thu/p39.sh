source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
eq "gợi ý GTGT 200" "$(G d1 '/nop-thue/goi-y?loai_thue=gtgt&thang=11&nam=2026')" 200; has "có con_lai" $S/page.html '"con_lai":'
G d1 '/nop-thue/goi-y?loai_thue=khac&thang=1&nam=2026' >/dev/null; has "loại khác ok=false" $S/page.html '"ok":false'
eq "tham số rác không lỗi" "$(G d1 '/nop-thue/goi-y?loai_thue=tncn&thang=-4&nam=zz')" 200
eq "không quyền bị chặn" "$(G k '/nop-thue/goi-y?loai_thue=gtgt&thang=1&nam=2026')" 403
G d1 /thanh-phai/tim?q=zz >/dev/null
KHI=$(sql "select id from doi_tac where cong_ty_id=1 and la_khach_hang=1 and da_xoa=0 limit 1")
eq "công nợ nhanh 200" "$(G d1 /cong-no-khach-hang/nhanh?id=$KHI)" 200; has "có con_no" $S/page.html '"con_no":'
G d1 /cong-no-khach-hang/nhanh?id=999999 >/dev/null; has "khách lạ ok=false" $S/page.html '"ok":false'
DN a abc admin 'Abc@12345' >/dev/null; G a /cong-no-khach-hang/nhanh?id=$KHI >/dev/null; has "công ty khác không thấy" $S/page.html '"ok":false'
ketqua
