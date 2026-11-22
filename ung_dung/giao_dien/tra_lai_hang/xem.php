<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen($c['quyen'] . '.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; $u = $c['url']; $khach = $c['quyen'] === 'tra_lai_hang_khach'; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url($u)) ?>"><?= e($c['ten']) ?></a></div>
  <h1><?= e($p['so']) ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the">
  <div class="hang-nut">
    <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("$u/$id/sua")) ?>">Sửa</a><?php endif; ?>
    <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("$u/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ ' . $c['ghi_so_hd'] . '. Tiếp tục?') ?><?php endif; ?>
    <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("$u/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ hoàn lại tồn kho và công nợ. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
    <?php if (!$ghi && $q('xoa')): ?><?= nut_post("$u/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa phiếu ' . $p['so'] . '?') ?><?php endif; ?>
    <?php if ($ghi && XacThuc::co_quyen('phieu_thu_chi.tao')): ?><a class="nut" href="<?= e(url('/phieu-thu-chi/tao-moi?' . ($khach ? 'don_hang_id=' : 'don_dat_ncc_id=') . (int) $p['don_id'])) ?>"><?= e($c['hoan_tien']) ?></a><?php endif; ?>
  </div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho"><?= e(ucfirst($c['nhan_don'])) ?></span><div><a href="<?= e(url($c['don_url'] . '/' . $p['don_id'])) ?>"><?= e($p['so_don']) ?></a></div></div>
    <div><span class="chu-phu nho"><?= e($c['nhan_dt']) ?></span><div><?= e($p['ten_doi_tac']) ?></div></div>
    <div><span class="chu-phu nho">Ngày trả</span><div><?= e(ngay($p['ngay'])) ?></div></div><div><span class="chu-phu nho"><?= e($c['nhan_kho']) ?></span><div><?= e($p['ten_kho']) ?></div></div>
  </div>
  <?php if ($p['ly_do']): ?><p><span class="chu-phu nho">Lý do:</span> <?= e($p['ly_do']) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng trả</th><th class="so">Đơn giá</th><th class="so">Thành tiền</th><th class="so">Thuế</th></tr></thead><tbody>
  <?php foreach ($dong as $l): ?><tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span></td><td><?= e($l['ten_don_vi']) ?></td><td class="so"><?= so_luong($l['so_luong'], 3) ?></td><td class="so"><?= tien($l['don_gia'], false) ?></td><td class="so"><?= tien($l['thanh_tien'], false) ?></td><td class="so"><?= tien($l['tien_thue'], false) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <table class="bang tong-don"><tbody>
    <tr><td>Tiền hàng</td><td class="so"><?= tien($p['tong_tien_hang']) ?></td></tr><tr><td>Chiết khấu</td><td class="so"><?= tien($p['tong_chiet_khau']) ?></td></tr>
    <tr><td>Thuế GTGT</td><td class="so"><?= tien($p['tong_thue']) ?></td></tr><tr><td><strong>Giảm công nợ <?= $khach ? 'phải thu' : 'phải trả' ?></strong></td><td class="so"><strong><?= tien($p['tong_thanh_toan']) ?></strong></td></tr>
  </tbody></table>
</div>
