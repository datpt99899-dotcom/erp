source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
echo "## 42. Sổ cái được lưu, chỉ dựng lại khi dữ liệu nguồn đổi"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN a demo admin 'Demo@12345' >/dev/null
U="/bao-cao/can-doi-phat-sinh?tu=2026-07-01&den=2026-11-30"
MAXID(){ sql "select coalesce(max(id),0) from but_toan where cong_ty_id=1 and nguon<>'thu_cong'"; }
DUNG_LAI(){ G a "$U" >/dev/null; MAXID; }
sql "delete from cai_dat where cong_ty_id=1 and khoa='so_cai_dau_van_tay'"
eq "xem lần đầu: 200" "$(G a "$U")" 200
M1=$(MAXID); [ "$M1" -gt 0 ] && ok "có bút toán tự sinh" 1 || ok "có bút toán tự sinh" 0
eq "đã lưu dấu vân tay" "$(sql "select count(*) from cai_dat where cong_ty_id=1 and khoa='so_cai_dau_van_tay'")" 1
echo "## Xem lại khi không đổi: không dựng lại (id bút toán giữ nguyên)"
G a "$U" >/dev/null; G a /bao-cao/so-cai >/dev/null; G a /bao-cao/can-doi-ke-toan >/dev/null
eq "id bút toán không đổi" "$(MAXID)" "$M1"
echo "## Sửa trực tiếp bằng SQL một phiếu thu: sổ được dựng lại và số mới đúng"
PT=$(sql "select id from phieu_thu_chi where cong_ty_id=1 and da_ghi_so=1 and da_xoa=0 and loai='thu' and nhom_cong_no='khach_hang' and so_tien=so_tien_cong_no and (so_tien_ngoai_te is null or so_tien_ngoai_te=0) order by id limit 1")
T0=$(sql "select round(sum(d.co),2) from but_toan_dong d join but_toan b on b.id=d.but_toan_id where b.nguon='phieu_thu_chi' and b.nguon_id=$PT")
G a "$U" >/dev/null
sql "update phieu_thu_chi set so_tien=so_tien+1000, so_tien_cong_no=so_tien_cong_no+1000 where id=$PT"
M2=$(DUNG_LAI); [ "$M2" -gt "$M1" ] && ok "dữ liệu đổi nên dựng lại" 1 || ok "dữ liệu đổi nên dựng lại" 0
T1=$(sql "select round(sum(d.co),2) from but_toan_dong d join but_toan b on b.id=d.but_toan_id where b.nguon='phieu_thu_chi' and b.nguon_id=$PT")
eq "bút toán của phiếu thu phản ánh số mới" "$(sql "select round($T1 - $T0,2)")" "1000.00"
eq "lần xem tiếp theo không dựng lại" "$(DUNG_LAI)" "$M2"
echo "## Bỏ ghi sổ bằng SQL thì bút toán biến mất"
sql "update phieu_thu_chi set da_ghi_so=0 where id=$PT"; DUNG_LAI >/dev/null
eq "phiếu bỏ ghi sổ không còn bút toán" "$(sql "select count(*) from but_toan where nguon='phieu_thu_chi' and nguon_id=$PT")" 0
sql "update phieu_thu_chi set da_ghi_so=1 where id=$PT"; DUNG_LAI >/dev/null
eq "ghi sổ lại thì có bút toán" "$(sql "select count(*) from but_toan where nguon='phieu_thu_chi' and nguon_id=$PT")" 1
echo "## Bút toán tự sinh bị xóa tay thì được dựng lại"
sql "delete from but_toan where cong_ty_id=1 and nguon='phieu_thu_chi' and nguon_id=$PT"; DUNG_LAI >/dev/null
eq "dựng lại đủ" "$(sql "select count(*) from but_toan where nguon='phieu_thu_chi' and nguon_id=$PT")" 1
echo "## Bút toán nhập tay không bị đụng"
sql "insert into but_toan (cong_ty_id, so, ngay, dien_giai, nguon) values (1,'BT-P42','2026-08-01','kiểm thử p42','thu_cong')"
sql "update phieu_thu_chi set so_tien=so_tien+1, so_tien_cong_no=so_tien_cong_no+1 where id=$PT"; DUNG_LAI >/dev/null
eq "bút toán tay còn nguyên" "$(sql "select count(*) from but_toan where so='BT-P42'")" 1
sql "update phieu_thu_chi set so_tien=so_tien-1001, so_tien_cong_no=so_tien_cong_no-1001 where id=$PT"; sql "delete from but_toan where so='BT-P42'"; DUNG_LAI >/dev/null
echo "## Chi phí bổ sung đã ghi sổ được hạch toán Nợ 156 / Có 642; báo cáo đối chiếu kho và sổ cái có mặt"
G a "$U" >/dev/null
CP=$(sql "select count(*) from chi_phi_bo_sung where cong_ty_id=1 and da_ghi_so=1 and da_xoa=0")
eq "mỗi chi phí bổ sung đã ghi sổ có một bút toán" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='chi_phi_bo_sung'")" "$CP"
eq "bút toán chi phí bổ sung: Nợ 156 bằng tổng số tiền" "$(sql "select coalesce(round(sum(d.no),2),0) from but_toan_dong d join but_toan b on b.id=d.but_toan_id join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where b.nguon='chi_phi_bo_sung' and t.ma='156'")" "$(sql "select coalesce(round(sum(so_tien),2),0) from chi_phi_bo_sung where cong_ty_id=1 and da_ghi_so=1 and da_xoa=0")"
eq "bút toán chi phí bổ sung: Có 642 bằng tổng số tiền" "$(sql "select coalesce(round(sum(d.co),2),0) from but_toan_dong d join but_toan b on b.id=d.but_toan_id join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where b.nguon='chi_phi_bo_sung' and t.ma='642'")" "$(sql "select coalesce(round(sum(so_tien),2),0) from chi_phi_bo_sung where cong_ty_id=1 and da_ghi_so=1 and da_xoa=0")"
eq "báo cáo đối chiếu mở được" "$(G a "/bao-cao/doi-chieu-kho-so-cai?den=$(date +%F)")" 200
has "báo cáo có số dư 156" $S/page.html "Số dư tài khoản 156"; has "báo cáo có giá trị tồn kho" $S/page.html "Giá trị tồn kho theo sổ kho"
ketqua
