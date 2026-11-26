# Kiểm thử

Bộ kiểm thử là **kiểm thử tích hợp đầu cuối** viết bằng bash, curl và mysql: chạy hệ thống thật, đăng nhập như người dùng, gửi biểu mẫu qua HTTP, rồi kiểm tra cả nội dung trang trả về lẫn số liệu trong CSDL. Không cần framework kiểm thử.

Kết quả lần chạy gần nhất trên bản này: **1.456 kiểm tra đạt, 0 trượt** (44 bộ tích hợp + bộ đơn vị 102 kiểm tra, chạy bằng `php kiem_thu/don_vi/chay.php`, không cần CSDL). Mỗi lần đẩy mã hoặc mở pull request, GitHub Actions (`.github/workflows/kiem-thu.yml`) dựng MariaDB, cài hệ thống sạch và chạy lại toàn bộ.

## Cách chạy

Yêu cầu: bash, curl, mysql client, PHP; MySQL hoặc MariaDB có tài khoản `erp` / `erp123` (đổi bằng biến môi trường) và tài khoản root không mật khẩu (hoặc đặt `ERP_DB_USER`, `ERP_DB_PASS`).

```bash
# 1. chạy máy chủ web
php -S 127.0.0.1:8080 -t public &

# 2. cài lại hệ thống sạch trong CSDL erp_kt rồi chạy lần lượt toàn bộ
bash kiem_thu/chay_tat_ca.sh

# chạy riêng một bộ (sau khi đã cài lại)
bash kiem_thu/cai_lai.sh
bash kiem_thu/p31.sh
```

Biến môi trường: `ERP_URL` (mặc định `http://127.0.0.1:8080`), `ERP_DB` (`erp_kt`), `ERP_DB_USER`, `ERP_DB_PASS`, `ERP_DB_HOST`, `ERP_DB_PORT`, `ERP_APP_DB_USER`, `ERP_APP_DB_PASS`, `ERP_TMP`.

**Lưu ý:** `cai_lai.sh` xóa và tạo lại CSDL `erp_kt` và xóa tệp cấu hình cục bộ. Đừng chạy trên CSDL có dữ liệu thật. Các bộ sau thừa hưởng dữ liệu của bộ trước, nên nên chạy theo thứ tự hoặc dùng `chay_tat_ca.sh`.

## Thư viện dùng chung `lib.sh`

| Hàm | Công dụng |
|---|---|
| `DN`, `HT` | Đăng nhập khu công ty và khu hệ thống, giữ cookie riêng cho mỗi "người dùng" |
| `G`, `P`, `PL` | GET; POST có tự lấy mã CSRF; POST và trả về địa chỉ chuyển hướng |
| `sql` | Chạy truy vấn trực tiếp để đối chiếu số liệu |
| `eq`, `has`, `hasnt`, `ok` | Khẳng định bằng nhau, có chuỗi, không có chuỗi |
| `ketqua` | In tổng đạt/trượt và danh sách lỗi |

## Phạm vi các bộ kiểm thử

