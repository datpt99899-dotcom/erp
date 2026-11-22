<?php
$loai_o = static function (array $c, array $l): string {
    $v = $l[$c[1]] ?? '';
    return match ($c[2]) {
        'sl' => '<td class="r">' . e($v === null ? '' : so_luong($v, 3)) . '</td>',
        'tien' => '<td class="r">' . e(tien($v, false)) . '</td>',
        'so' => '<td class="r">' . e(so_luong($v)) . '</td>',
        'mh' => '<td>' . e($v) . ' <small>' . e($l['ma_mat_hang'] ?? '') . '</small></td>',
        default => '<td' . ($c[1] === 'so_dong' ? ' class="c"' : '') . '>' . e($v) . '</td>',
    };
};
?>
<div class="trang">
  <div class="dau">
    <div><div class="ct"><?= e($ct['ten_hien_thi'] ?: ($ct['ten'] ?? '')) ?></div><?php if (!empty($ct['dia_chi'])): ?><div><?= e($ct['dia_chi']) ?></div><?php endif; ?>
      <?php if (!empty($ct['ma_so_thue'])): ?><div>MST: <?= e($ct['ma_so_thue']) ?></div><?php endif; ?><?php if (!empty($ct['dien_thoai'])): ?><div>ĐT: <?= e($ct['dien_thoai']) ?></div><?php endif; ?></div>
  </div>
  <div class="tieu-de"><?= e($p['tieu_de']) ?></div>
  <?php if ($p['nhap']): ?><div class="nhap-nhap">(BẢN NHÁP – CHƯA GHI SỔ)</div><?php endif; ?>
  <div class="so-ngay">Số: <strong><?= e($p['so']) ?></strong> &nbsp;·&nbsp; Ngày <?= e(ngay($p['ngay'])) ?></div>
  <table class="tt"><?php foreach ($p['thong_tin'] as [$nhan, $gt]): if ((string) $gt === '' || $gt === null) continue; ?><tr><td><?= e($nhan) ?>:</td><td><?= e($gt) ?></td></tr><?php endforeach; ?></table>
  <?php if ($p['cot']): ?>
  <table class="hang"><thead><tr><?php foreach ($p['cot'] as $c): ?><th><?= e($c[0]) ?></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach ($p['dong'] as $l): ?><tr><?= implode('', array_map(static fn(array $c): string => $loai_o($c, $l), $p['cot'])) ?></tr><?php endforeach; ?></tbody></table>
  <?php endif; ?>
  <?php if ($p['tong']): ?><table class="tong"><?php foreach ($p['tong'] as $t): ?><tr class="<?= !empty($t[2]) ? 'dam' : '' ?>"><td><?= e($t[0]) ?></td><td><?= e(tien($t[1])) ?></td></tr><?php endforeach; ?></table><?php endif; ?>
  <?php if (!empty($p['bang_chu'])): ?><div class="bang-chu">Bằng chữ: <?= e($p['bang_chu']) ?></div><?php elseif ($p['tong']): ?><div class="bang-chu">Bằng chữ: <?= e(doc_so_tien(end($p['tong'])[1])) ?></div><?php endif; ?>
  <?php if (!empty($p['ghi_chu'])): ?><p>Ghi chú: <?= nl2br(e($p['ghi_chu'])) ?></p><?php endif; ?>
  <div class="ky"><?php foreach ($p['ky'] as $k): ?><div><strong><?= e($k) ?></strong><small>(Ký, ghi rõ họ tên)</small><div class="khoang"></div></div><?php endforeach; ?></div>
  <div class="chan">In lúc <?= e(date('d/m/Y H:i')) ?> bởi <?= e(XacThuc::nguoi_dung()['ho_ten'] ?? '') ?></div>
</div>
