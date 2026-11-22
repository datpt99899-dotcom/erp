<div class="tieu-de-trang"><h1>Bảng điều khiển</h1></div>
<?php if (!empty($cong_viec_qua_han)): ?><div class="thong-bao-hop canh-bao">Bạn có <?= (int) $cong_viec_qua_han ?> công việc quá hạn. <a href="<?= e(url('/cong-viec-cua-toi')) ?>">Xem công việc của tôi</a></div><?php endif; ?>
<?php if (!empty($nhac_dong_thang)): ?>
  <div class="thong-bao-hop canh-bao">Tháng <?= e($nhac_dong_thang) ?> chưa đóng sổ. <a href="<?= e(url('/dong-thang')) ?>">Đóng tháng</a> để khóa chứng từ và chốt giá vốn.</div>
<?php endif; ?>
<?php foreach ($thong_bao_he_thong as $tb): ?>
  <div class="thong-bao-hop thong-tin"><strong><?= e($tb['tieu_de']) ?></strong><?= $tb['noi_dung'] ? '<br>' . e($tb['noi_dung']) : '' ?></div>
<?php endforeach; ?>
<?php if ($con_lai !== null && $con_lai <= 14): ?>
  <div class="thong-bao-hop canh-bao"><?= $con_lai < 0 ? 'Gói dịch vụ đã hết hạn.' : 'Gói dịch vụ còn ' . $con_lai . ' ngày.' ?> Hãy liên hệ nhà cung cấp để gia hạn.</div>
<?php endif; ?>
<div class="luoi luoi-4" style="margin-bottom:16px">
  <div class="the-chi-so"><div class="nhan">Người dùng đang hoạt động</div><div class="gia-tri"><?= (int) $so_nguoi_dung ?></div><div class="nho chu-phu"><?= $goi && $goi['so_nguoi_dung_toi_da'] ? 'Tối đa ' . (int) $goi['so_nguoi_dung_toi_da'] . ' theo gói' : 'Không giới hạn' ?></div></div>
  <div class="the-chi-so xanh"><div class="nhan">Vai trò</div><div class="gia-tri"><?= (int) $so_vai_tro ?></div></div>
  <div class="the-chi-so"><div class="nhan">Chi nhánh</div><div class="gia-tri"><?= (int) $so_chi_nhanh ?></div><div class="nho chu-phu"><?= $goi && $goi['so_chi_nhanh_toi_da'] ? 'Tối đa ' . (int) $goi['so_chi_nhanh_toi_da'] . ' theo gói' : 'Không giới hạn' ?></div></div>
  <div class="the-chi-so xanh"><div class="nhan">Gói dịch vụ</div><div class="gia-tri" style="font-size:20px"><?= e($goi['ten'] ?? 'Chưa gán') ?></div><div class="nho chu-phu"><?= $con_lai !== null ? 'Còn ' . max(0, $con_lai) . ' ngày' : 'Không hết hạn' ?></div></div>
