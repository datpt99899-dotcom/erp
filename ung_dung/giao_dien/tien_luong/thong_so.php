<?php $n = static fn(mixed $x): string => rtrim(rtrim((string) $x, '0'), '.') ?: '0'; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền lương</div><h1>Thông số lương</h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <p class="chu-phu">Các thông số này được chụp lại vào mỗi bảng lương lúc tạo. Biểu thuế lũy tiến nằm trong tệp <code>ung_dung/cau_hinh/thue_tncn.php</code> theo kỳ lương.</p>
  <form method="post" action="<?= e(url('/thong-so-luong')) ?>"><?= csrf_input() ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Số ngày công chuẩn của tháng</label><input type="text" name="ngay_cong_chuan" value="<?= e($n($v['ngay_cong_chuan'])) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Giảm trừ gia cảnh bản thân (tháng)</label><input type="text" name="giam_tru_ban_than" value="<?= e($n($v['giam_tru_ban_than'])) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Giảm trừ mỗi người phụ thuộc (tháng)</label><input type="text" name="giam_tru_phu_thuoc" value="<?= e($n($v['giam_tru_phu_thuoc'])) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Tỷ lệ bảo hiểm người lao động đóng (%)</label><input type="text" name="ty_le_bh" value="<?= e($n($v['ty_le_bh'])) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Mức lương tối đa tính bảo hiểm</label><input type="text" name="tran_bh" value="<?= e($n($v['tran_bh'])) ?>" inputmode="decimal"></div>
    </div>
    <?php if (XacThuc::co_quyen('tien_luong.sua')): ?><div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button></div><?php endif; ?>
  </form></div>
