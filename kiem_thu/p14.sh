source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
HN=$(date +%F); DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a abc admin 'Abc@12345' >/dev/null
sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang,la_nha_cung_cap,dang_hoat_dong) values (1,'KG','Khách Giá Vốn',1,0,1),(1,'NG','NCC Giá Vốn',0,1,1); insert into mat_hang (cong_ty_id,ma,ten,don_vi_id,loai,gia_ban,gia_mua,dang_hoat_dong) values (1,'GV1','Hàng giá vốn',1,'hang_hoa',400,0,1)"
KH=$(sql "select id from doi_tac where ma='KG'"); NC=$(sql "select id from doi_tac where ma='NG'"); MH=$(sql "select id from mat_hang where ma='GV1'")
GV(){ sql "select gia_von from ton_kho where kho_id=${2:-1} and mat_hang_id=$MH"; }; TON(){ sql "select so_luong from ton_kho where kho_id=${1:-1} and mat_hang_id=$MH"; }
nhap(){ # $1 số lượng $2 đơn giá -> in id hóa đơn đã ghi sổ
  PL d1 /don-dat-ncc/tao-moi /don-dat-ncc/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d nha_cung_cap_id=$NC -d kho_id=1 -d nguoi_phu_trach_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=$1" -d "dong[0][don_gia]=$2" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
  O=$(sql "select max(id) from don_dat_ncc"); PL d1 /don-dat-ncc/$O /don-dat-ncc/$O/xac-nhan >/dev/null; LL=$(sql "select id from don_dat_ncc_dong where don_id=$O")
  PL d1 "/hoa-don-nhan-hang/tao-moi?don_id=$O" "/hoa-don-nhan-hang/tao-moi?don_id=$O" -g -d ngay=$HN -d kho_id=1 -d "sl[$LL]=$1" >/dev/null
  H=$(sql "select max(id) from hoa_don_nhan_hang"); PL d1 /hoa-don-nhan-hang/$H /hoa-don-nhan-hang/$H/ghi-so >/dev/null; echo $H; }
