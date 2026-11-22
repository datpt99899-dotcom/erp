<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền</div><h1>Phiếu thu, phiếu chi</h1></div> <?php if (XacThuc::co_quyen('phieu_thu_chi.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/phieu-thu-chi?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> phiếu · Thu <?= tien($tong['thu']) ?> · Chi <?= tien($tong['chi']) ?></span>
  <?php if (XacThuc::co_quyen('phieu_thu_chi.tao')): ?><a class="nut" href="<?= e(url('/phieu-thu-chi/tao-moi?loai=chi')) ?>">Phiếu chi</a><a class="nut nut-chinh" href="<?= e(url('/phieu-thu-chi/tao-moi?loai=thu')) ?>"><?= bieu_tuong('them', 17) ?>Phiếu thu</a><?php endif; ?></div>
<div class="luoi luoi-3" style="margin-bottom:12px">
  <?php foreach ($quy as $q): ?><div class="the" style="padding:10px 14px"><div class="chu-phu nho"><?= e($q['ten']) ?><?= (int) $q['dang_hoat_dong'] ? '' : ' (ngừng)' ?></div><div style="font-size:1.25rem;font-weight:600"><?= tien($q['so_du']) ?></div></div><?php endforeach; ?>
</div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Loại</th><th>Đối tác</th><th>Đơn hàng</th><th>Quỹ</th><th class="so">Số tiền</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr>
    <td><a href="<?= e(url('/phieu-thu-chi/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td>
    <td><?= $d['loai'] === 'thu' ? huy_hieu('Thu', 'xanh') : huy_hieu('Chi', 'vang') ?></td><td><?= e($d['ten_doi_tac']) ?></td>
    <td><?php if ($d['don_hang_id']): ?><a href="<?= e(url('/don-hang-khach/' . $d['don_hang_id'])) ?>"><?= e($d['so_don']) ?></a><?php endif; ?><?php if ($d['don_dat_ncc_id']): ?><a href="<?= e(url('/don-dat-ncc/' . $d['don_dat_ncc_id'])) ?>"><?= e($d['so_don']) ?></a><?php endif; ?></td>
    <td><?= e($d['ten_quy']) ?></td><td class="so"><?= tien($d['so_tien'], false) ?></td><td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="8" class="rong-trong">Chưa có phiếu.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/phieu-thu-chi')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số phiếu, đối tác, số đơn"></div>
    <div class="truong"><label>Loại</label><select name="loai"><option value="">Tất cả</option><option value="thu" <?= $f['loai'] === 'thu' ? 'selected' : '' ?>>Thu</option><option value="chi" <?= $f['loai'] === 'chi' ? 'selected' : '' ?>>Chi</option></select></div>
    <div class="truong"><label>Quỹ</label><select name="quy"><option value="0">Tất cả</option><?php foreach ($quy as $q): ?><option value="<?= (int) $q['id'] ?>" <?= (int) $f['quy'] === (int) $q['id'] ? 'selected' : '' ?>><?= e($q['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div><div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/phieu-thu-chi')) ?>">Xóa lọc</a></form></aside></div>
