<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/hoa-don-gtgt/' . (int) $p['id'])) ?>">Hóa đơn nháp #<?= (int) $p['id'] ?></a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/hoa-don-gtgt/' . (int) $p['id'] . '/sua')) ?>"><?= csrf_input() ?><input type="hidden" name="phien_ban" value="<?= (int) $p['phien_ban'] ?>">
    <div class="luoi luoi-2">
      <div class="truong"><label>Tên người mua <span class="bat-buoc">*</span></label><input type="text" name="ten_nguoi_mua" value="<?= e($v['ten_nguoi_mua'] ?? '') ?>" maxlength="255" required></div>
      <div class="truong"><label>Mã số thuế</label><input type="text" name="ma_so_thue" value="<?= e($v['ma_so_thue'] ?? '') ?>" maxlength="14"></div>
      <div class="truong"><label>Địa chỉ</label><input type="text" name="dia_chi" value="<?= e($v['dia_chi'] ?? '') ?>" maxlength="300"></div>
      <div class="truong"><label>Ký hiệu hóa đơn</label><input type="text" name="ky_hieu" value="<?= e($v['ky_hieu'] ?? '') ?>" maxlength="20" placeholder="Ví dụ 1C26TAA"></div>
      <div class="truong"><label>Ngày hóa đơn <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($v['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    </div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/hoa-don-gtgt/' . (int) $p['id'])) ?>">Hủy</a></div>
  </form></div>
