# Kế toán và hạch toán

Hệ thống dùng một **sổ cái tự dựng lại từ chứng từ**. Người dùng nhập chứng từ nghiệp vụ (đơn hàng, phiếu kho, phiếu thu chi, bảng lương...) và ghi sổ; bút toán kép được sinh ra tự động theo bảng ánh xạ bên dưới, không cần nhập hai lần.

## Nguyên lý

```mermaid
flowchart LR
    CT["Chứng từ đã ghi sổ<br/>đơn bán, phiếu xuất kho, hóa đơn nhận hàng,<br/>phiếu thu chi, bảng lương, điều chỉnh công nợ"] --> DB1["HachToan::dong_bo()<br/>trong một giao dịch"]
    DB1 -->|xóa bút toán nguon ≠ thu_cong<br/>rồi dựng lại| BT[("but_toan + but_toan_dong")]
    TC["Bút toán nhập tay<br/>nguon = thu_cong"] --> BT
    BT --> SC["Sổ nhật ký, sổ cái"]
    BT --> CDPS["Cân đối phát sinh"]
    BT --> BCDKT["Bảng cân đối kế toán"]
    BT --> KQKD["Kết quả kinh doanh"]
```

- Bút toán tự sinh được dựng từ chứng từ **đang ở trạng thái ghi sổ**. Bỏ ghi sổ một phiếu thì bút toán của nó biến mất theo (kiểm thử p31e).
- Sổ được **lưu**, không dựng lại mỗi lần xem: mỗi lần mở sổ hoặc báo cáo, hệ thống tính một dấu vân tay (checksum) các cột chứng từ mà quy tắc hạch toán dùng và so với dấu đã lưu. Trùng thì dùng sổ đã lưu; khác (chứng từ đổi, bỏ ghi sổ, sửa trực tiếp bằng SQL, khôi phục sao lưu, hoặc bút toán tự sinh bị xóa) thì dựng lại. Dữ liệu mẫu: dựng lại mất khoảng 2 giây, dùng sổ đã lưu khoảng 0,05 giây (kiểm thử p42). Sửa quy tắc hạch toán thì tăng `HachToan::PHIEN_BAN_QUY_TAC` để mọi công ty dựng lại một lần.
- Bút toán chỉ được tạo khi tổng Nợ bằng tổng Có; chứng từ lệch sẽ bị bỏ qua thay vì làm sai sổ.
- Bút toán nhập tay được giữ nguyên, có thể sửa và xóa riêng.
- Ưu điểm: sửa một quy tắc hạch toán là toàn bộ sổ tự đúng theo. Đánh đổi: mỗi lần dữ liệu đổi thì dựng lại toàn bộ sổ của công ty (chưa dựng tăng dần) và việc tính dấu vân tay quét các bảng nguồn, phù hợp quy mô vừa và nhỏ như dữ liệu mẫu (gần 4.000 bút toán).

## Hệ thống tài khoản

Hệ thống tài khoản rút gọn theo kế toán doanh nghiệp Việt Nam, tạo tự động cho mỗi công ty:

