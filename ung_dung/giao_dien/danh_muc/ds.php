<?php
$ngung = in_array('ngung', $dm['tinh_nang'] ?? [], true);
$thu_tu = in_array('thu_tu', $dm['tinh_nang'] ?? [], true);
$cay = in_array('cay', $dm['tinh_nang'] ?? [], true);
$ten_cot = $dm['cot_ten'] ?? 'ten';
$cot_hien = array_values(array_filter($dm['cot'], static fn(array $c): bool => ($c['hien_danh_sach'] ?? true) && ($c['kieu'] ?? '') !== 'mat_khau'));
$nhan_hd = $dm['nhan_hoat_dong'] ?? 'Đang dùng';
$ve = static function (array $c, array $d) use ($nhan_ref): string {
    $gt = $d[$c['khoa']] ?? null;
    if ($gt === null || $gt === '') {
        return '<span class="chu-phu">—</span>';
    }
    return match ($c['kieu']) {
        'co' => (int) $gt ? bieu_tuong('tick', 16, 'text-xanh') : '<span class="chu-phu">—</span>',
        'chon' => e($c['lua_chon'][$gt] ?? $gt),
        'tham_chieu' => e($nhan_ref[$c['khoa']][(int) $gt] ?? '#' . $gt),
        'mau' => '<span class="o-mau" style="background:' . e($gt) . '"></span> ' . e($gt),
        'ngay' => e(ngay((string) $gt)),
        'so_thuc' => e(so_luong($gt, 2)),
        'van_ban_dai' => e(mb_strimwidth((string) $gt, 0, 80, '…')),
        default => e($gt),
    };
};
?>
<div class="tieu-de-trang">
  <div><div class="duong-dan-con"><a href="<?= e(url($goc)) ?>">Danh mục chung</a> › <?= e($dm['nhom']) ?></div><h1><?= e($dm['ten']) ?></h1></div>
  <?php if ($dung['tao']): ?><a class="nut nut-chinh" href="<?= e(url($goc . '/' . $khoa . '/tao-moi')) ?>"><?= bieu_tuong('them', 17) ?>Thêm mới</a><?php endif; ?>
