<?php $sua = $b !== null; $so = rtrim(rtrim((string) ($v['so_tien'] ?? ''), '0'), '.'); ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/chi-phi-bo-sung')) ?>">Chi phí bổ sung</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? '/chi-phi-bo-sung/' . $b['id'] . '/sua' : '/chi-phi-bo-sung/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Hóa đơn nhận hàng <span class="bat-buoc">*</span></label>
        <?php if ($sua): ?><input type="text" value="<?= e($b['so_hoa_don']) ?>" disabled>
        <?php else: ?><select name="hoa_don_id" required><option value="">— Chọn hóa đơn đã ghi sổ —</option><?php foreach ($hoa_don as $h): ?><option value="<?= (int) $h['id'] ?>" <?= (int) ($v['hoa_don_id'] ?? 0) === (int) $h['id'] ? 'selected' : '' ?>><?= e($h['so']) ?> · <?= e(ngay($h['ngay'])) ?></option><?php endforeach; ?></select><?php endif; ?></div>
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Tên chi phí <span class="bat-buoc">*</span></label><input type="text" name="ten_chi_phi" value="<?= e($v['ten_chi_phi'] ?? '') ?>" maxlength="200" placeholder="Cước vận chuyển, bốc xếp, thuế nhập khẩu…" required></div>
      <div class="truong"><label>Số tiền (chưa thuế GTGT) <span class="bat-buoc">*</span></label><input type="text" name="so_tien" value="<?= e($so) ?>" inputmode="decimal" required></div>
      <div class="truong"><label>Cách phân bổ</label><select name="cach_phan_bo"><?php foreach (ChiPhiBoSungMo::CACH as $k => $ten): ?><option value="<?= e($k) ?>" <?= ($v['cach_phan_bo'] ?? 'gia_tri') === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    </div>
    <p class="chu-phu nho">Khi ghi sổ, chi phí được chia cho các mặt hàng là hàng hóa của hóa đơn rồi cộng vào giá vốn của phần hàng đang tồn trong kho. Phần hàng đã bán trước đó không được tính lại giá vốn. Khoản chi trả cho chi phí này tạo riêng ở Phiếu thu, phiếu chi.</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/chi-phi-bo-sung/' . $b['id'] : '/chi-phi-bo-sung')) ?>">Hủy</a></div>
  </form></div>
