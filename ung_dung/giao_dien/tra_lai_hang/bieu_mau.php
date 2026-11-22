<?php $sua = $b !== null; $cu = $v['so_luong_cu'] ?? []; $nhap = is_array($_POST['sl'] ?? null) ? $_POST['sl'] : []; $u = $c['url']; $khach = $c['quyen'] === 'tra_lai_hang_khach'; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url($c['don_url'] . '/' . $don['id'])) ?>"><?= e(ucfirst($c['nhan_don'])) ?> <?= e($don['so']) ?></a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? $u . '/' . $b['id'] . '/sua' : $u . '/tao-moi?don_id=' . (int) $don['id'])) ?>">
    <?= csrf_input() ?><?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-3">
      <div class="truong"><label><?= e($c['nhan_dt']) ?></label><div><strong><?= e($don[$khach ? 'ten_khach' : 'ten_ncc']) ?></strong></div></div>
      <div class="truong"><label>Ngày trả <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label><?= e($c['nhan_kho']) ?> <span class="bat-buoc">*</span></label><select name="kho_id" required><option value="">— Chọn kho —</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['kho_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    </div>
    <h3>Số lượng trả lại</h3>
    <div class="cuon-bang"><table class="bang"><thead><tr><th>Mặt hàng</th><th>ĐVT</th><th class="so"><?= $khach ? 'Đã giao' : 'Đã nhận' ?></th><th class="so">Trả được tối đa</th><th class="so">Trả lần này</th></tr></thead><tbody>
    <?php foreach ($con as $l):
        $gt = $nhap[$l['id']] ?? ($sua ? ($cu[(int) $l['id']] ?? '') : '');
        $gt = $gt === '' ? '' : rtrim(rtrim((string) $gt, '0'), '.'); ?>
      <tr><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span></td><td><?= e($l['ten_don_vi']) ?></td>
        <td class="so"><?= so_luong($l['da'], 3) ?></td><td class="so"><?= so_luong($l['con_lai'], 3) ?></td>
        <td><input type="text" class="so" name="sl[<?= (int) $l['id'] ?>]" value="<?= e($gt) ?>" inputmode="decimal" style="width:110px;text-align:right"></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <div class="truong"><label>Lý do trả hàng</label><input type="text" name="ly_do" value="<?= e($v['ly_do'] ?? '') ?>" maxlength="500"></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? $u . '/' . $b['id'] : $c['don_url'] . '/' . $don['id'])) ?>">Hủy</a></div>
  </form></div>
