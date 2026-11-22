<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/cong-viec')) ?>">Công việc</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" data-crm action="<?= e(url($sua ? '/cong-viec/' . $b['id'] . '/sua' : '/cong-viec/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <input type="hidden" name="co_hoi_id" value="<?= e($v['co_hoi_id'] ?? '') ?>">
    <div class="truong"><label>Tiêu đề <span class="bat-buoc">*</span></label><input type="text" name="tieu_de" value="<?= e($v['tieu_de'] ?? '') ?>" maxlength="200" required></div>
    <div class="luoi luoi-2">
      <div class="truong"><label>Người nhận <span class="bat-buoc">*</span></label><select name="nguoi_nhan_id" required><?php foreach ($nguoi as $n): ?><option value="<?= (int) $n['id'] ?>" <?= (int) ($v['nguoi_nhan_id'] ?? 0) === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['ho_ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Hạn</label><input type="date" name="han" value="<?= e($v['han'] ?? '') ?>"></div>
      <div class="truong"><label>Ưu tiên</label><select name="uu_tien"><?php foreach ($UT as $k => $t): ?><option value="<?= e($k) ?>" <?= ($v['uu_tien'] ?? '') === $k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Khách hàng liên quan</label><input type="text" class="o-khach-crm" list="dl-khach-crm" value="<?= e($v['ten_khach_hang'] ?? '') ?>" placeholder="Gõ tên hoặc mã khách hàng" autocomplete="off"><input type="hidden" name="khach_hang_id" value="<?= e($v['khach_hang_id'] ?? '') ?>"><datalist id="dl-khach-crm"></datalist></div>
    </div>
    <?php if (!empty($v['co_hoi_id'])): ?><p class="chu-phu">Gắn với cơ hội <strong><?= e($v['ten_co_hoi'] ?? '#' . $v['co_hoi_id']) ?></strong>.</p><?php endif; ?>
    <div class="truong"><label>Mô tả</label><input type="text" name="mo_ta" value="<?= e($v['mo_ta'] ?? '') ?>" maxlength="2000"></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/cong-viec/' . $b['id'] : '/cong-viec')) ?>">Hủy</a></div>
  </form></div>
