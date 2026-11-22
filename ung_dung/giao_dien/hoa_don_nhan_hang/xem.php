<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('hoa_don_nhan_hang.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/hoa-don-nhan-hang')) ?>">Hóa đơn nhận hàng</a></div>
  <h1><?= e($p['so']) ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the">
  <div class="hang-nut">
    <a class="nut" target="_blank" rel="noopener" href="<?= e(url('/in/hoa-don-nhan-hang/' . (int) $p['id'] . '#in')) ?>">In</a>
    
    <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/hoa-don-nhan-hang/$id/sua")) ?>">Sửa</a><?php endif; ?>
    <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/hoa-don-nhan-hang/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ nhập kho, ghi nhận công nợ phải trả và cập nhật nhận hàng của đơn. Tiếp tục?') ?><?php endif; ?>
    <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/hoa-don-nhan-hang/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ trừ lại tồn kho và công nợ. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
    <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/hoa-don-nhan-hang/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa phiếu ' . $p['so'] . '?') ?><?php endif; ?>
  </div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Đơn đặt</span><div><a href="<?= e(url('/don-dat-ncc/' . $p['don_id'])) ?>"><?= e($p['so_don']) ?></a></div></div>
    <div><span class="chu-phu nho">Nhà cung cấp</span><div><?= e($p['ten_ncc']) ?></div></div>
    <div><span class="chu-phu nho">Số HĐ của NCC</span><div><?= e($p['so_hoa_don_ncc'] ?? '') ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Ngày nhận</span><div><?= e(ngay($p['ngay'])) ?></div></div><div><span class="chu-phu nho">Kho</span><div><?= e($p['ten_kho']) ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng nhận</th><th class="so">Đơn giá</th><th class="so">Thành tiền</th><th class="so">Thuế</th></tr></thead><tbody>
  <?php foreach ($dong as $l): ?><tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span><?= $l['loai_mat_hang'] === 'dich_vu' ? ' ' . huy_hieu('Dịch vụ', 'xam') : '' ?></td><td><?= e($l['ten_don_vi']) ?></td><td class="so"><?= so_luong($l['so_luong'], 3) ?></td><td class="so"><?= tien($l['don_gia'], false) ?></td><td class="so"><?= tien($l['thanh_tien'], false) ?></td><td class="so"><?= tien($l['tien_thue'], false) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <table class="bang tong-don"><tbody>
    <tr><td>Tiền hàng</td><td class="so"><?= tien($p['tong_tien_hang']) ?></td></tr><tr><td>Chiết khấu</td><td class="so"><?= tien($p['tong_chiet_khau']) ?></td></tr>
    <tr><td>Thuế GTGT</td><td class="so"><?= tien($p['tong_thue']) ?></td></tr><tr><td><strong>Công nợ phát sinh</strong></td><td class="so"><strong><?= tien($p['tong_thanh_toan']) ?></strong></td></tr>
  </tbody></table>
</div>
