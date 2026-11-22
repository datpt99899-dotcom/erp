source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
echo "## 20a. Bảng giá bán"
eq "ds 200" "$(G d1 /bang-gia-ban)" 200; eq "form 200" "$(G d1 /bang-gia-ban/tao-moi)" 200
MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1"); MH2=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1 offset 1")
KH=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_khach_hang=1 order by id limit 1"); NCC=$(sql "select id from doi_tac where cong_ty_id=1 and da_xoa=0 and la_nha_cung_cap=1 order by id limit 1")
bg(){ PL d1 $1/tao-moi $1/tao-moi -g -d dang_ap_dung=1 "${@:2}"; }
r=$(bg /bang-gia-ban -d ten= -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=100"); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(bg /bang-gia-ban -d ten=x); eq "không dòng bị từ chối" "${r%%|*}" 200
r=$(bg /bang-gia-ban -d ten=x -d "dong[0][mat_hang_id]=999999" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=100"); eq "mặt hàng sai bị từ chối" "${r%%|*}" 200
r=$(bg /bang-gia-ban -d ten=x -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=-5"); eq "giá âm bị từ chối" "${r%%|*}" 200
r=$(bg /bang-gia-ban -d ten=x -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=0" -d "dong[0][don_gia]=5"); eq "SL 0 bị từ chối" "${r%%|*}" 200
r=$(bg /bang-gia-ban -d ten=x -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=5" -d "dong[1][mat_hang_id]=$MH" -d "dong[1][so_luong_tu]=1" -d "dong[1][don_gia]=6"); eq "trùng bậc bị từ chối" "${r%%|*}" 200
r=$(bg /bang-gia-ban -d ten=x -d tu_ngay=2026-12-01 -d den_ngay=2026-11-01 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=5"); eq "ngày ngược bị từ chối" "${r%%|*}" 200
eq "chưa tạo gì" "$(sql "select count(*) from bang_gia")" 0
r=$(bg /bang-gia-ban -d ten=Chung -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=1,000" -d "dong[1][mat_hang_id]=$MH" -d "dong[1][so_luong_tu]=10" -d "dong[1][don_gia]=900"); eq "tạo bảng chung 303" "${r%%|*}" 303
r=$(bg /bang-gia-ban -d ten=Rieng -d doi_tac_id=$KH -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=800"); eq "tạo bảng riêng 303" "${r%%|*}" 303
r=$(bg /bang-gia-ban -d ten=HetHan -d den_ngay=2020-01-01 -d "dong[0][mat_hang_id]=$MH2" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=1"); eq "tạo bảng hết hạn 303" "${r%%|*}" 303
eq "2 dòng bảng chung" "$(sql "select count(*) from bang_gia_dong g join bang_gia b on b.id=g.bang_gia_id where b.ten='Chung'")" 2
eq "giá 1,000 lưu đúng" "$(sql "select min(g.don_gia) from bang_gia_dong g join bang_gia b on b.id=g.bang_gia_id where b.ten='Chung' and g.so_luong_tu=1")" 1000.00
G d1 /bang-gia-ban; has "ds hiện bảng" $S/page.html "Chung"
echo "## 20b. Tra giá"
tg(){ curl -s -b $S/j_d1 "$B/bang-gia/tra-gia?loai=ban&mat_hang_id=$1&doi_tac_id=$2&ngay=${3:-2026-11-16}&so_luong=${4:-1}"; }; 
eq "khách thường SL1 = 1000" "$(tg $MH 0 | grep -o '"gia":[0-9.]*')" '"gia":1000'
eq "khách thường SL10 = 900" "$(tg $MH 0 2026-11-16 10 | grep -o '"gia":[0-9.]*')" '"gia":900'
eq "SL 9 vẫn 1000" "$(tg $MH 0 2026-11-16 9 | grep -o '"gia":[0-9.]*')" '"gia":1000'
eq "khách riêng = 800 (ưu tiên)" "$(tg $MH $KH | grep -o '"gia":[0-9.]*')" '"gia":800'
eq "bảng hết hạn không dùng" "$(tg $MH2 0 | grep -o 'null')" null
eq "bảng hết hạn dùng trong kỳ" "$(tg $MH2 0 2019-06-01 | grep -o '"gia":[0-9.]*')" '"gia":1'
eq "loại mua không lẫn bảng bán" "$(curl -s -b $S/j_d1 "$B/bang-gia/tra-gia?loai=mua&mat_hang_id=$MH&doi_tac_id=0&ngay=2026-11-16&so_luong=1" | grep -o null)" null
eq "loại rác → null" "$(curl -s -b $S/j_d1 "$B/bang-gia/tra-gia?loai=xyz&mat_hang_id=$MH" | grep -o null)" null
BG=$(sql "select id from bang_gia where ten='Chung'"); sql "update bang_gia set dang_ap_dung=0 where id=$BG"
eq "bảng ngừng không dùng (còn riêng cho KH)" "$(tg $MH 0 | grep -o null)" null; sql "update bang_gia set dang_ap_dung=1 where id=$BG"
echo "## 20c. Sửa, xóa, phiên bản"
eq "form sửa 200" "$(G d1 /bang-gia-ban/$BG/sua)" 200; has "form có đơn giá" $S/page.html "900"
PV=$(sql "select phien_ban from bang_gia where id=$BG")
r=$(PL d1 /bang-gia-ban/$BG/sua /bang-gia-ban/$BG/sua -g -d phien_ban=$PV -d ten=Chung2 -d dang_ap_dung=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=1200"); eq "sửa 303" "${r%%|*}" 303
eq "tên mới" "$(sql "select ten from bang_gia where id=$BG")" Chung2; eq "1 dòng sau sửa" "$(sql "select count(*) from bang_gia_dong where bang_gia_id=$BG")" 1
eq "giá mới áp dụng" "$(tg $MH 0 | grep -o '"gia":[0-9.]*')" '"gia":1200'
r=$(PL d1 /bang-gia-ban/$BG/sua /bang-gia-ban/$BG/sua -g -d phien_ban=$PV -d ten=Cu -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=1"); eq "phiên bản cũ bị từ chối" "${r%%|*}" 200
eq "mua: không sửa bảng bán qua URL mua" "$(G d1 /bang-gia-mua/$BG/sua)" 404
echo "## 20d. Bảng giá mua và đơn đặt NCC"
eq "mua ds 200" "$(G d1 /bang-gia-mua)" 200
r=$(PL d1 /bang-gia-mua/tao-moi /bang-gia-mua/tao-moi -g -d dang_ap_dung=1 -d ten=MuaChung -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong_tu]=1" -d "dong[0][don_gia]=500"); eq "tạo giá mua 303" "${r%%|*}" 303
eq "tra giá mua 500" "$(curl -s -b $S/j_d1 "$B/bang-gia/tra-gia?loai=mua&mat_hang_id=$MH&doi_tac_id=$NCC&ngay=2026-11-16&so_luong=1" | grep -o '"gia":[0-9.]*')" '"gia":500'
G d1 /don-dat-ncc/tao-moi; eq "form đơn NCC 200" "$?" 0
echo "## 20e. Phân quyền, công ty khác"
eq "kinhdoanh xem bảng giá bán 200" "$(G k /bang-gia-ban)" 200
eq "kinhdoanh 403 giá mua tạo" "$(G k /bang-gia-mua/tao-moi)" 403
G a /bang-gia-ban; hasnt "abc không thấy bảng demo" $S/page.html "Chung2"
eq "abc 404 sửa bảng demo" "$(G a /bang-gia-ban/$BG/sua)" 404
PL a /bang-gia-ban /bang-gia-ban/$BG/xoa >/dev/null; eq "abc không xóa được" "$(sql "select da_xoa from bang_gia where id=$BG")" 0
eq "abc tra giá không thấy" "$(curl -s -b $S/j_a "$B/bang-gia/tra-gia?loai=ban&mat_hang_id=$MH&doi_tac_id=0&ngay=2026-11-16&so_luong=1" | grep -o null)" null
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/bang-gia-ban/$BG/xoa)" 419
PL d1 /bang-gia-ban /bang-gia-ban/$BG/xoa >/dev/null; eq "xóa mềm" "$(sql "select da_xoa from bang_gia where id=$BG")" 1
G d1 /; has "menu giá bán" $S/page.html "/bang-gia-ban"; has "menu giá mua" $S/page.html "/bang-gia-mua"
ketqua
