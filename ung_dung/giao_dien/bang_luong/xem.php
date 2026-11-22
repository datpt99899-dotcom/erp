<?php $id = (int) $p['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('tien_luong.' . $h); $ghi = (int) $p['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/bang-luong')) ?>">Bảng lương</a></div>
  <h1><?= e($p['so']) ?> · <?= (int) $p['thang'] ?>/<?= (int) $p['nam'] ?> <?= $ghi ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></h1></div></div>
<div class="the"><div class="hang-nut">
  <?php if ($q('xuat')): ?><a class="nut nut-nho" download href="<?= e(url("/bang-luong/$id?xuat=1")) ?>">Xuất Excel</a><?php endif; ?>
  <?php if (!$ghi && $q('sua')): ?><a class="nut" href="<?= e(url("/bang-luong/$id/sua")) ?>">Nhập công, thưởng, khấu trừ</a><?php endif; ?>
  <?php if (!$ghi && $q('ghi_so')): ?><?= nut_post("/bang-luong/$id/ghi-so", 'Ghi sổ', 'nut nut-chinh', 'Ghi sổ sẽ chốt số liệu bảng lương. Tiếp tục?') ?><?php endif; ?>
  <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/bang-luong/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ bảng lương. Thao tác được ghi vào nhật ký. Tiếp tục?') ?><?php endif; ?>
  <?php if (!$ghi && $q('xoa')): ?><?= nut_post("/bang-luong/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa bảng lương ' . $p['so'] . '?') ?><?php endif; ?></div>
  <?php if ($ghi && $q('tao') && !$p['so_phieu_chi']): ?>
    <form method="post" action="<?= e(url("/bang-luong/$id/phieu-chi")) ?>" class="hang-nut" style="margin:8px 0"><?= csrf_input() ?>
      <select name="tai_khoan_id" required><option value="">— Quỹ chi lương —</option><?php foreach ($quy as $x): ?><option value="<?= (int) $x['id'] ?>"><?= e($x['ten']) ?> (<?= tien($x['so_du'], false) ?>)</option><?php endforeach; ?></select>
      <input type="date" name="ngay" value="<?= e(min(date('Y-m-d'), date('Y-m-t', strtotime(sprintf('%04d-%02d-01', (int) $p['nam'], (int) $p['thang']))))) ?>">
      <button class="nut nut-chinh" type="submit">Tạo phiếu chi lương</button></form>
  <?php elseif ($p['so_phieu_chi']): ?><p>Phiếu chi: <a href="<?= e(url('/phieu-thu-chi/' . (int) $p['phieu_chi_id'])) ?>"><?= e($p['so_phieu_chi']) ?></a> <?= (int) $p['phieu_chi_da_ghi'] ? huy_hieu('Đã chi', 'xanh') : huy_hieu('Nháp', 'xam') ?></p><?php endif; ?>
  <div class="luoi luoi-3">
    <div><span class="chu-phu nho">Chi nhánh</span><div><?= e($p['ten_chi_nhanh']) ?></div></div>
    <div><span class="chu-phu nho">Tổng thu nhập</span><div><?= tien($p['tong_thu_nhap']) ?></div></div>
    <div><span class="chu-phu nho">Bảo hiểm (NLĐ)</span><div><?= tien($p['tong_bh']) ?></div></div>
    <div><span class="chu-phu nho">Thuế TNCN</span><div><?= tien($p['tong_thue']) ?></div></div>
    <div><span class="chu-phu nho">Tổng thực lĩnh</span><div style="font-size:1.4rem;font-weight:600"><?= tien($p['tong_thuc_linh']) ?></div></div>
    <div><span class="chu-phu nho">Thông số</span><div class="nho">Công chuẩn <?= e(rtrim(rtrim((string) $p['ngay_cong_chuan'], '0'), '.')) ?> · BH <?= e(rtrim(rtrim((string) $p['ty_le_bh'], '0'), '.')) ?>% · GT <?= tien($p['giam_tru_ban_than'], false) ?>/<?= tien($p['giam_tru_phu_thuoc'], false) ?></div></div>
  </div>
  <?php if ($p['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= e($p['ghi_chu']) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Họ tên</th><th class="so">Công</th><th class="so">Lương theo công</th><th class="so">Phụ cấp</th><th class="so">Thưởng, tăng ca</th><th class="so">Tổng thu nhập</th><th class="so">Bảo hiểm</th><th class="so">Thuế TNCN</th><th class="so">Khấu trừ khác</th><th class="so">Thực lĩnh</th><th></th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><?= e($d['ma_nv']) ?></td><td><?= e($d['ho_ten']) ?></td><td class="so"><?= e(rtrim(rtrim((string) $d['ngay_cong'], '0'), '.') ?: '0') ?></td><td class="so"><?= tien($d['luong_theo_cong'], false) ?></td><td class="so"><?= tien($d['phu_cap'], false) ?></td><td class="so"><?= tien($d['thuong'], false) ?></td>
    <td class="so"><?= tien($d['tong_thu_nhap'], false) ?></td><td class="so"><?= tien($d['bh_nv'], false) ?></td><td class="so"><?= tien($d['thue_tncn'], false) ?></td><td class="so"><?= tien($d['khau_tru_khac'], false) ?></td><td class="so"><strong><?= tien($d['thuc_linh'], false) ?></strong></td><td><a target="_blank" rel="noopener" href="<?= e(url("/bang-luong/$id/phieu-luong/" . (int) $d['id'])) ?>">Phiếu lương</a></td></tr>
  <?php endforeach; ?></tbody></table></div></div>
