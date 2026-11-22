<div class="tieu-de-trang"><h1>Đổi mật khẩu</h1></div>
<div class="the bieu-mau-hep">
  <?php if ($bat_buoc): ?><div class="thong-bao-hop canh-bao">Bạn cần đổi mật khẩu trước khi tiếp tục sử dụng hệ thống.</div><?php endif; ?>
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/tai-khoan/doi-mat-khau')) ?>">
    <?= csrf_input() ?>
    <div class="truong"><label>Mật khẩu hiện tại</label><input type="password" name="mat_khau_cu" required autocomplete="current-password"></div>
    <div class="truong"><label>Mật khẩu mới</label><input type="password" name="mat_khau_moi" required autocomplete="new-password"><div class="tro-giup">Ít nhất 8 ký tự, gồm cả chữ và số.</div></div>
    <div class="truong"><label>Nhập lại mật khẩu mới</label><input type="password" name="mat_khau_moi_2" required autocomplete="new-password"></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Đổi mật khẩu</button></div>
  </form>
</div>
