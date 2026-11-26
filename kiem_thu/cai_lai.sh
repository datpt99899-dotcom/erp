#!/usr/bin/env bash
# Dựng lại hệ thống sạch để chạy kiểm thử: xóa CSDL kiểm thử, xóa cấu hình cục bộ, chạy lại trình cài đặt (có công ty mẫu).
# Cần: máy chủ web đang chạy tại ERP_URL (mặc định http://127.0.0.1:8080), MySQL/MariaDB có người dùng erp / mật khẩu erp123 (hoặc đặt ERP_APP_DB_USER, ERP_APP_DB_PASS).
source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
APP_USER="${ERP_APP_DB_USER:-erp}"; APP_PASS="${ERP_APP_DB_PASS:-erp123}"
mysql_kt -e "DROP DATABASE IF EXISTS $ERP_DB; CREATE DATABASE $ERP_DB CHARACTER SET utf8mb4"
rm -f "$ERP_DIR/luu_tru/da_cai_dat.lock" "$ERP_DIR/ung_dung/cau_hinh/co_so_du_lieu.local.php" "$S"/j_*
curl -s -c "$S/j_0" -b "$S/j_0" "$B/cai-dat" -o /dev/null
PL 0 /cai-dat /cai-dat -d may_chu=127.0.0.1 -d cong=3306 -d ten_csdl="$ERP_DB" -d nguoi_dung="$APP_USER" -d mat_khau_csdl="$APP_PASS" \
  -d ten_dang_nhap=quantri -d ho_ten=QT -d mat_khau='Quantri@123' -d mat_khau_2='Quantri@123' -d cong_ty_mau=1 >/dev/null
# Mọi bộ kiểm thử chạy từ cùng một IP: nới giới hạn đăng nhập sai theo IP (p41 tự đặt lại để kiểm thử riêng).
sql "replace into cai_dat_he_thong (khoa, gia_tri) values ('so_lan_sai_toi_da_theo_ip','100000')"
echo "Đã cài lại hệ thống kiểm thử (CSDL $ERP_DB)."
