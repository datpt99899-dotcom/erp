<div class="tieu-de-trang"><div><div class="duong-dan-con">Tiền lương</div><h1>Chấm công</h1></div>
  <a class="nut nut-nho" href="<?= e(url('/bao-cao/tong-hop-cham-cong')) ?>">Tổng hợp công tháng</a></div>
<div class="the"><form method="get" action="<?= e(url('/cham-cong')) ?>" data-tu-gui><div class="luoi luoi-3">
  <div class="truong"><label>Ngày</label><input type="date" name="ngay" value="<?= e($ngay) ?>" max="<?= e(date('Y-m-d')) ?>"></div>
  <div class="truong"><label>Chi nhánh</label><select name="chi_nhanh_id"><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $cn === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div></div></form></div>
<div class="the"><form method="post" action="<?= e(url('/cham-cong/luu')) ?>"><?= csrf_input() ?><input type="hidden" name="ngay" value="<?= e($ngay) ?>"><input type="hidden" name="chi_nhanh_id" value="<?= (int) $cn ?>">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Nhân viên</th><th>Trạng thái</th><th class="so" style="width:110px">Giờ tăng ca</th><th>Ghi chú</th></tr></thead><tbody>
  <?php foreach ($nv as $n): $k = (int) $n['id']; ?><tr><td><?= e($n['ma']) ?></td><td><?= e($n['ho_ten']) ?></td>
    <td><select name="nv[<?= $k ?>][trang_thai]"><option value="">— Chưa chấm —</option><?php foreach ($tt as $m => [$ten]): ?><option value="<?= e($m) ?>" <?= $n['trang_thai'] === $m ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></td>
    <td><input type="text" class="so" name="nv[<?= $k ?>][gio_tang_ca]" value="<?= e(rtrim(rtrim((string) ($n['gio_tang_ca'] ?? '0'), '0'), '.') ?: '0') ?>" inputmode="decimal"></td>
    <td><input type="text" name="nv[<?= $k ?>][ghi_chu]" value="<?= e((string) $n['ghi_chu']) ?>" maxlength="200"></td></tr>
  <?php endforeach; if (!$nv): ?><tr><td colspan="5" class="rong-trong">Chi nhánh này chưa có nhân viên đang làm.</td></tr><?php endif; ?></tbody></table></div>
  <?php if ($nv && XacThuc::co_quyen('tien_luong.sua')): ?><div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu chấm công</button></div><?php endif; ?></form>
  <p class="chu-phu nho">Đi làm = 1 công, nửa ngày = 0,5, nghỉ phép và nghỉ lễ được tính 1 công, nghỉ không lương và vắng = 0. Tăng ca tính 150% lương giờ khi tạo bảng lương. Chọn "Chưa chấm" để xóa dòng chấm công của ngày.</p></div>
