# 08. Activity Diagram – Luồng xử lý nghiệp vụ

Sơ đồ hoạt động mô tả các bước và điểm rẽ nhánh bên trong hệ thống cho những chức năng quan trọng.

## AD-01. Xác nhận đơn hàng bán
```mermaid
flowchart TD
    S((Bắt đầu)) --> A[Người dùng bấm Xác nhận]
    A --> B{Đơn đang ở trạng thái nháp?}
    B -- Không --> X1[Báo lỗi trạng thái] --> E((Kết thúc))
    B -- Có --> C{Có quyền ghi sổ?}
    C -- Không --> X2[Trả 403] --> E
    C -- Có --> D[Tính tổng nợ khách + đơn này]
    D --> F{Vượt hạn mức?}
    F -- Có, chế độ chặn --> X3[Từ chối ghi sổ] --> E
    F -- Có, chế độ cảnh báo --> G[Hiện cảnh báo] --> H
    F -- Không --> H[Mở giao dịch CSDL]
    H --> I[Đổi trạng thái sang dang_xu_ly, tăng phien_ban]
    I --> J[Giữ hàng trong tồn kho]
    J --> K[Ghi nhận công nợ]
    K --> L[Ghi nhật ký]
    L --> M[Đánh dấu sổ cái cần dựng lại]
    M --> N[Hoàn tất giao dịch]
    N --> E
```

## AD-02. Ghi sổ phiếu xuất kho bán hàng
```mermaid
flowchart TD
    S((Bắt đầu)) --> A[Thủ kho bấm Ghi sổ]
    A --> B{Kỳ đã đóng tháng?}
    B -- Có --> X1[Từ chối] --> E((Kết thúc))
    B -- Không --> C[Với từng dòng hàng]
    C --> D{Số lượng ≤ tồn khả dụng?}
    D -- Không, không cho tồn âm --> X2[Từ chối, không ghi gì] --> E
    D -- Có --> F[Lấy giá vốn bình quân hiện tại]
    F --> G[Trừ tồn, ghi sổ kho]
    G --> H{Còn dòng?}
    H -- Có --> C
    H -- Không --> I[Cập nhật số lượng đã giao của đơn]
    I --> J{Giao đủ?}
    J -- Có --> K[Đơn sang da_giao_hang]
    J -- Không --> L[Giữ dang_xu_ly]
    K --> M[Hạch toán giá vốn Nợ 632 / Có 156]
    L --> M
    M --> E
```

## AD-03. Tính giá vốn bình quân khi nhập kho
```mermaid
flowchart TD
    S((Nhập hàng)) --> A[Lấy tồn cũ T và giá vốn cũ G]
    A --> B[Nhập số lượng N, đơn giá P]
    B --> C{T + N = 0?}
    C -- Có --> D[Giá vốn mới = P]
    C -- Không --> E["Giá vốn mới = (T×G + N×P) / (T + N)"]
    D --> F[Cập nhật tồn và giá vốn]
    E --> F
    F --> G((Xong))
```
Hàm thuần `KhoService::gia_von_binh_quan` có kiểm thử đơn vị.

## AD-04. Thu tiền ngoại tệ và chênh lệch tỷ giá
```mermaid
flowchart TD
    S((Lập phiếu thu USD)) --> A[Lấy tỷ giá hôm nay và tỷ giá lúc lập đơn]
    A --> B[Tiền thực thu = số USD × tỷ giá hôm nay]
    B --> C[Giá trị công nợ = số USD × tỷ giá lúc lập đơn]
    C --> D{Tiền thực thu > Giá trị công nợ?}
    D -- Có --> E[Lãi tỷ giá = chênh lệch, hạch toán Có 515]
    D -- Không --> F{Nhỏ hơn?}
    F -- Có --> G[Lỗ tỷ giá = chênh lệch, hạch toán Nợ 635]
    F -- Không --> H[Không có chênh lệch]
    E --> I[Công nợ giảm theo giá trị gốc]
    G --> I
    H --> I
    I --> J((Xong))
```

## AD-05. Tính thuế TNCN trong bảng lương
```mermaid
flowchart TD
    S((Bắt đầu một nhân viên)) --> A[Tổng thu nhập = lương + phụ cấp + tăng ca theo công]
    A --> B[BHXH người lao động theo tỷ lệ chụp trên bảng lương]
    B --> C[Giảm trừ = bản thân + người phụ thuộc × mức]
    C --> D["Thu nhập tính thuế = thu nhập − BHXH − giảm trừ"]
    D --> E{Thu nhập tính thuế ≤ 0?}
    E -- Có --> F[Thuế = 0]
    E -- Không --> G[Chọn biểu thuế theo ngày hiệu lực, tính lũy tiến từng bậc]
    F --> H[Thực lĩnh = thu nhập − BHXH − thuế]
    G --> H
    H --> I((Xong))
```

## AD-06. Kết chuyển cuối kỳ
```mermaid
flowchart TD
    S((Bắt đầu)) --> A[Lấy số dư các tài khoản 5xx, 6xx, 7xx, 8xx đến ngày kết chuyển]
    A --> B{Có số dư?}
    B -- Không --> X[Thông báo không có gì để kết chuyển] --> E((Kết thúc))
    B -- Có --> C[Lãi lỗ trước thuế = doanh thu − chi phí]
    C --> D{Lãi và chọn ghi nhận TNDN?}
    D -- Có --> F[Thuế = lãi × thuế suất, ghi Nợ 821 / Có 3334, kết chuyển 821]
    D -- Không --> G[Bỏ qua thuế]
    F --> H[Lãi sau thuế vào 421]
    G --> I[Lãi lỗ vào 421]
    H --> J[Tạo bút toán nhập tay cân Nợ = Có]
    I --> J
    J --> E
```

## AD-07. Sổ cái được lưu và dựng lại
```mermaid
flowchart TD
    S((Người dùng mở sổ cái hoặc báo cáo)) --> A[Tính dấu vân tay checksum dữ liệu nguồn và phiên bản quy tắc]
    A --> B{Trùng dấu vân tay đã lưu?}
    B -- Có --> C[Dùng bút toán đã lưu]
    B -- Không --> D[Dựng lại bút toán tự động từ chứng từ, giữ bút toán nhập tay]
    D --> E[Lưu dấu vân tay mới]
    E --> C
    C --> F((Hiển thị))
```

## AD-08. Kiểm soát truy cập mỗi yêu cầu
```mermaid
flowchart TD
    S((Yêu cầu HTTP)) --> A{HTTPS bắt buộc và đang HTTP?}
    A -- Có --> R1[Chuyển hướng 301]
    A -- Không --> B{Là POST?}
    B -- Có --> C{Token CSRF đúng?}
    C -- Không --> X1[419]
    C -- Có --> D
    B -- Không --> D{Đã đăng nhập và phiên còn hạn?}
    D -- Không --> X2[Chuyển về đăng nhập]
    D -- Có --> E{Có quyền cho tuyến này?}
    E -- Không --> X3[403]
    E -- Có --> F[Model tự giới hạn cong_ty_id]
    F --> G{Bản ghi trong phạm vi dữ liệu?}
    G -- Không --> X3
    G -- Có --> H[Thực thi, ghi nhật ký, trả kết quả kèm tiêu đề bảo mật]
```
