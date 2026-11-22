<div class="hop-khach">
  <div class="thuong-hieu"><span class="logo"><?= bieu_tuong('tick', 20) ?></span><?= e(CaiDatHeThong::ten_he_thong()) ?></div>
  <h1>Đã nhận đăng ký</h1>
  <p>Công ty mã <strong><?= e($ma_cong_ty) ?></strong> đang chờ quản trị hệ thống duyệt. Sau khi được duyệt, bạn đăng nhập bằng mã công ty và tài khoản vừa tạo.</p>
  <a class="nut nut-chinh" href="<?= e(url('/dang-nhap')) ?>">Về trang đăng nhập</a>
</div>
