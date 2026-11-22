<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/nhap-du-lieu')) ?>">Nhập dữ liệu từ Excel</a></div><h1><?= e($ten_loai) ?> – kết quả kiểm tra</h1></div></div>
<div class="the">
  <p>Tệp <strong><?= e($ten_tep) ?></strong>: <?= (int) $tong ?> dòng dữ liệu, <?= count($ds) ?> dòng hợp lệ, <?= count($loi) ?> dòng có lỗi.</p>
  <?php if ($loi): ?>
    <div class="thong-bao-hop loi"><strong>Chưa nhập được. Hãy sửa các lỗi sau rồi tải tệp lại:</strong><ul>
    <?php $dem = 0; foreach ($loi as $dong => $ds_loi): if (++$dem > 200) { echo '<li>… và ' . (count($loi) - 200) . ' dòng lỗi khác</li>'; break; } foreach ($ds_loi as $l): ?>
      <li><?= $dong > 0 ? 'Dòng ' . (int) $dong . ': ' : '' ?><?= e($l) ?></li>
    <?php endforeach; endforeach; ?></ul></div>
    <div class="hang-nut"><a class="nut" href="<?= e(url('/nhap-du-lieu')) ?>">Quay lại</a></div>
  <?php elseif ($token): ?>
    <div class="cuon-bang"><table class="bang"><thead><tr><th>Dòng</th><?php foreach ($cot as [$t]): ?><th><?= e($t) ?></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach (array_slice($ds, 0, 50) as $b): ?><tr><td><?= (int) $b['_dong'] ?></td><?php foreach (array_keys($cot) as $k): ?><td><?= e((string) ($b[$k] ?? '')) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php if (count($ds) > 50): ?><p class="chu-phu nho">Hiển thị 50 dòng đầu trong <?= count($ds) ?> dòng.</p><?php endif; ?>
    <form method="post" action="<?= e(url('/nhap-du-lieu/xac-nhan')) ?>" class="hang-nut"><?= csrf_input() ?><input type="hidden" name="token" value="<?= e($token) ?>">
      <button class="nut nut-chinh" type="submit">Nhập <?= count($ds) ?> dòng</button><a class="nut" href="<?= e(url('/nhap-du-lieu')) ?>">Hủy</a></form>
  <?php endif; ?>
</div>
