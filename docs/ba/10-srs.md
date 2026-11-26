# 10. SRS – Đặc tả yêu cầu phần mềm (Software Requirements Specification)

Theo cấu trúc rút gọn của IEEE 830 / ISO 29148.

## 1. Giới thiệu
### 1.1 Mục đích
Đặc tả yêu cầu của **Lộc Việt ERP** cho nhà phát triển, người kiểm thử và người nghiệm thu.
### 1.2 Phạm vi
Xem [01-project-overview.md](01-project-overview.md).
### 1.3 Định nghĩa
| Thuật ngữ | Nghĩa |
|---|---|
| Công ty (tenant) | Một tổ chức dùng hệ thống, tách dữ liệu bằng `cong_ty_id` |
| Ghi sổ | Hành động làm chứng từ có hiệu lực: tác động tồn kho, công nợ, sổ cái |
| Bỏ ghi sổ | Đảo ngược hiệu lực của chứng từ đã ghi sổ |
| Đóng tháng | Khóa chứng từ của tháng và chụp tồn cuối kỳ |
| Phạm vi dữ liệu | `cua_minh`, `chi_nhanh`, `tat_ca` |
| Giá vốn | Bình quân gia quyền di động |
### 1.4 Tài liệu liên quan
`docs/kien-truc.md`, `co-so-du-lieu.md`, `ke-toan-hach-toan.md`, `phan-quyen-bao-mat.md`, `kiem-thu.md`, [03-business-requirements.md](03-business-requirements.md).

## 2. Mô tả tổng quan
### 2.1 Bối cảnh sản phẩm
```mermaid
flowchart LR
    TR[Trình duyệt người dùng] -->|HTTP/HTTPS| FC[Front controller public/index.php]
    FC --> RT[Bộ định tuyến + kiểm quyền + CSRF]
    RT --> DK[Controller]
    DK --> DV[Dịch vụ nghiệp vụ: Kho, Hạch toán, Tính lương, Báo cáo]
    DV --> MD[Model: tự giới hạn cong_ty_id]
    MD --> DB[(MySQL / MariaDB)]
    DK --> GD[View PHP + CSS + JS]
    GD --> TR
    DV --> FS[(luu_tru: sao lưu, nhật ký)]
```
### 2.2 Người dùng
Xem [02-stakeholder-analysis.md](02-stakeholder-analysis.md) và vai trò mặc định: Quản trị công ty, Giám đốc, Kinh doanh, Mua hàng, Thủ kho, Kế toán; cùng Quản trị hệ thống ở khu riêng.
### 2.3 Môi trường vận hành
| Hạng mục | Yêu cầu |
|---|---|
| Máy chủ web | Apache hoặc PHP built-in; Docker có sẵn |
| PHP | 8.1 trở lên; mở rộng pdo_mysql, mbstring, curl, zip, gd |
| CSDL | MySQL 5.7+/MariaDB 10.x, utf8mb4 |
| Trình duyệt | Trình duyệt hiện đại (Chrome, Edge, Firefox, Safari bản gần đây) |
### 2.4 Ràng buộc thiết kế
Không phụ thuộc dịch vụ ngoài khi vận hành; không dùng script nội tuyến (CSP có nonce); mọi truy vấn tham số hóa.

## 3. Yêu cầu chức năng (FR)
Mỗi FR ánh xạ về BR ở tài liệu 03 và có tiêu chí nghiệm thu ở tài liệu 12.

### 3.1 Xác thực và phiên
| ID | Yêu cầu | BR |
|---|---|---|
| FR-AUTH-01 | Đăng nhập bằng mã công ty, tên đăng nhập, mật khẩu | BR-05 |
| FR-AUTH-02 | Mật khẩu băm bcrypt; buộc đổi mật khẩu ở lần đầu khi cờ bật | BR-05 |
| FR-AUTH-03 | Khóa tài khoản 15 phút sau 5 lần sai | BR-05 |
| FR-AUTH-04 | Từ chối (429) mọi đăng nhập từ IP có hơn 20 lần sai trong 15 phút; ngưỡng cấu hình được | BR-05 |
| FR-AUTH-05 | Phiên hết hạn sau 120 phút không hoạt động; đổi mã phiên khi đăng nhập | BR-05 |
| FR-AUTH-06 | Khu công ty và khu quản trị hệ thống có phiên và tuyến tách biệt | BR-02 |

