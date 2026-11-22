<div class="hop-khach rong">
  <div class="thuong-hieu"><span class="logo"><?= bieu_tuong('cai_dat', 20) ?></span>Cài đặt hệ thống</div>
  <h1>Cài đặt lần đầu</h1>
  <p class="chu-phu" style="margin:0 0 12px">Hệ thống sẽ tạo cơ sở dữ liệu, các bảng và tài khoản quản trị hệ thống.</p>
  <div class="the" style="padding:10px 14px">
    <?php foreach ($yeu_cau as $ten => $dat): ?>
      <div><span class="cham <?= $dat ? 'xanh' : 'do' ?>"></span><?= e($ten) ?></div>
    <?php endforeach; ?>
  </div>
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/cai-dat')) ?>">
    <?= csrf_input() ?>
    <h3 style="margin-bottom:8px">Kết nối MySQL (XAMPP mặc định: root, không mật khẩu)</h3>
    <div class="luoi luoi-2">
      <div class="truong"><label>Máy chủ</label><input type="text" name="may_chu" value="<?= e($v['may_chu']) ?>"></div>
      <div class="truong"><label>Cổng</label><input type="text" name="cong" value="<?= e($v['cong']) ?>"></div>
      <div class="truong"><label>Tên cơ sở dữ liệu</label><input type="text" name="ten_csdl" value="<?= e($v['ten_csdl']) ?>"></div>
      <div class="truong"><label>Người dùng MySQL</label><input type="text" name="nguoi_dung" value="<?= e($v['nguoi_dung']) ?>"></div>
      <div class="truong"><label>Mật khẩu MySQL</label><input type="password" name="mat_khau_csdl" autocomplete="off"></div>
    </div>
    <h3 style="margin:8px 0">Tài khoản quản trị hệ thống</h3>
    <div class="luoi luoi-2">
      <div class="truong"><label>Tên đăng nhập</label><input type="text" name="ten_dang_nhap" value="<?= e($v['ten_dang_nhap']) ?>"></div>
      <div class="truong"><label>Họ tên</label><input type="text" name="ho_ten" value="<?= e($v['ho_ten']) ?>"></div>
      <div class="truong"><label>Mật khẩu</label><input type="password" name="mat_khau" autocomplete="new-password"></div>
      <div class="truong"><label>Nhập lại mật khẩu</label><input type="password" name="mat_khau_2" autocomplete="new-password"></div>
    </div>
    <div class="truong co"><input type="checkbox" id="cty_mau" name="cong_ty_mau" value="1" <?= !empty($v['cong_ty_mau']) ? 'checked' : '' ?>>
      <label for="cty_mau">Tạo sẵn công ty mẫu (mã <code>demo</code>, tài khoản <code>admin</code> và <code>kinhdoanh</code>, mật khẩu <code>Demo@12345</code>)</label></div>
    <button class="nut nut-chinh" type="submit">Cài đặt</button>
  </form>
</div>
