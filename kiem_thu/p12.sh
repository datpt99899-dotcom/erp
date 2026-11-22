source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a abc admin 'Abc@12345' >/dev/null
echo "## 12. In chứng từ"
M1=$(sql "select min(id) from mat_hang where loai='hang_hoa'"); HN=$(date +%F)
PL d1 /phieu-kho/tao-moi /phieu-kho/tao-moi -g -d loai=nhap -d ngay=$HN -d chi_nhanh_id=1 -d kho_id=1 -d ly_do=Nhập-test -d "dong[0][mat_hang_id]=$M1" -d "dong[0][so_luong]=3" >/dev/null
for K in "don-hang-khach:don_hang_khach" "don-dat-ncc:don_dat_ncc" "hoa-don-nhan-hang:hoa_don_nhan_hang" "phieu-xuat-kho:phieu_xuat_kho" "phieu-kho:phieu_kho" "phieu-chuyen-kho:phieu_chuyen_kho" "phieu-kiem-ke:phieu_kiem_ke" "phieu-thu-chi:phieu_thu_chi"; do
  U=${K%%:*}; T=${K##*:}; ID=$(sql "select max(id) from $T where da_xoa=0" 2>/dev/null); SO=$(sql "select so from $T where id=${ID:-0}")
  if [ -z "$ID" ] || [ "$ID" = NULL ]; then echo "  (không có dữ liệu $T)"; continue; fi
  eq "in $U 200" "$(G d1 /in/$U/$ID)" 200; has "$U có số phiếu" $S/page.html "$SO"; has "$U có chỗ ký" $S/page.html "Ký, ghi rõ"; hasnt "$U không có menu" $S/page.html "thanh-ben"
  eq "$U công ty khác 404" "$(G a /in/$U/$ID)" 404
done
eq "id không tồn tại 404" "$(G d1 /in/don-hang-khach/99999999)" 404
eq "kinhdoanh in thu chi 403" "$(G k /in/phieu-thu-chi/1)" 403
eq "chưa đăng nhập" "$(curl -s -o /dev/null -w '%{http_code}' $B/in/don-hang-khach/1)" 302
T=$(sql "select max(id) from phieu_thu_chi"); G d1 /in/phieu-thu-chi/$T; has "bằng chữ" $S/page.html "Bằng chữ:.*đồng"
G d1 /don-hang-khach/$(sql "select max(id) from don_hang_khach"); has "nút In trên màn hình xem" $S/page.html "/in/don-hang-khach/"
eq "ghi nhật ký in" "$(sql "select count(*)>0 from nhat_ky where hanh_dong='in'")" 1
ketqua
