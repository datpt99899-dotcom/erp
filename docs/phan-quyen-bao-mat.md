# Phân quyền và bảo mật

## Mô hình phân quyền

Ba lớp kiểm soát chồng lên nhau:

```mermaid
flowchart TB
    A["1. Khu vực<br/>khu công ty / khu quản trị hệ thống"] --> B["2. Quyền theo hành động<br/>phan_he.hanh_dong<br/>vd don_hang_khach.ghi_so"]
    B --> C["3. Phạm vi dữ liệu theo vai trò<br/>cua_minh / chi_nhanh / tat_ca"]
    C --> D["4. Công ty: mọi truy vấn tự giới hạn cong_ty_id"]
```

### Quyền theo hành động

- Có **227 quyền** dạng `phan_he.hanh_dong`, khai báo ở `ung_dung/cau_hinh/quyen.php` (cộng các quyền danh mục chung sinh tự động từ `danh_muc_chung.php`).
- Hành động: `xem`, `tao`, `sua`, `xoa`, `ghi_so`, `xuat` (xuất, in), `dong` (đóng tháng), `mo` (mở lại tháng), `dung` (sử dụng), `danh_dau_san_xuat`.
- Mỗi tuyến đường khai báo quyền cần có; thiếu quyền thì trả về 403. Menu chỉ hiện mục người dùng được phép xem.
- Khi thêm phân hệ mới, thêm vào tệp quyền rồi bấm **Đồng bộ quyền** ở khu quản trị (hoặc chạy lại trình cài đặt).

### Vai trò

Mỗi công ty mới được tạo sẵn 6 vai trò (sửa được, trừ vai trò quản trị):

| Vai trò | Phạm vi dữ liệu | Mô tả |
|---|---|---|
| Quản trị công ty | Tất cả | Toàn quyền, không sửa hoặc xóa được |
| Giám đốc | Tất cả | Xem và duyệt toàn bộ hoạt động |
| Kinh doanh | Của mình | Bán hàng và chăm sóc khách; chỉ thấy khách và đơn do mình phụ trách |
| Mua hàng | Chi nhánh | Đặt hàng và theo dõi nhà cung cấp |
| Thủ kho | Chi nhánh | Nhập, xuất, chuyển kho, kiểm kê |
| Kế toán | Tất cả | Ghi sổ, thu chi, công nợ, hóa đơn, đóng tháng |

### Phạm vi dữ liệu

| Phạm vi | Người dùng thấy |
|---|---|
| `tat_ca` | mọi bản ghi của công ty |
| `chi_nhanh` | bản ghi thuộc chi nhánh mình được làm việc (một người có thể thuộc nhiều chi nhánh) |
| `cua_minh` | bản ghi do mình phụ trách hoặc do mình tạo |

Phạm vi áp dụng cho danh sách, báo cáo, bảng điều khiển và truy cập trực tiếp từng bản ghi qua địa chỉ. Danh mục không gắn chi nhánh (đối tác, mặt hàng) coi phạm vi chi nhánh như tất cả. Cài đặt lớp này nằm ở `PhamViDuLieu`.

## Xác thực và phiên

| Biện pháp | Chi tiết |
|---|---|
| Mật khẩu | Băm bcrypt; có thể buộc đổi mật khẩu ở lần đăng nhập đầu |
| Khóa tài khoản | Sai 5 lần thì khóa 15 phút |
| Giới hạn theo IP | Quá 20 lần đăng nhập sai từ một địa chỉ IP trong 15 phút thì mọi lần đăng nhập từ IP đó bị từ chối (mã 429, kể cả khi đúng mật khẩu) tới khi các lần sai cũ hết hạn; áp dụng cho cả đăng nhập công ty và quản trị hệ thống. Chỉnh ở **Cài đặt hệ thống** (0 là tắt). Chỉ dùng `REMOTE_ADDR`, không tin `X-Forwarded-For` (kiểm thử p41) |
| Phiên | Hết hạn sau 120 phút không hoạt động; đổi mã phiên khi đăng nhập |
| Hai khu vực | Công ty (`/dang-nhap`, kèm mã công ty) và hệ thống (`/he-thong/dang-nhap`) có phiên và bộ tuyến tách biệt |
| Đăng ký công ty | Công ty tự đăng ký ở trạng thái chờ duyệt; quản trị hệ thống duyệt, khóa, gán gói, đặt hạn dùng; công ty hết hạn bị chặn |

