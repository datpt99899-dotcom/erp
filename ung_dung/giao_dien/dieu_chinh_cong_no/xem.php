<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('dieu_chinh_cong_no.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/dieu-chinh-cong-no')) ?>">Điều chỉnh công nợ</a></div>
  <h1><?= e($p['so']) ?> <?= $p['kieu'] === 'tang' ? huy_hieu('Tăng nợ', 'vang') : huy_hieu('Giảm nợ', 'xanh') ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/dieu-chinh-cong-no/$id/sua")) ?>">Sửa</a><?php endif; ?>
  <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/dieu-chinh-cong-no/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ thay đổi công nợ của đối tác. Tiếp tục?') ?><?php endif; ?>
  <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/dieu-chinh-cong-no/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ hoàn lại công nợ. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
  <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/dieu-chinh-cong-no/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa phiếu ' . $p['so'] . '?') ?><?php endif; ?></div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Số tiền</span><div style="font-size:1.4rem;font-weight:600"><?= tien($p['so_tien']) ?></div></div>
    <div><span class="chu-phu nho">Ngày</span><div><?= e(ngay($p['ngay'])) ?></div></div>
    <div><span class="chu-phu nho">Đối tác</span><div><a href="<?= e(url(($p['nhom_cong_no'] === 'khach_hang' ? '/cong-no-khach-hang/' : '/cong-no-nha-cung-cap/') . $p['doi_tac_id'])) ?>"><?= e($p['ten_doi_tac']) ?></a></div></div>
    <div><span class="chu-phu nho">Nhóm công nợ</span><div><?= e($NHOM[$p['nhom_cong_no']]) ?></div></div>
    <div><span class="chu-phu nho">Kiểu</span><div><?= e($KIEU[$p['kieu']]) ?></div></div>
    <div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div>
  </div>
  <p><span class="chu-phu nho">Lý do:</span> <?= e($p['ly_do']) ?></p></div>
