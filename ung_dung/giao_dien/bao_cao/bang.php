<?php $url = '/bao-cao/' . $ma; $loc = $b['loc']; $dp = static fn($v, string $k): string => $k === 'tien' ? tien($v, false) : ($k === 'ty_le' ? e(number_format((float) $v, 1, ',', '.')) . '%' : ($k === 'sl' ? so_luong($v, 3) : ($k === 'so' ? so_luong($v, 0) : e($v)))); ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/bao-cao')) ?>">Báo cáo</a></div><h1><?= e($b['tieu_de']) ?></h1></div>
  <span class="chu-phu nho"><?= count($b['dong']) ?> dòng</span>
  <?php if (XacThuc::co_quyen('bao_cao.xuat')): ?><a class="nut nut-nho" download href="<?= e(url($url . '?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <button type="button" class="nut nut-nho" data-in-trang>In / Lưu PDF</button></div>
<p class="chi-khi-in"><?= e($b['tieu_de']) ?> — in lúc <?= e(date('H:i d/m/Y')) ?></p>
<div class="bo-cuc-ds"><div class="chinh">
  <?php if (in_array('ky', $loc, true)): ?><p class="chu-phu nho">Kỳ: <?= e(ngay($tu)) ?> – <?= e(ngay($den)) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang"><thead><tr><?php foreach ($b['cot'] as $c): ?><th<?= $c[1] === 'ct' ? '' : ' class="so"' ?>><?= e($c[0]) ?></th><?php endforeach; ?></tr></thead><tbody>
  <?php foreach ($b['dong'] as $d): ?><tr><?php foreach ($b['cot'] as $i => $c): ?><td<?= $c[1] === 'ct' ? '' : ' class="so"' ?>><?= $dp($d[$i], $c[1]) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
  <?php if (!$b['dong']): ?><tr><td colspan="<?= count($b['cot']) ?>" class="rong-trong">Không có dữ liệu trong kỳ.</td></tr><?php endif; ?></tbody>
  <?php if ($b['tong']): ?><tfoot><tr><?php foreach ($b['cot'] as $i => $c): ?><th<?= $c[1] === 'ct' ? '' : ' class="so"' ?>><?= $i === 0 ? 'Tổng' : ($b['tong'][$i] === '' ? '' : $dp($b['tong'][$i], $c[1])) ?></th><?php endforeach; ?></tr></tfoot><?php endif; ?></table></div>
  <p class="chu-phu nho"><?= e($b['ghi_chu']) ?></p></div>
  <?php if ($loc): ?><aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url($url)) ?>" data-tu-gui>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($tu) ?>"></div>
    <div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($den) ?>"></div>
    <?php if (in_array('tk', $loc, true)): ?><div class="truong"><label>Tài khoản</label><select name="tk"><?php foreach ($tai_khoan as $t): ?><option value="<?= e($t['ma']) ?>" <?= ($b['tk'] ?? '') === $t['ma'] ? 'selected' : '' ?>><?= e($t['ma'] . ' – ' . $t['ten']) ?></option><?php endforeach; ?></select></div><?php endif; ?>
    <?php if (in_array('den', $loc, true)): ?><div class="truong"><label>Tính đến ngày</label><input type="date" name="den" value="<?= e($_GET['den'] ?? '') ?>" max="<?= e(date('Y-m-d')) ?>"></div><?php endif; ?>
    <?php if (in_array('kho', $loc, true)): ?><div class="truong"><label>Kho</label><select name="kho"><option value="0">Tất cả kho</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) $kho_chon === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div><?php endif; ?>
    <button class="nut nut-nho nut-chinh" type="submit">Xem</button> <a class="nut nut-nho" href="<?= e(url($url)) ?>">Đặt lại</a></form></aside><?php endif; ?></div>