echo "## 14a. Giá vốn bình quân"
H1=$(nhap 10 100); eq "nhập 10 @100: tồn" "$(TON)" 10.000; eq "giá vốn 100" "$(GV)" 100.0000; eq "dòng sổ ghi giá vốn 100" "$(sql "select gia_von from so_kho where loai_chung_tu='hoa_don_nhan_hang' and chung_tu_id=$H1")" 100.0000
H2=$(nhap 10 200); eq "nhập thêm 10 @200: tồn 20" "$(TON)" 20.000; eq "bình quân = 150" "$(GV)" 150.0000
PL d1 /hoa-don-nhan-hang/$H2 /hoa-don-nhan-hang/$H2/bo-ghi-so >/dev/null; eq "bỏ ghi sổ lô 2: tồn 10" "$(TON)" 10.000; eq "giá vốn về 100" "$(GV)" 100.0000
PL d1 /hoa-don-nhan-hang/$H2 /hoa-don-nhan-hang/$H2/ghi-so >/dev/null; eq "ghi lại: 150" "$(GV)" 150.0000
# bán 5 @ 400
PL d1 /don-hang-khach/tao-moi /don-hang-khach/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d khach_hang_id=$KH -d kho_id=1 -d nguoi_phu_trach_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=5" -d "dong[0][don_gia]=400" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
D=$(sql "select max(id) from don_hang_khach"); PL d1 /don-hang-khach/$D /don-hang-khach/$D/xac-nhan >/dev/null; DL=$(sql "select id from don_hang_khach_dong where don_hang_id=$D")
PL d1 "/phieu-xuat-kho/tao-moi?don_hang_id=$D" "/phieu-xuat-kho/tao-moi?don_hang_id=$D" -g -d ngay=$HN -d kho_id=1 -d "sl[$DL]=5" >/dev/null; X=$(sql "select max(id) from phieu_xuat_kho"); PL d1 /phieu-xuat-kho/$X /phieu-xuat-kho/$X/ghi-so >/dev/null
eq "xuất 5: tồn 15" "$(TON)" 15.000; eq "xuất lấy giá vốn 150" "$(sql "select gia_von from so_kho where loai_chung_tu='phieu_xuat_kho' and chung_tu_id=$X")" 150.0000; eq "xuất không đổi giá vốn bình quân" "$(GV)" 150.0000
PL d1 /phieu-xuat-kho/$X /phieu-xuat-kho/$X/bo-ghi-so >/dev/null; eq "bỏ ghi xuất: tồn 20" "$(TON)" 20.000; eq "giá vốn vẫn 150" "$(GV)" 150.0000
PL d1 /phieu-xuat-kho/$X /phieu-xuat-kho/$X/ghi-so >/dev/null
# trả lại khách 2 -> nhập lại theo giá vốn lúc bán (150)
PL d1 "/tra-lai-hang-khach/tao-moi?don_id=$D" "/tra-lai-hang-khach/tao-moi?don_id=$D" -g -d ngay=$HN -d kho_id=1 -d ly_do=thử -d "sl[$DL]=2" >/dev/null; R=$(sql "select max(id) from tra_lai_hang_khach"); PL d1 /tra-lai-hang-khach/$R /tra-lai-hang-khach/$R/ghi-so >/dev/null
eq "khách trả 2: tồn 17" "$(TON)" 17.000; eq "nhập lại giá 150" "$(sql "select gia_von from so_kho where loai_chung_tu='tra_lai_hang_khach' and chung_tu_id=$R")" 150.0000; eq "giá vốn bình quân vẫn 150" "$(GV)" 150.0000
echo "## 14b. Chuyển kho giữ giá vốn"
K2=$(sql "select id from kho where cong_ty_id=1 and ma='KP'"); [ -z "$K2" ] && { sql "insert into kho (cong_ty_id,chi_nhanh_id,ma,ten,thu_tu,dang_hoat_dong) values (1,1,'KP','Kho phụ',2,1)"; K2=$(sql "select id from kho where ma='KP' and cong_ty_id=1"); }
PL d1 /phieu-chuyen-kho/tao-moi /phieu-chuyen-kho/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d kho_di_id=1 -d kho_den_id=$K2 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=7" >/dev/null
C=$(sql "select max(id) from phieu_chuyen_kho"); PL d1 /phieu-chuyen-kho/$C /phieu-chuyen-kho/$C/ghi-so >/dev/null
eq "kho đến giá vốn 150" "$(GV $K2)" 150.0000; eq "kho đi giữ 150" "$(GV 1)" 150.0000; eq "kho đến tồn 7" "$(TON $K2)" 7.000
echo "## 14c. Báo cáo giá vốn"
for u in lai-gop gia-tri-ton-kho; do eq "GET $u" "$(G d1 "/bao-cao/$u?tu=2020-01-01&den=$HN")" 200; done
G d1 "/bao-cao/gia-tri-ton-kho"; VT=$(sql "select round(sum(so_luong*gia_von),0) from ton_kho where cong_ty_id=1 and so_luong<>0")
TF=$(S=$S php -r '$s=file_get_contents(getenv("S")."/page.html"); preg_match("/<tfoot>(.*?)<\/tfoot>/s",$s,$m); preg_match_all("/<th[^>]*>(.*?)<\/th>/s",$m[1]??"",$c); echo preg_replace("/[^0-9]/","",strip_tags(end($c[1])));' 2>/dev/null)
eq "giá trị tồn khớp SQL ($VT)" "$TF" "$VT"
G d1 "/bao-cao/lai-gop?tu=$HN&den=$HN"; has "lãi gộp có hàng" $S/page.html "Hàng giá vốn"
LG=$(sql "select round(sum(-so_luong*400)-sum(-so_luong*gia_von),0) from so_kho where loai_chung_tu='phieu_xuat_kho' and mat_hang_id=$MH and chung_tu_id=$X"); echo "  (lãi gộp kỳ vọng $LG: 5*(400-150))"
has "lãi 1.250 hiển thị" $S/page.html "1.250"; has "doanh thu 1.200 (đã trừ hàng trả 800)" $S/page.html "1.200"; has "giá vốn 450" $S/page.html "450"
eq "excel lãi gộp" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/bao-cao/lai-gop?xuat=1" | grep -ci spreadsheetml)" 1
eq "kinhdoanh không xem lãi gộp 403" "$(G k /bao-cao/lai-gop)" 403; eq "kinhdoanh không xem giá trị tồn 403" "$(G k /bao-cao/gia-tri-ton-kho)" 403
G a "/bao-cao/lai-gop"; hasnt "công ty khác không thấy" $S/page.html "Hàng giá vốn"
echo "## 14d. Đóng tháng"
eq "GET /dong-thang" "$(G d1 /dong-thang)" 200; eq "kinhdoanh 403 đóng tháng" "$(G k /dong-thang)" 403
PM=$(date -d "$(date +%Y-%m-01) -1 month" +%Y%m); PM2=$(date -d "$(date +%Y-%m-01) -2 month" +%Y%m); CM=$(date +%Y%m); NXT=$(date -d "$(date +%Y-%m-01) +1 month" +%Y%m)
# phiếu nháp ngày tháng trước
PD=$(date -d "$(date +%Y-%m-01) -1 day" +%F)
PL d1 /phieu-kho/tao-moi /phieu-kho/tao-moi -g -d loai=nhap -d ngay=$PD -d chi_nhanh_id=1 -d kho_id=1 -d ly_do=thử -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" >/dev/null; PK=$(sql "select max(id) from phieu_kho")
eq "phiếu nháp tháng trước" "$(sql "select da_ghi_so from phieu_kho where id=$PK")" 0
G d1 /dong-thang; has "liệt kê chứng từ chưa ghi sổ" $S/page.html "Phiếu nhập, xuất kho"
PL d1 /dong-thang /dong-thang/$PM/dong >/dev/null; eq "chưa đóng được khi còn phiếu nháp" "$(sql "select count(*) from ky_khoa_so where da_dong=1")" 0
eq "tháng hiện tại không đóng được" "$(PL d1 /dong-thang /dong-thang/$CM/dong >/dev/null; sql "select count(*) from ky_khoa_so where da_dong=1")" 0
PL d1 /phieu-kho/$PK /phieu-kho/$PK/ghi-so >/dev/null; eq "ghi sổ phiếu tháng trước (tháng còn mở)" "$(sql "select da_ghi_so from phieu_kho where id=$PK")" 1
PL d1 /dong-thang /dong-thang/$PM/dong >/dev/null; eq "đóng tháng trước" "$(sql "select da_dong from ky_khoa_so where nam=$(echo $PM|cut -c1-4) and thang=$((10#$(echo $PM|cut -c5-6)))")" 1
eq "đóng tháng chụp tồn kho" "$(sql "select count(*)>0 from ky_khoa_so_ton where cong_ty_id=1 and nam=$(echo $PM|cut -c1-4) and thang=$((10#$(echo $PM|cut -c5-6)))")" 1
eq "ảnh chụp khớp tồn hiện có của phiếu" "$(sql "select sum(so_luong) from ky_khoa_so_ton where cong_ty_id=1 and nam=$(echo $PM|cut -c1-4) and thang=$((10#$(echo $PM|cut -c5-6)))")" "$(sql "select sum(so_luong) from so_kho where cong_ty_id=1 and ngay<=last_day('$(echo $PM|cut -c1-4)-$(echo $PM|cut -c5-6)-01')")"
PL d1 /phieu-kho/$PK /phieu-kho/$PK/bo-ghi-so >/dev/null; eq "bỏ ghi sổ bị chặn khi tháng đã đóng" "$(sql "select da_ghi_so from phieu_kho where id=$PK")" 1
PL d1 /phieu-kho/tao-moi /phieu-kho/tao-moi -g -d loai=nhap -d ngay=$PD -d chi_nhanh_id=1 -d kho_id=1 -d ly_do=thử2 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=1" >/dev/null; P2=$(sql "select max(id) from phieu_kho")
PL d1 /phieu-kho/$P2 /phieu-kho/$P2/ghi-so >/dev/null; eq "ghi sổ phiếu mới trong tháng đã đóng bị chặn" "$(sql "select da_ghi_so from phieu_kho where id=$P2")" 0
# các loại chứng từ khác cũng bị chặn: thu chi
PL d1 /phieu-thu-chi/tao-moi /phieu-thu-chi/tao-moi -g -d loai=thu -d ngay=$PD -d chi_nhanh_id=1 -d tai_khoan_id=1 -d so_tien=10 -d doi_tac_id=$KH -d nhom_cong_no=khach_hang >/dev/null; TC=$(sql "select max(id) from phieu_thu_chi"); PL d1 /phieu-thu-chi/$TC /phieu-thu-chi/$TC/ghi-so >/dev/null
eq "phiếu thu tháng đã đóng bị chặn" "$(sql "select da_ghi_so from phieu_thu_chi where id=$TC")" 0
PL d1 /dieu-chinh-cong-no/tao-moi /dieu-chinh-cong-no/tao-moi -d ngay=$PD -d chi_nhanh_id=1 -d nhom_cong_no=khach_hang -d kieu=tang -d doi_tac_id=$KH -d so_tien=5 --data-urlencode "ly_do=thử" >/dev/null; DC=$(sql "select max(id) from dieu_chinh_cong_no"); PL d1 /dieu-chinh-cong-no/$DC /dieu-chinh-cong-no/$DC/ghi-so >/dev/null
eq "điều chỉnh công nợ tháng đã đóng bị chặn" "$(sql "select da_ghi_so from dieu_chinh_cong_no where id=$DC")" 0
# ngày tháng hiện tại vẫn hoạt động
PL d1 /dieu-chinh-cong-no/tao-moi /dieu-chinh-cong-no/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d nhom_cong_no=khach_hang -d kieu=tang -d doi_tac_id=$KH -d so_tien=5 --data-urlencode "ly_do=thử" >/dev/null; DC2=$(sql "select max(id) from dieu_chinh_cong_no"); PL d1 /dieu-chinh-cong-no/$DC2 /dieu-chinh-cong-no/$DC2/ghi-so >/dev/null
eq "tháng hiện tại vẫn ghi sổ được" "$(sql "select da_ghi_so from dieu_chinh_cong_no where id=$DC2")" 1
# đóng thứ tự: tháng sau tháng trước không có sẵn; thử đóng tháng cách 2 tháng khi đã đóng PM => bị từ chối vì đã đóng/không đúng thứ tự
PL d1 /dong-thang /dong-thang/$PM2/mo >/dev/null; eq "chỉ mở lại tháng đã đóng gần nhất" "$(sql "select da_dong from ky_khoa_so where nam=$(echo $PM|cut -c1-4) and thang=$((10#$(echo $PM|cut -c5-6)))")" 1
eq "nhật ký đóng tháng" "$(sql "select count(*)>0 from nhat_ky where hanh_dong='dong_thang'")" 1
PL d1 /dong-thang /dong-thang/$PM/mo >/dev/null; eq "mở lại tháng" "$(sql "select da_dong from ky_khoa_so where nam=$(echo $PM|cut -c1-4) and thang=$((10#$(echo $PM|cut -c5-6)))")" 0
eq "mở lại tháng xóa ảnh chụp" "$(sql "select count(*) from ky_khoa_so_ton where cong_ty_id=1 and nam=$(echo $PM|cut -c1-4) and thang=$((10#$(echo $PM|cut -c5-6)))")" 0
PL d1 /phieu-kho/$P2 /phieu-kho/$P2/ghi-so >/dev/null; eq "mở lại: ghi sổ được" "$(sql "select da_ghi_so from phieu_kho where id=$P2")" 1
eq "nhật ký mở tháng" "$(sql "select count(*)>0 from nhat_ky where hanh_dong='mo_thang'")" 1
eq "id kỳ sai 404" "$(P d1 /dong-thang /dong-thang/abc/dong)" 404
G d1 /; eq "dashboard 200" "$(G d1 /bang-dieu-khien)" 200
echo "## bảo mật"
eq "kinhdoanh POST đóng tháng 403" "$(P k /bang-dieu-khien /dong-thang/$PM/dong)" 403
eq "công ty khác: ky_khoa_so tách riêng" "$(sql "select count(*) from ky_khoa_so where cong_ty_id=2 and da_dong=1")" 0
eq "CSRF 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/dong-thang/$PM/dong)" 419
ketqua
