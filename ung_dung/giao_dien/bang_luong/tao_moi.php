<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/bang-luong')) ?>">Bảng lương</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/bang-luong/tao-moi')) ?>"><?= csrf_input() ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Tháng <span class="bat-buoc">*</span></label><input type="number" name="thang" min="1" max="12" value="<?= (int) ($v['thang'] ?? date('n')) ?>" required></div>
      <div class="truong"><label>Năm <span class="bat-buoc">*</span></label><input type="number" name="nam" min="2000" max="2100" value="<?= (int) ($v['nam'] ?? date('Y')) ?>" required></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    </div>
    <p class="chu-phu nho">Bảng lương lấy toàn bộ nhân viên đang làm của chi nhánh, với lương và thông số hiện tại. Sau đó nhập ngày công, thưởng, khấu trừ.</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Tạo bảng lương</button><a class="nut" href="<?= e(url('/bang-luong')) ?>">Hủy</a></div>
  </form></div>
