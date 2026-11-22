<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/lenh-san-xuat')) ?>">Lệnh sản xuất</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? '/lenh-san-xuat/' . $b['id'] . '/sua' : '/lenh-san-xuat/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Định mức <span class="bat-buoc">*</span></label><select name="dinh_muc_id" required><option value="">— Chọn định mức —</option><?php foreach ($dinh_muc as $m): ?><option value="<?= (int) $m['id'] ?>" <?= (int) ($v['dinh_muc_id'] ?? 0) === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['ma']) ?> — <?= e($m['ten']) ?> → <?= e($m['ten_thanh_pham']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Số mẻ <span class="bat-buoc">*</span></label><input type="text" name="so_me" value="<?= e(rtrim(rtrim((string) ($v['so_me'] ?? '1'), '0'), '.') ?: '1') ?>" inputmode="decimal" required></div>
      <div class="truong"><label>Kho nguyên vật liệu <span class="bat-buoc">*</span></label><select name="kho_nvl_id" required><option value="">— Chọn kho —</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['kho_nvl_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Kho nhập thành phẩm <span class="bat-buoc">*</span></label><select name="kho_tp_id" required><option value="">— Chọn kho —</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['kho_tp_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    <p class="chu-phu nho">Nguyên vật liệu và chi phí được tính từ định mức × số mẻ khi lưu. Giá thành thành phẩm = (giá vốn nguyên vật liệu + chi phí khác) / số thành phẩm, tính lúc ghi sổ.</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/lenh-san-xuat/' . $b['id'] : '/lenh-san-xuat')) ?>">Hủy</a></div>
  </form></div>
