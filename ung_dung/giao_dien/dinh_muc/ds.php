<div class="tieu-de-trang"><div><div class="duong-dan-con">Sản xuất</div><h1>Định mức</h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> định mức</span>
  <?php if (XacThuc::co_quyen('san_xuat.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/dinh-muc/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm định mức</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Tên</th><th>Thành phẩm</th><th class="so">SL mỗi mẻ</th><th class="so">Số NVL</th><th class="so">Chi phí khác/mẻ</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url('/dinh-muc/' . $d['id'])) ?>"><strong><?= e($d['ma']) ?></strong></a></td><td><?= e($d['ten']) ?></td><td><?= e($d['ten_thanh_pham']) ?></td>
    <td class="so"><?= so_luong($d['so_luong_ra'], 3) ?> <?= e($d['ten_don_vi']) ?></td><td class="so"><?= (int) $d['so_dong'] ?></td><td class="so"><?= tien($d['chi_phi_khac'], false) ?></td>
    <td><?= (int) $d['dang_hoat_dong'] ? huy_hieu('Đang dùng', 'xanh') : huy_hieu('Ngừng', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Chưa có định mức.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/dinh-muc')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Mã, tên, thành phẩm"></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="hoat_dong" <?= $f['tt'] === 'hoat_dong' ? 'selected' : '' ?>>Đang dùng</option><option value="ngung" <?= $f['tt'] === 'ngung' ? 'selected' : '' ?>>Ngừng</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/dinh-muc')) ?>">Xóa lọc</a></form></aside></div>
