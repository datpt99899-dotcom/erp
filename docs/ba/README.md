# Bộ tài liệu Business Analysis – Lộc Việt ERP

Bộ 14 tài liệu phân tích nghiệp vụ, viết từ chính hệ thống đã xây dựng (mã nguồn, cơ sở dữ liệu thật và 1.456 kiểm tra tự động). Sơ đồ viết bằng Mermaid, hiển thị trực tiếp trên GitHub. Bản Word: [`Bo-tai-lieu-BA.docx`](Bo-tai-lieu-BA.docx).

| STT | Tài liệu | Nội dung |
|---|---|---|
| 1 | [Project Overview](01-project-overview.md) | Tổng quan dự án, mục tiêu, phạm vi |
| 2 | [Stakeholder Analysis](02-stakeholder-analysis.md) | Xác định các bên liên quan |
| 3 | [Business Requirements](03-business-requirements.md) | Phân tích yêu cầu nghiệp vụ |
| 4 | [AS-IS / TO-BE](04-as-is-to-be.md) | Mô hình hóa quy trình trước và sau |
| 5 | [BPMN](05-bpmn.md) | Sơ đồ quy trình nghiệp vụ có làn bơi |
| 6 | [Use Case Diagram](06-use-case-diagram.md) | Sơ đồ chức năng hệ thống |
| 7 | [Use Case Specification](07-use-case-specification.md) | Đặc tả từng chức năng |
| 8 | [Activity Diagram](08-activity-diagram.md) | Luồng xử lý nghiệp vụ |
| 9 | [ERD](09-erd.md) | Thiết kế cơ sở dữ liệu (sinh từ CSDL thật) |
| 10 | [SRS](10-srs.md) | Đặc tả yêu cầu phần mềm |
| 11 | [User Story](11-user-story.md) | Yêu cầu theo góc nhìn người dùng |
| 12 | [Acceptance Criteria](12-acceptance-criteria.md) | Điều kiện nghiệm thu |
| 13 | [Wireframe / Prototype](13-wireframe-prototype.md) | Khung dây và ảnh giao diện thật |
| 14 | [UAT Test Cases](14-uat-test-cases.md) | Kịch bản kiểm thử nghiệm thu |

**Truy vết**: Yêu cầu nghiệp vụ (BR, tài liệu 3) → yêu cầu chức năng (FR, tài liệu 10) → câu chuyện (US, tài liệu 11) → tiêu chí nghiệm thu (AC, tài liệu 12) → ca UAT (tài liệu 14) → bộ kiểm thử tự động (`kiem_thu/`).

**Lưu ý**: phần hiện trạng (AS-IS) và các bên liên quan là giả định cho công ty mẫu hư cấu. Tài liệu không kèm tệp Figma; wireframe dùng khung dây văn bản và ảnh giao diện thật trong `docs/anh/`.
