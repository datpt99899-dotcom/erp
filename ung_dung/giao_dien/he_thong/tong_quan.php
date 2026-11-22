<div class="tieu-de-trang"><div><div class="duong-dan-con">Quản trị hệ thống</div><h1>Tổng quan hệ thống</h1></div>
  <a class="nut nut-chinh" href="<?= e(url('/he-thong/cong-ty/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm công ty</a></div>
<div class="luoi luoi-4 the-so-lieu">
  <?php foreach ($trang_thai as $khoa => [$nhan, $mau]): ?>
    <a class="the so-lieu" href="<?= e(url('/he-thong/cong-ty?tt=' . $khoa)) ?>"><div class="chu-phu nho"><?= e($nhan) ?></div><div class="so-lon"><?= (int) ($dem[$khoa] ?? 0) ?></div><div><?= huy_hieu('công ty', $mau) ?></div></a>
  <?php endforeach; ?>
</div>
<div class="luoi luoi-2">
  <div class="the"><h2>Công ty chờ duyệt</h2>
    <?php if (!$cho_duyet): ?><p class="chu-phu">Không có công ty nào chờ duyệt.</p><?php else: ?>
    <table class="bang"><thead><tr><th>Mã</th><th>Tên</th><th>Email</th><th></th></tr></thead><tbody>
      <?php foreach ($cho_duyet as $c): ?><tr><td><strong><?= e($c['ma_cong_ty']) ?></strong></td><td><?= e($c['ten']) ?></td><td><?= e($c['email']) ?></td>
        <td class="hanh-dong"><?= nut_post('/he-thong/cong-ty/' . $c['id'] . '/duyet', 'Duyệt', 'nut nut-nho nut-chinh') ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?></div>
  <div class="the"><h2>Sắp hết hạn trong 30 ngày</h2>
    <?php if (!$sap_het_han): ?><p class="chu-phu">Chưa có công ty nào sắp hết hạn.</p><?php else: ?>
    <table class="bang"><thead><tr><th>Mã</th><th>Tên</th><th>Hết hạn</th><th></th></tr></thead><tbody>
      <?php foreach ($sap_het_han as $c): ?><tr><td><strong><?= e($c['ma_cong_ty']) ?></strong></td><td><?= e($c['ten']) ?></td><td><?= e(ngay($c['ngay_het_han'])) ?></td>
        <td class="hanh-dong"><a class="nut nut-nho" href="<?= e(url('/he-thong/cong-ty/' . $c['id'] . '/sua')) ?>">Gia hạn</a></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?></div>
</div>
<p class="chu-phu nho">Tổng số tài khoản người dùng trên toàn hệ thống: <strong><?= (int) $so_nguoi_dung ?></strong></p>
