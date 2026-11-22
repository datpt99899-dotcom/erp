<?php $n = static fn(float $x): string => tien($x, false); ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con">Nộp thuế</div><h1>Tờ khai thuế <?= $loai_ky === 'quy' ? 'quý ' . (int) $ky : 'tháng ' . (int) $ky ?>/<?= (int) $nam ?></h1></div>
  <?php if (XacThuc::co_quyen('nop_thue.xuat')): ?><a class="nut nut-nho" download href="<?= e(url('/to-khai-thue?' . http_build_query(['nam' => $nam, 'loai_ky' => $loai_ky, 'ky' => $ky, 'xuat' => 1]))) ?>">Xuất Excel</a><?php endif; ?></div>
<div class="the"><form method="get" action="<?= e(url('/to-khai-thue')) ?>" class="hang-nut" data-tu-gui>
  <select name="loai_ky"><option value="thang" <?= $loai_ky === 'thang' ? 'selected' : '' ?>>Theo tháng</option><option value="quy" <?= $loai_ky === 'quy' ? 'selected' : '' ?>>Theo quý</option></select>
  <input type="number" name="ky" min="1" max="12" value="<?= (int) $ky ?>" style="width:80px" title="Tháng hoặc quý"> <input type="number" name="nam" min="2000" max="2100" value="<?= (int) $nam ?>" style="width:100px">
  <button class="nut nut-nho nut-chinh" type="submit">Xem</button></form>
  <p class="chu-phu nho">Kỳ từ <?= e(ngay($kq['tu'])) ?> đến <?= e(ngay($kq['den'])) ?>. Đầu ra: đơn bán đã xác nhận (theo ngày đơn) trừ hàng khách trả đã ghi sổ. Đầu vào: hóa đơn nhận hàng đã ghi sổ trừ hàng trả NCC đã ghi sổ.</p>
  <h3>Thuế GTGT</h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Chỉ tiêu</th><th class="so">Số chứng từ</th><th class="so">Giá trị chưa thuế</th><th class="so">Thuế GTGT</th></tr></thead><tbody>
    <tr><td>Hàng bán ra (đơn bán)</td><td class="so"><?= (int) $kq['ban']['so'] ?></td><td class="so"><?= $n($kq['ban']['tien']) ?></td><td class="so"><?= $n($kq['ban']['thue']) ?></td></tr>
    <tr><td>Trừ: hàng khách trả lại</td><td class="so"><?= (int) $kq['khach_tra']['so'] ?></td><td class="so"><?= $n($kq['khach_tra']['tien']) ?></td><td class="so"><?= $n($kq['khach_tra']['thue']) ?></td></tr>
    <tr><td><strong>Thuế GTGT đầu ra</strong></td><td></td><td class="so"><strong><?= $n($kq['ra']['tien']) ?></strong></td><td class="so"><strong><?= $n($kq['ra']['thue']) ?></strong></td></tr>
    <tr><td>Hàng mua vào (hóa đơn nhận hàng)</td><td class="so"><?= (int) $kq['mua']['so'] ?></td><td class="so"><?= $n($kq['mua']['tien']) ?></td><td class="so"><?= $n($kq['mua']['thue']) ?></td></tr>
    <tr><td>Trừ: hàng trả nhà cung cấp</td><td class="so"><?= (int) $kq['ncc_tra']['so'] ?></td><td class="so"><?= $n($kq['ncc_tra']['tien']) ?></td><td class="so"><?= $n($kq['ncc_tra']['thue']) ?></td></tr>
    <tr><td><strong>Thuế GTGT đầu vào được khấu trừ</strong></td><td></td><td class="so"><strong><?= $n($kq['vao']['tien']) ?></strong></td><td class="so"><strong><?= $n($kq['vao']['thue']) ?></strong></td></tr>
    <tr><td><strong>Thuế GTGT phải nộp</strong></td><td></td><td></td><td class="so" style="font-size:1.1rem"><strong><?= $n($kq['gtgt_phai_nop']) ?></strong></td></tr>
    <tr><td>Thuế GTGT còn được khấu trừ chuyển kỳ sau</td><td></td><td></td><td class="so"><?= $n($kq['gtgt_con_khau_tru']) ?></td></tr>
    <tr><td class="chu-phu">Đối chiếu: hóa đơn GTGT đã phát hành trong kỳ</td><td class="so"><?= (int) $kq['hd_so'] ?></td><td></td><td class="so"><?= $n($kq['hd_thue']) ?></td></tr>
  </tbody></table></div>
  <h3>Phân tích theo thuế suất</h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Thuế suất</th><th class="so">Doanh thu chưa thuế</th><th class="so">Thuế đầu ra</th><th class="so">Mua vào chưa thuế</th><th class="so">Thuế đầu vào</th></tr></thead><tbody>
  <?php foreach ($kq['theo_ts'] as $ts => $d): ?><tr><td><?= e($ts) ?>%</td><td class="so"><?= $n($d['ra_tien']) ?></td><td class="so"><?= $n($d['ra_thue']) ?></td><td class="so"><?= $n($d['vao_tien']) ?></td><td class="so"><?= $n($d['vao_thue']) ?></td></tr>
  <?php endforeach; if (!$kq['theo_ts']): ?><tr><td colspan="5" class="rong-trong">Không có phát sinh trong kỳ.</td></tr><?php endif; ?></tbody></table></div>
  <p class="chu-phu nho">Thuế đầu ra theo thuế suất tính lại từ từng dòng đơn bán nên có thể lệch vài đồng làm tròn so với tổng ở trên.</p>
  <h3>Đã nộp và còn phải nộp trong kỳ</h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Loại thuế</th><th class="so">Phải nộp theo số liệu</th><th class="so">Đã nộp (phiếu chi đã ghi sổ)</th><th class="so">Còn phải nộp</th><th></th></tr></thead><tbody>
  <?php foreach ([['gtgt', $kq['gtgt_phai_nop']], ['tncn', $kq['tncn']]] as [$l, $pn]): $con = max(0.0, $pn - $kq['da_nop'][$l]); ?>
    <tr><td><?= e($LOAI[$l]) ?><?= $l === 'tncn' ? ' <span class="chu-phu nho">(khấu trừ từ bảng lương đã ghi sổ)</span>' : '' ?></td><td class="so"><?= $n($pn) ?></td><td class="so"><?= $n($kq['da_nop'][$l]) ?></td><td class="so"><strong><?= $n($con) ?></strong></td>
      <td><?php if ($con > 0 && XacThuc::co_quyen('nop_thue.tao')): ?><a class="nut nut-nho" href="<?= e(url('/nop-thue/tao-moi?' . http_build_query(['loai_thue' => $l, 'nam' => $nam, 'thang' => $loai_ky === 'quy' ? $ky * 3 : $ky]))) ?>">Lập khoản nộp</a><?php endif; ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <p class="chu-phu nho">Số liệu tổng hợp để đối chiếu và lập tờ khai trên hệ thống thuế điện tử; bảng phân tích theo thuế suất ở trên dùng để điền các chỉ tiêu theo thuế suất.</p></div>