| Tài khoản | Tên | Loại | Số dư thường |
|---|---|---|---|
| 111 | Tiền mặt | Tài sản | Nợ |
| 112 | Tiền gửi ngân hàng | Tài sản | Nợ |
| 131 | Phải thu của khách hàng | Tài sản | Nợ |
| 133 | Thuế GTGT được khấu trừ | Tài sản | Nợ |
| 156 | Hàng hóa | Tài sản | Nợ |
| 331 | Phải trả cho người bán | Nợ phải trả | Có |
| 334 | Phải trả người lao động | Nợ phải trả | Có |
| 3334 | Thuế thu nhập doanh nghiệp phải nộp | Nợ phải trả | Có |
| 821 | Chi phí thuế TNDN | Chi phí | Nợ |
| 3331 | Thuế GTGT phải nộp | Nợ phải trả | Có |
| 3335 | Thuế thu nhập cá nhân | Nợ phải trả | Có |
| 3383 | Bảo hiểm xã hội | Nợ phải trả | Có |
| 411 | Vốn đầu tư của chủ sở hữu | Vốn | Có |
| 421 | Lợi nhuận sau thuế chưa phân phối | Vốn | Có |
| 511 | Doanh thu bán hàng | Doanh thu | Có |
| 515 | Doanh thu hoạt động tài chính (lãi tỷ giá) | Doanh thu | Có |
| 711 | Thu nhập khác | Doanh thu | Có |
| 632 | Giá vốn hàng bán | Chi phí | Nợ |
| 635 | Chi phí tài chính (lỗ tỷ giá) | Chi phí | Nợ |
| 642 | Chi phí quản lý doanh nghiệp | Chi phí | Nợ |
| 811 | Chi phí khác | Chi phí | Nợ |

Người dùng có thể thêm tài khoản riêng; tài khoản hệ thống không xóa được.

## Bảng ánh xạ chứng từ sang bút toán

| Chứng từ (điều kiện) | Nợ | Có |
|---|---|---|
| Số dư đầu của quỹ (ngày 01/01/2000) | 111 hoặc 112 | 411 |
| Đơn bán hàng (đã xác nhận trở đi) | 131 (tổng thanh toán) | 511 (chưa thuế), 3331 (thuế) |
| Khách trả lại hàng | 511, 3331 | 131 |
| Hóa đơn nhận hàng (đã ghi sổ) | 156 (chưa thuế), 133 (thuế) | 331 |
| Trả lại hàng nhà cung cấp | 331 | 156, 133 |
| Xuất kho bán hàng: giá vốn | 632 | 156 |
| Nhập lại hàng khách trả: hoàn giá vốn | 156 | 632 |
| Chi phí bổ sung đã ghi sổ (vận chuyển, bốc xếp) cộng vào giá hàng tồn | 156 | 642 |
| Nhập kho khác, kiểm kê thừa | 156 | 411 (phiếu kho) hoặc 711 (kiểm kê, chuyển kho) |
| Xuất kho khác, kiểm kê thiếu | 811 | 156 |
| Phiếu thu từ khách | 111 / 112 | 131 (giá trị công nợ), 515 nếu có lãi tỷ giá |
| Phiếu thu từ nhà cung cấp (hoàn tiền) | 111 / 112 | 331 |
| Phiếu thu khác (không công nợ) | 111 / 112 | 711 |
| Phiếu chi trả nhà cung cấp | 331 | 111 / 112 |
| Phiếu chi hoàn tiền khách | 131 | 111 / 112 |
| Phiếu chi chi phí (không công nợ) | 642 | 111 / 112 |
| Phiếu chi trả lương | 334 | 111 / 112 |
| Phiếu chi nộp thuế GTGT | 3331 | 111 / 112 |
| Phiếu chi nộp thuế TNCN | 3335 | 111 / 112 |
| Phiếu chi nộp BHXH, thuế khác | 3383 | 111 / 112 |
| Phiếu chi có lỗ tỷ giá | 635 (thêm vào bên Nợ) | |
| Điều chỉnh tăng công nợ khách | 131 | 711 |
| Điều chỉnh giảm công nợ khách | 811 | 131 |
| Điều chỉnh tăng công nợ nhà cung cấp | 811 | 331 |
| Điều chỉnh giảm công nợ nhà cung cấp | 331 | 711 |
| Bảng lương (đã ghi sổ, ngày cuối tháng) | 642 (tổng thu nhập) | 3383 (BHXH người lao động), 3335 (thuế TNCN), 334 (thực lĩnh) |
| Chuyển kho giữa hai kho | không phát sinh bút toán (tồn kho tổng không đổi) | |

Tiền gửi 112 được dùng khi quỹ là tài khoản ngân hàng, 111 khi là tiền mặt.

