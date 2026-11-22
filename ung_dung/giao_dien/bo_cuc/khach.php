<?php /** @var string $noi_dung @var array $flash @var string $tieu_de */ ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tieu_de) ?> · <?= e(CaiDatHeThong::ten_he_thong()) ?></title>
<link rel="stylesheet" href="<?= e(url('/tai_nguyen/giao_dien.css')) ?>">
</head>
<body class="bo-cuc-khach">
<?= $noi_dung ?>
<div id="vung-toast"></div>
<?php View::in_flash($flash); ?>
<script src="<?= e(url('/tai_nguyen/khach.js')) ?>"></script>
</body>
</html>
