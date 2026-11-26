# Cài đặt trên XAMPP và nhật ký phát triển (giai đoạn 1–38)

## Cách chạy nhanh nhất (Windows + XAMPP)
1. Cài XAMPP (PHP 8.1 trở lên) vào `C:\xampp`. Không cần bật gì trong XAMPP Control Panel.
2. Giải nén `erp.zip` vào **bất kỳ thư mục nào** (ví dụ `D:\erp`). Không cần chép vào `htdocs`.
3. Bấm đúp **`CHAY_ERP.bat`**. Tệp tự bật MySQL, mở máy chủ web và mở trình duyệt tại http://localhost:8080/.
4. Lần đầu sẽ hiện trang **Cài đặt**: giữ thông tin MySQL mặc định, đặt tài khoản quản trị hệ thống, tích "công ty mẫu" nếu muốn dữ liệu thử, bấm cài đặt.
5. Dùng xong: đóng cửa sổ đen "Loc Viet ERP" để tắt hệ thống; bấm đúp **`TAT_ERP.bat`** nếu muốn tắt cả MySQL.

Ghi chú: cách này dùng máy chủ web có sẵn của PHP, đủ cho 1 máy hoặc vài người dùng trong mạng nội bộ. Nếu nhiều người dùng cùng lúc hoặc cần truy cập từ máy khác, dùng Apache theo mục "Các bước" bên dưới. Nếu cổng 8080 đã bị chiếm, sửa dòng `set "PORT=8080"` trong `CHAY_ERP.bat`.

## Yêu cầu
XAMPP có **PHP 8.1 trở lên** và MySQL/MariaDB. Bật `pdo_mysql`, `mbstring` (mặc định đã bật).

## Các bước (chạy bằng Apache của XAMPP)
1. Giải nén thư mục `erp` vào `C:\xampp\htdocs\` (kết quả: `C:\xampp\htdocs\erp`).
2. Mở XAMPP Control Panel, bấm **Start** cho **Apache** và **MySQL**.
3. Mở trình duyệt: **http://localhost/erp/** – hệ thống tự chuyển sang trang **Cài đặt**.
4. Giữ thông tin MySQL mặc định của XAMPP (máy chủ 127.0.0.1, người dùng `root`, mật khẩu trống, CSDL `erp_db`),
   nhập tài khoản **quản trị hệ thống**, để tích chọn "công ty mẫu" nếu muốn có dữ liệu thử, rồi bấm cài đặt.
5. Đăng nhập.

Nếu Apache chưa bật `mod_rewrite` hoặc `AllowOverride`, mở `C:\xampp\apache\conf\httpd.conf`,
đảm bảo dòng `LoadModule rewrite_module ...` không có dấu `#`, và trong khối `<Directory "C:/xampp/htdocs">` đặt `AllowOverride All`; khởi động lại Apache.

## Tài khoản
| Khu vực | Địa chỉ | Thông tin |
|---|---|---|
| Quản trị hệ thống | `/he-thong/dang-nhap` | tài khoản bạn tự đặt lúc cài |
| Công ty mẫu | `/dang-nhap` | mã công ty `demo`, tài khoản `admin`, mật khẩu `Demo@12345` |
| Nhân viên kinh doanh mẫu | `/dang-nhap` | `demo` / `kinhdoanh` / `Demo@12345` |

Hãy đổi các mật khẩu mẫu ngay khi dùng thật.

