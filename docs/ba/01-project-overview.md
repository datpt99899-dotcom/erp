# 01. Project Overview – Tổng quan dự án

## 1. Bối cảnh
Các doanh nghiệp thương mại và sản xuất nhỏ tại Việt Nam thường quản lý bán hàng, kho, công nợ, lương và sổ sách bằng nhiều tệp Excel và sổ giấy rời rạc. Số liệu bị nhập lặp, lệch giữa kho và kế toán, khó biết lãi lỗ theo thời điểm, và rất khó kiểm soát ai đã sửa gì.

**Lộc Việt ERP** là hệ thống quản trị doanh nghiệp (ERP) web, nhiều công ty dùng chung, gom các nghiệp vụ trên vào một dòng dữ liệu thống nhất: một chứng từ sinh ra tồn kho, công nợ và bút toán kế toán tương ứng.

> Ghi chú phạm vi tài liệu: đây là dự án học tập và trình diễn năng lực. "Khách hàng" và "công ty Lộc Việt" là công ty mẫu hư cấu; các bên liên quan, số liệu hiện trạng (AS-IS) là giả định có lý do, được ghi rõ là giả định.

## 2. Vấn đề cần giải quyết
| # | Vấn đề hiện trạng | Hậu quả |
|---|---|---|
| P1 | Dữ liệu nằm ở nhiều tệp Excel | Nhập lặp, sai lệch, không có "một nguồn sự thật" |
| P2 | Tồn kho và sổ kế toán tách rời | Giá vốn, lãi gộp tính sai; kiểm kê lệch |
| P3 | Công nợ theo dõi thủ công | Quá hạn không bị phát hiện, vượt hạn mức vẫn bán |
| P4 | Lương, bảo hiểm, thuế TNCN tính tay | Sai công thức, sai khi quy định thay đổi |
| P5 | Không phân quyền, không nhật ký | Ai cũng sửa được; không truy vết |
| P6 | Báo cáo cuối tháng làm thủ công | Chậm, số liệu không đối chiếu được |

## 3. Mục tiêu
| Mã | Mục tiêu | Chỉ số đo |
|---|---|---|
| G1 | Một chứng từ, một lần nhập, tự sinh tồn kho, công nợ, bút toán | 100% chứng từ ghi sổ có bút toán cân Nợ = Có |
| G2 | Kho và sổ kế toán luôn khớp | Báo cáo đối chiếu kho – sổ cái 156 chênh lệch 0 |
| G3 | Kiểm soát truy cập theo vai trò và phạm vi dữ liệu | 227 quyền chi tiết; truy cập trái quyền trả 403 |
| G4 | Nhiều công ty trên một hệ thống, cách ly hoàn toàn | Không truy vấn nào thấy dữ liệu công ty khác |
| G5 | Báo cáo quản trị và tài chính tức thời | KQKD, cân đối kế toán, tuổi nợ, nhập xuất tồn, dashboard |
| G6 | Chất lượng kiểm chứng được | 1.456 kiểm tra tự động, 0 trượt |

## 4. Phạm vi
**Trong phạm vi**: CRM; bán hàng; mua hàng; kho; sản xuất; thu chi và công nợ; kế toán (sổ cái, cân đối, KQKD, kết chuyển, khóa sổ); nhân sự, chấm công, lương, thuế (GTGT, TNCN, TNDN tạm tính); hóa đơn GTGT; phân quyền; nhật ký; sao lưu; nhập/xuất Excel; in/lưu PDF; quản trị đa công ty.

**Ngoài phạm vi (đã biết)**: tồn kho theo lô và hạn dùng, giá vốn FIFO, hóa đơn điện tử kết nối cơ quan thuế, ứng dụng di động riêng, API công khai, kiểm thử tải.

## 5. Giải pháp tóm tắt
- Kiến trúc PHP 8.1+ MVC, CSDL MySQL/MariaDB (88 bảng), giao diện web một trang theo tab.
- Sổ cái kế toán tự động hạch toán từ chứng từ (hệ thống tài khoản Việt Nam).
- Bảo mật nhiều lớp: CSRF, CSP, bcrypt, giới hạn đăng nhập sai, HTTPS tùy chọn, tách tenant.
- Có Docker, CI GitHub Actions, kiểm thử đơn vị và tích hợp.

## 6. Giả định và ràng buộc
| Mã | Nội dung |
|---|---|
| A1 | Người dùng có máy tính và trình duyệt hiện đại, có mạng nội bộ hoặc Internet |
| A2 | Doanh nghiệp áp dụng chế độ kế toán doanh nghiệp Việt Nam, đồng tiền chính VND |
| A3 | Giá vốn tính bình quân gia quyền di động |
| C1 | Dùng PHP và MySQL/MariaDB, chạy được trên XAMPP/Docker |
| C2 | Dữ liệu tách theo `cong_ty_id`; không chia sẻ chéo công ty |
| C3 | Không phụ thuộc dịch vụ ngoài khi vận hành |

## 7. Rủi ro
| Rủi ro | Mức | Giảm thiểu |
|---|---|---|
| Quy định thuế, bảo hiểm thay đổi | Cao | Thông số lương và biểu thuế theo ngày hiệu lực, chụp lại trên từng bảng lương |
| Ghi đè dữ liệu khi nhiều người cùng sửa | Trung bình | Khóa lạc quan `phien_ban` |
| Mất dữ liệu | Cao | Sao lưu tự động, khôi phục có kiểm tra tệp |
| Sai lệch kho – kế toán | Cao | Đối chiếu 156, sổ cái dựng lại bằng checksum |
| Chưa kiểm thử tải | Trung bình | Ghi nhận giới hạn; đề xuất kiểm thử tải ở giai đoạn sau |

## 8. Lộ trình
| Giai đoạn | Nội dung | Trạng thái |
|---|---|---|
| 1 | Nền tảng, danh mục, phân quyền, đa công ty | Hoàn thành |
| 2 | Bán hàng, mua hàng, kho, thu chi, công nợ | Hoàn thành |
| 3 | Kế toán, hóa đơn, thuế, lương | Hoàn thành |
| 4 | Dashboard biểu đồ, TNDN, in PDF, Docker, kiểm thử đơn vị | Hoàn thành |
| 5 | Lô/FIFO, hóa đơn điện tử, REST API, kiểm thử tải, giao diện di động | Đề xuất |
