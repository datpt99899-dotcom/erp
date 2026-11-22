<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/dieu-chinh-cong-no')) ?>">Điều chỉnh công nợ</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" data-phieu-tc action="<?= e(url($sua ? '/dieu-chinh-cong-no/' . $b['id'] . '/sua' : '/dieu-chinh-cong-no/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Nhóm công nợ <span class="bat-buoc">*</span></label><select name="nhom_cong_no"><?php foreach ($NHOM as $k => $t): ?><option value="<?= e($k) ?>" <?= ($v['nhom_cong_no'] ?? '') === $k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Kiểu điều chỉnh <span class="bat-buoc">*</span></label><select name="kieu"><?php foreach ($KIEU as $k => $t): ?><option value="<?= e($k) ?>" <?= ($v['kieu'] ?? '') === $k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Đối tác <span class="bat-buoc">*</span></label><input type="text" class="o-doi-tac" list="dl-doi-tac" value="<?= e($v['ten_doi_tac'] ?? '') ?>" placeholder="Gõ tên hoặc mã đối tác" autocomplete="off"><input type="hidden" name="doi_tac_id" value="<?= e($v['doi_tac_id'] ?? '') ?>"><datalist id="dl-doi-tac"></datalist></div>
      <div class="truong"><label>Số tiền <span class="bat-buoc">*</span></label><input type="text" name="so_tien" value="<?= e($v['so_tien'] ?? '') ?>" inputmode="decimal" required></div>
    </div>
    <div class="truong"><label>Lý do <span class="bat-buoc">*</span></label><input type="text" name="ly_do" value="<?= e($v['ly_do'] ?? '') ?>" maxlength="500" required></div>
    <p class="chu-phu nho">Tăng nợ: đối tác nợ thêm (khách) hoặc ta nợ thêm (NCC). Giảm nợ: xóa nợ, làm tròn, chiết khấu thanh toán…</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/dieu-chinh-cong-no/' . $b['id'] : '/dieu-chinh-cong-no')) ?>">Hủy</a></div>
  </form></div>
