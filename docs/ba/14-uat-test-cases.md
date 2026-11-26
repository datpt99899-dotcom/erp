# 14. UAT Test Cases – Kịch bản kiểm thử nghiệm thu

## 1. Thông tin chung
| Mục | Nội dung |
|---|---|
| Mục đích | Người dùng nghiệp vụ xác nhận hệ thống đáp ứng tiêu chí nghiệm thu ở [12](12-acceptance-criteria.md) |
| Môi trường | Bản cài sạch kèm dữ liệu mẫu 5 tháng (`docs/du-lieu-mau.md`), hoặc `docker compose up --build` |
| Tài khoản | Công ty `demo`: `admin` (quản trị công ty), `kinhdoanh`. Mật khẩu mẫu ghi trong `docs/huong-dan-su-dung.md`. Công ty phụ để kiểm tra cách ly: tự đăng ký thêm một công ty |
| Người nghiệm thu | Đại diện: Giám đốc, Kế toán, Kinh doanh, Thủ kho (vai trò tương ứng) |
| Tiêu chí hoàn thành | 100% ca ưu tiên **Cao** đạt; ca còn lại không có lỗi mức nghiêm trọng |
| Mức lỗi | Nghiêm trọng (sai số liệu, mất dữ liệu, lộ dữ liệu); Cao; Trung bình; Thấp |

Cột *Kết quả* điền **Đạt / Không đạt** khi chạy thủ công. Cột *Tự động* ghi bộ kiểm thử đã chạy cùng kịch bản (kết quả gần nhất: 1.456 đạt, 0 trượt).

## 2. Danh sách ca kiểm thử
Ký hiệu ưu tiên: **C** cao, **T** trung bình, **Th** thấp.

### 2.1 Truy cập và phân quyền
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-01 | Đăng nhập đúng | Mở trang đăng nhập, nhập mã công ty `demo`, `admin`, mật khẩu đúng | Vào bảng điều khiển | C | AC-01.1 | p2 | ☐ |
| UAT-02 | Đăng nhập sai | Nhập sai mật khẩu | Báo lỗi chung, ở lại trang đăng nhập | C | AC-01.2 | p2 | ☐ |
| UAT-03 | Khóa sau 5 lần sai | Sai mật khẩu 5 lần, lần 6 nhập đúng | Vẫn bị từ chối, báo tài khoản tạm khóa | C | AC-01.3 | p2 | ☐ |
| UAT-04 | Chặn theo IP | Từ cùng máy, sai hơn 20 lần với nhiều tài khoản | Nhận lỗi 429 cho mọi lần đăng nhập kế tiếp | T | AC-01.4 | p41 | ☐ |
| UAT-05 | Hết phiên | Đăng nhập, để yên quá 120 phút, bấm một menu | Chuyển về đăng nhập | T | AC-01.5 | p6 | ☐ |
| UAT-06 | Thiếu quyền | Dùng vai trò chỉ có quyền xem; mở trực tiếp địa chỉ tạo mới | Lỗi 403; menu không có mục tạo | C | AC-02.1 | p2, p6 | ☐ |
| UAT-07 | Vai trò quản trị | Thử sửa, xóa vai trò Quản trị công ty | Bị từ chối | T | AC-02.2 | p2 | ☐ |
| UAT-08 | Phạm vi "của mình" | Đăng nhập `kinhdoanh`; xem danh sách khách; mở địa chỉ khách của người khác | Chỉ thấy khách mình phụ trách; địa chỉ của người khác không thấy (404) | C | AC-03.1, AC-03.2 | p15, p16 | ☐ |
| UAT-09 | Cách ly công ty | Đăng nhập công ty B, thử mở id khách của công ty A | Không thấy dữ liệu | C | AC-04.1 | p3 | ☐ |
| UAT-10 | Công ty chưa duyệt | Đăng ký công ty mới, thử đăng nhập | Bị chặn, báo chờ duyệt | C | AC-05.1 | p5 | ☐ |
| UAT-11 | Công ty hết hạn | Quản trị hệ thống đặt hạn dùng quá khứ; đăng nhập | Bị chặn | T | AC-05.2 | p5 | ☐ |

