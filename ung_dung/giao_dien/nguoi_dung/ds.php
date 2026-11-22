<div class="tieu-de-trang">
  <div><div class="duong-dan-con">Công ty</div><h1>Người dùng</h1></div>
  <span class="chu-phu nho"><?= (int) $so_hien_tai ?><?= $gioi_han ? ' / ' . (int) $gioi_han : '' ?> tài khoản</span>
  <?php if (XacThuc::co_quyen('nguoi_dung.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/nguoi-dung/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm người dùng</a><?php endif; ?>
</div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang"><table class="bang">
      <thead><tr><th>Họ tên</th><th>Tên đăng nhập</th><th>Vai trò</th><th>Email</th><th>Đăng nhập gần nhất</th><th>Trạng thái</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($dong as $d): $la_toi = (int) $d['id'] === (int) XacThuc::nguoi_dung()['id']; ?>
        <tr class="<?= (int) $d['dang_hoat_dong'] ? '' : 'da-ngung' ?>">
          <td><strong><?= e($d['ho_ten']) ?></strong><?= (int) $d['la_nguoi_tao_cong_ty'] ? ' ' . huy_hieu('Quản trị đầu tiên', 'xanh') : '' ?><?= $la_toi ? ' ' . huy_hieu('Bạn', 'xam') : '' ?></td>
          <td><?= e($d['ten_dang_nhap']) ?></td>
          <td><?= e($d['ten_vai_tro']) ?></td>
          <td><?= e($d['email']) ?></td>
          <td><?= e(ngay_gio($d['lan_dang_nhap_cuoi'])) ?: '<span class="chu-phu">Chưa đăng nhập</span>' ?></td>
          <td><?= cham_trang_thai((int) $d['dang_hoat_dong'] === 1, 'Hoạt động', 'Đã khóa') ?><?= (int) $d['phai_doi_mat_khau'] ? ' ' . huy_hieu('Chờ đổi mật khẩu', 'vang') : '' ?></td>
          <td class="hanh-dong">
            <?php if (XacThuc::co_quyen('nguoi_dung.sua')): ?>
              <a class="nut nut-nho" href="<?= e(url('/nguoi-dung/' . $d['id'] . '/sua')) ?>">Sửa</a>
              <?= nut_post('/nguoi-dung/' . $d['id'] . '/dat-lai-mat-khau', 'Đặt lại mật khẩu', 'nut nut-nho', 'Tạo mật khẩu tạm mới cho "' . $d['ten_dang_nhap'] . '"? Mật khẩu cũ sẽ không dùng được nữa.') ?>
              <?php if (!(int) $d['la_nguoi_tao_cong_ty'] && !$la_toi): ?>
                <?= nut_post('/nguoi-dung/' . $d['id'] . '/khoa', (int) $d['dang_hoat_dong'] ? 'Khóa' : 'Mở khóa', 'nut nut-nho', (int) $d['dang_hoat_dong'] ? 'Khóa tài khoản "' . $d['ten_dang_nhap'] . '"? Họ sẽ không đăng nhập được.' : null) ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php if (XacThuc::co_quyen('nguoi_dung.xoa') && !(int) $d['la_nguoi_tao_cong_ty'] && !$la_toi): ?>
              <?= nut_post('/nguoi-dung/' . $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa tài khoản "' . $d['ten_dang_nhap'] . '"? Nhật ký thao tác của họ vẫn được giữ.') ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$dong): ?><tr><td colspan="7" class="rong-trong">Không có người dùng phù hợp.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc">
    <h3>Lọc</h3>
    <form method="get" action="<?= e(url('/nguoi-dung')) ?>" data-tu-gui>
      <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($q) ?>" placeholder="Tên, tài khoản, email"></div>
      <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="hoat_dong" <?= $tt === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option><option value="khoa" <?= $tt === 'khoa' ? 'selected' : '' ?>>Đã khóa</option></select></div>
      <div class="truong"><label>Vai trò</label><select name="vai_tro"><option value="0">Tất cả</option><?php foreach ($vai_tro as $vt): ?><option value="<?= (int) $vt['id'] ?>" <?= (int) $vt['id'] === (int) $vt_loc ? 'selected' : '' ?>><?= e($vt['ten']) ?></option><?php endforeach; ?></select></div>
      <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/nguoi-dung')) ?>">Xóa lọc</a>
    </form>
  </aside>
</div>
