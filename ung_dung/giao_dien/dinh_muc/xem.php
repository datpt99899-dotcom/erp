<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('san_xuat.' . $h); ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/dinh-muc')) ?>">Định mức</a></div>
  <h1><?= e($p['ma']) ?> · <?= e($p['ten']) ?> <?= (int) $p['dang_hoat_dong'] ? huy_hieu('Đang dùng', 'xanh') : huy_hieu('Ngừng', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if ($q('tao') && (int) $p['dang_hoat_dong']): ?><a class="nut nut-chinh" href="<?= e(url('/lenh-san-xuat/tao-moi?dinh_muc_id=' . $id)) ?>">Tạo lệnh sản xuất</a><?php endif; ?>
  <?php if ($q('sua')): ?><a class="nut" href="<?= e(url("/dinh-muc/$id/sua")) ?>">Sửa</a><?php endif; ?>
  <?php if ($q('xoa')): ?><?= nut_post("/dinh-muc/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa định mức ' . $p['ma'] . '?') ?><?php endif; ?></div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Thành phẩm</span><div><strong><?= e($p['ten_thanh_pham']) ?></strong> <span class="chu-phu nho"><?= e($p['ma_thanh_pham']) ?></span></div></div>
    <div><span class="chu-phu nho">Số lượng mỗi mẻ</span><div><?= so_luong($p['so_luong_ra'], 3) ?> <?= e($p['ten_don_vi']) ?></div></div>
    <div><span class="chu-phu nho">Chi phí khác mỗi mẻ</span><div><?= tien($p['chi_phi_khac']) ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <h3>Nguyên vật liệu cho một mẻ</h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th></tr></thead><tbody>
  <?php foreach ($dong as $l): ?><tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span></td><td><?= e($l['ten_don_vi']) ?></td><td class="so"><?= so_luong($l['so_luong'], 3) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