Ghi chú:
- Công nợ **ghi theo công nợ**, tiền **ghi theo thực thu thực chi**. Với ngoại tệ, phần chênh giữa hai giá trị là 515 (lãi) hoặc 635 (lỗ).
- Doanh thu ghi nhận từ lúc đơn được xác nhận (cùng cơ sở với báo cáo công nợ), giá vốn ghi nhận từ lúc xuất kho; nên đơn đã xác nhận nhưng chưa xuất kho có doanh thu nhưng chưa có giá vốn.
- Số dư đầu quỹ ghi vào ngày 01/01/2000 để luôn nằm trước mọi kỳ báo cáo.

## Báo cáo tài chính

| Báo cáo | Cách tính |
|---|---|
| Sổ nhật ký chung và sổ cái | Liệt kê dòng bút toán theo tài khoản, số dư lũy kế, lọc theo kỳ và đối tượng |
| Cân đối phát sinh | Số dư đầu, phát sinh Nợ, Có và số dư cuối của từng tài khoản |
| Kết quả kinh doanh | Doanh thu (511, 515, 711) trừ giá vốn (632) và chi phí (635, 642, 811) trong kỳ |
| Bảng cân đối kế toán | Tài sản (loại 1) bằng Nợ phải trả cộng Vốn; lợi nhuận chưa kết chuyển được cộng vào vốn để cân |

### Kết chuyển cuối kỳ

Chức năng **Kết chuyển** gom số dư doanh thu và chi phí đến một ngày chọn vào **421**, tạo bút toán nhập tay kèm ghi chú. Sau kết chuyển, tài khoản loại doanh thu và chi phí về 0 và lãi (lỗ) nằm trong 421.

## Kiểm tra tính đúng

Với bộ dữ liệu mẫu 5 tháng, những điều sau được xác nhận bằng truy vấn (khi phát triển):

- Bảng cân đối kế toán cân (tài sản bằng nguồn vốn).
- Mọi bút toán có tổng Nợ bằng tổng Có.
- Công nợ phải thu trên sổ cái (131) trùng với báo cáo công nợ khách hàng, phải trả (331) trùng với báo cáo công nợ nhà cung cấp.

**Đối chiếu kho và sổ cái:** báo cáo *Đối chiếu kho và sổ cái* (menu Báo cáo, cần quyền kế toán) so số dư tài khoản 156 với giá trị tồn kho dựng từ sổ kho tại một ngày, báo KHỚP hoặc CHÊNH LỆCH. Trên dữ liệu mẫu hai số khớp ở mọi cuối tháng (chênh dưới 1 đồng ở các mốc tháng, khoảng 15 nghìn đồng trên 436 triệu ở hiện tại do làm tròn giá vốn bình quân). Nguyên nhân từng gây lệch 66.060.000 đ là chi phí bổ sung cộng vào giá vốn tồn kho nhưng chưa vào sổ cái; nay được hạch toán Nợ 156 / Có 642 (giả định khoản chi đã được ghi nhận vào 642 qua phiếu chi chi phí).

Các bộ kiểm thử p31 (sổ cái), p29 (tỷ giá), p18 và p19 (lương, thuế) kiểm tra từng quy tắc ở trên.


## Thuế thu nhập doanh nghiệp (tạm tính)

Thuế suất đặt ở *Cài đặt công ty* (`thue_suat_tndn`, mặc định 20%, từ 0 đến 100). Báo cáo kết quả kinh doanh hiện thuế TNDN tạm tính và lợi nhuận sau thuế (chỉ là ước tính quản trị, không ghi sổ). Khi kết chuyển cuối kỳ có lãi và chọn "ghi nhận thuế", hệ thống ghi thêm Nợ 821 / Có 3334 rồi kết chuyển 821, chỉ phần lãi sau thuế vào 421. Đây là ước tính: chưa điều chỉnh chi phí không được trừ hay chuyển lỗ.
