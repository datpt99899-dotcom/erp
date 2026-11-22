<div class="tieu-de-trang"><div><div class="duong-dan-con">Mua hàng</div><h1>Hóa đơn nhận hàng</h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> phiếu</span> <?php if (XacThuc::co_quyen('hoa_don_nhan_hang.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/hoa-don-nhan-hang?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?></div>
<p class="chu-phu nho">Tạo phiếu từ trang chi tiết của đơn đặt NCC đang xử lý (nút "Nhận hàng").</p>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Đơn đặt</th><th>Nhà cung cấp</th><th>Kho</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr>
    <td><a href="<?= e(url('/hoa-don-nhan-hang/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td>
    <td><a href="<?= e(url('/don-dat-ncc/' . $d['don_id'])) ?>"><?= e($d['so_don']) ?></a></td><td><?= e($d['ten_ncc']) ?></td><td><?= e($d['ten_kho']) ?></td>
    <td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="6" class="rong-trong">Chưa có hóa đơn nhận hàng.</td></tr><?php endif; ?></tbody></table></div>
  <?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/hoa-don-nhan-hang')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số phiếu, số đơn, NCC, số HĐ NCC"></div>
    <div class="truong"><label>Kho</label><select name="kho"><option value="0">Tất cả</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) $f['kho'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div><div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/hoa-don-nhan-hang')) ?>">Xóa lọc</a></form></aside></div>
