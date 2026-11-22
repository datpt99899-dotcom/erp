<?php
$duong = ['phieu_kho' => '/phieu-kho/', 'phieu_xuat_kho' => '/phieu-xuat-kho/', 'hoa_don_nhan_hang' => '/hoa-don-nhan-hang/', 'tra_lai_hang_khach' => '/tra-lai-hang-khach/', 'tra_lai_hang_ncc' => '/tra-lai-hang-ncc/',
    'chi_phi_bo_sung' => '/chi-phi-bo-sung/', 'san_xuat_nvl' => '/lenh-san-xuat/', 'san_xuat_tp' => '/lenh-san-xuat/', 'kiem_ke' => '/phieu-kiem-ke/', 'chuyen_kho_nhap' => '/phieu-chuyen-kho/', 'chuyen_kho_xuat' => '/phieu-chuyen-kho/'];
$ten = ['phieu_kho' => 'Phiếu nhập/xuất kho', 'phieu_xuat_kho' => 'Phiếu xuất kho bán hàng', 'hoa_don_nhan_hang' => 'Hóa đơn nhận hàng', 'tra_lai_hang_khach' => 'Khách trả hàng', 'tra_lai_hang_ncc' => 'Trả hàng nhà cung cấp',
    'chi_phi_bo_sung' => 'Chi phí bổ sung (điều chỉnh giá vốn)', 'san_xuat_nvl' => 'Lệnh sản xuất: xuất nguyên vật liệu', 'san_xuat_tp' => 'Lệnh sản xuất: nhập thành phẩm', 'kiem_ke' => 'Kiểm kê', 'chuyen_kho_nhap' => 'Chuyển kho (nhập)', 'chuyen_kho_xuat' => 'Chuyển kho (xuất)'];
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/ton-kho')) ?>">Tồn kho</a></div><h1>Thẻ kho: <?= e($mh['ten']) ?> <span class="chu-phu nho"><?= e($mh['ma']) ?></span></h1></div></div>
<div class="the"><div class="cuon-bang"><table class="bang"><thead><tr><th>Ngày</th><th>Kho</th><th>Chứng từ</th><th class="so">Nhập</th><th class="so">Xuất</th><th class="so">Giá vốn</th></tr></thead><tbody>
<?php foreach ($dong as $d): $sl = (float) $d['so_luong']; $dc = $sl == 0.0; $so = $nhan[$d['loai_chung_tu']][(int) $d['chung_tu_id']] ?? ('#' . $d['chung_tu_id']); ?>
  <tr><td><?= e(ngay($d['ngay'])) ?></td><td><?= e($d['ten_kho']) ?></td>
    <td><?php if (isset($duong[$d['loai_chung_tu']])): ?><a href="<?= e(url($duong[$d['loai_chung_tu']] . $d['chung_tu_id'])) ?>"><?= e($so) ?></a> <span class="chu-phu nho"><?= e($ten[$d['loai_chung_tu']]) ?></span><?php else: ?><?= e($so) ?> <span class="chu-phu nho"><?= e($d['loai_chung_tu']) ?></span><?php endif; ?></td>
    <td class="so"><?= $sl > 0 ? so_luong($sl, 3) : '' ?></td><td class="so"><?= $sl < 0 ? so_luong(-$sl, 3) : '' ?></td>
    <td class="so"><?= $dc ? '+' . tien($d['gia_von'], false) : tien($d['gia_von'], false) ?></td></tr>
<?php endforeach; if (!$dong): ?><tr><td colspan="6" class="rong-trong">Chưa có phát sinh.</td></tr><?php endif; ?></tbody></table></div></div>
