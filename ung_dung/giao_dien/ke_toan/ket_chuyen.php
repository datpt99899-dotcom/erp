<div class="tieu-de-trang"><div><div class="duong-dan-con">Kế toán</div><h1>Kết chuyển cuối kỳ</h1></div></div>
<?php if ($loi): ?><div class="thong-bao-hop loi"><?php foreach ($loi as $l): ?><div><?= e($l) ?></div><?php endforeach; ?></div><?php endif; ?>
<div class="the"><form method="get" action="<?= e(url('/ke-toan/ket-chuyen')) ?>" data-tu-gui><div class="truong" style="max-width:240px"><label>Kết chuyển đến hết ngày</label><input type="date" name="den" value="<?= e($den) ?>"></div><button class="nut nut-nho" type="submit">Xem trước</button></form></div>
<div class="the"><h2>Số dư sẽ được kết chuyển</h2>
<?php if (!$ds): ?><p class="chu-phu">Không có số dư doanh thu, chi phí nào cần kết chuyển.</p><?php else: $lai = 0.0; ?>
  <table class="bang"><thead><tr><th>Tài khoản</th><th class="so">Số dư (Nợ +, Có −)</th></tr></thead><tbody>
  <?php foreach ($ds as $x): $lai -= (float) $x['so_du']; ?><tr><td><?= e($x['ma'] . ' ' . $x['ten']) ?></td><td class="so"><?= tien($x['so_du'], false) ?></td></tr><?php endforeach; ?></tbody>
  <tfoot><tr><th>Lãi (lỗ) chuyển vào 421</th><th class="so"><?= tien($lai, false) ?></th></tr></tfoot></table>
  <?php if (XacThuc::co_quyen('ke_toan.tao')): ?><form method="post" action="<?= e(url('/ke-toan/ket-chuyen')) ?>" style="margin-top:12px"><?= csrf_input() ?><input type="hidden" name="den" value="<?= e($den) ?>"><button class="nut nut-chinh" type="submit">Kết chuyển</button></form><?php endif; ?>
<?php endif; ?>
<p class="chu-phu nho">Tạo một bút toán nhập tay đưa các tài khoản doanh thu, chi phí về 0 và ghi lãi (lỗ) vào 421. Muốn làm lại, xóa bút toán đó ở mục Bút toán. Chứng từ phát sinh sau đó (kể cả bổ sung lùi ngày) cần kết chuyển lại.</p></div>