| Bộ | Nội dung |
|---|---|
| p2, p2b | Vai trò, người dùng, cài đặt cơ bản |
| p3 | Danh mục chung; **cô lập dữ liệu giữa các công ty** |
| p4 | Cài đặt công ty, dãy số chứng từ, thanh biểu tượng |
| p5 | Công ty tự đăng ký; khu quản trị hệ thống (duyệt, khóa, hết hạn, gói) |
| p6 | **Bảo mật**: CSRF mọi tuyến POST, yêu cầu đăng nhập mọi tuyến GET, tách hai khu vực, tệp nhạy cảm |
| p9 | Mua hàng; trả hàng nhà cung cấp và khách; bảo mật |
| p10 | Điều chỉnh công nợ |
| p11 | Chuyển kho, kiểm kê |
| p12, p24 | In chứng từ |
| p13 | Báo cáo |
| p14 | Giá vốn bình quân, chuyển kho giữ giá vốn, báo cáo giá vốn, đóng tháng |
| p15, p16 | CRM (cơ hội, sự kiện) và công việc, phạm vi "của tôi" |
| p17 | Định mức, lệnh sản xuất, giá thành, thiếu nguyên liệu |
| p18 | Thông số lương, nhân viên, bảng lương, thuế TNCN (cả biểu thuế cũ), ghi sổ, đóng tháng |
| p19 | Tờ khai GTGT, nộp thuế, TNCN từ bảng lương |
| p20 | Bảng giá bán, tra giá, bảng giá mua |
| p21 | Hóa đơn GTGT: lập, phát hành, hủy, khóa sổ |
| p22 | Chi phí bổ sung và phân bổ giá vốn |
| p23 | Lãi gộp trừ hàng trả, tờ khai theo thuế suất, giá trị tồn kho, chụp tồn khi đóng tháng |
| p25 | Nhập khách hàng, mặt hàng, tồn đầu kỳ, công nợ đầu kỳ từ CSV và Excel; tệp lỗi không ghi gì |
| p26, p28 | Sao lưu, khôi phục, tệp độc; sao lưu tự động |
| p27, p29 | Tiền tệ, tỷ giá; đơn bằng USD; thu tiền chênh tỷ giá; công nợ theo giá trị gốc |
| p30 | Báo cáo mới và bảng điều khiển |
| p31 | **Kế toán**: tài khoản, bút toán nhập tay, sổ cái đối chiếu, bỏ ghi sổ thì sổ đổi theo |
| p32 | Đề xuất mua, hàng chờ giao và chờ nhận |
| p33 | Chấm công, tổng hợp, bảng lương, phiếu lương |
| p34 | Bảng cân đối kế toán |
| p35 | Kết chuyển lãi lỗ vào 421 |
| p36 | Tìm nhanh toàn hệ thống |
| p39 | Gợi ý số tiền nộp thuế |
| p40 | Tra nhanh tồn kho trên biểu mẫu kiểm kê, chuyển kho |
| p41 | Giới hạn đăng nhập sai theo địa chỉ IP (chặn 429, hết hạn, tắt giới hạn, cả khu quản trị hệ thống) |
| p42 | Sổ cái được lưu: không dựng lại khi dữ liệu không đổi, dựng lại khi sửa bằng SQL hoặc bỏ ghi sổ, chi phí bổ sung vào 156, báo cáo đối chiếu kho và sổ cái |
| p43 | Tiêu đề bảo mật HTTP, bắt buộc HTTPS (301, Host lạ, proxy), HSTS, cờ Secure của cookie, trang in chạy dưới CSP |
| p44 | Biểu đồ SVG trên bảng điều khiển (12 tháng, thu chi, khách hàng, cơ cấu nhóm, tồn kho), không dùng script, phân quyền giá vốn |
| p45 | Thuế TNDN: cài đặt thuế suất, tạm tính trên báo cáo KQKD, kết chuyển ghi 821/3334/421 |
| p46 | Báo cáo: nút In / Lưu PDF, CSS in A4, xuất Excel vẫn chạy |
| p37 | **Dữ liệu xấu**: trùng mã, XSS, số liệu bất hợp lý trên đơn hàng, xóa dữ liệu đang dùng, xuất quá tồn |
| p38 | Hồ sơ nhân viên mở rộng |

## Giới hạn

- Đây là kiểm thử tích hợp, chạy chậm hơn kiểm thử đơn vị và phụ thuộc thứ tự.
- Chưa có kiểm thử giao diện trình duyệt (JavaScript tính toán trên biểu mẫu) và kiểm thử tải.
- Quy trình CI viết theo môi trường đã dùng khi phát triển (MariaDB); lần chạy đầu trên GitHub có thể cần chỉnh nhỏ.
