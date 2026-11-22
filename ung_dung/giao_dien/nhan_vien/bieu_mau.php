<?php $sua = $b !== null; $n0 = static fn(mixed $x): string => rtrim(rtrim((string) ($x ?? '0'), '0'), '.') ?: '0'; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/nhan-vien')) ?>">Nhân viên</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? '/nhan-vien/' . $b['id'] . '/sua' : '/nhan-vien/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Họ tên <span class="bat-buoc">*</span></label><input type="text" name="ho_ten" value="<?= e($v['ho_ten'] ?? '') ?>" maxlength="150" required></div>
      <div class="truong"><label>Chức vụ</label><input type="text" name="chuc_vu" value="<?= e($v['chuc_vu'] ?? '') ?>" maxlength="100"></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Ngày vào làm</label><input type="date" name="ngay_vao_lam" value="<?= e($v['ngay_vao_lam'] ?? '') ?>"></div>
      <div class="truong"><label>Lương cơ bản (tháng) <span class="bat-buoc">*</span></label><input type="text" name="luong_co_ban" value="<?= e($n0($v['luong_co_ban'] ?? 0)) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Phụ cấp (tháng)</label><input type="text" name="phu_cap" value="<?= e($n0($v['phu_cap'] ?? 0)) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Số người phụ thuộc</label><input type="number" min="0" max="20" name="so_nguoi_phu_thuoc" value="<?= (int) ($v['so_nguoi_phu_thuoc'] ?? 0) ?>"></div>
      <div class="truong"><label>Điện thoại</label><input type="text" name="dien_thoai" value="<?= e($v['dien_thoai'] ?? '') ?>" maxlength="30"></div>
      <div class="truong"><label>Đóng bảo hiểm</label><select name="dong_bao_hiem"><option value="1" <?= (int) ($v['dong_bao_hiem'] ?? 1) === 1 ? 'selected' : '' ?>>Có</option><option value="0" <?= (int) ($v['dong_bao_hiem'] ?? 1) === 0 ? 'selected' : '' ?>>Không</option></select></div>
      <div class="truong"><label>Trạng thái</label><select name="dang_lam"><option value="1" <?= (int) ($v['dang_lam'] ?? 1) === 1 ? 'selected' : '' ?>>Đang làm</option><option value="0" <?= (int) ($v['dang_lam'] ?? 1) === 0 ? 'selected' : '' ?>>Đã nghỉ</option></select></div>
    </div>
    <h3 style="margin:14px 0 6px">Thông tin cá nhân và thanh toán lương</h3>
    <div class="luoi luoi-2">
      <div class="truong"><label>Email</label><input type="email" name="email" value="<?= e($v['email'] ?? '') ?>" maxlength="150"></div>
      <div class="truong"><label>Mã số thuế cá nhân</label><input type="text" name="ma_so_thue" value="<?= e($v['ma_so_thue'] ?? '') ?>" maxlength="20" inputmode="numeric"></div>
      <div class="truong"><label>Ngày sinh</label><input type="date" name="ngay_sinh" value="<?= e($v['ngay_sinh'] ?? '') ?>"></div>
      <div class="truong"><label>Ngày nghỉ việc <span class="chu-phu nho">(nếu đã nghỉ; để trống thì tự lấy ngày hôm nay)</span></label><input type="date" name="ngay_nghi_viec" value="<?= e($v['ngay_nghi_viec'] ?? '') ?>"></div>
      <div class="truong"><label>Ngân hàng</label><input type="text" name="ngan_hang" value="<?= e($v['ngan_hang'] ?? '') ?>" maxlength="100"></div>
      <div class="truong"><label>Số tài khoản</label><input type="text" name="so_tai_khoan" value="<?= e($v['so_tai_khoan'] ?? '') ?>" maxlength="40" inputmode="numeric"></div>
    </div>
    <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/nhan-vien')) ?>">Hủy</a></div>
  </form></div>
