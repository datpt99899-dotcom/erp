<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/hoa-don-gtgt')) ?>">Hóa đơn GTGT</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url('/hoa-don-gtgt/tao-moi')) ?>"><?= csrf_input() ?>
    <div class="truong"><label>Đơn hàng của khách <span class="bat-buoc">*</span></label><select name="don_hang_id" required><option value="">— Chọn đơn hàng —</option>
      <?php foreach ($don as $d): ?><option value="<?= (int) $d['id'] ?>" <?= (int) $chon === (int) $d['id'] ? 'selected' : '' ?>><?= e($d['so']) ?> · <?= e(ngay($d['ngay'])) ?> · <?= e($d['ten_khach']) ?> · <?= tien($d['tong_thanh_toan'], false) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Ngày hóa đơn <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e(date('Y-m-d')) ?>" required></div>
    <p class="chu-phu nho">Chỉ hiện đơn đã xác nhận và chưa có hóa đơn còn hiệu lực. Hóa đơn lấy các dòng và thuế của đơn, đã trừ hàng khách trả lại (phiếu trả đã ghi sổ) tại thời điểm lập.</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lập hóa đơn nháp</button><a class="nut" href="<?= e(url('/hoa-don-gtgt')) ?>">Hủy</a></div>
  </form></div>
