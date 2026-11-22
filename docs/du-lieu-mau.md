# Dữ liệu mẫu 5 tháng

Bộ dữ liệu mô phỏng hoạt động của một doanh nghiệp thương mại có thật, để mọi màn hình và báo cáo (xem [ảnh chụp](../README.md#ảnh-chụp-màn-hình)) có số liệu đáng xem. **Toàn bộ tên, mã số thuế, số điện thoại, địa chỉ email là hư cấu.**

## Kịch bản

**Công ty TNHH Thương mại Lộc Việt** phân phối văn phòng phẩm và thiết bị văn phòng, hoạt động từ 03/07/2026 đến 20/11/2026.

| Hạng mục | Số lượng |
|---|---|
| Chi nhánh, kho | 2 (Hà Nội, TP. Hồ Chí Minh), mỗi chi nhánh một kho |
| Người dùng | 6 (gồm 5 tài khoản ở bảng bên dưới) |
| Khách hàng, nhà cung cấp | 14 và 5 |
| Mặt hàng | 34 |
| Nhân viên | 15, có chấm công đến hết ngày 20/11/2026 (1.845 dòng) |
| Đơn hàng bán | 1.295 (863 hoàn tất, 425 đã giao, 7 đang xử lý) |
| Đơn đặt nhà cung cấp, nhận hàng | 153 đơn, 149 hóa đơn nhận hàng |
| Phiếu xuất kho | 1.288 |
| Hóa đơn GTGT | 968 |
| Phiếu thu, phiếu chi | 1.148 |
| Bảng lương | 8 (theo tháng và chi nhánh) |
| Bút toán | 3.910 (4 nhập tay) |
| Cơ hội bán hàng, công việc | 10 và 10 |

Số liệu tổng hợp (tính trên bộ này): doanh thu khoảng 6,5 tỷ đồng chưa thuế, lãi trước thuế khoảng 511 triệu đồng, công nợ phải thu khoảng 2,35 tỷ đồng, trong đó 2 khách vượt hạn mức công nợ để minh họa cảnh báo.

## Cách dữ liệu được tạo

Dữ liệu **không** được chèn thẳng vào CSDL. Chương trình `tien_ich/nap_du_lieu_mau.php` đăng nhập vào hệ thống đang chạy rồi nhập liệu qua đúng các biểu mẫu như người dùng thật, bằng một máy khách HTTP nhỏ (`nap_mau/may_khach.php`) tự đọc mã CSRF và giá trị mặc định của từng biểu mẫu. Nhờ vậy:

- mọi quy tắc nghiệp vụ (khóa sổ, tồn kho không âm, hạn mức, quỹ không âm, đánh số chứng từ) đều được áp dụng; dữ liệu sai sẽ bị chính hệ thống từ chối;
- tồn kho, công nợ, sổ cái, bảng lương cùng khớp nhau.

```mermaid
flowchart TB
    S["nap_du_lieu_mau.php<br/>đăng nhập bằng tài khoản admin"] --> B1["01_danh_muc<br/>công ty, chi nhánh, kho, danh mục chung"]
    B1 --> B2["02_doi_tac_mat_hang<br/>khách, nhà cung cấp, mặt hàng, bảng giá"]
    B2 --> B3["03_nhan_su<br/>người dùng, nhân viên, thông số lương"]
    B3 --> B4["04_giao_dich<br/>mô phỏng theo ngày"]
    B4 --> B5["05_cuoi_ky<br/>bảng lương, thuế, CRM, việc"]
    subgraph MP["Vòng mô phỏng theo ngày (hàng đợi sự kiện)"]
        direction LR
        E1["Đặt hàng bán<br/>theo mùa vụ, khách, ngày trong tuần"] --> E2["Xác nhận, xuất kho, giao"]
        E2 --> E3["Phát hành hóa đơn GTGT"]
        E3 --> E4["Khách thanh toán sau 15 - 60 ngày"]
        E5["Tồn xuống mức tối thiểu"] --> E6["Đặt hàng nhà cung cấp, nhận hàng, trả tiền"]
    end
    B4 --- MP
```

Một số chi tiết kỹ thuật của chương trình:
- Chạy theo **hàng đợi sự kiện** sắp theo ngày để chứng từ luôn đúng thứ tự thời gian.
- Tự theo dõi tồn kho, kể cả phần **đã giữ** cho đơn chưa xuất, để không tạo phiếu xuất hay kiểm kê vượt tồn.
- Chọn quỹ thu chi theo **số dư hiện có** (đọc từ trang phiếu thu chi), tránh chi vượt quỹ.
- Giá bán, lương và sản lượng được cân chỉnh để công ty có lãi hợp lý, các tháng có biến động mùa vụ.
- Cố định hạt giống ngẫu nhiên (`mt_srand(20260721)`) nên chạy lại cho kết quả giống nhau.

## Cách dùng

**Cách 1 (nên dùng): chạy chương trình nạp.** Cài hệ thống, tích **công ty mẫu** ở trang cài đặt, rồi:

```bash
php tien_ich/nap_du_lieu_mau.php http://localhost:8080 demo admin "Demo@12345"
```

Mất vài phút. Chạy lần hai sẽ bị từ chối để khỏi nhân đôi dữ liệu.

**Cách 2: nhập sẵn tệp SQL.** `co_so_du_lieu/du_lieu_mau_5_thang.sql` là bản chụp toàn bộ CSDL sau khi nạp. Tạo CSDL trống, nhập tệp, rồi tạo tệp `ung_dung/cau_hinh/co_so_du_lieu.local.php` trỏ tới CSDL đó (định dạng giống tệp mà trình cài đặt sinh ra) và tạo `luu_tru/da_cai_dat.lock`:

```bash
mysql -uroot -e "CREATE DATABASE erp_mau CHARACTER SET utf8mb4"
mysql -uroot erp_mau < co_so_du_lieu/du_lieu_mau_5_thang.sql
```

## Tài khoản

| Mã công ty | Tài khoản | Vai trò | Mật khẩu |
|---|---|---|---|
| demo | admin | Quản trị công ty | Demo@12345 |
| demo | ketoan | Kế toán | Demo@12345 |
| demo | thukho | Thủ kho | Demo@12345 |
| demo | muahang | Mua hàng | Demo@12345 |
| demo | gdcn_hcm | Giám đốc chi nhánh HCM | Demo@12345 |

Đổi mật khẩu trước khi dùng ngoài máy cá nhân.

## Lỗi phát hiện nhờ chạy dữ liệu mẫu

Nạp dữ liệu như người dùng thật đã lộ ra một số lỗi mà kiểm thử từng chức năng không thấy; tất cả đã được sửa:

- Phiếu chi trả lương và nộp thuế không gắn lý do thu chi, nên sổ cái hạch toán nhầm vào 642 thay vì 334 và 3331, 3335, 3383.
- Hạch toán nộp thuế không phân biệt loại thuế.
- Bảng điều khiển hiển thị "phải trả" âm khi có phiếu chi chưa gắn nhà cung cấp.
- Kiểm tra quan hệ cha con của danh mục chung chặn nhầm khi đổi tên.
- Phiếu chuyển kho bị tính nhầm vào bút toán giá vốn.
