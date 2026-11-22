# Hướng dẫn sử dụng

Hướng dẫn nhanh cho người dùng cuối, dựa trên công ty mẫu (mã công ty `demo`, xem [dữ liệu mẫu](du-lieu-mau.md)).

![Đăng nhập](anh/01-dang-nhap.png)

## 1. Đăng nhập

Nhập **mã công ty**, **tên đăng nhập** và **mật khẩu** tại `/dang-nhap`. Sai 5 lần liên tiếp sẽ bị khóa 15 phút. Phiên tự hết sau 120 phút không hoạt động. Quản trị hệ thống đăng nhập riêng tại `/he-thong/dang-nhap`.

## 2. Bố cục màn hình

- **Thanh bên trái**: các phân hệ (CRM, Bán hàng, Mua hàng, Kho bãi, Công việc, Sản xuất, Tiền, Tiền lương, Nộp thuế, Báo cáo, Thiết lập). Chỉ hiện phân hệ bạn có quyền.
- **Menu lớn**: bấm một phân hệ để mở các nhóm chức năng của nó.
- **Ô tìm nhanh**: tìm khách hàng, mặt hàng, chứng từ theo mã hoặc tên.
- **Bảng điều khiển**: doanh thu, công nợ, tồn kho, việc quá hạn theo phạm vi dữ liệu của bạn.

![Bảng điều khiển](anh/02-bang-dieu-khien.png)

## 3. Các việc thường làm

### Bán hàng
1. **Bán hàng, Đơn hàng của khách, Tạo mới**: chọn khách, kho, thêm dòng hàng. Giá tự lấy theo bảng giá, thuế theo mặt hàng.
2. Lưu (trạng thái *Nháp*), kiểm tra, bấm **Xác nhận**. Đơn bắt đầu giữ hàng và ghi nhận công nợ.
3. Tạo **Phiếu xuất kho** từ đơn, bấm **Ghi sổ** để trừ tồn kho và tính giá vốn.
4. Phát hành **Hóa đơn GTGT** nếu cần.
5. Khi khách trả tiền: **Tiền, Phiếu thu, chi, Tạo phiếu thu**, chọn đơn tương ứng.

![Chi tiết đơn hàng](anh/04-chi-tiet-don-hang.png)

### Mua hàng
**Đơn đặt nhà cung cấp**, xác nhận, **Hóa đơn nhận hàng**, ghi sổ (nhập kho, ghi công nợ phải trả), **Chi phí bổ sung** nếu có vận chuyển, rồi phiếu chi để trả tiền. Trang **Báo cáo, Đề xuất mua hàng** gợi ý hàng cần đặt khi tồn dưới mức tối thiểu.

### Kho
Nhập, xuất khác: **Phiếu nhập, xuất kho**. Điều chuyển giữa hai kho: **Phiếu chuyển kho**. Đối chiếu thực tế: **Phiếu kiểm kê** (có cột tồn sổ sách và chênh lệch tự tính). Xem **Tồn kho**, **Nhập – xuất – tồn**, **Giá trị tồn kho**.

![Tồn kho](anh/05-ton-kho.png)

### Tiền và công nợ
Mỗi quỹ (tiền mặt, ngân hàng) có số dư riêng; phiếu chi không ghi sổ được nếu quỹ không đủ. Xem **Công nợ khách hàng**, **Công nợ nhà cung cấp**, **Tuổi nợ phải thu, phải trả**. Dùng **Điều chỉnh công nợ** (có lý do) khi cần xóa nợ hoặc ghi tăng nợ.

![Công nợ khách hàng](anh/07-cong-no-khach-hang.png)

### Chấm công, lương, thuế
1. **Tiền lương, Nhân viên**: hồ sơ, lương cơ bản, người phụ thuộc.
2. **Chấm công**: nhập theo ngày (đi làm, nửa ngày, nghỉ phép...).
3. **Bảng lương**: tạo cho tháng, hệ thống tổng hợp công, tính bảo hiểm và thuế TNCN. Ghi sổ, sau đó tạo phiếu chi trả lương.
4. **Nộp thuế, Tờ khai thuế**: xem thuế GTGT phải nộp, tạo phiếu nộp thuế (số tiền được gợi ý).

![Bảng lương](anh/13-bang-luong.png)

### Kế toán và cuối kỳ
- **Sổ cái, Sổ nhật ký chung, Cân đối phát sinh, Bảng cân đối kế toán, Kết quả kinh doanh** lấy trực tiếp từ chứng từ đã ghi sổ.
- Cần bút toán ngoài các chứng từ: **Tiền, Bút toán**, tạo bút toán nhập tay.
- Cuối tháng: rà chứng từ nháp, **Đóng tháng** (khóa chứng từ của tháng, chụp tồn kho), và khi cần **Kết chuyển cuối kỳ** lãi lỗ vào 421.

![Bảng cân đối kế toán](anh/10-can-doi-ke-toan.png)

## 4. Mẹo và lưu ý

- Chứng từ **chưa ghi sổ** không ảnh hưởng tồn kho, công nợ và sổ cái.
- Muốn sửa chứng từ đã ghi sổ: **Bỏ ghi sổ** trước (nếu còn trong kỳ chưa khóa), sửa, ghi sổ lại.
- Nếu thấy "bản ghi đã bị người khác thay đổi", tải lại trang rồi sửa lại để tránh ghi đè.
- Không xóa được dữ liệu đang được dùng (khách đã có đơn, mặt hàng đã có tồn...). Dùng *ngừng hoạt động* thay vì xóa.
- Mọi thao tác quan trọng đều được ghi vào **Thiết lập, Nhật ký**.
- Thiết lập vai trò và quyền ở **Thiết lập, Vai trò và quyền**; nhập khách hàng, mặt hàng, tồn đầu kỳ từ CSV hoặc Excel ở mục nhập dữ liệu.
