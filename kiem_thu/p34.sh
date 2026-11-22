source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
eq "cân đối kế toán 200" "$(G d1 '/bao-cao/can-doi-ke-toan?den=2026-12-31')" 200
has "tài sản = nguồn vốn" $S/page.html "Tổng tài sản bằng tổng nguồn vốn"
has "có dòng lãi lỗ lũy kế" $S/page.html "lũy kế chưa kết chuyển"
eq "danh sách báo cáo 200" "$(G d1 /bao-cao)" 200; has "liệt kê trong danh sách" $S/page.html "Bảng cân đối kế toán"
eq "kinh doanh không có quyền kế toán bị chặn" "$(G k /bao-cao/can-doi-ke-toan)" 403
eq "dòng chênh lệch cân = 0" "$(sql "select round(sum(no)-sum(co),2) from but_toan_dong")" 0.00
ketqua
