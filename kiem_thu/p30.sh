source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
echo "## 30a. Báo cáo mới"
for m in doanh-thu-thang doanh-thu-nhan-vien mua-hang-ncc so-quy thu-chi-ly-do chenh-lech-ty-gia ket-qua-kinh-doanh; do eq "báo cáo $m 200" "$(G d1 /bao-cao/$m)" 200; done
G d1 /bao-cao >/dev/null; has "danh sách có Sổ quỹ" $S/page.html "Sổ quỹ tổng hợp"; has "danh sách có Kết quả kinh doanh" $S/page.html "Kết quả kinh doanh"
eq "kinh doanh không xem kết quả KD (giá vốn)" "$(G k /bao-cao/ket-qua-kinh-doanh)" 403
G d1 "/bao-cao/chenh-lech-ty-gia?tu=2026-01-01" >/dev/null; has "chênh lệch tỷ giá có phiếu USD" $S/page.html "USD"
G d1 "/bao-cao/so-quy?tu=2026-11-01&den=2026-11-30" >/dev/null; has "sổ quỹ có Tiền mặt" $S/page.html "Tiền mặt"
G a "/bao-cao/so-quy" >/dev/null; hasnt "công ty khác không thấy quỹ demo" $S/page.html "24.9"
c=$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' "$B/bao-cao/so-quy?xuat=1"); eq "xuất Excel quỹ" "$c" 200
echo "## 30b. Bảng điều khiển"
G d1 / >/dev/null; has "thu chi 6 tháng" $S/page.html "Thu, chi 12 tháng"; has "khách nổi bật" $S/page.html "Khách hàng mua nhiều nhất"
eq "kinh doanh vào bảng điều khiển" "$(G k /)" 200
ketqua
