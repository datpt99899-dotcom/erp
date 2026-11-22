<?php $k = static fn($v): string => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',') ?: '0'; ?>
<div style="max-width:720px;margin:0 auto">
  <div style="text-align:center"><h2 style="margin:0"><?= e($ct['ten_hien_thi'] ?: ($ct['ten'] ?? '')) ?></h2><div class="chu-phu nho"><?= e((string) ($ct['dia_chi'] ?? '')) ?></div>
    <h1 style="margin:16px 0 4px">PHIẾU LƯƠNG THÁNG <?= (int) $p['thang'] ?>/<?= (int) $p['nam'] ?></h1><div class="chu-phu nho">Bảng lương <?= e($p['so']) ?></div></div>
  <p><strong><?= e($d['ho_ten']) ?></strong> · Mã <?= e($d['ma_nv']) ?> · Người phụ thuộc: <?= (int) $d['so_nguoi_phu_thuoc'] ?></p>
  <table class="bang"><tbody>
    <tr><td>Ngày công tính lương (chuẩn <?= e($k($p['ngay_cong_chuan'])) ?>)</td><td class="so"><?= e($k($d['ngay_cong'])) ?></td></tr>
    <?php if ($cc): ?><tr><td class="chu-phu nho">Theo chấm công: nghỉ phép <?= (int) $cc['phep'] ?> ngày, vắng/nghỉ không lương <?= (int) $cc['vang'] ?> ngày, tăng ca <?= e($k($cc['tang_ca'])) ?> giờ</td><td></td></tr><?php endif; ?>
    <tr><td>Lương cơ bản</td><td class="so"><?= tien($d['luong_co_ban'], false) ?></td></tr>
    <tr><td>Lương theo ngày công</td><td class="so"><?= tien($d['luong_theo_cong'], false) ?></td></tr>
    <tr><td>Phụ cấp</td><td class="so"><?= tien($d['phu_cap'], false) ?></td></tr>
    <tr><td>Thưởng, tiền tăng ca</td><td class="so"><?= tien($d['thuong'], false) ?></td></tr>
    <tr><td><strong>Tổng thu nhập</strong></td><td class="so"><strong><?= tien($d['tong_thu_nhap'], false) ?></strong></td></tr>
    <tr><td>Bảo hiểm người lao động</td><td class="so">− <?= tien($d['bh_nv'], false) ?></td></tr>
    <tr><td>Thuế thu nhập cá nhân</td><td class="so">− <?= tien($d['thue_tncn'], false) ?></td></tr>
    <tr><td>Khấu trừ khác</td><td class="so">− <?= tien($d['khau_tru_khac'], false) ?></td></tr>
    <tr><td><strong>THỰC LĨNH</strong></td><td class="so"><strong style="font-size:1.2rem"><?= tien($d['thuc_linh'], false) ?></strong></td></tr>
  </tbody></table>
  <?php if (!(int) $p['da_ghi_so']): ?><p class="chu-phu nho">Bảng lương chưa ghi sổ, số liệu có thể còn thay đổi.</p><?php endif; ?>
  <div style="display:flex;justify-content:space-between;margin-top:40px"><div style="text-align:center;width:40%">Người lập<br><br><br></div><div style="text-align:center;width:40%">Người nhận<br><br><br></div></div>
</div>