## Đã có trong bản này
- Nhiều công ty trên một CSDL, tách theo `cong_ty_id`; công ty được lấy từ phiên đăng nhập, không bao giờ từ form/URL.
- Đăng nhập theo mã công ty, khóa tài khoản sau 5 lần sai (15 phút), hết phiên sau 120 phút, mật khẩu băm bcrypt, CSRF cho mọi POST.
- Vai trò, ma trận phân quyền (xem/tạo/sửa/xóa/…), phạm vi dữ liệu (của mình/chi nhánh/tất cả), 6 vai trò mẫu.
- Người dùng, chi nhánh, **Danh mục chung** (admin tự thêm/sửa/xóa/ngừng/gộp/sắp xếp), dãy số chứng từ, cài đặt công ty, nhật ký thao tác.
- Quản trị hệ thống: công ty (tạo, duyệt, khóa, gia hạn, đặt lại mật khẩu), gói dịch vụ, cài đặt chung, đồng bộ quyền; công ty tự đăng ký tại `/dang-ky`.
- Giao diện kiểu 1C: thanh bên + mega-menu 3 cột có ★ yêu thích, nhiều tab, thanh biểu tượng bên phải (tìm kiếm, thông báo, lịch sử, yêu thích), màu đỏ đô `#7A1C2E` và xanh cây `#2F7D4A`.
- **Khách hàng / Nhà cung cấp** (`/khach-hang`, `/nha-cung-cap`): thêm/sửa/xóa/ngừng, mã tự sinh, nhiều người liên hệ (một người chính), nhãn, nhóm, phân khúc, nguồn, điều khoản thanh toán, hạn mức công nợ, cảnh báo trùng tên/MST, khóa phiên bản khi hai người cùng sửa.
- **Mặt hàng** (`/mat-hang`): hàng hóa/dịch vụ, đơn vị, thuế suất, giá bán/mua, mã vạch không trùng.
- **Đơn hàng của khách** (`/don-hang-khach`): nhiều dòng hàng, tính tiền tức thì trên trình duyệt và tính lại ở máy chủ, các bước nháp → xác nhận → (sản xuất xong) → ghi sổ, hủy, sao chép, xóa nháp; sửa bị khóa khi đã ghi sổ.
- **Kho**: phiếu nhập/xuất kho khác (`/phieu-kho`), **phiếu xuất kho bán hàng** tạo từ đơn hàng (`/phieu-xuat-kho`, giao từng phần được), **tồn kho** và **thẻ kho** (`/ton-kho`). Ghi sổ phiếu mới trừ/cộng tồn và cập nhật "Giao hàng" của đơn (đủ thì đơn chuyển "Đã giao hàng"); bỏ ghi sổ hoàn lại. Không cho xuất quá tồn hoặc quá số còn phải giao; hai người ghi sổ cùng lúc vẫn đúng. Dịch vụ không có tồn kho.
- **Thu chi và công nợ**: tài khoản quỹ (Danh mục chung → Tài khoản quỹ, có số dư đầu kỳ), **phiếu thu / phiếu chi** (`/phieu-thu-chi`) gắn khách hàng và đơn hàng, thẻ số dư từng quỹ, **công nợ khách hàng** (`/cong-no-khach-hang`) có phát sinh, đã thu, còn nợ, quá hạn, cảnh báo vượt hạn mức. Ghi sổ phiếu thu tự cập nhật cột "Thu tiền" của đơn; giao đủ và thu đủ thì đơn tự chuyển "Hoàn tất", bỏ ghi sổ thì lùi lại. Không cho thu quá giá trị đơn, chi quá số dư quỹ.
- **Mua hàng**: **đơn đặt nhà cung cấp** (`/don-dat-ncc`, giá mua tự điền, xác nhận/hủy/sao chép), **hóa đơn nhận hàng** (`/hoa-don-nhan-hang`, nhận từng phần, ghi sổ thì cộng tồn kho và ghi nhận công nợ phải trả, có số hóa đơn của NCC), **trả tiền NCC** bằng phiếu chi gắn với đơn đặt, **công nợ nhà cung cấp** (`/cong-no-nha-cung-cap`). Công nợ phải thu và phải trả được tách bằng trường "Ghi vào công nợ" của phiếu thu/chi.
- **Bảng điều khiển** có số thật theo quyền và phạm vi dữ liệu: doanh thu tháng, phải thu (quá hạn), phải trả, tiền quỹ, doanh thu 6 tháng, hàng dưới tồn tối thiểu.
- **Xuất Excel (.xlsx)** nút "Xuất Excel" trên các danh sách: đơn hàng, đơn đặt NCC, hóa đơn nhận hàng, phiếu thu chi, tồn kho, công nợ khách/NCC. Xuất đúng theo bộ lọc đang chọn, cần quyền "xuất" và được ghi nhật ký. Cần bật `extension=zip` trong php.ini (XAMPP mặc định đã bật).
- Phạm vi dữ liệu theo vai trò có hiệu lực ở khách hàng, nhà cung cấp, đơn hàng, kho, thu chi, mua hàng.
- **Trả hàng**: **trả lại hàng của khách** (`/tra-lai-hang-khach`) và **trả hàng nhà cung cấp** (`/tra-lai-hang-ncc`), tạo từ đơn gốc, trả từng phần, không vượt số đã giao/đã nhận. Ghi sổ thì hoàn/trừ tồn kho và giảm công nợ tương ứng; bỏ ghi sổ thì hoàn tác. Đơn đã có phiếu liên quan thì không sửa được.
- **Điều chỉnh công nợ** (`/dieu-chinh-cong-no`): tăng hoặc giảm nợ của khách hàng/nhà cung cấp (nợ đầu kỳ, xóa nợ, chênh lệch), bắt buộc ghi lý do. Chỉ phiếu đã ghi sổ mới tính vào công nợ và bảng điều khiển; bỏ ghi sổ thì hoàn lại.
- **Chuyển kho** (`/phieu-chuyen-kho`): chuyển hàng từ kho này sang kho khác, ghi sổ thì trừ kho đi, cộng kho đến; không cho chuyển quá tồn, hai kho phải khác nhau. Bỏ ghi sổ bị chặn nếu hàng ở kho đến đã được dùng.
- **Kiểm kê** (`/phieu-kiem-ke`): nhập số đếm thực tế (có nút "Nạp tồn" để lấy sẵn danh sách hàng của kho). Ghi sổ thì chốt số sổ sách và chênh lệch, điều chỉnh tồn cho khớp số đếm; bỏ ghi sổ hoàn lại. Hai loại phiếu dùng quyền "Phiếu nhập, xuất, chuyển kho, kiểm kê" (`phieu_kho`).
- **In chứng từ**: nút "In" ở màn hình xem của đơn hàng, đơn đặt NCC, phiếu nhận hàng, phiếu xuất kho, phiếu nhập/xuất kho, chuyển kho, kiểm kê, phiếu thu/chi. Mở trang in khổ A4 trong tab mới (đường dẫn `/in/...`), có tên công ty, mã số thuế, bảng hàng, tổng tiền, số tiền bằng chữ và chỗ ký; chứng từ nháp in kèm dòng "BẢN NHÁP". Dùng quyền xem của từng loại chứng từ và được ghi vào nhật ký.
- **Báo cáo** (nhóm menu "Báo cáo", quyền `bao_cao.xem`, xuất Excel cần `bao_cao.xuat`): doanh thu theo khách hàng, doanh thu theo mặt hàng, nhập – xuất – tồn theo kỳ và kho, tuổi nợ phải thu, tuổi nợ phải trả. Số liệu theo phạm vi dữ liệu của từng người dùng. Tuổi nợ tính theo từng đơn nên có thể khác màn hình Công nợ nếu có khoản thu/chi không gắn đơn hoặc điều chỉnh công nợ.
- Các mục menu còn lại (CRM, sản xuất, lương, thuế…) mở trang "Sắp ra mắt".

