<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('phieu_xuat_kho.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/phieu-xuat-kho')) ?>">Phiếu xuất kho bán hàng</a></div>
  <h1><?= e($p['so']) ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the">
  <div class="hang-nut">
    <a class="nut" target="_blank" rel="noopener" href="<?= e(url('/in/phieu-xuat-kho/' . (int) $p['id'] . '#in')) ?>">In</a>
    
    <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/phieu-xuat-kho/$id/sua")) ?>">Sửa</a><?php endif; ?>
    <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/phieu-xuat-kho/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ trừ tồn kho và cập nhật giao hàng của đơn. Tiếp tục?') ?><?php endif; ?>
    <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/phieu-xuat-kho/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ hoàn lại tồn kho. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
    <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/phieu-xuat-kho/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa phiếu ' . $p['so'] . '?') ?><?php endif; ?>
  </div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Đơn hàng</span><div><a href="<?= e(url('/don-hang-khach/' . $p['don_hang_id'])) ?>"><?= e($p['so_don']) ?></a></div></div>
    <div><span class="chu-phu nho">Khách hàng</span><div><?= e($p['ten_khach']) ?></div></div>
    <div><span class="chu-phu nho">Ngày xuất</span><div><?= e(ngay($p['ngay'])) ?></div></div><div><span class="chu-phu nho">Kho</span><div><?= e($p['ten_kho']) ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng xuất</th></tr></thead><tbody>
  <?php foreach ($dong as $l): ?><tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span><?= $l['loai_mat_hang'] === 'dich_vu' ? ' ' . huy_hieu('Dịch vụ', 'xam') : '' ?></td><td><?= e($l['ten_don_vi']) ?></td><td class="so"><?= so_luong($l['so_luong'], 3) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</div>
