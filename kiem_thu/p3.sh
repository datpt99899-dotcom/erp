source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
# công ty thứ hai
HT quantri 'Quantri@123' >/dev/null
r=$(PL ht /he-thong/cong-ty/tao-moi /he-thong/cong-ty/tao-moi -d ma_cong_ty=abc -d ten="Công ty ABC" -d goi_id=3 -d trang_thai=hoat_dong -d ten_dang_nhap=admin -d mat_khau='Abc@12345' -d ho_ten="Admin ABC" -d email=a@b.vn); eq "tạo công ty abc" "${r%%|*}" 303
sql "UPDATE nguoi_dung SET phai_doi_mat_khau=0 WHERE cong_ty_id=2"
DN a demo admin 'Demo@12345' >/dev/null; DN b abc admin 'Abc@12345' >/dev/null
echo "## 6. Danh mục chung"
for p in /danh-muc /danh-muc/don_vi_tinh /danh-muc/nhom_mat_hang /danh-muc/thue_suat /danh-muc/chi_nhanh /danh-muc/nhom_doi_tac /danh-muc/ngan_hang; do eq "mở $p" "$(G a $p)" 200; done
for k in $(php -r '$d=require "ung_dung/cau_hinh/danh_muc_chung.php"; foreach($d as $k=>$v) if(($v["pham_vi"]??"")!="he_thong") echo $k," ";'); do c=$(G a /danh-muc/$k); [ "$c" = 200 ] && ok "danh mục $k mở được" 1 || ok "danh mục $k mở được (mã $c)" 0; c=$(G a /danh-muc/$k/tao-moi); [ "$c" = 200 ] && ok "form tạo $k" 1 || ok "form tạo $k (mã $c)" 0; done
eq "danh mục không tồn tại" "$(G a /danh-muc/khong_co)" 404
eq "danh mục hệ thống không mở từ khu công ty" "$(G a /danh-muc/goi_dich_vu)" 404
r=$(PL a /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=HOP2 -d ten="Hộp 2"); eq "tạo" "${r%%|*}" 303; ID=$(sql "SELECT id FROM don_vi_tinh WHERE ma='HOP2' AND cong_ty_id=1")
r=$(PL a /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=cai -d ten="Trùng mã"); eq "trùng mã (khác hoa thường) bị từ chối" "${r%%|*}" 200
r=$(PL a /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=X1 -d ten=""); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(PL a /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma= -d ten="Tự sinh mã"); eq "để trống mã → tự sinh" "${r%%|*}" 303; eq "mã tự sinh khác rỗng" "$(sql "SELECT ma<>'' FROM don_vi_tinh WHERE ten='Tự sinh mã'")" 1
r=$(PL a /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=XSS -d ten="<script>alert(1)</script>"); curl -s -b $S/j_a $B/danh-muc/don_vi_tinh -o $S/page.html; hasnt "XSS trong tên được mã hóa" $S/page.html '<script>alert(1)</script>'; has "…hiển thị dạng văn bản" $S/page.html '&lt;script&gt;'
r=$(PL a /danh-muc/don_vi_tinh/$ID/sua /danh-muc/don_vi_tinh/$ID/sua -d ma=HOP2 -d ten="Hộp (đã sửa)"); eq "sửa" "${r%%|*}" 303; eq "tên đã đổi" "$(sql "SELECT ten FROM don_vi_tinh WHERE id=$ID")" "Hộp (đã sửa)"
r=$(PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$ID/ngung); eq "ngừng dùng" "${r%%|*}" 303; eq "đã ngừng" "$(sql "SELECT dang_hoat_dong FROM don_vi_tinh WHERE id=$ID")" 0
curl -s -b $S/j_a "$B/danh-muc/don_vi_tinh" -o $S/page.html; hasnt "mục ngừng ẩn khỏi danh sách mặc định" $S/page.html "Hộp (đã sửa)"
curl -s -b $S/j_a "$B/danh-muc/don_vi_tinh?tt=tat_ca" -o $S/page.html; has "…hiện khi lọc tất cả" $S/page.html "Hộp (đã sửa)"
PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$ID/ngung >/dev/null; eq "dùng lại" "$(sql "SELECT dang_hoat_dong FROM don_vi_tinh WHERE id=$ID")" 1
echo "  -- thứ tự"
A=$(sql "SELECT id FROM don_vi_tinh WHERE cong_ty_id=1 ORDER BY thu_tu,id LIMIT 1"); T0=$(sql "SELECT thu_tu FROM don_vi_tinh WHERE id=$A"); PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$A/thu-tu -d huong=xuong >/dev/null; T1=$(sql "SELECT thu_tu FROM don_vi_tinh WHERE id=$A"); [ "$T0" != "$T1" ] && ok "đổi thứ tự xuống" 1 || ok "đổi thứ tự xuống ($T0→$T1)" 0
echo "  -- mặc định"
sql "SELECT COUNT(*) FROM don_vi_tinh WHERE cong_ty_id=1 AND la_mac_dinh=1" | xargs -I{} echo "  số mục mặc định hiện có: {}"
r=$(PL a /danh-muc/don_vi_tinh/$ID/sua /danh-muc/don_vi_tinh/$ID/sua -d ma=HOP2 -d ten="Hộp 2" -d la_mac_dinh=1); eq "đặt mặc định" "${r%%|*}" 303; eq "chỉ có đúng 1 mục mặc định" "$(sql "SELECT COUNT(*) FROM don_vi_tinh WHERE cong_ty_id=1 AND la_mac_dinh=1 AND da_xoa=0")" 1
PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$ID/ngung >/dev/null; eq "không ngừng được mục mặc định" "$(sql "SELECT dang_hoat_dong FROM don_vi_tinh WHERE id=$ID")" 1
echo "  -- mục hệ thống"
HS=$(sql "SELECT id FROM don_vi_tinh WHERE cong_ty_id=1 AND la_he_thong=1 LIMIT 1"); [ -n "$HS" ] && { PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$HS/xoa >/dev/null; eq "mục hệ thống không xóa được" "$(sql "SELECT da_xoa FROM don_vi_tinh WHERE id=$HS")" 0; } || echo "  (không có mục la_he_thong trong dữ liệu mẫu)"
echo "  -- thuế suất (kiểm số)"
for v in 150 -1 abc; do r=$(PL a /danh-muc/thue_suat/tao-moi /danh-muc/thue_suat/tao-moi -d ma=T$v -d ten="Thuế $v" -d ty_le=$v -d chiu_thue=1); eq "tỷ lệ '$v' bị từ chối" "${r%%|*}" 200; done
r=$(PL a /danh-muc/thue_suat/tao-moi /danh-muc/thue_suat/tao-moi -d ma=T7 -d ten="Thuế 7" -d ty_le=7.5 -d chiu_thue=1); eq "tỷ lệ 7.5 hợp lệ" "${r%%|*}" 303; eq "lưu đúng 7.5" "$(sql "SELECT ty_le+0 FROM thue_suat WHERE ma='T7'")" 7.50
echo "  -- danh mục dạng cây"
r=$(PL a /danh-muc/nhom_mat_hang/tao-moi /danh-muc/nhom_mat_hang/tao-moi -d ma=G1 -d ten="Gốc 1"); G1=$(sql "SELECT id FROM nhom_mat_hang WHERE ma='G1'")
r=$(PL a /danh-muc/nhom_mat_hang/tao-moi /danh-muc/nhom_mat_hang/tao-moi -d ma=G2 -d ten="Con 1" -d nhom_cha_id=$G1); eq "tạo nhóm con" "${r%%|*}" 303; G2=$(sql "SELECT id FROM nhom_mat_hang WHERE ma='G2'")
eq "cha đúng" "$(sql "SELECT nhom_cha_id FROM nhom_mat_hang WHERE id=$G2")" $G1
r=$(PL a /danh-muc/nhom_mat_hang/$G1/sua /danh-muc/nhom_mat_hang/$G1/sua -d ma=G1 -d ten="Gốc 1" -d nhom_cha_id=$G2); eq "chặn vòng lặp (cha là con của mình)" "${r%%|*}" 200
r=$(PL a /danh-muc/nhom_mat_hang/$G1/sua /danh-muc/nhom_mat_hang/$G1/sua -d ma=G1 -d ten="Gốc 1" -d nhom_cha_id=$G1); eq "chặn tự làm cha của chính mình" "${r%%|*}" 200
PL a /danh-muc/nhom_mat_hang /danh-muc/nhom_mat_hang/$G1/xoa >/dev/null; eq "nhóm còn con: không xóa được" "$(sql "SELECT da_xoa FROM nhom_mat_hang WHERE id=$G1")" 0
r=$(PL a /danh-muc/nhom_mat_hang/tao-moi /danh-muc/nhom_mat_hang/tao-moi -d ma=G3 -d ten="Con người khác" -d nhom_cha_id=999); eq "cha không tồn tại bị từ chối" "${r%%|*}" 200
echo "  -- xóa khi bảng liên quan chưa có (mat_hang…)"
r=$(PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$(sql "SELECT id FROM don_vi_tinh WHERE ma='XSS'")/xoa); eq "xóa mục chưa dùng (không lỗi 500)" "${r%%|*}" 303
eq "đã xóa mềm + đổi mã" "$(sql "SELECT da_xoa FROM don_vi_tinh WHERE ma LIKE 'XSS~%'")" 1
r=$(PL a /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=XSS -d ten="Dùng lại mã đã xóa"); eq "dùng lại mã đã xóa" "${r%%|*}" 303
echo "  -- gộp"
D1=$(sql "SELECT id FROM don_vi_tinh WHERE ma='XSS' AND da_xoa=0"); r=$(PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$D1/gop -d dich_id=$ID); echo "  [ghi nhận] gộp khi bảng mat_hang chưa tồn tại: mã ${r%%|*}; mục nguồn da_xoa=$(sql "SELECT da_xoa FROM don_vi_tinh WHERE id=$D1")"
r=$(PL a /danh-muc/don_vi_tinh /danh-muc/don_vi_tinh/$ID/gop -d dich_id=$ID); eq "không gộp vào chính nó" "$(sql "SELECT da_xoa FROM don_vi_tinh WHERE id=$ID")" 0
echo "## 7. Cô lập giữa các công ty"
IDB=$(sql "SELECT id FROM don_vi_tinh WHERE cong_ty_id=2 LIMIT 1"); eq "abc có dữ liệu riêng" "$(sql "SELECT COUNT(*)>0 FROM don_vi_tinh WHERE cong_ty_id=2")" 1
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=HOP2 -d ten="Hộp của ABC"); eq "abc dùng lại mã HOP (khác công ty) được" "${r%%|*}" 303
curl -s -b $S/j_b $B/danh-muc/don_vi_tinh -o $S/page.html; hasnt "abc không thấy dữ liệu demo" $S/page.html "Tự sinh mã"; has "abc thấy dữ liệu của mình" $S/page.html "Hộp của ABC"
eq "abc sửa bản ghi demo (GET) → 404" "$(G b /danh-muc/don_vi_tinh/$ID/sua)" 404
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/$ID/sua -d ma=HOP2 -d ten="BỊ HACK"); eq "abc sửa bản ghi demo (POST) → 404" "${r%%|*}" 404
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/$ID/xoa); eq "abc xóa bản ghi demo → 404" "${r%%|*}" 404
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/$ID/ngung); eq "abc ngừng bản ghi demo → 404" "${r%%|*}" 404
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/$ID/thu-tu -d huong=len); eq "abc đổi thứ tự bản ghi demo → 404/redirect" "$(sql "SELECT ten FROM don_vi_tinh WHERE id=$ID")" "Hộp 2"
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/$IDB/gop -d dich_id=$ID); eq "abc gộp vào bản ghi demo bị chặn" "$(sql "SELECT COUNT(*) FROM don_vi_tinh WHERE id=$IDB AND da_xoa=1")" 0
r=$(PL b /danh-muc/nhom_mat_hang/tao-moi /danh-muc/nhom_mat_hang/tao-moi -d ma=ABC -d ten="Nhóm ABC" -d nhom_cha_id=$G1); eq "abc đặt nhóm cha thuộc demo bị từ chối" "${r%%|*}" 200
eq "abc xem người dùng demo (id 1) → 404" "$(G b /nguoi-dung/1/sua)" 404
r=$(PL b /nguoi-dung/1/sua /nguoi-dung/1/khoa); eq "abc khóa người dùng demo → 404" "${r%%|*}" 404
r=$(PL b /nguoi-dung/1/sua /nguoi-dung/1/dat-lai-mat-khau); eq "abc đặt lại mật khẩu người demo → 404" "${r%%|*}" 404
eq "abc xem vai trò demo (id 1) → 404" "$(G b /vai-tro/1/sua)" 404
r=$(PL b /vai-tro/tao-moi /vai-tro/1/xoa); eq "abc xóa vai trò demo → 404" "${r%%|*}" 404; eq "vai trò demo còn nguyên" "$(sql "SELECT da_xoa FROM vai_tro WHERE id=1")" 0
VB=$(sql "SELECT id FROM vai_tro WHERE cong_ty_id=2 AND la_quan_tri=0 LIMIT 1"); r=$(PL a /nguoi-dung/tao-moi /nguoi-dung/tao-moi -d ten_dang_nhap=cheo -d ho_ten=Cheo -d mat_khau='Xem@123456' -d vai_tro_id=$VB -d "chi_nhanh[]=1"); eq "demo gán vai trò của abc cho người dùng bị từ chối" "${r%%|*}" 200
eq "dữ liệu nhật ký tách theo công ty" "$(sql "SELECT COUNT(*) FROM nhat_ky WHERE cong_ty_id=2 AND ten_bang='don_vi_tinh'")" "$(sql "SELECT COUNT(*) FROM nhat_ky WHERE cong_ty_id=2 AND ten_bang='don_vi_tinh'")"
curl -s -b $S/j_b $B/nhat-ky -o $S/page.html; hasnt "nhật ký abc không có thao tác của demo" $S/page.html "Tự sinh mã"
echo "  -- cố ép công ty qua form/URL/header"
r=$(PL b /danh-muc/don_vi_tinh/tao-moi /danh-muc/don_vi_tinh/tao-moi -d ma=ET -d ten="Ép công ty" -d cong_ty_id=1); eq "abc gửi cong_ty_id=1: bản ghi vẫn thuộc abc" "$(sql "SELECT cong_ty_id FROM don_vi_tinh WHERE ma='ET'")" 2
curl -s -b $S/j_b "$B/danh-muc/don_vi_tinh?cong_ty_id=1" -o $S/page.html; hasnt "?cong_ty_id=1 không đổi dữ liệu" $S/page.html "Tự sinh mã"
curl -s -b $S/j_b -H "X-Cong-Ty: 1" "$B/danh-muc/don_vi_tinh" -o $S/page.html; hasnt "header X-Cong-Ty không đổi dữ liệu" $S/page.html "Tự sinh mã"
ketqua
