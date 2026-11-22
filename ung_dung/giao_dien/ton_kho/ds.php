<div class="tieu-de-trang"><div><div class="duong-dan-con">Kho bãi</div><h1>Tồn kho</h1></div><span class="chu-phu nho"><?= count($dong) ?> mặt hàng</span> <?php if (XacThuc::co_quyen('phieu_kho.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/ton-kho?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Tồn</th><th>Theo kho</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): $thap = (float) $d['ton_toi_thieu'] > 0 && (float) $d['ton'] < (float) $d['ton_toi_thieu']; ?>
    <tr><td><?= e($d['ma']) ?></td><td><strong><?= e($d['ten']) ?></strong></td><td><?= e($d['ten_don_vi']) ?></td>
      <td class="so"><strong><?= so_luong($d['ton'], 3) ?></strong><?= $thap ? ' ' . huy_hieu('Dưới mức tối thiểu', 'do') : '' ?></td>
      <td class="chu-phu nho"><?php foreach ($theo_kho[(int) $d['id']] ?? [] as $r) echo e($r['ten_kho'] . ': ' . so_luong($r['so_luong'], 3)) . '; '; ?></td>
      <td><a class="nut nut-nho" href="<?= e(url('/ton-kho/' . $d['id'] . '/the-kho')) ?>">Thẻ kho</a></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="6" class="rong-trong">Chưa có hàng hóa.</td></tr><?php endif; ?></tbody></table></div></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/ton-kho')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tên, mã, mã vạch"></div>
    <div class="truong"><label>Kho</label><select name="kho"><option value="0">Tất cả kho</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) $f['kho'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
    <div class="truong co"><input type="checkbox" id="ch" name="con_hang" value="1" <?= $f['con_hang'] ? 'checked' : '' ?>><label for="ch">Chỉ hàng còn tồn</label></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/ton-kho')) ?>">Xóa lọc</a></form></aside></div>
