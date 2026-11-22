<div class="tieu-de-trang"><div><div class="duong-dan-con">Công nợ</div><h1>Công nợ khách hàng</h1></div><span class="chu-phu nho"><?= count($dong) ?> khách hàng</span> <?php if (XacThuc::co_quyen('phieu_thu_chi.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/cong-no-khach-hang?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Khách hàng</th><th class="so">Phát sinh</th><th class="so">Đã thu</th><th class="so">Còn nợ</th><th class="so">Quá hạn</th><th class="so">Hạn mức</th></tr></thead><tbody>
  <?php foreach ($dong as $d): $vuot = (float) $d['han_muc_cong_no'] > 0 && (float) $d['con_no'] > (float) $d['han_muc_cong_no']; ?>
    <tr><td><a href="<?= e(url('/cong-no-khach-hang/' . $d['id'])) ?>"><strong><?= e($d['ten']) ?></strong></a> <span class="chu-phu nho"><?= e($d['ma']) ?></span><?= $vuot ? ' ' . huy_hieu('Vượt hạn mức', 'do') : '' ?></td>
      <td class="so"><?= tien($d['phat_sinh'], false) ?></td><td class="so"><?= tien($d['da_thu'], false) ?></td><td class="so"><strong><?= tien($d['con_no'], false) ?></strong></td>
      <td class="so"><?= (float) $d['qua_han'] > 0.004 ? tien($d['qua_han'], false) : '' ?></td><td class="so"><?= (float) $d['han_muc_cong_no'] > 0 ? tien($d['han_muc_cong_no'], false) : '' ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="6" class="rong-trong">Không có công nợ.</td></tr><?php endif; ?></tbody>
  <?php if ($dong): ?><tfoot><tr><th>Tổng</th><th class="so"><?= tien($tong['phat_sinh'], false) ?></th><th class="so"><?= tien($tong['da_thu'], false) ?></th><th class="so"><?= tien($tong['con_no'], false) ?></th><th class="so"><?= tien($tong['qua_han'], false) ?></th><th></th></tr></tfoot><?php endif; ?></table></div></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/cong-no-khach-hang')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($q) ?>" placeholder="Tên, mã khách hàng"></div>
    <div class="truong"><label>Hiển thị</label><select name="con_no"><option value="1" <?= $chi_no ? 'selected' : '' ?>>Chỉ khách còn nợ hoặc quá hạn</option><option value="0" <?= !$chi_no ? 'selected' : '' ?>>Mọi khách có phát sinh</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button></form></aside></div>
