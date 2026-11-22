source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a abc admin 'Abc@12345' >/dev/null
echo "## 13. Báo cáo"
HN=$(date +%F)
for u in "" /doanh-thu-khach-hang /doanh-thu-mat-hang /nhap-xuat-ton /tuoi-no-phai-thu /tuoi-no-phai-tra; do eq "GET /bao-cao$u" "$(G d1 "/bao-cao$u?tu=2020-01-01&den=$HN")" 200; done
# doanh thu khách: tổng so với SQL
G d1 "/bao-cao/doanh-thu-khach-hang?tu=2020-01-01&den=$HN"
TT=$(sql "select coalesce(sum(tong_thanh_toan-tong_tra_lai),0) from don_hang_khach where cong_ty_id=1 and da_xoa=0 and trang_thai not in ('nhap','da_huy')")
N=$(sql "select count(*) from don_hang_khach where cong_ty_id=1 and da_xoa=0 and trang_thai not in ('nhap','da_huy')")
echo "  (đơn tính: $N, doanh thu thực SQL: $TT)"
TTF=$(S=$S php -r '$s=file_get_contents(getenv("S")."/page.html"); preg_match("/<tfoot>(.*?)<\/tfoot>/s",$s,$m); preg_match_all("/<th[^>]*>(.*?)<\/th>/s",$m[1]??"",$c); $v=end($c[1]); echo (int)preg_replace("/[^0-9]/","",strip_tags($v));' 2>/dev/null)
eq "tổng doanh thu thực khớp SQL" "$TTF" "$(printf '%.0f' $TT)"
# kỳ không có dữ liệu
G d1 "/bao-cao/doanh-thu-khach-hang?tu=2001-01-01&den=2001-01-31"; has "kỳ trống" $S/page.html "Không có dữ liệu"
# nhập xuất tồn: tồn cuối = ton_kho
G d1 "/bao-cao/nhap-xuat-ton?tu=2020-01-01&den=$HN"
SQLT=$(sql "select coalesce(sum(so_luong),0) from so_kho where cong_ty_id=1 and kho_id in (select id from kho where cong_ty_id=1)"); TKT=$(sql "select coalesce(sum(so_luong),0) from ton_kho where cong_ty_id=1")
echo "  (so_kho=$SQLT, ton_kho=$TKT)"
TF=$(S=$S php -r '$s=file_get_contents(getenv("S")."/page.html"); preg_match("/<tfoot>(.*?)<\/tfoot>/s",$s,$m); preg_match_all("/<th[^>]*>(.*?)<\/th>/s",$m[1]??"",$c); echo preg_replace("/[^0-9]/","",strip_tags(end($c[1])));' 2>/dev/null)
eq "tổng tồn cuối kỳ = tổng sổ kho" "$TF" "$(printf "%.0f" ${SQLT#-})"
G d1 "/bao-cao/nhap-xuat-ton?tu=$HN&den=$HN&kho=99999"; has "kho lạ: rỗng" $S/page.html "Không có dữ liệu"
# tuổi nợ: tổng = tổng còn nợ theo đơn
CON=$(sql "select coalesce(sum(x),0) from (select d.tong_thanh_toan-d.tong_tra_lai-coalesce((select sum(if(p.loai='thu',p.so_tien,-p.so_tien)) from phieu_thu_chi p where p.don_hang_id=d.id and p.da_ghi_so=1 and p.da_xoa=0),0) x from don_hang_khach d where d.cong_ty_id=1 and d.da_xoa=0 and d.trang_thai in ('dang_xu_ly','da_san_xuat_xong','da_giao_hang','hoan_tat')) t where x>0.004")
G d1 /bao-cao/tuoi-no-phai-thu
TF=$(S=$S php -r '$s=file_get_contents(getenv("S")."/page.html"); preg_match("/<tfoot>(.*?)<\/tfoot>/s",$s,$m); preg_match_all("/<th[^>]*>(.*?)<\/th>/s",$m[1]??"",$c); echo preg_replace("/[^0-9]/","",strip_tags(end($c[1])));' 2>/dev/null)
eq "tuổi nợ phải thu: tổng khớp SQL ($CON)" "${TF:-0}" "$(printf '%.0f' $CON)"
CON=$(sql "select coalesce(sum(x),0) from (select d.tong_thanh_toan-d.tong_tra_lai-coalesce((select sum(if(p.loai='chi',p.so_tien,-p.so_tien)) from phieu_thu_chi p where p.don_dat_ncc_id=d.id and p.da_ghi_so=1 and p.da_xoa=0),0) x from don_dat_ncc d where d.cong_ty_id=1 and d.da_xoa=0 and d.trang_thai in ('dang_xu_ly','da_nhan_hang','hoan_tat')) t where x>0.004")
G d1 /bao-cao/tuoi-no-phai-tra
TF=$(S=$S php -r '$s=file_get_contents(getenv("S")."/page.html"); preg_match("/<tfoot>(.*?)<\/tfoot>/s",$s,$m); preg_match_all("/<th[^>]*>(.*?)<\/th>/s",$m[1]??"",$c); echo preg_replace("/[^0-9]/","",strip_tags(end($c[1])));' 2>/dev/null)
eq "tuổi nợ phải trả: tổng khớp SQL ($CON)" "${TF:-0}" "$(printf '%.0f' $CON)"
for u in doanh-thu-khach-hang doanh-thu-mat-hang nhap-xuat-ton tuoi-no-phai-thu tuoi-no-phai-tra; do eq "excel $u" "$(curl -s -b $S/j_d1 -D - -o /dev/null "$B/bao-cao/$u?xuat=1" | grep -ci spreadsheetml)" 1; done
eq "ngày sai không lỗi" "$(G d1 '/bao-cao/doanh-thu-mat-hang?tu=abc&den=xyz')" 200
eq "tu > den vẫn chạy" "$(G d1 "/bao-cao/doanh-thu-mat-hang?tu=2030-01-01&den=2020-01-01")" 200
echo "## bảo mật"
sql "insert into vai_tro (cong_ty_id,ma,ten) values (1,'khong_bc','Không báo cáo')" 2>/dev/null
eq "kinhdoanh xem báo cáo (có quyền xem)" "$(G k /bao-cao)" 200; eq "kinhdoanh không xuất Excel: 403" "$(curl -s -b $S/j_k -o /dev/null -w '%{http_code}' "$B/bao-cao/doanh-thu-khach-hang?xuat=1")" 403
eq "chưa đăng nhập" "$(curl -s -o /dev/null -w '%{http_code}' $B/bao-cao)" 302
G a "/bao-cao/doanh-thu-khach-hang?tu=2020-01-01&den=$HN"; hasnt "công ty khác không thấy dữ liệu demo" $S/page.html "Khách Trả Hàng"
eq "báo cáo không tồn tại 404" "$(G d1 /bao-cao/khong-co)" 404
ketqua