## Chống các lỗi web phổ biến

| Rủi ro | Biện pháp | Kiểm thử |
|---|---|---|
| CSRF | Mã token cho mọi biểu mẫu POST; thiếu hoặc sai trả về 419 | p6: duyệt tự động toàn bộ tuyến POST |
| XSS | Thoát ký tự đầu ra qua `e()`; làm sạch đầu vào | p37a |
| SQL injection | Truy vấn tham số hóa PDO, không nối chuỗi từ người dùng | xuyên suốt |
| Truy cập chéo công ty | `cong_ty_id` tự gắn ở lớp Model | p3 |
| Leo thang quyền / đoán địa chỉ | Kiểm quyền ở router; kiểm phạm vi trên từng bản ghi | p2, p6, từng phân hệ có mục "Phân quyền" |
| Dò mật khẩu nhiều tài khoản từ một nguồn | Giới hạn đăng nhập sai theo địa chỉ IP (bảng `lan_dang_nhap_sai`) | p41 |
| Truyền dữ liệu không mã hóa | `bat_buoc_https`: chuyển HTTP sang HTTPS (301), cookie phiên luôn `Secure`, HSTS kèm `includeSubDomains` | p43 |
| Nhúng trang vào khung khác, đoán kiểu nội dung, lộ camera/micro | `X-Frame-Options`, `X-Content-Type-Options`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy`, CSP có nonce, `Cache-Control: no-store` | p43 |
| Lộ tệp nhạy cảm | `.htaccess` chặn thư mục mã nguồn, nhật ký, sao lưu; chỉ `public/` phục vụ web | p6d |
| Tệp tải lên độc hại | Kiểm tra loại và cấu trúc tệp nhập dữ liệu, tệp sao lưu | p25, p26 |
| Ghi đè đồng thời | Khóa lạc quan `phien_ban` | p20c, nhiều bộ khác |

## Dấu vết

Mọi thao tác tạo, sửa, xóa, ghi sổ, đóng tháng được ghi vào bảng `nhat_ky` (người dùng, thời điểm, hành động, bảng và bản ghi, dữ liệu cũ và mới, địa chỉ IP). Quản trị công ty xem được ở menu **Nhật ký**; lỗi hệ thống nằm trong `luu_tru/nhat_ky`.

## Sao lưu

`SaoLuu` tạo tệp SQL của riêng công ty (không lẫn dữ liệu công ty khác) và khôi phục lại có kiểm tra. Sao lưu tự động chạy khi có truy cập sau mỗi chu kỳ (giữ tối đa 3 bản tự động, không xóa bản tạo tay) hoặc qua lệnh `php tien_ich/sao_luu_tu_dong.php` đặt lịch ngoài. Xem kiểm thử p26, p28.

## Đưa ra Internet

Dự án chạy tốt trong mạng nội bộ. Để chạy thật, tạo tệp `ung_dung/cau_hinh/ung_dung.local.php` (không đưa lên git, không bị ghi đè khi nâng cấp):

```php
<?php
return [
    'bat_buoc_https' => true,            // HTTP tự chuyển sang HTTPS, cookie Secure, HSTS
    'tin_cay_x_forwarded_proto' => false, // đặt false nếu KHÔNG đứng sau reverse proxy / bộ cân bằng tải
];
```

Cần có chứng chỉ HTTPS ở máy chủ web (hoặc proxy) trước khi bật. Các tiêu đề bảo mật còn lại luôn được gửi, không cần cấu hình.

Còn cần làm ngoài phạm vi mã nguồn: sao lưu ra ngoài máy chủ (mã hóa), rà soát bảo mật độc lập, theo dõi nhật ký đăng nhập sai, và (với bán hàng thật) hóa đơn điện tử.
