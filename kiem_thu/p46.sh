source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 46. Báo cáo: In / Lưu PDF và xuất Excel"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
G d1 "/bao-cao/ket-qua-kinh-doanh?tu=2026-07-01&den=$HN" >/dev/null
has "nút In / Lưu PDF" $S/page.html 'data-in-trang'
has "có tiêu đề chỉ hiện khi in" $S/page.html 'chi-khi-in'
has "vẫn có nút Xuất Excel" $S/page.html 'Xuất Excel'
hasnt "không dùng onclick (CSP)" $S/page.html 'onclick='
has "JS xử lý in" /home/claude/erp/public/tai_nguyen/ung_dung.js 'data-in-trang'
has "CSS in A4 ngang" /home/claude/erp/public/tai_nguyen/giao_dien.css '@page{size:A4 landscape'
has "lặp tiêu đề cột mỗi trang" /home/claude/erp/public/tai_nguyen/giao_dien.css 'table-header-group'
code=$(curl -s -o /dev/null -w '%{http_code}' -b "$S/j_d1" "$B/bao-cao/ket-qua-kinh-doanh?tu=2026-07-01&den=$HN&xuat=1"); eq "xuất Excel vẫn chạy" "$code" 200
ketqua