### 3.2 Đa công ty và quản trị hệ thống
| ID | Yêu cầu | BR |
|---|---|---|
| FR-TEN-01 | Mọi truy vấn dữ liệu công ty tự giới hạn `cong_ty_id` | BR-01 |
| FR-TEN-02 | Công ty tự đăng ký ở trạng thái chờ duyệt | BR-02 |
| FR-TEN-03 | Quản trị hệ thống duyệt, khóa, gán gói, đặt hạn dùng; công ty hết hạn bị chặn | BR-02 |
| FR-TEN-04 | Công ty mới có sẵn 6 vai trò, hệ thống tài khoản, danh mục mặc định | BR-02 |

### 3.3 Phân quyền
| ID | Yêu cầu | BR |
|---|---|---|
| FR-PQ-01 | Quyền dạng `phan_he.hanh_dong` (227 quyền); thiếu quyền trả 403 | BR-03 |
| FR-PQ-02 | Menu chỉ hiện mục được phép | BR-03 |
| FR-PQ-03 | Phạm vi dữ liệu áp dụng cho danh sách, báo cáo, dashboard và truy cập trực tiếp bản ghi | BR-04 |
| FR-PQ-04 | Vai trò *Quản trị công ty* không sửa hoặc xóa được | BR-03 |

### 3.4 Danh mục
| ID | Yêu cầu | BR |
|---|---|---|
| FR-DM-01 | CRUD đối tác, người liên hệ, nhóm, mặt hàng, nhóm hàng, đơn vị tính, kho, thuế suất, tiền tệ | BR-10, BR-11 |
| FR-DM-02 | Mã duy nhất trong công ty; trùng mã bị từ chối | BR-14 |
| FR-DM-03 | Không xóa bản ghi đang được tham chiếu | BR-14 |
| FR-DM-04 | Bảng giá bán theo khách, nhóm khách, số lượng, hiệu lực; bảng giá mua | BR-12 |
| FR-DM-05 | Tỷ giá theo ngày; đa tiền tệ | BR-13 |

### 3.5 CRM và công việc
| ID | Yêu cầu | BR |
|---|---|---|
| FR-CRM-01 | Cơ hội bán hàng qua các giai đoạn; sự kiện chăm sóc; công việc có hạn và ưu tiên | BR-20 |
| FR-CRM-02 | Phạm vi "của tôi" chỉ thấy bản ghi mình phụ trách hoặc tạo | BR-04 |

### 3.6 Bán hàng
| ID | Yêu cầu | BR |
|---|---|---|
| FR-BH-01 | Lập đơn, giá tự lấy theo bảng giá phù hợp nhất | BR-21 |
| FR-BH-02 | Xác nhận đơn: giữ hàng, ghi công nợ, hạch toán doanh thu | BR-21 |
| FR-BH-03 | Kiểm tra hạn mức công nợ; chế độ *cảnh báo* hoặc *chặn* theo cài đặt | BR-22 |
| FR-BH-04 | Phiếu xuất kho trừ tồn, tính giá vốn; không xuất quá tồn khả dụng | BR-23 |
| FR-BH-05 | Trả lại hàng khách: nhập kho, hoàn giá vốn, giảm doanh thu và công nợ | BR-24 |
| FR-BH-06 | Hóa đơn GTGT: nháp, phát hành, hủy; khóa sau phát hành | BR-25 |
| FR-BH-07 | Trạng thái đơn: nháp, đang xử lý, đã sản xuất xong, đã giao, hoàn tất, đã hủy | BR-26 |

### 3.7 Mua hàng
| ID | Yêu cầu | BR |
|---|---|---|
| FR-MH-01 | Đề xuất mua theo tồn tối thiểu, trừ phần đang chờ nhận | BR-30 |
| FR-MH-02 | Đơn đặt NCC, hóa đơn nhận hàng nhập kho và ghi phải trả | BR-31 |
| FR-MH-03 | Chi phí bổ sung phân bổ theo giá trị hoặc số lượng vào giá vốn | BR-32 |
| FR-MH-04 | Trả lại hàng NCC | BR-33 |

