<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/he-thong/cong-ty')) ?>">Công ty</a></div><h1><?= e($tieu_de) ?></h1></div>
  <?php if ($sua): [$nhan, $mau] = $trang_thai[$b['trang_thai']] ?? [$b['trang_thai'], 'xam']; ?><?= huy_hieu($nhan, $mau) ?><?php endif; ?></div>
<div class="the bieu-mau-hep">
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? '/he-thong/cong-ty/' . $b['id'] . '/sua' : '/he-thong/cong-ty/tao-moi')) ?>"><?= csrf_input() ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Mã công ty (dùng khi đăng nhập)<?= $sua ? '' : ' <span class="bat-buoc">*</span>' ?></label>
        <?php if ($sua): ?><div><strong><?= e($b['ma_cong_ty']) ?></strong> <span class="chu-phu nho">(không đổi được)</span></div>
        <?php else: ?><input type="text" name="ma_cong_ty" value="<?= e($v['ma_cong_ty'] ?? '') ?>" required autocapitalize="none" placeholder="vd: locviet"><?php endif; ?></div>
      <div class="truong"><label>Tên công ty <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" required></div>
      <div class="truong"><label>Mã số thuế</label><input type="text" name="ma_so_thue" value="<?= e($v['ma_so_thue'] ?? '') ?>"></div>
      <div class="truong"><label>Điện thoại</label><input type="text" name="dien_thoai" value="<?= e($v['dien_thoai'] ?? '') ?>"></div>
      <div class="truong"><label>Email</label><input type="email" name="email" value="<?= e($v['email'] ?? '') ?>"></div>
      <div class="truong"><label>Địa chỉ</label><input type="text" name="dia_chi" value="<?= e($v['dia_chi'] ?? '') ?>"></div>
      <div class="truong"><label>Gói dịch vụ</label><select name="goi_id"><option value="">— Không giới hạn —</option>
        <?php foreach ($goi as $g): ?><option value="<?= (int) $g['id'] ?>" <?= (int) ($v['goi_id'] ?? 0) === (int) $g['id'] ? 'selected' : '' ?>><?= e($g['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Ngày hết hạn</label><input type="date" name="ngay_het_han" value="<?= e($v['ngay_het_han'] ?? '') ?>"><div class="tro-giup">Để trống nếu không giới hạn.</div></div>
    </div>
    <?php if (!$sua): ?>
      <div class="truong"><label>Trạng thái ban đầu</label><select name="trang_thai">
        <?php foreach ($trang_thai as $k => [$nh]): ?><option value="<?= e($k) ?>" <?= ($v['trang_thai'] ?? '') === $k ? 'selected' : '' ?>><?= e($nh) ?></option><?php endforeach; ?></select></div>
      <h2>Quản trị viên đầu tiên của công ty</h2>
      <div class="luoi luoi-2">
        <div class="truong"><label>Tên đăng nhập <span class="bat-buoc">*</span></label><input type="text" name="ten_dang_nhap" value="<?= e($v['ten_dang_nhap'] ?? 'admin') ?>" required autocapitalize="none"></div>
        <div class="truong"><label>Họ tên <span class="bat-buoc">*</span></label><input type="text" name="ho_ten" value="<?= e($v['ho_ten'] ?? '') ?>" required></div>
      </div>
      <div class="truong"><label>Mật khẩu</label><input type="password" name="mat_khau" autocomplete="new-password"><div class="tro-giup">Để trống để hệ thống tự sinh; mật khẩu hiện một lần sau khi lưu và phải đổi ở lần đăng nhập đầu.</div></div>
    <?php else: ?>
      <div class="truong"><label>Ghi chú nội bộ</label><textarea name="ghi_chu" rows="3"><?= e($v['ghi_chu'] ?? '') ?></textarea></div>
    <?php endif; ?>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/he-thong/cong-ty')) ?>">Hủy</a></div>
  </form>
</div>
<?php if ($sua): ?>
<div class="luoi luoi-2">
  <div class="the"><h2>Gia hạn</h2>
    <p class="chu-phu">Hết hạn hiện tại: <strong><?= $b['ngay_het_han'] ? e(ngay($b['ngay_het_han'])) : 'không giới hạn' ?></strong></p>
    <form method="post" action="<?= e(url('/he-thong/cong-ty/' . $b['id'] . '/gia-han')) ?>" class="hang-nut" style="border:0"><?= csrf_input() ?>
      <input type="text" inputmode="numeric" name="so_ngay" value="365" style="width:90px"> <span>ngày</span> <button class="nut nut-chinh" type="submit">Gia hạn</button></form>
    <h2>Trạng thái</h2>
    <div class="hang-nut" style="border:0">
      <?php if ($b['trang_thai'] === 'cho_duyet'): ?><?= nut_post('/he-thong/cong-ty/' . $b['id'] . '/duyet', 'Duyệt', 'nut nut-chinh', null, ['ve' => 'chi_tiet']) ?>
      <?php elseif ($b['trang_thai'] === 'hoat_dong'): ?><?= nut_post('/he-thong/cong-ty/' . $b['id'] . '/khoa', 'Tạm khóa', 'nut', 'Tạm khóa công ty này?', ['ve' => 'chi_tiet']) ?>
      <?php else: ?><?= nut_post('/he-thong/cong-ty/' . $b['id'] . '/mo-khoa', 'Mở lại', 'nut nut-chinh', null, ['ve' => 'chi_tiet']) ?><?php endif; ?>
      <?php if ($b['trang_thai'] !== 'ngung'): ?><?= nut_post('/he-thong/cong-ty/' . $b['id'] . '/ngung', 'Ngừng dịch vụ', 'nut nut-nguy-hiem', 'Ngừng dịch vụ của công ty này? Dữ liệu được giữ nguyên.', ['ve' => 'chi_tiet']) ?><?php endif; ?>
    </div></div>
  <div class="the"><h2>Tài khoản của công ty</h2>
    <table class="bang"><thead><tr><th>Họ tên</th><th>Tài khoản</th><th>Vai trò</th><th></th></tr></thead><tbody>
      <?php foreach ($nguoi_dung as $n): ?><tr class="<?= (int) $n['dang_hoat_dong'] ? '' : 'da-ngung' ?>">
        <td><?= e($n['ho_ten']) ?><?= (int) $n['la_nguoi_tao_cong_ty'] ? ' ' . huy_hieu('Quản trị đầu tiên', 'xanh') : '' ?></td><td><?= e($n['ten_dang_nhap']) ?></td><td><?= e($n['ten_vai_tro']) ?></td>
        <td class="hanh-dong"><?= nut_post('/he-thong/cong-ty/' . $b['id'] . '/dat-lai-mat-khau', 'Đặt lại mật khẩu', 'nut nut-nho', 'Tạo mật khẩu tạm mới cho "' . $n['ten_dang_nhap'] . '"?', ['nguoi_dung_id' => $n['id']]) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
</div>
<?php endif; ?>
