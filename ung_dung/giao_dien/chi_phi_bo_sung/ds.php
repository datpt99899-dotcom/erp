<div class="tieu-de-trang"><div><div class="duong-dan-con">Mua hàng</div><h1>Chi phí bổ sung</h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> chứng từ</span>
  <?php if (XacThuc::co_quyen('chi_phi_bo_sung.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/chi-phi-bo-sung/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm chi phí</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Chi phí</th><th>Hóa đơn nhận hàng</th><th>Cách phân bổ</th><th class="so">Số tiền</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url('/chi-phi-bo-sung/' . (int) $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ten_chi_phi']) ?></td><td><?= e($d['so_hoa_don']) ?></td>
    <td><?= e(ChiPhiBoSungMo::CACH[$d['cach_phan_bo']]) ?></td><td class="so"><?= tien($d['so_tien'], false) ?></td><td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Chưa có chi phí bổ sung.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/chi-phi-bo-sung')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số, tên chi phí, số hóa đơn"></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi_so" <?= $f['tt'] === 'da_ghi_so' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/chi-phi-bo-sung')) ?>">Xóa lọc</a></form></aside></div>