</div>
<div class="luoi luoi-2">
  <div class="the">
    <h2>Kinh doanh</h2>
    <?php if (!$so_lieu): ?><p class="chu-phu">Bạn chưa được cấp quyền xem số liệu kinh doanh.</p><?php else: ?>
    <div class="luoi luoi-2" style="margin-top:8px">
      <?php if (isset($so_lieu['doanh_thu_thang'])): ?><a class="the-chi-so" href="<?= e(url('/don-hang-khach?tu=' . date('Y-m-01'))) ?>"><div class="nhan">Doanh thu tháng này</div><div class="gia-tri"><?= tien($so_lieu['doanh_thu_thang'], false) ?></div><div class="nho chu-phu"><?= (int) $so_lieu['don_nhap'] ?> đơn nháp, <?= (int) $so_lieu['don_cho_giao'] ?> đơn chờ giao</div></a><?php endif; ?>
      <?php if (isset($so_lieu['phai_thu'])): ?><a class="the-chi-so xanh" href="<?= e(url('/cong-no-khach-hang')) ?>"><div class="nhan">Phải thu của khách</div><div class="gia-tri"><?= tien($so_lieu['phai_thu'], false) ?></div><div class="nho chu-phu">Quá hạn: <?= tien($so_lieu['phai_thu_qua_han'], false) ?></div></a><?php endif; ?>
      <?php if (isset($so_lieu['phai_tra'])): ?><a class="the-chi-so" href="<?= e(url('/cong-no-nha-cung-cap')) ?>"><div class="nhan">Phải trả nhà cung cấp</div><div class="gia-tri"><?= tien($so_lieu['phai_tra'], false) ?></div><?php if (isset($so_lieu['don_ncc_cho_nhan'])): ?><div class="nho chu-phu"><?= (int) $so_lieu['don_ncc_cho_nhan'] ?> đơn đặt chờ nhận hàng</div><?php endif; ?></a><?php endif; ?>
      <?php if (isset($so_lieu['quy'])): ?><div class="the-chi-so xanh"><div class="nhan">Tiền trong quỹ</div><div class="gia-tri"><?= tien(array_sum(array_map(static fn(array $q): float => (float) $q['so_du'], array_filter($so_lieu['quy'], static fn(array $q): bool => (int) $q['dang_hoat_dong'] === 1))), false) ?></div><div class="nho chu-phu"><?= count($so_lieu['quy']) ?> tài khoản quỹ</div></div><?php endif; ?>
    </div>
    <?php if (!empty($so_lieu['thang'])): $max = max($so_lieu['thang']) ?: 1; ?>
      <h3 style="margin:16px 0 6px">Doanh thu 6 tháng gần nhất</h3>
      <?php for ($i = 5; $i >= 0; $i--): $k = date('Y-m', strtotime(date('Y-m-01') . " -$i month")); $x = (float) ($so_lieu['thang'][$k] ?? 0); ?>
        <div style="display:flex;align-items:center;gap:8px;margin:3px 0"><span class="nho chu-phu" style="width:58px"><?= e(substr($k, 5) . '/' . substr($k, 0, 4)) ?></span>
          <div style="flex:1;background:var(--nen-phu,#f2f2f2);border-radius:3px;height:14px"><div style="width:<?= round($x / $max * 100) ?>%;height:14px;background:#7A1C2E;border-radius:3px"></div></div>
          <span class="nho" style="width:110px;text-align:right"><?= tien($x, false) ?></span></div>
      <?php endfor; ?>
    <?php endif; ?>
    <?php if (!empty($so_lieu['sap_het'])): ?><h3 style="margin:16px 0 6px">Hàng dưới mức tồn tối thiểu</h3>
      <table class="bang"><tbody><?php foreach ($so_lieu['sap_het'] as $m): ?><tr><td><a href="<?= e(url('/ton-kho/' . $m['id'] . '/the-kho')) ?>"><?= e($m['ten']) ?></a> <span class="chu-phu nho"><?= e($m['ma']) ?></span></td><td class="so"><?= so_luong($m['ton'], 3) ?> / <?= so_luong($m['ton_toi_thieu'], 3) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
    <?php endif; ?>
  </div>
  <div class="the">
    <h2>Bắt đầu thiết lập</h2>
    <ol style="margin:0;padding-left:20px;line-height:2">
      <?php if (XacThuc::co_quyen('nguoi_dung.tao')): ?><li><a href="<?= e(url('/nguoi-dung/tao-moi')) ?>">Thêm người dùng</a> và chọn vai trò cho họ</li><?php endif; ?>
      <?php if (XacThuc::co_quyen('vai_tro.xem')): ?><li><a href="<?= e(url('/vai-tro')) ?>">Xem và chỉnh quyền của các vai trò</a></li><?php endif; ?>
      <li><a href="<?= e(url('/danh-muc')) ?>">Chỉnh Danh mục chung</a>: đơn vị tính, thuế suất, điều khoản thanh toán…</li>
      <?php if (XacThuc::co_quyen('cai_dat_cong_ty.xem')): ?><li><a href="<?= e(url('/cai-dat/cong-ty')) ?>">Cập nhật thông tin công ty</a></li><?php endif; ?>
    </ol>
  </div>
