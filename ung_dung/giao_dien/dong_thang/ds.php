<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền</div><h1>Đóng tháng</h1></div></div>
<div class="the"><p class="chu-phu nho">Sau khi đóng, mọi chứng từ có ngày trong tháng đó không còn ghi sổ hoặc bỏ ghi sổ được. Phải đóng lần lượt từng tháng; chỉ mở lại được tháng đã đóng gần nhất.</p>
<?php [$kn, $kt] = $ke_tiep; $co_dong = XacThuc::co_quyen('ky_khoa_so.dong'); ?>
<?php if ($co_dong): ?>
  <h3>Tháng cần đóng tiếp: <?= sprintf('%02d/%d', $kt, $kn) ?></h3>
  <?php if ($chua): ?>
    <div class="thong-bao-hop canh-bao">Còn chứng từ chưa ghi sổ trong tháng này:
      <ul><?php foreach ($chua as $c): ?><li><a href="<?= e(url($c['url'])) ?>"><?= e($c['ten']) ?></a>: <?= (int) $c['so'] ?> chứng từ</li><?php endforeach; ?></ul>Hãy ghi sổ hoặc xóa chúng rồi quay lại đóng tháng.</div>
  <?php elseif (sprintf('%04d-%02d-01', $kn, $kt) < date('Y-m-01')): ?>
    <p>Mọi chứng từ trong tháng đã ghi sổ.</p>
    <?= nut_post('/dong-thang/' . sprintf('%04d%02d', $kn, $kt) . '/dong', 'Đóng tháng ' . sprintf('%02d/%d', $kt, $kn), 'nut nut-chinh', 'Đóng tháng ' . sprintf('%02d/%d', $kt, $kn) . '? Chứng từ trong tháng sẽ bị khóa.') ?>
  <?php else: ?><p class="chu-phu">Tháng này chưa kết thúc nên chưa đóng được.</p><?php endif; ?>
<?php endif; ?></div>
<div class="the"><div class="cuon-bang"><table class="bang"><thead><tr><th>Tháng</th><th>Trạng thái</th><th>Người đóng</th><th>Ngày đóng</th><th></th></tr></thead><tbody>
<?php foreach ($dong as $m): $k = $da[$m['nam'] . '-' . $m['thang']] ?? null; $dd = $k && (int) $k['da_dong'] === 1; $la_cuoi = $dd && $cuoi && (int) $cuoi['nam'] === $m['nam'] && (int) $cuoi['thang'] === $m['thang']; ?>
  <tr><td><strong><?= sprintf('%02d/%d', $m['thang'], $m['nam']) ?></strong></td><td><?= $dd ? huy_hieu('Đã đóng', 'xanh') : huy_hieu('Đang mở', 'xam') ?></td>
    <td><?= $dd ? e($k['ten_nguoi_dong'] ?? '') : '' ?></td><td><?= $dd ? e(date('d/m/Y H:i', strtotime((string) $k['ngay_dong']))) : '' ?></td>
    <td><?php if ($la_cuoi && XacThuc::co_quyen('ky_khoa_so.mo')): ?><?= nut_post('/dong-thang/' . sprintf('%04d%02d', $m['nam'], $m['thang']) . '/mo', 'Mở lại', 'nut nut-nho', 'Mở lại tháng ' . sprintf('%02d/%d', $m['thang'], $m['nam']) . '? Việc này được ghi vào nhật ký.') ?><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div></div>
