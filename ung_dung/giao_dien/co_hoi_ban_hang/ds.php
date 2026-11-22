<?php $gd_mau = ['moi' => 'xam', 'lien_he' => 'vang', 'bao_gia' => 'vang', 'dam_phan' => 'vang', 'thang' => 'xanh', 'thua' => 'do']; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con">CRM</div><h1>Cơ hội bán hàng</h1></div>
  <?php if (XacThuc::co_quyen('crm.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/co-hoi-ban-hang?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> cơ hội</span>
  <?php if (XacThuc::co_quyen('crm.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/co-hoi-ban-hang/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm cơ hội</a><?php endif; ?></div>
<div class="luoi luoi-3" style="margin-bottom:12px">
  <?php foreach ($GD as $k => $ten): $x = $tong[$k] ?? ['so' => 0, 'gia_tri' => 0]; ?>
    <a class="the" style="padding:10px 14px;display:block" href="<?= e(url('/co-hoi-ban-hang?gd=' . $k)) ?>"><div class="chu-phu nho"><?= e($ten) ?> · <?= (int) $x['so'] ?></div><div style="font-size:1.15rem;font-weight:600"><?= tien($x['gia_tri']) ?></div></a>
  <?php endforeach; ?>
</div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Tên cơ hội</th><th>Khách hàng</th><th>Giai đoạn</th><th class="so">Giá trị dự kiến</th><th class="so">Xác suất</th><th>Dự kiến chốt</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr>
    <td><a href="<?= e(url('/co-hoi-ban-hang/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a></td><td><?= e($d['ten']) ?></td><td><?= e($d['ten_khach_hang']) ?></td>
    <td><?= huy_hieu($GD[$d['giai_doan']], $gd_mau[$d['giai_doan']]) ?></td><td class="so"><?= tien($d['gia_tri_du_kien'], false) ?></td><td class="so"><?= (int) $d['xac_suat'] ?>%</td><td><?= e(ngay($d['ngay_du_kien_chot'])) ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Chưa có cơ hội.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/co-hoi-ban-hang')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số, tên cơ hội, khách hàng"></div>
    <div class="truong"><label>Giai đoạn</label><select name="gd"><option value="">Tất cả</option><option value="dang_mo" <?= $f['gd'] === 'dang_mo' ? 'selected' : '' ?>>Đang theo dõi</option><?php foreach ($GD as $k => $ten): ?><option value="<?= e($k) ?>" <?= $f['gd'] === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/co-hoi-ban-hang')) ?>">Xóa lọc</a></form></aside></div>
