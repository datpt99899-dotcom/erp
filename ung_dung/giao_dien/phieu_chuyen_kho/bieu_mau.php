<?php
$sua = $b !== null; $dong = array_values((array) ($v['dong'] ?? []));
$hang = static function (int|string $i, array $l = []): string {
    return '<tr><td><input type="text" class="o-mat-hang" list="dl-mat-hang" value="' . e(isset($l['ma_mat_hang']) ? $l['ma_mat_hang'] . ' — ' . $l['ten_mat_hang'] : '') . '" placeholder="Gõ mã hoặc tên mặt hàng" autocomplete="off">'
      . '<input type="hidden" name="dong[' . $i . '][mat_hang_id]" value="' . e($l['mat_hang_id'] ?? '') . '"></td><td class="o-dvt">' . e($l['ten_don_vi'] ?? '') . '</td>'
      . '<td><input type="text" class="so o-sl" name="dong[' . $i . '][so_luong]" value="' . e(isset($l['so_luong']) ? rtrim(rtrim((string) $l['so_luong'], '0'), '.') : '1') . '" inputmode="decimal"></td>'
      . '<td class="so o-ton-sach chu-phu">—</td><td class="so o-chenh">—</td><td><button type="button" class="nut nut-nho" data-xoa-dong>Xóa</button></td></tr>';
};
if (!$dong) { $dong = [[]]; }
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/phieu-chuyen-kho')) ?>">Phiếu chuyển kho</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the"><?= hop_loi($loi) ?>
  <form method="post" data-phieu-kho data-kiem-ke data-chuyen-kho action="<?= e(url($sua ? '/phieu-chuyen-kho/' . $b['id'] . '/sua' : '/phieu-chuyen-kho/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Kho đi <span class="bat-buoc">*</span></label><select name="kho_di_id" required><option value="">— Chọn kho —</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['kho_di_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Kho đến <span class="bat-buoc">*</span></label><select name="kho_den_id" required><option value="">— Chọn kho —</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['kho_den_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="truong"><label>Lý do</label><input type="text" name="ly_do" value="<?= e($v['ly_do'] ?? '') ?>" maxlength="255" placeholder="Cân đối hàng giữa các kho..."></div>
    <datalist id="dl-mat-hang"></datalist>
    <h3>Dòng hàng</h3>
    <div class="cuon-bang"><table class="bang" id="bang-dong" data-chi-so="<?= count($dong) ?>"><thead><tr><th style="min-width:260px">Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th><th class="so">Tồn kho đi</th><th class="so">Còn lại sau chuyển</th><th></th></tr></thead>
      <tbody><?php foreach ($dong as $i => $l) { echo $hang($i, $l); } ?></tbody></table></div>
    <template id="mau-dong"><?= $hang('__i__') ?></template>
    <p><button type="button" class="nut nut-nho" data-them-dong="#bang-dong" data-mau="#mau-dong">+ Thêm dòng</button></p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/phieu-chuyen-kho/' . $b['id'] : '/phieu-chuyen-kho')) ?>">Hủy</a></div>
  </form></div>
