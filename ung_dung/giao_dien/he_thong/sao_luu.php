<div class="tieu-de-trang"><div><div class="duong-dan-con">Quản trị hệ thống</div><h1>Sao lưu và khôi phục</h1></div></div>
<div class="the"><p class="chu-phu">Bản sao lưu gồm toàn bộ dữ liệu của mọi công ty, lưu trong thư mục <code>luu_tru/sao_luu</code> trên máy chủ (nằm ngoài thư mục web). Nên tải về và cất ở nơi khác định kỳ. Khôi phục sẽ thay toàn bộ dữ liệu hiện tại bằng nội dung bản sao lưu; hệ thống tự sao lưu trạng thái hiện tại trước khi khôi phục.</p>
  <p class="chu-phu"><strong>Sao lưu tự động:</strong> <?= $tu_dong[0] ? 'đang bật, cách nhau ' . (int) $tu_dong[1] . ' giờ, giữ ' . (int) $tu_dong[2] . ' bản mới nhất' : 'đang tắt' ?>
    · bản tự động gần nhất: <?= $lan_cuoi ? e(date('d/m/Y H:i', $lan_cuoi)) : 'chưa có' ?>. Chỉnh trong <a href="<?= e(url('/he-thong/cai-dat')) ?>">Cài đặt hệ thống</a>.
    Hệ thống tự sao lưu khi có người truy cập sau khi đến hạn; muốn chạy theo lịch cố định, dùng <code>SAO_LUU_NGAY.bat</code> với Task Scheduler (xem hướng dẫn cài đặt).</p>
  <div class="hang-nut"><?= nut_post('/he-thong/sao-luu/tao', 'Tạo bản sao lưu ngay', 'nut nut-chinh') ?></div></div>
<div class="the"><h3>Các bản sao lưu</h3>
  <div class="cuon-bang"><table class="bang"><thead><tr><th>Tệp</th><th>Thời điểm</th><th class="so">Dung lượng</th><th></th></tr></thead><tbody>
  <?php foreach ($ds as $d): ?><tr><td><?= e($d['ten']) ?></td><td><?= e(date('d/m/Y H:i', $d['luc'])) ?></td><td class="so"><?= e(number_format($d['byte'] / 1024, 0, ',', '.')) ?> KB</td>
    <td><a class="nut nut-nho" download href="<?= e(url('/he-thong/sao-luu/tai?tep=' . urlencode($d['ten']))) ?>">Tải về</a>
      <form method="post" action="<?= e(url('/he-thong/sao-luu/khoi-phuc')) ?>" style="display:inline-flex;gap:4px" data-xac-nhan="Khôi phục sẽ thay TOÀN BỘ dữ liệu hiện tại. Tiếp tục?"><?= csrf_input() ?><input type="hidden" name="tep" value="<?= e($d['ten']) ?>"><input type="text" name="xac_nhan" placeholder="Gõ KHOI PHUC" size="12" required><button class="nut nut-nho" type="submit">Khôi phục</button></form>
      <?= nut_post('/he-thong/sao-luu/xoa', 'Xóa', 'nut nut-nho', 'Xóa bản sao lưu này?', ['tep' => $d['ten']]) ?></td></tr>
  <?php endforeach; if (!$ds): ?><tr><td colspan="4" class="rong-trong">Chưa có bản sao lưu.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="the"><h3>Tải lên bản sao lưu từ máy khác</h3>
  <form method="post" action="<?= e(url('/he-thong/sao-luu/tai-len')) ?>" enctype="multipart/form-data"><?= csrf_input() ?>
    <div class="truong"><label>Tệp .sql.gz</label><input type="file" name="tep" accept=".gz" required></div>
    <div class="hang-nut"><button class="nut" type="submit">Tải lên và kiểm tra</button></div></form></div>
