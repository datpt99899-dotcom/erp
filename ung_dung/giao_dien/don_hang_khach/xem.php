<?php $tt = DonHangKhachMo::TRANG_THAI; $id = (int) $d['id']; $q = static fn(string $h): bool => XacThuc::co_quyen('don_hang_khach.' . $h);
$cho_sua = DonHangKhachMo::cho_sua($d); $ghi = (int) $d['da_ghi_so'] === 1; ?>
<div class="tieu-de-trang">
  <div><div class="duong-dan-con"><a href="<?= e(url('/don-hang-khach')) ?>">Đơn hàng của khách</a></div><h1><?= e($d['so']) ?> <?= huy_hieu($tt[$d['trang_thai']][0], $tt[$d['trang_thai']][1]) ?><?= $ghi ? ' ' . huy_hieu('Đã ghi sổ', 'xanh_nhat') : '' ?></h1></div>
</div>
<div class="the">
  <div class="hang-nut">
    <a class="nut" target="_blank" rel="noopener" href="<?= e(url('/in/don-hang-khach/' . (int) $d['id'] . '#in')) ?>">In</a>
    <?php if ($d['trang_thai'] === 'nhap'): ?><a class="nut" target="_blank" rel="noopener" href="<?= e(url('/in/bao-gia/' . (int) $d['id'] . '#in')) ?>">In báo giá</a><?php endif; ?>
    
    <?php if ($cho_sua && !$phieu && $q('sua')): ?><a class="nut" href="<?= e(url("/don-hang-khach/$id/sua")) ?>">Sửa</a><?php endif; ?>
    <?php if ($d['trang_thai'] === 'nhap' && !$ghi && $q('sua')): ?><?= nut_post("/don-hang-khach/$id/xac-nhan", 'Xác nhận đơn', 'nut nut-chinh') ?><?php endif; ?>
    <?php if (in_array($d['trang_thai'], ['dang_xu_ly', 'da_san_xuat_xong', 'da_giao_hang', 'hoan_tat'], true) && $d['tinh_trang_giao'] !== 'chua' && XacThuc::co_quyen('tra_lai_hang_khach.tao')): ?><a class="nut" href="<?= e(url('/tra-lai-hang-khach/tao-moi?don_id=' . $id)) ?>">Trả lại hàng</a><?php endif; ?>
    <?php if ($d['trang_thai'] === 'dang_xu_ly' && $d['dang_don_hang'] === 'san_xuat_rieng' && $q('danh_dau_san_xuat')): ?><?= nut_post("/don-hang-khach/$id/san-xuat-xong", 'Đánh dấu sản xuất xong', 'nut') ?><?php endif; ?>
    <?php if (!$ghi && !in_array($d['trang_thai'], ['nhap', 'da_huy'], true) && $q('ghi_so')): ?><?= nut_post("/don-hang-khach/$id/ghi-so", 'Ghi sổ', 'nut', 'Ghi sổ sẽ khóa đơn, không sửa được nữa. Tiếp tục?') ?><?php endif; ?>
    <?php if ($ghi && $q('ghi_so')): ?><?= nut_post("/don-hang-khach/$id/bo-ghi-so", 'Bỏ ghi sổ', 'nut', 'Bỏ ghi sổ để sửa lại? Thao tác này được ghi vào nhật ký.') ?><?php endif; ?>
    <?php if (!$ghi && in_array($d['trang_thai'], ['nhap', 'dang_xu_ly', 'da_san_xuat_xong'], true) && $q('sua')): ?><?= nut_post("/don-hang-khach/$id/huy", 'Hủy đơn', 'nut nut-nguy-hiem', 'Hủy đơn ' . $d['so'] . '?') ?><?php endif; ?>
    <?php $xuat_duoc = $d['dang_don_hang'] === 'san_xuat_rieng' ? $d['trang_thai'] === 'da_san_xuat_xong' : $d['trang_thai'] === 'dang_xu_ly';
      if ($xuat_duoc && XacThuc::co_quyen('phieu_xuat_kho.tao')): ?><a class="nut nut-chinh" href="<?= e(url('/phieu-xuat-kho/tao-moi?don_hang_id=' . $id)) ?>">Tạo phiếu xuất kho</a><?php endif; ?>
    <?php if (in_array($d['trang_thai'], ['dang_xu_ly', 'da_san_xuat_xong', 'da_giao_hang'], true) && $d['tinh_trang_thanh_toan'] !== 'du' && XacThuc::co_quyen('phieu_thu_chi.tao')): ?><a class="nut" href="<?= e(url('/phieu-thu-chi/tao-moi?loai=thu&don_hang_id=' . $id)) ?>">Thu tiền</a><?php endif; ?>
    <?php if ($q('tao')): ?><?= nut_post("/don-hang-khach/$id/sao-chep", 'Sao chép', 'nut') ?><?php endif; ?>
    <?php if (in_array($d['trang_thai'], ['nhap', 'da_huy'], true) && !$ghi && $q('xoa')): ?><?= nut_post("/don-hang-khach/$id/xoa", 'Xóa', 'nut nut-nguy-hiem', 'Xóa đơn ' . $d['so'] . '?') ?><?php endif; ?>
  </div>
  <div class="luoi luoi-2">
    <div><span class="chu-phu nho">Khách hàng</span><div><strong><?= e($d['ten_khach']) ?></strong> (<?= e($d['ma_khach']) ?>)</div></div>
    <div><span class="chu-phu nho">Ngày</span><div><?= e(ngay($d['ngay'])) ?></div></div>
    <div><span class="chu-phu nho">Chi nhánh</span><div><?= e($d['ten_chi_nhanh']) ?></div></div>
    <?php if (!empty($d['tien_te_id'])): ?><div><span class="chu-phu nho">Tiền tệ</span><div><?= e($d['ma_tien_te'] ?? '') ?> · tỷ giá <?= e(number_format((float) $d['ty_gia'], 2, ',', '.')) ?> (sổ sách ghi bằng VND)</div></div><?php endif; ?>
    <div><span class="chu-phu nho">Người phụ trách</span><div><?= e($d['ten_phu_trach']) ?></div></div>
    <div><span class="chu-phu nho">Loại đơn</span><div><?= $d['dang_don_hang'] === 'san_xuat_rieng' ? 'Sản xuất riêng' : 'Thương mại' ?></div></div>
    <div><span class="chu-phu nho">Giao dự kiến</span><div><?= e(ngay($d['ngay_giao_du_kien'])) ?: '—' ?></div></div>
    <div><span class="chu-phu nho">Hạn thanh toán</span><div><?= (int) $d['han_thanh_toan_ngay'] ?> ngày (đến <?= e(ngay($d['ngay_den_han'])) ?>)</div></div>
    <div><span class="chu-phu nho">Giao hàng / Thu tiền</span><div><?= e(DonHangKhachMo::TINH_TRANG[$d['tinh_trang_giao']]) ?> / <?= e(DonHangKhachMo::TINH_TRANG[$d['tinh_trang_thanh_toan']]) ?></div></div>
  </div>
  <?php if ($d['ghi_chu']): ?><p><span class="chu-phu nho">Ghi chú:</span> <?= nl2br(e($d['ghi_chu'])) ?></p><?php endif; ?>
  <div class="cuon-bang"><table class="bang">
    <thead><tr><th>#</th><th>Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th><th class="so">Đơn giá</th><th class="so">CK %</th><th class="so">Thuế %</th><th class="so">Thành tiền</th><th class="so">Đã giao</th></tr></thead>
    <tbody>
    <?php foreach ($dong as $l): ?>
      <tr><td><?= (int) $l['so_dong'] ?></td><td><strong><?= e($l['ten_mat_hang']) ?></strong> <span class="chu-phu nho"><?= e($l['ma_mat_hang']) ?></span></td><td><?= e($l['ten_don_vi']) ?></td>
        <td class="so"><?= so_luong($l['so_luong'], 3) ?></td><td class="so"><?= tien($l['don_gia'], false) ?><?php if (!empty($d['tien_te_id']) && $l['don_gia_ngoai_te'] !== null): ?><br><span class="chu-phu nho"><?= e(rtrim(rtrim(number_format((float) $l['don_gia_ngoai_te'], 4, ',', '.'), '0'), ',')) ?> <?= e($d['ma_tien_te'] ?? '') ?></span><?php endif; ?></td><td class="so"><?= so_luong($l['chiet_khau_phan_tram']) ?></td>
        <td class="so"><?= so_luong($l['thue_gtgt']) ?></td><td class="so"><?= tien($l['thanh_tien'], false) ?></td><td class="so"><?= so_luong($l['so_luong_da_giao'], 3) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <table class="bang tong-don"><tbody>
    <tr><td>Tiền hàng</td><td class="so"><?= tien($d['tong_tien_hang']) ?></td></tr>
    <tr><td>Chiết khấu</td><td class="so"><?= tien($d['tong_chiet_khau']) ?></td></tr>
    <tr><td>Thuế GTGT</td><td class="so"><?= tien($d['tong_thue']) ?></td></tr>
    <tr><td><strong>Tổng thanh toán</strong></td><td class="so"><strong><?= tien($d['tong_thanh_toan']) ?></strong></td></tr>
    <?php if ((float) $d['tong_tra_lai'] > 0): ?><tr><td>Hàng trả lại</td><td class="so">-<?= tien($d['tong_tra_lai']) ?></td></tr><tr><td><strong>Giá trị sau khi trả lại</strong></td><td class="so"><strong><?= tien((float) $d['tong_thanh_toan'] - (float) $d['tong_tra_lai']) ?></strong></td></tr><?php endif; ?>
  </tbody></table>
  <?php if (!empty($phieu_xuat)): ?><h3>Phiếu xuất kho</h3><div class="cuon-bang"><table class="bang"><thead><tr><th>Số</th><th>Ngày</th><th>Kho</th><th>Trạng thái</th></tr></thead><tbody>
    <?php foreach ($phieu_xuat as $px): ?><tr><td><a href="<?= e(url('/phieu-xuat-kho/' . $px['id'])) ?>"><?= e($px['so']) ?></a></td><td><?= e(ngay($px['ngay'])) ?></td><td><?= e($px['ten_kho']) ?></td><td><?= (int) $px['da_ghi_so'] ? huy_hieu('Đã ghi sổ', 'xanh') : huy_hieu('Nháp', 'xam') ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php if ($phieu): ?><p class="chu-phu nho">Phát sinh: <?php foreach ($phieu as $n => $s) echo e("$s $n") . '; '; ?></p><?php endif; ?>
</div>
