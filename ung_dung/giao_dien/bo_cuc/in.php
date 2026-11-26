<?php /** @var string $noi_dung @var string $tieu_de */ ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tieu_de) ?></title>
<style>
  @page { size: A4; margin: 14mm; }
  * { box-sizing: border-box; }
  body { font: 13px/1.45 "Times New Roman", Times, serif; color: #000; margin: 0; background: #eee; }
  .tren-man-hinh { max-width: 210mm; margin: 12px auto 0; display: flex; gap: 8px; font-family: system-ui, sans-serif; }
  .tren-man-hinh button { padding: 7px 16px; border: 0; border-radius: 4px; background: #7A1C2E; color: #fff; cursor: pointer; font-size: 13px; }
  .trang { max-width: 210mm; min-height: 270mm; margin: 8px auto 24px; background: #fff; padding: 14mm; position: relative; }
  .dau { display: flex; justify-content: space-between; gap: 16px; }
  .dau .ct { font-weight: 700; text-transform: uppercase; }
  .tieu-de { text-align: center; margin: 14px 0 4px; font-size: 20px; font-weight: 700; }
  .nhap-nhap { text-align: center; color: #b00; font-weight: 700; letter-spacing: 2px; }
  .so-ngay { text-align: center; margin-bottom: 10px; }
  .tt { width: 100%; margin: 6px 0 10px; border-collapse: collapse; }
  .tt td { padding: 2px 0; vertical-align: top; }
  .tt td:first-child { width: 30%; color: #333; }
  table.hang { width: 100%; border-collapse: collapse; margin-top: 6px; }
  table.hang th, table.hang td { border: 1px solid #000; padding: 4px 6px; }
  table.hang th { background: #f2f2f2; text-align: center; }
  .r { text-align: right; } .c { text-align: center; }
  .tong { margin: 8px 0 0 auto; width: 55%; border-collapse: collapse; }
  .tong td { padding: 3px 6px; } .tong td:last-child { text-align: right; } .tong .dam td { font-weight: 700; border-top: 1px solid #000; }
  .bang-chu { margin-top: 8px; font-style: italic; }
  .ky { display: flex; justify-content: space-around; text-align: center; margin-top: 28px; gap: 8px; }
  .ky div { flex: 1; } .ky small { display: block; color: #555; margin-top: 2px; } .ky .khoang { height: 70px; }
  .chan { margin-top: 18px; font-size: 11px; color: #555; text-align: right; }
  @media print { body { background: #fff; } .tren-man-hinh { display: none; } .trang { margin: 0; padding: 0; max-width: none; min-height: 0; } }
</style>
</head>
<body>
<div class="tren-man-hinh"><button type="button" id="nut-in">In phiếu</button><button type="button" id="nut-dong" style="background:#555">Đóng</button></div>
<?= $noi_dung ?>
<script nonce="<?= e($GLOBALS['CSP_NONCE'] ?? '') ?>">
document.getElementById('nut-in').addEventListener('click', function () { window.print(); });
document.getElementById('nut-dong').addEventListener('click', function () { window.close(); });
if (location.hash === '#in') { window.addEventListener('load', function () { window.print(); }); }
</script>
</body>
</html>
