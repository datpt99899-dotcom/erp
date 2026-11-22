<div class="tieu-de-trang"><div><div class="duong-dan-con"><?= $c['quyen'] === 'tra_lai_hang_khach' ? 'Bán hàng' : 'Mua hàng' ?></div><h1><?= e($c['ten']) ?></h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> phiếu</span> <?php if (XacThuc::co_quyen($c['quyen'] . '.xuat')): ?><a class="nut nut-nho" download href="<?= e(url($c['url'] . '?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?></div>
<p class="chu-phu nho">Tạo phiếu từ trang chi tiết của <?= e($c['nhan_don']) ?> (nút "Trả lại hàng").</p>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th><?= e(ucfirst($c['nhan_don'])) ?></th><th><?= e($c['nhan_dt']) ?></th><th>Kho</th><th class="so">Giá trị</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr>
    <td><a href="<?= e(url($c['url'] . '/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td>
    <td><a href="<?= e(url($c['don_url'] . '/' . $d['don_id'])) ?>"><?= e($d['so_don']) ?></a></td><td><?= e($d['ten_doi_tac']) ?></td><td><?= e($d['ten_kho']) ?></td><td class="so"><?= tien($d['tong_thanh_toan'], false) ?></td>
    <td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Chưa có phiếu trả lại hàng.</td></tr><?php endif; ?></tbody></table></div>
  <?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url($c['url'])) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số phiếu, số đơn, tên đối tác"></div>
    <div class="truong"><label>Kho</label><select name="kho"><option value="0">Tất cả</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) $f['kho'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div><div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url($c['url'])) ?>">Xóa lọc</a></form></aside></div>
