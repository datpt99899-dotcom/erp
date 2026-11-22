source "$(dirname "${BASH_SOURCE[0]}")/lib.sh"
D=$ERP_DIR/luu_tru/sao_luu; rm -rf $D/sao_luu_* $D/.lan_cuoi
eq "đăng nhập hệ thống" "$(HT quantri 'Quantri@123')" 303
echo "## 28. Sao lưu tự động"
sql "delete from cai_dat_he_thong where khoa='sao_luu_tu_dong'"
eq "mặc định bật" "$(sql "select coalesce((select gia_tri from cai_dat_he_thong where khoa='sao_luu_tu_dong'),'1')")" 1
eq "trang cài đặt có mục" "$(G ht /he-thong/cai-dat)" 200; has "có ô sao lưu" $S/page.html "Tự động sao lưu"
PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong=ERP -d so_ngay_dung_thu=30 -d dang_ky_toi_da_moi_gio=5 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15 -d sao_luu_tu_dong=1 -d sao_luu_moi_gio=0 -d sao_luu_giu_ban=3 >/dev/null; has "0 giờ bị từ chối" $S/page.html "" ; eq "không lưu 0" "$(sql "select count(*) from cai_dat_he_thong where khoa='sao_luu_moi_gio' and gia_tri='0'")" 0
r=$(PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong=ERP -d so_ngay_dung_thu=30 -d dang_ky_toi_da_moi_gio=5 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15 -d sao_luu_tu_dong=1 -d sao_luu_moi_gio=24 -d sao_luu_giu_ban=3); eq "lưu cài đặt" "${r%%|*}" 303
echo "## Kích hoạt khi có truy cập"
curl -s -o /dev/null $B/dang-nhap; sleep 6; eq "tạo 1 bản tự động" "$(ls $D | grep -c '_tudong.sql.gz')" 1
curl -s -o /dev/null $B/dang-nhap; sleep 1; eq "chưa đến hạn: không tạo thêm" "$(ls $D | grep -c '_tudong.sql.gz')" 1
echo "## Hết hạn → tạo lại; giữ tối đa 3"
for i in 1 2 3 4; do
  F=$(ls $D | grep '_tudong' | head -1); touch -d "$((30+i)) hours ago" $D/$(ls $D | grep '_tudong' | tail -1); rm -f $D/.lan_cuoi; sleep 1.1
  curl -s -o /dev/null $B/dang-nhap; sleep 6
done
eq "giữ tối đa 3 bản" "$(ls $D | grep -c '_tudong.sql.gz')" 3
echo "## Bản tạo tay không bị xóa"
PL ht /he-thong/sao-luu /he-thong/sao-luu/tao >/dev/null; for i in 1 2 3; do sleep 1.1; touch -d "$((60+i)) hours ago" $D/$(ls -t $D | grep '_tudong' | head -1); rm -f $D/.lan_cuoi; curl -s -o /dev/null $B/dang-nhap; sleep 6; done
eq "bản tay còn" "$(ls $D | grep -c -v '_tudong\|^\.')" 1; eq "tự động vẫn ≤ 3" "$(ls $D | grep -c '_tudong.sql.gz')" 3
echo "## Tắt thì không chạy"
PL ht /he-thong/cai-dat /he-thong/cai-dat -d ten_he_thong=ERP -d so_ngay_dung_thu=30 -d dang_ky_toi_da_moi_gio=5 -d thoi_gian_het_phien_phut=120 -d so_lan_sai_toi_da=5 -d thoi_gian_khoa_phut=15 -d sao_luu_moi_gio=24 -d sao_luu_giu_ban=3 >/dev/null
rm -f $D/.lan_cuoi; for f in $D/*_tudong*; do touch -d "100 hours ago" $f; done; n=$(ls $D | wc -l); curl -s -o /dev/null $B/dang-nhap; sleep 4; eq "tắt: không tạo" "$(ls $D | wc -l)" $n
echo "## Trang & CLI"
eq "trang sao lưu" "$(G ht /he-thong/sao-luu)" 200; has "ghi tình trạng" $S/page.html "Sao lưu tự động"
cd $ERP_DIR; php tien_ich/sao_luu_tu_dong.php >/dev/null; eq "CLI ép sao lưu" "$?" 0
sql "delete from cai_dat_he_thong where khoa in ('sao_luu_tu_dong','sao_luu_moi_gio','sao_luu_giu_ban')"; rm -rf $D/sao_luu_* $D/.lan_cuoi
ketqua
