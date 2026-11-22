<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('san_xuat.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/lenh-san-xuat')) ?>">Lệnh sản xuất</a></div>
  <h1><?= e($p['so']) ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/lenh-san-xuat/$id/sua")) ?>">Sửa</a><?php endif; ?>
  <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/lenh-san-xuat/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ xuất nguyên vật liệu và nhập thành phẩm. Tiếp tục?') ?><?php endif; ?>
  <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/lenh-san-xuat/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ sẽ hoàn lại tồn kho nguyên vật liệu và thành phẩm. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
  <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/lenh-san-xuat/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa lệnh ' . $p['so'] . '?') ?><?php endif; ?></div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Ngày</span><div><?= e(ngay($p['ngay'])) ?></div></div><div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div>
    <div><span class="chu-phu nho">Định mức</span><div><a href="<?= e(url('/dinh-muc/' . (int) $p['dinh_muc_id'])) ?>"><?= e($p['ma_dinh_muc']) ?> · <?= e($p['ten_dinh_muc']) ?></a></div></div>
    <div><span class="chu-phu nho">Số mẻ</span><div><?= so_luong($p['so_me'], 3) ?></div></div>
    <div><span class="chu-phu nho">Thành phẩm</span><div><strong><?= e($p['ten_thanh_pham']) ?></strong> × <?= so_luong($p['so_luong_tp'], 3) ?> → <?= e($p['ten_kho_tp']) ?></div></div>
    <div><span class="chu-phu nho">Kho nguyên vật liệu</span><div><?= e($p['ten_kho_nvl']) ?></div></div>
    <div><span class="chu-phu nho">Chi phí khác</span><div><?= tien($p['chi_phi_khac']) ?></div></div>
    <div><span class="chu-phu nho">Giá thành đơn vị</span><div style="font-size:1.3rem;font-weight:600"><?= $p['gia_thanh_don_vi'] !== null ? tien($p['gia_thanh_don_vi']) : '— (tính khi ghi sổ)' ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <h3>Nguyên vật liệu xuất</h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th></tr></thead><tbody>
  <?php foreach ($dong as $l): ?><tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span></td><td><?= e($l['ten_don_vi']) ?></td><td class="so"><?= so_luong($l['so_luong'], 3) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
