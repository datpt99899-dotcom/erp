<?php
declare(strict_types=1);

/**
 * Biểu thuế lũy tiến từng phần đối với thu nhập từ tiền lương, tiền công của cá nhân cư trú (tính theo tháng).
 * Mỗi biểu có hiệu lực từ kỳ lương 'tu' (YYYY-MM). Mỗi bậc: [giới hạn trên của thu nhập tính thuế/tháng, thuế suất]; null là bậc cuối.
 * Cập nhật tệp này khi pháp luật thay đổi; bảng lương đã ghi sổ không bị tính lại.
 */
return [
    // Luật Thuế TNCN số 109/2025/QH15: 5 bậc, áp dụng từ 01/07/2026.
    ['tu' => '2026-07', 'bac' => [[10000000, 0.05], [30000000, 0.10], [60000000, 0.20], [100000000, 0.30], [null, 0.35]]],
    // Biểu 7 bậc áp dụng trước đó.
    ['tu' => '0000-00', 'bac' => [[5000000, 0.05], [10000000, 0.10], [18000000, 0.15], [32000000, 0.20], [52000000, 0.25], [80000000, 0.30], [null, 0.35]]],
];
