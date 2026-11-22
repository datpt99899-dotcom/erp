source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
HN=$(TZ=Asia/Ho_Chi_Minh date +%F)
echo "## 31a. Trang & quyền"
for u in /ke-toan/tai-khoan /ke-toan/but-toan /ke-toan/but-toan/tao-moi /bao-cao/nhat-ky-chung /bao-cao/so-cai /bao-cao/can-doi-phat-sinh; do eq "admin $u" "$(G d1 $u)" 200; eq "kinh doanh bị chặn $u" "$(G k $u)" 403; done
G d1 /ke-toan/tai-khoan >/dev/null; has "có TK 111" $S/page.html "Tiền mặt"; has "có TK 3331" $S/page.html "3331"
echo "## 31b. Tài khoản"
PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/tao-moi -d ma=6421 -d ten="Chi phí bán hàng" -d loai=chi_phi >/dev/null; eq "thêm TK 6421" "$(sql "select concat(tinh_chat,'|',loai) from tai_khoan_ke_toan where cong_ty_id=1 and ma='6421'")" "no|chi_phi"
n=$(sql "select count(*) from tai_khoan_ke_toan where cong_ty_id=1"); PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/tao-moi -d ma=6421 -d ten=x -d loai=chi_phi >/dev/null; eq "trùng số hiệu bị từ chối" "$(sql "select count(*) from tai_khoan_ke_toan where cong_ty_id=1")" $n
PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/tao-moi -d "ma=6 4" -d ten=x -d loai=chi_phi >/dev/null; eq "số hiệu có khoảng trắng bị từ chối" "$(sql "select count(*) from tai_khoan_ke_toan where cong_ty_id=1")" $n
PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/tao-moi -d ma=6422 -d ten=x -d loai=bay >/dev/null; eq "loại sai bị từ chối" "$(sql "select count(*) from tai_khoan_ke_toan where cong_ty_id=1")" $n
TK6=$(sql "select id from tai_khoan_ke_toan where cong_ty_id=1 and ma='6421'"); S1=$(sql "select id from tai_khoan_ke_toan where cong_ty_id=1 and ma='111'")
PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/$S1/xoa >/dev/null; eq "TK hệ thống không xóa được" "$(sql "select da_xoa from tai_khoan_ke_toan where id=$S1")" 0
PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/$TK6/doi >/dev/null; eq "ngừng dùng" "$(sql "select dang_hoat_dong from tai_khoan_ke_toan where id=$TK6")" 0; PL d1 /ke-toan/tai-khoan /ke-toan/tai-khoan/$TK6/doi >/dev/null
echo "## 31c. Bút toán nhập tay"
M=$(sql "select id from tai_khoan_ke_toan where cong_ty_id=1 and ma='642'")
b0=$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")
PL d1 /ke-toan/but-toan/tao-moi /ke-toan/but-toan/tao-moi -g -d ngay=$HN -d dien_giai=lech -d "dong[0][tai_khoan_id]=$M" -d "dong[0][no]=1.000" -d "dong[1][tai_khoan_id]=$S1" -d "dong[1][co]=900" >/dev/null; eq "lệch Nợ/Có bị từ chối" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")" $b0
PL d1 /ke-toan/but-toan/tao-moi /ke-toan/but-toan/tao-moi -g -d ngay=$HN -d "dong[0][tai_khoan_id]=$M" -d "dong[0][no]=1000" >/dev/null; eq "một dòng bị từ chối" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")" $b0
PL d1 /ke-toan/but-toan/tao-moi /ke-toan/but-toan/tao-moi -g -d ngay=$HN -d "dong[0][tai_khoan_id]=$M" -d "dong[0][no]=1000" -d "dong[0][co]=5" -d "dong[1][tai_khoan_id]=$S1" -d "dong[1][co]=995" >/dev/null; eq "dòng có cả Nợ và Có bị từ chối" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")" $b0
PL d1 /ke-toan/but-toan/tao-moi /ke-toan/but-toan/tao-moi -g -d ngay=2099-01-01 -d "dong[0][tai_khoan_id]=$M" -d "dong[0][no]=1000" -d "dong[1][tai_khoan_id]=$S1" -d "dong[1][co]=1000" >/dev/null; eq "ngày tương lai bị từ chối" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")" $b0
TA=$(sql "select id from tai_khoan_ke_toan where cong_ty_id=2 order by id limit 1"); [ -n "$TA" ] || TA=0
PL d1 /ke-toan/but-toan/tao-moi /ke-toan/but-toan/tao-moi -g -d ngay=$HN -d "dong[0][tai_khoan_id]=999999" -d "dong[0][no]=1000" -d "dong[1][tai_khoan_id]=$S1" -d "dong[1][co]=1000" >/dev/null; eq "tài khoản không tồn tại bị từ chối" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='thu_cong'")" $b0
r=$(PL d1 /ke-toan/but-toan/tao-moi /ke-toan/but-toan/tao-moi -g -d ngay=$HN -d dien_giai="Chi tiền điện" -d "dong[0][tai_khoan_id]=$M" -d "dong[0][no]=1.500.000" -d "dong[1][tai_khoan_id]=$S1" -d "dong[1][co]=1.500.000"); eq "ghi bút toán 303" "${r%%|*}" 303
BT=$(sql "select max(id) from but_toan where nguon='thu_cong' and cong_ty_id=1"); eq "số BT-000001+" "$(sql "select so like 'BT-%' from but_toan where id=$BT")" 1; eq "2 dòng, nợ=có" "$(sql "select concat(count(*),'|',sum(no)=sum(co),'|',sum(no)) from but_toan_dong where but_toan_id=$BT")" "2|1|1500000.00"
G d1 "/ke-toan/but-toan?nguon=thu_cong" >/dev/null; has "danh sách thấy bút toán" $S/page.html "Chi tiền điện"
echo "## 31d. Sổ cái & đối chiếu"
G d1 "/bao-cao/so-cai?tk=642&tu=2000-01-01" >/dev/null; has "sổ cái 642 có diễn giải" $S/page.html "Chi tiền điện"; has "sổ cái 642 có 1.500.000" $S/page.html "1.500.000"
tot=$(sql "select sum(d.no)-sum(d.co) from but_toan_dong d where d.cong_ty_id=1"); eq "toàn sổ cái cân Nợ=Có" "$tot" 0.00
G d1 "/bao-cao/can-doi-phat-sinh?tu=2000-01-01" >/dev/null; has "cân đối cân bằng" $S/page.html "Tổng phát sinh Nợ bằng tổng phát sinh Có"
# tiền mặt trên sổ cái = số dư quỹ trên phiếu
q=$(sql "select q.so_du_dau + coalesce(sum(if(p.loai='thu',p.so_tien,-p.so_tien)),0) from tai_khoan_quy q left join phieu_thu_chi p on p.tai_khoan_id=q.id and p.da_ghi_so=1 and p.da_xoa=0 where q.cong_ty_id=1 and q.loai='tien_mat' group by q.id")
sc=$(sql "select sum(d.no)-sum(d.co) from but_toan_dong d join tai_khoan_ke_toan t on t.id=d.tai_khoan_id where t.cong_ty_id=1 and t.ma='111'")
eq "TK 111 = số dư quỹ tiền mặt (trừ bút toán tay 1,5tr)" "$(echo "$sc + 1500000" | bc)" "$q"
echo "## 31e. Bỏ ghi sổ phiếu → sổ cái đổi theo"
P=$(sql "select id from phieu_thu_chi where cong_ty_id=1 and da_ghi_so=1 and tien_te_id is null order by id desc limit 1"); n1=$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='phieu_thu_chi' and nguon_id=$P")
G d1 /bao-cao/nhat-ky-chung >/dev/null; eq "phiếu có bút toán" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='phieu_thu_chi' and nguon_id=$P")" 1
PL d1 /phieu-thu-chi/$P /phieu-thu-chi/$P/bo-ghi-so >/dev/null; G d1 /bao-cao/nhat-ky-chung >/dev/null; eq "bỏ ghi sổ → hết bút toán" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='phieu_thu_chi' and nguon_id=$P")" 0
eq "bút toán tay vẫn còn" "$(sql "select count(*) from but_toan where id=$BT")" 1
PL d1 /phieu-thu-chi/$P /phieu-thu-chi/$P/ghi-so >/dev/null; G d1 /bao-cao/nhat-ky-chung >/dev/null; eq "ghi sổ lại → có bút toán" "$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon='phieu_thu_chi' and nguon_id=$P")" 1
echo "## 31f. Xóa & tách công ty"
G a /bao-cao/can-doi-phat-sinh >/dev/null; hasnt "công ty abc không thấy bút toán demo" $S/page.html "Chi tiền điện"; eq "abc có tài khoản riêng" "$(sql "select count(*)>0 from tai_khoan_ke_toan where cong_ty_id=2")" 1
r=$(PL a /ke-toan/but-toan /ke-toan/but-toan/$BT/xoa); eq "abc không xóa được bút toán demo" "$(sql "select count(*) from but_toan where id=$BT")" 1
PL d1 /ke-toan/but-toan /ke-toan/but-toan/$BT/xoa >/dev/null; eq "xóa bút toán tay" "$(sql "select count(*) from but_toan where id=$BT")" 0; eq "dòng bị xóa theo" "$(sql "select count(*) from but_toan_dong where but_toan_id=$BT")" 0
A=$(sql "select id from but_toan where cong_ty_id=1 and nguon<>'thu_cong' limit 1"); na=$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon<>'thu_cong'"); r=$(curl -s -b $S/j_d1 -c $S/j_d1 -o /dev/null -w '%{http_code}' --data-urlencode "_csrf=$(tok d1 /ke-toan/but-toan)" "$B/ke-toan/but-toan/$A/xoa"); A2=$(sql "select count(*) from but_toan where cong_ty_id=1 and nguon<>'thu_cong'"); eq "bút toán tự sinh: xóa trả 404, số lượng giữ nguyên" "$r|$A2" "404|$na"
ketqua