### 2.2 Bán hàng
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-12 | Giá theo bảng giá | Tạo bảng giá riêng cho khách X; lập đơn cho X, thêm mặt hàng | Đơn giá tự điền theo bảng giá | C | AC-11.1 | p20 | ☐ |
| UAT-13 | Xác nhận đơn | Lập đơn nháp, bấm Xác nhận; mở sổ cái | Trạng thái đang xử lý; công nợ khách tăng; có bút toán Nợ 131 / Có 511, 3331 | C | AC-12.1 | p9, p31 | ☐ |
| UAT-14 | Số liệu bất hợp lý | Nhập số lượng âm hoặc giá quá lớn | Bị từ chối, có thông báo | C | AC-12.2 | p37 | ☐ |
| UAT-15 | Sửa đồng thời | Hai trình duyệt mở cùng đơn nháp, lưu lần lượt | Người lưu sau nhận thông báo xung đột | T | AC-12.3 | p20 | ☐ |
| UAT-16 | Hạn mức công nợ | Đặt hạn mức thấp cho khách; thử cả hai chế độ *chỉ cảnh báo* và *chặn* ở Cài đặt công ty | Cảnh báo vẫn lưu được; chế độ chặn không ghi sổ | C | AC-13.1, AC-13.2 | p9 | ☐ |
| UAT-17 | Xuất quá tồn | Tạo phiếu xuất số lượng lớn hơn tồn khả dụng | Bị từ chối, tồn không đổi | C | AC-14.1 | p37 | ☐ |
| UAT-18 | Xuất kho hợp lệ | Ghi sổ phiếu xuất hợp lệ; xem tồn và sổ cái | Tồn giảm; có Nợ 632 / Có 156 theo giá vốn bình quân | C | AC-14.2 | p14 | ☐ |
| UAT-19 | Hàng đã giữ | Đơn giữ 5 cái; thử kiểm kê hoặc xuất khác làm tồn còn dưới 5 | Không cho lấy mất phần đã giữ | T | AC-14.3 | p14 | ☐ |
| UAT-20 | Bỏ ghi sổ xuất kho | Bỏ ghi sổ phiếu xuất ở UAT-18 | Tồn tăng lại; bút toán tự động biến mất | C | AC-14.4 | p42 | ☐ |
| UAT-21 | Trả hàng khách | Lập phiếu trả lại cho đơn đã giao; ghi sổ | Tồn tăng; doanh thu, công nợ giảm | C | AC-16.1 | p9 | ☐ |
| UAT-22 | Hóa đơn GTGT | Phát hành hóa đơn nháp rồi thử sửa; hủy một hóa đơn không nhập lý do, rồi có lý do | Đã phát hành không sửa được; hủy bắt buộc có lý do | C | AC-15.1, AC-15.2 | p21 | ☐ |

### 2.3 Mua hàng, kho, sản xuất
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-23 | Đề xuất mua | Đặt tồn tối thiểu cao hơn tồn; mở *Đề xuất mua* | Mặt hàng xuất hiện; số cần mua đã trừ phần chờ nhận | T | AC-20.1 | p32 | ☐ |
| UAT-24 | Nhận hàng | Lập đơn NCC, nhận hàng, ghi sổ hóa đơn nhận hàng | Tồn tăng, phải trả tăng; Nợ 156, 133 / Có 331 | C | AC-21.1 | p9 | ☐ |
| UAT-25 | Chi phí bổ sung | Thêm chi phí vận chuyển phân bổ theo giá trị; thử bỏ ghi sổ hóa đơn gốc | Giá vốn tăng; bỏ ghi sổ hóa đơn gốc bị chặn | T | AC-22.1, AC-22.2 | p22 | ☐ |
| UAT-26 | Chuyển kho | Chuyển hàng kho A sang B | A giảm, B tăng, giá vốn giữ nguyên | C | AC-23.1 | p11, p14 | ☐ |
| UAT-27 | Kiểm kê | Lập phiếu kiểm kê, nhập số thực tế khác sổ; ghi sổ | Tồn khớp số thực tế; chênh lệch được hạch toán | C | AC-23.2 | p11 | ☐ |
| UAT-28 | Sản xuất | Lập lệnh khi thiếu nguyên liệu, rồi khi đủ | Thiếu: báo và không ghi. Đủ: trừ nguyên liệu, nhập thành phẩm, có giá thành | T | AC-25.1, AC-25.2 | p17 | ☐ |

