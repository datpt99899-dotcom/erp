#!/usr/bin/env bash
# Cài lại hệ thống sạch rồi chạy lần lượt toàn bộ bộ kiểm thử tích hợp. In tổng số kiểm tra đạt/trượt.
cd "$(dirname "${BASH_SOURCE[0]}")" || exit 1
bash ./cai_lai.sh || exit 1
tong_dat=0; tong_truot=0
for f in $(ls p*.sh | sort -V); do
  kq=$(timeout 300 bash "./$f" 2>&1 | grep -a "====" | tail -1)
  d=$(echo "$kq" | sed -n 's/.*==== \([0-9]*\) đạt.*/\1/p'); t=$(echo "$kq" | sed -n 's/.*đạt, \([0-9]*\) trượt.*/\1/p')
  printf '%-8s %s\n' "$f" "${kq:-KHÔNG CÓ KẾT QUẢ}"
  tong_dat=$((tong_dat + ${d:-0})); tong_truot=$((tong_truot + ${t:-0}))
done
echo; echo "TỔNG: $tong_dat đạt, $tong_truot trượt"
[ "$tong_truot" -eq 0 ]
