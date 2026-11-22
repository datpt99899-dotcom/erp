<div class="hop-khach rong">
  <div class="thuong-hieu"><span class="logo"><?= bieu_tuong('cong_ty', 20) ?></span><?= e(CaiDatHeThong::ten_he_thong()) ?></div>
  <h1>Đăng ký công ty</h1>
  <p class="chu-phu" style="margin:0 0 14px">Sau khi gửi, quản trị hệ thống sẽ duyệt và bạn có thể đăng nhập.</p>
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/dang-ky')) ?>">
    <?= csrf_input() ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Mã công ty <span class="bat-buoc">*</span></label><input type="text" name="ma_cong_ty" value="<?= e($v['ma_cong_ty']) ?>" required autocapitalize="none"><div class="tro-giup">3–20 ký tự thường không dấu, dùng khi đăng nhập.</div></div>
      <div class="truong"><label>Tên công ty <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten']) ?>" required></div>
      <div class="truong"><label>Mã số thuế</label><input type="text" name="ma_so_thue" value="<?= e($v['ma_so_thue']) ?>"></div>
      <div class="truong"><label>Điện thoại</label><input type="text" name="dien_thoai" value="<?= e($v['dien_thoai']) ?>"></div>
      <div class="truong"><label>Email <span class="bat-buoc">*</span></label><input type="email" name="email" value="<?= e($v['email']) ?>" required></div>
      <div class="truong"><label>Họ tên quản trị công ty <span class="bat-buoc">*</span></label><input type="text" name="ho_ten" value="<?= e($v['ho_ten']) ?>" required></div>
      <div class="truong"><label>Tên đăng nhập <span class="bat-buoc">*</span></label><input type="text" name="ten_dang_nhap" value="<?= e($v['ten_dang_nhap']) ?>" required autocapitalize="none"></div>
      <div></div>
      <div class="truong"><label>Mật khẩu <span class="bat-buoc">*</span></label><input type="password" name="mat_khau" required autocomplete="new-password"><div class="tro-giup">Ít nhất 8 ký tự, gồm cả chữ và số.</div></div>
      <div class="truong"><label>Nhập lại mật khẩu <span class="bat-buoc">*</span></label><input type="password" name="mat_khau_2" required autocomplete="new-password"></div>
    </div>
    <button class="nut nut-chinh" type="submit">Gửi đăng ký</button>
  </form>
  <div class="chan-khach"><a href="<?= e(url('/dang-nhap')) ?>">Đã có tài khoản? Đăng nhập</a></div>
</div>
