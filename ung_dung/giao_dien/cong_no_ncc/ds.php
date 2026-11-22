<div class="tieu-de-trang"><div><div class="duong-dan-con">Công nợ</div><h1>Công nợ nhà cung cấp</h1></div><span class="chu-phu nho"><?= count($dong) ?> nhà cung cấp</span> <?php if (XacThuc::co_quyen('phieu_thu_chi.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/cong-no-nha-cung-cap?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Nhà cung cấp</th><th class="so">Phát sinh (nhận hàng)</th><th class="so">Đã trả</th><th class="so">Còn phải trả</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?>
    <tr><td><a href="<?= e(url('/cong-no-nha-cung-cap/' . $d['id'])) ?>"><strong><?= e($d['ten']) ?></strong></a> <span class="chu-phu nho"><?= e($d['ma']) ?></span><?= (float) $d['con_no'] < -0.004 ? ' ' . huy_hieu('Trả trước', 'vang') : '' ?></td>
      <td class="so"><?= tien($d['phat_sinh'], false) ?></td><td class="so"><?= tien($d['da_tra'], false) ?></td><td class="so"><strong><?= tien($d['con_no'], false) ?></strong></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="4" class="rong-trong">Không có công nợ phải trả.</td></tr><?php endif; ?></tbody>
  <?php if ($dong): ?><tfoot><tr><th>Tổng</th><th class="so"><?= tien($tong['phat_sinh'], false) ?></th><th class="so"><?= tien($tong['da_tra'], false) ?></th><th class="so"><?= tien($tong['con_no'], false) ?></th></tr></tfoot><?php endif; ?></table></div></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/cong-no-nha-cung-cap')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($q) ?>" placeholder="Tên, mã nhà cung cấp"></div>
    <div class="truong"><label>Hiển thị</label><select name="con_no"><option value="1" <?= $chi_no ? 'selected' : '' ?>>Chỉ NCC còn nợ hoặc trả trước</option><option value="0" <?= !$chi_no ? 'selected' : '' ?>>Mọi NCC có phát sinh</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button></form></aside></div>
