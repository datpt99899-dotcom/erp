<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền lương</div><h1>Bảng lương</h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> bảng lương</span>
  <?php if (XacThuc::co_quyen('tien_luong.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/bang-luong/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm bảng lương</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Kỳ</th><th>Chi nhánh</th><th class="so">Số NV</th><th class="so">Tổng thu nhập</th><th class="so">Bảo hiểm</th><th class="so">Thuế TNCN</th><th class="so">Thực lĩnh</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url('/bang-luong/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= (int) $d['thang'] ?>/<?= (int) $d['nam'] ?></td><td><?= e($d['ten_chi_nhanh']) ?></td><td class="so"><?= (int) $d['so_nv'] ?></td>
    <td class="so"><?= tien($d['tong_thu_nhap'], false) ?></td><td class="so"><?= tien($d['tong_bh'], false) ?></td><td class="so"><?= tien($d['tong_thue'], false) ?></td><td class="so"><strong><?= tien($d['tong_thuc_linh'], false) ?></strong></td>
    <td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="9" class="rong-trong">Chưa có bảng lương.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/bang-luong')) ?>" data-tu-gui>
    <div class="truong"><label>Năm</label><input type="number" name="nam" value="<?= $f['nam'] ? (int) $f['nam'] : '' ?>" min="2000" max="2100"></div>
    <div class="truong"><label>Chi nhánh</label><select name="chi_nhanh"><option value="0">Tất cả</option><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $f['chi_nhanh'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/bang-luong')) ?>">Xóa lọc</a></form></aside></div>