### 2.4 Tiền, kế toán, thuế
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-29 | Phiếu thu | Lập phiếu thu cho đơn X, ghi sổ | Quỹ tăng, công nợ X giảm; đơn tự hoàn tất khi đã giao đủ và thu đủ | C | AC-30.1 | p9 | ☐ |
| UAT-30 | Quỹ không âm | Lập phiếu chi lớn hơn số dư quỹ | Không ghi sổ được | C | AC-31.1 | p9 | ☐ |
| UAT-31 | Chênh lệch tỷ giá | Lập đơn USD ở tỷ giá cũ; đổi tỷ giá; thu tiền | Công nợ giảm theo giá trị gốc; chênh lệch ở 515 hoặc 635 | T | AC-32.1 | p29, unit | ☐ |
| UAT-32 | Sổ cái cân | Mở cân đối phát sinh; bỏ ghi sổ một chứng từ | Tổng Nợ bằng tổng Có; bút toán tương ứng biến mất | C | AC-33.1, AC-33.2 | p31, p42 | ☐ |
| UAT-33 | Bút toán nhập tay | Tạo bút toán nhập tay; làm chứng từ khác đổi để sổ cái dựng lại | Bút toán nhập tay còn nguyên | T | AC-33.3 | p42 | ☐ |
| UAT-34 | Đối chiếu 156 | Mở báo cáo *Đối chiếu kho và sổ cái* | Số dư 156 bằng giá trị tồn kho, chênh lệch 0 | C | AC-34.1 | p42 | ☐ |
| UAT-35 | Kết chuyển | Kết chuyển lãi lỗ đến ngày hôm nay; chạy lại lần hai | Tài khoản doanh thu, chi phí về 0; lãi vào 421; lần hai không tạo bút toán thêm | C | AC-35.1, AC-35.4 | p35 | ☐ |
| UAT-36 | Thuế TNDN | Đặt thuế suất 20%; kết chuyển có chọn ghi nhận thuế; thử đặt 101% | Có Nợ 821 / Có 3334 bằng 20% lãi, lãi sau thuế vào 421; 101% bị từ chối | T | AC-35.2, AC-35.3 | p45 | ☐ |
| UAT-37 | Đóng tháng | Đóng tháng liền kề; thử đóng tháng cách quãng | Tháng liền kề đóng được; cách quãng bị từ chối; sửa chứng từ tháng đã đóng bị chặn | C | AC-36.1, AC-36.2 | p14, p23 | ☐ |
| UAT-38 | Tờ khai GTGT | Mở tờ khai kỳ có hóa đơn đầu ra và đầu vào | Thuế phải nộp = đầu ra − đầu vào, tách theo thuế suất | C | AC-37.1 | p19, p23 | ☐ |

### 2.5 Nhân sự và lương
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-39 | Chấm công | Chấm các loại công và tăng ca cho một nhân viên | Tổng hợp công tháng đúng | C | AC-40.1 | p33 | ☐ |
| UAT-40 | Thuế TNCN | Lập bảng lương cho nhân viên thu nhập thấp (sau giảm trừ ≤ 0) và thu nhập cao | Thấp: thuế 0. Cao: thuế lũy tiến từng bậc, khớp bảng tính tay | C | AC-41.1, AC-41.2 | unit, p18 | ☐ |
| UAT-41 | Ghi sổ lương | Ghi sổ bảng lương; xem sổ cái | Nợ 642 / Có 334, 3383, 3335, cân | C | AC-41.3 | p18, p33 | ☐ |
| UAT-42 | Giữ số liệu cũ | Đổi thông số lương có hiệu lực từ tháng sau; mở bảng lương tháng cũ | Số liệu tháng cũ không đổi | C | AC-42.1 | p18 | ☐ |

