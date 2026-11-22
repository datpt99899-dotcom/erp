<div class="tieu-de-trang"><div><div class="duong-dan-con">Công ty</div><h1>Dãy số chứng từ</h1></div></div>
<p class="chu-phu" style="margin-top:-6px">Số chứng từ được sinh tự động, không trùng khi nhiều người cùng tạo. Đổi tiền tố hoặc độ dài chỉ ảnh hưởng chứng từ tạo sau.</p>
<?= hop_loi($loi) ?>
<form method="post" action="<?= e(url('/cai-dat/day-so')) ?>"><?= csrf_input() ?>
  <div class="cuon-bang"><table class="bang">
    <thead><tr><th>Chứng từ</th><th>Tiền tố</th><th>Độ dài số</th><th>Đặt lại mỗi năm</th><th>Số kế tiếp</th></tr></thead>
    <tbody><?php foreach ($dong as $d): ?>
      <tr><td><?= e($d['ten']) ?></td>
        <td><input class="o-nhap" style="width:110px" type="text" name="tien_to[<?= (int) $d['id'] ?>]" value="<?= e($d['tien_to']) ?>" maxlength="10" <?= $sua ? '' : 'disabled' ?>></td>
        <td><input class="o-nhap" style="width:80px" type="number" min="3" max="10" name="do_dai[<?= (int) $d['id'] ?>]" value="<?= (int) $d['do_dai_so'] ?>" <?= $sua ? '' : 'disabled' ?>></td>
        <td><input type="checkbox" name="dat_lai[<?= (int) $d['id'] ?>]" value="1" <?= (int) $d['dat_lai_theo_nam'] ? 'checked' : '' ?> <?= $sua ? '' : 'disabled' ?>></td>
        <td class="chu-phu"><?= e($d['tien_to'] . str_pad((string) ((int) $d['so_cuoi'] + 1), (int) $d['do_dai_so'], '0', STR_PAD_LEFT)) ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
  <?php if ($sua): ?><div class="hang-nut" style="border:0"><button class="nut nut-chinh" type="submit">Lưu</button></div><?php endif; ?>
</form>
