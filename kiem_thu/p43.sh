source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 43. HTTPS và tiêu đề bảo mật"
L=$ERP_DIR/ung_dung/cau_hinh/ung_dung.local.php; rm -f "$L"
H(){ curl -s -o /dev/null -D $S/h.txt "$@"; }
hdr(){ tr -d '\r' < $S/h.txt | grep -i "^$1:" | head -1; }
echo "## Tiêu đề luôn có"
H $B/dang-nhap
for k in "X-Frame-Options: SAMEORIGIN" "X-Content-Type-Options: nosniff" "Referrer-Policy: same-origin" "Cross-Origin-Opener-Policy: same-origin" "Cross-Origin-Resource-Policy: same-origin" "Cache-Control: no-store"; do
  eq "có $k" "$(hdr "${k%%:*}")" "$k"; done
has "Permissions-Policy tắt camera, micro, vị trí" $S/h.txt "camera=(), microphone=(), geolocation=()"
has "CSP chặn nguồn lạ" $S/h.txt "default-src 'self'"; has "CSP dùng nonce" $S/h.txt "nonce-"; has "CSP cấm object" $S/h.txt "object-src 'none'"
hasnt "HTTP thường không có HSTS" $S/h.txt "Strict-Transport-Security"
echo "## Qua HTTPS (proxy báo X-Forwarded-Proto)"
H -H "X-Forwarded-Proto: https" $B/dang-nhap
has "có HSTS" $S/h.txt "Strict-Transport-Security: max-age=31536000"
hasnt "chưa bắt buộc: không includeSubDomains" $S/h.txt "includeSubDomains"
[ -n "$(hdr Set-Cookie | grep -i "; secure")" ] && ok "cookie phiên có Secure" 1 || ok "cookie phiên có Secure" 0
has "cookie phiên HttpOnly" $S/h.txt "HttpOnly"
has "cookie phiên SameSite" $S/h.txt "SameSite"
echo "## Bắt buộc HTTPS"
printf "<?php\nreturn ['bat_buoc_https' => true];\n" > "$L"
H $B/dang-nhap?x=1; eq "HTTP bị chuyển hướng 301" "$(head -1 $S/h.txt | tr -d '\r' | awk '{print $2}')" 301
has "chuyển tới https và giữ đường dẫn" $S/h.txt "Location: https://127.0.0.1/dang-nhap?x=1"
H -X POST $B/dang-nhap; eq "POST HTTP cũng bị chuyển" "$(head -1 $S/h.txt | tr -d '\r' | awk '{print $2}')" 301
H -H "Host: evil.com/x" $B/dang-nhap; eq "Host lạ có ký tự cấm: 400" "$(head -1 $S/h.txt | tr -d '\r' | awk '{print $2}')" 400
H -H "X-Forwarded-Proto: https" $B/dang-nhap; eq "qua proxy HTTPS: không chuyển hướng" "$(head -1 $S/h.txt | tr -d '\r' | awk '{print $2}')" 200
has "bật includeSubDomains khi bắt buộc" $S/h.txt "includeSubDomains"
printf "<?php\nreturn ['bat_buoc_https' => true, 'tin_cay_x_forwarded_proto' => false];\n" > "$L"
H -H "X-Forwarded-Proto: https" $B/dang-nhap; eq "không tin proxy: giả mạo X-Forwarded-Proto vẫn bị chuyển" "$(head -1 $S/h.txt | tr -d '\r' | awk '{print $2}')" 301
rm -f "$L"
H $B/dang-nhap; eq "tắt cấu hình: lại chạy bình thường" "$(head -1 $S/h.txt | tr -d '\r' | awk '{print $2}')" 200
echo "## Trang in phiếu chạy được dưới CSP (không dùng script nội tuyến thiếu nonce)"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a demo admin 'Demo@12345' >/dev/null
ID=$(sql "select id from phieu_thu_chi where cong_ty_id=1 and da_xoa=0 limit 1"); G a /in/phieu-thu-chi/$ID >/dev/null
has "script in có nonce" $S/page.html '<script nonce="'; hasnt "không còn onclick nội tuyến" $S/page.html "onclick="
has "nút in" $S/page.html 'id="nut-in"'
ketqua