</div>
<div class="bo-cuc-ds">
  <div class="chinh">
    <div class="cuon-bang">
      <table class="bang">
        <thead><tr>
          <?php foreach ($cot_hien as $c): ?><th><?= e($c['ten']) ?></th><?php endforeach; ?>
          <?php if ($ngung): ?><th>Trạng thái</th><?php endif; ?>
          <th></th>
        </tr></thead>
        <tbody>
        <?php foreach ($dong as $i => $d): $dang = !$ngung || (int) $d['dang_hoat_dong'] === 1; ?>
          <tr class="<?= $dang ? '' : 'da-ngung' ?>">
            <?php foreach ($cot_hien as $k => $c): ?>
              <td><?php if ($k === 0 && $cay): ?><span style="display:inline-block;width:<?= (int) ($d['_sau'] ?? 0) * 18 ?>px"></span><?= ($d['_sau'] ?? 0) ? '└ ' : '' ?><?php endif; ?>
                <?= $k === 0 && !empty($d['la_he_thong']) ? $ve($c, $d) . ' ' . huy_hieu('Hệ thống', 'xam') : $ve($c, $d) ?>
                <?php if ($k === 0 && !empty($d['la_chinh'])): ?> <?= huy_hieu('Chính', 'xanh') ?><?php endif; ?>
                <?php if ($k === 0 && !empty($d['la_mac_dinh'])): ?> <?= huy_hieu('Mặc định', 'xanh') ?><?php endif; ?></td>
            <?php endforeach; ?>
            <?php if ($ngung): ?><td><?= cham_trang_thai($dang, $nhan_hd) ?></td><?php endif; ?>
            <td class="hanh-dong">
              <?php if ($thu_tu && $dung['sua'] && $q === '' && !$cay): ?>
                <?= nut_post($goc . '/' . $khoa . '/' . $d['id'] . '/thu-tu', '▲', 'nut nut-nho', null, ['huong' => 'len']) ?>
                <?= nut_post($goc . '/' . $khoa . '/' . $d['id'] . '/thu-tu', '▼', 'nut nut-nho', null, ['huong' => 'xuong']) ?>
              <?php endif; ?>
              <?php if ($dung['sua']): ?><a class="nut nut-nho" href="<?= e(url($goc . '/' . $khoa . '/' . $d['id'] . '/sua')) ?>">Sửa</a><?php endif; ?>
              <?php if ($ngung && $dung['sua'] && empty($d['la_chinh']) && empty($d['la_mac_dinh'])): ?>
                <?= nut_post($goc . '/' . $khoa . '/' . $d['id'] . '/ngung', $dang ? 'Ngừng dùng' : 'Dùng lại', 'nut nut-nho', $dang ? 'Ngừng dùng "' . ($d[$ten_cot] ?? '') . '"? Dữ liệu cũ vẫn giữ, nhưng không chọn được cho dữ liệu mới.' : null) ?>
              <?php endif; ?>
              <?php if ($dung['xoa'] && !$he_thong && !empty($dm['dang_dung']) && empty($d['la_he_thong']) && empty($d['la_chinh']) && count($dong) > 1): ?>
                <details style="display:inline-block;position:relative"><summary class="nut nut-nho" style="list-style:none;display:inline-flex">Gộp</summary>
                  <form method="post" action="<?= e(url($goc . '/' . $khoa . '/' . $d['id'] . '/gop')) ?>" data-xac-nhan="Gộp mục này vào mục được chọn? Mọi dữ liệu đang dùng mục này sẽ chuyển sang mục kia và mục này bị xóa." style="position:absolute;right:0;z-index:5;background:#fff;border:1px solid var(--vien);border-radius:8px;padding:10px;box-shadow:var(--bong);width:240px;text-align:left">
                    <?= csrf_input() ?>
                    <label class="nho">Gộp vào</label>
                    <select name="dich_id" class="o-nhap" required>
                      <?php foreach ($dong as $o): if ((int) $o['id'] !== (int) $d['id']): ?><option value="<?= (int) $o['id'] ?>"><?= e($o[$ten_cot] ?? '') ?></option><?php endif; endforeach; ?>
                    </select>
                    <button class="nut nut-nho nut-do" style="margin-top:8px" type="submit">Gộp</button>
                  </form>
                </details>
              <?php endif; ?>
              <?php if ($dung['xoa'] && empty($d['la_he_thong']) && empty($d['la_chinh'])): ?>
                <?= nut_post($goc . '/' . $khoa . '/' . $d['id'] . '/xoa', 'Xóa', 'nut nut-nho nut-nguy-hiem', 'Xóa "' . ($d[$ten_cot] ?? '') . '"? Thao tác này không hoàn tác được.') ?>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$dong): ?><tr><td colspan="<?= count($cot_hien) + 2 ?>" class="rong-trong"><?= $tong === 0 ? 'Chưa có mục nào. Bấm "Thêm mới" để tạo.' : 'Không có mục phù hợp bộ lọc.' ?></td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <?= phan_trang_html($pt) ?>
  </div>
  <aside class="bo-loc">
    <h3>Lọc</h3>
    <form method="get" action="<?= e(url($goc . '/' . $khoa)) ?>" data-tu-gui>
      <div class="truong"><label>Tìm theo mã hoặc tên</label><input type="text" name="q" value="<?= e($q) ?>" placeholder="Nhập rồi Enter"></div>
      <?php if ($ngung): ?>
        <div class="truong"><label>Trạng thái</label>
          <select name="tt"><option value="dang_dung" <?= $tt === 'dang_dung' ? 'selected' : '' ?>><?= e($nhan_hd) ?></option><option value="ngung" <?= $tt === 'ngung' ? 'selected' : '' ?>>Đã ngừng</option><option value="tat_ca" <?= $tt === 'tat_ca' ? 'selected' : '' ?>>Tất cả</option></select></div>
      <?php endif; ?>
      <a class="nut nut-nho" href="<?= e(url($goc . '/' . $khoa)) ?>">Xóa lọc</a>
    </form>
  </aside>
</div>
