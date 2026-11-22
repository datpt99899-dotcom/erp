<div class="tieu-de-trang"><div><div class="duong-dan-con"><?= $loai === 'ban' ? 'Bán hàng' : 'Mua hàng' ?></div><h1><?= e($tieu_de) ?></h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> bảng giá</span>
  <?php if ($co_them): ?><a class="nut nut-chinh" href="<?= e(url($goc . '/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm bảng giá</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Tên</th><th>Áp dụng cho</th><th>Hiệu lực</th><th class="so">Số mặt hàng</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url($goc . '/' . $d['id'] . '/sua')) ?>"><strong><?= e($d['ten']) ?></strong></a></td>
    <td><?= $d['ten_doi_tac'] ? e($d['ten_doi_tac']) : ($d['ten_nhom'] ? 'Nhóm ' . e($d['ten_nhom']) : 'Mọi đối tác') ?></td>
    <td><?= $d['tu_ngay'] ? e(ngay($d['tu_ngay'])) : '…' ?> – <?= $d['den_ngay'] ? e(ngay($d['den_ngay'])) : '…' ?></td><td class="so"><?= (int) $d['so_dong'] ?></td>
    <td><?= (int) $d['dang_ap_dung'] ? huy_hieu('Đang áp dụng', 'xanh') : huy_hieu('Ngừng', 'xam') ?></td>
    <td><?php if (XacThuc::co_quyen(($loai === 'ban' ? 'bang_gia_ban' : 'bang_gia_mua') . '.xoa')): ?><?= nut_post($goc . '/' . (int) $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa bảng giá ' . $d['ten'] . '? Đơn đã lập không bị ảnh hưởng.') ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="6" class="rong-trong">Chưa có bảng giá.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url($goc)) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tên bảng giá"></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="ap_dung" <?= $f['tt'] === 'ap_dung' ? 'selected' : '' ?>>Đang áp dụng</option><option value="ngung" <?= $f['tt'] === 'ngung' ? 'selected' : '' ?>>Ngừng</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url($goc)) ?>">Xóa lọc</a></form></aside></div>
