<?php
$sua = $b !== null;
$dong = array_values((array) ($v['dong'] ?? []));
$ngoai = !empty($v['tien_te_id']);
$hang = static function (int|string $i, array $l = []) use ($ngoai): string {
    $ten = isset($l['ma_mat_hang']) ? $l['ma_mat_hang'] . ' — ' . $l['ten_mat_hang'] : '';
    $thue = (float) ($l['thue_gtgt'] ?? 0);
    return '<tr data-thue="' . e($thue) . '">'
      . '<td><input type="text" class="o-mat-hang" list="dl-mat-hang" value="' . e($ten) . '" placeholder="Gõ mã hoặc tên mặt hàng" autocomplete="off">'
      . '<input type="hidden" name="dong[' . $i . '][mat_hang_id]" value="' . e($l['mat_hang_id'] ?? '') . '"><input type="hidden" name="dong[' . $i . '][mo_ta]" value="' . e($l['mo_ta'] ?? '') . '"></td>'
      . '<td class="o-dvt">' . e($l['ten_don_vi'] ?? '') . '</td>'
      . '<td><input type="text" class="so o-sl" name="dong[' . $i . '][so_luong]" value="' . e(isset($l['so_luong']) ? rtrim(rtrim((string) $l['so_luong'], '0'), '.') : '1') . '" inputmode="decimal"></td>'
      . '<td><input type="text" class="so o-gia" name="dong[' . $i . '][don_gia]" value="' . e(isset($l['don_gia']) ? rtrim(rtrim((string) (($ngoai && isset($l['don_gia_ngoai_te'])) ? $l['don_gia_ngoai_te'] : $l['don_gia']), '0'), '.') : '0') . '" inputmode="decimal"></td>'
      . '<td><input type="text" class="so o-ck" name="dong[' . $i . '][chiet_khau_phan_tram]" value="' . e(isset($l['chiet_khau_phan_tram']) ? rtrim(rtrim((string) $l['chiet_khau_phan_tram'], '0'), '.') : '0') . '" inputmode="decimal"></td>'
      . '<td class="so o-thue">' . e(rtrim(rtrim((string) $thue, '0'), '.') ?: '0') . '%</td>'
      . '<td class="so o-tien">0</td>'
      . '<td><button type="button" class="nut nut-nho" data-xoa-dong>Xóa</button></td></tr>';
};
if (!$dong) { $dong = [[]]; }
?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/don-hang-khach')) ?>">Đơn hàng của khách</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the">
  <?= hop_loi($loi) ?>
  <form method="post" data-don-hang action="<?= e(url($sua ? '/don-hang-khach/' . $b['id'] . '/sua' : '/don-hang-khach/tao-moi')) ?>">
    <?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php endif; ?>
    <div class="luoi luoi-3">
      <div class="truong"><label>Khách hàng <span class="bat-buoc">*</span></label>
        <input type="text" class="o-khach-hang" list="dl-khach-hang" value="<?= e($v['ten_khach'] ?? '') ?>" placeholder="Gõ tên, mã, MST khách hàng" autocomplete="off" required>
        <div class="o-cong-no-nhanh nho chu-phu" style="margin-top:4px"></div>
        <input type="hidden" name="khach_hang_id" value="<?= e($v['khach_hang_id'] ?? '') ?>"></div>
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required>
        <?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Loại đơn</label><select name="dang_don_hang"><option value="thuong_mai" <?= ($v['dang_don_hang'] ?? '') !== 'san_xuat_rieng' ? 'selected' : '' ?>>Thương mại</option><option value="san_xuat_rieng" <?= ($v['dang_don_hang'] ?? '') === 'san_xuat_rieng' ? 'selected' : '' ?>>Sản xuất riêng</option></select></div>
      <div class="truong"><label>Kho xuất</label><select name="kho_id"><option value="">— Không chọn —</option><?php foreach ($kho as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['kho_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Giao dự kiến</label><input type="date" name="ngay_giao_du_kien" value="<?= e($v['ngay_giao_du_kien'] ?? '') ?>"></div>
      <div class="truong"><label>Điều khoản thanh toán</label><select name="dieu_khoan_id" class="o-dieu-khoan"><option value="">— Không chọn —</option><?php foreach ($dieu_khoan as $k): ?><option value="<?= (int) $k['id'] ?>" data-ngay="<?= (int) $k['so_ngay'] ?>" <?= (int) ($v['dieu_khoan_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Hạn thanh toán (ngày)</label><input type="number" name="han_thanh_toan_ngay" class="o-han" min="0" max="365" value="<?= e($v['han_thanh_toan_ngay'] ?? 0) ?>"></div>
      <div class="truong"><label>Người phụ trách</label><select name="nguoi_phu_trach_id"><?php foreach ($nguoi as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($v['nguoi_phu_trach_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['ho_ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Tiền tệ</label><select name="tien_te_id" class="o-tien-te"><option value="">VND (tiền gốc)</option><?php foreach ($tien_te as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['tien_te_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ma']) ?> – <?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong o-ty-gia-o" <?= empty($v['tien_te_id']) ? 'style="display:none"' : '' ?>><label>Tỷ giá (VND/1 ngoại tệ)</label><input type="text" name="ty_gia" class="o-ty-gia" <?= empty($v['tien_te_id']) ? '' : 'data-tay="1"' ?> inputmode="decimal" value="<?= e(!empty($v['tien_te_id']) ? rtrim(rtrim((string) ($v['ty_gia'] ?? ''), '0'), '.') : '') ?>"><span class="chu-phu nho">Đơn giá ở bảng dưới nhập bằng ngoại tệ.</span></div>
    </div>
    <datalist id="dl-khach-hang"></datalist><datalist id="dl-mat-hang"></datalist>
    <h3>Dòng hàng</h3>
    <div class="cuon-bang"><table class="bang" id="bang-dong" data-chi-so="<?= count($dong) ?>">
      <thead><tr><th style="min-width:260px">Mặt hàng</th><th>ĐVT</th><th class="so">Số lượng</th><th class="so">Đơn giá</th><th class="so">CK %</th><th class="so">Thuế</th><th class="so">Thành tiền</th><th></th></tr></thead>
      <tbody><?php foreach ($dong as $i => $l) { echo $hang($i, $l); } ?></tbody></table></div>
    <template id="mau-dong"><?= $hang("__i__") ?></template>
    <p><button type="button" class="nut nut-nho" data-them-dong="#bang-dong" data-mau="#mau-dong">+ Thêm dòng</button></p>
    <table class="bang tong-don"><tbody>
      <tr><td>Tiền hàng</td><td class="so" id="tong-hang">0</td></tr><tr><td>Chiết khấu</td><td class="so" id="tong-ck">0</td></tr>
      <tr><td>Thuế GTGT</td><td class="so" id="tong-thue">0</td></tr><tr><td><strong>Tổng thanh toán</strong></td><td class="so"><strong id="tong-tt">0</strong></td></tr>
      <tr class="o-vnd-hang" style="display:none"><td>Quy đổi ra VND (tạm tính)</td><td class="so" id="tong-vnd">0</td></tr>
    </tbody></table>
    <p class="chu-phu nho">Số tiền trên chỉ để xem nhanh. Khi lưu, hệ thống tính lại theo giá và thuế trong danh mục.</p>
    <div class="truong"><label>Ghi chú</label><textarea name="ghi_chu" rows="2"><?= e($v['ghi_chu'] ?? '') ?></textarea></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/don-hang-khach/' . $b['id'] : '/don-hang-khach')) ?>">Hủy</a></div>
  </form>
</div>
