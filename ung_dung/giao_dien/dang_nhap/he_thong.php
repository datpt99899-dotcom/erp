<div class="hop-khach">
  <div class="thuong-hieu"><span class="logo"><?= bieu_tuong('cai_dat', 20) ?></span>Quản trị hệ thống</div>
  <h1>Đăng nhập quản trị</h1>
  <?php if ($loi): ?><div class="thong-bao-hop loi"><?= e($loi) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('/he-thong/dang-nhap')) ?>">
    <?= csrf_input() ?>
    <div class="truong"><label>Tên đăng nhập</label><input type="text" name="ten_dang_nhap" value="<?= e($ten_dang_nhap) ?>" required autofocus autocapitalize="none"></div>
    <div class="truong"><label>Mật khẩu</label><input type="password" name="mat_khau" required></div>
    <button class="nut nut-do" type="submit">Đăng nhập</button>
  </form>
  <div class="chan-khach"><a href="<?= e(url('/dang-nhap')) ?>">Quay lại đăng nhập công ty</a></div>
</div>
