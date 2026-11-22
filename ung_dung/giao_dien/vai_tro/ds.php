<div class="tieu-de-trang">
  <div><div class="duong-dan-con">Công ty</div><h1>Vai trò và quyền</h1></div>
  <?php if (XacThuc::co_quyen('vai_tro.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/vai-tro/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm vai trò</a><?php endif; ?>
</div>
<div class="cuon-bang"><table class="bang">
  <thead><tr><th>Vai trò</th><th>Mô tả</th><th>Phạm vi dữ liệu</th><th class="so">Người dùng</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($dong as $d): ?>
    <tr>
      <td><strong><?= e($d['ten']) ?></strong><?= (int) $d['la_quan_tri'] ? ' ' . huy_hieu('Đủ mọi quyền', 'xanh') : '' ?></td>
      <td class="chu-phu"><?= e($d['mo_ta']) ?></td>
      <td><?= e(['cua_minh' => 'Chỉ dữ liệu của mình', 'chi_nhanh' => 'Theo chi nhánh', 'tat_ca' => 'Toàn công ty'][$d['pham_vi_du_lieu']]) ?></td>
      <td class="so"><?= (int) $d['so_nguoi'] ?></td>
      <td class="hanh-dong">
        <a class="nut nut-nho" href="<?= e(url('/vai-tro/' . $d['id'] . '/sua')) ?>"><?= (int) $d['la_quan_tri'] ? 'Xem' : 'Sửa quyền' ?></a>
        <?php if (!(int) $d['la_quan_tri'] && XacThuc::co_quyen('vai_tro.xoa')): ?>
          <?= nut_post('/vai-tro/' . $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa vai trò "' . $d['ten'] . '"?') ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
