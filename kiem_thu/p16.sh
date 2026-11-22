source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a abc admin 'Abc@12345' >/dev/null
AD=$(sql "select id from nguoi_dung where cong_ty_id=1 and ten_dang_nhap='admin'"); KD=$(sql "select id from nguoi_dung where cong_ty_id=1 and ten_dang_nhap='kinhdoanh'")
sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang,la_nha_cung_cap,dang_hoat_dong) values (1,'KCV','Khách CV',1,0,1)"; KH=$(sql "select id from doi_tac where ma='KCV'")
echo "## 16a. Công việc"
eq "ds 200" "$(G d1 /cong-viec)" 200; eq "của tôi 200" "$(G d1 /cong-viec-cua-toi)" 200; eq "form 200" "$(G d1 /cong-viec/tao-moi)" 200
YESTERDAY=$(date -d yesterday +%F)
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="Gọi lại khách" -d nguoi_nhan_id=$KD -d han=$YESTERDAY -d uu_tien=cao -d khach_hang_id=$KH); eq "giao việc 303" "${r%%|*}" 303
CV=$(sql "select max(id) from cong_viec"); eq "trạng thái mới" "$(sql "select trang_thai from cong_viec where id=$CV")" moi; eq "người giao là admin" "$(sql "select nguoi_tao_id from cong_viec where id=$CV")" $AD
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="" -d nguoi_nhan_id=$KD); eq "tiêu đề rỗng bị từ chối" "${r%%|*}" 200
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="x" -d nguoi_nhan_id=99999); eq "người nhận sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="x" -d nguoi_nhan_id=$KD -d uu_tien=bay); eq "ưu tiên sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="x" -d nguoi_nhan_id=$KD -d han=abc); eq "hạn sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="x" -d nguoi_nhan_id=$KD -d co_hoi_id=99999); eq "cơ hội sai bị từ chối" "${r%%|*}" 200
eq "xem 200" "$(G d1 /cong-viec/$CV)" 200; has "xem có khách" $S/page.html "Khách CV"
G d1 "/cong-viec?tt=qua_han"; has "lọc quá hạn" $S/page.html "Gọi lại khách"; has "nhãn quá hạn" $S/page.html "Quá hạn"
echo "## 16b. Phạm vi của tôi / vai trò kinh doanh"
G k /cong-viec-cua-toi; has "kinh doanh thấy việc được giao" $S/page.html "Gọi lại khách"
sql "update cong_viec set nguoi_nhan_id=$AD, nguoi_tao_id=$AD where 1=0"
r=$(PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="Việc riêng admin" -d nguoi_nhan_id=$AD); CV2=$(sql "select max(id) from cong_viec")
G d1 /cong-viec-cua-toi; has "admin thấy việc của mình" $S/page.html "Việc riêng admin"; hasnt "admin không thấy việc người khác ở 'của tôi'" $S/page.html "Gọi lại khách"
G k /cong-viec-cua-toi; hasnt "kinh doanh không thấy việc admin" $S/page.html "Việc riêng admin"
eq "kinh doanh xem việc admin 404 (phạm vi của mình)" "$(G k /cong-viec/$CV2)" 404
PL k /cong-viec/$CV /cong-viec/$CV/trang-thai -d trang_thai=dang_lam >/dev/null; eq "người nhận đổi trạng thái" "$(sql "select trang_thai from cong_viec where id=$CV")" dang_lam
PL k /cong-viec/$CV2 /cong-viec/$CV2/trang-thai -d trang_thai=xong >/dev/null; eq "không đổi được việc không thấy" "$(sql "select trang_thai from cong_viec where id=$CV2")" moi
PL d1 /cong-viec/$CV /cong-viec/$CV/trang-thai -d trang_thai=xong >/dev/null; eq "hoàn thành" "$(sql "select trang_thai from cong_viec where id=$CV")" xong; eq "có ngày xong" "$(sql "select ngay_xong is not null from cong_viec where id=$CV")" 1
G d1 "/cong-viec?tt=qua_han"; hasnt "xong thì hết quá hạn" $S/page.html "Gọi lại khách"
PL d1 /cong-viec/$CV /cong-viec/$CV/trang-thai -d trang_thai=bay >/dev/null; eq "trạng thái sai bị từ chối" "$(sql "select trang_thai from cong_viec where id=$CV")" xong
PL d1 /cong-viec/$CV /cong-viec/$CV/trang-thai -d trang_thai=moi >/dev/null; eq "mở lại xóa ngày xong" "$(sql "select ifnull(ngay_xong,'-') from cong_viec where id=$CV")" "-"
PV=$(sql "select phien_ban from cong_viec where id=$CV"); r=$(PL d1 /cong-viec/$CV/sua /cong-viec/$CV/sua -d tieu_de="Gọi lại khách 2" -d nguoi_nhan_id=$KD -d uu_tien=thap -d phien_ban=$PV); eq "sửa 303" "${r%%|*}" 303; eq "đã đổi" "$(sql "select concat(tieu_de,uu_tien) from cong_viec where id=$CV")" "Gọi lại khách 2thap"
r=$(PL d1 /cong-viec/$CV/sua /cong-viec/$CV/sua -d tieu_de="Cũ" -d nguoi_nhan_id=$KD -d phien_ban=$PV); eq "phiên bản cũ bị từ chối" "${r%%|*}" 200
eq "tìm ký tự đặc biệt" "$(G d1 '/cong-viec?q=%25_%5C')" 200
eq "excel" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/cong-viec?xuat=1" | grep -ci spreadsheetml)" 1
echo "## 16c. Gắn cơ hội, tách công ty, bảo mật"
sql "insert into co_hoi_ban_hang (cong_ty_id,so,ten,chi_nhanh_id,khach_hang_id,nguoi_tao_id) values (1,'CH-T1','Cơ hội gắn việc',1,$KH,$AD)"; CH=$(sql "select id from co_hoi_ban_hang where so='CH-T1'")
eq "form từ cơ hội 200" "$(G d1 /cong-viec/tao-moi?co_hoi_id=$CH)" 200; has "điền sẵn cơ hội" $S/page.html "Cơ hội gắn việc"
PL d1 /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="Việc cơ hội" -d nguoi_nhan_id=$AD -d co_hoi_id=$CH >/dev/null; CV3=$(sql "select max(id) from cong_viec"); eq "tự lấy khách từ cơ hội" "$(sql "select khach_hang_id from cong_viec where id=$CV3")" $KH
G d1 /cong-viec/$CV3; has "xem có liên kết cơ hội" $S/page.html "CH-T1"
eq "abc không xem việc demo (404)" "$(G a /cong-viec/$CV)" 404; PL a /cong-viec /cong-viec/$CV/xoa >/dev/null; eq "abc không xóa được" "$(sql "select da_xoa from cong_viec where id=$CV")" 0
G a /cong-viec; hasnt "abc ds không lộ việc demo" $S/page.html "Gọi lại khách"
r=$(PL a /cong-viec/tao-moi /cong-viec/tao-moi -d tieu_de="x" -d nguoi_nhan_id=$AD); eq "abc không giao cho người công ty khác" "${r%%|*}" 200
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/cong-viec/$CV/xoa)" 419
PL d1 /cong-viec/$CV /cong-viec/$CV/xoa >/dev/null; eq "xóa" "$(sql "select da_xoa from cong_viec where id=$CV")" 1
G d1 /; has "menu Công việc của tôi" $S/page.html "/cong-viec-cua-toi"
ketqua