### 2.6 Báo cáo và hệ thống
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-43 | Dashboard | Mở bảng điều khiển bằng admin và bằng vai trò không có quyền giá vốn | Có biểu đồ, rê chuột hiện số; vai trò thiếu quyền không thấy biểu đồ giá trị tồn kho | T | AC-50.1, AC-50.2 | p44 | ☐ |
| UAT-44 | Xuất Excel, in PDF | Mở một báo cáo; bấm *Xuất Excel*; bấm *In / Lưu PDF* và chọn lưu thành PDF | Tải được Excel; bản in A4 ngang, không có menu, tiêu đề cột lặp mỗi trang | T | AC-51.1, AC-51.2 | p13, p46 | ☐ |
| UAT-45 | Sao lưu, khôi phục | Sao lưu; sửa dữ liệu; khôi phục; thử khôi phục tệp bị sửa | Dữ liệu về lại thời điểm sao lưu; tệp độc bị từ chối | C | AC-52.1, AC-52.2 | p26 | ☐ |
| UAT-46 | Nhập Excel | Nhập tệp khách hàng có một dòng lỗi | Không ghi dòng nào, có báo lỗi theo dòng | T | AC-53.1 | p25 | ☐ |
| UAT-47 | Nhật ký | Sửa một khách hàng; mở nhật ký | Có dòng ghi người, thời điểm, nội dung | T | AC-54.1 | p13 | ☐ |
| UAT-48 | Tìm nhanh | Gõ tên khách vào ô tìm chức năng/tìm nhanh | Kết quả chỉ từ phân hệ được phép xem | Th | AC-55.1 | p36 | ☐ |

### 2.7 Phi chức năng và bảo mật
| ID | Kịch bản | Bước thực hiện | Kết quả mong đợi | Ưu tiên | AC | Tự động | Kết quả |
|---|---|---|---|---|---|---|---|
| UAT-49 | CSRF | Gửi biểu mẫu thiếu token (công cụ như curl) | Lỗi 419 | C | AC-NF.1 | p6 | ☐ |
| UAT-50 | XSS | Nhập `<script>alert(1)</script>` vào tên khách; xem danh sách | Hiển thị nguyên chữ, không chạy | C | AC-NF.2 | p37 | ☐ |
| UAT-51 | Tệp nhạy cảm | Truy cập trực tiếp thư mục nhật ký, sao lưu, mã nguồn qua địa chỉ web | Bị từ chối | C | AC-NF.3 | p6 | ☐ |
| UAT-52 | HTTPS | Bật `bat_buoc_https`; truy cập bằng HTTP | Chuyển 301 sang HTTPS | T | AC-NF.4 | p43 | ☐ |

## 3. Tổng hợp
| Nhóm | Số ca | Ưu tiên Cao |
|---|---|---|
| Truy cập, phân quyền | 11 | 7 |
| Bán hàng | 11 | 9 |
| Mua hàng, kho, sản xuất | 6 | 3 |
| Tiền, kế toán, thuế | 10 | 7 |
| Nhân sự, lương | 4 | 4 |
| Báo cáo, hệ thống | 6 | 1 |
| Phi chức năng | 4 | 3 |
| **Tổng** | **52** | **34** |

## 4. Mẫu báo lỗi
| Trường | Nội dung |
|---|---|
| Mã ca / Mức lỗi | UAT-xx / Nghiêm trọng, Cao, Trung bình, Thấp |
| Bước tái hiện | Liệt kê bước, dữ liệu dùng |
| Kết quả thực tế / mong đợi | |
| Ảnh chụp, người báo, ngày | |

## 5. Xác nhận nghiệm thu
| Vai trò | Họ tên | Chữ ký | Ngày | Kết luận (Chấp nhận / Chấp nhận có điều kiện / Từ chối) |
|---|---|---|---|---|
| Giám đốc | | | | |
| Kế toán trưởng | | | | |
| Quản lý kho | | | | |
| Trưởng kinh doanh | | | | |
