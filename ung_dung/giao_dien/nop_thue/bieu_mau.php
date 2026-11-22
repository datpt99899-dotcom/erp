<?php $n0 = static fn(mixed $x): string => rtrim(rtrim(number_format((float) $x, 2, '.', ''), '0'), '.') ?: ''; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/nop-thue')) ?>">Nộp thuế</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/nop-thue/tao-moi')) ?>" data-nop-thue><?= csrf_input() ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Loại thuế <span class="bat-buoc">*</span></label><select name="loai_thue"><?php foreach ($LOAI as $k => $t): ?><option value="<?= e($k) ?>" <?= ($v['loai_thue'] ?? '') === $k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Ngày nộp <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Tháng của kỳ thuế <span class="bat-buoc">*</span></label><input type="number" name="thang" min="1" max="12" value="<?= (int) ($v['thang'] ?? date('n')) ?>" required></div>
      <div class="truong"><label>Năm <span class="bat-buoc">*</span></label><input type="number" name="nam" min="2000" max="2100" value="<?= (int) ($v['nam'] ?? date('Y')) ?>" required></div>
      <div class="truong"><label>Số tiền <span class="bat-buoc">*</span></label><input type="text" name="so_tien" value="<?= e($n0($v['so_tien'] ?? '')) ?>" inputmode="decimal" required><div class="o-goi-y-thue chu-phu nho" style="margin-top:4px"></div></div>
      <div class="truong"><label>Quỹ nộp thuế <span class="bat-buoc">*</span></label><select name="tai_khoan_id" required><option value="">— Chọn quỹ —</option><?php foreach ($quy as $q): ?><option value="<?= (int) $q['id'] ?>" <?= (int) ($v['tai_khoan_id'] ?? 0) === (int) $q['id'] ? 'selected' : '' ?>><?= e($q['ten']) ?> (<?= tien($q['so_du'], false) ?>)</option><?php endforeach; ?></select></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    </div>
    <p class="chu-phu nho">Lưu sẽ tạo một phiếu chi (nháp). Khoản thuế được tính là "Đã nộp" khi phiếu chi được ghi sổ.</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/nop-thue')) ?>">Hủy</a></div>
  </form></div>
