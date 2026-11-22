# Thư viện dùng chung cho bộ kiểm thử tích hợp (bash + curl + mysql).
# Biến môi trường (đều có mặc định): ERP_URL, ERP_DIR, ERP_DB, ERP_DB_USER, ERP_DB_PASS, ERP_DB_HOST, ERP_DB_PORT
KT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ERP_DIR="${ERP_DIR:-$(cd "$KT_DIR/.." && pwd)}"; export ERP_DIR
B="${ERP_URL:-http://127.0.0.1:8080}"; S="${ERP_TMP:-$KT_DIR/.tmp}"; mkdir -p "$S"
ERP_DB="${ERP_DB:-erp_kt}"; ERP_DB_USER="${ERP_DB_USER:-root}"
PASS=0; FAIL=0; FAILS=()
ok(){ if [ "$2" = "1" ] || [ "$2" = "0" -a "$3" = "neg" ]; then PASS=$((PASS+1)); else FAIL=$((FAIL+1)); FAILS+=("$1"); echo "  ✗ $1"; fi; }
eq(){ if [ "$2" = "$3" ]; then PASS=$((PASS+1)); else FAIL=$((FAIL+1)); FAILS+=("$1 (được '$2', cần '$3')"); echo "  ✗ $1 (được '$2', cần '$3')"; fi; }
has(){ if grep -q -- "$3" "$2" 2>/dev/null; then PASS=$((PASS+1)); else FAIL=$((FAIL+1)); FAILS+=("$1 (thiếu '$3')"); echo "  ✗ $1 (thiếu '$3')"; fi; }
hasnt(){ if grep -q -- "$3" "$2" 2>/dev/null; then FAIL=$((FAIL+1)); FAILS+=("$1 (không được có '$3')"); echo "  ✗ $1 (không được có '$3')"; else PASS=$((PASS+1)); fi; }
mysql_kt(){ local h=(); [ -n "$ERP_DB_HOST" ] && h=(-h"$ERP_DB_HOST" -P"${ERP_DB_PORT:-3306}"); if [ -n "$ERP_DB_PASS" ]; then mysql --default-character-set=utf8mb4 "${h[@]}" -u"$ERP_DB_USER" -p"$ERP_DB_PASS" "$@"; else mysql --default-character-set=utf8mb4 "${h[@]}" -u"$ERP_DB_USER" "$@"; fi; }
sql(){ mysql_kt "$ERP_DB" -N -e "$1"; }
tok(){ curl -s -c $S/j_$1 -b $S/j_$1 "$B$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
# P <người> <url lấy token> <url post> [curl args...]  -> in mã HTTP; body ở $S/out.html
P(){ J=$S/j_$1; T=$(tok $1 "$2"); u=$3; shift 3; curl -s -c $J -b $J -o $S/out.html -w "%{http_code}" --data-urlencode "_csrf=$T" "$@" "$B$u" > $S/code; curl -s -b $J -o /dev/null -D $S/hdr --data-urlencode "_csrf=$T" "$@" "$B$u" >/dev/null 2>&1; cat $S/code; }
PL(){ J=$S/j_$1; T=$(tok $1 "$2"); u=$3; shift 3; curl -s -c $J -b $J -o $S/out.html -D $S/hdr -w "%{http_code}|%{redirect_url}" --data-urlencode "_csrf=$T" "$@" "$B$u"; }
DN(){ rm -f $S/j_$1; T=$(tok $1 /dang-nhap); curl -s -c $S/j_$1 -b $S/j_$1 -o $S/out.html -w "%{http_code}" --data-urlencode "_csrf=$T" --data-urlencode "ma_cong_ty=$2" --data-urlencode "ten_dang_nhap=$3" --data-urlencode "mat_khau=$4" $B/dang-nhap; }
HT(){ rm -f $S/j_ht; T=$(tok ht /he-thong/dang-nhap); curl -s -c $S/j_ht -b $S/j_ht -o /dev/null -w "%{http_code}" --data-urlencode "_csrf=$T" --data-urlencode "ten_dang_nhap=$1" --data-urlencode "mat_khau=$2" $B/he-thong/dang-nhap; }
G(){ curl -s -b $S/j_$1 -o $S/page.html -w "%{http_code}" "$B$2"; }
text(){ sed 's/<[^>]*>/ /g' "$1" | tr -s ' \n'; }
ketqua(){ echo; echo "==== $PASS đạt, $FAIL trượt ===="; for f in "${FAILS[@]}"; do echo " - $f"; done; [ "$FAIL" -eq 0 ]; }
