<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('hoa_don_gtgt.' . $h); $tt = $p['trang_thai'];
$mau = ['nhap' => 'xam', 'da_phat_hanh' => 'xanh', 'da_huy' => 'do']; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/hoa-don-gtgt')) ?>">Hóa đơn GTGT</a></div>
  <h1><?= e($p['so'] ?? 'Nháp #' . $id) ?> <?= huy_hieu(HoaDonGtgtMo::TRANG_THAI[$tt], $mau[$tt]) ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if ($tt === 'nhap' && $q('sua')): ?><a class="nut" href="<?= e(url("/hoa-don-gtgt/$id/sua")) ?>">Sửa thông tin</a><?php endif; ?>
  <?php if ($tt === 'nhap' && $q('ghi_so')): ?><?= nut_post("/hoa-don-gtgt/$id/phat-hanh", 'Phát hành', 'nut nut-chinh', 'Phát hành sẽ cấp số hóa đơn và khóa nội dung. Tiếp tục?') ?><?php endif; ?>
  <?php if ($tt === 'nhap' && $q('xoa')): ?><?= nut_post("/hoa-don-gtgt/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa hóa đơn nháp?') ?><?php endif; ?>
  <a class="nut nut-nho" target="_blank" rel="noopener" href="<?= e(url("/in/hoa-don-gtgt/$id#in")) ?>">In</a></div>
  <?php if ($tt === 'da_phat_hanh' && $q('ghi_so')): ?>
    <form method="post" action="<?= e(url("/hoa-don-gtgt/$id/huy")) ?>" class="hang-nut" style="margin:8px 0"><?= csrf_input() ?><input type="text" name="ly_do_huy" placeholder="Lý do hủy hóa đơn" maxlength="300" required style="min-width:280px"><button class="nut nut-nguy-hiem" type="submit">Hủy hóa đơn</button></form>
  <?php endif; ?>
  <?php if ($tt === 'da_huy'): ?><p class="chu-phu">Lý do hủy: <?= e($p['ly_do_huy']) ?></p><?php endif; ?>
  <div class="luoi luoi-3">
    <div><span class="chu-phu nho">Người mua</span><div><?= e($p['ten_nguoi_mua']) ?></div></div>
    <div><span class="chu-phu nho">Mã số thuế</span><div><?= e($p['ma_so_thue'] ?? '—') ?></div></div>
    <div><span class="chu-phu nho">Địa chỉ</span><div><?= e($p['dia_chi'] ?? '—') ?></div></div>
    <div><span class="chu-phu nho">Ngày · ký hiệu</span><div><?= e(ngay($p['ngay'])) ?> · <?= e($p['ky_hieu'] ?? '—') ?></div></div>
    <div><span class="chu-phu nho">Đơn hàng</span><div><a href="<?= e(url('/don-hang-khach/' . (int) $p['don_hang_id'])) ?>"><?= e($p['so_don']) ?></a></div></div>
    <div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mã</th><th>Hàng hóa, dịch vụ</th><th>ĐVT</th><th class="so">Số lượng</th><th class="so">Đơn giá</th><th class="so">CK %</th><th class="so">Thuế %</th><th class="so">Thành tiền</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><?= (int) $d['so_dong'] ?></td><td><?= e($d['ma_mat_hang']) ?></td><td><?= e($d['ten_hang']) ?></td><td><?= e($d['don_vi']) ?></td><td class="so"><?= so_luong($d['so_luong'], 3) ?></td><td class="so"><?= tien($d['don_gia'], false) ?></td>
    <td class="so"><?= e(rtrim(rtrim((string) $d['chiet_khau_phan_tram'], '0'), '.') ?: '0') ?></td><td class="so"><?= e(rtrim(rtrim((string) $d['thue_gtgt'], '0'), '.') ?: '0') ?></td><td class="so"><?= tien($d['thanh_tien'], false) ?></td></tr>
  <?php endforeach; ?></tbody>
  <tfoot><tr><td colspan="8" class="so">Cộng tiền hàng (sau chiết khấu)</td><td class="so"><?= tien((float) $p['tong_tien_hang'] - (float) $p['tong_chiet_khau'], false) ?></td></tr>
  <tr><td colspan="8" class="so">Thuế GTGT</td><td class="so"><?= tien($p['tong_thue'], false) ?></td></tr>
  <tr><td colspan="8" class="so"><strong>Tổng thanh toán</strong></td><td class="so"><strong><?= tien($p['tong_thanh_toan'], false) ?></strong></td></tr></tfoot></table></div></div>
