source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
UI=$(sql "select id from nguoi_dung where ten_dang_nhap='admin' and cong_ty_id=1"); MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1"); DV=$(sql "select don_vi_id from mat_hang where id=$MH")
KH=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); sql "update doi_tac set ma_so_thue='0312345678', dia_chi='1 Lê Lợi' where id=$KH"
sql "insert into don_hang_khach (cong_ty_id,so,ngay,chi_nhanh_id,khach_hang_id,nguoi_phu_trach_id,trang_thai,tong_tien_hang,tong_chiet_khau,tong_thue,tong_thanh_toan,nguoi_tao_id) values (1,'HDX1','2026-11-10',1,$KH,$UI,'dang_xu_ly',10000000,1000000,900000,9900000,$UI),(1,'HDX2','2026-11-10',1,$KH,$UI,'nhap',5,0,0,5,$UI),(1,'HDX3','2026-11-10',1,$KH,$UI,'da_huy',5,0,0,5,$UI)"
D1=$(sql "select id from don_hang_khach where so='HDX1'"); D2=$(sql "select id from don_hang_khach where so='HDX2'"); D3=$(sql "select id from don_hang_khach where so='HDX3'")
sql "insert into don_hang_khach_dong (cong_ty_id,don_hang_id,so_dong,mat_hang_id,so_luong,don_vi_id,don_gia,chiet_khau_phan_tram,thue_gtgt,thanh_tien) values (1,$D1,1,$MH,10,$DV,1000000,10,10,9900000)"
echo "## 21a. Lập"
eq "ds 200" "$(G d1 /hoa-don-gtgt)" 200; eq "form 200" "$(G d1 /hoa-don-gtgt/tao-moi)" 200; has "form có đơn HDX1" $S/page.html "HDX1"; hasnt "không có đơn nháp" $S/page.html "HDX2"; hasnt "không có đơn hủy" $S/page.html "HDX3"
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D2 -d ngay=2026-11-16); eq "đơn nháp bị từ chối" "${r%%|*}" 200
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D1 -d ngay=rac); eq "ngày rác bị từ chối" "${r%%|*}" 200
eq "chưa tạo" "$(sql "select count(*) from hoa_don_gtgt")" 0
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D1 -d ngay=2026-11-16); eq "lập 303" "${r%%|*}" 303
H=$(sql "select max(id) from hoa_don_gtgt"); eq "trạng thái nháp, chưa có số" "$(sql "select concat(trang_thai,ifnull(so,'-')) from hoa_don_gtgt where id=$H")" "nhap-"
eq "chụp MST khách" "$(sql "select ma_so_thue from hoa_don_gtgt where id=$H")" 0312345678; eq "chụp 1 dòng" "$(sql "select count(*) from hoa_don_gtgt_dong where hoa_don_id=$H")" 1
eq "tổng thuế" "$(sql "select tong_thue from hoa_don_gtgt where id=$H")" 900000.00
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D1 -d ngay=2026-11-16); eq "một đơn một hóa đơn" "${r%%|*}" 200; eq "vẫn 1 hóa đơn" "$(sql "select count(*) from hoa_don_gtgt")" 1
eq "xem 200" "$(G d1 /hoa-don-gtgt/$H)" 200; has "xem có tên hàng" $S/page.html "$(sql "select ten from mat_hang where id=$MH")"
echo "## 21b. Sửa và phát hành"
eq "form sửa" "$(G d1 /hoa-don-gtgt/$H/sua)" 200
PV=$(sql "select phien_ban from hoa_don_gtgt where id=$H")
r=$(PL d1 /hoa-don-gtgt/$H/sua /hoa-don-gtgt/$H/sua -d phien_ban=$PV -d ten_nguoi_mua= -d ngay=2026-11-16); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(PL d1 /hoa-don-gtgt/$H/sua /hoa-don-gtgt/$H/sua -d phien_ban=$PV -d ten_nguoi_mua=Cty -d ma_so_thue=123 -d ngay=2026-11-16); eq "MST sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /hoa-don-gtgt/$H/sua /hoa-don-gtgt/$H/sua -d phien_ban=$PV -d ten_nguoi_mua="Công ty ABC" -d ma_so_thue=0312345678 -d ky_hieu=1C26TAA -d ngay=2026-11-16); eq "sửa 303" "${r%%|*}" 303
eq "tên đã đổi" "$(sql "select ten_nguoi_mua from hoa_don_gtgt where id=$H")" "Công ty ABC"
r=$(PL d1 /hoa-don-gtgt/$H/sua /hoa-don-gtgt/$H/sua -d phien_ban=$PV -d ten_nguoi_mua=Cu -d ngay=2026-11-16); eq "phiên bản cũ bị từ chối" "${r%%|*}" 200
PL d1 /hoa-don-gtgt/$H /hoa-don-gtgt/$H/phat-hanh >/dev/null
eq "phát hành" "$(sql "select trang_thai from hoa_don_gtgt where id=$H")" da_phat_hanh; eq "có số hóa đơn" "$(sql "select count(*) from hoa_don_gtgt where id=$H and so is not null and so<>''")" 1
SO=$(sql "select so from hoa_don_gtgt where id=$H")
eq "không sửa sau phát hành" "$(G d1 /hoa-don-gtgt/$H/sua)" 303
PL d1 /hoa-don-gtgt/$H /hoa-don-gtgt/$H/xoa >/dev/null; eq "không xóa hóa đơn đã phát hành" "$(sql "select da_xoa from hoa_don_gtgt where id=$H")" 0
G d1 '/to-khai-thue?nam=2026&ky=11'; has "tờ khai đối chiếu hóa đơn" $S/page.html "hóa đơn GTGT đã phát hành"
echo "## 21c. Hủy"
PL d1 /hoa-don-gtgt/$H /hoa-don-gtgt/$H/huy >/dev/null; eq "hủy thiếu lý do không được" "$(sql "select trang_thai from hoa_don_gtgt where id=$H")" da_phat_hanh
PL d1 /hoa-don-gtgt/$H /hoa-don-gtgt/$H/huy -d ly_do_huy="Sai MST" >/dev/null; eq "hủy" "$(sql "select trang_thai from hoa_don_gtgt where id=$H")" da_huy; eq "giữ số" "$(sql "select so from hoa_don_gtgt where id=$H")" "$SO"
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D1 -d ngay=2026-11-16); eq "lập lại sau khi hủy 303" "${r%%|*}" 303
H2=$(sql "select max(id) from hoa_don_gtgt"); PL d1 /hoa-don-gtgt/$H2 /hoa-don-gtgt/$H2/xoa >/dev/null; eq "xóa nháp" "$(sql "select da_xoa from hoa_don_gtgt where id=$H2")" 1
PL d1 /hoa-don-gtgt/$H2 /hoa-don-gtgt/$H2/phat-hanh >/dev/null; eq "không phát hành hóa đơn đã xóa" "$(sql "select trang_thai from hoa_don_gtgt where id=$H2")" nhap
echo "## 21d. Khóa sổ"
r=$(PL d1 /hoa-don-gtgt/tao-moi /hoa-don-gtgt/tao-moi -d don_hang_id=$D1 -d ngay=2026-11-16); H3=$(sql "select max(id) from hoa_don_gtgt")
sql "insert into ky_khoa_so (cong_ty_id,nam,thang,da_dong) values (1,2026,11,1) on duplicate key update da_dong=1"
PL d1 /hoa-don-gtgt/$H3 /hoa-don-gtgt/$H3/phat-hanh >/dev/null; eq "tháng đóng chặn phát hành" "$(sql "select trang_thai from hoa_don_gtgt where id=$H3")" nhap
sql "update ky_khoa_so set da_dong=0 where nam=2026 and thang=11"
echo "## 21e. Phân quyền"
eq "kinhdoanh xem ds" "$(G k /hoa-don-gtgt)" 200; PL k /hoa-don-gtgt /hoa-don-gtgt/$H3/phat-hanh >/dev/null; eq "kinhdoanh không phát hành được" "$(sql "select trang_thai from hoa_don_gtgt where id=$H3")" nhap
eq "abc 404 xem hóa đơn demo" "$(G a /hoa-don-gtgt/$H3)" 404
PL a /hoa-don-gtgt /hoa-don-gtgt/$H3/phat-hanh >/dev/null; eq "abc không phát hành được" "$(sql "select trang_thai from hoa_don_gtgt where id=$H3")" nhap
G a /hoa-don-gtgt/tao-moi; hasnt "abc không thấy đơn demo" $S/page.html "HDX1"
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/hoa-don-gtgt/$H3/xoa)" 419
eq "excel" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/hoa-don-gtgt?xuat=1" | grep -ci spreadsheetml)" 1
G d1 /; has "menu" $S/page.html "/hoa-don-gtgt"
ketqua
