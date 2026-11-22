source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
HN=$(date +%F); sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang,la_nha_cung_cap,dang_hoat_dong) values (1,'NSX','NCC SX',0,1,1); insert into mat_hang (cong_ty_id,ma,ten,don_vi_id,loai,gia_ban,gia_mua,dang_hoat_dong) values (1,'NVA','Nguyên liệu A',1,'hang_hoa',0,0,1),(1,'NVB','Nguyên liệu B',1,'hang_hoa',0,0,1),(1,'TPX','Thành phẩm X',1,'hang_hoa',500,0,1),(1,'DVX','Dịch vụ X',1,'dich_vu',10,0,1)"
NC=$(sql "select id from doi_tac where ma='NSX'"); A=$(sql "select id from mat_hang where ma='NVA'"); VB=$(sql "select id from mat_hang where ma='NVB'"); TP=$(sql "select id from mat_hang where ma='TPX'"); DV=$(sql "select id from mat_hang where ma='DVX'")
TON(){ sql "select ifnull(sum(so_luong),0) from ton_kho where kho_id=1 and mat_hang_id=$1"; }; GV(){ sql "select gia_von from ton_kho where kho_id=1 and mat_hang_id=$1"; }
nhap(){ MH=$1
  PL d1 /don-dat-ncc/tao-moi /don-dat-ncc/tao-moi -g -d ngay=$HN -d chi_nhanh_id=1 -d nha_cung_cap_id=$NC -d kho_id=1 -d nguoi_phu_trach_id=1 -d "dong[0][mat_hang_id]=$MH" -d "dong[0][so_luong]=$2" -d "dong[0][don_gia]=$3" -d "dong[0][chiet_khau_phan_tram]=0" >/dev/null
  O=$(sql "select max(id) from don_dat_ncc"); PL d1 /don-dat-ncc/$O /don-dat-ncc/$O/xac-nhan >/dev/null; LL=$(sql "select id from don_dat_ncc_dong where don_id=$O")
  PL d1 "/hoa-don-nhan-hang/tao-moi?don_id=$O" "/hoa-don-nhan-hang/tao-moi?don_id=$O" -g -d ngay=$HN -d kho_id=1 -d "sl[$LL]=$2" >/dev/null
  H=$(sql "select max(id) from hoa_don_nhan_hang"); PL d1 /hoa-don-nhan-hang/$H /hoa-don-nhan-hang/$H/ghi-so >/dev/null; }