### 3.8 Kho và sản xuất
| ID | Yêu cầu | BR |
|---|---|---|
| FR-K-01 | Nhập, xuất, chuyển kho, kiểm kê; thẻ kho; báo cáo nhập xuất tồn; hàng tồn chậm | BR-40 |
| FR-K-02 | Giá vốn bình quân gia quyền; chuyển kho giữ nguyên giá vốn | BR-41 |
| FR-K-03 | Tồn giữ cho đơn đang xử lý không bị xuất khác hoặc kiểm kê lấy mất | BR-42 |
| FR-K-04 | Định mức, lệnh sản xuất trừ nguyên liệu, nhập thành phẩm, tính giá thành, báo thiếu nguyên liệu | BR-43 |
| FR-K-05 | Đóng tháng chụp tồn cuối kỳ và khóa chứng từ | BR-44 |

### 3.9 Tiền và công nợ
| ID | Yêu cầu | BR |
|---|---|---|
| FR-T-01 | Phiếu thu, phiếu chi theo lý do thu chi; nhiều quỹ tiền mặt, ngân hàng | BR-50 |
| FR-T-02 | Số dư quỹ không được âm | BR-50 |
| FR-T-03 | Công nợ khách và NCC; tuổi nợ; điều chỉnh có lý do | BR-51 |
| FR-T-04 | Ngoại tệ: công nợ giảm theo giá trị gốc, chênh lệch hạch toán 515/635 | BR-52 |

### 3.10 Kế toán và thuế
| ID | Yêu cầu | BR |
|---|---|---|
| FR-KT-01 | Tự hạch toán chứng từ (bảng ánh xạ ở `ke-toan-hach-toan.md`); mọi bút toán cân Nợ = Có | BR-60 |
| FR-KT-02 | Bút toán nhập tay; sổ nhật ký chung, sổ cái, cân đối phát sinh | BR-61 |
| FR-KT-03 | Bảng cân đối kế toán; kết quả kinh doanh kèm thuế TNDN tạm tính và lợi nhuận sau thuế | BR-62, BR-63 |
| FR-KT-04 | Kết chuyển lãi lỗ vào 421; tùy chọn ghi nhận thuế TNDN (Nợ 821 / Có 3334) | BR-63 |
| FR-KT-05 | Báo cáo đối chiếu kho – sổ cái 156 | BR-64 |
| FR-KT-06 | Sổ cái được lưu kèm dấu vân tay; dựng lại khi dữ liệu nguồn hoặc quy tắc đổi | BR-60 |
| FR-KT-07 | Tờ khai GTGT theo kỳ và thuế suất; phiếu nộp thuế GTGT, TNCN, BHXH | BR-65 |
| FR-KT-08 | Thuế suất TNDN cấu hình 0–100%, mặc định 20% | BR-63 |

### 3.11 Nhân sự và lương
| ID | Yêu cầu | BR |
|---|---|---|
| FR-NS-01 | Hồ sơ nhân viên, người phụ thuộc, phụ cấp | BR-70 |
| FR-NS-02 | Chấm công theo ngày: đi làm, nửa ngày, phép, lễ, vắng, tăng ca | BR-71 |
| FR-NS-03 | Bảng lương tính BHXH, giảm trừ gia cảnh, thuế TNCN lũy tiến; ghi sổ | BR-72 |
| FR-NS-04 | Thông số và biểu thuế theo ngày hiệu lực; chụp lại trên bảng lương | BR-73 |
| FR-NS-05 | Phiếu lương từng người, phiếu chi trả lương | BR-72 |

### 3.12 Báo cáo và tiện ích
| ID | Yêu cầu | BR |
|---|---|---|
| FR-BC-01 | Dashboard: KPI, biểu đồ cột doanh thu và thu chi 12 tháng, khách nổi bật, vành khuyên cơ cấu doanh thu và tồn kho theo nhóm | BR-80 |
| FR-BC-02 | Báo cáo xuất Excel; nút *In / Lưu PDF* (A4 ngang, lặp tiêu đề cột) | BR-81 |
| FR-BC-03 | In chứng từ | BR-82 |
| FR-BC-04 | Tìm nhanh toàn hệ thống; thông báo hạn giao, hạn thu, tồn thấp | BR-83 |

### 3.13 Hệ thống
| ID | Yêu cầu | BR |
|---|---|---|
| FR-HT-01 | Nhật ký thao tác | BR-06 |
| FR-HT-02 | Sao lưu thủ công và tự động; khôi phục có kiểm tra tệp | BR-07 |
| FR-HT-03 | Nhập khách hàng, mặt hàng, tồn đầu kỳ, công nợ đầu kỳ từ CSV/Excel; có lỗi thì không ghi gì | BR-08 |

