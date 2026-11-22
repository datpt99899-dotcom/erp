<?php
$sua = $b !== null;
$chon = static function (array $ds, $gt): string {
    $o = '<option value="">— Không chọn —</option>';
    foreach ($ds as $d) { $o .= '<option value="' . (int) $d['id'] . '"' . ((int) $gt === (int) $d['id'] ? ' selected' : '') . '>' . e($d['ten']) . '</option>'; }
    return $o;
};
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/mat-hang')) ?>">Mặt hàng</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep">
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($sua ? '/mat-hang/' . $b['id'] . '/sua' : '/mat-hang/tao-moi')) ?>">
    <?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Mã</label><?php if ($sua): ?><div><strong><?= e($b['ma']) ?></strong></div><?php else: ?><input type="text" name="ma" value="<?= e($v['ma'] ?? '') ?>" maxlength="30" placeholder="Để trống để tự sinh"><?php endif; ?></div>
      <div class="truong"><label>Tên <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" required maxlength="255"></div>
      <div class="truong"><label>Loại</label><select name="loai"><option value="hang_hoa" <?= ($v['loai'] ?? '') !== 'dich_vu' ? 'selected' : '' ?>>Hàng hóa</option><option value="dich_vu" <?= ($v['loai'] ?? '') === 'dich_vu' ? 'selected' : '' ?>>Dịch vụ</option></select></div>
      <div class="truong"><label>Nhóm</label><select name="nhom_id"><?= $chon($dm['nhom'], $v['nhom_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Đơn vị tính <span class="bat-buoc">*</span></label><select name="don_vi_id" required><?= $chon($dm['don_vi'], $v['don_vi_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Thuế suất</label><select name="thue_suat_id"><?= $chon($dm['thue'], $v['thue_suat_id'] ?? 0) ?></select></div>
      <div class="truong"><label>Giá bán</label><input type="text" name="gia_ban" value="<?= e($v['gia_ban'] ?? 0) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Giá mua</label><input type="text" name="gia_mua" value="<?= e($v['gia_mua'] ?? 0) ?>" inputmode="decimal"></div>
      <div class="truong o-bien-ln" style="align-self:end;padding-bottom:10px"><span class="chu-phu nho">Biên lợi nhuận gộp: <strong class="o-bien-ln-so">—</strong></span></div>
      <div class="truong"><label>Tồn tối thiểu</label><input type="text" name="ton_toi_thieu" value="<?= e($v['ton_toi_thieu'] ?? 0) ?>" inputmode="decimal"></div>
      <div class="truong"><label>Mã vạch</label><input type="text" name="ma_vach" value="<?= e($v['ma_vach'] ?? '') ?>" maxlength="50"></div>
    </div>
    <div class="truong"><label>Mô tả</label><textarea name="mo_ta" rows="3"><?= e($v['mo_ta'] ?? '') ?></textarea></div>
    <div class="truong co"><input type="checkbox" id="dh" name="dang_hoat_dong" value="1" <?= !isset($v['dang_hoat_dong']) || !empty($v['dang_hoat_dong']) ? 'checked' : '' ?>><label for="dh">Đang hoạt động</label></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url('/mat-hang')) ?>">Hủy</a></div>
  </form>
</div>
