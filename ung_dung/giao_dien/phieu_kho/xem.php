<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('phieu_kho.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/phieu-kho')) ?>">Phiếu nhập, xuất kho</a></div>
  <h1><?= e($p['so']) ?> <?= $p['loai'] === 'nhap' ? huy_hieu('Nhập', 'xanh_nhat') : huy_hieu('Xuất', 'vang') ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
    <a class="nut" target="_blank" rel="noopener" href="<?= e(url('/in/phieu-kho/' . (int) $p['id'] . '#in')) ?>">In</a>
    
  <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/phieu-kho/$id/sua")) ?>">Sửa</a><?php endif; ?>
  <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/phieu-kho/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ cập nhật tồn kho. Tiếp tục?') ?><?php endif; ?>
  <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/phieu-kho/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ hoàn lại tồn kho. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
  <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/phieu-kho/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa phiếu ' . $p['so'] . '?') ?><?php endif; ?></div>
  <div class="luoi luoi-2"><div><span class="chu-phu nho">Ngày</span><div><?= e(ngay($p['ngay'])) ?></div></div><div><span class="chu-phu nho">Kho</span><div><?= e($p['ten_kho']) ?></div></div>
    <div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div><div><span class="chu-phu nho">Lý do</span><div><?= e($p['ly_do']) ?></div></div></div>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th></tr></thead><tbody>
  <?php foreach ($dong as $l): ?><tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span></td><td><?= e($l['ten_don_vi']) ?></td><td class="so"><?= so_luong($l['so_luong'], 3) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