## Nâng cấp từ bản cũ
Chạy các tệp trong `co_so_du_lieu/nang_cap/` theo thứ tự (`002` đến `025_gioi_han_dang_nhap_theo_ip.sql`; cách nhanh nhất là bấm đúp `NANG_CAP_CSDL.bat` hoặc chạy `php tien_ich/nang_cap_csdl.php`, hai cách này chạy tất cả các tệp theo thứ tự, an toàn khi chạy lại). Các tệp gồm: ( gồm `022_cham_cong` (chấm công), `021_ke_toan_so_cai` (kế toán sổ cái), `020_phieu_thu_chi_ngoai_te` (phiếu thu, chi ngoại tệ), `019_da_tien_te` (đa tiền tệ), `018_chup_ton_kho_dong_thang` (chụp tồn kho khi đóng tháng), `017_chi_phi_bo_sung` (chi phí bổ sung), `016_hoa_don_gtgt` (hóa đơn GTGT), `015_bang_gia` (bảng giá), `014_nop_thue` (nộp thuế), `013_tien_luong` (tiền lương), `012_san_xuat` (sản xuất), `011_cong_viec` (công việc), `010_crm` (CRM), `009_gia_von_dong_thang` (giá vốn, đóng tháng), `005_mua_hang`, `006_tra_hang`, `007_dieu_chinh_cong_no`, `008_chuyen_kho_kiem_ke`); chạy lại nhiều lần vẫn an toàn.

## Đổi tên hệ thống
Sửa `ung_dung/cau_hinh/ung_dung.php` (khóa `ten_he_thong`) hoặc vào Quản trị hệ thống > Cài đặt.

## Cài lại
Xóa tệp `luu_tru/da_cai_dat.lock` rồi mở `/cai-dat`. Dữ liệu cũ không bị xóa.

## Giai đoạn 14 – Giá vốn, đóng tháng, báo cáo lãi gộp

- **Giá vốn bình quân gia quyền** theo từng kho: mỗi lần nhập, giá vốn = (tồn × giá cũ + nhập × giá nhập) / tồn mới; xuất kho lấy giá vốn hiện tại và không làm đổi giá bình quân. Chuyển kho giữ nguyên giá vốn; khách trả hàng nhập lại theo giá vốn lúc bán.
- **Đóng tháng** (Tiền → Đóng tháng, quyền `ky_khoa_so.dong/mo`): đóng tuần tự từng tháng đã qua, chỉ khi không còn chứng từ nháp trong tháng. Tháng đã đóng chặn ghi sổ/bỏ ghi sổ mọi chứng từ có ngày trong tháng; chỉ mở lại được tháng đóng gần nhất. Bảng điều khiển nhắc khi có tháng chưa đóng.
- **Báo cáo** (nhóm "Kho và giá vốn", quyền `bao_cao_gia_von.xem/xuat`): Lãi gộp, Giá trị tồn kho (có xuất Excel).
- Đóng tháng chụp lại tồn kho từng mặt hàng/kho (và giá vốn) cuối tháng; báo cáo Giá trị tồn kho cho chọn "đến ngày" và dùng ảnh chụp này. Lãi gộp đã trừ hàng khách trả.
- Hạn chế còn lại: bỏ ghi sổ chứng từ làm đổi giá vốn chỉ hoàn lại gần đúng (giá bình quân gia quyền không đảo ngược chính xác được).

## Giai đoạn 15 – CRM

- **Cơ hội bán hàng** (CRM → Cơ hội bán hàng): gắn với khách hàng, giá trị dự kiến, ngày dự kiến chốt. Đổi giai đoạn ngay ở trang chi tiết: Mới → Đã liên hệ → Đã báo giá → Đàm phán → Thắng / Thua (Thua phải ghi lý do; có thể mở lại). Xác suất tự gán theo giai đoạn (10/25/50/75/100/0%). Trang danh sách có thẻ tổng hợp số cơ hội và giá trị theo giai đoạn.
- **Sự kiện chăm sóc** (CRM → Sự kiện chăm sóc): gọi điện, gặp mặt, email, báo giá… có hạn; đánh dấu xong/mở lại; sự kiện quá hạn được tô nhãn đỏ và lọc riêng. Tạo nhanh từ trang cơ hội.
- Quyền dùng nhóm `crm` (xem, tạo, sửa, xóa, xuất). Dữ liệu tách theo công ty và theo phạm vi dữ liệu của vai trò; khách hàng chỉ chọn được trong phạm vi người dùng được xem. Dãy số cơ hội: `CH-` (đổi được ở Dãy số chứng từ).
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/010_crm.sql`.

## Giai đoạn 16 – Công việc

- **Công việc của tôi** và **Tất cả công việc** (menu Công việc): giao việc cho một người trong công ty, có hạn, mức ưu tiên (thấp/trung bình/cao), trạng thái (mới, đang làm, xong, hủy); có thể gắn khách hàng hoặc cơ hội bán hàng (nút "Thêm công việc" cho cơ hội: mở `/cong-viec/tao-moi?co_hoi_id=…`).
- Việc quá hạn (chưa xong, hạn trước hôm nay) hiện nhãn đỏ và có bộ lọc riêng; "Công việc của tôi" mặc định chỉ hiện việc đang mở.
- Phạm vi dữ liệu: vai trò "chỉ dữ liệu của mình" thấy việc do mình tạo hoặc được giao cho mình; vai trò rộng hơn thấy tất cả việc trong công ty. Xuất Excel theo quyền `cong_viec.xuat`.
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/011_cong_viec.sql`.

