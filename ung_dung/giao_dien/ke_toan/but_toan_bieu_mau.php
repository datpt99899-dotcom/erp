<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/ke-toan/but-toan')) ?>">Bút toán</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the"><?= hop_loi($loi) ?><form method="post" action="<?= e(url('/ke-toan/but-toan/tao-moi')) ?>"><?= csrf_input() ?>
  <div class="luoi luoi-2"><div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay']) ?>" max="<?= e(date('Y-m-d')) ?>" required></div>
    <div class="truong"><label>Diễn giải</label><input type="text" name="dien_giai" value="<?= e($v['dien_giai']) ?>" maxlength="500"></div></div>
  <table class="bang"><thead><tr><th>Tài khoản</th><th class="so">Nợ</th><th class="so">Có</th></tr></thead><tbody>
  <?php foreach ($v['dong'] as $i => $d): ?><tr><td><select name="dong[<?= $i ?>][tai_khoan_id]"><option value="">— Chọn tài khoản —</option><?php foreach ($tk as $t): ?><option value="<?= (int) $t['id'] ?>" <?= (int) $d['tai_khoan_id'] === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['ma'] . ' – ' . $t['ten']) ?></option><?php endforeach; ?></select></td>
    <td><input type="text" name="dong[<?= $i ?>][no]" value="<?= e($d['no']) ?>" inputmode="decimal" style="text-align:right"></td><td><input type="text" name="dong[<?= $i ?>][co]" value="<?= e($d['co']) ?>" inputmode="decimal" style="text-align:right"></td></tr><?php endforeach; ?></tbody></table>
  <p class="chu-phu nho">Nhập số tiền ở Nợ hoặc Có của từng dòng; tổng Nợ phải bằng tổng Có. Dòng để trống sẽ bị bỏ qua.</p>
  <div class="hang-nut"><button class="nut nut-chinh" type="submit">Ghi bút toán</button><a class="nut" href="<?= e(url('/ke-toan/but-toan')) ?>">Hủy</a></div></form></div>
