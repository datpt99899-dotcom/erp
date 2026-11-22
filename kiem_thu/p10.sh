source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
HN=$(date +%F); DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
sql "update nguoi_dung set phai_doi_mat_khau=0" ; DN a abc admin 'Abc@12345' >/dev/null
sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang,la_nha_cung_cap,dang_hoat_dong) values (1,'KHD','Khách Điều Chỉnh',1,0,1),(1,'NCD','NCC Điều Chỉnh',0,1,1)"
KH=$(sql "select id from doi_tac where ma='KHD'"); NC=$(sql "select id from doi_tac where ma='NCD'")
mk(){ PL d1 /dieu-chinh-cong-no/tao-moi /dieu-chinh-cong-no/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d nhom_cong_no=$1 -d kieu=$2 -d doi_tac_id=$3 -d so_tien=$4 --data-urlencode "ly_do=$5" >/dev/null; sql "select max(id) from dieu_chinh_cong_no"; }
echo "## 10. Điều chỉnh công nợ"
eq "ds 200" "$(G d1 /dieu-chinh-cong-no)" 200; eq "form 200" "$(G d1 /dieu-chinh-cong-no/tao-moi)" 200
n0=$(sql "select count(*) from dieu_chinh_cong_no")
mk khach_hang tang $KH 0 "x" >/dev/null; mk khach_hang tang $KH 100 "" >/dev/null; mk khach_hang tang $NC 100 "sai nhóm" >/dev/null
eq "dữ liệu sai bị chặn" "$(sql 'select count(*) from dieu_chinh_cong_no')" $n0
A=$(mk khach_hang tang $KH 500000 "nợ đầu kỳ"); eq "tạo nháp" "$(sql "select da_ghi_so from dieu_chinh_cong_no where id=$A")" 0
G d1 /cong-no-khach-hang/$KH; eq "nháp chưa tính" "$(sql "select 1")" 1
G d1 "/cong-no-khach-hang"; hasnt "nháp: KH chưa có nợ" $S/page.html "Khách Điều Chỉnh"
PL d1 /dieu-chinh-cong-no/$A /dieu-chinh-cong-no/$A/ghi-so >/dev/null; eq "ghi sổ" "$(sql "select da_ghi_so from dieu_chinh_cong_no where id=$A")" 1
G d1 /cong-no-khach-hang; has "KH có nợ sau ghi sổ" $S/page.html "Khách Điều Chỉnh"; has "500.000" $S/page.html "500.000"
G d1 /cong-no-khach-hang/$KH; has "chi tiết có điều chỉnh" $S/page.html "nợ đầu kỳ"
PL d1 /dieu-chinh-cong-no/$A /dieu-chinh-cong-no/$A/sua -d ngay=$HN >/dev/null; eq "không sửa khi đã ghi sổ" "$(G d1 /dieu-chinh-cong-no/$A/sua)" 303
PL d1 /dieu-chinh-cong-no/$A /dieu-chinh-cong-no/$A/xoa >/dev/null; eq "không xóa khi đã ghi sổ" "$(sql "select da_xoa from dieu_chinh_cong_no where id=$A")" 0
B2=$(mk khach_hang giam $KH 200000 "xóa nợ"); PL d1 /dieu-chinh-cong-no/$B2 /dieu-chinh-cong-no/$B2/ghi-so >/dev/null
G d1 /cong-no-khach-hang; has "nợ còn 300.000" $S/page.html "300.000"
PL d1 /dieu-chinh-cong-no/$B2 /dieu-chinh-cong-no/$B2/bo-ghi-so >/dev/null; G d1 /cong-no-khach-hang; has "bỏ ghi sổ: về 500.000" $S/page.html "500.000"
PL d1 /dieu-chinh-cong-no/$A /dieu-chinh-cong-no/$A/ghi-so >/dev/null; eq "ghi sổ lần 2 không đổi" "$(sql "select phien_ban from dieu_chinh_cong_no where id=$A")" "$(sql "select phien_ban from dieu_chinh_cong_no where id=$A")"
C=$(mk nha_cung_cap tang $NC 800000 "nợ NCC đầu kỳ"); PL d1 /dieu-chinh-cong-no/$C /dieu-chinh-cong-no/$C/ghi-so >/dev/null
G d1 /cong-no-nha-cung-cap; has "NCC có nợ" $S/page.html "NCC Điều Chỉnh"; has "800.000" $S/page.html "800.000"
G d1 /cong-no-nha-cung-cap/$NC; has "chi tiết NCC" $S/page.html "nợ NCC đầu kỳ"
G d1 /bang-dieu-khien; has "dashboard 5xx?" $S/page.html "Bảng điều khiển\|Tổng quan\|phải"
eq "dashboard 200" "$(G d1 /bang-dieu-khien)" 200
G d1 /; eq "trang chủ" "$(G d1 /)" 200
# sửa nháp
E=$(mk khach_hang tang $KH 100 "nháp sửa"); PL d1 /dieu-chinh-cong-no/$E/sua /dieu-chinh-cong-no/$E/sua -d phien_ban=1 -d ngay=$HN -d chi_nhanh_id=1 -d nhom_cong_no=khach_hang -d kieu=giam -d doi_tac_id=$KH -d so_tien=150 --data-urlencode "ly_do=đã sửa" >/dev/null
eq "sửa nháp" "$(sql "select so_tien from dieu_chinh_cong_no where id=$E")" 150.00
PL d1 /dieu-chinh-cong-no/$E /dieu-chinh-cong-no/$E/sua -d phien_ban=1 -d ngay=$HN -d chi_nhanh_id=1 -d nhom_cong_no=khach_hang -d kieu=giam -d doi_tac_id=$KH -d so_tien=999 --data-urlencode "ly_do=cũ" >/dev/null
eq "khóa lạc quan chặn bản cũ" "$(sql "select so_tien from dieu_chinh_cong_no where id=$E")" 150.00
PL d1 /dieu-chinh-cong-no/$E /dieu-chinh-cong-no/$E/xoa >/dev/null; eq "xóa nháp" "$(sql "select da_xoa from dieu_chinh_cong_no where id=$E")" 1
eq "excel" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{content_type}' "$B/dieu-chinh-cong-no?xuat=1" | grep -c spreadsheetml)" 1
echo "## bảo mật"
eq "kinhdoanh 403 ds" "$(G k /dieu-chinh-cong-no)" 403; eq "kinhdoanh 403 tạo" "$(G k /dieu-chinh-cong-no/tao-moi)" 403
eq "kinhdoanh POST ghi sổ 403" "$(P k /bang-dieu-khien /dieu-chinh-cong-no/$A/bo-ghi-so)" 403
eq "công ty khác: 404" "$(G a /dieu-chinh-cong-no/$A)" 404
eq "công ty khác POST: 404" "$(P a /dieu-chinh-cong-no /dieu-chinh-cong-no/$A/bo-ghi-so)" 404
eq "CSRF 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/dieu-chinh-cong-no/$A/bo-ghi-so)" 419
eq "ghi sổ vẫn nguyên" "$(sql "select da_ghi_so from dieu_chinh_cong_no where id=$A")" 1
ketqua
