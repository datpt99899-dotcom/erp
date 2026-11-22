<?php
$sua = $b !== null; $dong = array_values((array) ($v['dong'] ?? []));
$so = static fn(mixed $x): string => rtrim(rtrim((string) $x, '0'), '.');
$hang = static function (int|string $i, array $l = []) use ($so): string {
    return '<tr><td><input type="text" class="o-mat-hang" list="dl-mat-hang" value="' . e(isset($l['ma_mat_hang']) ? $l['ma_mat_hang'] . ' — ' . $l['ten_mat_hang'] : '') . '" placeholder="Gõ mã hoặc tên mặt hàng" autocomplete="off">'
      . '<input type="hidden" name="dong[' . $i . '][mat_hang_id]" value="' . e($l['mat_hang_id'] ?? '') . '"></td><td class="o-dvt">' . e($l['ten_don_vi'] ?? '') . '</td>'
      . '<td><input type="text" class="so o-sl" name="dong[' . $i . '][so_luong_tu]" value="' . e(isset($l['so_luong_tu']) ? ($so($l['so_luong_tu']) ?: '1') : '1') . '" inputmode="decimal"></td>'
      . '<td><input type="text" class="so" name="dong[' . $i . '][don_gia]" value="' . e(isset($l['don_gia']) ? ($so($l['don_gia']) ?: '0') : '') . '" inputmode="decimal"></td>'
      . '<td><button type="button" class="nut nut-nho" data-xoa-dong>Xóa</button></td></tr>';
};
if (!$dong) { $dong = [[]]; }
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url($goc)) ?>"><?= $loai === 'ban' ? 'Bảng giá bán' : 'Bảng giá mua' ?></a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the"><?= hop_loi($loi) ?>
  <form method="post" data-phieu-kho action="<?= e(url($goc . ($sua ? '/' . $b['id'] . '/sua' : '/tao-moi'))) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Tên bảng giá <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" maxlength="200" required></div>
      <div class="truong"><label>Trạng thái</label><select name="dang_ap_dung"><option value="1" <?= (int) ($v['dang_ap_dung'] ?? 1) === 1 ? 'selected' : '' ?>>Đang áp dụng</option><option value="0" <?= (int) ($v['dang_ap_dung'] ?? 1) === 0 ? 'selected' : '' ?>>Ngừng</option></select></div>
      <div class="truong"><label><?= $loai === 'ban' ? 'Riêng một khách hàng' : 'Riêng một nhà cung cấp' ?></label><select name="doi_tac_id"><option value="">— Không riêng ai —</option><?php foreach ($doi_tac as $d): ?><option value="<?= (int) $d['id'] ?>" <?= (int) ($v['doi_tac_id'] ?? 0) === (int) $d['id'] ? 'selected' : '' ?>><?= e($d['ma']) ?> — <?= e($d['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Hoặc một nhóm đối tác</label><select name="nhom_doi_tac_id"><option value="">— Mọi nhóm —</option><?php foreach ($nhom as $n): ?><option value="<?= (int) $n['id'] ?>" <?= (int) ($v['nhom_doi_tac_id'] ?? 0) === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Từ ngày</label><input type="date" name="tu_ngay" value="<?= e($v['tu_ngay'] ?? '') ?>"></div>
      <div class="truong"><label>Đến ngày</label><input type="date" name="den_ngay" value="<?= e($v['den_ngay'] ?? '') ?>"></div>
    </div>
    <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    <p class="chu-phu nho">Khi lập đơn, hệ thống chọn bảng giá riêng đối tác trước, rồi đến nhóm, rồi bảng chung; trong đó lấy bậc số lượng cao nhất không vượt số lượng đặt. Không có bảng nào thì dùng giá trong mặt hàng.</p>
    <datalist id="dl-mat-hang"></datalist>
    <div class="cuon-bang"><table class="bang" id="bang-dong" data-chi-so="<?= count($dong) ?>"><thead><tr><th style="min-width:260px">Mặt hàng</th><th>ĐVT</th><th class="so">Từ số lượng</th><th class="so">Đơn giá</th><th></th></tr></thead>
      <tbody><?php foreach ($dong as $i => $l) { echo $hang($i, $l); } ?></tbody></table></div>
    <template id="mau-dong"><?= $hang('__i__') ?></template>
    <p><button type="button" class="nut nut-nho" data-them-dong="#bang-dong" data-mau="#mau-dong">+ Thêm dòng</button></p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($goc)) ?>">Hủy</a></div>
  </form></div>
