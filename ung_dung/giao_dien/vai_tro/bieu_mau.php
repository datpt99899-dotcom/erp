<?php $sua = $b !== null; $la_qt = $sua && (int) $b['la_quan_tri'] === 1; ?>
<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url('/vai-tro')) ?>">Vai trò và quyền</a></div><h1><?= e($tieu_de) ?></h1></div></div>
<form method="post" action="<?= e(url($sua ? '/vai-tro/' . $b['id'] . '/sua' : '/vai-tro/tao-moi')) ?>">
  <?= csrf_input() ?>
  <div class="the bieu-mau-hep">
    <?= hop_loi($loi) ?>
    <?php if ($la_qt): ?><div class="thong-bao-hop thong-tin">Vai trò quản trị công ty luôn có đủ mọi quyền, kể cả quyền mới của các chức năng sau này. Không thể sửa hoặc xóa vai trò này.</div><?php endif; ?>
    <div class="truong"><label>Tên vai trò <span class="bat-buoc">*</span></label><input type="text" name="ten" value="<?= e($v['ten'] ?? '') ?>" required <?= $la_qt ? 'disabled' : '' ?>></div>
    <div class="truong"><label>Mô tả</label><input type="text" name="mo_ta" value="<?= e($v['mo_ta'] ?? '') ?>" <?= $la_qt ? 'disabled' : '' ?>></div>
    <div class="truong"><label>Phạm vi dữ liệu <span class="bat-buoc">*</span></label>
      <select name="pham_vi_du_lieu" <?= $la_qt ? 'disabled' : '' ?>>
        <?php foreach (['cua_minh' => 'Chỉ dữ liệu do mình tạo hoặc phụ trách', 'chi_nhanh' => 'Dữ liệu của các chi nhánh mình làm việc', 'tat_ca' => 'Toàn bộ dữ liệu công ty'] as $kv => $nh): ?>
          <option value="<?= e($kv) ?>" <?= ($v['pham_vi_du_lieu'] ?? '') === $kv ? 'selected' : '' ?>><?= e($nh) ?></option>
        <?php endforeach; ?>
      </select></div>
    <?php if (!$sua): ?>
      <div class="truong"><label>Sao chép quyền từ vai trò</label><select name="sao_chep_tu"><option value="0">Không sao chép (bắt đầu từ trống)</option><?php foreach ($ds_mau as $m): ?><option value="<?= (int) $m['id'] ?>"><?= e($m['ten']) ?></option><?php endforeach; ?></select></div>
    <?php endif; ?>
  </div>
  <?php if ($mau_quyen !== null): ?>
    <h2 style="margin:6px 0 10px">Quyền của vai trò</h2>
    <?php if ($co_the_sua_quyen && ($quyen_cua_toi ?? null) !== null): ?><p class="chu-phu nho">Bạn chỉ có thể trao những quyền mà chính bạn đang có (các ô khác bị khóa).</p><?php endif; ?>
    <?php foreach ($mau_quyen as $nhom => $phan_he): ?>
      <div class="nhom-quyen" data-nhom-chon>
        <h3><?= e($nhom) ?></h3>
        <div class="cuon-bang" style="border-radius:0 0 8px 8px"><table class="bang"><tbody>
          <?php foreach ($phan_he as $ma_ph => $ph): ?>
            <tr><td style="width:34%"><?= e($ph['ten']) ?></td>
              <td><div class="o-quyen">
                <?php foreach ($ph['hanh_dong'] as $ma => $nhan):
                    $co = $la_qt || !empty($quyen_co[$ma]);
                    $khoa_o = !$co_the_sua_quyen || (($quyen_cua_toi ?? null) !== null && !isset($quyen_cua_toi[$ma])); ?>
                  <label><input type="checkbox" name="quyen[]" value="<?= e($ma) ?>" <?= $co ? 'checked' : '' ?> <?= $khoa_o ? 'disabled' : '' ?>> <?= e($nhan) ?></label>
                <?php endforeach; ?>
              </div></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
  <div class="hang-nut" style="border:0">
    <?php if (!$la_qt && ($sua ? XacThuc::co_quyen('vai_tro.sua') : true)): ?><button class="nut nut-chinh" type="submit">Lưu</button><?php endif; ?>
    <a class="nut" href="<?= e(url('/vai-tro')) ?>">Quay lại</a>
  </div>
</form>
