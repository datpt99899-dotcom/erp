source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; DN k demo kinhdoanh 'Demo@12345' >/dev/null; DN a abc admin 'Abc@12345' >/dev/null
UP(){ j=$1; f=$2; shift 2; T=$(tok $j /nhap-du-lieu); curl -s -c $S/j_$j -b $S/j_$j -o $S/page.html -w "%{http_code}" -F "_csrf=$T" -F "tep=@$f" "$@" $B/nhap-du-lieu/kiem-tra; }
TK(){ grep -o 'name="token" value="[a-f0-9]*"' $S/page.html | head -1 | sed 's/.*value="//;s/"//'; }
echo "## 25a. Trang & quyền"
eq "trang 200" "$(G d1 /nhap-du-lieu)" 200; has "có mục khách hàng" $S/page.html "Khách hàng"; eq "kinh doanh không vào" "$(G k /nhap-du-lieu)" 403
eq "tải mẫu 200" "$(G d1 '/nhap-du-lieu/mau?loai=khach_hang')" 200; eq "mẫu là zip" "$(head -c2 $S/page.html)" PK
eq "loại sai 404" "$(G d1 '/nhap-du-lieu/mau?loai=xyz')" 404
echo "## 25b. Khách hàng CSV"
printf '\xef\xbb\xbfMã;Tên *;Mã số thuế;Email;Hạn thanh toán (ngày);Hạn mức công nợ\nNK001;Công ty Nhập A;0312345678;a@nhap.vn;30;5.000.000\n;Khách lẻ Nhập B;;;;\n' > $S/kh_ok.csv
n0=$(sql "select count(*) from doi_tac where cong_ty_id=1 and da_xoa=0")
eq "kiểm tra 200" "$(UP d1 $S/kh_ok.csv -F loai=khach_hang)" 200; has "2 dòng hợp lệ" $S/page.html "2 dòng hợp lệ"; TKN=$(TK); eq "có token" "$([ -n "$TKN" ] && echo 1)" 1
eq "chưa ghi khi mới kiểm tra" "$(sql "select count(*) from doi_tac where cong_ty_id=1 and da_xoa=0")" $n0
r=$(PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "xác nhận 303" "${r%%|*}" 303
eq "đã thêm 2" "$(sql "select count(*) from doi_tac where cong_ty_id=1 and da_xoa=0")" $((n0+2)); eq "NK001 là khách hàng, hạn mức" "$(sql "select concat(la_khach_hang,la_nha_cung_cap,han_muc_cong_no,han_thanh_toan_ngay) from doi_tac where cong_ty_id=1 and ma='NK001'")" "105000000.0030"
eq "dòng không mã được cấp mã" "$(sql "select count(*) from doi_tac where cong_ty_id=1 and ten='Khách lẻ Nhập B' and ma<>''")" 1
r=$(PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "token dùng lại bị chặn" "${r%%|*}" 303; eq "không nhân đôi" "$(sql "select count(*) from doi_tac where cong_ty_id=1 and da_xoa=0")" $((n0+2))
eq "nhật ký" "$(sql "select count(*)>0 from nhat_ky where hanh_dong='nhap_excel'")" 1
echo "## 25c. Lỗi: không ghi gì"
printf 'Mã,Tên,Mã số thuế,Email\nNK001,Trùng mã,,\nNK900,Sai MST,123,\nNK901,Sai mail,,abc\nNK900,Lặp mã,,\n,,,\n' > $S/kh_bad.csv
eq "kiểm tra lỗi 200" "$(UP d1 $S/kh_bad.csv -F loai=khach_hang)" 200; has "báo trùng mã DB" $S/page.html "đã tồn tại"; has "báo MST" $S/page.html "Mã số thuế gồm"; has "báo email" $S/page.html "Email không đúng"; has "báo lặp" $S/page.html "lặp trong tệp"; eq "không có token" "$(TK)" ""
printf 'Tên\nA\n' > $S/kh_thieu.csv; UP d1 $S/kh_thieu.csv -F loai=khach_hang >/dev/null; printf 'Mã,Họ\nA,B\n' > $S/kh_t2.csv; UP d1 $S/kh_t2.csv -F loai=khach_hang >/dev/null; has "thiếu cột" $S/page.html "Thiếu cột bắt buộc"
echo "foo" > $S/x.exe; eq "đuôi lạ → quay lại" "$(UP d1 $S/x.exe -F loai=khach_hang)" 303
echo "## 25d. Tệp mẫu xlsx đọc ngược"
curl -s -b $S/j_d1 -o $S/mau_ncc.xlsx "$B/nhap-du-lieu/mau?loai=nha_cung_cap"; eq "xlsx → kiểm tra" "$(UP d1 $S/mau_ncc.xlsx -F loai=nha_cung_cap)" 200; has "mẫu hợp lệ 1 dòng" $S/page.html "1 dòng hợp lệ"; TKN=$(TK)
r=$(PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "nhập NCC" "${r%%|*}" 303; eq "NCC đã có" "$(sql "select count(*) from doi_tac where cong_ty_id=1 and la_nha_cung_cap=1 and la_khach_hang=0 and ten='Công ty ABC'")" 1
echo "## 25e. Mặt hàng"
printf 'Mã,Tên *,Loại,Đơn vị tính *,Thuế suất,Giá bán,Giá mua,Mã vạch\nNH01,Bút nhập,Hàng hóa,Cái,10%%,12.000,8.000,8930001\nNH02,Dịch vụ nhập,Dịch vụ,cái,,500000,0,\n' > $S/mh_ok.csv
UP d1 $S/mh_ok.csv -F loai=mat_hang >/dev/null; has "2 dòng hợp lệ" $S/page.html "2 dòng hợp lệ"; TKN=$(TK); PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN >/dev/null
eq "NH01 giá & thuế" "$(sql "select concat(gia_ban,'|',gia_mua,'|',(select ty_le from thue_suat t where t.id=m.thue_suat_id)) from mat_hang m where cong_ty_id=1 and ma='NH01'")" "12000.00|8000.00|10.00"; eq "NH02 dịch vụ" "$(sql "select loai from mat_hang where cong_ty_id=1 and ma='NH02'")" dich_vu
printf 'Mã,Tên,Đơn vị tính,Thuế suất,Giá bán\nNH03,X,Không có,99%%,-5\nNH01,Trùng,Cái,,\n' > $S/mh_bad.csv
UP d1 $S/mh_bad.csv -F loai=mat_hang >/dev/null; has "báo đơn vị" $S/page.html "Đơn vị tính"; has "báo thuế" $S/page.html "Thuế suất"; has "báo giá âm" $S/page.html "Giá bán phải là số không âm"; has "báo mã trùng" $S/page.html "đã tồn tại"
echo "## 25f. Tồn đầu kỳ & công nợ đầu kỳ"
KHO=$(sql "select id from kho where cong_ty_id=1 and da_xoa=0 limit 1"); printf 'Mã mặt hàng,Số lượng\nNH01,100\nNH02,5\nKHONGCO,1\n' > $S/ton_bad.csv
UP d1 $S/ton_bad.csv -F loai=ton_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F kho_id=$KHO >/dev/null; has "báo dịch vụ" $S/page.html "Dịch vụ không có tồn kho"; has "báo mã" $S/page.html "không tồn tại"
printf 'Mã mặt hàng,Số lượng\nNH01,100\n' > $S/ton_ok.csv; p0=$(sql "select count(*) from phieu_kho"); UP d1 $S/ton_ok.csv -F loai=ton_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F kho_id=$KHO >/dev/null; TKN=$(TK); r=$(PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "tạo phiếu nháp 303" "${r%%|*}" 303
eq "1 phiếu nháp mới" "$(sql "select count(*) from phieu_kho")" $((p0+1)); eq "phiếu nháp chưa ghi sổ, 100" "$(sql "select concat(p.da_ghi_so,d.so_luong) from phieu_kho p join phieu_kho_dong d on d.phieu_id=p.id order by p.id desc limit 1")" "0100.000"; eq "chưa đổi tồn" "$(sql "select count(*) from ton_kho t join mat_hang m on m.id=t.mat_hang_id where m.ma='NH01' and t.so_luong<>0")" 0
UP d1 $S/ton_ok.csv -F loai=ton_dau_ky -F ngay=rac -F chi_nhanh_id=1 -F kho_id=$KHO >/dev/null; eq "ngày rác không tạo" "$(sql "select count(*) from phieu_kho")" $((p0+1))
printf 'Mã khách hàng/nhà cung cấp,Số dư nợ,Ghi chú\nNK001,15000000,HĐ cũ\nNK001,1,lặp\n' > $S/cn_bad.csv; UP d1 $S/cn_bad.csv -F loai=cong_no_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F nhom=khach_hang >/dev/null; has "báo lặp đối tác" $S/page.html "bị lặp"
printf 'Mã khách hàng/nhà cung cấp,Số dư nợ\nNK001,15000000\n' > $S/cn_ok.csv; UP d1 $S/cn_ok.csv -F loai=cong_no_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F nhom=nha_cung_cap >/dev/null; has "NK001 không phải NCC" $S/page.html "không thuộc nhóm"
UP d1 $S/cn_ok.csv -F loai=cong_no_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F nhom=khach_hang >/dev/null; TKN=$(TK); c0=$(sql "select count(*) from dieu_chinh_cong_no"); PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN >/dev/null
eq "phiếu công nợ nháp" "$(sql "select count(*)-$c0 from dieu_chinh_cong_no")" 1; eq "tăng nợ 15tr nháp" "$(sql "select concat(kieu,so_tien,da_ghi_so) from dieu_chinh_cong_no order by id desc limit 1")" "tang15000000.000"
echo "## 25g. Bảo mật"
UP d1 $S/ton_ok.csv -F loai=ton_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F kho_id=$KHO >/dev/null; TKN=$(TK)
r=$(PL a /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "công ty khác dùng token → 404" "${r%%|*}" 404
r=$(PL k /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "không quyền → 403" "${r%%|*}" 403
r=$(PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d 'token=../../etc/passwd'); eq "token sai định dạng" "${r%%|*}" 303
eq "kho của công ty khác bị chặn" "$(UP d1 $S/ton_ok.csv -F loai=ton_dau_ky -F ngay=2026-11-10 -F chi_nhanh_id=1 -F kho_id=999999)" 303
eq "thiếu CSRF → 419" "$(curl -s -b $S/j_d1 -o /dev/null -w '%{http_code}' -F loai=khach_hang -F tep=@$S/kh_ok.csv $B/nhap-du-lieu/kiem-tra)" 419
r=$(PL d1 /nhap-du-lieu/xac-nhan /nhap-du-lieu/xac-nhan -d token=$TKN); eq "chủ token vẫn dùng được" "${r%%|*}" 303
ketqua
