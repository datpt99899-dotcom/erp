<?php $tt_mau = ['nhap' => 'xam', 'da_phat_hanh' => 'xanh', 'da_huy' => 'do']; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con">Bán hàng</div><h1>Hóa đơn GTGT</h1></div><span class="chu-phu nho"><?= (int) $pt->tong ?> hóa đơn · thuế đã phát hành: <?= tien($tong_thue, false) ?></span>
  <?php if (XacThuc::co_quyen('hoa_don_gtgt.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/hoa-don-gtgt?' . http_build_query(array_merge($_GET, ['xuat' => 1])))) ?>">Xuất Excel</a><?php endif; ?>
  <?php if (XacThuc::co_quyen('hoa_don_gtgt.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/hoa-don-gtgt/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Lập hóa đơn</a><?php endif; ?></div>
<div class="bo-cuc-ds"><div class="chinh">
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Người mua</th><th>Đơn hàng</th><th class="so">Tiền hàng</th><th class="so">Thuế GTGT</th><th class="so">Thanh toán</th><th>Trạng thái</th></tr></thead><tbody>
  <?php foreach ($dong as $d): ?><tr><td><a href="<?= e(url('/hoa-don-gtgt/' . (int) $d['id'])) ?>"><strong><?= e($d['so'] ?? 'Nháp #' . $d['id']) ?></strong></a></td><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ten_nguoi_mua']) ?></td><td><?= e($d['so_don']) ?></td>
    <td class="so"><?= tien((float) $d['tong_tien_hang'] - (float) $d['tong_chiet_khau'], false) ?></td><td class="so"><?= tien($d['tong_thue'], false) ?></td><td class="so"><?= tien($d['tong_thanh_toan'], false) ?></td>
    <td><?= huy_hieu(HoaDonGtgtMo::TRANG_THAI[$d['trang_thai']], $tt_mau[$d['trang_thai']]) ?></td></tr>
  <?php endforeach; if (!$dong): ?><tr><td colspan="8" class="rong-trong">Chưa có hóa đơn.</td></tr><?php endif; ?></tbody></table></div><?= phan_trang_html($pt) ?></div>
  <aside class="bo-loc"><h3>Lọc</h3><form method="get" action="<?= e(url('/hoa-don-gtgt')) ?>" data-tu-gui>
    <div class="truong"><label>Tìm kiếm</label><input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Số, người mua, MST, số đơn"></div>
    <div class="truong"><label>Trạng thái</label><select name="tt"><option value="">Tất cả</option><?php foreach (HoaDonGtgtMo::TRANG_THAI as $k => $ten): ?><option value="<?= e($k) ?>" <?= $f['tt'] === $k ? 'selected' : '' ?>><?= e($ten) ?></option><?php endforeach; ?></select></div>
    <div class="truong"><label>Từ ngày</label><input type="date" name="tu" value="<?= e($f['tu']) ?>"></div><div class="truong"><label>Đến ngày</label><input type="date" name="den" value="<?= e($f['den']) ?>"></div>
    <button class="nut nut-nho nut-chinh" type="submit">Lọc</button> <a class="nut nut-nho" href="<?= e(url('/hoa-don-gtgt')) ?>">Xóa lọc</a></form></aside></div>
