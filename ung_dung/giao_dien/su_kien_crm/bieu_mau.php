<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/su-kien-crm')) ?>">Sự kiện chăm sóc</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" data-crm action="<?= e(url($sua ? '/su-kien-crm/' . $b['id'] . '/sua' : '/su-kien-crm/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <input type="hidden" name="co_hoi_id" value="<?= e($v['co_hoi_id'] ?? '') ?>">
    <div class="luoi luoi-2">
      <div class="truong"><label>Loại <span class="bat-buoc">*</span></label><select name="loai"><?php foreach ($LOAI as $k => $t): ?><option value="<?= e($k) ?>" <?= ($v['loai'] ?? '') === $k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Hạn</label><input type="date" name="han" value="<?= e($v['han'] ?? '') ?>"></div>
      <div class="truong"><label>Khách hàng</label><input type="text" class="o-khach-crm" list="dl-khach-crm" value="<?= e($v['ten_khach_hang'] ?? '') ?>" placeholder="Gõ tên hoặc mã khách hàng" autocomplete="off"><input type="hidden" name="khach_hang_id" value="<?= e($v['khach_hang_id'] ?? '') ?>"><datalist id="dl-khach-crm"></datalist></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="truong"><label>Tiêu đề <span class="bat-buoc">*</span></label><input type="text" name="tieu_de" value="<?= e($v['tieu_de'] ?? '') ?>" maxlength="200" required></div>
    <div class="truong"><label>Nội dung</label><input type="text" name="noi_dung" value="<?= e($v['noi_dung'] ?? '') ?>" maxlength="1000"></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/su-kien-crm')) ?>">Hủy</a></div>
  </form></div>
