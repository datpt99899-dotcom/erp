<?php /** @var string $noi_dung @var array $flash @var string $tieu_de */
$nd = XacThuc::nguoi_dung();
$menu = menu_hien_thi();
$phang = [];
foreach ($menu as $nhom) {
    foreach ($nhom['cot'] as $cot) {
        foreach ($cot['muc'] as $m) {
            $phang[$m['khoa']] = ['khoa' => $m['khoa'], 'ten' => $m['ten'], 'url' => $m['dia_chi'], 'nhom' => $nhom['ten'], 'sap' => $m['sap_ra_mat']];
        }
    }
}
$ten_ct = $nd['ten_hien_thi'] ?: $nd['ten_cong_ty'];
$url_hien_tai = (string) $_SERVER['REQUEST_URI'];
$cau_hinh_js = [
    'goc' => duong_dan_goc(), 'csrf' => Csrf::token(), 'phang' => array_values($phang), 'trangChu' => url('/'),
    'tieuDe' => $tieu_de, 'url' => $url_hien_tai, 'tenHeThong' => CaiDatHeThong::ten_he_thong(),
];
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
<title><?= e($tieu_de) ?> · <?= e($ten_ct) ?></title>
<link rel="stylesheet" href="<?= e(url('/tai_nguyen/giao_dien.css')) ?>">
</head>
<body class="bo-cuc-chinh">
<div id="thanh-tien-do"></div>
<aside id="thanh-ben">
  <div class="thuong-hieu"><span class="logo"><?= e(mb_strtoupper(mb_substr($ten_ct, 0, 1))) ?></span><span class="ten"><?= e($ten_ct) ?></span></div>
  <nav>
    <button type="button" class="muc-nhom" data-nhom="nhanh"><?= bieu_tuong('sao', 20) ?><span class="nhan">Menu nhanh</span></button>
    <?php foreach ($menu as $nhom): ?>
      <button type="button" class="muc-nhom" data-nhom="<?= e($nhom['khoa']) ?>"><?= bieu_tuong($nhom['bt'], 20) ?><span class="nhan"><?= e($nhom['ten']) ?></span><span class="mui"><?= bieu_tuong('mui_ten', 14) ?></span></button>
    <?php endforeach; ?>
  </nav>
  <div class="chan"><button type="button" class="muc-nhom" id="nut-thu-gon"><?= bieu_tuong('thu_gon', 20) ?><span class="nhan">Thu gọn</span></button></div>
</aside>

<div id="phu-menu"></div>
<div id="menu-lon">
  <div data-bang="nhanh" hidden>
    <h2><?= bieu_tuong('sao', 20) ?> Menu nhanh</h2>
    <p class="chu-phu nho">Bấm ngôi sao ở các mục để ghim vào đây.</p>
    <div id="danh-sach-nhanh" class="luoi-menu"></div>
  </div>
  <?php foreach ($menu as $nhom): ?>
    <div data-bang="<?= e($nhom['khoa']) ?>" hidden>
      <h2><?= bieu_tuong($nhom['bt'], 20) ?> <?= e($nhom['ten']) ?></h2>
      <div class="luoi-menu">
        <?php foreach ($nhom['cot'] as $cot): ?>
          <div class="cot-menu"><h3><?= e($cot['tieu_de']) ?></h3>
            <?php foreach ($cot['muc'] as $m): ?>
              <div class="muc-menu">
                <a href="<?= e($m['dia_chi']) ?>" data-mo-tab data-khoa="<?= e($m['khoa']) ?>"><?= e($m['ten']) ?></a>
                <?php if ($m['sap_ra_mat']): ?><span class="sap-ra-mat-nhan">sắp có</span><?php endif; ?>
                <button type="button" class="sao-nut" data-sao="<?= e($m['khoa']) ?>" title="Ghim vào menu nhanh"><?= bieu_tuong('sao', 16) ?></button>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div id="khung-chinh">
  <header id="dau-trang">
    <div id="thanh-tab"></div>
    <div id="thanh-bieu-tuong">
      <button class="nut-bt" type="button" data-ngan="tim" title="Tìm chức năng"><?= bieu_tuong('tim', 19) ?></button>
      <button class="nut-bt" type="button" data-ngan="thong_bao" title="Thông báo"><?= bieu_tuong('chuong', 19) ?><span class="dau-cham" id="so-thong-bao" hidden>0</span></button>
      <button class="nut-bt" type="button" data-ngan="lich_su" title="Lịch sử"><?= bieu_tuong('lich_su', 19) ?></button>
      <button class="nut-bt" type="button" data-ngan="yeu_thich" title="Yêu thích"><?= bieu_tuong('sao', 19) ?></button>
      <button class="nut-bt" type="button" id="nut-bo-loc" title="Hiện hoặc ẩn bộ lọc"><?= bieu_tuong('loc', 19) ?></button>
      <button class="nut-bt" type="button" id="nut-tai-lai" title="Tải lại trang đang mở"><?= bieu_tuong('cap_nhat', 19) ?></button>
      <button class="nut-bt" type="button" id="nut-tai-khoan" title="Tài khoản"><?= bieu_tuong('tai_khoan', 19) ?></button>
    </div>
  </header>
  <div class="menu-tai-khoan" id="menu-tai-khoan">
    <div class="ten"><strong><?= e($nd['ho_ten']) ?></strong><br><span class="chu-phu nho"><?= e($nd['ten_vai_tro']) ?> · <?= e($nd['ten_cong_ty']) ?></span></div>
    <a href="<?= e(url('/tai-khoan/doi-mat-khau')) ?>" data-mo-tab><?= bieu_tuong('khoa', 16) ?>Đổi mật khẩu</a>
    <form method="post" action="<?= e(url('/dang-xuat')) ?>" data-toan-trang><?= csrf_input() ?><button type="submit"><?= bieu_tuong('dang_xuat', 16) ?>Đăng xuất</button></form>
  </div>
  <aside id="ngan-keo"><header><span id="ngan-tieu-de"></span><button class="nut-bt phai" type="button" id="dong-ngan"><?= bieu_tuong('dong', 18) ?></button></header><div class="than" id="ngan-than"></div></aside>
  <main id="vung-tab">
    <div class="tab-noi-dung dang-chon" data-url="<?= e($url_hien_tai) ?>" data-tieu-de="<?= e($tieu_de) ?>"><?= $noi_dung ?></div>
  </main>
</div>
<div id="vung-toast"></div>
<div id="hop-xac-nhan"><div class="hop"><h3 id="xn-tieu-de">Xác nhận</h3><p id="xn-noi-dung"></p><div class="hang-nut"><button class="nut" type="button" id="xn-huy">Hủy</button><button class="nut nut-do" type="button" id="xn-dong-y">Đồng ý</button></div></div></div>
<?php View::in_flash($flash); ?>
<script nonce="<?= e($GLOBALS['CSP_NONCE'] ?? '') ?>">window.ERP = <?= json_encode($cau_hinh_js, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="<?= e(url('/tai_nguyen/ung_dung.js')) ?>"></script>
</body>
</html>
