<?php /** @var string $noi_dung @var array $flash @var string $tieu_de */
$duong = (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH);
$duong = substr($duong, strlen(duong_dan_goc())) ?: '/';
$qt = XacThuc::quan_tri();
$muc = [
    ['/he-thong', 'Tổng quan', 'nha'], ['/he-thong/cong-ty', 'Công ty', 'toa_nha'], ['/he-thong/danh-muc', 'Gói và danh mục', 'kho'],
    ['/he-thong/sao-luu', 'Sao lưu', 'kho'], ['/he-thong/cai-dat', 'Cài đặt', 'cai_dat'],
];
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tieu_de) ?> · Quản trị hệ thống</title>
<link rel="stylesheet" href="<?= e(url('/tai_nguyen/giao_dien.css')) ?>">
</head>
<body class="bo-cuc-he-thong">
<header class="dau-he-thong">
  <a class="thuong-hieu" href="<?= e(url('/he-thong')) ?>" style="color:#fff;text-decoration:none"><span class="logo"><?= bieu_tuong('cong_ty', 18) ?></span><?= e(CaiDatHeThong::ten_he_thong()) ?> · Quản trị hệ thống</a>
  <?php if ($qt): foreach ($muc as [$d, $ten, $bt]):
      $chon = $d === '/he-thong' ? $duong === '/he-thong' : str_starts_with($duong, $d); ?>
    <a class="lien-ket <?= $chon ? 'chon' : '' ?>" href="<?= e(url($d)) ?>"><?= bieu_tuong($bt, 17) ?><?= e($ten) ?></a>
  <?php endforeach; ?>
  <span class="phai"><?= e($qt['ho_ten']) ?></span>
  <form class="dong" method="post" action="<?= e(url('/he-thong/dang-xuat')) ?>"><?= csrf_input() ?><button class="nut nut-nho" type="submit">Đăng xuất</button></form>
  <?php endif; ?>
</header>
<main class="noi-dung-he-thong"><?= $noi_dung ?></main>
<div id="vung-toast"></div>
<?php View::in_flash($flash); ?>
<script src="<?= e(url('/tai_nguyen/khach.js')) ?>"></script>
</body>
</html>
