<div class="tieu-de-trang"><div><div class="duong-dan-con"><?= $he_thong ? 'Quản trị hệ thống' : 'Công ty' ?></div><h1>Danh mục chung</h1></div></div>
<p class="chu-phu" style="margin-top:-6px">Mỗi danh mục dưới đây đều có thể thêm, sửa, ngừng dùng hoặc xóa. Mục đang được dùng sẽ không xóa được, chỉ ngừng dùng hoặc gộp vào mục khác.</p>
<?php if (!$nhom): ?><div class="the rong-trong">Bạn chưa được cấp quyền xem danh mục nào.</div><?php endif; ?>
<?php foreach ($nhom as $ten_nhom => $ds): ?>
  <div class="the">
    <h2><?= e($ten_nhom) ?></h2>
    <div class="luoi luoi-3">
      <?php foreach ($ds as $d): ?>
        <a class="the-chi-so xam" style="display:block;color:inherit;text-decoration:none" href="<?= e(url($goc . '/' . $d['khoa'])) ?>">
          <div style="font-weight:600;color:var(--do)"><?= e($d['ten']) ?></div>
          <div class="nho chu-phu"><?= (int) $d['so'] ?> mục</div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
