<div class="tieu-de-trang"><div><div class="duong-dan-con">Báo cáo</div><h1>Báo cáo</h1></div></div>
<div class="the"><div class="luoi luoi-2">
<?php foreach ($ds as $ma => [$ten, $mo_ta]): ?>
  <a class="the" style="display:block;text-decoration:none;color:inherit" href="<?= e(url('/bao-cao/' . $ma)) ?>"><strong><?= e($ten) ?></strong><div class="chu-phu nho"><?= e($mo_ta) ?></div></a>
<?php endforeach; ?></div></div>
