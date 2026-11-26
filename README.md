# Lộc Việt ERP

**Hệ thống ERP web đa công ty viết bằng PHP thuần (MVC, không framework)**: bán hàng, mua hàng, kho, tiền, kế toán sổ cái, tiền lương, thuế, CRM và báo cáo, giao diện tiếng Việt lấy cảm hứng từ phần mềm 1C.

[![Kiểm thử tích hợp](https://github.com/datpt99899-dotcom/erp/actions/workflows/kiem-thu.yml/badge.svg)](https://github.com/datpt99899-dotcom/erp/actions/workflows/kiem-thu.yml)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%2FMariaDB-10.4%2B-4479A1?logo=mysql&logoColor=white)
![Kiến trúc](https://img.shields.io/badge/MVC-không%20framework-7A1C2E)
![Kiểm thử](https://img.shields.io/badge/kiểm%20thử%20tích%20hợp-1.456%20đạt-2F7D4A)
![Giấy phép](https://img.shields.io/badge/license-MIT-lightgrey)

> Dự án cá nhân xây dựng theo từng giai đoạn (38 giai đoạn). Mục tiêu: hiểu sâu nghiệp vụ doanh nghiệp thương mại Việt Nam và tự tay dựng toàn bộ nền tảng: định tuyến, phân quyền, đa công ty, tồn kho, công nợ, hạch toán, lương, thuế, báo cáo, mà không dựa vào framework.

![Bảng điều khiển](docs/anh/02-bang-dieu-khien.png)

## Mục lục
- [Điểm nổi bật](#điểm-nổi-bật)
- [Ảnh chụp màn hình](#ảnh-chụp-màn-hình)
- [Chức năng](#chức-năng)
- [Điểm nhấn kỹ thuật](#điểm-nhấn-kỹ-thuật)
- [Bắt đầu nhanh](#bắt-đầu-nhanh)
- [Dữ liệu mẫu 5 tháng](#dữ-liệu-mẫu-5-tháng)
- [Kiểm thử](#kiểm-thử)
- [Cấu trúc thư mục](#cấu-trúc-thư-mục)
- [Tài liệu](#tài-liệu)
- [Giới hạn đã biết](#giới-hạn-đã-biết)
- [English summary](#english-summary)

## Điểm nổi bật

| | |
|---|---|
| **Quy mô** | hơn 20.000 dòng PHP (248 tệp), 88 bảng, 375 tuyến đường, 227 quyền chi tiết |
| **Đa công ty** | nhiều công ty dùng chung một CSDL, tách bằng `cong_ty_id`, mỗi công ty nhiều chi nhánh và kho |
| **Nghiệp vụ liền mạch** | đơn hàng → xuất kho → hóa đơn GTGT → thu tiền → công nợ → sổ cái → báo cáo tài chính |
| **Kế toán** | hạch toán tự động từ chứng từ (theo hệ thống tài khoản Việt Nam), sổ cái, bảng cân đối, kết quả kinh doanh, kết chuyển, khóa sổ |
| **Nhân sự** | chấm công, bảng lương có bảo hiểm và thuế TNCN lũy tiến, nộp thuế |
| **Kiểm thử** | 44 bộ kiểm thử tích hợp chạy qua HTTP thật cùng bộ kiểm thử đơn vị cho các phép tính, 1.456 kiểm tra, tự chạy bằng GitHub Actions (xem [Kiểm thử](#kiểm-thử)) |
| **Dữ liệu mẫu** | công ty phân phối văn phòng phẩm, 5 tháng hoạt động, gần 1.300 đơn bán, nạp bằng chính các biểu mẫu của hệ thống |

## Ảnh chụp màn hình

Toàn bộ ảnh chụp từ [bộ dữ liệu mẫu 5 tháng](docs/du-lieu-mau.md) (số liệu hư cấu).

| | |
|---|---|
| ![Đơn hàng](docs/anh/03-don-hang-khach.png)<br>**Danh sách đơn hàng**, bộ lọc, trạng thái giao và thu tiền | ![Chi tiết đơn](docs/anh/04-chi-tiet-don-hang.png)<br>**Chi tiết đơn hàng**, phiếu xuất kho, hóa đơn, thu tiền liên kết |
| ![Công nợ](docs/anh/07-cong-no-khach-hang.png)<br>**Công nợ khách hàng** | ![Tuổi nợ](docs/anh/08-tuoi-no-phai-thu.png)<br>**Tuổi nợ phải thu** |
| ![KQKD](docs/anh/09-ket-qua-kinh-doanh.png)<br>**Kết quả kinh doanh** | ![Cân đối](docs/anh/10-can-doi-ke-toan.png)<br>**Bảng cân đối kế toán** |
| ![Tồn kho](docs/anh/05-ton-kho.png)<br>**Tồn kho theo kho** | ![Nhập xuất tồn](docs/anh/18-nhap-xuat-ton.png)<br>**Báo cáo nhập, xuất, tồn** |
| ![Sổ cái](docs/anh/11-so-cai.png)<br>**Sổ cái** | ![Thu chi](docs/anh/06-phieu-thu-chi.png)<br>**Phiếu thu, phiếu chi** và số dư quỹ |
| ![Chấm công](docs/anh/12-cham-cong.png)<br>**Chấm công theo ngày** | ![Bảng lương](docs/anh/13-bang-luong.png)<br>**Bảng lương** |
| ![Doanh thu](docs/anh/16-doanh-thu-theo-thang.png)<br>**Doanh thu theo tháng** | ![Giá trị tồn](docs/anh/17-gia-tri-ton-kho.png)<br>**Giá trị tồn kho** |
| ![CRM](docs/anh/14-co-hoi-ban-hang.png)<br>**CRM: cơ hội bán hàng** | ![Tờ khai thuế](docs/anh/15-to-khai-thue.png)<br>**Tờ khai thuế** |

## Chức năng

- **Bán hàng**: báo giá, đơn hàng (nhiều tiền tệ), phiếu xuất kho, trả lại hàng, bảng giá theo nhóm khách và số lượng, hóa đơn GTGT đầu ra, hạn mức công nợ.
- **Mua hàng**: đơn đặt nhà cung cấp, hóa đơn nhận hàng, chi phí bổ sung phân bổ vào giá vốn, trả lại hàng, bảng giá mua, đề xuất mua theo tồn tối thiểu.
- **Kho**: nhập, xuất, chuyển kho, kiểm kê, thẻ kho, giá vốn bình quân, báo cáo nhập xuất tồn, hàng tồn chậm.
- **Tiền**: phiếu thu, phiếu chi (kể cả ngoại tệ và chênh lệch tỷ giá), nhiều quỹ tiền mặt, ngân hàng, công nợ khách và nhà cung cấp, điều chỉnh công nợ.
- **Kế toán**: hệ thống tài khoản, bút toán tự động và thủ công, sổ nhật ký chung, sổ cái, cân đối phát sinh, bảng cân đối kế toán, kết quả kinh doanh, kết chuyển cuối kỳ, đóng tháng.
- **Tiền lương và nhân sự**: hồ sơ nhân viên, chấm công, tăng ca, bảng lương (BHXH, thuế TNCN, giảm trừ gia cảnh), phiếu lương, tờ khai và nộp thuế GTGT, TNCN.
- **CRM và công việc**: cơ hội bán hàng theo giai đoạn, sự kiện chăm sóc, công việc có hạn và mức ưu tiên.
- **Sản xuất**: định mức, lệnh sản xuất, trừ nguyên liệu nhập thành phẩm.
- **Hệ thống**: vai trò và quyền chi tiết, phạm vi dữ liệu (của mình, chi nhánh, toàn công ty), nhật ký thao tác, sao lưu và khôi phục, sao lưu tự động, nhập dữ liệu từ Excel/CSV, xuất Excel, in chứng từ, tìm nhanh, thông báo.

## Điểm nhấn kỹ thuật

Phần này dành cho người xem mã nguồn. Chi tiết ở [docs/kien-truc.md](docs/kien-truc.md).

- **MVC tự dựng, không framework**: front controller, router có tham số và ràng buộc quyền theo tuyến, lớp `Controller`, `Model`, `View`, lớp truy cập CSDL PDO với truy vấn tham số hóa.
- **Đa công ty an toàn**: lớp `Model` cơ sở tự thêm điều kiện `cong_ty_id` vào mọi truy vấn; công ty này không thể đọc hoặc ghi dữ liệu công ty khác (có kiểm thử riêng).
- **Phân quyền hai tầng**: quyền theo hành động (`phan_he.hanh_dong`, đồng bộ từ một tệp cấu hình) và phạm vi dữ liệu theo vai trò (`PhamViDuLieu`), áp cho cả danh sách, báo cáo và bảng điều khiển.
- **Toàn vẹn dữ liệu**: giao dịch CSDL khi ghi sổ, khóa lạc quan bằng cột `phien_ban`, xóa mềm, khóa sổ theo tháng, không cho tồn kho âm, nhật ký thao tác cho mọi thay đổi quan trọng.
- **Hạch toán tự động, có thể dựng lại**: sổ cái được dựng từ chứng từ đã ghi sổ (`HachToan::dong_bo`), nên sửa quy tắc là sổ tự đúng lại; sổ được lưu và chỉ dựng lại khi dữ liệu nguồn đổi (so checksum), nhanh gấp khoảng 40 lần khi xem lại; có báo cáo đối chiếu tài khoản 156 với giá trị tồn kho; bút toán thủ công được giữ nguyên. Xem [docs/ke-toan-hach-toan.md](docs/ke-toan-hach-toan.md).
- **Bảo mật**: băm mật khẩu, khóa tài khoản và giới hạn theo địa chỉ IP khi đăng nhập sai nhiều lần, mã CSRF cho mọi biểu mẫu, thoát ký tự đầu ra, bộ làm sạch dữ liệu đầu vào, đổi mã phiên khi đăng nhập, tách khu quản trị hệ thống khỏi khu công ty, tiêu đề bảo mật HTTP (CSP có nonce, HSTS, Permissions-Policy...) và tùy chọn bắt buộc HTTPS.
- **Giao diện kiểu 1C**: thanh bên, tìm nhanh, bộ lọc, màu đỏ đô và xanh cây; JavaScript thuần (khoảng 500 dòng), không thư viện.
- **Kiểm thử tích hợp**: bộ kiểm thử bash + curl đăng nhập và thao tác như người dùng thật, kiểm tra cả mã trạng thái, nội dung trang và số liệu trong CSDL.

## Bắt đầu nhanh

**Windows + XAMPP (đơn giản nhất)**

1. Cài [XAMPP](https://www.apachefriends.org/) có PHP 8.1 trở lên.
2. Tải mã nguồn về (hoặc `git clone`), giải nén ở bất kỳ thư mục nào.
3. Bấm đúp **`CHAY_ERP.bat`**. Tệp tự bật MySQL, mở máy chủ web và trình duyệt tại `http://localhost:8080/`.
4. Ở trang **Cài đặt**: giữ thông tin MySQL mặc định, đặt tài khoản quản trị hệ thống, tích **"công ty mẫu"**, bấm cài.
5. Đăng nhập: mã công ty `demo`, tài khoản `admin`, mật khẩu `Demo@12345`.

**Linux, macOS hoặc dòng lệnh**

```bash
git clone https://github.com/datpt99899-dotcom/erp.git && cd erp
# tạo CSDL và người dùng MySQL (ví dụ)
mysql -uroot -e "CREATE DATABASE erp_db CHARACTER SET utf8mb4; CREATE USER 'erp'@'127.0.0.1' IDENTIFIED BY 'mat_khau'; GRANT ALL ON erp_db.* TO 'erp'@'127.0.0.1';"
php -S 127.0.0.1:8080 -t public
# mở http://127.0.0.1:8080/ và làm theo trang Cài đặt
```

Yêu cầu: PHP 8.1+ với `pdo_mysql`, `mbstring`, `curl` (chỉ cần cho chương trình nạp dữ liệu mẫu); MySQL 5.7+ hoặc MariaDB 10.4+. Hướng dẫn đầy đủ, cách dùng Apache và nâng cấp từ bản cũ: [docs/cai-dat-va-nhat-ky-phat-trien.md](docs/cai-dat-va-nhat-ky-phat-trien.md).

## Dữ liệu mẫu 5 tháng

Công ty giả định **Công ty TNHH Thương mại Lộc Việt** (phân phối văn phòng phẩm và thiết bị văn phòng), hoạt động từ 03/07/2026 đến 20/11/2026: 2 chi nhánh, 14 khách hàng, 5 nhà cung cấp, 34 mặt hàng, 15 nhân viên, 1.295 đơn bán, 153 đơn mua, hơn 1.100 phiếu thu chi, gần 4.000 bút toán.

```bash
php tien_ich/nap_du_lieu_mau.php http://localhost:8080 demo admin "Demo@12345"
```

Chương trình đăng nhập và nhập liệu qua đúng các biểu mẫu như người dùng thật, nên tồn kho, công nợ và sổ cái đều khớp. Chi tiết: [docs/du-lieu-mau.md](docs/du-lieu-mau.md).

## Kiểm thử

```bash
# cần: máy chủ đang chạy tại http://127.0.0.1:8080, MySQL/MariaDB, bash, curl
bash kiem_thu/chay_tat_ca.sh
```

Chi tiết cách chạy và nội dung từng bộ: [docs/kiem-thu.md](docs/kiem-thu.md).

## Chạy bằng Docker

```bash
docker compose up --build
```

Mở http://localhost:8080; lần đầu hệ thống tự cài và nạp dữ liệu mẫu (đăng nhập `admin` của công ty `demo`). Cấu hình qua biến môi trường; tệp `co_so_du_lieu.local.php` nếu có sẽ được ưu tiên. Lưu ý: cấu hình Docker chưa được dựng thử trong môi trường phát triển này.

## In và xuất báo cáo

Mọi báo cáo có nút **Xuất Excel** và **In / Lưu PDF** (hộp thoại in của trình duyệt, khổ A4 ngang, lặp tiêu đề cột mỗi trang).

## Cấu trúc thư mục

```
erp/
├── public/                  Thư mục gốc của máy chủ web (index.php, CSS, JS)
├── ung_dung/
│   ├── cau_hinh/            Tuyến đường, menu, quyền, vai trò mẫu, danh mục chung
│   ├── loi/                 Lõi: router, controller, model, view, CSRF, xác thực, CSDL
│   ├── dieu_khien/          Các controller (một phân hệ một controller)
│   ├── mo_hinh/             Các model (truy vấn và quy tắc dữ liệu)
│   ├── dich_vu/             Nghiệp vụ dùng chung: kho, hạch toán, lương, thuế, sao lưu...
│   └── giao_dien/           Các view PHP theo từng phân hệ
├── co_so_du_lieu/           Cấu trúc CSDL, 24 tệp nâng cấp, dữ liệu mẫu SQL
├── tien_ich/                Dòng lệnh: sao lưu tự động, nạp dữ liệu mẫu
├── kiem_thu/                Bộ kiểm thử tích hợp (bash + curl)
├── docs/                    Tài liệu, sơ đồ, ảnh chụp màn hình
└── luu_tru/                 Nhật ký, sao lưu, tệp tạm (không đưa lên git)
```

Tên thư mục, bảng và cột dùng tiếng Việt không dấu, snake_case, để người đọc nghiệp vụ Việt Nam đọc mã là hiểu.

## Tài liệu

| Tài liệu | Nội dung |
|---|---|
| [Kiến trúc](docs/kien-truc.md) | Vòng đời một yêu cầu, các lớp, đa công ty, bảo mật |
| [Quy trình nghiệp vụ](docs/quy-trinh-nghiep-vu.md) | Sơ đồ bán hàng, mua hàng, kho, tiền, lương, thuế, đóng tháng |
| [Cơ sở dữ liệu](docs/co-so-du-lieu.md) | Sơ đồ quan hệ (ERD), quy ước, bảng chính |
| [Kế toán và hạch toán](docs/ke-toan-hach-toan.md) | Bảng ánh xạ chứng từ sang bút toán, báo cáo tài chính |
| [Phân quyền và bảo mật](docs/phan-quyen-bao-mat.md) | Vai trò, quyền, phạm vi dữ liệu |
| [Hướng dẫn sử dụng](docs/huong-dan-su-dung.md) | Các thao tác thường làm của người dùng cuối |
| [Dữ liệu mẫu](docs/du-lieu-mau.md) | Kịch bản 5 tháng và cách nạp |
| [Kiểm thử](docs/kiem-thu.md) | Cách chạy, phạm vi từng bộ kiểm thử |
| [Cài đặt và nhật ký phát triển](docs/cai-dat-va-nhat-ky-phat-trien.md) | Cài trên XAMPP, từng giai đoạn phát triển |
| [Bộ tài liệu BA](docs/ba/README.md) | 14 tài liệu phân tích nghiệp vụ: yêu cầu, BPMN, use case, ERD, SRS, user story, UAT |

## Giới hạn đã biết

Dự án phục vụ học tập và trình diễn năng lực, chưa phải sản phẩm thương mại:

- Chưa có tồn kho theo lô và hạn dùng, giá vốn FIFO, hóa đơn điện tử kết nối cơ quan thuế.
- Tờ khai chỉ tính GTGT và TNCN; thuế TNDN chỉ là ước tính quản trị (20% lãi trước thuế, cấu hình được), chưa điều chỉnh chi phí không được trừ hay chuyển lỗ.
- Sổ cái được lưu và chỉ dựng lại khi chứng từ đổi (checksum dữ liệu nguồn), nhưng mỗi lần dựng vẫn là dựng lại toàn bộ công ty, chưa dựng tăng dần.
- Chưa có đánh giá bảo mật độc lập; muốn chạy thật cần bật HTTPS (`bat_buoc_https`), đặt sao lưu ra ngoài máy chủ và có hóa đơn điện tử.
- Chưa kiểm thử tải (nhiều người dùng đồng thời); kiểm thử đơn vị mới phủ các phép tính thuần (giá vốn, thuế, tỷ giá), còn lại là kiểm thử tích hợp qua HTTP.
- Đóng tháng chỉ cho đóng liên tiếp từ tháng trước tháng hiện tại, nên dữ liệu mẫu chưa đóng tháng nào.

## English summary

**Lộc Việt ERP** is a multi-company web ERP written in plain PHP 8.1 (hand-built MVC, no framework) on MySQL/MariaDB, with a Vietnamese UI inspired by 1C. It covers sales, purchasing, inventory, cash and bank, a general ledger with automatic posting from vouchers (Vietnamese chart of accounts), payroll with social insurance and progressive personal income tax, VAT/PIT filing, CRM and reporting.

Highlights: row-level tenant isolation (`cong_ty_id`), role + data-scope authorization (227 permissions), optimistic locking, soft delete, period locking, a rebuildable ledger (`HachToan::dong_bo`), CSRF/XSS/brute-force protection, scheduled backups, and a bash+curl integration test suite that drives the real HTTP interface. A seeding tool replays five months of realistic trading activity through the application's own forms so that stock, receivables and the ledger reconcile.

Quick start: `php -S 127.0.0.1:8080 -t public`, open the installer, tick *demo company*, log in as `demo` / `admin` / `Demo@12345`. Documentation (in Vietnamese) with Mermaid diagrams is in [`docs/`](docs/).

## Tác giả

**Phạm Thành Đạt**. Đóng góp và góp ý: xem [CONTRIBUTING.md](CONTRIBUTING.md).

## Giấy phép

[MIT](LICENSE). Toàn bộ dữ liệu trong bộ dữ liệu mẫu (tên công ty, khách hàng, mã số thuế, số điện thoại, email) là hư cấu.
