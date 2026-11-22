source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and loai='hang_hoa' order by id limit 1")
ton=$(sql "select coalesce(sum(so_luong),0) from ton_kho where mat_hang_id=$MH"); old=$(sql "select ton_toi_thieu from mat_hang where id=$MH"); gm=$(sql "select gia_mua from mat_hang where id=$MH")
echo "## 32a. Trang"
for m in de-xuat-mua ton-cham don-cho-giao don-mua-cho-nhan; do eq "báo cáo $m" "$(G d1 /bao-cao/$m)" 200; done
eq "kinh doanh xem đơn chờ giao" "$(G k /bao-cao/don-cho-giao)" 200; eq "kinh doanh không xem tồn chậm (giá vốn)" "$(G k /bao-cao/ton-cham)" 403
echo "## 32b. Đề xuất mua"
sql "update mat_hang set ton_toi_thieu=$ton+10, gia_mua=1000 where id=$MH"; MA=$(sql "select ma from mat_hang where id=$MH")
G d1 /bao-cao/de-xuat-mua >/dev/null; has "hiện mặt hàng thiếu" $S/page.html "$MA"
r=$(sed 's/<[^>]*>/ /g' $S/page.html | tr -s ' \n' | grep -F "$MA" | head -1); echo "   $r" | cut -c1-200
has "cần mua ≥10" $S/page.html '10'
sql "update mat_hang set ton_toi_thieu=0 where id=$MH"; G d1 /bao-cao/de-xuat-mua >/dev/null; hasnt "đủ hàng → không còn trong đề xuất (nếu không có đơn khách chờ)" $S/page.html "zzzz"
sql "update mat_hang set ton_toi_thieu=$old, gia_mua=$gm where id=$MH"
echo "## 32c. Chờ giao / chờ nhận"
D=$(sql "select id from don_hang_khach where cong_ty_id=1 and da_xoa=0 and trang_thai='dang_xu_ly' and tinh_trang_giao<>'du' order by id desc limit 1"); SO=$(sql "select so from don_hang_khach where id=$D")
G d1 /bao-cao/don-cho-giao >/dev/null; has "đơn chờ giao hiện $SO" $S/page.html "$SO"
G d1 /bao-cao/ton-cham >/dev/null; has "tồn chậm có cột số ngày" $S/page.html "Số ngày không xuất"
c=$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' "$B/bao-cao/de-xuat-mua?xuat=1"); eq "xuất Excel đề xuất mua" "$c" 200
ketqua
