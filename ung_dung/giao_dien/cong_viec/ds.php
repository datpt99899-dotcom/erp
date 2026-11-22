<?php $mau_tt = ['moi' => 'xam', 'dang_lam' => 'vang', 'xong' => 'xanh', 'huy' => 'xam']; $goc = $toi ? '/cong-viec-cua-toi' : '/cong-viec'; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con">Công việc</div><h1><?= e($tieu_de) ?></h1></div>
  <?php if (XacThuc::co_quyen('cong_viec.xuat')): ?><a class="nut nut-nho" download href="<?= e(url($goc . '?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> việc</span>
  <?php if (XacThuc::co_quyen('cong_viec.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/cong-viec/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm công việc</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Tiêu đề</th><th>Người nhận</th><th>Hạn</th><th>Ưu tiên</th><th>Trạng thái</th><th>Liên quan</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): $mo_ = in_array($d['trang_thai'], ['moi', 'dang_lam'], true); $qh = $mo_ && $d['han'] && $d['han'] < date('Y-m-d'); ?><tr>
    <td><a href="<?= e(url('/cong-viec/' . $d['id'])) ?>"><strong><?= e($d['tieu_de']) ?></strong></a></td><td><?= e($d['ten_nguoi_nhan']) ?></td>
    <td><?= e(ngay($d['han'])) ?></td><td><?= huy_hieu($UT[$d['uu_tien']], $d['uu_tien'] === 'cao' ? 'do' : 'xam') ?></td>
    <td><?= $qh ? huy_hieu('Quá hạn', 'do') : huy_hieu($TT[$d['trang_thai']], $mau_tt[$d['trang_thai']]) ?></td>
    <td><?= e($d['ten_khach_hang'] ?: '') ?><?php if ($d['co_hoi_id']): ?> <a href="<?= e(url('/co-hoi-ban-hang/' . $d['co_hoi_id'])) ?>"><?= e($d['so_co_hoi']) ?></a><?php endif; ?></td>
    <td><?php if ($mo_ && XacThuc::co_quyen('cong_viec.sua')): ?><?= nut_post('/cong-viec/' . (int) $d['id'] . '/trang-thai', 'Xong', 'nut nut-nho', null, ['trang_thai' => 'xong', 've' => $toi ? 'ds' : '']) ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="7" class="rong-trong">Không có công việc.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url($goc)) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tiêu đề, mô tả"></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><option value="dang_mo" <?= $f['tt'] === 'dang_mo' ? 'selected' : '' ?>>Đang mở</option><option value="qua_han" <?= $f['tt'] === 'qua_han' ? 'selected' : '' ?>>Quá hạn</option><?php foreach ($TT as $k => $ten): ?><option value="<?= e($k) ?>" <?= $f['tt'] === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Ưu tiên</label><select name="uu_tien"><option value="">Tất cả</option><?php foreach ($UT as $k => $ten): ?><option value="<?= e($k) ?>" <?= $f['uu_tien'] === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
    <?php if (!$toi): ?><div class="truong"><label>Người nhận</label><select name="nguoi_nhan"><option value="0">Tất cả</option><?php foreach ($nguoi as $n): ?><option value="<?= (int) $n['id'] ?>" <?= (int) $f['nguoi_nhan'] === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['ho_ten']) ?></option><?php endforeach; ?></select></div><?php endif; ?>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url($goc)) ?>">Xóa lọc</a></form></aside></div>
