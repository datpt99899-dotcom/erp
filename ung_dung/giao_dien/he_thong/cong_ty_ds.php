<div class="tieu-de-trang"><div><div class="duong-dan-con">Quản trị hệ thống</div><h1>Công ty</h1></div>
  <a class="nut nut-chinh" href="<?= e(url('/he-thong/cong-ty/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm công ty</a></div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang"><table class="bang">
      <thead><tr><th>Mã</th><th>Tên công ty</th><th>Gói</th><th>Người dùng</th><th>Hết hạn</th><th>Trạng thái</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($dong as $c): [$nhan, $mau] = $trang_thai[$c['trang_thai']] ?? [$c['trang_thai'], 'xam']; ?>
        <tr>
          <td><strong><?= e($c['ma_cong_ty']) ?></strong></td>
          <td><?= e($c['ten']) ?><div class="chu-phu nho"><?= e($c['email']) ?></div></td>
          <td><?= e($c['ten_goi'] ?? '—') ?></td>
          <td><?= (int) $c['so_nguoi'] ?></td>
          <td><?= $c['ngay_het_han'] ? e(ngay($c['ngay_het_han'])) : '<span class="chu-phu">Không giới hạn</span>' ?></td>
          <td><?= huy_hieu($nhan, $mau) ?></td>
          <td class="hanh-dong">
            <a class="nut nut-nho" href="<?= e(url('/he-thong/cong-ty/' . $c['id'] . '/sua')) ?>">Sửa</a>
            <?php if ($c['trang_thai'] === 'cho_duyet'): ?><?= nut_post('/he-thong/cong-ty/' . $c['id'] . '/duyet', 'Duyệt', 'nut nut-nho nut-chinh') ?>
            <?php elseif ($c['trang_thai'] === 'hoat_dong'): ?><?= nut_post('/he-thong/cong-ty/' . $c['id'] . '/khoa', 'Khóa', 'nut nut-nho', 'Tạm khóa "' . $c['ten'] . '"? Mọi người dùng của công ty sẽ không đăng nhập được.') ?>
            <?php else: ?><?= nut_post('/he-thong/cong-ty/' . $c['id'] . '/mo-khoa', 'Mở lại', 'nut nut-nho') ?><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$dong): ?><tr><td colspan="7" class="rong-trong">Không có công ty phù hợp.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc"><h3>Lọc</h3>
    <form method="get" action="<?= e(url('/he-thong/cong-ty')) ?>" data-tu-gui>
      <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($q) ?>" placeholder="Mã, tên, mã số thuế"></div>
      <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option>
        <?php foreach ($trang_thai as $k => [$nh]): ?><option value="<?= e($k) ?>" <?= $tt === $k ? 'selected' : '' ?>><?= e($nh) ?></option><?php endforeach; ?></select></div>
      <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/he-thong/cong-ty')) ?>">Xóa lọc</a>
    </form></aside>
</div>
