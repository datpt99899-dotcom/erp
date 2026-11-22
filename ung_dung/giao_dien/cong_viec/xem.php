<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('cong_viec.' . $h); $mau = ['moi' => 'xam', 'dang_lam' => 'vang', 'xong' => 'xanh', 'huy' => 'xam']; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/cong-viec')) ?>">Công việc</a></div>
  <h1><?= e($p['tieu_de']) ?> <?= huy_hieu($TT[$p['trang_thai']], $mau[$p['trang_thai']]) ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if ($q('sua')): ?><a class="nut" href="<?= e(url("/cong-viec/$id/sua")) ?>">Sửa</a>
    <?php foreach ($TT as $k => $ten): if ($k === $p['trang_thai']) { continue; } ?><?= nut_post("/cong-viec/$id/trang-thai", $k === 'xong' ? 'Hoàn thành' : ($k === 'moi' ? 'Mở lại' : $ten), $k === 'xong' ? 'nut nut-chinh' : 'nut nut-nho', null, ['trang_thai' => $k]) ?><?php endforeach; ?><?php endif; ?>
  <?php if ($q('xoa')): ?><?= nut_post("/cong-viec/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa công việc này?') ?><?php endif; ?></div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Người nhận</span><div><?= e($p['ten_nguoi_nhan']) ?></div></div>
    <div><span class="chu-phu nho">Người giao</span><div><?= e($p['ten_nguoi_giao']) ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Hạn</span><div><?= e(ngay($p['han'])) ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Ưu tiên</span><div><?= e($UT[$p['uu_tien']]) ?></div></div>
    <div><span class="chu-phu nho">Khách hàng</span><div><?= e($p['ten_khach_hang']) ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Cơ hội</span><div><?php if ($p['co_hoi_id']): ?><a href="<?= e(url('/co-hoi-ban-hang/' . $p['co_hoi_id'])) ?>"><?= e($p['so_co_hoi']) ?> · <?= e($p['ten_co_hoi']) ?></a><?php else: ?>—<?php endif; ?></div></div>
    <?php if ($p['ngay_xong']): ?><div><span class="chu-phu nho">Hoàn thành lúc</span><div><?= e(ngay_gio($p['ngay_xong'])) ?></div></div><?php endif; ?>
  </div>
  <?php if ($p['mo_ta']): ?><p><span class="chu-phu nho">Mô tả:</span> <?= e($p['mo_ta']) ?></p><?php endif; ?></div>
