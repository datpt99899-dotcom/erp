<?php $tt = DonDatNccMo::TRANG_THAI; $ttg = DonDatNccMo::TINH_TRANG;
$cham = static function (string $v): string { $m = ['chua' => 'xam', 'mot_phan' => 'vang', 'du' => 'xanh']; return '<span class="huy-hieu huy-hieu-' . $m[$v] . '" title="' . e(DonDatNccMo::TINH_TRANG[$v]) . '">' . e(DonDatNccMo::TINH_TRANG[$v]) . '</span>'; }; ?>
<div class="tieu-de-trang">
  <div><div class="duong-dan-con">Mua hàng</div><h1>Đơn đặt nhà cung cấp</h1></div>
  <span class="chu-phu nho"><?= (int) $pt->tong ?> đơn · Tổng <?= tien($tong) ?></span>
  <?php if (XacThuc::co_quyen('don_dat_ncc.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/don-dat-ncc?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?> <?php if (XacThuc::co_quyen('don_dat_ncc.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/don-dat-ncc/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm đơn đặt</a><?php endif; ?>
</div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang"><table class="bang">
      <thead><tr><th>Số</th><th>Ngày</th><th>Nhà cung cấp</th><th>Chi nhánh</th><th class="so">Tổng thanh toán</th><th>Trạng thái</th><th>Nhận</th><th>Trả tiền</th><th>Phụ trách</th></tr></thead>
      <tbody>
      <?php foreach ($dong as $d): ?>
        <tr class="<?= $d['trang_thai'] === 'da_huy' ? 'da-ngung' : '' ?>">
          <td><a href="<?= e(url('/don-dat-ncc/' . $d['id'])) ?>"><strong><?= e($d['so']) ?></strong></a><?= (int) $d['da_ghi_so'] ? ' ' . huy_hieu('Đã ghi sổ', 'xanh_nhat') : '' ?></td>
          <td><?= e(ngay($d['ngay'])) ?></td>
          <td><?= e($d['ten_ncc']) ?><div class="chu-phu nho"><?= e($d['ma_ncc']) ?></div></td>
          <td><?= e($d['ten_chi_nhanh']) ?></td>
          <td class="so"><?= tien($d['tong_thanh_toan'], false) ?></td>
          <td><?= huy_hieu($tt[$d['trang_thai']][0], $tt[$d['trang_thai']][1]) ?></td>
          <td><?= $cham($d['tinh_trang_nhan']) ?></td><td><?= $cham($d['tinh_trang_thanh_toan']) ?></td>
          <td><?= e($d['ten_phu_trach']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$dong): ?><tr><td colspan="9" class="rong-trong">Chưa có đơn đặt phù hợp.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc"><h3>Lọc</h3>
    <form method="get" action="<?= e(url('/don-dat-ncc')) ?>" data-tu-gui>
      <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số đơn, nhà cung cấp"></div>
      <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><?php foreach ($tt as $k => $x): ?><option value="<?= e($k) ?>" <?= $f['tt'] === $k ? 'selected' : '' ?>><?= e($x[0]) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Nhận hàng</label><select name="nhan"><option value="">Tất cả</option><?php foreach ($ttg as $k => $x): ?><option value="<?= e($k) ?>" <?= $f['nhan'] === $k ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Trả tiền</label><select name="thanh_toan"><option value="">Tất cả</option><?php foreach ($ttg as $k => $x): ?><option value="<?= e($k) ?>" <?= $f['thanh_toan'] === $k ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Chi nhánh</label><select name="chi_nhanh"><option value="0">Tất cả</option><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $f['chi_nhanh'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Phụ trách</label><select name="phu_trach"><option value="0">Tất cả</option><?php foreach ($nguoi as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $f['phu_trach'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ho_ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div>
      <div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
      <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/don-dat-ncc')) ?>">Xóa lọc</a>
    </form></aside>
</div>
