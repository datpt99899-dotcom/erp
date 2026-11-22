# Quy trình nghiệp vụ

Các sơ đồ dưới đây mô tả luồng thực tế của hệ thống: chứng từ nào sinh ra chứng từ nào, thay đổi tồn kho, công nợ và sổ cái ở bước nào.

## 1. Bán hàng đến thu tiền (Order-to-Cash)

```mermaid
flowchart LR
    A["Khách hàng"] --> B["Cơ hội bán hàng (CRM)"]
    B --> C["Đơn hàng bán<br/>nhap"]
    C -->|xác nhận| D["dang_xu_ly<br/>giữ hàng, ghi nhận công nợ,<br/>ghi nhận doanh thu"]
    D --> E["Phiếu xuất kho<br/>ghi sổ: trừ tồn, tính giá vốn"]
    E --> F["da_giao_hang"]
    F --> G["Hóa đơn GTGT đầu ra"]
    F --> H["Phiếu thu<br/>tiền mặt / ngân hàng"]
    H --> I["hoan_tat<br/>khi đã giao đủ và thu đủ"]
    E -.->|hàng bị trả| J["Trả lại hàng khách<br/>nhập lại kho, giảm doanh thu và công nợ"]
    C -.-> X["da_huy"]
    D -.-> X
```

Điểm cần biết:
- **Hạn mức công nợ**: khi tổng nợ vượt hạn mức của khách, hệ thống cảnh báo (bảng điều khiển và báo cáo tuổi nợ).
- **Bảng giá**: giá bán tự lấy theo bảng giá phù hợp nhất (khách riêng, nhóm khách, số lượng, hiệu lực).
- **Đa tiền tệ**: đơn bằng USD ghi tỷ giá lúc lập đơn; khi thu tiền ở tỷ giá khác, phần chênh được hạch toán vào 515 hoặc 635, còn công nợ vẫn giảm đúng giá trị gốc.
- **Hàng sản xuất theo đơn**: có thể đánh dấu đơn đã sản xuất xong (`da_san_xuat_xong`) trước khi giao.

### Trạng thái đơn hàng bán

```mermaid
stateDiagram-v2
    [*] --> nhap
    nhap --> dang_xu_ly: xác nhận
    nhap --> da_huy: hủy
    dang_xu_ly --> da_san_xuat_xong: đánh dấu sản xuất xong
    dang_xu_ly --> da_giao_hang: xuất kho đủ
    da_san_xuat_xong --> da_giao_hang: xuất kho đủ
    da_giao_hang --> hoan_tat: giao đủ và thu đủ tiền
    dang_xu_ly --> da_huy: hủy
    hoan_tat --> [*]
    da_huy --> [*]
```

## 2. Mua hàng đến thanh toán (Procure-to-Pay)

```mermaid
flowchart LR
    A["Đề xuất mua<br/>(tồn dưới mức tối thiểu,<br/>trừ hàng đang chờ nhận)"] --> B["Đơn đặt nhà cung cấp"]
    B -->|xác nhận| C["dang_xu_ly"]
    C --> D["Hóa đơn nhận hàng<br/>ghi sổ: nhập kho, ghi công nợ phải trả"]
    D --> E["Chi phí bổ sung<br/>vận chuyển, bốc xếp..."]
    E -->|phân bổ theo giá trị<br/>hoặc số lượng| F["Giá vốn nhập được cập nhật"]
    D --> G["Phiếu chi trả nhà cung cấp"]
    D -.->|hàng lỗi| H["Trả lại hàng nhà cung cấp"]
    G --> I["hoan_tat"]
```

Chi phí bổ sung không được ghi sổ nếu hết tồn của hàng cần phân bổ; hóa đơn nhận hàng gốc không thể bỏ ghi sổ khi đã có chi phí bổ sung gắn vào (kiểm thử p22).

## 3. Kho

```mermaid
flowchart TB
    NK["Nhập kho<br/>(mua hàng, nhập khác, trả hàng khách)"] --> TK[("Sổ kho + Tồn kho<br/>giá vốn bình quân")]
    XK["Xuất kho<br/>(bán hàng, xuất khác, trả hàng NCC)"] --> TK
    CK["Phiếu chuyển kho<br/>xuất kho A, nhập kho B, giữ nguyên giá vốn"] --> TK
    KK["Phiếu kiểm kê<br/>chênh lệch thực tế - sổ sách"] --> TK
    SX["Lệnh sản xuất<br/>trừ nguyên liệu theo định mức, nhập thành phẩm"] --> TK
    TK --> BC1["Thẻ kho"]
    TK --> BC2["Nhập xuất tồn"]
    TK --> BC3["Giá trị tồn kho đến ngày"]
    TK --> BC4["Hàng tồn chậm"]
    DT["Đóng tháng"] -->|chụp tồn cuối tháng| TK
```

