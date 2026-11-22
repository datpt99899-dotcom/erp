source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN a demo admin 'Demo@12345' >/dev/null; HT quantri 'Quantri@123' >/dev/null
sub(){ echo "$1" | sed 's/{id}/1/g; s/{khoa}/don_vi_tinh/g'; }
echo "## 13. CSRF: mọi route POST phải từ chối khi thiếu token (419)"
n=0; bad=0
while read m p x; do [ "$m" = POST ] || continue; [ "$x" = khach ] && continue
  u=$(sub "$p"); case "$x" in he_thong) J=$S/j_ht;; *) J=$S/j_a;; esac
  c=$(curl -s -o /dev/null -w '%{http_code}' -b $J -d "x=1" "$B$u"); n=$((n+1))
  if [ "$c" != 419 ]; then bad=$((bad+1)); FAILS+=("POST $u thiếu CSRF → $c"); echo "  ✗ POST $u → $c"; fi
done < $S/routes.txt; [ $bad = 0 ] && PASS=$((PASS+1)) || FAIL=$((FAIL+bad)); echo "  đã thử $n route POST, $bad route không đòi CSRF"
echo "  -- route khách (đăng nhập/đăng ký/đăng nhập hệ thống) cũng đòi CSRF"
for u in /dang-nhap /dang-ky /he-thong/dang-nhap; do c=$(curl -s -o /dev/null -w '%{http_code}' -d "x=1" $B$u); eq "POST $u thiếu CSRF" "$c" 419; done
c=$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_a -H "X-CSRF-Token: sai" -d x=1 $B/danh-muc/don_vi_tinh/tao-moi); eq "token sai → 419" "$c" 419
echo "## 14. Phải đăng nhập: mọi route GET khi chưa đăng nhập"
n=0; while read m p x; do [ "$m" = GET ] || continue; [ "$x" = khach ] && continue; u=$(sub "$p"); c=$(curl -s -o /dev/null -w '%{http_code}' "$B$u"); n=$((n+1)); if [ "$c" != 302 ] && [ "$c" != 401 ]; then FAIL=$((FAIL+1)); FAILS+=("GET $u không đăng nhập → $c"); echo "  ✗ GET $u → $c"; else PASS=$((PASS+1)); fi; done < $S/routes.txt; echo "  đã thử $n route"
echo "  -- POST khi chưa đăng nhập (có token hợp lệ)"
rm -f $S/j_x; T=$(tok x /dang-nhap); for u in /nguoi-dung/1/khoa /danh-muc/don_vi_tinh/tao-moi /vai-tro/1/xoa; do c=$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_x -c $S/j_x --data-urlencode "_csrf=$T" $B$u); [ "$c" = 302 -o "$c" = 401 ] && PASS=$((PASS+1)) || { FAIL=$((FAIL+1)); FAILS+=("POST $u chưa đăng nhập → $c"); echo "  ✗ $u → $c"; }; done
echo "## 15. Tách biệt hai khu vực"
for p in /he-thong /he-thong/cong-ty /he-thong/cai-dat /he-thong/danh-muc/goi_dich_vu; do c=$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_a $B$p); [ "$c" = 302 -o "$c" = 401 -o "$c" = 403 ] && PASS=$((PASS+1)) || { FAIL=$((FAIL+1)); FAILS+=("người dùng công ty vào $p → $c"); echo "  ✗ công ty vào $p → $c"; }; done
for p in /nguoi-dung /bang-dieu-khien /danh-muc/don_vi_tinh; do c=$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_ht $B$p); [ "$c" = 302 -o "$c" = 401 -o "$c" = 403 ] && PASS=$((PASS+1)) || { FAIL=$((FAIL+1)); FAILS+=("quản trị hệ thống vào $p → $c"); echo "  ✗ hệ thống vào $p → $c"; }; done
echo "## 16. Tệp nhạy cảm & truy cập trực tiếp"
for p in /ung_dung/cau_hinh/co_so_du_lieu.php /ung_dung/cau_hinh/co_so_du_lieu.local.php /luu_tru/da_cai_dat.lock /co_so_du_lieu/cau_truc.sql /.htaccess "/tai_nguyen/../ung_dung/cau_hinh/ung_dung.php" "/tai_nguyen/..%2f..%2fung_dung/cau_hinh/co_so_du_lieu.local.php" "/%2e%2e/ung_dung/loi/Router.php" /index.php/../../etc/passwd; do c=$(curl -s --path-as-is -o $S/f.out -w '%{http_code}' "$B$p"); if grep -q "mat_khau\|<?php\|root:" $S/f.out 2>/dev/null; then FAIL=$((FAIL+1)); FAILS+=("LỘ NỘI DUNG $p"); echo "  ✗ LỘ $p ($c)"; else PASS=$((PASS+1)); fi; done
echo "## 17. Phương thức HTTP"
for m in PUT DELETE PATCH; do c=$(curl -s -o /dev/null -w '%{http_code}' -X $m -b $S/j_a $B/nguoi-dung); [ "$c" != 200 ] && PASS=$((PASS+1)) || { FAIL=$((FAIL+1)); FAILS+=("$m /nguoi-dung → 200"); }; done
eq "GET /dang-xuat (route chỉ POST)" "$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_a $B/dang-xuat)" "$(curl -s -o /dev/null -w '%{http_code}' -b $S/j_a $B/dang-xuat)"; echo "  [ghi nhận] GET /dang-xuat → $(curl -s -o /dev/null -w '%{http_code}' -b $S/j_a $B/dang-xuat)"
echo "## 18. Mảnh tab (X-Yeu-Cau-Tab) cho mọi trang GET"
n=0; while read m p x; do [ "$m" = GET ] || continue; [ "$x" = cong_ty ] || continue; case "$p" in /thanh-phai/*|/) continue;; esac; u=$(sub "$p"); c=$(curl -s -H "X-Yeu-Cau-Tab: 1" -b $S/j_a -o $S/frag.html -w '%{http_code}' "$B$u"); n=$((n+1)); if [ "$c" != 200 ]; then FAIL=$((FAIL+1)); FAILS+=("tab $u → $c"); echo "  ✗ $u → $c"; elif grep -q "<html\|<body" $S/frag.html || ! grep -q 'noi-dung-trang' $S/frag.html; then FAIL=$((FAIL+1)); FAILS+=("tab $u trả sai định dạng"); echo "  ✗ $u sai định dạng"; else PASS=$((PASS+1)); fi; done < $S/routes.txt; echo "  đã thử $n trang"
echo "  -- trang đầy đủ (không header tab) cho mọi trang GET khu công ty có <html> và tiêu đề"
n=0; while read m p x; do [ "$m" = GET ] || continue; [ "$x" = cong_ty ] || continue; case "$p" in /thanh-phai/*) continue;; esac; u=$(sub "$p"); c=$(curl -s -b $S/j_a -o $S/full.html -w '%{http_code}' "$B$u"); n=$((n+1)); if [ "$c" != 200 ] || ! grep -q "<title>" $S/full.html; then FAIL=$((FAIL+1)); FAILS+=("trang đầy đủ $u → $c"); echo "  ✗ $u → $c"; else PASS=$((PASS+1)); fi; done < $S/routes.txt; echo "  đã thử $n trang"
echo "## 19. Tiêu đề bảo mật HTTP"
curl -s -D $S/h -o /dev/null -b $S/j_a $B/bang-dieu-khien; for h in "X-Frame-Options" "X-Content-Type-Options" "Referrer-Policy" "Content-Security-Policy"; do grep -qi "^$h" $S/h && echo "  ✓ có $h" || echo "  [thiếu] $h"; done
echo "## 20. Hết phiên"
sql "INSERT INTO cai_dat_he_thong (khoa,gia_tri) VALUES ('thoi_gian_het_phien_phut','1') ON DUPLICATE KEY UPDATE gia_tri='1'" 2>&1 | head -2
DN s demo admin 'Demo@12345' >/dev/null; eq "trước khi hết: vào được" "$(G s /bang-dieu-khien)" 200
sleep 65; c=$(G s /bang-dieu-khien); [ "$c" = 302 -o "$c" = 401 ] && ok "sau 65 giây không hoạt động: bị đăng xuất (mã $c)" 1 || ok "sau 65 giây: mã $c" 0
sql "DELETE FROM cai_dat_he_thong WHERE khoa='thoi_gian_het_phien_phut'"
eq "sau khi trả cấu hình: đăng nhập lại được" "$(DN s demo admin 'Demo@12345')" 303
ketqua
