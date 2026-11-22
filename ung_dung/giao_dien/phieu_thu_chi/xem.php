<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('phieu_thu_chi.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/phieu-thu-chi')) ?>">Phiếu thu, phiếu chi</a></div>
  <h1><?= e($p['so']) ?> <?= $p['loai'] === 'thu' ? huy_hieu('Thu', 'xanh') : huy_hieu('Chi', 'vang') ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
    <a class="nut" target="_blank" rel="noopener" href="<?= e(url('/in/phieu-thu-chi/' . (int) $p['id'] . '#in')) ?>">In</a>
    
  <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/phieu-thu-chi/$id/sua")) ?>">Sửa</a><?php endif; ?>
  <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/phieu-thu-chi/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ cập nhật quỹ và công nợ. Tiếp tục?') ?><?php endif; ?>
  <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/phieu-thu-chi/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ hoàn lại quỹ và công nợ. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
  <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/phieu-thu-chi/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa phiếu ' . $p['so'] . '?') ?><?php endif; ?></div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Số tiền</span><div style="font-size:1.4rem;font-weight:600"><?= tien($p['so_tien']) ?></div></div>
    <?php if (!empty($p['tien_te_id'])): ?><div><span class="chu-phu nho">Ngoại tệ</span><div><?= e(rtrim(rtrim(number_format((float) $p['so_tien_ngoai_te'], 4, ',', '.'), '0'), ',')) ?> <?= e($p['ma_tien_te'] ?? '') ?> · tỷ giá <?= e(number_format((float) $p['ty_gia'], 2, ',', '.')) ?></div></div>
    <?php $cl = round((float) $p['so_tien'] - (float) $p['so_tien_cong_no'], 2); if (abs($cl) > 0.004): $lai = ($p['loai'] === 'thu') === ($cl > 0); ?><div><span class="chu-phu nho">Chênh lệch tỷ giá (so với tỷ giá đơn)</span><div><?= $lai ? huy_hieu('Lãi', 'xanh') : huy_hieu('Lỗ', 'do') ?> <?= tien(abs($cl)) ?> <span class="chu-phu nho">· công nợ ghi giảm <?= tien($p['so_tien_cong_no']) ?></span></div></div><?php endif; ?><?php endif; ?>
    <div><span class="chu-phu nho">Ngày</span><div><?= e(ngay($p['ngay'])) ?></div></div>
    <div><span class="chu-phu nho">Quỹ</span><div><?= e($p['ten_quy']) ?></div></div><div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div>
    <div><span class="chu-phu nho">Đối tác</span><div><?= e($p['ten_doi_tac']) ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Đơn hàng</span><div><?php if ($p['don_hang_id']): ?><a href="<?= e(url('/don-hang-khach/' . $p['don_hang_id'])) ?>"><?= e($p['so_don']) ?></a><?php elseif ($p['don_dat_ncc_id']): ?><a href="<?= e(url('/don-dat-ncc/' . $p['don_dat_ncc_id'])) ?>"><?= e($p['so_don']) ?></a><?php else: ?>—<?php endif; ?></div></div>
    <div><span class="chu-phu nho">Lý do</span><div><?= e($p['ten_ly_do']) ?: '—' ?></div></div>
  </div>
  <?php if ($p['dien_giai']): ?><p><span class="chu-phu nho">Diễn giải:</span> <?= e($p['dien_giai']) ?></p><?php endif; ?></div>