Giá vốn tính theo **bình quân gia quyền di động**; chuyển kho giữ nguyên giá vốn nên không phát sinh lãi lỗ. Đơn hàng đang xử lý giữ chỗ tồn (`giu`), nên kiểm kê hoặc xuất khác không lấy mất hàng đã hứa cho khách.

## 4. Thu, chi và công nợ

```mermaid
flowchart LR
    DH["Đơn bán / Hóa đơn nhận hàng"] --> CN[("Công nợ theo đối tác")]
    PT["Phiếu thu"] -->|giảm phải thu| CN
    PC["Phiếu chi"] -->|giảm phải trả| CN
    DC["Điều chỉnh công nợ<br/>tăng / giảm có lý do"] --> CN
    PT --> Q[("Quỹ tiền mặt / ngân hàng<br/>số dư không được âm")]
    PC --> Q
    CN --> R1["Công nợ khách hàng"]
    CN --> R2["Công nợ nhà cung cấp"]
    CN --> R3["Tuổi nợ phải thu / phải trả"]
```

Phiếu chi không ghi sổ được nếu quỹ không đủ tiền. Phiếu thu, phiếu chi cũng dùng cho các khoản không phải công nợ (lương, thuế, chi phí) thông qua *lý do thu chi*.

## 5. Chấm công, lương và thuế

```mermaid
flowchart TB
    NV["Hồ sơ nhân viên<br/>lương cơ bản, phụ cấp, người phụ thuộc"] --> CC["Chấm công theo ngày<br/>đi làm, nửa ngày, phép, lễ, vắng,<br/>giờ tăng ca"]
    CC --> TH["Tổng hợp công trong tháng"]
    TH --> BL["Bảng lương tháng<br/>thu nhập, BHXH người lao động,<br/>giảm trừ gia cảnh, thuế TNCN lũy tiến"]
    CH["Thông số lương và biểu thuế TNCN<br/>(biểu cũ và mới theo ngày hiệu lực)"] --> BL
    BL -->|ghi sổ| SC["Sổ cái:<br/>Nợ 642 / Có 334, 3383, 3335"]
    BL --> PL["Phiếu lương từng người"]
    BL --> PC1["Phiếu chi trả lương<br/>Nợ 334 / Có 111, 112"]
    BL --> NT["Nộp thuế TNCN, nộp BHXH<br/>Nợ 3335, 3383 / Có 111, 112"]
    DT["Đóng tháng"] -->|chụp thông số| BL
```

Thông số lương (mức giảm trừ, tỷ lệ bảo hiểm) được **chụp lại trên từng bảng lương**, và biểu thuế TNCN chọn theo ngày hiệu lực, nên bảng lương tháng cũ được tính đúng theo quy định lúc đó và không đổi khi cập nhật thông số mới (kiểm thử p18c, p18e).

## 6. Thuế GTGT và hóa đơn

```mermaid
flowchart LR
    HDR["Hóa đơn GTGT đầu ra<br/>từ đơn bán"] --> TK["Tờ khai GTGT theo kỳ<br/>và theo thuế suất"]
    HDV["Hóa đơn đầu vào<br/>từ nhận hàng"] --> TK
    TK --> TT["Thuế phải nộp =<br/>đầu ra - đầu vào được khấu trừ"]
    TT --> NT["Nộp thuế<br/>phiếu chi, Nợ 3331 / Có 111, 112"]
    HDR --> HT["Trạng thái: nhap, da_phat_hanh, da_huy"]
```

Hàng trả lại được trừ ra khỏi hóa đơn đầu ra và đầu vào khi lập tờ khai (kiểm thử p23).

## 7. Cuối kỳ: đóng tháng và kết chuyển

```mermaid
flowchart TB
    S["Rà soát: chứng từ nháp chưa ghi sổ,<br/>tồn kho, công nợ"] --> D["Đóng tháng<br/>chỉ đóng liên tiếp từ tháng đã đóng cuối cùng"]
    D --> L["Khóa mọi chứng từ trong tháng"]
    D --> SN["Chụp tồn kho và thông số lương"]
    D --> BC["Báo cáo tháng ổn định:<br/>KQKD, bảng cân đối, thuế"]
    KC["Kết chuyển doanh thu, chi phí<br/>sang 421"] --> BCD["Bảng cân đối kế toán"]
    D --> KC
    M["Mở lại tháng<br/>(quyền riêng)"] -.-> L
```

## 8. CRM và công việc

```mermaid
flowchart LR
    KH["Khách hàng tiềm năng"] --> CH["Cơ hội bán hàng<br/>giai đoạn: mới tiếp cận,<br/>đã gửi báo giá, thắng, thua<br/>(danh mục cấu hình được)"]
    CH --> SK["Sự kiện chăm sóc<br/>gọi điện, gặp, gửi báo giá"]
    CH --> CV["Công việc có hạn,<br/>mức ưu tiên, người phụ trách"]
    CH -->|thắng| DH["Đơn hàng bán"]
    CV --> BD["Bảng điều khiển:<br/>việc quá hạn của tôi"]
```
