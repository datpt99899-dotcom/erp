source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 44. Biểu đồ trên bảng điều khiển"
sql "update nguoi_dung set phai_doi_mat_khau=0"
# Dữ liệu riêng: bảo đảm có tồn kho có giá vốn và một mặt hàng dưới mức tồn tối thiểu
MH=$(sql "select id from mat_hang where cong_ty_id=1 and da_xoa=0 and dang_hoat_dong=1 and loai='hang_hoa' order by id limit 1")
sql "update ton_kho set so_luong=100, gia_von=1000000 where cong_ty_id=1 and mat_hang_id=$MH order by kho_id limit 1"
sql "update mat_hang set ton_toi_thieu=100000 where id=$MH"
DN a demo admin 'Demo@12345' >/dev/null
eq "bảng điều khiển mở được" "$(G a /)" 200
cnt(){ grep -o "$1" $S/page.html | wc -l | tr -d ' '; }
[ "$(cnt 'class="bieu-do')" -ge 3 ] && ok "có từ 3 biểu đồ SVG trở lên" 1 || ok "có từ 3 biểu đồ SVG trở lên" 0
has "biểu đồ doanh thu 12 tháng" $S/page.html 'aria-label="Doanh thu 12 tháng gần nhất"'
has "biểu đồ thu chi" $S/page.html 'aria-label="Thu và chi 12 tháng gần nhất"'
has "biểu đồ khách hàng" $S/page.html 'aria-label="Khách hàng mua nhiều nhất tháng này"'
has "biểu đồ cơ cấu doanh thu theo nhóm" $S/page.html 'aria-label="Cơ cấu doanh thu theo nhóm hàng"'
has "biểu đồ giá trị tồn kho theo nhóm" $S/page.html 'aria-label="Giá trị tồn kho theo nhóm hàng"'
has "có chú thích số chính xác khi rê chuột" $S/page.html "<title>"
hasnt "không dùng script nội tuyến cho biểu đồ" $S/page.html "Chart("
echo "## Tổng giá trị tồn kho theo nhóm khớp báo cáo giá trị tồn"
TK=$(sql "select round(sum(so_luong*gia_von)/1000000,1) from ton_kho where cong_ty_id=1")
TKV=$(echo "$TK" | tr '.' ',' | sed 's/,0$//')
has "tâm vòng khuyên hiện tổng tồn (${TKV} tr)" $S/page.html "${TKV} tr"
echo "## Phân quyền: giá trị tồn kho chỉ hiện với người có quyền xem giá vốn"
VT=$(sql "select id from vai_tro where cong_ty_id=1 and ma='kinh_doanh'"); QG=$(sql "select id from quyen where ma='bao_cao_gia_von.xem'"); QK=$(sql "select id from quyen where ma='phieu_kho.xem'"); sql "delete from vai_tro_quyen where vai_tro_id=$VT and quyen_id=$QG"
sql "insert ignore into vai_tro_quyen (vai_tro_id, quyen_id) values ($VT,$QG),($VT,$QK)"
DN k demo kinhdoanh 'Demo@12345' >/dev/null; G k / >/dev/null
has "nhân viên kinh doanh có quyền giá vốn: thấy giá trị tồn kho" $S/page.html 'aria-label="Giá trị tồn kho theo nhóm hàng"'
sql "delete from vai_tro_quyen where vai_tro_id=$VT and quyen_id=$QG"
DN k demo kinhdoanh 'Demo@12345' >/dev/null; G k / >/dev/null
hasnt "bỏ quyền giá vốn: không còn thấy giá trị tồn kho" $S/page.html 'aria-label="Giá trị tồn kho theo nhóm hàng"'
has "vẫn thấy hàng dưới mức tồn tối thiểu" $S/page.html "Hàng dưới mức tồn tối thiểu"
ketqua
