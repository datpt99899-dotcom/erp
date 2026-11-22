<div class="tieu-de-trang"><div><div class="duong-dan-con">CRM</div><h1>Sự kiện chăm sóc</h1></div>
  <?php if (XacThuc::co_quyen('crm.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/su-kien-crm?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> sự kiện<?= $qua_han > 0 ? ' · ' . $qua_han . ' quá hạn' : '' ?></span>
  <?php if (XacThuc::co_quyen('crm.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/su-kien-crm/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm sự kiện</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Loại</th><th>Tiêu đề</th><th>Khách hàng</th><th>Cơ hội</th><th>Hạn</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): $qh = !(int) $d['da_xong'] && $d['han'] && $d['han'] < date('Y-m-d'); ?><tr>
    <td><?= e($LOAI[$d['loai']]) ?></td><td><?= e($d['tieu_de']) ?></td><td><?= e($d['ten_khach_hang']) ?></td>
    <td><?php if ($d['co_hoi_id']): ?><a href="<?= e(url('/co-hoi-ban-hang/' . $d['co_hoi_id'])) ?>"><?= e($d['so_co_hoi']) ?></a><?php endif; ?></td>
    <td><?= e(ngay($d['han'])) ?></td><td><?= (int) $d['da_xong'] ? huy_hieu('Đã xong', 'xanh') : ($qh ? huy_hieu('Quá hạn', 'do') : huy_hieu('Chưa xong', 'vang')) ?></td>
    <td class="hang-nut"><?php if (XacThuc::co_quyen('crm.sua')): ?><a class="nut nut-nho" href="<?= e(url('/su-kien-crm/' . (int) $d['id'] . '/sua')) ?>">Sửa</a><?= nut_post('/su-kien-crm/' . (int) $d['id'] . '/hoan-thanh', (int) $d['da_xong'] ? 'Mở lại' : 'Xong', 'nut nut-nho', null, ['xong' => (int) $d['da_xong'] ? '0' : '1']) ?><?php endif; ?>
      <?php if (XacThuc::co_quyen('crm.xoa')): ?><?= nut_post('/su-kien-crm/' . (int) $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa sự kiện này?') ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Chưa có sự kiện.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/su-kien-crm')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tiêu đề, nội dung, khách hàng"></div>
    <div class="truong"><label>Loại</label><select name="loai"><option value="">Tất cả</option><?php foreach ($LOAI as $k => $ten): ?><option value="<?= e($k) ?>" <?= $f['loai'] === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="chua" <?= $f['tt'] === 'chua' ? 'selected' : '' ?>>Chưa xong</option><option value="qua_han" <?= $f['tt'] === 'qua_han' ? 'selected' : '' ?>>Quá hạn</option><option value="xong" <?= $f['tt'] === 'xong' ? 'selected' : '' ?>>Đã xong</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/su-kien-crm')) ?>">Xóa lọc</a></form></aside></div>
