<div class="tieu-de-trang"><div><div class="duong-dan-con"><a href="<?= e(url($goc)) ?>">Danh mục chung</a> › <a href="<?= e(url($goc . '/' . $khoa)) ?>"><?= e($dm['ten']) ?></a></div><h1><?= e($tieu_de) ?></h1></div></div>
<div class="the bieu-mau-hep">
  <?= hop_loi($loi) ?>
  <form method="post" action="<?= e(url($goc . '/' . $khoa . ($hien_tai ? '/' . $hien_tai['id'] . '/sua' : '/tao-moi'))) ?>">
    <?= csrf_input() ?>
    <?php foreach ($dm['cot'] as $c):
        if (!empty($c['chi_khi_tao']) && $hien_tai) { ?>
          <div class="truong"><label><?= e($c['ten']) ?></label><div><strong><?= e($hien_tai[$c['khoa']] ?? '') ?></strong> <span class="chu-phu nho">(không đổi được)</span></div></div>
        <?php continue; }
        $k = $c['khoa']; $gt = $v[$k] ?? ($v[$c['cot_that'] ?? $k] ?? ''); $id = 'f_' . $k;
        $bb = !empty($c['bat_buoc']) && !($k === 'ma' && !$hien_tai);
    ?>
      <?php if ($c['kieu'] === 'co'): ?>
        <div class="truong co"><input type="checkbox" id="<?= e($id) ?>" name="<?= e($k) ?>" value="1" <?= !empty($gt) ? 'checked' : '' ?>>
          <div><label for="<?= e($id) ?>"><?= e($c['ten']) ?></label><?php if (!empty($c['tro_giup'])): ?><div class="tro-giup"><?= e($c['tro_giup']) ?></div><?php endif; ?></div></div>
      <?php else: ?>
        <div class="truong"><label for="<?= e($id) ?>"><?= e($c['ten']) ?><?= !empty($c['bat_buoc']) ? ' <span class="bat-buoc">*</span>' : '' ?></label>
          <?php switch ($c['kieu']):
            case 'van_ban_dai': ?><textarea id="<?= e($id) ?>" name="<?= e($k) ?>" maxlength="<?= (int) ($c['do_dai'] ?? 500) ?>"><?= e($gt) ?></textarea><?php break;
            case 'chon': ?><select id="<?= e($id) ?>" name="<?= e($k) ?>"><option value="">— Chọn —</option><?php foreach ($c['lua_chon'] as $kv => $nh): ?><option value="<?= e($kv) ?>" <?= (string) $gt === (string) $kv ? 'selected' : '' ?>><?= e($nh) ?></option><?php endforeach; ?></select><?php break;
            case 'tham_chieu': ?><select id="<?= e($id) ?>" name="<?= e($k) ?>"><option value=""><?= e(is_string($c['cho_phep_rong'] ?? null) ? $c['cho_phep_rong'] : '— Chọn —') ?></option><?php foreach ($lua_chon[$k] ?? [] as $kv => $nh): ?><option value="<?= (int) $kv ?>" <?= (string) $gt === (string) $kv ? 'selected' : '' ?>><?= e($nh) ?></option><?php endforeach; ?></select><?php break;
            case 'mau': ?><div style="display:flex;gap:8px"><input type="color" value="<?= e($gt ?: '#7A1C2E') ?>" data-dong-bo="#<?= e($id) ?>"><input type="text" id="<?= e($id) ?>" name="<?= e($k) ?>" value="<?= e($gt ?: '#7A1C2E') ?>" maxlength="7"></div><?php break;
            case 'ngay': ?><input type="date" id="<?= e($id) ?>" name="<?= e($k) ?>" value="<?= e($gt) ?>"><?php break;
            case 'so_nguyen': case 'so_thuc': ?><input type="text" inputmode="decimal" id="<?= e($id) ?>" name="<?= e($k) ?>" value="<?= e($gt) ?>"><?php break;
            case 'mat_khau': ?><input type="password" id="<?= e($id) ?>" name="<?= e($k) ?>" autocomplete="new-password"><?php break;
            case 'email': ?><input type="email" id="<?= e($id) ?>" name="<?= e($k) ?>" value="<?= e($gt) ?>" maxlength="<?= (int) ($c['do_dai'] ?? 150) ?>"><?php break;
            default: ?><input type="text" id="<?= e($id) ?>" name="<?= e($k) ?>" value="<?= e($gt) ?>" maxlength="<?= (int) ($c['do_dai'] ?? 150) ?>"><?php
          endswitch; ?>
          <?php if (!empty($c['tro_giup'])): ?><div class="tro-giup"><?= e($c['tro_giup']) ?></div><?php endif; ?></div>
      <?php endif; ?>
    <?php endforeach; ?>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Lưu</button><a class="nut" href="<?= e(url($goc . '/' . $khoa)) ?>">Hủy</a></div>
  </form>
</div>
