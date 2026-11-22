<div class="tieu-de-trang"><div><div class="duong-dan-con">Nộp thuế</div><h1>Nộp thuế</h1></div>
  <?php if (XacThuc::co_quyen('nop_thue.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/nop-thue?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> khoản</span><a class="nut" href="<?= e(url('/to-khai-thue')) ?>">Tờ khai thuế</a>
  <?php if (XacThuc::co_quyen('nop_thue.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/nop-thue/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm khoản nộp thuế</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Loại thuế</th><th>Kỳ</th><th class="so">Số tiền</th><th>Phiếu chi</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><strong><?= e($d['so']) ?></strong></td><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($LOAI[$d['loai_thue']]) ?></td><td><?= (int) $d['thang'] ?>/<?= (int) $d['nam'] ?></td><td class="so"><?= tien($d['so_tien'], false) ?></td>
    <td><?php if ($d['phieu_chi_id'] && $d['so_phieu_chi']): ?><a href="<?= e(url('/phieu-thu-chi/' . (int) $d['phieu_chi_id'])) ?>"><?= e($d['so_phieu_chi']) ?></a><?php endif; ?></td>
    <td><?= (int) $d['phieu_chi_da_ghi'] ? huy_hieu('Đã nộp', 'xanh') : huy_hieu('Chưa nộp', 'vang') ?></td>
    <td><?php if (XacThuc::co_quyen('nop_thue.xoa') && !(int) $d['phieu_chi_da_ghi']): ?><?= nut_post('/nop-thue/' . (int) $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa khoản nộp ' . $d['so'] . ' và phiếu chi nháp đi kèm?') ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="8" class="rong-trong">Chưa có khoản nộp thuế.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/nop-thue')) ?>" data-tu-gui>
    <div class="truong"><label>Loại thuế</label><select name="loai"><option value="">Tất cả</option><?php foreach ($LOAI as $k => $ten): ?><option value="<?= e($k) ?>" <?= $f['loai'] === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Năm của kỳ thuế</label><input type="number" name="nam" value="<?= $f['nam'] ? (int) $f['nam'] : '' ?>" min="2000" max="2100"></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="chua_nop" <?= $f['tt'] === 'chua_nop' ? 'selected' : '' ?>>Chưa nộp</option><option value="da_nop" <?= $f['tt'] === 'da_nop' ? 'selected' : '' ?>>Đã nộp</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/nop-thue')) ?>">Xóa lọc</a></form></aside></div>
