# 04. AS-IS / TO-BE – Quy trình trước và sau

> Phần AS-IS là **mô tả giả định điển hình** của doanh nghiệp thương mại nhỏ chưa có ERP (Excel, sổ giấy, phần mềm kế toán rời).

## 1. Bán hàng đến thu tiền
### AS-IS
```mermaid
flowchart LR
    A[Khách gọi/nhắn đặt hàng] --> B[Kinh doanh ghi sổ tay hoặc Excel]
    B --> C[Gọi thủ kho hỏi tồn]
    C --> D[Thủ kho xuất hàng, ghi phiếu giấy]
    D --> E[Kế toán nhập lại phiếu vào Excel và phần mềm kế toán]
    E --> F[Xuất hóa đơn tay]
    F --> G[Theo dõi công nợ trong Excel]
    G --> H[Nhắc nợ khi nhớ ra]
```
| Điểm đau | Hệ quả |
|---|---|
| Hỏi tồn bằng điện thoại | Bán vượt tồn, giao chậm |
| Nhập lại 2–3 lần | Sai sót, trễ số liệu |
| Không có hạn mức công nợ | Nợ xấu |
| Giá bán nhớ hoặc tra Excel | Báo giá sai, không thống nhất |

### TO-BE
```mermaid
flowchart LR
    A[Kinh doanh lập đơn: giá tự lấy theo bảng giá] --> B{Vượt hạn mức nợ?}
    B -- Có --> B1[Cảnh báo/chặn, chờ duyệt]
    B -- Không --> C[Xác nhận: giữ hàng, ghi công nợ, hạch toán Nợ 131 / Có 511, 3331]
    B1 --> C
    C --> D[Thủ kho lập phiếu xuất: trừ tồn, tính giá vốn]
    D --> E[Hệ thống tự hạch toán giá vốn: Nợ 632 / Có 156]
    E --> F[Phát hành hóa đơn GTGT]
    F --> G[Thu tiền: phiếu thu giảm công nợ]
    G --> H[Đơn hoàn tất khi giao đủ, thu đủ]
```

## 2. Mua hàng đến thanh toán
### AS-IS
```mermaid
flowchart LR
    A[Thủ kho báo thiếu hàng qua tin nhắn] --> B[Mua hàng gọi nhà cung cấp]
    B --> C[Nhận hàng, ghi phiếu giấy]
    C --> D[Kế toán nhập hóa đơn mua, chia chi phí vận chuyển bằng ước lượng]
    D --> E[Trả tiền, đối chiếu bằng sao kê]
```
### TO-BE
```mermaid
flowchart LR
    A[Hệ thống đề xuất mua: tồn dưới mức tối thiểu] --> B[Đơn đặt NCC]
    B --> C[Hóa đơn nhận hàng: nhập kho, ghi phải trả]
    C --> D[Chi phí bổ sung phân bổ vào giá vốn theo giá trị/số lượng]
    D --> E[Phiếu chi trả NCC: giảm công nợ, quỹ không âm]
```

## 3. Lương và thuế
### AS-IS
Chấm công giấy → tổng hợp Excel → tính BHXH, thuế TNCN bằng công thức tự viết (dễ sai khi quy định đổi) → in bảng lương → kế toán nhập lại vào sổ.
### TO-BE
```mermaid
flowchart LR
    A[Chấm công theo ngày] --> B[Tổng hợp công tháng]
    B --> C[Bảng lương: BHXH, giảm trừ, TNCN lũy tiến theo biểu hiệu lực]
    C --> D[Ghi sổ tự động: 642 / 334, 3383, 3335]
    D --> E[Phiếu lương, phiếu chi trả lương, nộp thuế]
```

## 4. Kết thúc tháng
### AS-IS
Kế toán gom phiếu, đối chiếu kho thủ công, lập báo cáo trong 3–5 ngày; khó biết con số nào đúng.
### TO-BE
Đối chiếu kho – sổ cái 156 một báo cáo; KQKD và cân đối xem bất kỳ lúc nào; kết chuyển lãi lỗ và (tùy chọn) thuế TNDN tạm tính; đóng tháng khóa chứng từ và chụp tồn cuối kỳ.

## 5. So sánh tổng hợp
| Tiêu chí | AS-IS | TO-BE |
|---|---|---|
| Số lần nhập một chứng từ | 2–3 | 1 |
| Khớp kho – kế toán | Thủ công, thường lệch | Tự động, có báo cáo đối chiếu |
| Công nợ | Excel, nhắc thủ công | Hạn mức, tuổi nợ, cảnh báo |
| Phân quyền, truy vết | Không | 227 quyền, nhật ký |
| Chốt số liệu cuối tháng | Nhiều ngày | Tức thời, khóa tháng |
| Tuân thủ thay đổi quy định | Sửa công thức tay | Thông số theo ngày hiệu lực |
