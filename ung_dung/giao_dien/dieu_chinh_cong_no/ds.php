<div class="tieu-de-trang"><div><div class="duong-dan-con">Công nợ</div><h1>Điều chỉnh công nợ</h1></div>
  <?php if (XacThuc::co_quyen('dieu_chinh_cong_no.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/dieu-chinh-cong-no?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> phiếu</span>
  <?php if (XacThuc::co_quyen('dieu_chinh_cong_no.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/dieu-chinh-cong-no/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm phiếu</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Đối tác</th><th>Nhóm</th><th>Kiểu</th><th class="so">Số tiền</th><th>Lý do</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr>
    <td><a href="<?= e(url('/dieu-chinh-cong-no/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ten_doi_tac']) ?></td>
    <td><?= e($NHOM[$d['nhom_cong_no']]) ?></td><td><?= $d['kieu'] === 'tang' ? huy_hieu('Tăng nợ', 'vang') : huy_hieu('Giảm nợ', 'xanh') ?></td>
    <td class="so"><?= tien($d['so_tien'], false) ?></td><td><?= e($d['ly_do']) ?></td><td><?= (int) $d['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="8" class="rong-trong">Chưa có phiếu.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/dieu-chinh-cong-no')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số phiếu, đối tác, lý do"></div>
    <div class="truong"><label>Nhóm công nợ</label><select name="nhom"><option value="">Tất cả</option><?php foreach ($NHOM as $k => $t): ?><option value="<?= e($k) ?>" <?= $f['nhom'] === $k ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="nhap" <?= $f['tt'] === 'nhap' ? 'selected' : '' ?>>Nháp</option><option value="da_ghi" <?= $f['tt'] === 'da_ghi' ? 'selected' : '' ?>>Đã ghi sổ</option></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/dieu-chinh-cong-no')) ?>">Xóa lọc</a></form></aside></div>