## Giai đoạn 17 – Sản xuất

- **Định mức** (Sản xuất → Định mức): công thức cho một mẻ: thành phẩm, số thành phẩm làm ra, danh sách nguyên vật liệu và chi phí khác (nhân công, chi phí chung). Định mức đã có lệnh sản xuất thì chỉ ngừng sử dụng, không xóa.
- **Lệnh sản xuất** (Sản xuất → Lệnh sản xuất): chọn định mức, số mẻ, kho nguyên vật liệu và kho nhập thành phẩm. Khi lưu, nguyên vật liệu được tính = định mức × số mẻ và lưu lại làm công thức của lệnh (sửa định mức sau này không ảnh hưởng lệnh cũ).
- **Ghi sổ** trừ nguyên vật liệu khỏi kho theo giá vốn bình quân hiện tại, rồi nhập thành phẩm với **giá thành** = (giá vốn nguyên vật liệu + chi phí khác) / số thành phẩm; giá vốn bình quân của thành phẩm được tính lại. Thiếu nguyên vật liệu thì không ghi sổ và không thay đổi gì. **Bỏ ghi sổ** hoàn lại cả hai phía.
- Lệnh sản xuất bị chặn bởi Đóng tháng như các chứng từ khác và được liệt kê khi tháng còn lệnh nháp. Quyền dùng nhóm `san_xuat` (xem, tạo, sửa, xóa, ghi sổ, xuất).
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/012_san_xuat.sql`.

## Giai đoạn 18 – Tiền lương

- **Nhân viên** (Tiền lương → Nhân viên): hồ sơ gồm chi nhánh, lương cơ bản, phụ cấp, số người phụ thuộc, có đóng bảo hiểm hay không, đang làm hay đã nghỉ. Nhân viên đã có trong bảng lương thì chỉ đánh dấu "Đã nghỉ", không xóa.
- **Thông số lương** (Tiền lương → Thông số lương): số ngày công chuẩn (mặc định 26), giảm trừ bản thân 15.500.000 và mỗi người phụ thuộc 6.200.000 (Nghị quyết 110/2025/UBTVQH15, từ kỳ tính thuế 2026), tỷ lệ bảo hiểm người lao động 10,5% (BHXH 8 + BHYT 1,5 + BHTN 1) và mức lương tối đa tính bảo hiểm (mặc định 50.600.000, áp dụng từ 01/07/2026; trước đó 46.800.000). Các giá trị này được chụp lại vào từng bảng lương lúc tạo.
- **Biểu thuế TNCN** nằm trong `ung_dung/cau_hinh/thue_tncn.php`, chọn biểu theo kỳ lương: kỳ từ 07/2026 dùng biểu 5 bậc (5/10/20/30/35%, giới hạn 10/30/60/100 triệu), kỳ trước đó dùng biểu 7 bậc. Hãy đối chiếu lại biểu này với văn bản pháp luật hiện hành trước khi dùng cho quyết toán và sửa tệp khi pháp luật thay đổi.
- **Bảng lương** (Tiền lương → Bảng lương): tạo theo tháng + năm + chi nhánh (mỗi kỳ một bảng cho mỗi chi nhánh); lấy toàn bộ nhân viên đang làm của chi nhánh. Nhập ngày công, thưởng, khấu trừ khác; hệ thống tính lương theo công = lương cơ bản × ngày công / công chuẩn, cộng phụ cấp và thưởng, trừ bảo hiểm, thuế TNCN và khấu trừ khác để ra thực lĩnh. Ghi sổ để chốt; bảng đã ghi sổ không sửa được, bỏ ghi sổ để sửa lại.
- **Chi lương:** bảng lương đã ghi sổ có nút "Tạo phiếu chi lương": tạo phiếu chi (nháp) bằng tổng thực lĩnh vào quỹ đã chọn; ghi sổ phiếu chi ở màn Phiếu thu, phiếu chi để trừ quỹ. Bảng lương có phiếu chi thì không bỏ ghi sổ được cho đến khi phiếu chi bị xóa.
- Bảng lương bị chặn bởi Đóng tháng (theo ngày cuối tháng của kỳ lương) và được liệt kê khi tháng còn bảng lương nháp. Quyền dùng nhóm `tien_luong` (xem, tạo, sửa, xóa, ghi sổ, xuất); dữ liệu theo chi nhánh của người dùng.
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/013_tien_luong.sql`.

