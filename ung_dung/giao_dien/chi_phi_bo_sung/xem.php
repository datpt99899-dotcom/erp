<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('chi_phi_bo_sung.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/chi-phi-bo-sung')) ?>">Chi phí bổ sung</a></div>
  <h1><?= e($p['so']) ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/chi-phi-bo-sung/$id/sua")) ?>">Sửa</a><?php endif; ?>
  <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/chi-phi-bo-sung/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ cộng chi phí vào giá vốn hàng đang tồn. Tiếp tục?') ?><?php endif; ?>
  <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/chi-phi-bo-sung/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ rút chi phí khỏi giá vốn. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
  <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/chi-phi-bo-sung/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa chi phí ' . $p['so'] . '?') ?><?php endif; ?>
  <a class="nut nut-nho" target="_blank" rel="noopener" href="<?= e(url("/in/chi-phi-bo-sung/$id#in")) ?>">In</a></div>
  <div class="luoi luoi-3">
    <div><span class="chu-phu nho">Chi phí</span><div><?= e($p['ten_chi_phi']) ?></div></div>
    <div><span class="chu-phu nho">Hóa đơn nhận hàng</span><div><a href="<?= e(url('/hoa-don-nhan-hang/' . (int) $p['hoa_don_id'])) ?>"><?= e($p['so_hoa_don']) ?></a></div></div>
    <div><span class="chu-phu nho">Ngày</span><div><?= e(ngay($p['ngay'])) ?></div></div>
    <div><span class="chu-phu nho">Số tiền</span><div style="font-size:1.3rem;font-weight:600"><?= tien($p['so_tien']) ?></div></div>
    <div><span class="chu-phu nho">Cách phân bổ</span><div><?= e(ChiPhiBoSungMo::CACH[$p['cach_phan_bo']]) ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <h3><?= $ghi ? 'Đã phân bổ' : 'Dự kiến phân bổ' ?></h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Mặt hàng</th><th class="so">Chi phí phân bổ</th><?php if ($ghi): ?><th class="so">Giá vốn đơn vị tăng</th><?php endif; ?></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><?= e($d['ma_mat_hang']) ?></td><td><?= e($d['ten_mat_hang']) ?></td><td class="so"><?= tien($d['so_tien'], false) ?></td><?php if ($ghi): ?><td class="so"><?= tien($d['tang_gia_von'], false) ?></td><?php endif; ?></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="4" class="rong-trong">Hóa đơn không có mặt hàng là hàng hóa.</td></tr><?php endif; ?></tbody></table></div></div>
