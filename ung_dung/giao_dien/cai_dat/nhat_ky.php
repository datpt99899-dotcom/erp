<div class="tieu-de-trang"><div><div class="duong-dan-con">Công ty</div><h1>Nhật ký thao tác</h1></div></div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang"><table class="bang">
      <thead><tr><th>Thời gian</th><th>Người thực hiện</th><th>Hành động</th><th>Đối tượng</th><th>Địa chỉ IP</th></tr></thead>
      <tbody>
      <?php foreach ($dong as $d): ?>
        <tr><td><?= e(ngay_gio($d['ngay_tao'])) ?></td><td><?= e($d['ho_ten'] ?? 'Hệ thống') ?></td><td><?= huy_hieu($d['hanh_dong'], 'xam') ?></td>
          <td><?= e($d['ten_bang']) ?><?= $d['ban_ghi_id'] ? ' #' . (int) $d['ban_ghi_id'] : '' ?></td><td class="chu-phu"><?= e($d['dia_chi_ip']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$dong): ?><tr><td colspan="5" class="rong-trong">Chưa có thao tác nào.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc"><h3>Lọc</h3>
    <form method="get" action="<?= e(url('/nhat-ky')) ?>" data-tu-gui>
      <div class="truong"><label>Hành động</label><select name="hanh_dong"><option value="">Tất cả</option><?php foreach ($hanh_dong as $h): ?><option value="<?= e($h) ?>" <?= $hd === $h ? 'selected' : '' ?>><?= e($h) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Người thực hiện</label><select name="nguoi_dung"><option value="0">Tất cả</option><?php foreach ($nguoi_dung as $n): ?><option value="<?= (int) $n['id'] ?>" <?= $nd === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['ho_ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Từ ngày</label><input type="date" name="tu_ngay" value="<?= e($tu) ?>"></div>
      <div class="truong"><label>Đến ngày</label><input type="date" name="den_ngay" value="<?= e($den) ?>"></div>
      <a class="nut nut-nho" href="<?= e(url('/nhat-ky')) ?>">Xóa lọc</a>
    </form></aside>
</div>