## Giai đoạn 19 – Tờ khai và nộp thuế
- Menu **Nộp thuế**: *Tờ khai thuế* (`/to-khai-thue`) và *Nộp thuế* (`/nop-thue`). Quyền `nop_thue` (xem, tạo, xóa, xuất); giám đốc: xem + xuất, kế toán: xem + tạo + xóa + xuất.
- Tờ khai theo tháng hoặc quý: thuế GTGT đầu ra = đơn bán đã xác nhận (không tính nháp/hủy) trừ hàng khách trả đã ghi sổ; đầu vào = hóa đơn nhận hàng đã ghi sổ trừ hàng trả NCC đã ghi sổ; chênh lệch dương là phải nộp, âm là còn được khấu trừ. Thuế TNCN lấy từ bảng lương đã ghi sổ. Có xuất Excel.
- Lập khoản nộp thuế tạo một **phiếu chi nháp**; khoản thuế chỉ tính "Đã nộp" khi phiếu chi được ghi sổ (tháng đã đóng sổ sẽ chặn như mọi phiếu chi). Chỉ xóa được khi phiếu chi còn nháp.
- Tờ khai GTGT có bảng phân tích theo từng thuế suất (đã trừ hàng trả). Giới hạn: chưa có thuế TNDN tự tính (nhập tay qua loại "Thuế TNDN"). Số liệu để đối chiếu và lập tờ khai trên hệ thống thuế điện tử.
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/014_nop_thue.sql`.

## Giai đoạn 20 – Bảng giá bán và giá mua
- Menu Bán hàng → *Bảng giá bán* (`/bang-gia-ban`), Mua hàng → *Bảng giá mua* (`/bang-gia-mua`); quyền `bang_gia_ban`, `bang_gia_mua`. Mục *Tài khoản quỹ* trong menu Tiền mở trang quản lý quỹ ở danh mục chung.
- Mỗi bảng giá có phạm vi (riêng một đối tác, một nhóm đối tác, hoặc chung), thời hạn (từ ngày, đến ngày), trạng thái và các dòng *mặt hàng – từ số lượng – đơn giá* (giá theo bậc số lượng).
- Khi chọn mặt hàng hoặc đổi số lượng trên đơn bán/đơn đặt NCC, hệ thống tự điền đơn giá: đối tác riêng > nhóm > chung, lấy bậc số lượng cao nhất không vượt số lượng; không có bảng nào thì dùng giá trong mặt hàng. Sửa tay đơn giá thì hệ thống không ghi đè khi đổi số lượng. Đơn đã lập giữ nguyên giá.
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/015_bang_gia.sql`.

