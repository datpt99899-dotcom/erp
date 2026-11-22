<div class="tieu-de-trang"><div><div class="duong-dan-con">Sản xuất</div><h1>Lệnh sản xuất</h1></div>
  <?php if (XacThuc::co_quyen('san_xuat.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/lenh-san-xuat?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> lệnh</span>
  <?php if (XacThuc::co_quyen('san_xuat.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/lenh-san-xuat/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm lệnh</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Định mức</th><th>Thành phẩm</th><th class="so">Số mẻ</th><th class="so">SL thành phẩm</th><th class="so">Giá thành/đv</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url('/lenh-san-xuat/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ten_dinh_muc']) ?></td><td><?= e($d['ten_thanh_pham']) ?></td>
    <td class="so"><?= so_luong($d['so_me'], 3) ?></td><td class="so"><?= so_luong($d['so_luong_tp'], 3) ?></td><td class="so"><?= $d['gia_thanh_don_vi'] !== null ? tien($d['gia_thanh_don_vi'], false) : '' ?></td>
    <td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="8" class="rong-trong">Chưa có lệnh sản xuất.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/lenh-san-xuat')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số lệnh, thành phẩm, định mức"></div>
    <div class="truong"><label>Định mức</label><select name="dinh_muc"><option value="0">Tất cả</option><?php foreach ($dinh_muc as $m): ?><option value="<?= (int) $m['id'] ?>" <?= (int) $f['dinh_muc'] === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div><div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/lenh-san-xuat')) ?>">Xóa lọc</a></form></aside></div>
