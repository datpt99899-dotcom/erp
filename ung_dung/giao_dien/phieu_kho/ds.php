<div class="tieu-de-trang"><div><div class="duong-dan-con">Kho bãi</div><h1>Phiếu nhập, xuất kho</h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> phiếu</span>
  <?php if (XacThuc::co_quyen('phieu_kho.tao')): ?><a class="nut" href="<?= e(url('/phieu-kho/tao-moi?loai=xuat')) ?>">Xuất kho khác</a><a class="nut nut-chinh" href="<?= e(url('/phieu-kho/tao-moi?loai=nhap')) ?>"><?= bieu_tuong('them', 17) ?>Nhập kho</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Loại</th><th>Ngày</th><th>Kho</th><th>Lý do</th><th>Số dòng</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url('/phieu-kho/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td>
    <td><?= $d['loai'] === 'nhap' ? huy_hieu('Nhập', 'xanh_nhat') : huy_hieu('Xuất', 'vang') ?></td><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ten_kho']) ?></td><td><?= e($d['ly_do']) ?></td><td><?= (int) $d['so_dong'] ?></td>
    <td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Chưa có phiếu.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/phieu-kho')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số phiếu, lý do"></div>
    <div class="truong"><label>Loại</label><select name="loai"><option value="">Tất cả</option><option value="nhap" <?= $f['loai'] === 'nhap' ? 'selected' : '' ?>>Nhập</option><option value="xuat" <?= $f['loai'] === 'xuat' ? 'selected' : '' ?>>Xuất</option></select></div>
    <div class="truong"><label>Kho</label><select name="kho"><option value="0">Tất cả</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) $f['kho'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div><div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/phieu-kho')) ?>">Xóa lọc</a></form></aside></div>
