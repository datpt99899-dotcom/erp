<?php $sua = $b !== null; $cn_chon = array_map('intval', (array) ($v['chi_nhanh'] ?? [])); ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/nguoi-dung')) ?>">Người dùng</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep">
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? '/nguoi-dung/' . $b['id'] . '/sua' : '/nguoi-dung/tao-moi')) ?>">
    <?= csrf_input() ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Tên đăng nhập <?= $sua ? '' : '<span class="bat-buoc">*</span>' ?></label>
        <?php if ($sua): ?><div><strong><?= e($b['ten_dang_nhap']) ?></strong> <span class="chu-phu nho">(không đổi được)</span></div>
        <?php else: ?><input type="text" name="ten_dang_nhap" value="<?= e($v['ten_dang_nhap'] ?? '') ?>" required autocapitalize="none"><?php endif; ?></div>
      <div class="truong"><label>Họ tên <span class="bat-buoc">*</span></label><input type="text" name="ho_ten" value="<?= e($v['ho_ten'] ?? '') ?>" required></div>
      <div class="truong"><label>Email</label><input type="email" name="email" value="<?= e($v['email'] ?? '') ?>"></div>
      <div class="truong"><label>Điện thoại</label><input type="text" name="dien_thoai" value="<?= e($v['dien_thoai'] ?? '') ?>"></div>
    </div>
    <div class="truong"><label>Vai trò <span class="bat-buoc">*</span></label>
      <?php if (!empty($khoa_vai_tro)): ?>
        <div><strong><?= e($b['ten_vai_tro'] ?? '') ?: 'Quản trị' ?></strong> <span class="chu-phu nho">(không đổi được vai trò của quản trị đầu tiên hoặc của chính bạn)</span></div>
      <?php else: ?>
        <select name="vai_tro_id" required><option value="">— Chọn vai trò —</option>
          <?php foreach ($vai_tro as $vt): ?><option value="<?= (int) $vt['id'] ?>" <?= (int) ($v['vai_tro_id'] ?? 0) === (int) $vt['id'] ? 'selected' : '' ?>><?= e($vt['ten']) ?> (<?= ['cua_minh' => 'dữ liệu của mình', 'chi_nhanh' => 'theo chi nhánh', 'tat_ca' => 'toàn công ty'][$vt['pham_vi_du_lieu']] ?>)</option><?php endforeach; ?>
        </select>
      <?php endif; ?></div>
    <div class="truong"><span class="nhan-truong">Chi nhánh được làm việc <span class="bat-buoc">*</span></span>
      <div class="chon-nhieu"><?php foreach ($chi_nhanh as $cn): ?>
        <label><input type="checkbox" name="chi_nhanh[]" value="<?= (int) $cn['id'] ?>" <?= in_array((int) $cn['id'], $cn_chon, true) || (!$sua && !$_POST && (int) $cn['la_chinh'] === 1) ? 'checked' : '' ?>> <?= e($cn['ten']) ?></label>
      <?php endforeach; ?></div></div>
    <?php if (!$sua): ?>
      <div class="truong"><label>Mật khẩu tạm</label><input type="password" name="mat_khau" autocomplete="new-password"><div class="tro-giup">Để trống để hệ thống tự sinh và hiện một lần sau khi lưu.</div></div>
      <div class="truong co"><input type="checkbox" id="pdm" name="phai_doi_mat_khau" value="1" <?= !empty($v['phai_doi_mat_khau']) ? 'checked' : '' ?>><label for="pdm">Bắt buộc đổi mật khẩu ở lần đăng nhập đầu</label></div>
    <?php endif; ?>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/nguoi-dung')) ?>">Hủy</a></div>
  </form>
</div>
