<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền và thuế</div><h1>Tỷ giá</h1></div>
  <a class="nut nut-nho" href="<?= e(url('/danh-muc/tien_te')) ?>">Danh mục tiền tệ</a></div>
<div class="the"><p class="chu-phu">Tỷ giá là số VND cho 1 đơn vị ngoại tệ. Khi lập đơn hàng bằng ngoại tệ, hệ thống gợi ý tỷ giá gần nhất không muộn hơn ngày đơn; sổ sách, công nợ và báo cáo vẫn ghi bằng VND.</p>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Tiền tệ</th><th class="so">Tỷ giá mới nhất</th><th>Từ ngày</th></tr></thead><tbody>
  <?php foreach ($moi_nhat as $m): ?><tr><td><strong><?= e($m['ma']) ?></strong> – <?= e($m['ten']) ?></td><td class="so"><?= $m['ty_gia'] !== null ? e(number_format((float) $m['ty_gia'], 2, ',', '.')) : '—' ?></td><td><?= $m['ngay'] ? e(ngay($m['ngay'])) : '' ?></td></tr>
  <?php endforeach; if (!$moi_nhat): ?><tr><td colspan="3" class="rong-trong">Chưa có tiền tệ nào. Hãy thêm trong Danh mục tiền tệ.</td></tr><?php endif; ?></tbody></table></div></div>
<?php if (XacThuc::co_quyen('ty_gia.tao')): ?><div class="the"><h3>Cập nhật tỷ giá</h3>
  <form method="post" action="<?= e(url('/ty-gia/tao-moi')) ?>"><?= csrf_input() ?><div class="luoi luoi-3">
    <div class="truong"><label>Tiền tệ <span class="bat-buoc">*</span></label><select name="tien_te_id" required><?php foreach ($tien_te as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['ma']) ?> – <?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Áp dụng từ ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e(date('Y-m-d')) ?>" required></div>
    <div class="truong"><label>Tỷ giá (VND) <span class="bat-buoc">*</span></label><input type="text" name="ty_gia" inputmode="decimal" placeholder="25.400" required></div></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu tỷ giá</button></div></form></div><?php endif; ?>
<div class="the"><h3>Lịch sử</h3>
  <form method="get" action="<?= e(url('/ty-gia')) ?>" data-tu-gui><div class="truong"><select name="tien_te_id"><option value="">Tất cả tiền tệ</option><?php foreach ($tien_te as $c): ?><option value="<?= (int) $c['id'] ?>" <?= $tt === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ma']) ?></option><?php endforeach; ?></select></div></form>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Ngày</th><th>Tiền tệ</th><th class="so">Tỷ giá</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ma']) ?></td><td class="so"><?= e(number_format((float) $d['ty_gia'], 2, ',', '.')) ?></td>
    <td><?php if (XacThuc::co_quyen('ty_gia.xoa')): ?><?= nut_post('/ty-gia/' . (int) $d['id'] . '/xoa', 'Xóa', 'nut nut-nho', 'Xóa tỷ giá này?') ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="4" class="rong-trong">Chưa có tỷ giá.</td></tr><?php endif; ?></tbody></table></div></div>
