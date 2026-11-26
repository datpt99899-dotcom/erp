source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 45. Thuế thu nhập doanh nghiệp (tạm tính, báo cáo KQKD, kết chuyển)"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
# Dữ liệu riêng: một khoản doanh thu đủ lớn để chắc chắn có lãi, bất kể các bài trước để lại gì
sql "insert into but_toan (cong_ty_id, so, ngay, dien_giai, nguon) values (1,'BT-P45','$HN','kiểm thử p45 doanh thu','thu_cong')"
B45=$(sql "select id from but_toan where so='BT-P45' and cong_ty_id=1")
sql "insert into but_toan_dong (cong_ty_id, but_toan_id, tai_khoan_id, no, co) select 1, $B45, (select id from tai_khoan_ke_toan where cong_ty_id=1 and ma='111'), 900000000, 0 union all select 1, $B45, (select id from tai_khoan_ke_toan where cong_ty_id=1 and ma='511'), 0, 900000000"
num(){ echo "$1" | tr -d '.' | tr ',' '.'; }   # 1.234.567,89 -> 1234567.89
echo "## Cài đặt thuế suất"
G d1 /cai-dat/cong-ty >/dev/null; has "có ô thuế suất TNDN" $S/page.html 'name="thue_suat_tndn"'
eq "mặc định 20%" "$(sql "select coalesce((select gia_tri from cai_dat where cong_ty_id=1 and khoa='thue_suat_tndn'),'20')")" 20
BODY=(-d ten="Công ty TNHH Thương mại Lộc Việt" -d so_le_so_luong=2 -d so_le_don_gia=0 -d cho_phep_ton_am=0 -d chan_vuot_han_muc=canh_bao -d so_ngay_bao_truoc_giao=3 -d so_ngay_bao_truoc_no=7 -d phuong_phap_gia_von=binh_quan)
r=$(PL d1 /cai-dat/cong-ty /cai-dat/cong-ty "${BODY[@]}" -d thue_suat_tndn=101); eq "thuế suất 101% bị từ chối" "${r%%|*}" 200
r=$(PL d1 /cai-dat/cong-ty /cai-dat/cong-ty "${BODY[@]}" -d thue_suat_tndn=20); eq "lưu thuế suất 20%" "${r%%|*}" 303
eq "đã lưu" "$(sql "select gia_tri from cai_dat where cong_ty_id=1 and khoa='thue_suat_tndn'")" 20
echo "## Báo cáo kết quả kinh doanh có thuế và lợi nhuận sau thuế"
G d1 "/bao-cao/ket-qua-kinh-doanh?tu=2026-07-01&den=$HN" >/dev/null
has "dòng thuế TNDN tạm tính" $S/page.html "Thuế TNDN tạm tính (20%"
has "dòng lợi nhuận sau thuế" $S/page.html "LỢI NHUẬN SAU THUẾ"
T=$(text $S/page.html)
LT=$(num "$(echo "$T" | grep -o 'TRƯỚC THUẾ THU NHẬP DOANH NGHIỆP [-0-9.,]*' | head -1 | sed 's/.*DOANH NGHIỆP //')")
TH=$(num "$(echo "$T" | grep -o 'chuyển lỗ[^-0-9]*' >/dev/null; echo "$T" | grep -o 'lỗ thì không tính) [-0-9.,]*' | head -1 | sed 's/.*tính) //')")
ST=$(num "$(echo "$T" | grep -o 'LỢI NHUẬN SAU THUẾ [-0-9.,]*' | head -1 | sed 's/.*THUẾ //')")
echo "  [ghi nhận] lãi trước thuế=$LT, thuế=$TH, sau thuế=$ST"
eq "thuế = 20% lãi trước thuế (làm tròn đồng)" "$(awk -v a="$LT" -v b="$TH" 'BEGIN{t=(a>0)?a*0.2:0; d=(-b)-t; if(d<0)d=-d; print (d<1)?"ok":"lech"}')" ok
eq "sau thuế = trước thuế − thuế" "$(awk -v a="$LT" -v b="$TH" -v c="$ST" 'BEGIN{d=c-(a+b); if(d<0)d=-d; print (d<1)?"ok":"lech"}')" ok
echo "## Kết chuyển có ghi nhận thuế TNDN"
G d1 /ke-toan/ket-chuyen?den=$HN >/dev/null; has "màn hình có tùy chọn ghi nhận thuế" $S/page.html 'name="ghi_tndn"'; has "hiện thuế TNDN tạm tính" $S/page.html "Nợ 821 / Có 3334"
n0=$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")
r=$(PL d1 /ke-toan/ket-chuyen /ke-toan/ket-chuyen -d den=$HN -d ghi_tndn=1); eq "kết chuyển 303" "${r%%|*}" 303
BTK=$(sql "select max(id) from but_toan where cong_ty_id=1 and nguon='thu_cong'")
eq "bút toán cân" "$(sql "select round(sum(no)-sum(co),2) from but_toan_dong where but_toan_id=$BTK")" 0.00
V3334=$(sql "select coalesce(round(sum(d.co-d.no),2),0) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where d.but_toan_id=$BTK and t.ma='3334'")
V421=$(sql "select coalesce(round(sum(d.co-d.no),2),0) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where d.but_toan_id=$BTK and t.ma='421'")
V821=$(sql "select coalesce(round(sum(d.no-d.co),2),0) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where d.but_toan_id=$BTK and t.ma='821'")
echo "  [ghi nhận] 3334=$V3334, 421=$V421, 821 ròng=$V821"
[ "$(awk -v a="$V3334" 'BEGIN{print (a>0)?1:0}')" = 1 ] && ok "có ghi nhận thuế phải nộp 3334" 1 || ok "có ghi nhận thuế phải nộp 3334" 0
eq "thuế TNDN = 20% lãi trước thuế (421 + 3334 = lãi trước thuế)" "$(awk -v t="$V3334" -v v="$V421" 'BEGIN{d=t-0.2*(t+v); if(d<0)d=-d; print (d<0.02)?"ok":"lech"}')" ok
eq "821 được kết chuyển về 0" "$(sql "select round(coalesce(sum(d.no-d.co),0),2) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id join but_toan b on b.id=d.but_toan_id where t.cong_ty_id=1 and t.ma='821' and b.ngay<='$HN'")" 0.00
G d1 /bao-cao/can-doi-ke-toan?den=$HN >/dev/null; has "cân đối vẫn cân sau khi ghi thuế" $S/page.html "Tổng tài sản bằng tổng nguồn vốn"
has "3334 xuất hiện trong cân đối" $S/page.html "3334"
echo "## Sổ cái dựng lại không làm mất bút toán kết chuyển"
G d1 "/bao-cao/can-doi-phat-sinh?tu=2026-07-01&den=$HN" >/dev/null
eq "bút toán kết chuyển còn nguyên" "$(sql "select count(*) from but_toan where id=$BTK")" 1
PL d1 /ke-toan/but-toan /ke-toan/but-toan/$BTK/xoa >/dev/null; eq "xóa được để làm lại" "$(sql "select count(*) from but_toan where id=$BTK")" 0
echo "## Không chọn ghi nhận thuế thì chỉ kết chuyển lãi như cũ"
r=$(PL d1 /ke-toan/ket-chuyen /ke-toan/ket-chuyen -d den=$HN); BTK=$(sql "select max(id) from but_toan where cong_ty_id=1 and nguon='thu_cong'")
eq "không có dòng 3334" "$(sql "select count(*) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where d.but_toan_id=$BTK and t.ma='3334'")" 0
PL d1 /ke-toan/but-toan /ke-toan/but-toan/$BTK/xoa >/dev/null
sql "delete from but_toan_dong where but_toan_id=$B45"; sql "delete from but_toan where id=$B45"
ketqua
