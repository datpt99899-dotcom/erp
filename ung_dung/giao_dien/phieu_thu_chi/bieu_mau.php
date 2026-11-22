<?php $sua = $b !== null; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/phieu-thu-chi')) ?>">Phiếu thu, phiếu chi</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep"><?= hop_loi($loi) ?>
  <form method="post" data-phieu-tc action="<?= e(url($sua ? '/phieu-thu-chi/' . $b['id'] . '/sua' : '/phieu-thu-chi/tao-moi')) ?>"><?= csrf_input() ?>
    <?php if ($sua): ?><input type="hidden" name="phien_ban" value="<?= (int) $b['phien_ban'] ?>"><?php else: ?><input type="hidden" name="loai" value="<?= e($loai) ?>"><?php endif; ?>
    <input type="hidden" name="don_hang_id" value="<?= e($v['don_hang_id'] ?? '') ?>"><input type="hidden" name="don_dat_ncc_id" value="<?= e($v['don_dat_ncc_id'] ?? '') ?>">
    <?php $co_don = !empty($v['don_hang_id']) || !empty($v['don_dat_ncc_id']); ?>
    <?php if (!empty($v['don_dat_ncc_id'])): ?><p class="chu-phu">Trả tiền cho đơn đặt NCC <strong><?= e($v['so_don'] ?? '') ?></strong> (nhà cung cấp cố định theo đơn).</p><?php endif; ?>
    <?php if (!empty($v['don_hang_id'])): ?><p class="chu-phu">Thu cho đơn hàng <strong><?= e($v['so_don'] ?? '') ?></strong> (khách hàng cố định theo đơn).</p><?php endif; ?>
    <div class="luoi luoi-2">
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e($v['ngay'] ?? date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Tiền tệ</label><select name="tien_te_id" class="o-tien-te"><option value="">VND (tiền gốc)</option><?php foreach ($tien_te as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['tien_te_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ma']) ?> – <?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong o-ty-gia-o" <?= empty($v['tien_te_id']) ? 'style="display:none"' : '' ?>><label>Tỷ giá thực tế (VND/1 ngoại tệ)</label><input type="text" name="ty_gia" class="o-ty-gia" <?= empty($v['tien_te_id']) ? '' : 'data-tay="1"' ?> inputmode="decimal" value="<?= e(!empty($v['tien_te_id']) ? rtrim(rtrim((string) ($v['ty_gia'] ?? ''), '0'), '.') : '') ?>"></div>
      <div class="truong o-ngoai-te-o" <?= empty($v['tien_te_id']) ? 'style="display:none"' : '' ?>><label>Số tiền ngoại tệ</label><input type="text" name="so_tien_ngoai_te" class="o-ngoai-te" inputmode="decimal" value="<?= e(!empty($v['tien_te_id']) ? rtrim(rtrim((string) ($v['so_tien_ngoai_te'] ?? ''), '0'), '.') : '') ?>"></div>
      <div class="truong"><label>Số tiền VND <span class="bat-buoc">*</span></label><input type="text" name="so_tien" class="o-vnd" value="<?= e($v['so_tien'] ?? '') ?>" inputmode="decimal" <?= empty($v['tien_te_id']) ? 'required' : 'readonly' ?>><span class="chu-phu nho o-ghi-chu-vnd" <?= empty($v['tien_te_id']) ? 'style="display:none"' : '' ?>>Tự tính = ngoại tệ × tỷ giá; đây là số tiền thực vào/ra quỹ.</span></div>
      <div class="truong"><label>Tài khoản quỹ <span class="bat-buoc">*</span></label><select name="tai_khoan_id" required><option value="">— Chọn quỹ —</option><?php foreach ($quy as $q): ?><option value="<?= (int) $q['id'] ?>" <?= (int) ($v['tai_khoan_id'] ?? 0) === (int) $q['id'] ? 'selected' : '' ?>><?= e($q['ten']) ?> (<?= tien($q['so_du'], false) ?>)</option><?php endforeach; ?></select></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) ($v['chi_nhanh_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label>Lý do</label><select name="ly_do_id"><option value="">— Không chọn —</option><?php foreach ($ly_do as $l): ?><option value="<?= (int) $l['id'] ?>" <?= (int) ($v['ly_do_id'] ?? 0) === (int) $l['id'] ? 'selected' : '' ?>><?= e($l['ten']) ?></option><?php endforeach; ?></select></div>
      <div class="truong"><label><?= $loai === 'thu' ? 'Người nộp (khách hàng)' : 'Người nhận' ?></label>
        <?php if ($co_don): ?><div><strong><?= e($v['ten_doi_tac'] ?? '') ?></strong></div><input type="hidden" name="doi_tac_id" value="<?= e($v['doi_tac_id'] ?? '') ?>">
        <?php else: ?><input type="text" class="o-doi-tac" list="dl-doi-tac" value="<?= e($v['ten_doi_tac'] ?? '') ?>" placeholder="Gõ tên hoặc mã đối tác" autocomplete="off"><input type="hidden" name="doi_tac_id" value="<?= e($v['doi_tac_id'] ?? '') ?>"><datalist id="dl-doi-tac"></datalist><?php endif; ?></div>
    </div>
    <?php if (!$co_don): ?><div class="truong"><label>Ghi vào công nợ</label><select name="nhom_cong_no"><?php $nh = $v['nhom_cong_no'] ?? ($loai === 'chi' ? 'nha_cung_cap' : 'khach_hang'); ?>
      <option value="khach_hang" <?= $nh === 'khach_hang' ? 'selected' : '' ?>>Khách hàng (thu tiền hàng / hoàn tiền khách)</option><option value="nha_cung_cap" <?= $nh === 'nha_cung_cap' ? 'selected' : '' ?>>Nhà cung cấp (trả tiền hàng / NCC hoàn tiền)</option></select></div><?php endif; ?>
    <div class="truong"><label>Diễn giải</label><input type="text" name="dien_giai" value="<?= e($v['dien_giai'] ?? '') ?>" maxlength="500"></div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($sua ? '/phieu-thu-chi/' . $b['id'] : '/phieu-thu-chi')) ?>">Hủy</a></div>
  </form></div>
