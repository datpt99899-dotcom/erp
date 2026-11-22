<div class="tieu-de-trang">
  <div><div class="duong-dan-con">Kho</div><h1>Mặt hàng</h1></div>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> mặt hàng</span>
  <?php if (XacThuc::co_quyen('mat_hang.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/mat-hang/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm mặt hàng</a><?php endif; ?>
</div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang"><table class="bang">
      <thead><tr><th>Mã</th><th>Tên</th><th>Loại</th><th>Nhóm</th><th>ĐVT</th><th>Giá bán</th><th>Giá mua</th><th>Thuế</th><th>Trạng thái</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($dong as $d): ?>
        <tr class="<?= (int) $d['dang_hoat_dong'] ? '' : 'da-ngung' ?>">
          <td><?= e($d['ma']) ?></td><td><strong><?= e($d['ten']) ?></strong><?php if ($d['ma_vach']): ?><div class="chu-phu nho"><?= e($d['ma_vach']) ?></div><?php endif; ?></td>
          <td><?= $d['loai'] === 'dich_vu' ? 'Dịch vụ' : 'Hàng hóa' ?></td><td><?= e($d['ten_nhom']) ?></td><td><?= e($d['ten_don_vi']) ?></td>
          <td class="so"><?= tien($d['gia_ban'], false) ?></td><td class="so"><?= tien($d['gia_mua'], false) ?></td>
          <td><?= $d['ty_le_thue'] !== null ? e(rtrim(rtrim((string) $d['ty_le_thue'], '0'), '.')) . '%' : '' ?></td>
          <td><?= cham_trang_thai((int) $d['dang_hoat_dong'] === 1, 'Hoạt động', 'Ngừng') ?></td>
          <td class="hanh-dong">
            <?php if (XacThuc::co_quyen('mat_hang.sua')): ?><a class="nut nut-nho" href="<?= e(url('/mat-hang/' . $d['id'] . '/sua')) ?>">Sửa</a>
              <?= nut_post('/mat-hang/' . $d['id'] . '/ngung', (int) $d['dang_hoat_dong'] ? 'Ngừng' : 'Kích hoạt', 'nut nut-nho') ?><?php endif; ?>
            <?php if (XacThuc::co_quyen('mat_hang.xoa')): ?><?= nut_post('/mat-hang/' . $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa "' . $d['ten'] . '"?') ?><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$dong): ?><tr><td colspan="10" class="rong-trong">Chưa có mặt hàng phù hợp.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc"><h3>Lọc</h3>
    <form method="get" action="<?= e(url('/mat-hang')) ?>" data-tu-gui>
      <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tên, mã, mã vạch"></div>
      <div class="truong"><label>Nhóm</label><select name="nhom"><option value="0">Tất cả</option><?php foreach ($nhom as $n): ?><option value="<?= (int) $n['id'] ?>" <?= (int) $f['nhom'] === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Loại</label><select name="loai"><option value="">Tất cả</option><option value="hang_hoa" <?= $f['loai'] === 'hang_hoa' ? 'selected' : '' ?>>Hàng hóa</option><option value="dich_vu" <?= $f['loai'] === 'dich_vu' ? 'selected' : '' ?>>Dịch vụ</option></select></div>
      <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="hoat_dong" <?= $f['tt'] === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option><option value="ngung" <?= $f['tt'] === 'ngung' ? 'selected' : '' ?>>Ngừng</option></select></div>
      <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/mat-hang')) ?>">Xóa lọc</a>
    </form></aside>
</div>
