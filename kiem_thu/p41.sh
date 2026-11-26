source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 41. Giới hạn đăng nhập sai theo địa chỉ IP"
sql "delete from lan_dang_nhap_sai"
sql "replace into cai_dat_he_thong (khoa, gia_tri) values ('so_lan_sai_toi_da_theo_ip','4')"
echo "## Sai dưới ngưỡng thì chưa chặn"
for i in 1 2 3 4; do eq "sai lần $i vẫn trả trang đăng nhập" "$(DN ip1 demo "khongco$i" 'sai')" 200; done
eq "đã ghi 4 lần sai" "$(sql "select count(*) from lan_dang_nhap_sai")" 4
echo "## Đủ ngưỡng thì chặn theo IP (khác tài khoản vẫn bị chặn)"
eq "lần sai tiếp theo: 429" "$(DN ip1 demo "khongco5" 'sai')" 429; has "báo quá nhiều lần" $S/out.html "quá nhiều lần"
eq "đúng mật khẩu vẫn bị chặn" "$(DN ip1 demo admin 'Demo@12345')" 429
eq "không có phiên sau khi bị chặn" "$(G ip1 /)" 302
eq "đăng nhập quản trị hệ thống cũng bị chặn" "$(HT quantri 'Quantri@123')" 429
eq "khi đang bị chặn không ghi thêm lần sai" "$(sql "select count(*) from lan_dang_nhap_sai")" 4
echo "## Hết hạn thì đăng nhập lại được"
sql "update lan_dang_nhap_sai set ngay_tao = DATE_SUB(NOW(), INTERVAL 20 MINUTE)"
eq "quá 15 phút: đăng nhập đúng được" "$(DN ip1 demo admin 'Demo@12345')" 303
echo "## Đăng nhập đúng không làm tăng bộ đếm; tắt bằng 0"
sql "delete from lan_dang_nhap_sai"; DN ip1 demo admin 'Demo@12345' >/dev/null
eq "đúng mật khẩu không ghi lần sai" "$(sql "select count(*) from lan_dang_nhap_sai")" 0
sql "replace into cai_dat_he_thong (khoa, gia_tri) values ('so_lan_sai_toi_da_theo_ip','0')"
for i in 1 2 3 4 5 6; do DN ip1 demo "khongco$i" 'sai' >/dev/null; done
eq "0 = tắt giới hạn IP" "$(DN ip1 demo admin 'Demo@12345')" 303
echo "## Cài đặt hệ thống"
sql "delete from lan_dang_nhap_sai"; sql "replace into cai_dat_he_thong (khoa, gia_tri) values ('so_lan_sai_toi_da_theo_ip','100000')"
eq "đăng nhập quản trị" "$(HT quantri 'Quantri@123')" 303
eq "trang cài đặt" "$(G ht /he-thong/cai-dat)" 200
sql "delete from lan_dang_nhap_sai"
ketqua
