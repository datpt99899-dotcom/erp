<div class="tieu-de-trang"><div><div class="duong-dan-con">Kế toán</div><h1>Hệ thống tài khoản</h1></div></div>
<div class="the"><div class="cuon-bang"><table class="bang"><thead><tr><th>Số hiệu</th><th>Tên tài khoản</th><th>Loại</th><th>Số dư bên</th><th class="so">Số dòng bút toán</th><th>Trạng thái</th><th></th></tr></thead><tbody>
<?php foreach ($dong as $d): ?><tr><td><strong><?= e($d['ma']) ?></strong></td><td><?= e($d['ten']) ?></td><td><?= e($loai[$d['loai']] ?? '') ?></td><td><?= $d['tinh_chat'] === 'no' ? 'Nợ' : 'Có' ?></td><td class="so"><?= (int) $d['so_dong'] ?></td>
  <td><?= (int) $d['dang_hoat_dong'] ? huy_hieu('Đang dùng', 'xanh') : huy_hieu('Ngừng', 'xam') ?><?= (int) $d['la_he_thong'] ? ' <span class="chu-phu nho">mặc định</span>' : '' ?></td>
  <td><?php if (XacThuc::co_quyen('ke_toan.sua')): ?><?= nut_post('/ke-toan/tai-khoan/' . (int) $d['id'] . '/doi', (int) $d['dang_hoat_dong'] ? 'Ngừng dùng' : 'Dùng lại', 'nut nut-nho') ?><?php endif; ?>
      <?php if (!(int) $d['la_he_thong'] && !(int) $d['so_dong'] && XacThuc::co_quyen('ke_toan.xoa')): ?><?= nut_post('/ke-toan/tai-khoan/' . (int) $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa tài khoản ' . $d['ma'] . '?') ?><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<?php if (XacThuc::co_quyen('ke_toan.tao')): ?><div class="the"><h3>Thêm tài khoản</h3>
  <form method="post" action="<?= e(url('/ke-toan/tai-khoan/tao-moi')) ?>"><?= csrf_input() ?><div class="luoi luoi-3">
    <div class="truong"><label>Số hiệu <span class="bat-buoc">*</span></label><input type="text" name="ma" maxlength="20" placeholder="1121" required></div>
    <div class="truong"><label>Tên tài khoản <span class="bat-buoc">*</span></label><input type="text" name="ten" maxlength="200" required></div>
    <div class="truong"><label>Loại <span class="bat-buoc">*</span></label><select name="loai" required><?php foreach ($loai as $k => $ten): ?><option value="<?= e($k) ?>"><?= e($ten) ?></option><?php endforeach; ?></select></div></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Thêm</button></div></form></div><?php endif; ?>
