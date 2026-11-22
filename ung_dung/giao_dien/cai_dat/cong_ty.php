<div class="tieu-de-trang"><div><div class="duong-dan-con">Công ty</div><h1>Cài đặt công ty</h1></div></div>
<form method="post" action="<?= e(url('/cai-dat/cong-ty')) ?>"><?= csrf_input() ?>
  <?= hop_loi($loi) ?>
  <div class="luoi luoi-2">
    <div class="the"><h2>Thông tin công ty</h2>
      <div class="truong"><label>Mã công ty (dùng khi đăng nhập)</label><div><strong><?= e($b['ma_cong_ty']) ?></strong></div></div>
      <div class="truong"><label>Tên công ty <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($b['ten'] ?? '') ?>" <?= $sua ? '' : 'disabled' ?>></div>
      <div class="truong"><label>Tên hiển thị trên giao diện</label><input type="text" name="ten_hien_thi" value="<?= e($b['ten_hien_thi'] ?? '') ?>" <?= $sua ? '' : 'disabled' ?>></div>
      <div class="truong"><label>Mã số thuế</label><input type="text" name="ma_so_thue" value="<?= e($b['ma_so_thue'] ?? '') ?>" <?= $sua ? '' : 'disabled' ?>></div>
      <div class="truong"><label>Địa chỉ</label><input type="text" name="dia_chi" value="<?= e($b['dia_chi'] ?? '') ?>" <?= $sua ? '' : 'disabled' ?>></div>
      <div class="luoi luoi-2">
        <div class="truong"><label>Điện thoại</label><input type="text" name="dien_thoai" value="<?= e($b['dien_thoai'] ?? '') ?>" <?= $sua ? '' : 'disabled' ?>></div>
        <div class="truong"><label>Email</label><input type="email" name="email" value="<?= e($b['email'] ?? '') ?>" <?= $sua ? '' : 'disabled' ?>></div>
      </div>
    </div>
    <div class="the"><h2>Quy tắc nghiệp vụ</h2>
      <?php foreach ($nhan as $khoa => [$ten, $kieu, $tuy]): ?>
        <div class="truong"><label><?= e($ten) ?></label>
          <?php if ($kieu === 'chon'): ?><select name="<?= e($khoa) ?>" <?= $sua ? '' : 'disabled' ?>><?php foreach ($tuy as $kv => $nh): ?><option value="<?= e($kv) ?>" <?= (string) $gia_tri[$khoa] === (string) $kv ? 'selected' : '' ?>><?= e($nh) ?></option><?php endforeach; ?></select>
          <?php else: ?><input type="text" inputmode="numeric" name="<?= e($khoa) ?>" value="<?= e($gia_tri[$khoa]) ?>" <?= $sua ? '' : 'disabled' ?>><?php endif; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php if ($sua): ?><div class="hang-nut" style="border:0"><button class="nut nut-chinh" type="submit">Lưu cài đặt</button></div><?php endif; ?>
</form>
