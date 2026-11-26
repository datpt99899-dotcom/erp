# Kiến trúc hệ thống

Hệ thống là một ứng dụng PHP theo mô hình MVC tự dựng, không dùng framework. Tất cả yêu cầu đi qua một cửa duy nhất (`public/index.php`), được định tuyến tới controller, controller gọi model và dịch vụ, rồi trả về view.

## 1. Các lớp

```mermaid
flowchart TB
    TD["Trình duyệt<br/>HTML + CSS + JS thuần"] -->|HTTP| FC["public/index.php<br/>front controller"]
    FC --> KD["loi/khoi_dong.php<br/>nạp lớp, phiên, xử lý lỗi"]
    KD --> RT["Router<br/>cau_hinh/tuyen.php (375 tuyến)"]
    RT --> MW{{"Kiểm tra: đăng nhập, khu vực,<br/>CSRF, quyền, hạn dùng gói"}}
    MW --> CT["Controller<br/>ung_dung/dieu_khien (48 lớp)"]
    CT --> DV["Dịch vụ<br/>ung_dung/dich_vu<br/>HachToan, TonKho, TinhLuong, KhoaSo..."]
    CT --> MH["Model<br/>ung_dung/mo_hinh"]
    DV --> MH
    MH --> CS["CoSoDuLieu (PDO)<br/>truy vấn tham số hóa, giao dịch"]
    CS --> DB[("MySQL / MariaDB<br/>88 bảng")]
    CT --> VW["View PHP<br/>ung_dung/giao_dien"]
    VW --> TD
```

| Thư mục | Vai trò |
|---|---|
| `ung_dung/loi` | Lõi: `Router`, `Controller`, `Model`, `View`, `CoSoDuLieu`, `XacThuc`, `Csrf`, `KiemTra` (kiểm tra dữ liệu), `PhanTrang`, `Flash`, `Loi` |
| `ung_dung/cau_hinh` | Khai báo thuần dữ liệu: tuyến, menu, quyền, vai trò mẫu, danh mục chung, biểu thuế TNCN |
| `ung_dung/dieu_khien` | Controller: nhận yêu cầu, kiểm tra dữ liệu, gọi nghiệp vụ, chuyển hướng hoặc hiển thị |
| `ung_dung/mo_hinh` | Model: truy vấn theo từng bảng, tự gắn điều kiện công ty, xóa mềm |
| `ung_dung/dich_vu` | Nghiệp vụ dùng chung giữa nhiều controller |
| `ung_dung/giao_dien` | View PHP theo phân hệ, bố cục chung |

## 2. Vòng đời một yêu cầu ghi dữ liệu

Ví dụ: lưu một đơn hàng bán.

```mermaid
sequenceDiagram
    actor U as Người dùng
    participant R as Router
    participant M as Kiểm tra chung
    participant C as DonHangKhachController
    participant Mo as Model (DonHangKhach)
    participant K as KhoaSo / DaySo
    participant DB as CSDL
    participant NK as NhatKy

    U->>R: POST /don-hang-khach/tao-moi (kèm _csrf)
    R->>M: xác thực phiên, khu vực, CSRF, quyền don_hang_khach.tao
    M-->>R: hợp lệ
    R->>C: gọi hành động
    C->>C: làm sạch và kiểm tra dữ liệu (KiemTra)
    C->>K: ngày có thuộc kỳ đã khóa sổ?
    K-->>C: không
    C->>DB: BEGIN
    C->>K: lấy số chứng từ kế tiếp (DaySo)
    C->>Mo: ghi đơn và các dòng (cong_ty_id tự gắn)
    Mo->>DB: INSERT tham số hóa
    C->>NK: ghi nhật ký thao tác
    C->>DB: COMMIT
    C-->>U: 302 chuyển tới trang chi tiết đơn + thông báo
```

