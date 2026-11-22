<?php
$sua = $b !== null; $dong = array_values((array) ($v['dong'] ?? []));
$hang = static function (int|string $i, array $l = []): string {
    return '<tr><td><input type="text" class="o-mat-hang" list="dl-mat-hang" value="' . e(isset($l['ma_mat_hang']) ? $l['ma_mat_hang'] . ' — ' . $l['ten_mat_hang'] : '') . '" placeholder="Gõ mã hoặc tên nguyên vật liệu" autocomplete="off">'
      . '<input type="hidden" name="dong[' . $i . '][mat_hang_id]" value="' . e($l['mat_hang_id'] ?? '') . '"></td><td class="o-dvt">' . e($l['ten_don_vi'] ?? '') . '</td>'
      . '<td><input type="text" class="so o-sl" name="dong[' . $i . '][so_luong]" value="' . e(isset($l['so_luong']) ? rtrim(rtrim((string) $l['so_luong'], '0'), '.') : '1') . '" inputmode="decimal"></td>'
      . '<td><button type="button" class="nut nut-nho" data-xoa-dong>Xóa</button></td></tr>';
};
if (!$dong) { $dong = [[]]; }
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/dinh-muc')) ?>">Định mức</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the"><?= hop_loi($loi) ?>
  <form method="post" data-phieu-kho action="<?= e(url($sua ? '/dinh-muc/' . $b['id'] . '/sua' : '/dinh-muc/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="truong"><label>Tên định mức <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" maxlength="200" required></div>
    <div class="luoi luoi-2">
      <div class="truong"><label>Thành phẩm <span class="bat-buoc">*</span></label><select name="thanh_pham_id" required><option value="">— Chọn thành phẩm —</option><?php foreach ($hang_hoa as $h): ?><option value="<?= (int) $h['id'] ?>" <?= (int) ($v['thanh_pham_id'] ?? 0) === (int) $h['id'] ? 'selected' : '' ?>><?= e($h['ma']) ?> — <?= e($h['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Số thành phẩm làm ra mỗi mẻ <span class="bat-buoc">*</span></label><input type="text" name="so_luong_ra" value="<?= e(rtrim(rtrim((string) ($v['so_luong_ra'] ?? '1'), '0'), '.') ?: '1') ?>" inputmode="decimal" required></div>
      <div class="truong"><label>Chi phí khác mỗi mẻ (nhân công, chung)</label><input type="text" name="chi_phi_khac" value="<?= e(rtrim(rtrim((string) ($v['chi_phi_khac'] ?? '0'), '0'), '.') ?: '0') ?>" inputmode="decimal"></div>
      <div class="truong"><label>Trạng thái</label><select name="dang_hoat_dong"><option value="1" <?= (int) ($v['dang_hoat_dong'] ?? 1) === 1 ? 'selected' : '' ?>>Đang dùng</option><option value="0" <?= (int) ($v['dang_hoat_dong'] ?? 1) === 0 ? 'selected' : '' ?>>Ngừng</option></select></div>
    </div>
    <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    <datalist id="dl-mat-hang"></datalist>
    <h3>Nguyên vật liệu cho một mẻ</h3>
    <div class="cuon-bang"><table class="bang" id="bang-dong" data-chi-so="<?= count($dong) ?>"><thead><tr><th style="min-width:260px">Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th><th></th></tr></thead>
      <tbody><?php foreach ($dong as $i => $l) { echo $hang($i, $l); } ?></tbody></table></div>
    <template id="mau-dong"><?= $hang('__i__') ?></template>
    <p><button type="button" class="nut nut-nho" data-them-dong="#bang-dong" data-mau="#mau-dong">+ Thêm dòng</button></p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/dinh-muc/' . $b['id'] : '/dinh-muc')) ?>">Hủy</a></div>
  </form></div>
