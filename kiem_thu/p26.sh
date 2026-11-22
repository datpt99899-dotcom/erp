source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
sql "update nguoi_dung set phai_doi_mat_khau=0"; DN d1 demo admin 'Demo@12345' >/dev/null; eq "đăng nhập hệ thống" "$(HT quantri 'Quantri@123')" 303
D=$ERP_DIR/luu_tru/sao_luu; rm -f $D/sao_luu_*
echo "## 26. Sao lưu / khôi phục"
eq "trang 200" "$(G ht /he-thong/sao-luu)" 200; eq "người dùng công ty bị chặn" "$(G d1 /he-thong/sao-luu)" 302
r=$(PL ht /he-thong/sao-luu /he-thong/sao-luu/tao); eq "tạo 303" "${r%%|*}" 303; F=$(ls $D | grep '^sao_luu_.*\.sql\.gz$' | head -1); eq "có tệp" "$([ -n "$F" ] && echo 1)" 1
eq "gzip hợp lệ" "$(gzip -t $D/$F && echo ok)" ok; eq "đủ bảng" "$(zcat $D/$F | grep -c '^CREATE TABLE')" "$(sql "select count(*) from information_schema.tables where table_schema=database() and table_type='BASE TABLE'")"
eq "có dòng HET" "$(zcat $D/$F | tail -1)" "-- HET"
eq "tải về 200" "$(G ht "/he-thong/sao-luu/tai?tep=$F")" 200; eq "nội dung gz" "$(head -c2 $S/page.html | od -An -tx1 | tr -d " \n")" 1f8b
eq "tên sai 404" "$(G ht '/he-thong/sao-luu/tai?tep=../../ung_dung/cau_hinh/co_so_du_lieu.local.php')" 404
echo "## thay đổi dữ liệu rồi khôi phục"
N0=$(sql "select count(*) from doi_tac"); sql "insert into doi_tac (cong_ty_id,ma,ten,la_khach_hang) values (1,'SAU-BK','Sau backup',1)"; sql "update cong_ty set ten='Đã đổi tên' where id=1"
r=$(PL ht /he-thong/sao-luu /he-thong/sao-luu/khoi-phuc -d tep=$F -d xac_nhan=sai); eq "thiếu xác nhận không chạy" "$(sql "select count(*) from doi_tac where ma='SAU-BK'")" 1
r=$(PL ht /he-thong/sao-luu /he-thong/sao-luu/khoi-phuc -d tep=$F -d xac_nhan='KHOI PHUC'); eq "khôi phục 303" "${r%%|*}" 303
eq "dữ liệu về như cũ" "$(sql "select count(*) from doi_tac")" $N0; eq "bản ghi sau backup biến mất" "$(sql "select count(*) from doi_tac where ma='SAU-BK'")" 0; eq "tên công ty về cũ" "$(sql "select ten<>'Đã đổi tên' from cong_ty where id=1")" 1
eq "có bản an toàn" "$(ls $D | grep -c truoc_khoi_phuc)" 1
AT=$(ls $D | grep truoc_khoi_phuc | head -1); eq "bản an toàn chứa SAU-BK" "$(zcat $D/$AT | grep -c 'SAU-BK')" 1
eq "nhật ký khôi phục" "$(sql "select count(*) from nhat_ky where hanh_dong='khoi_phuc'")" 1
DN d1 demo admin 'Demo@12345' >/dev/null; eq "ứng dụng vẫn chạy" "$(G d1 /khach-hang)" 200
echo "## tệp độc"
printf -- '-- ERP-SAO-LUU v1 x\nDROP DATABASE erp_kt\n-- @@\n-- HET\n' | gzip > $S/doc.sql.gz
T=$(tok ht /he-thong/sao-luu); c=$(curl -s -c $S/j_ht -b $S/j_ht -o $S/page.html -w '%{http_code}' -F "_csrf=$T" -F "tep=@$S/doc.sql.gz" $B/he-thong/sao-luu/tai-len); eq "tải lên 303" "$c" 303; eq "không lưu tệp độc" "$(ls $D | grep -c tailen)" 0
G ht /he-thong/sao-luu >/dev/null; has "báo lỗi lệnh không được phép" $S/page.html "không được phép"
printf -- '-- ERP-SAO-LUU v1 x\nSET FOREIGN_KEY_CHECKS=0\n-- @@\nDROP TABLE IF EXISTS `a`\n-- @@\nCREATE TABLE `a` (id int)\n-- @@\n' | gzip > $S/cut.sql.gz
T=$(tok ht /he-thong/sao-luu); curl -s -c $S/j_ht -b $S/j_ht -o /dev/null -F "_csrf=$T" -F "tep=@$S/cut.sql.gz" $B/he-thong/sao-luu/tai-len; G ht /he-thong/sao-luu >/dev/null; has "báo cắt dở" $S/page.html "cắt dở"
echo hello > $S/rac.gz; T=$(tok ht /he-thong/sao-luu); curl -s -c $S/j_ht -b $S/j_ht -o /dev/null -F "_csrf=$T" -F "tep=@$S/rac.gz" $B/he-thong/sao-luu/tai-len; eq "rác không lưu" "$(ls $D | grep -c tailen)" 0
echo "## tải lên hợp lệ rồi xóa"
T=$(tok ht /he-thong/sao-luu); curl -s -c $S/j_ht -b $S/j_ht -o /dev/null -F "_csrf=$T" -F "tep=@$D/$F" $B/he-thong/sao-luu/tai-len; U=$(ls $D | grep tailen | head -1); eq "lưu bản tải lên" "$([ -n "$U" ] && echo 1)" 1
r=$(PL ht /he-thong/sao-luu /he-thong/sao-luu/xoa -d tep=$U); eq "xóa" "$(ls $D | grep -c tailen)" 0
r=$(PL ht /he-thong/sao-luu /he-thong/sao-luu/xoa -d 'tep=../x'); eq "xóa tên lạ 404" "${r%%|*}" 404
rm -f $D/sao_luu_*
ketqua
