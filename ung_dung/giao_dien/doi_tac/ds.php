<?php $qr = fn(string $h) => XacThuc::co_quyen($loai . '.' . $h); $xoa_ds = !empty($f['da_xoa']); ?>
<div class="tieu-de-trang">
  <div><div class="duong-dan-con"><?= $loai === 'khach_hang' ? 'Bán hàng' : 'Mua hàng' ?></div><h1><?= e(ucfirst($ten_loai)) ?></h1></div>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> bản ghi</span>
  <?php if ($qr('tao')): ?><a class="nut nut-chinh" href="<?= e(url($goc . '/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm <?= e($ten_loai) ?></a><?php endif; ?>
</div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang"><table class="bang">
      <thead><tr><th>Mã</th><th>Tên</th><th>Mã số thuế</th><th>Nhóm</th><th>Điện thoại</th><th>Phụ trách</th><th>Trạng thái</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($dong as $d): ?>
        <tr class="<?= (int) $d['dang_hoat_dong'] ? '' : 'da-ngung' ?>">
          <td><?= e($d['ma']) ?></td>
          <td><strong><?= e($d['ten']) ?></strong><?php if ($d['ten_lien_he']): ?><div class="chu-phu nho"><?= e($d['ten_lien_he']) ?></div><?php endif; ?></td>
          <td><?= e($d['ma_so_thue']) ?></td>
          <td><?= e($d['ten_nhom']) ?></td>
          <td><?= e($d['dien_thoai']) ?></td>
          <td><?= e($d['ten_phu_trach']) ?></td>
          <td><?= cham_trang_thai((int) $d['dang_hoat_dong'] === 1, 'Hoạt động', 'Ngừng') ?></td>
          <td class="hanh-dong">
            <?php if ($qr('sua') && !$xoa_ds): ?>
              <a class="nut nut-nho" href="<?= e(url($goc . '/' . $d['id'] . '/sua')) ?>">Sửa</a>
              <?= nut_post($goc . '/' . $d['id'] . '/ngung', (int) $d['dang_hoat_dong'] ? 'Ngừng' : 'Kích hoạt', 'nut nut-nho') ?>
            <?php endif; ?>
            <?php if ($qr('xoa') && !$xoa_ds): ?>
              <?= nut_post($goc . '/' . $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa "' . $d['ten'] . '"?') ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$dong): ?><tr><td colspan="8" class="rong-trong">Chưa có <?= e($ten_loai) ?> phù hợp.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc">
    <h3>Lọc</h3>
    <form method="get" action="<?= e(url($goc)) ?>" data-tu-gui>
      <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tên, mã, MST, điện thoại"></div>
      <?php foreach ([['nhom', 'Nhóm', 'nhom'], ['phan_khuc', 'Phân khúc', 'phan_khuc'], ['nguon', 'Nguồn', 'nguon']] as [$k, $nh, $dk]): ?>
        <div class="truong"><label><?= e($nh) ?></label><select name="<?= e($k) ?>"><option value="0">Tất cả</option>
          <?php foreach ($ds_loc[$dk] as $o): ?><option value="<?= (int) $o['id'] ?>" <?= (int) $f[$k] === (int) $o['id'] ? 'selected' : '' ?>><?= e($o['ten']) ?></option><?php endforeach; ?></select></div>
      <?php endforeach; ?>
      <div class="truong"><label>Phụ trách</label><select name="phu_trach"><option value="0">Tất cả</option>
        <?php foreach ($ds_loc['nguoi'] as $o): ?><option value="<?= (int) $o['id'] ?>" <?= (int) $f['phu_trach'] === (int) $o['id'] ? 'selected' : '' ?>><?= e($o['ho_ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="hoat_dong" <?= $f['tt'] === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option><option value="ngung" <?= $f['tt'] === 'ngung' ? 'selected' : '' ?>>Ngừng</option></select></div>
      <div class="truong"><span class="nhan-truong">Nhãn</span><div class="chon-nhieu">
        <?php foreach ($ds_loc['nhan'] as $o): ?><label><input type="checkbox" name="nhan[]" value="<?= (int) $o['id'] ?>" <?= in_array((int) $o['id'], array_map('intval', (array) $f['nhan']), true) ? 'checked' : '' ?>> <?= e($o['ten']) ?></label><?php endforeach; ?></div></div>
      <div class="truong"><label>Tạo từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div>
      <div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
      <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url($goc)) ?>">Xóa lọc</a>
    </form>
  </aside>
</div>
