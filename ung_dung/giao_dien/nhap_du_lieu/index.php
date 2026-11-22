<div class="tieu-de-trang"><div><div class="duong-dan-con">Công ty</div><h1>Nhập dữ liệu từ Excel</h1></div></div>
<div class="the"><p class="chu-phu">Tải tệp mẫu, điền dữ liệu rồi tải lên. Hệ thống kiểm tra toàn bộ tệp và cho xem trước; chỉ khi không có lỗi nào mới nhập (nhập tất cả hoặc không nhập gì). Nhận tệp .xlsx hoặc .csv (UTF-8), tối đa 5 MB và 5.000 dòng.</p></div>
<?php foreach ($loai as $k => [$ten, $q, $cot]): ?>
<div class="the"><h3><?= e($ten) ?></h3>
  <p class="chu-phu nho">Cột: <?= e(implode(' · ', array_map(static fn(array $c): string => $c[0] . ($c[1] ? ' *' : ''), array_values($cot)))) ?></p>
  <form method="post" action="<?= e(url('/nhap-du-lieu/kiem-tra')) ?>" enctype="multipart/form-data"><?= csrf_input() ?><input type="hidden" name="loai" value="<?= e($k) ?>">
    <div class="luoi luoi-3">
    <?php if (in_array($k, ['ton_dau_ky', 'cong_no_dau_ky'], true)): ?>
      <div class="truong"><label>Ngày <span class="bat-buoc">*</span></label><input type="date" name="ngay" value="<?= e(date('Y-m-d')) ?>" required></div>
      <div class="truong"><label>Chi nhánh <span class="bat-buoc">*</span></label><select name="chi_nhanh_id" required><?php foreach ($chi_nhanh as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <?php if ($k === 'ton_dau_ky'): ?><div class="truong"><label>Kho <span class="bat-buoc">*</span></label><select name="kho_id" required><?php foreach ($kho as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['ten']) ?></option><?php endforeach; ?></select></div>
      <?php else: ?><div class="truong"><label>Nhóm công nợ <span class="bat-buoc">*</span></label><select name="nhom" required><?php foreach ($NHOM as $v => $n): ?><option value="<?= e($v) ?>"><?= e($n) ?></option><?php endforeach; ?></select></div><?php endif; ?>
    <?php endif; ?>
      <div class="truong"><label>Tệp .xlsx / .csv <span class="bat-buoc">*</span></label><input type="file" name="tep" accept=".xlsx,.csv,.txt" required></div>
    </div>
    <div class="hang-nut"><button class="nut nut-chinh" type="submit">Kiểm tra tệp</button><a class="nut" download href="<?= e(url('/nhap-du-lieu/mau?loai=' . $k)) ?>">Tải tệp mẫu</a></div>
  </form>
  <?php if ($k === 'ton_dau_ky'): ?><p class="chu-phu nho">Tạo một phiếu nhập kho ở trạng thái nháp; sau khi kiểm tra lại, hãy ghi sổ phiếu. Giá vốn ban đầu lấy theo giá mua của mặt hàng.</p><?php endif; ?>
  <?php if ($k === 'cong_no_dau_ky'): ?><p class="chu-phu nho">Mỗi đối tác một phiếu điều chỉnh "tăng nợ" ở trạng thái nháp; ghi sổ từng phiếu để đưa vào công nợ.</p><?php endif; ?>
</div>
<?php endforeach; if (!$loai): ?><div class="the"><p>Bạn chưa có quyền tạo dữ liệu nào để nhập.</p></div><?php endif; ?>
