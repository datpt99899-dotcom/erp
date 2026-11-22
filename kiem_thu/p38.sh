source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
echo "## 38a. Hồ sơ nhân viên mở rộng"
B1="-d ho_ten=NV+Hoso -d chi_nhanh_id=1 -d ngay_vao_lam=2026-01-05 -d luong_co_ban=10000000 -d phu_cap=0 -d so_nguoi_phu_thuoc=0 -d dong_bao_hiem=1 -d dang_lam=1"
n=$(sql "select count(*) from nhan_vien")
PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi $B1 -d email=khong-phai-email >/dev/null; eq "email sai bị chặn" "$(sql "select count(*)-$n from nhan_vien")" 0
PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi $B1 -d ma_so_thue=123 >/dev/null; eq "MST sai bị chặn" "$(sql "select count(*)-$n from nhan_vien")" 0
PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi $B1 -d ngay_sinh=2027-01-01 >/dev/null; eq "ngày sinh tương lai bị chặn" "$(sql "select count(*)-$n from nhan_vien")" 0
PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi $B1 -d ngay_nghi_viec=2025-01-01 -d dang_lam=0 >/dev/null; eq "nghỉ việc trước ngày vào làm bị chặn" "$(sql "select count(*)-$n from nhan_vien")" 0
PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi $B1 -d "so_tai_khoan=12 34;drop" >/dev/null; eq "số TK sai bị chặn" "$(sql "select count(*)-$n from nhan_vien")" 0
PL d1 /nhan-vien/tao-moi /nhan-vien/tao-moi $B1 -d email=nv@congty.vn -d ma_so_thue=0312345678 -d ngay_sinh=1995-03-04 -d ngan_hang=Vietcombank -d "so_tai_khoan=0011 0022 33" >/dev/null; eq "tạo hợp lệ" "$(sql "select count(*)-$n from nhan_vien")" 1
V=$(sql "select id from nhan_vien order by id desc limit 1")
eq "lưu đủ trường" "$(sql "select concat(email,'|',ma_so_thue,'|',ngay_sinh,'|',ngan_hang,'|',so_tai_khoan) from nhan_vien where id=$V")" "nv@congty.vn|0312345678|1995-03-04|Vietcombank|0011002233"
PV=$(sql "select phien_ban from nhan_vien where id=$V")
PL d1 /nhan-vien/$V/sua /nhan-vien/$V/sua $B1 -d ma_so_thue=0312345678 -d dang_lam=0 -d phien_ban=$PV >/dev/null; eq "nghỉ việc tự điền ngày" "$(sql "select ngay_nghi_viec is not null from nhan_vien where id=$V")" 1
G d1 /nhan-vien/$V/sua >/dev/null; has "form hiện MST" $S/page.html "0312345678"
G d1 "/nhan-vien?q=0312345678" >/dev/null; has "tìm theo MST" $S/page.html "NV Hoso"
ketqua