nhap $A 10 100; nhap $VB 20 50
eq "nhập A 10 @100" "$(TON $A)/$(GV $A)" "10.000/100.0000"; eq "nhập B 20 @50" "$(TON $VB)/$(GV $VB)" "20.000/50.0000"
echo "## 17a. Định mức"
eq "ds 200" "$(G d1 /dinh-muc)" 200; eq "form 200" "$(G d1 /dinh-muc/tao-moi)" 200
DM_ARGS=(-d ten="Công thức X" -d thanh_pham_id=$TP -d so_luong_ra=10 -d chi_phi_khac=100 -d dang_hoat_dong=1 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=2" -d "dong[1][mat_hang_id]=$VB" -d "dong[1][so_luong]=4")
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g "${DM_ARGS[@]}"); eq "tạo định mức 303" "${r%%|*}" 303
DM=$(sql "select max(id) from dinh_muc"); eq "2 dòng NVL" "$(sql "select count(*) from dinh_muc_dong where dinh_muc_id=$DM")" 2; eq "mã DM- tự sinh" "$(sql "select ma from dinh_muc where id=$DM" | sed 's/^[^-]*-0*//')" 1
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g -d ten="" -d thanh_pham_id=$TP -d so_luong_ra=1 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=1"); eq "tên rỗng bị từ chối" "${r%%|*}" 200
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g -d ten=x -d thanh_pham_id=$DV -d so_luong_ra=1 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=1"); eq "thành phẩm là dịch vụ bị từ chối" "${r%%|*}" 200
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g -d ten=x -d thanh_pham_id=$TP -d so_luong_ra=0 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=1"); eq "số lượng ra 0 bị từ chối" "${r%%|*}" 200
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g -d ten=x -d thanh_pham_id=$TP -d so_luong_ra=1); eq "không có NVL bị từ chối" "${r%%|*}" 200
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g -d ten=x -d thanh_pham_id=$TP -d so_luong_ra=1 -d "dong[0][mat_hang_id]=$TP" -d "dong[0][so_luong]=1"); eq "TP là NVL của chính nó bị từ chối" "${r%%|*}" 200
r=$(PL d1 /dinh-muc/tao-moi /dinh-muc/tao-moi -g -d ten=x -d thanh_pham_id=$TP -d so_luong_ra=1 -d chi_phi_khac=-1 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=1"); eq "chi phí âm bị từ chối" "${r%%|*}" 200
eq "xem 200" "$(G d1 /dinh-muc/$DM)" 200; has "xem có NVL" $S/page.html "Nguyên liệu A"
echo "## 17b. Lệnh sản xuất và giá thành"
K1=1; eq "form 200" "$(G d1 "/lenh-san-xuat/tao-moi?dinh_muc_id=$DM")" 200
LSX_ARGS=(-d ngay=$HN -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=3 -d kho_nvl_id=1 -d kho_tp_id=1)
r=$(PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi "${LSX_ARGS[@]}"); eq "tạo lệnh 303" "${r%%|*}" 303
L=$(sql "select max(id) from lenh_san_xuat"); eq "NVL = định mức × 3 (A 6, B 12)" "$(sql "select group_concat(so_luong order by so_dong) from lenh_san_xuat_dong where lenh_id=$L")" "6.000,12.000"
eq "thành phẩm 30, chi phí khác 300" "$(sql "select concat(so_luong_tp,'/',chi_phi_khac) from lenh_san_xuat where id=$L")" "30.000/300.00"
r=$(PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=0 -d kho_nvl_id=1 -d kho_tp_id=1); eq "số mẻ 0 bị từ chối" "${r%%|*}" 200
r=$(PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d dinh_muc_id=9999 -d so_me=1 -d kho_nvl_id=1 -d kho_tp_id=1); eq "định mức sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=1 -d kho_nvl_id=999 -d kho_tp_id=1); eq "kho sai bị từ chối" "${r%%|*}" 200
r=$(PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=2999-01-01 -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=1 -d kho_nvl_id=1 -d kho_tp_id=1); eq "ngày tương lai bị từ chối" "${r%%|*}" 200
PL d1 /lenh-san-xuat/$L /lenh-san-xuat/$L/ghi-so >/dev/null
eq "đã ghi sổ" "$(sql "select da_ghi_so from lenh_san_xuat where id=$L")" 1
eq "tồn A 4" "$(TON $A)" 4.000; eq "tồn B 8" "$(TON $VB)" 8.000; eq "tồn TP 30" "$(TON $TP)" 30.000
eq "giá thành = (600+600+300)/30 = 50" "$(sql "select gia_thanh_don_vi from lenh_san_xuat where id=$L")" 50.0000; eq "giá vốn TP 50" "$(GV $TP)" 50.0000
eq "giá vốn NVL không đổi" "$(GV $A)/$(GV $VB)" "100.0000/50.0000"
eq "sổ kho: 2 dòng xuất + 1 dòng nhập" "$(sql "select count(*) from so_kho where loai_chung_tu in ('san_xuat_nvl','san_xuat_tp') and chung_tu_id=$L")" 3
G d1 /lenh-san-xuat/$L; has "xem hiện giá thành" $S/page.html "50"
PL d1 /lenh-san-xuat/$L /lenh-san-xuat/$L/ghi-so >/dev/null; eq "ghi sổ lần 2 không nhân đôi" "$(TON $TP)" 30.000
PL d1 /dinh-muc/$DM/sua /dinh-muc/$DM/sua -g -d phien_ban=$(sql "select phien_ban from dinh_muc where id=$DM") -d ten="Công thức X v2" -d thanh_pham_id=$TP -d so_luong_ra=10 -d chi_phi_khac=100 -d dang_hoat_dong=1 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=5" >/dev/null
eq "sửa định mức: lệnh cũ giữ công thức" "$(sql "select group_concat(so_luong order by so_dong) from lenh_san_xuat_dong where lenh_id=$L")" "6.000,12.000"
eq "định mức đã đổi" "$(sql "select count(*) from dinh_muc_dong where dinh_muc_id=$DM")" 1
PL d1 /lenh-san-xuat/$L /lenh-san-xuat/$L/bo-ghi-so >/dev/null
eq "bỏ ghi sổ: A 10" "$(TON $A)" 10.000; eq "B 20" "$(TON $VB)" 20.000; eq "TP 0" "$(TON $TP)" 0.000
eq "giá vốn NVL về lại" "$(GV $A)/$(GV $VB)" "100.0000/50.0000"; eq "xóa giá thành" "$(sql "select ifnull(gia_thanh_don_vi,'-') from lenh_san_xuat where id=$L")" "-"
echo "## 17c. Thiếu NVL, đóng tháng, kho khác"
r=$(PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=10 -d kho_nvl_id=1 -d kho_tp_id=1); L2=$(sql "select max(id) from lenh_san_xuat")
PL d1 /lenh-san-xuat/$L2 /lenh-san-xuat/$L2/ghi-so >/dev/null; eq "thiếu NVL không ghi sổ" "$(sql "select da_ghi_so from lenh_san_xuat where id=$L2")" 0; eq "tồn không đổi khi lỗi" "$(TON $A)/$(TON $VB)/$(TON $TP)" "10.000/20.000/0.000"
G d1 /lenh-san-xuat/$L2; eq "xóa lệnh nháp" "$(PL d1 /lenh-san-xuat/$L2 /lenh-san-xuat/$L2/xoa | cut -d'|' -f1)" 303
eq "lệnh đã xóa mềm" "$(sql "select da_xoa from lenh_san_xuat where id=$L2")" 1
eq "không xóa định mức đã có lệnh" "$(PL d1 /dinh-muc/$DM /dinh-muc/$DM/xoa >/dev/null; sql "select da_xoa from dinh_muc where id=$DM")" 0
# kho phụ cho thành phẩm
sql "insert into kho (cong_ty_id,chi_nhanh_id,ma,ten,thu_tu,dang_hoat_dong) values (1,1,'KTP','Kho thành phẩm',3,1)"; KTP=$(sql "select id from kho where ma='KTP' and cong_ty_id=1")
PL d1 /dinh-muc/$DM/sua /dinh-muc/$DM/sua -g -d phien_ban=$(sql "select phien_ban from dinh_muc where id=$DM") -d ten="X v3" -d thanh_pham_id=$TP -d so_luong_ra=10 -d chi_phi_khac=100 -d dang_hoat_dong=1 -d "dong[0][mat_hang_id]=$A" -d "dong[0][so_luong]=2" -d "dong[1][mat_hang_id]=$VB" -d "dong[1][so_luong]=4" >/dev/null
PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=$HN -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=1 -d kho_nvl_id=1 -d kho_tp_id=$KTP >/dev/null; L3=$(sql "select max(id) from lenh_san_xuat")
PL d1 /lenh-san-xuat/$L3 /lenh-san-xuat/$L3/ghi-so >/dev/null
eq "thành phẩm vào kho riêng" "$(sql "select so_luong from ton_kho where kho_id=$KTP and mat_hang_id=$TP")" 10.000; eq "giá thành kho riêng = (200+200+100)/10 = 50" "$(sql "select gia_von from ton_kho where kho_id=$KTP and mat_hang_id=$TP")" 50.0000
PL d1 /lenh-san-xuat/$L3 /lenh-san-xuat/$L3/bo-ghi-so >/dev/null
PD=$(date -d "$(date +%Y-%m-01) -1 day" +%F); PM=$(date -d "$(date +%Y-%m-01) -1 month" +%Y%m)
PL d1 /lenh-san-xuat/tao-moi /lenh-san-xuat/tao-moi -d ngay=$PD -d chi_nhanh_id=1 -d dinh_muc_id=$DM -d so_me=1 -d kho_nvl_id=1 -d kho_tp_id=1 >/dev/null; L4=$(sql "select max(id) from lenh_san_xuat")
G d1 /dong-thang; has "đóng tháng liệt kê lệnh nháp" $S/page.html "Lệnh sản xuất"; sql "update phieu_thu_chi set da_xoa=1 where da_ghi_so=0 and ngay<DATE_FORMAT(CURDATE(),'%Y-%m-01'); update dieu_chinh_cong_no set da_xoa=1 where da_ghi_so=0 and ngay<DATE_FORMAT(CURDATE(),'%Y-%m-01'); update phieu_kho set da_xoa=1 where da_ghi_so=0 and ngay<DATE_FORMAT(CURDATE(),'%Y-%m-01')"
PL d1 /lenh-san-xuat/$L4 /lenh-san-xuat/$L4/ghi-so >/dev/null; PL d1 /dong-thang /dong-thang/$PM/dong >/dev/null
PL d1 /lenh-san-xuat/$L4 /lenh-san-xuat/$L4/bo-ghi-so >/dev/null; eq "tháng đóng chặn bỏ ghi sổ lệnh" "$(sql "select da_ghi_so from lenh_san_xuat where id=$L4")" 1
echo "## 17d. Phân quyền, tách công ty"
eq "kinh doanh chỉ xem được lệnh" "$(G k /lenh-san-xuat)" 200; eq "kinh doanh không tạo được định mức (403)" "$(G k /dinh-muc/tao-moi)" 403
r=$(PL k /dinh-muc /lenh-san-xuat/$L/ghi-so); eq "kinh doanh không ghi sổ (403)" "${r%%|*}" 403
eq "abc không xem lệnh demo 404" "$(G a /lenh-san-xuat/$L)" 404; eq "abc không xem định mức demo 404" "$(G a /dinh-muc/$DM)" 404
PL a /lenh-san-xuat /lenh-san-xuat/$L/ghi-so >/dev/null; eq "abc không ghi sổ được" "$(sql "select da_ghi_so from lenh_san_xuat where id=$L")" 0
G a /lenh-san-xuat; hasnt "abc ds không lộ" $S/page.html "LSX-"
eq "CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -X POST $B/lenh-san-xuat/$L/ghi-so)" 419
eq "excel lệnh" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/lenh-san-xuat?xuat=1" | grep -ci spreadsheetml)" 1
G d1 /; has "menu Lệnh sản xuất" $S/page.html "/lenh-san-xuat"
ketqua
