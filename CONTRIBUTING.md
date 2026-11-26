# Đóng góp

Cảm ơn bạn quan tâm đến dự án. Đây là dự án cá nhân phục vụ học tập, nhưng góp ý và đề xuất đều được hoan nghênh.

## Báo lỗi hoặc đề xuất

Mở một issue, nêu rõ: bước tái hiện, kết quả mong đợi, kết quả thực tế, phiên bản PHP và MySQL/MariaDB. Không đưa dữ liệu thật của doanh nghiệp vào issue.

## Chạy môi trường phát triển

Xem mục "Bắt đầu nhanh" trong [README](README.md). Để có dữ liệu xem thử, cài hệ thống với "công ty mẫu" rồi chạy chương trình nạp dữ liệu ([docs/du-lieu-mau.md](docs/du-lieu-mau.md)).

## Quy ước mã nguồn

- PHP 8.1+, `declare(strict_types=1)`, không dùng framework hay thư viện ngoài.
- Tên thư mục, lớp, hàm, bảng, cột: tiếng Việt không dấu, snake_case cho hàm, bảng, cột; PascalCase cho lớp.
- Mọi truy vấn dùng tham số PDO; mọi đầu ra HTML qua `e()`; mọi biểu mẫu POST có `csrf_input()`.
- Bảng nghiệp vụ mới phải có `cong_ty_id`, và (với chứng từ) `da_xoa`, `phien_ban`.
- Quyền mới khai báo trong `ung_dung/cau_hinh/quyen.php`, tuyến mới trong `tuyen.php`, mục menu trong `menu.php`.
- Thay đổi CSDL: thêm tệp `co_so_du_lieu/nang_cap/NNN_ten.sql` (chạy lại nhiều lần không lỗi) và cập nhật `cau_truc.sql`.

## Kiểm thử

Mỗi thay đổi nghiệp vụ nên có kiểm tra tương ứng trong `kiem_thu/` (thêm bộ `pNN.sh` hoặc bổ sung bộ liên quan), gồm cả trường hợp bị từ chối: thiếu quyền, công ty khác, dữ liệu sai. Chạy `bash kiem_thu/chay_tat_ca.sh` trước khi gửi thay đổi; GitHub Actions cũng chạy bộ này cho mỗi pull request. Xem [docs/kiem-thu.md](docs/kiem-thu.md). Phép tính thuần (giá vốn bình quân, thuế TNCN, thuế TNDN, chênh lệch tỷ giá) có kiểm thử đơn vị ở `kiem_thu/don_vi/` (`php kiem_thu/don_vi/chay.php`).

## Gửi pull request

Mô tả ngắn thay đổi và lý do, nêu ảnh hưởng tới dữ liệu cũ (nếu có), và kèm kết quả kiểm thử.
