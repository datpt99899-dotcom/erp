<div class="trang-trong">
  <div class="ma"><?= (int) $ma ?></div>
  <h1 style="margin:10px 0"><?= e($tieu_de) ?></h1>
  <?php if (!empty($chi_tiet)): ?><p class="chu-phu" style="max-width:560px;margin:0 auto 18px"><?= e($chi_tiet) ?></p><?php endif; ?>
  <a class="nut nut-chinh" href="<?= e(url('/')) ?>"><?= bieu_tuong('nha', 17) ?>Về trang chủ</a>
</div>