</div>
<?php if (!empty($so_lieu['thu_chi']) || !empty($so_lieu['top_khach'])): ?>
<div class="luoi luoi-2" style="margin-top:16px">
  <?php if (!empty($so_lieu['thu_chi'])): $mx = 1; foreach ($so_lieu['thu_chi'] as $v) { $mx = max($mx, $v[0], $v[1]); } ?>
  <div class="the"><h2>Thu, chi 6 tháng gần nhất</h2>
    <p class="chu-phu nho"><span style="color:#2F7D4A">■</span> Thu &nbsp; <span style="color:#7A1C2E">■</span> Chi (phiếu đã ghi sổ)</p>
    <?php for ($i = 5; $i >= 0; $i--): $k = date('Y-m', strtotime(date('Y-m-01') . " -$i month")); [$th, $ch] = $so_lieu['thu_chi'][$k] ?? [0.0, 0.0]; ?>
      <div style="margin:6px 0"><div class="nho chu-phu"><?= e(substr($k, 5) . '/' . substr($k, 0, 4)) ?></div>
        <div style="display:flex;align-items:center;gap:8px"><div style="flex:1"><div style="width:<?= round($th / $mx * 100) ?>%;height:9px;background:#2F7D4A;border-radius:3px"></div></div><span class="nho" style="width:110px;text-align:right"><?= tien($th, false) ?></span></div>
        <div style="display:flex;align-items:center;gap:8px;margin-top:2px"><div style="flex:1"><div style="width:<?= round($ch / $mx * 100) ?>%;height:9px;background:#7A1C2E;border-radius:3px"></div></div><span class="nho" style="width:110px;text-align:right"><?= tien($ch, false) ?></span></div></div>
    <?php endfor; ?></div>
  <?php endif; ?>
  <?php if (isset($so_lieu['top_khach'])): ?>
  <div class="the"><h2>Tháng này nổi bật</h2>
    <h3 style="margin:8px 0 4px">Khách hàng mua nhiều nhất</h3>
    <?php if ($so_lieu['top_khach']): ?><table class="bang"><tbody><?php foreach ($so_lieu['top_khach'] as $x): ?><tr><td><?= XacThuc::co_quyen('khach_hang.sua') ? '<a href="' . e(url('/khach-hang/' . $x['id'] . '/sua')) . '">' . e($x['ten']) . '</a>' : e($x['ten']) ?></td><td class="so"><?= tien($x['tien'], false) ?></td></tr><?php endforeach; ?></tbody></table><?php else: ?><p class="chu-phu nho">Chưa có đơn hàng trong tháng.</p><?php endif; ?>
    <h3 style="margin:14px 0 4px">Mặt hàng bán chạy</h3>
    <?php if ($so_lieu['top_hang']): ?><table class="bang"><tbody><?php foreach ($so_lieu['top_hang'] as $x): ?><tr><td><?= e($x['ten']) ?></td><td class="so"><?= so_luong($x['sl'], 3) ?></td><td class="so"><?= tien($x['tien'], false) ?></td></tr><?php endforeach; ?></tbody></table><?php else: ?><p class="chu-phu nho">Chưa có dữ liệu.</p><?php endif; ?>
    <?php if (!empty($so_lieu['don_qua_han'])): ?><h3 style="margin:14px 0 4px">Đơn quá hạn thanh toán</h3>
      <table class="bang"><tbody><?php foreach ($so_lieu['don_qua_han'] as $x): ?><tr><td><a href="<?= e(url('/don-hang-khach/' . $x['id'])) ?>"><?= e($x['so']) ?></a> <span class="chu-phu nho"><?= e($x['ten']) ?></span></td><td class="nho"><?= e(ngay($x['ngay_den_han'])) ?></td><td class="so"><?= tien($x['con'], false) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>
