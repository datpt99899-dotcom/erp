<div class="hop-khach">
  <div class="thuong-hieu"><span class="logo"><?= bieu_tuong('cong_ty', 20) ?></span><?= e(CaiDatHeThong::ten_he_thong()) ?></div>
  <h1>Đăng nhập</h1>
  <p class="chu-phu" style="margin:0 0 16px">Nhập mã công ty, tên đăng nhập và mật khẩu.</p>
  <?php if ($loi): ?><div class="thong-bao-hop loi"><?= e($loi) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('/dang-nhap')) ?>" autocomplete="on">
    <?= csrf_input() ?>
    <div class="truong"><label for="ma_cong_ty">Mã công ty</label><input type="text" id="ma_cong_ty" name="ma_cong_ty" value="<?= e($ma_cong_ty) ?>" required autocapitalize="none" autofocus></div>
    <div class="truong"><label for="ten_dang_nhap">Tên đăng nhập</label><input type="text" id="ten_dang_nhap" name="ten_dang_nhap" value="<?= e($ten_dang_nhap) ?>" required autocapitalize="none"></div>
    <div class="truong"><label for="mat_khau">Mật khẩu</label><input type="password" id="mat_khau" name="mat_khau" required autocomplete="current-password"></div>
    <button class="nut nut-chinh" type="submit">Đăng nhập</button>
  </form>
  <div class="chan-khach">
    <?php if ($cho_phep_dang_ky): ?>Công ty chưa có tài khoản? <a href="<?= e(url('/dang-ky')) ?>">Đăng ký dùng thử</a><br><?php endif; ?>
    <a href="<?= e(url('/he-thong/dang-nhap')) ?>">Dành cho quản trị hệ thống</a>
  </div>
</div>