## Giai đoạn 21 – Hóa đơn GTGT đầu ra
- Menu Bán hàng → *Hóa đơn GTGT* (`/hoa-don-gtgt`); quyền `hoa_don_gtgt` (xem, tạo, sửa, xóa, ghi sổ = phát hành/hủy, xuất).
- Lập từ đơn hàng đã xác nhận (không nháp, không hủy), mỗi đơn một hóa đơn còn hiệu lực. Hóa đơn chụp lại người mua (tên, MST, địa chỉ) và các dòng hàng, thuế của đơn tại lúc lập; chưa trừ hàng khách trả lại.
- Nháp sửa được thông tin người mua, ký hiệu, ngày; **Phát hành** cấp số (`HDG-…`) và khóa nội dung; hóa đơn đã phát hành chỉ **hủy** được kèm lý do (giữ nguyên số), rồi có thể lập lại từ đơn. Phát hành và hủy bị chặn khi tháng đã đóng sổ.
- Trang Tờ khai thuế có thêm dòng đối chiếu thuế trên hóa đơn đã phát hành trong kỳ. Đây là hóa đơn quản lý nội bộ, chưa kết nối hóa đơn điện tử của cơ quan thuế.
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/016_hoa_don_gtgt.sql`.

## Giai đoạn 22 – Chi phí bổ sung (giá vốn hàng nhập)
- Menu Mua hàng → *Chi phí bổ sung* (`/chi-phi-bo-sung`); quyền `chi_phi_bo_sung` (xem, tạo, sửa, xóa, ghi sổ, xuất).
- Chọn một hóa đơn nhận hàng đã ghi sổ, nhập tên chi phí, số tiền (chưa thuế) và cách phân bổ (theo giá trị hoặc theo số lượng hàng). Ghi sổ sẽ chia chi phí cho các mặt hàng là hàng hóa (dòng cuối nhận phần dư làm tròn) rồi cộng vào giá vốn bình quân của phần hàng **đang tồn** trong kho của hóa đơn.
- Giới hạn: phần hàng đã bán trước khi ghi sổ không được tính lại giá vốn; mặt hàng đã hết tồn thì không ghi sổ được. Thẻ kho và báo cáo nhập–xuất–tồn theo từng dòng không hiển thị điều chỉnh này, còn báo cáo giá trị tồn kho thì có. Khoản trả tiền cho chi phí lập riêng ở Phiếu thu, phiếu chi.
- Bỏ ghi sổ chi phí rút lại đúng phần giá vốn đã cộng. Hóa đơn nhận hàng còn chi phí bổ sung đã ghi sổ thì không bỏ ghi sổ được. Chi phí chưa ghi sổ được liệt kê khi đóng tháng.
- Nâng cấp từ bản cũ: chạy thêm `co_so_du_lieu/nang_cap/017_chi_phi_bo_sung.sql`.

## Giai đoạn 23 – In chứng từ mới, chụp tồn khi đóng tháng
- Hóa đơn GTGT và Chi phí bổ sung có nút **In** (bản in A4 giống các chứng từ khác). Hóa đơn GTGT lập từ đơn hàng đã trừ số lượng khách đã trả; thẻ kho hiện các dòng điều chỉnh giá vốn của chi phí bổ sung.
- Nâng cấp từ bản cũ: chạy `co_so_du_lieu/nang_cap/018_chup_ton_kho_dong_thang.sql`.

## Giai đoạn 24 – Nhập dữ liệu từ Excel/CSV
- Công ty → Thiết lập → **Nhập dữ liệu từ Excel** (quyền `nhap_du_lieu`, và quyền tạo của từng loại). Nhập được: khách hàng, nhà cung cấp, mặt hàng, tồn kho đầu kỳ, công nợ đầu kỳ.
- Quy trình: tải tệp mẫu → điền → tải lên → hệ thống kiểm tra toàn bộ và hiện lỗi theo từng dòng → xem trước → xác nhận. Có lỗi thì không nhập gì cả. Nhận .xlsx (cần bật `php_zip`) hoặc .csv UTF-8 (dấu phân cách , ; hoặc Tab), tối đa 5 MB / 5.000 dòng. Số kiểu 5.000.000 hay 5,000,000 đều hiểu được.
- Tồn đầu kỳ tạo **một phiếu nhập kho nháp**; công nợ đầu kỳ tạo **phiếu điều chỉnh tăng nợ nháp** cho từng đối tác. Hãy kiểm tra rồi ghi sổ. Giá vốn ban đầu lấy theo giá mua của mặt hàng.

## Giai đoạn 25 – Sao lưu và khôi phục
- Quản trị hệ thống → **Sao lưu**: tạo bản sao lưu toàn bộ CSDL (mọi công ty) thành tệp `.sql.gz` trong `luu_tru/sao_luu/` (nằm ngoài thư mục web), tải về, xóa, tải lên bản từ máy khác, **khôi phục** (gõ KHOI PHUC để xác nhận). Không cần `mysqldump`.
- Trước mỗi lần khôi phục hệ thống tự sao lưu trạng thái hiện tại (`..._truoc_khoi_phuc`). Tệp tải lên được kiểm tra: chỉ chấp nhận lệnh DROP/CREATE/INSERT của chính phần mềm này.
- Khôi phục không thể "hoàn tác" trong một giao dịch (MySQL tự chốt khi tạo lại bảng); nếu gián đoạn giữa chừng, dùng bản `truoc_khoi_phuc` để khôi phục lại. Nên đặt lịch sao lưu ngoài hệ thống (tải tệp về định kỳ).

## Giai đoạn 26 – Đa tiền tệ (mức đơn hàng)
- Danh mục chung → **Tiền tệ** (mặc định có USD, EUR, JPY), Công ty → **Tỷ giá ngoại tệ** (tỷ giá VND theo ngày; đơn hàng lấy tỷ giá gần nhất không muộn hơn ngày đơn, vẫn sửa tay được).
- **Đơn hàng của khách** và **đơn đặt nhà cung cấp** có thể lập bằng ngoại tệ: nhập đơn giá bằng ngoại tệ, hệ thống quy đổi ra VND theo tỷ giá và lưu cả hai. Toàn bộ chứng từ sau đó (xuất kho, hóa đơn, công nợ, thu chi, báo cáo, thuế) vẫn ghi **bằng VND**.
- Giới hạn: chưa đánh giá lại số dư ngoại tệ cuối kỳ; tài khoản quỹ vẫn tính bằng VND (xem giai đoạn 28 cho phiếu thu, chi ngoại tệ).
- Nâng cấp từ bản cũ: chạy `co_so_du_lieu/nang_cap/019_da_tien_te.sql`.

## Giai đoạn 27 – Sao lưu tự động
- Cài đặt hệ thống → bật **Sao lưu tự động**, chọn chu kỳ (giờ) và số bản giữ lại. Khi có người dùng truy cập và đã đến hạn, hệ thống tự sao lưu **sau khi đã trả trang** nên không làm chậm. Chỉ dọn các bản tự động, không đụng bản làm tay.
- Muốn chắc chắn sao lưu dù không ai đăng nhập: chạy `SAO_LUU_NGAY.bat` bằng Task Scheduler của Windows, ví dụ `schtasks /Create /SC DAILY /ST 23:00 /TN "ERP SaoLuu" /TR "\"D:\php\htdocs\erp\SAO_LUU_NGAY.bat\""` (sửa đường dẫn cho đúng máy bạn).

## Giai đoạn 28 – Phiếu thu, phiếu chi bằng ngoại tệ
- Phiếu thu, chi chọn được **Tiền tệ**: nhập số ngoại tệ và tỷ giá thực tế, hệ thống tính VND thực vào, ra quỹ.
- Với phiếu gắn đơn cùng ngoại tệ, **công nợ chỉ giảm theo tỷ giá của đơn**; phần chênh với VND thực là **lãi, lỗ chênh lệch tỷ giá** (hiện trên phiếu, trong báo cáo "Chênh lệch tỷ giá" và ở sổ cái là TK 515 và 635).
- Giới hạn: chưa đánh giá lại số dư ngoại tệ cuối kỳ.
- Nâng cấp từ bản cũ: chạy `co_so_du_lieu/nang_cap/020_phieu_thu_chi_ngoai_te.sql`.

## Giai đoạn 29 – Bảng điều khiển và báo cáo
- Bảng điều khiển có thêm biểu đồ **thu, chi 6 tháng**, khách hàng mua nhiều nhất, mặt hàng bán chạy, đơn quá hạn thanh toán (mỗi mục chỉ hiện nếu có quyền).
- Báo cáo mới: Kết quả kinh doanh, Doanh thu theo tháng, Doanh thu theo người phụ trách, Mua hàng theo nhà cung cấp, Sổ quỹ tổng hợp, Thu chi theo lý do, Chênh lệch tỷ giá. Mọi báo cáo xuất được Excel.

## Giai đoạn 30 – Kế toán sổ cái
- Menu Tiền → **Hệ thống tài khoản** (có sẵn 19 tài khoản theo thông lệ VN, thêm được tài khoản riêng) và **Bút toán**.
- Bút toán **tự sinh** từ chứng từ đã ghi sổ (đơn bán, trả hàng, nhận hàng, giá vốn, phiếu thu chi, điều chỉnh công nợ, bảng lương, số dư đầu quỹ); sổ được lưu và tự dựng lại khi chứng từ đổi (kể cả sửa trực tiếp bằng SQL hoặc bỏ ghi sổ) nên luôn khớp chứng từ, còn xem lại khi không đổi thì nhanh gấp khoảng 40 lần. Bút toán **nhập tay** phải cân Nợ = Có, được giữ nguyên.
- Báo cáo: **Bảng cân đối kế toán** (tài sản = nợ phải trả + vốn, tính đến một ngày), **Sổ nhật ký chung**, **Sổ cái** theo tài khoản (có số dư lũy kế), **Bảng cân đối phát sinh** (kiểm tra Nợ = Có, lãi lỗ theo sổ cái). Phân quyền riêng `ke_toan`.
- Giới hạn: đây là sổ cái quản trị đơn giản, kết chuyển làm bằng tay mỗi kỳ, bảng cân đối kế toán chưa theo mẫu thông tư; thuế TNDN chưa tự sinh. Tài khoản 156 được đối chiếu với báo cáo giá trị tồn kho ở **Báo cáo → Đối chiếu kho và sổ cái** (chi phí bổ sung đã vào sổ cái).
- Nâng cấp từ bản cũ: chạy `co_so_du_lieu/nang_cap/021_ke_toan_so_cai.sql`.

## Giai đoạn 31 – Kế hoạch mua bán và kho
- Báo cáo **Đề xuất mua hàng** (tồn tối thiểu + hàng khách đặt chưa giao − tồn − hàng đang đặt NCC), **Đơn bán chờ giao**, **Đơn mua chờ nhận**, **Hàng tồn chậm luân chuyển**.
- Giới hạn: chưa quản lý tồn theo lô, hạn dùng; báo giá dùng đơn nháp (có mẫu in riêng).

## Giai đoạn 32 – Chấm công, phiếu lương
- Menu Tiền lương → **Chấm công**: chấm từng ngày theo chi nhánh (đi làm, nửa ngày, nghỉ phép, nghỉ lễ, nghỉ không lương, vắng) và giờ tăng ca. Báo cáo **Tổng hợp chấm công**.
- Khi tạo bảng lương, **ngày công lấy từ chấm công**, tiền tăng ca (150% lương giờ) vào cột Thưởng; nhân viên chưa chấm công tính đủ công chuẩn. Có **phiếu lương** in cho từng nhân viên.
- Giới hạn: chưa có số dư phép năm, hợp đồng lao động, hệ số tăng ca khác nhau cho ngày lễ, đêm.
- Nâng cấp từ bản cũ: chạy `co_so_du_lieu/nang_cap/022_cham_cong.sql`.

## Giai đoạn 33 – Báo giá và bảng cân đối kế toán
- Đơn hàng ở trạng thái **nháp** có nút **In báo giá** (tiêu đề BÁO GIÁ, hiệu lực 15 ngày, không có hạn thanh toán). Khách chốt thì bấm Xác nhận đơn như bình thường; báo giá không tạo công nợ hay tồn kho giữ chỗ.
- Báo cáo **Bảng cân đối kế toán** (xem giai đoạn 30).
- Menu Kỳ kế toán → **Kết chuyển cuối kỳ**: chọn ngày, xem trước số dư doanh thu, chi phí rồi bấm Kết chuyển; hệ thống tạo một bút toán đưa các tài khoản này về 0 và ghi lãi (lỗ) vào 421. Làm lại bằng cách xóa bút toán đó ở mục Bút toán. Chứng từ bổ sung lùi ngày sau khi kết chuyển cần kết chuyển lại.

## Giai đoạn 34 – Tìm nhanh
- Biểu tượng kính lúp ở thanh trên cùng giờ tìm cả **khách hàng, nhà cung cấp, mặt hàng** (theo tên, mã, mã số thuế, điện thoại, mã vạch) và **số chứng từ** (đơn hàng, đơn đặt nhà cung cấp, phiếu thu chi), cùng với tìm chức năng như trước. Chỉ hiện những gì tài khoản có quyền xem và đúng phạm vi dữ liệu được giao.

## Giai đoạn 35 – Rà soát độ bền
- Quét tự động mọi đường dẫn (khoảng 370) với dữ liệu rỗng, sai dạng, mảng thay chuỗi, số âm/quá lớn, ký tự đặc biệt: không còn trang nào báo lỗi 500.
- Đã sửa: form **Thông số lương** gửi trống bị lỗi; trường nhập gửi sai dạng (mảng thay vì chuỗi) làm hỏng các form tạo đơn, phiếu, đối tác…. Nay dữ liệu sai dạng bị loại ngay từ đầu.

## Giai đoạn 36 – Nâng cấp biểu mẫu
- **Form đơn hàng khách:** chọn khách là hiện ngay công nợ đang có, hạn mức, số tiền quá hạn; vượt hạn mức hoặc có nợ quá hạn thì chữ chuyển đỏ.
- **Hồ sơ nhân viên** (nâng cấp CSDL `023_nhan_vien_ho_so.sql`): thêm email, mã số thuế cá nhân, ngày sinh, ngân hàng, số tài khoản, ngày nghỉ việc (tự điền khi chuyển sang "Đã nghỉ"); kiểm tra định dạng; tìm được theo điện thoại và mã số thuế.
- **Form mặt hàng:** hiện biên lợi nhuận gộp khi nhập giá bán và giá mua, cảnh báo khi bán lỗ.

## Giai đoạn 37 – Nâng cấp biểu mẫu (tiếp)
- **Nộp thuế:** khi nhập số tiền, hệ thống gợi ý số thuế GTGT hoặc TNCN còn phải nộp của kỳ (theo tờ khai tháng, trừ phần đã nộp) và có nút "Dùng số còn lại".
- **Danh sách:** bộ lọc bên phải tự ẩn khi màn hình hẹp hơn 1500 px để bảng không bị cắt cột (bấm biểu tượng phễu ở thanh trên để hiện lại); cột Số, Ngày, trạng thái không còn xuống dòng.

- **Phiếu kiểm kê:** mỗi dòng hiện thêm cột *Tồn sổ sách* và *Chênh lệch* (xanh = thừa, đỏ = thiếu) ngay khi gõ số đếm; đổi kho thì tồn được tải lại.

- **Bảng lương (nhập công):** có dòng tổng ngày công, thưởng, khấu trừ cập nhật khi gõ; ô ngày công đỏ khi vượt ngày công chuẩn.
- **Phiếu chuyển kho:** hiện tồn kho đi và số còn lại sau chuyển (đỏ nếu âm) ngay khi nhập số lượng.

## Giai đoạn 38 – Bộ dữ liệu mẫu 5 tháng (01/07/2026 – 20/11/2026)

Công ty mẫu **Công ty TNHH Thương mại Lộc Việt**: phân phối văn phòng phẩm, thiết bị văn phòng, phụ kiện máy tính, vật tư in. Hai chi nhánh (Hà Nội, TP.HCM), hai kho, 3 tài khoản quỹ.

Dữ liệu được nạp bằng chương trình đăng nhập vào hệ thống rồi nhập qua đúng các biểu mẫu như người dùng thật, nên tồn kho, công nợ, sổ cái, khóa sổ... đều khớp nhau.

**Cách nạp** (cài mới, chọn tạo công ty mẫu, đăng nhập đổi mật khẩu một lần, rồi chạy):

```
php tien_ich\nap_du_lieu_mau.php http://localhost:8080/erp demo admin "MậtKhẩuCủaBạn"
```

- Cần PHP có bật `curl` (XAMPP có sẵn) và hệ thống đang chạy. Mất khoảng 3–10 phút.
- Chỉ nên chạy trên hệ thống mới cài. Chạy lần hai sẽ tạo trùng và báo lỗi mã đã tồn tại.
- Tài khoản tạo thêm: `ketoan`, `thukho`, `muahang`, `gdcn_hcm` (mật khẩu `Demo@12345`).
- Nếu không muốn chạy chương trình: nhập file `co_so_du_lieu/du_lieu_mau_5_thang.sql` vào một CSDL **trống** (phpMyAdmin → Nhập). Sau đó đăng nhập `demo` / `admin` / `Demo@12345`. Phải có sẵn tệp cấu hình kết nối và tệp khóa cài đặt, nên cách đơn giản nhất vẫn là cài mới rồi chạy chương trình nạp.

Nội dung: 14 khách hàng (có người trả đúng hạn, trả chậm, nợ quá hạn, vượt hạn mức), 5 nhà cung cấp, 35 mặt hàng, 15 nhân viên; hơn 1.200 đơn bán kèm phiếu xuất kho, hóa đơn GTGT, phiếu thu; hơn 140 đơn mua kèm nhận hàng, chi phí bổ sung, phiếu chi; chuyển kho hằng tuần Hà Nội → TP.HCM; kiểm kê; trả lại hàng; chấm công hằng ngày, bảng lương 4 tháng, nộp thuế GTGT, TNCN và bảo hiểm; cơ hội bán hàng, sự kiện chăm sóc, công việc; kết chuyển cuối kỳ tháng 7–10.

Lưu ý: hệ thống chỉ cho đóng tháng liên tiếp bắt đầu từ tháng trước tháng hiện tại, nên dữ liệu mẫu chưa đóng tháng nào.

### Sửa lỗi phát hiện khi nạp dữ liệu mẫu (cần chạy `024_sua_ly_do_phieu_chi_luong_thue.sql` nếu đã có dữ liệu thật)
- Phiếu chi tự tạo từ **Bảng lương** và **Nộp thuế** thiếu lý do thu chi và số tiền công nợ nên sổ cái hạch toán nhầm vào 331/635 (không trừ 334, 3331...). Đã sửa; riêng khoản nộp thuế TNCN và bảo hiểm nay hạch toán vào 3335 và 3383.
- Chuyển kho giữa hai kho của cùng công ty không còn sinh bút toán thu nhập khác/chi phí khác (làm sai báo cáo kết quả kinh doanh).
- Sửa danh mục **Kho** (và danh mục khác có ô chọn tham chiếu) báo nhầm "không được là chính nó" khi mã chi nhánh trùng mã kho.

## Các giới hạn đã biết
- Bỏ ghi sổ làm đổi giá vốn bình quân chỉ hoàn lại gần đúng.
- Thuế TNDN chỉ nhập tay; hóa đơn GTGT là bản quản lý nội bộ, chưa kết nối hóa đơn điện tử của cơ quan thuế.
- Đa tiền tệ ở đơn hàng và phiếu thu, chi (giai đoạn 26, 28); chưa đánh giá lại số dư ngoại tệ cuối kỳ.

