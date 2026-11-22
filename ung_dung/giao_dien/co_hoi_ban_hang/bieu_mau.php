<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/co-hoi-ban-hang')) ?>">Cơ hội bán hàng</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" data-crm action="<?= e(url($sua ? '/co-hoi-ban-hang/' . $b['id'] . '/sua' : '/co-hoi-ban-hang/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="truong"><label>Tên cơ hội <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" maxlength="200" required></div>
    <div class="luoi luoi-2">
      <div class="truong"><label>Khách hàng <span class="bat-buoc">*</span></label><input type="text" class="o-khach-crm" list="dl-khach-crm" value="<?= e($v['ten_khach_hang'] ?? '') ?>" placeholder="Gõ tên hoặc mã khách hàng" autocomplete="off"><input type="hidden" name="khach_hang_id" value="<?= e($v['khach_hang_id'] ?? '') ?>"><datalist id="dl-khach-crm"></datalist></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Giá trị dự kiến</label><input type="text" name="gia_tri_du_kien" value="<?= e($v['gia_tri_du_kien'] ?? '') ?>" inputmode="decimal"></div>
      <div class="truong"><label>Ngày dự kiến chốt</label><input type="date" name="ngay_du_kien_chot" value="<?= e($v['ngay_du_kien_chot'] ?? '') ?>"></div>
    </div>
    <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="1000"></div>
    <p class="chu-phu nho">Giai đoạn được đổi ở trang chi tiết của cơ hội.</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/co-hoi-ban-hang/' . $b['id'] : '/co-hoi-ban-hang')) ?>">Hủy</a></div>
  </form></div>