## 4. Yêu cầu giao diện
| ID | Yêu cầu |
|---|---|
| UI-01 | Giao diện tiếng Việt, định dạng tiền và ngày kiểu Việt Nam |
| UI-02 | Bố cục: thanh bên (menu), đầu trang, vùng tab nhiều trang; hiển thị được trên màn hình hẹp (thu gọn menu) |
| UI-03 | Chế độ sáng/tối theo hệ điều hành |
| UI-04 | Bảng nhập nhiều dòng thêm/xóa dòng không tải lại trang |
| UI-05 | Bản in ẩn menu, nút, bộ lọc; khổ A4 ngang |
Wireframe tham chiếu: [13-wireframe-prototype.md](13-wireframe-prototype.md).

## 5. Yêu cầu phi chức năng (NFR)
| ID | Loại | Yêu cầu | Cách kiểm chứng |
|---|---|---|---|
| NFR-S-01 | Bảo mật | CSRF token cho mọi POST, thiếu trả 419 | p6 |
| NFR-S-02 | Bảo mật | Thoát ký tự đầu ra chống XSS | p37 |
| NFR-S-03 | Bảo mật | Truy vấn tham số hóa PDO | rà soát mã |
| NFR-S-04 | Bảo mật | CSP có nonce, không script nội tuyến; X-Frame-Options, X-Content-Type-Options, Permissions-Policy | p43 |
| NFR-S-05 | Bảo mật | Tùy chọn bắt buộc HTTPS: 301, HSTS, cookie Secure | p43 |
| NFR-S-06 | Bảo mật | Thư mục mã nguồn, nhật ký, sao lưu không truy cập trực tiếp | p6 |
| NFR-S-07 | Bảo mật | Tệp tải lên (nhập dữ liệu, khôi phục) được kiểm tra cấu trúc | p25, p26 |
| NFR-D-01 | Toàn vẹn | Ghi sổ nhiều bước trong giao dịch CSDL: hoặc xong cả hoặc không gì | p9, p14 |
| NFR-D-02 | Toàn vẹn | Khóa lạc quan ngăn ghi đè đồng thời | p20 |
| NFR-D-03 | Toàn vẹn | Xóa mềm; không xóa bản ghi đang dùng | p37 |
| NFR-P-01 | Hiệu năng | Sổ cái lưu sẵn, không dựng lại khi dữ liệu không đổi | p42 |
| NFR-P-02 | Hiệu năng | Chưa kiểm thử tải; xác định mục tiêu ở giai đoạn sau (xem mục 6) | — |
| NFR-M-01 | Bảo trì | Kiểm thử tự động: 1.456 kiểm tra, CI GitHub Actions | chay_tat_ca.sh |
| NFR-M-02 | Bảo trì | Phép tính thuần có kiểm thử đơn vị | don_vi/chay.php |
| NFR-A-01 | Khả dụng | Sao lưu tự động; khôi phục thử được | p28 |
| NFR-A-02 | Triển khai | Chạy bằng XAMPP hoặc `docker compose up` | README |
| NFR-U-01 | Dễ dùng | Biểu đồ có chú thích `title` và `aria-label` cho trình đọc màn hình | p44 |

## 6. Giới hạn và đề xuất
Chưa có: tồn kho theo lô/hạn dùng, giá vốn FIFO, hóa đơn điện tử kết nối cơ quan thuế, API công khai, kiểm thử tải. Thuế TNDN chỉ là ước tính quản trị, chưa điều chỉnh chi phí không được trừ hay chuyển lỗ. Mục tiêu đề xuất khi kiểm thử tải: 50 người dùng đồng thời, trang danh sách phản hồi dưới 1 giây ở 100.000 dòng (cần đo, chưa kiểm chứng).

## 7. Ma trận truy vết
Mỗi BR (tài liệu 03) ↔ FR (mục 3) ↔ tiêu chí nghiệm thu AC (tài liệu 12) ↔ ca UAT (tài liệu 14) ↔ bộ kiểm thử tự động. Xem cột *Kiểm chứng* ở tài liệu 03 và cột *Truy vết* ở tài liệu 14.
