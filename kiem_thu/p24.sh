source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
echo "## 24. In chứng từ mới"
H=$(sql "select id from hoa_don_gtgt where cong_ty_id=1 and da_xoa=0 order by id desc limit 1"); HD=$(sql "select id from hoa_don_nhan_hang where cong_ty_id=1 and da_xoa=0 and da_ghi_so=1 order by id limit 1"); sql "insert into hoa_don_nhan_hang_dong (cong_ty_id,phieu_id,so_dong,don_dong_id,mat_hang_id,so_luong,thanh_tien) select 1,$HD,99,1,id,1,1000 from mat_hang where cong_ty_id=1 limit 1" >/dev/null 2>&1
r=$(PL d1 /chi-phi-bo-sung/tao-moi /chi-phi-bo-sung/tao-moi -d hoa_don_id=$HD -d ngay=2026-11-16 -d ten_chi_phi="Cuoc van chuyen" -d so_tien=500000 -d cach_phan_bo=gia_tri)
C=$(sql "select max(id) from chi_phi_bo_sung")
echo "H=$H C=$C"
eq "in HĐ GTGT 200" "$(G d1 /in/hoa-don-gtgt/$H)" 200; has "tiêu đề" $S/page.html "HÓA ĐƠN GIÁ TRỊ GIA TĂNG"; has "bằng chữ" $S/page.html "Bằng chữ"; has "người mua" $S/page.html "Người mua"
eq "in chi phí 200" "$(G d1 /in/chi-phi-bo-sung/$C)" 200; has "tiêu đề" $S/page.html "PHÂN BỔ CHI PHÍ"; has "có dòng phân bổ" $S/page.html "Chi phí phân bổ"
eq "id không tồn tại 404" "$(G d1 /in/hoa-don-gtgt/999999)" 404; eq "abc không in được của demo" "$(G a /in/hoa-don-gtgt/$H)" 404; eq "abc chi phí" "$(G a /in/chi-phi-bo-sung/$C)" 404
G d1 /hoa-don-gtgt/$H >/dev/null; eq "nút in trên trang xem" "$(grep -c "/in/hoa-don-gtgt/$H" $S/page.html)" 1
ketqua
