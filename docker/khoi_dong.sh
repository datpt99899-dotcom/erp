#!/usr/bin/env bash
# Chạy mỗi lần container web khởi động: chờ CSDL, nạp dữ liệu mẫu nếu CSDL trống, nâng cấp CSDL cũ, rồi chạy lệnh chính (Apache).
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

ket_noi='$c=require "ung_dung/cau_hinh/co_so_du_lieu.php"; $p=new PDO("mysql:host=".$c["may_chu"].";port=".$c["cong"].";dbname=".$c["ten_csdl"], $c["nguoi_dung"], $c["mat_khau"]);'

echo "[erp] Chờ cơ sở dữ liệu..."
for i in $(seq 1 60); do
  if php -r "$ket_noi" >/dev/null 2>&1; then break; fi
  [ "$i" -eq 60 ] && { echo "[erp] Không kết nối được cơ sở dữ liệu sau 2 phút."; exit 1; }
  sleep 2
done

co_bang=$(php -r "$ket_noi echo (int) \$p->query(\"SHOW TABLES LIKE 'cong_ty'\")->rowCount();")
if [ "$co_bang" = "0" ]; then
  if [ "${ERP_NAP_DU_LIEU_MAU:-1}" = "1" ]; then
    echo "[erp] CSDL trống: nạp dữ liệu mẫu (công ty demo, tài khoản admin / Demo@12345)."
    php tien_ich/nap_csdl_mau.php
  else
    echo "[erp] CSDL trống: mở trình duyệt vào /cai-dat để cài đặt."
  fi
else
  echo "[erp] CSDL đã có dữ liệu: áp dụng các bản nâng cấp (chạy lại không sao)."
  php tien_ich/nang_cap_csdl.php || echo "[erp] Cảnh báo: nâng cấp CSDL báo lỗi, xem nhật ký ở trên."
fi

chown -R www-data:www-data luu_tru 2>/dev/null || true
exec "$@"