Khi có lỗi: giao dịch được hoàn tác, người dùng quay lại biểu mẫu với dữ liệu đã nhập và danh sách lỗi. Lỗi không lường trước được ghi vào `luu_tru/nhat_ky` và hiển thị trang lỗi chung, không lộ chi tiết khi tắt chế độ gỡ lỗi.

## 3. Đa công ty trên một CSDL

Mọi bảng nghiệp vụ có cột `cong_ty_id`. Lớp `Model` cơ sở lấy công ty hiện tại từ phiên (`CongTyHienTai`) và tự thêm điều kiện này vào mọi truy vấn đọc, sửa, xóa; khi ghi thì tự điền giá trị. Bộ kiểm thử p3 kiểm tra việc công ty này không thể xem hoặc sửa dữ liệu của công ty khác, kể cả khi đoán mã trong địa chỉ.

```mermaid
flowchart LR
    subgraph Khu_he_thong["Khu quản trị hệ thống (/he-thong)"]
        QT["quan_tri_vien_he_thong"]
    end
    subgraph Khu_cong_ty["Khu công ty"]
        CT1["Công ty A<br/>người dùng, vai trò, chi nhánh"]
        CT2["Công ty B"]
    end
    QT -->|duyệt, khóa, gói, hết hạn| CT1
    QT --> CT2
    CT1 --- D1[("Dữ liệu cong_ty_id = A")]
    CT2 --- D2[("Dữ liệu cong_ty_id = B")]
    D1 --- DB[("Một CSDL dùng chung")]
    D2 --- DB
```

Hai khu vực có phiên đăng nhập và bộ tuyến riêng; tài khoản công ty không vào được khu hệ thống và ngược lại.

## 4. Các cơ chế toàn vẹn dữ liệu

| Cơ chế | Cách làm | Nơi thực hiện |
|---|---|---|
| Giao dịch | Ghi sổ, xuất kho, bảng lương chạy trong một giao dịch, lỗi thì hoàn tác | `CoSoDuLieu::giao_dich` |
| Khóa lạc quan | Cột `phien_ban`; sửa một bản ghi đã bị người khác đổi thì bị từ chối | `Model` |
| Xóa mềm | Cột `da_xoa`; chứng từ đã dùng không bị xóa cứng, danh mục đang dùng bị chặn xóa | `Model`, controller |
| Khóa sổ theo tháng | Không thêm, sửa, xóa chứng từ trong kỳ đã đóng; chụp tồn kho cuối tháng | `KhoaSo`, `DongKho` |
| Tồn kho không âm | Chặn xuất vượt tồn (có thể bật cho phép tồn âm theo công ty), kể cả hàng đã giữ cho đơn | `TonKho`, `KhoService` |
| Dãy số chứng từ | Bộ đếm theo công ty, loại chứng từ, năm; tiền tố và độ dài cấu hình được | `DaySo` |
| Nhật ký thao tác | Ghi ai, khi nào, làm gì, trên bản ghi nào | `NhatKy` |

## 5. Bảo mật ứng dụng

- Mật khẩu băm bcrypt; khóa tài khoản 15 phút sau 5 lần sai; phiên hết hạn sau 120 phút; đổi mã phiên khi đăng nhập.
- Mọi biểu mẫu POST mang mã CSRF; bộ kiểm thử p6 duyệt toàn bộ tuyến POST để chắc chắn thiếu mã sẽ trả về 419.
- Tất cả đầu ra qua hàm `e()` thoát ký tự; truy vấn dùng tham số PDO; đầu vào được làm sạch (kiểm thử XSS ở p37).
- `.htaccess` chặn truy cập trực tiếp vào thư mục mã, nhật ký, sao lưu; chỉ `public/` được phục vụ.
- Tệp tải lên (nhập dữ liệu, khôi phục) được kiểm tra loại và nội dung; có kiểm thử với tệp độc hại.

Chi tiết phân quyền: [phan-quyen-bao-mat.md](phan-quyen-bao-mat.md).
