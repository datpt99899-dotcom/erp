source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a abc admin 'Abc@12345' >/dev/null
echo "## 15a. Cơ hội bán hàng"
sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang,la_nha_cung_cap,dang_hoat_dong) values (1,'KCRM','Khách CRM',1,0,1),(1,'NCRM','NCC CRM',0,1,1)"
KH=$(sql "select id from doi_tac where ma='KCRM'"); NC=$(sql "select id from doi_tac where ma='NCRM'")
eq "danh sách 200" "$(G d1 /co-hoi-ban-hang)" 200; eq "form 200" "$(G d1 /co-hoi-ban-hang/tao-moi)" 200
r=$(PL d1 /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="Dự án A" -d khach_hang_id=$KH -d chi_nhanh_id=1 -d gia_tri_du_kien=1,000,000 -d ngay_du_kien_chot=2026-12-31); eq "tạo cơ hội 303" "${r%%|*}" 303
r=$(PL d1 /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="Dự án A" -d khach_hang_id=$KH -d chi_nhanh_id=1 -d gia_tri_du_kien=1000000); eq "tạo cơ hội 303 (lần 2)" "${r%%|*}" 303
CH=$(sql "select max(id) from co_hoi_ban_hang"); eq "số tự sinh đúng dãy" "$(sql "select so from co_hoi_ban_hang where id=$CH" | sed "s/^[^-]*-//")" 000002
eq "giá trị lưu" "$(sql "select gia_tri_du_kien from co_hoi_ban_hang where id=$CH")" 1000000.00; eq "mới, xác suất 10" "$(sql "select concat(giai_doan,xac_suat) from co_hoi_ban_hang where id=$CH")" moi10
r=$(PL d1 /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="" -d khach_hang_id=$KH -d chi_nhanh_id=1); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(PL d1 /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="X" -d khach_hang_id=$NC -d chi_nhanh_id=1); eq "NCC không phải khách bị từ chối" "${r%%|*}" 200
r=$(PL d1 /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="X" -d khach_hang_id=$KH -d chi_nhanh_id=999); eq "chi nhánh sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="X" -d khach_hang_id=$KH -d chi_nhanh_id=1 -d gia_tri_du_kien=-5); eq "giá trị âm bị từ chối" "${r%%|*}" 200
eq "xem 200" "$(G d1 /co-hoi-ban-hang/$CH)" 200; has "xem có tên khách" $S/page.html "Khách CRM"
PV=$(sql "select phien_ban from co_hoi_ban_hang where id=$CH")
r=$(PL d1 /co-hoi-ban-hang/$CH/sua /co-hoi-ban-hang/$CH/sua -d ten="Dự án A2" -d khach_hang_id=$KH -d chi_nhanh_id=1 -d phien_ban=$PV); eq "sửa 303" "${r%%|*}" 303; eq "tên đã đổi" "$(sql "select ten from co_hoi_ban_hang where id=$CH")" "Dự án A2"
r=$(PL d1 /co-hoi-ban-hang/$CH/sua /co-hoi-ban-hang/$CH/sua -d ten="Cũ" -d khach_hang_id=$KH -d chi_nhanh_id=1 -d phien_ban=$PV); eq "phiên bản cũ bị từ chối" "${r%%|*}" 200
for gd in lien_he:25 bao_gia:50 dam_phan:75 thang:100; do g=${gd%%:*}; x=${gd##*:}; PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/giai-doan -d giai_doan=$g >/dev/null; eq "→ $g" "$(sql "select concat(giai_doan,xac_suat) from co_hoi_ban_hang where id=$CH")" "$g$x"; done
PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/giai-doan -d giai_doan=thua >/dev/null; eq "thua cần lý do" "$(sql "select giai_doan from co_hoi_ban_hang where id=$CH")" thang
PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/giai-doan -d giai_doan=thua -d ly_do_thua="Giá cao" >/dev/null; eq "thua có lý do" "$(sql "select concat(giai_doan,xac_suat,ly_do_thua) from co_hoi_ban_hang where id=$CH")" "thua0Giá cao"
PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/giai-doan -d giai_doan=bay >/dev/null; eq "giai đoạn sai bị từ chối" "$(sql "select giai_doan from co_hoi_ban_hang where id=$CH")" thua
PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/giai-doan -d giai_doan=moi >/dev/null; eq "mở lại về mới, xóa lý do" "$(sql "select concat(giai_doan,ifnull(ly_do_thua,'-')) from co_hoi_ban_hang where id=$CH")" "moi-"
G d1 "/co-hoi-ban-hang?gd=moi"; has "lọc giai đoạn" $S/page.html "Dự án A2"; G d1 "/co-hoi-ban-hang?gd=thang"; hasnt "lọc thắng không có" $S/page.html "Dự án A2"
G d1 "/co-hoi-ban-hang?q=%25"; eq "tìm ký tự đặc biệt không lỗi" "$(G d1 '/co-hoi-ban-hang?q=%25_%5C')" 200
eq "excel cơ hội" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/co-hoi-ban-hang?xuat=1" | grep -ci spreadsheetml)" 1
echo "## 15b. Sự kiện chăm sóc"
eq "ds sự kiện 200" "$(G d1 /su-kien-crm)" 200; eq "form có sẵn từ cơ hội" "$(G d1 /su-kien-crm/tao-moi?co_hoi_id=$CH)" 200; has "điền sẵn khách" $S/page.html "Khách CRM"
r=$(PL d1 /su-kien-crm/tao-moi /su-kien-crm/tao-moi -d loai=goi_dien -d tieu_de="Gọi báo giá" -d co_hoi_id=$CH -d chi_nhanh_id=1 -d han=2020-01-01); eq "tạo sự kiện 303" "${r%%|*}" 303
SK=$(sql "select max(id) from su_kien_crm"); eq "tự lấy khách từ cơ hội" "$(sql "select khach_hang_id from su_kien_crm where id=$SK")" $KH
r=$(PL d1 /su-kien-crm/tao-moi /su-kien-crm/tao-moi -d loai=bay -d tieu_de="x" -d chi_nhanh_id=1); eq "loại sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /su-kien-crm/tao-moi /su-kien-crm/tao-moi -d loai=khac -d tieu_de="" -d chi_nhanh_id=1); eq "tiêu đề rỗng bị từ chối" "${r%%|*}" 200
r=$(PL d1 /su-kien-crm/tao-moi /su-kien-crm/tao-moi -d loai=khac -d tieu_de="x" -d chi_nhanh_id=1 -d co_hoi_id=99999); eq "cơ hội không tồn tại bị từ chối" "${r%%|*}" 200
G d1 "/su-kien-crm?tt=qua_han"; has "quá hạn liệt kê" $S/page.html "Gọi báo giá"; has "nhãn quá hạn" $S/page.html "Quá hạn"
PL d1 /su-kien-crm /su-kien-crm/$SK/hoan-thanh -d xong=1 >/dev/null; eq "hoàn thành" "$(sql "select da_xong from su_kien_crm where id=$SK")" 1; eq "có ngày xong" "$(sql "select ngay_xong is not null from su_kien_crm where id=$SK")" 1
G d1 "/su-kien-crm?tt=qua_han"; hasnt "xong thì hết quá hạn" $S/page.html "Gọi báo giá"
PL d1 /su-kien-crm /su-kien-crm/$SK/hoan-thanh -d xong=0 >/dev/null; eq "mở lại" "$(sql "select da_xong from su_kien_crm where id=$SK")" 0
PV=$(sql "select phien_ban from su_kien_crm where id=$SK"); r=$(PL d1 /su-kien-crm/$SK/sua /su-kien-crm/$SK/sua -d loai=gap_mat -d tieu_de="Gặp trực tiếp" -d co_hoi_id=$CH -d chi_nhanh_id=1 -d phien_ban=$PV); eq "sửa sự kiện 303" "${r%%|*}" 303; eq "đã đổi loại" "$(sql "select loai from su_kien_crm where id=$SK")" gap_mat
G d1 /co-hoi-ban-hang/$CH; has "xem cơ hội hiện sự kiện" $S/page.html "Gặp trực tiếp"
PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/xoa >/dev/null; eq "không xóa cơ hội còn sự kiện" "$(sql "select da_xoa from co_hoi_ban_hang where id=$CH")" 0
eq "excel sự kiện" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/su-kien-crm?xuat=1" | grep -ci spreadsheetml)" 1
PL d1 /su-kien-crm /su-kien-crm/$SK/xoa >/dev/null; eq "xóa sự kiện" "$(sql "select da_xoa from su_kien_crm where id=$SK")" 1
PL d1 /co-hoi-ban-hang/$CH /co-hoi-ban-hang/$CH/xoa >/dev/null; eq "xóa cơ hội" "$(sql "select da_xoa from co_hoi_ban_hang where id=$CH")" 1
echo "## 15c. Phân quyền, tách công ty"
sql "insert into co_hoi_ban_hang (cong_ty_id,so,ten,chi_nhanh_id,khach_hang_id,nguoi_tao_id) select 1,'CH-KEEP','Giữ',1,$KH,1"; KP=$(sql "select id from co_hoi_ban_hang where so='CH-KEEP'")
eq "abc không thấy cơ hội của demo (404)" "$(G a /co-hoi-ban-hang/$KP)" 404
PL a /co-hoi-ban-hang /co-hoi-ban-hang/$KP/giai-doan -d giai_doan=thang >/dev/null; eq "abc không đổi được giai đoạn" "$(sql "select giai_doan from co_hoi_ban_hang where id=$KP")" moi
G a /co-hoi-ban-hang; hasnt "abc ds không có" $S/page.html "CH-KEEP"
eq "abc: gợi ý khách không lộ khách demo" "$(curl -s -b $S/j_a "$B/crm/khach-hang-goi-y?q=CRM" | grep -c 'Khách CRM')" 0
eq "demo gợi ý khách 200" "$(G d1 '/crm/khach-hang-goi-y?q=CRM')" 200; has "gợi ý có khách" $S/page.html "KCRM"; hasnt "gợi ý không có NCC" $S/page.html "NCRM"
sql "update doi_tac set nguoi_phu_trach_id=(select id from nguoi_dung where ten_dang_nhap='kinhdoanh' and cong_ty_id=1) where id=$KH"; r=$(PL k /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="Của KD" -d khach_hang_id=$KH -d chi_nhanh_id=1); eq "kinh doanh tạo được" "${r%%|*}" 303
sql "update doi_tac set nguoi_phu_trach_id=(select id from nguoi_dung where ten_dang_nhap='kinhdoanh' and cong_ty_id=1) where id=$KH"; r=$(PL k /co-hoi-ban-hang/tao-moi /co-hoi-ban-hang/tao-moi -d ten="Của KD" -d khach_hang_id=$KH -d chi_nhanh_id=1); sql "update co_hoi_ban_hang set nguoi_tao_id=1 where so='CH-KEEP'"
eq "CSRF thiếu → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/co-hoi-ban-hang/$KP/xoa)" 419
sql "insert into vai_tro (cong_ty_id,ma,ten,pham_vi_du_lieu,la_quan_tri) values (1,'chi_xem_crm','Chỉ xem CRM','tat_ca',0)" 2>/dev/null
echo "## 15d. Menu và trang"
G d1 /; has "menu có Cơ hội bán hàng" $S/page.html "/co-hoi-ban-hang"; has "menu có Sự kiện chăm sóc" $S/page.html "/su-kien-crm"
ketqua
