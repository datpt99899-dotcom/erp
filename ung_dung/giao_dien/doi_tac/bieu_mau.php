<?php
$sua = $b !== null;
$lh = array_values((array) ($v['lien_he'] ?? $v['lh'] ?? []));
if (!$lh) { $lh = [['ho_ten' => '', 'chuc_vu' => '', 'dien_thoai' => '', 'email' => '', 'la_chinh' => 1]]; }
$nhan_chon = array_map('intval', (array) ($v['nhan'] ?? []));
$chon = static function (array $ds, $gt, string $ten_cot = 'ten'): string {
    $o = '<option value="">— Không chọn —</option>';
    foreach ($ds as $d) { $o .= '<option value="' . (int) $d['id'] . '"' . ((int) $gt === (int) $d['id'] ? ' selected' : '') . '>' . e($d[$ten_cot]) . '</option>'; }
    return $o;
};
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url($goc)) ?>"><?= e(ucfirst($ten_loai)) ?></a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep">
  <?= hop_loi($loi) ?>
  <?php if ($canh_bao): ?><div class="thong-bao-noi" data-loai="canh_bao"><strong>Có thể bị trùng với:</strong> <?= e(implode('; ', $canh_bao)) ?>. Nếu vẫn muốn lưu, bấm "Vẫn lưu".</div><?php endif; ?>
  <form method="post" action="<?= e(url($sua ? $goc . '/' . $b['id'] . '/sua' : $goc . '/tao-moi')) ?>">
    <?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <?php if ($canh_bao): ?><input type="hidden" name="xac_nhan_trung" value="1"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Mã</label>
        <?php if ($sua): ?><div><strong><?= e($b['ma']) ?></strong></div>
        <?php else: ?><input type="text" name="ma" value="<?= e($v['ma'] ?? '') ?>" maxlength="30" placeholder="Để trống để tự sinh"><?php endif; ?></div>
      <div class="truong"><label>Tên <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" required maxlength="255"></div>
      <div class="truong"><label>Tên đầy đủ (trên hóa đơn)</label><input type="text" name="ten_day_du" value="<?= e($v['ten_day_du'] ?? '') ?>" maxlength="255"></div>
      <div class="truong"><label>Mã số thuế</label><input type="text" name="ma_so_thue" value="<?= e($v['ma_so_thue'] ?? '') ?>" maxlength="14" inputmode="numeric"></div>
      <div class="truong"><label>Điện thoại</label><input type="text" name="dien_thoai" value="<?= e($v['dien_thoai'] ?? '') ?>"></div>
      <div class="truong"><label>Email</label><input type="email" name="email" value="<?= e($v['email'] ?? '') ?>"></div>
      <div class="truong"><label>Website</label><input type="text" name="website" value="<?= e($v['website'] ?? '') ?>"></div>
      <div class="truong"><label>Người phụ trách</label><select name="nguoi_phu_trach_id"><?= $chon($dm['nguoi'], $v['nguoi_phu_trach_id'] ?? 0, 'ho_ten') ?></select></div>
    </div>
    <div class="truong"><label>Địa chỉ</label><input type="text" name="dia_chi" value="<?= e($v['dia_chi'] ?? '') ?>"></div>
    <div class="truong"><span class="nhan-truong">Loại đối tác</span><div class="chon-nhieu">
      <label><input type="checkbox" name="la_khach_hang" value="1" <?= $loai === 'khach_hang' || !empty($v['la_khach_hang']) ? 'checked' : '' ?> <?= $loai === 'khach_hang' ? 'disabled' : '' ?>> Khách hàng</label>
      <label><input type="checkbox" name="la_nha_cung_cap" value="1" <?= $loai === 'nha_cung_cap' || !empty($v['la_nha_cung_cap']) ? 'checked' : '' ?> <?= $loai === 'nha_cung_cap' ? 'disabled' : '' ?>> Nhà cung cấp</label>
      <label><input type="checkbox" name="la_doi_tac_khac" value="1" <?= !empty($v['la_doi_tac_khac']) ? 'checked' : '' ?>> Đối tác khác</label></div></div>
    <div class="luoi luoi-2">
      <div class="truong"><label>Nhóm</label><select name="nhom_id"><?= $chon($dm['nhom'], $v['nhom_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Phân khúc</label><select name="phan_khuc_id"><?= $chon($dm['phan_khuc'], $v['phan_khuc_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Nguồn</label><select name="nguon_id"><?= $chon($dm['nguon'], $v['nguon_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Điều khoản thanh toán</label><select name="dieu_khoan_id"><?= $chon($dm['dieu_khoan'], $v['dieu_khoan_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Hạn thanh toán (ngày)</label><input type="number" name="han_thanh_toan_ngay" min="0" max="365" value="<?= e($v['han_thanh_toan_ngay'] ?? 0) ?>"></div>
      <div class="truong"><label>Hạn mức công nợ</label><input type="text" name="han_muc_cong_no" value="<?= e($v['han_muc_cong_no'] ?? 0) ?>" inputmode="decimal"></div>
    </div>
    <div class="truong"><span class="nhan-truong">Nhãn</span><div class="chon-nhieu">
      <?php foreach ($dm['nhan'] as $n): ?><label><input type="checkbox" name="nhan[]" value="<?= (int) $n['id'] ?>" <?= in_array((int) $n['id'], $nhan_chon, true) ? 'checked' : '' ?>> <?= e($n['ten']) ?></label><?php endforeach; ?></div></div>
    <div class="truong"><label>Ghi chú</label><textarea name="ghi_chu" rows="3"><?= e($v['ghi_chu'] ?? '') ?></textarea></div>

    <h3>Người liên hệ</h3>
    <div class="cuon-bang"><table class="bang" id="bang-lien-he" data-bang-dong data-chi-so="<?= count($lh) ?>">
      <thead><tr><th>Họ tên</th><th>Chức vụ</th><th>Điện thoại</th><th>Email</th><th>Chính</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($lh as $i => $d): ?>
        <tr>
          <td><input type="text" name="lh[<?= $i ?>][ho_ten]" value="<?= e($d['ho_ten'] ?? '') ?>"></td>
          <td><input type="text" name="lh[<?= $i ?>][chuc_vu]" value="<?= e($d['chuc_vu'] ?? '') ?>"></td>
          <td><input type="text" name="lh[<?= $i ?>][dien_thoai]" value="<?= e($d['dien_thoai'] ?? '') ?>"></td>
          <td><input type="email" name="lh[<?= $i ?>][email]" value="<?= e($d['email'] ?? '') ?>"></td>
          <td><input type="radio" name="lh_chinh" value="<?= $i ?>" data-lh-chinh <?= !empty($d['la_chinh']) ? 'checked' : '' ?>>"></td>
          <td><button type="button" class="nut nut-nho" data-xoa-dong>Xóa</button></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
    <template id="mau-lien-he"><tr>
      <td><input type="text" name="lh[__i__][ho_ten]"></td><td><input type="text" name="lh[__i__][chuc_vu]"></td>
      <td><input type="text" name="lh[__i__][dien_thoai]"></td><td><input type="email" name="lh[__i__][email]"></td>
      <td><input type="radio" name="lh_chinh" value="__i__" data-lh-chinh></td>
      <td><button type="button" class="nut nut-nho" data-xoa-dong>Xóa</button></td></tr></template>
    <p><button type="button" class="nut nut-nho" data-them-dong="#bang-lien-he" data-mau="#mau-lien-he">+ Thêm người liên hệ</button></p>

    <div class="truong co"><input type="checkbox" id="dh" name="dang_hoat_dong" value="1" <?= !isset($v['dang_hoat_dong']) || !empty($v['dang_hoat_dong']) ? 'checked' : '' ?>><label for="dh">Đang hoạt động</label></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit"><?= $canh_bao ? 'Vẫn lưu' : 'Lưu' ?></button><a class="nut" href="<?= e(url($goc)) ?>">Hủy</a></div>
  </form>
</div>
