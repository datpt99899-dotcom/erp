<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('crm.' . $h); $mau = ['moi' => 'xam', 'lien_he' => 'vang', 'bao_gia' => 'vang', 'dam_phan' => 'vang', 'thang' => 'xanh', 'thua' => 'do']; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/co-hoi-ban-hang')) ?>">Cơ hội bán hàng</a></div>
  <h1><?= e($p['so']) ?> · <?= e($p['ten']) ?> <?= huy_hieu($GD[$p['giai_doan']], $mau[$p['giai_doan']]) ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if ($q('sua')): ?><a class="nut" href="<?= e(url("/co-hoi-ban-hang/$id/sua")) ?>">Sửa</a>
    <?php foreach ($GD as $k => $ten): if ($k === $p['giai_doan'] || $k === 'thua') { continue; } ?><?= nut_post("/co-hoi-ban-hang/$id/giai-doan", $k === 'thang' ? 'Thắng' : ($k === 'moi' ? 'Mở lại (Mới)' : '→ ' . $ten), $k === 'thang' ? 'nut nut-chinh' : 'nut nut-nho', null, ['giai_doan' => $k]) ?><?php endforeach; ?>
    <?php if ($p['giai_doan'] !== 'thua'): ?>
      <form method="post" action="<?= e(url("/co-hoi-ban-hang/$id/giai-doan")) ?>" style="display:inline-flex;gap:6px"><?= csrf_input() ?><input type="hidden" name="giai_doan" value="thua"><input type="text" name="ly_do_thua" placeholder="Lý do thua" maxlength="300" required><button class="nut nut-nho nut-nguy-hiem" type="submit">Thua</button></form>
    <?php endif; ?>
  <?php endif; ?>
  <?php if ($q('tao')): ?><a class="nut" href="<?= e(url('/su-kien-crm/tao-moi?co_hoi_id=' . $id)) ?>">Thêm sự kiện</a><?php endif; ?>
  <?php if ($q('xoa')): ?><?= nut_post("/co-hoi-ban-hang/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa cơ hội ' . $p['so'] . '?') ?><?php endif; ?></div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Khách hàng</span><div><a href="<?= e(url('/khach-hang/' . $p['khach_hang_id'])) ?>"><?= e($p['ten_khach_hang']) ?></a></div></div>
    <div><span class="chu-phu nho">Giá trị dự kiến</span><div style="font-size:1.4rem;font-weight:600"><?= tien($p['gia_tri_du_kien']) ?></div></div>
    <div><span class="chu-phu nho">Xác suất</span><div><?= (int) $p['xac_suat'] ?>%</div></div>
    <div><span class="chu-phu nho">Ngày dự kiến chốt</span><div><?= e(ngay($p['ngay_du_kien_chot'])) ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div>
    <?php if ($p['giai_doan'] === 'thua'): ?><div><span class="chu-phu nho">Lý do thua</span><div><?= e($p['ly_do_thua']) ?></div></div><?php endif; ?>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?></div>
<div class="the"><h3>Sự kiện chăm sóc</h3>
  <table class="bang"><thead><tr><th>Loại</th><th>Tiêu đề</th><th>Hạn</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($sk as $s): ?><tr><td><?= e($LOAI[$s['loai']]) ?></td><td><?= e($s['tieu_de']) ?></td><td><?= e(ngay($s['han'])) ?></td>
    <td><?= (int) $s['da_xong'] ? huy_hieu('Đã xong', 'xanh') : huy_hieu('Chưa xong', 'vang') ?></td>
    <td><?php if ($q('sua')): ?><?= nut_post('/su-kien-crm/' . (int) $s['id'] . '/hoan-thanh', (int) $s['da_xong'] ? 'Mở lại' : 'Xong', 'nut nut-nho', null, ['xong' => (int) $s['da_xong'] ? '0' : '1', 've' => 'co_hoi']) ?><?php endif; ?></td></tr>
  <?php endforeach; if (!$sk): ?><tr><td colspan="5" class="rong-trong">Chưa có sự kiện.</td></tr><?php endif; ?></tbody></table></div>
