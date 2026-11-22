<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/bang-luong/' . (int) $p['id'])) ?>"><?= e($p['so']) ?></a></div><h1>Nhập công, thưởng, khấu trừ — <?= (int) $p['thang'] ?>/<?= (int) $p['nam'] ?></h1></div></div>
<div class="the"><?= hop_loi($loi) ?>
  <form method="post" data-bang-luong data-ngay-chuan="<?= e(rtrim(rtrim((string) $p['ngay_cong_chuan'], '0'), '.')) ?>" action="<?= e(url('/bang-luong/' . (int) $p['id'] . '/sua')) ?>"><?= csrf_input() ?><input type="hidden" name="phien_ban" value="<?= (int) $p['phien_ban'] ?>">
    <div class="cuon-bang"><table class="bang"><thead><tr><th>Mã</th><th>Họ tên</th><th class="so">Lương cơ bản</th><th class="so">Phụ cấp</th><th class="so" style="width:90px">Ngày công</th><th class="so" style="width:140px">Thưởng</th><th class="so" style="width:140px">Khấu trừ khác</th></tr></thead><tbody>
    <?php foreach ($dong as $d): $k = (int) $d['id']; ?><tr><td><?= e($d['ma_nv']) ?></td><td><?= e($d['ho_ten']) ?></td><td class="so"><?= tien($d['luong_co_ban'], false) ?></td><td class="so"><?= tien($d['phu_cap'], false) ?></td>
      <td><input type="text" class="so o-ngay-cong" name="dong[<?= $k ?>][ngay_cong]" value="<?= e(rtrim(rtrim((string) $d['ngay_cong'], '0'), '.') ?: '0') ?>" inputmode="decimal"></td>
      <td><input type="text" class="so o-thuong" name="dong[<?= $k ?>][thuong]" value="<?= e(rtrim(rtrim((string) $d['thuong'], '0'), '.') ?: '0') ?>" inputmode="decimal"></td>
      <td><input type="text" class="so o-kt" name="dong[<?= $k ?>][khau_tru_khac]" value="<?= e(rtrim(rtrim((string) $d['khau_tru_khac'], '0'), '.') ?: '0') ?>" inputmode="decimal"></td></tr>
    <?php endforeach; ?></tbody><tfoot><tr><th colspan="4">Tổng cộng (<?= count($dong) ?> nhân viên)</th><th class="so o-tong-cong">0</th><th class="so o-tong-thuong">0</th><th class="so o-tong-kt">0</th></tr></tfoot></table></div>
    <div class="truong"><label>Ghi chú</label><input type="text" name="ghi_chu" value="<?= e($p['ghi_chu'] ?? '') ?>" maxlength="500"></div>
    <p class="chu-phu nho">Ngày công chuẩn của bảng này: <?= e(rtrim(rtrim((string) $p['ngay_cong_chuan'], '0'), '.')) ?>. Bảo hiểm, thuế TNCN và thực lĩnh được tính lại khi lưu. Ô ngày công chuyển <b style="color:#B3261E">đỏ</b> khi vượt ngày công chuẩn (kiểm tra lại hoặc dùng cho trường hợp tăng ca).</p>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu và tính lại</button><a class="nut" href="<?= e(url('/bang-luong/' . (int) $p['id'])) ?>">Hủy</a></div>
  </form></div>
