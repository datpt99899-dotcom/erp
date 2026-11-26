# 13. Wireframe / Prototype – Thiết kế giao diện

> **Lưu ý về công cụ**: bộ tài liệu này **không kèm tệp Figma**. Thay vào đó có (1) sơ đồ bố cục dạng khung dây (wireframe) bằng văn bản và Mermaid, (2) ảnh chụp **giao diện thật** của hệ thống đã hoàn thiện (prototype chạy được) kèm chú thích. Các ảnh có thể dùng làm nền để dựng lại trên Figma.

## 1. Bố cục chung
```mermaid
flowchart TB
    subgraph PAGE[Trang ứng dụng]
        direction LR
        SB["THANH BÊN<br/>Logo, thương hiệu<br/>Menu theo phân hệ<br/>(Thu gọn được)<br/>Ghim 'Menu nhanh'"]
        subgraph MAIN[Khung chính]
            direction TB
            HD["ĐẦU TRANG: Tải lại | Menu tài khoản | THANH BIỂU TƯỢNG BÊN PHẢI: tìm chức năng, thông báo..."]
            TABS["THANH TAB: nhiều trang mở cùng lúc"]
            BODY["VÙNG NỘI DUNG<br/>Tiêu đề trang + nút hành động<br/>Bộ lọc (bên phải) + Bảng/biểu mẫu"]
        end
    end
    SB --- MAIN
    HD --> TABS --> BODY
```

Ba mẫu trang lặp lại ở mọi phân hệ:

| Mẫu | Cấu trúc | Ví dụ |
|---|---|---|
| Danh sách | Tiêu đề + nút *Thêm mới*, *Xuất Excel*; bảng; bộ lọc bên phải (tự gửi khi đổi) | Đơn hàng, khách hàng, tồn kho |
| Biểu mẫu chứng từ | Phần đầu (đối tác, ngày, kho...) + bảng nhiều dòng (thêm/xóa dòng) + khối tổng tiền + nút Lưu nháp / Ghi sổ | Đơn hàng, phiếu xuất, hóa đơn nhận hàng |
| Báo cáo | Tiêu đề, kỳ báo cáo, bảng kèm dòng tổng, ghi chú; nút *Xuất Excel*, *In / Lưu PDF*; bộ lọc bên phải | KQKD, cân đối, nhập xuất tồn |

## 2. Khung dây các màn hình chính

### 2.1 Đăng nhập
```
+--------------------------------------+
|              [Logo] Lộc Việt ERP      |
|  Mã công ty   [____________________]  |
|  Tên đăng nhập[____________________]  |
|  Mật khẩu     [____________________]  |
|              [   Đăng nhập   ]        |
|   Đăng ký công ty mới                 |
+--------------------------------------+
```
Ảnh thật: ![Đăng nhập](../anh/01-dang-nhap.png)

### 2.2 Bảng điều khiển
```
+-------+---------------------------------------------------------+
| Menu  | [KPI Doanh thu tháng][Phải thu][Phải trả][Tiền trong quỹ]|
|       | [Cột: doanh thu 12 tháng   ][Cột: thu - chi 12 tháng]    |
|       | [Tháng này nổi bật: thanh ngang khách mua nhiều,         |
|       |  mặt hàng bán chạy, đơn quá hạn thanh toán]              |
|       | [Vành khuyên: cơ cấu doanh thu][Vành khuyên: tồn kho]    |
|       | [Hàng dưới mức tồn tối thiểu]                            |
+-------+---------------------------------------------------------+
```
![Bảng điều khiển](../anh/02-bang-dieu-khien.png)

### 2.3 Danh sách đơn hàng và chi tiết đơn
```
+-------+---------------------------------+-----------+
| Menu  | Đơn hàng của khách  [+ Thêm] [Excel] | BỘ LỌC    |
|       | Số | Ngày | Khách | Tổng | Trạng thái | Từ ngày   |
|       | ...                              | Đến ngày  |
|       | ...                              | Trạng thái|
+-------+---------------------------------+-----------+
```
| Danh sách | Chi tiết |
|---|---|
| ![Danh sách đơn](../anh/03-don-hang-khach.png) | ![Chi tiết đơn](../anh/04-chi-tiet-don-hang.png) |

