<div class="tieu-de-trang"><div><div class="duong-dan-con">Quản trị hệ thống</div><h1>Cài đặt hệ thống</h1></div></div>
<div class="luoi luoi-2">
  <div class="the"><?= hop_loi($loi) ?>
    <form method="post" action="<?= e(url('/he-thong/cai-dat')) ?>"><?= csrf_input() ?>
      <?php foreach ($khoa as $k => [$nhan, $kieu]): ?>
        <?php if ($kieu === 'co'): ?>
          <div class="truong co"><input type="checkbox" id="c_<?= e($k) ?>" name="<?= e($k) ?>" value="1" <?= $gia_tri[$k] === '1' ? 'checked' : '' ?>><label for="c_<?= e($k) ?>"><?= e($nhan) ?></label></div>
        <?php else: ?>
          <div class="truong"><label><?= e($nhan) ?></label><input type="text" <?= $kieu === 'so' ? 'inputmode="numeric"' : '' ?> name="<?= e($k) ?>" value="<?= e($gia_tri[$k]) ?>"></div>
        <?php endif; ?>
      <?php endforeach; ?>
      <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu cài đặt</button></div>
    </form></div>
  <div class="the"><h2>Danh sách quyền</h2>
    <p class="chu-phu">Khi bổ sung chức năng mới, bấm đồng bộ để nạp các quyền mới vào hệ thống. Vai trò quản trị công ty tự có quyền mới; vai trò khác cần được cấp thêm.</p>
    <?= nut_post('/he-thong/dong-bo-quyen', 'Đồng bộ danh sách quyền', 'nut nut-chinh') ?>
    <h2>Danh mục của hệ thống</h2>
    <p><a class="nut" href="<?= e(url('/he-thong/danh-muc')) ?>">Gói dịch vụ, quản trị viên, thông báo hệ thống</a></p></div>
</div>
