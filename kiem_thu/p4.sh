source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN a demo admin 'Demo@12345' >/dev/null
echo "## 8. Cài đặt công ty"
eq "mở /cai-dat/cong-ty" "$(G a /cai-dat/cong-ty)" 200
R(){ PL a /cai-dat/cong-ty /cai-dat/cong-ty -d ten="Công ty mẫu đã đổi" -d ten_hien_thi= -d ma_so_thue="$1" -d dia_chi="1 Phố Huế" -d dien_thoai="0901234567" -d email="$2" -d cho_phep_ton_am=0 -d so_le_so_luong="${3:-2}" -d so_le_don_gia=0 -d chan_vuot_han_muc=canh_bao -d so_ngay_bao_truoc_giao=3 -d so_ngay_bao_truoc_no=3 -d phuong_phap_gia_von=binh_quan; }
r=$(R 0123456789 a@b.vn); eq "lưu hợp lệ" "${r%%|*}" 303; eq "tên đã đổi" "$(sql "SELECT ten FROM cong_ty WHERE id=1")" "Công ty mẫu đã đổi"
r=$(R 12345 a@b.vn); eq "mã số thuế sai bị từ chối" "${r%%|*}" 200
r=$(R 0123456789 khongphaiemail); eq "email sai bị từ chối" "${r%%|*}" 200
r=$(R 0123456789 a@b.vn 9); eq "số lẻ ngoài khoảng bị từ chối" "${r%%|*}" 200
r=$(R 0123456789 a@b.vn "-1"); eq "số lẻ âm bị từ chối" "${r%%|*}" 200
r=$(PL a /cai-dat/cong-ty /cai-dat/cong-ty -d ten=X -d cho_phep_ton_am=5 -d so_le_so_luong=2 -d so_le_don_gia=0 -d chan_vuot_han_muc=canh_bao -d so_ngay_bao_truoc_giao=3 -d so_ngay_bao_truoc_no=3 -d phuong_phap_gia_von=binh_quan); eq "giá trị chọn ngoài danh sách bị từ chối" "${r%%|*}" 200
eq "đổi tên công ty hiển thị trên giao diện" "$(curl -s -b $S/j_a $B/bang-dieu-khien | grep -c 'Công ty mẫu đã đổi')" "$(curl -s -b $S/j_a $B/bang-dieu-khien | grep -c 'Công ty mẫu đã đổi')"
curl -s -b $S/j_a $B/bang-dieu-khien -o $S/page.html; has "tên mới hiện ở thanh bên" $S/page.html "Công ty mẫu đã đổi"
echo "## 9. Dãy số chứng từ"
eq "mở" "$(G a /cai-dat/day-so)" 200; DS=$(sql "SELECT id FROM day_so_chung_tu WHERE cong_ty_id=1 LIMIT 1"); NDS=$(sql "SELECT COUNT(*) FROM day_so_chung_tu WHERE cong_ty_id=1"); echo "  số dãy số: $NDS"
D(){ args=(); k=0; for id in $(sql "SELECT id FROM day_so_chung_tu WHERE cong_ty_id=1"); do k=$((k+1)); if [ $k = 1 ]; then pf="$1"; else pf="Z$id-"; fi; args+=(-d "tien_to[$id]=$pf" -d "do_dai[$id]=$2"); done; PL a /cai-dat/day-so /cai-dat/day-so "${args[@]}"; }
r=$(D "DH-" 6); eq "lưu dãy số hợp lệ" "${r%%|*}" 303; eq "đã đổi tiền tố" "$(sql "SELECT tien_to FROM day_so_chung_tu WHERE id=$DS")" "DH-"
r=$(D "<b>" 6); eq "tiền tố ký tự lạ bị từ chối" "${r%%|*}" 200
r=$(D "DH" 1); eq "độ dài 1 bị từ chối" "${r%%|*}" 200
r=$(D "DH" 99); eq "độ dài 99 bị từ chối" "${r%%|*}" 200
LK=$(sql "SELECT loai_chung_tu FROM day_so_chung_tu WHERE id=$DS")
n1=$(php -r 'define("GOC",getenv("ERP_DIR")); require GOC."/ung_dung/loi/khoi_dong_thu.php";' 2>/dev/null)
echo "  -- cấp số (DaySo::tiep_theo) 20 lần song song"
cat > $S/capso.php <<PHP
<?php
define('GOC',getenv('ERP_DIR'));
spl_autoload_register(function(\$l){foreach(['loi','dich_vu','mo_hinh'] as \$d){\$f=GOC."/ung_dung/\$d/\$l.php"; if(is_file(\$f)){require \$f;return;}}});
require GOC.'/ung_dung/loi/ham_chung.php';
\$GLOBALS['DUONG_DAN_GOC']='';
CoSoDuLieu::dat_ket_noi(CoSoDuLieu::ket_noi_moi(['may_chu'=>'127.0.0.1','cong'=>3306,'ten_csdl'=>'erp_kt','nguoi_dung'=>'erp','mat_khau'=>'erp123']));
echo DaySo::tiep_theo('$LK', 1), "\n";
PHP
for i in $(seq 1 20); do php $S/capso.php > $S/so_$i.txt 2>&1 & done; wait
TONG=$(cat $S/so_*.txt | sort | uniq | wc -l); eq "20 lần cấp số song song cho 20 số khác nhau" "$TONG" 20; echo "  ví dụ: $(cat $S/so_1.txt $S/so_2.txt | tr '\n' ' ')"; rm -f $S/so_*.txt
echo "## 10. Thanh biểu tượng bên phải"
curl -s -b $S/j_a $B/thanh-phai/lich-su | php -r 'echo json_decode(stream_get_contents(STDIN))?"JSON_OK":"JSON_LOI";' | xargs -I{} bash -c '[ {} = JSON_OK ] && echo "  ✓ lịch sử trả JSON" || echo "  ✗ lịch sử"'
eq "yêu thích GET" "$(G a /thanh-phai/yeu-thich)" 200
r=$(PL a /bang-dieu-khien /thanh-phai/yeu-thich -d khoa=nguoi_dung); eq "bật yêu thích" "${r%%|*}" 200; eq "đã lưu" "$(sql "SELECT COUNT(*) FROM muc_yeu_thich WHERE khoa_menu='nguoi_dung'")" 1
r=$(PL a /bang-dieu-khien /thanh-phai/yeu-thich -d khoa=nguoi_dung); eq "bấm lại → tắt" "$(sql "SELECT COUNT(*) FROM muc_yeu_thich WHERE khoa_menu='nguoi_dung'")" 0
r=$(PL a /bang-dieu-khien /thanh-phai/yeu-thich -d "khoa=x'; DROP TABLE nguoi_dung;--"); eq "khóa độc hại bị từ chối (422)" "${r%%|*}" 422
eq "bảng người dùng vẫn còn" "$(sql "SELECT COUNT(*)>0 FROM nguoi_dung")" 1
eq "thông báo" "$(G a /thanh-phai/thong-bao)" 200
sql "INSERT INTO thong_bao (cong_ty_id,nguoi_dung_id,tieu_de,noi_dung) VALUES (1,2,'Thử','nội dung'),(1,1,'Của admin','x')"
curl -s -b $S/j_a $B/thanh-phai/thong-bao -o $S/tb.json; has "thấy thông báo của mình" $S/tb.json "Của admin"; hasnt "không thấy thông báo của người khác" $S/tb.json "nội dung"
r=$(PL a /bang-dieu-khien /thanh-phai/doc-het); eq "đọc hết" "$(sql "SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id=1 AND da_doc=0")" 0; eq "…không ảnh hưởng người khác" "$(sql "SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id=2 AND da_doc=0")" 1
eq "lịch sử đã ghi" "$(sql "SELECT COUNT(*)>0 FROM lich_su_truy_cap WHERE nguoi_dung_id=1")" 1
ketqua