### 2.4 Kho và tiền
| Tồn kho | Phiếu thu, chi |
|---|---|
| ![Tồn kho](../anh/05-ton-kho.png) | ![Thu chi](../anh/06-phieu-thu-chi.png) |

### 2.5 Công nợ
| Công nợ khách hàng | Tuổi nợ phải thu |
|---|---|
| ![Công nợ](../anh/07-cong-no-khach-hang.png) | ![Tuổi nợ](../anh/08-tuoi-no-phai-thu.png) |

### 2.6 Kế toán
| Kết quả kinh doanh | Bảng cân đối kế toán | Sổ cái |
|---|---|---|
| ![KQKD](../anh/09-ket-qua-kinh-doanh.png) | ![Cân đối](../anh/10-can-doi-ke-toan.png) | ![Sổ cái](../anh/11-so-cai.png) |

### 2.7 Nhân sự và lương
| Chấm công | Bảng lương |
|---|---|
| ![Chấm công](../anh/12-cham-cong.png) | ![Bảng lương](../anh/13-bang-luong.png) |

### 2.8 CRM, thuế, báo cáo khác
| Cơ hội bán hàng | Tờ khai thuế |
|---|---|
| ![CRM](../anh/14-co-hoi-ban-hang.png) | ![Thuế](../anh/15-to-khai-thue.png) |

| Doanh thu theo tháng | Giá trị tồn kho | Nhập xuất tồn |
|---|---|---|
| ![Doanh thu](../anh/16-doanh-thu-theo-thang.png) | ![Giá trị tồn](../anh/17-gia-tri-ton-kho.png) | ![NXT](../anh/18-nhap-xuat-ton.png) |

## 3. Luồng điều hướng (prototype flow)
```mermaid
flowchart LR
    DN[Đăng nhập] --> DB[Bảng điều khiển]
    DB --> BH[Đơn hàng] --> CT[Chi tiết đơn] --> XK[Phiếu xuất kho] --> HD[Hóa đơn GTGT]
    CT --> PT[Phiếu thu] --> CN[Công nợ]
    DB --> KHO[Tồn kho] --> NXT[Nhập xuất tồn]
    DB --> KT[Sổ cái] --> BCTC[KQKD, Cân đối] --> KC[Kết chuyển, đóng tháng]
    DB --> NS[Chấm công] --> BL[Bảng lương] --> TK[Tờ khai thuế]
```

## 4. Quy ước thiết kế
| Yếu tố | Quy ước |
|---|---|
| Màu | Biến màu CSS; chế độ sáng/tối theo hệ điều hành; màu biểu đồ lấy cùng bảng màu |
| Trạng thái | Nhãn màu: nháp (xám), đang xử lý (xanh nhạt), hoàn tất (xanh), đã hủy (đỏ) |
| Số | Căn phải, phân tách hàng nghìn kiểu Việt Nam (1.234.567,89) |
| Nút | Nút chính (hành động ghi sổ) nổi bật; nút nhỏ cho thao tác phụ |
| Phản hồi | Thông báo thành công/lỗi hiện đầu trang; trường lỗi tô viền |
| In | Bản in ẩn menu, bộ lọc, nút; A4 ngang; lặp tiêu đề cột |
| Truy cập | Biểu đồ có `aria-label`, `<title>`; điều hướng bằng bàn phím cho biểu mẫu |

## 5. Hướng dẫn dựng lại trên Figma
1. Tạo khung 1440×900; dựng *Component* cho thanh bên, đầu trang, thẻ KPI, bảng, bộ lọc, nút, nhãn trạng thái.
2. Dùng các ảnh ở `docs/anh/` làm lớp tham chiếu (đặt khóa, độ mờ 40%).
3. Dựng 3 *Template* (Danh sách, Biểu mẫu chứng từ, Báo cáo) rồi nhân bản cho từng màn hình.
4. Nối *Prototype* theo sơ đồ luồng ở mục 3.
