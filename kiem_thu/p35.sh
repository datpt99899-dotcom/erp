source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
eq "trang 200" "$(G d1 /ke-toan/ket-chuyen?den=$HN)" 200; has "có lãi lỗ" $S/page.html "chuyển vào 421"
G d1 /bao-cao/can-doi-ke-toan?den=$HN >/dev/null; L0=$(grep -ao "Lãi (lỗ) lũy kế chưa kết chuyển[^0-9-]*[-0-9.]*" $S/page.html | head -1); echo "trước: $L0"
n0=$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")
r=$(PL d1 /ke-toan/ket-chuyen /ke-toan/ket-chuyen -d den=$HN); eq "kết chuyển 303" "${r%%|*}" 303
eq "thêm 1 bút toán" "$(sql "select count(*)-$n0 from but_toan where cong_ty_id=1 and nguon='thu_cong'")" 1
BTK=$(sql "select max(id) from but_toan where cong_ty_id=1 and nguon='thu_cong'")
eq "bút toán cân" "$(sql "select round(sum(no)-sum(co),2) from but_toan_dong where but_toan_id=$BTK")" 0.00
eq "có dòng 421" "$(sql "select count(*) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where d.but_toan_id=$BTK and t.ma='421'")" 1
G d1 /bao-cao/can-doi-ke-toan?den=$HN >/dev/null; has "cân đối vẫn cân" $S/page.html "Tổng tài sản bằng tổng nguồn vốn"
eq "doanh thu về 0" "$(sql "select round(coalesce(sum(d.co-d.no),0),2) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id join but_toan b on b.id=d.but_toan_id where t.cong_ty_id=1 and t.ma='511' and b.ngay<='$HN'")" 0.00
PL d1 /ke-toan/ket-chuyen /ke-toan/ket-chuyen -d den=$HN >/dev/null; eq "chạy lại không tạo thêm" "$(sql "select count(*)-$n0 from but_toan where cong_ty_id=1 and nguon='thu_cong'")" 1
r=$(PL d1 /ke-toan/ket-chuyen /ke-toan/ket-chuyen -d den=2099-01-01); eq "ngày tương lai không tạo" "$(sql "select count(*)-$n0 from but_toan where cong_ty_id=1 and nguon='thu_cong'")" 1
eq "kinh doanh bị chặn" "$(G k /ke-toan/ket-chuyen)" 403
PL d1 /ke-toan/but-toan /ke-toan/but-toan/$BTK/xoa >/dev/null; eq "xóa được để làm lại" "$(sql "select count(*) from but_toan where id=$BTK")" 0
ketqua
