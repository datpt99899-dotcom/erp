<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền lương</div><h1>Nhân viên</h1></div>
  <?php if (XacThuc::co_quyen('tien_luong.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/nhan-vien?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> nhân viên</span>
  <?php if (XacThuc::co_quyen('tien_luong.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/nhan-vien/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm nhân viên</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Họ tên</th><th>Chức vụ</th><th>Chi nhánh</th><th class="so">Lương cơ bản</th><th class="so">Phụ cấp</th><th class="so">Phụ thuộc</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><strong><?= e($d['ma']) ?></strong></td><td><?= e($d['ho_ten']) ?></td><td><?= e($d['chuc_vu']) ?></td><td><?= e($d['ten_chi_nhanh']) ?></td>
    <td class="so"><?= tien($d['luong_co_ban'], false) ?></td><td class="so"><?= tien($d['phu_cap'], false) ?></td><td class="so"><?= (int) $d['so_nguoi_phu_thuoc'] ?></td>
    <td><?= (int) $d['dang_lam'] ? huy_hieu('Đang làm', 'xanh') : huy_hieu('Đã nghỉ', 'xam') ?></td>
    <td class="hang-nut"><?php if (XacThuc::co_quyen('tien_luong.sua')): ?><a class="nut nut-nho" href="<?= e(url('/nhan-vien/' . (int) $d['id'] . '/sua')) ?>">Sửa</a><?php endif; ?>
      <?php if (XacThuc::co_quyen('tien_luong.xoa')): ?><?= nut_post('/nhan-vien/' . (int) $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa nhân viên ' . $d['ma'] . '?') ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="9" class="rong-trong">Chưa có nhân viên.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/nhan-vien')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Mã, tên, chức vụ"></div>
    <div class="truong"><label>Chi nhánh</label><select name="chi_nhanh"><option value="0">Tất cả</option><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $f['chi_nhanh'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="dang_lam" <?= $f['tt'] === 'dang_lam' ? 'selected' : '' ?>>Đang làm</option><option value="nghi" <?= $f['tt'] === 'nghi' ? 'selected' : '' ?>>Đã nghỉ</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/nhan-vien')) ?>">Xóa lọc</a></form></aside></div>
