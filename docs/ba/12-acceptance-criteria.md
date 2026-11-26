# 12. Acceptance Criteria – Điều kiện nghiệm thu

Viết theo dạng **Cho trước – Khi – Thì** (Given – When – Then). Cột *Tự động* ghi bộ kiểm thử tích hợp đã kiểm chứng tiêu chí đó (xem `docs/kiem-thu.md`); *UAT* là mã ca nghiệm thu thủ công ở tài liệu 14.

## US-01 Đăng nhập
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-01.1 | **Cho** tài khoản hợp lệ **khi** nhập đúng mã công ty, tên, mật khẩu **thì** vào được bảng điều khiển | p2 | UAT-01 |
| AC-01.2 | **Cho** mật khẩu sai **khi** đăng nhập **thì** báo lỗi chung, không nói rõ tài khoản có tồn tại | p2 | UAT-02 |
| AC-01.3 | **Cho** 5 lần sai liên tiếp **khi** đăng nhập lần 6 **thì** tài khoản bị khóa 15 phút kể cả nhập đúng | p2 | UAT-03 |
| AC-01.4 | **Cho** hơn 20 lần sai từ một IP **khi** đăng nhập từ IP đó **thì** nhận 429 | p41 | UAT-04 |
| AC-01.5 | **Cho** phiên không hoạt động 120 phút **khi** thao tác tiếp **thì** phải đăng nhập lại | p6 | UAT-05 |

## US-02, US-03 Phân quyền và phạm vi
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-02.1 | **Cho** người dùng thiếu quyền `x.tao` **khi** mở địa chỉ tạo mới **thì** nhận 403 và menu không hiện mục đó | p2, p6 | UAT-06 |
| AC-02.2 | **Cho** vai trò Quản trị công ty **khi** sửa hoặc xóa **thì** bị từ chối | p2 | UAT-07 |
| AC-03.1 | **Cho** phạm vi "của mình" **khi** mở danh sách khách **thì** chỉ thấy khách mình phụ trách | p15, p16 | UAT-08 |
| AC-03.2 | **Cho** phạm vi "của mình" **khi** mở trực tiếp địa chỉ khách của người khác **thì** nhận 404 | p15, p16 | UAT-08 |

## US-04, US-05 Đa công ty
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-04.1 | **Cho** hai công ty A, B **khi** người dùng A mở id của bản ghi công ty B **thì** không thấy dữ liệu | p3 | UAT-09 |
| AC-05.1 | **Cho** công ty vừa đăng ký **khi** chưa được duyệt **thì** không đăng nhập được | p5 | UAT-10 |
| AC-05.2 | **Cho** công ty hết hạn dùng **khi** người dùng đăng nhập **thì** bị chặn | p5 | UAT-11 |

## US-11, US-12, US-13 Đơn hàng
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-11.1 | **Cho** bảng giá riêng cho khách **khi** thêm mặt hàng vào đơn **thì** đơn giá tự lấy theo bảng giá phù hợp nhất | p20 | UAT-12 |
| AC-12.1 | **Cho** đơn nháp **khi** xác nhận **thì** trạng thái thành đang xử lý, tồn được giữ, công nợ tăng, có bút toán Nợ 131 / Có 511, 3331 | p9, p31 | UAT-13 |
| AC-12.2 | **Cho** đơn có số lượng hoặc giá âm/quá lớn **khi** lưu **thì** bị từ chối | p37 | UAT-14 |
| AC-12.3 | **Cho** hai người mở cùng đơn **khi** người thứ hai lưu sau **thì** nhận thông báo xung đột, không ghi đè | p20 | UAT-15 |
| AC-13.1 | **Cho** cài đặt "chỉ cảnh báo" **khi** vượt hạn mức **thì** vẫn lưu và hiện cảnh báo | p9 | UAT-16 |
| AC-13.2 | **Cho** cài đặt "chặn" **khi** vượt hạn mức **thì** không ghi sổ được | p9 | UAT-16 |

## US-14, US-16 Xuất kho, trả hàng
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-14.1 | **Cho** tồn 10 **khi** xuất 11 (không cho tồn âm) **thì** bị từ chối, không ghi gì | p37 | UAT-17 |
| AC-14.2 | **Cho** phiếu xuất hợp lệ **khi** ghi sổ **thì** tồn giảm, có bút toán Nợ 632 / Có 156 theo giá vốn bình quân | p14 | UAT-18 |
| AC-14.3 | **Cho** đơn đang xử lý giữ 5 hàng **khi** kiểm kê hoặc xuất khác **thì** không lấy mất phần đã giữ | p14 | UAT-19 |
| AC-14.4 | **Cho** phiếu xuất đã ghi sổ **khi** bỏ ghi sổ **thì** tồn và sổ cái đảo ngược | p42 | UAT-20 |
| AC-16.1 | **Cho** hàng đã giao **khi** khách trả lại **thì** tồn tăng, doanh thu và công nợ giảm, hoàn giá vốn | p9 | UAT-21 |

## US-15 Hóa đơn GTGT
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-15.1 | **Cho** hóa đơn nháp **khi** phát hành **thì** không sửa được nữa | p21 | UAT-22 |
| AC-15.2 | **Cho** hóa đơn đã phát hành **khi** hủy **thì** bắt buộc nhập lý do, chuyển trạng thái hủy và loại khỏi số liệu tờ khai | p21 | UAT-22 |

## US-20 – US-25 Mua hàng, kho, sản xuất
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-20.1 | **Cho** hàng có tồn dưới mức tối thiểu **khi** mở đề xuất mua **thì** hàng xuất hiện, số cần mua đã trừ phần đang chờ nhận | p32 | UAT-23 |
| AC-21.1 | **Cho** hóa đơn nhận hàng **khi** ghi sổ **thì** tồn tăng, phải trả tăng, bút toán Nợ 156, 133 / Có 331 | p9 | UAT-24 |
| AC-22.1 | **Cho** chi phí bổ sung **khi** ghi sổ **thì** giá vốn hàng được phân bổ tăng theo cách đã chọn | p22 | UAT-25 |
| AC-22.2 | **Cho** hóa đơn gốc đã có chi phí bổ sung **khi** bỏ ghi sổ **thì** bị chặn | p22 | UAT-25 |
| AC-23.1 | **Cho** phiếu chuyển kho **khi** ghi sổ **thì** kho đi giảm, kho đến tăng, giá vốn giữ nguyên, không phát sinh lãi lỗ | p11, p14 | UAT-26 |
| AC-23.2 | **Cho** phiếu kiểm kê có chênh lệch **khi** ghi sổ **thì** tồn khớp số thực tế và chênh lệch được hạch toán | p11 | UAT-27 |
| AC-25.1 | **Cho** lệnh sản xuất thiếu nguyên liệu **khi** ghi sổ **thì** báo thiếu và không ghi | p17 | UAT-28 |
| AC-25.2 | **Cho** lệnh đủ nguyên liệu **khi** ghi sổ **thì** trừ nguyên liệu, nhập thành phẩm, tính giá thành | p17 | UAT-28 |

## US-30 – US-37 Tiền, kế toán, thuế
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-30.1 | **Cho** phiếu thu từ khách **khi** ghi sổ **thì** quỹ tăng và công nợ khách giảm cùng số tiền | p9 | UAT-29 |
| AC-31.1 | **Cho** quỹ còn 1.000.000 **khi** lập phiếu chi 2.000.000 **thì** không ghi sổ được | p9 | UAT-30 |
| AC-32.1 | **Cho** đơn USD lập ở tỷ giá 25.000 **khi** thu ở tỷ giá 25.500 **thì** công nợ giảm theo 25.000 và chênh lệch ghi Có 515 | p29, unit | UAT-31 |
| AC-33.1 | **Cho** bất kỳ bút toán **thì** tổng Nợ bằng tổng Có | p31, p42 | UAT-32 |
| AC-33.2 | **Cho** chứng từ bị bỏ ghi sổ **thì** bút toán tự động tương ứng biến mất khỏi sổ cái | p31, p42 | UAT-32 |
| AC-33.3 | **Cho** bút toán nhập tay **khi** sổ cái dựng lại **thì** bút toán nhập tay vẫn còn | p42 | UAT-33 |
| AC-34.1 | **Cho** báo cáo đối chiếu **khi** chạy **thì** số dư 156 bằng giá trị tồn kho tính từ sổ kho | p42 | UAT-34 |
| AC-35.1 | **Cho** kỳ có lãi **khi** kết chuyển **thì** doanh thu, chi phí về 0, lãi vào 421, bút toán cân | p35 | UAT-35 |
| AC-35.2 | **Cho** thuế suất 20% và chọn ghi nhận TNDN **khi** kết chuyển **thì** có Nợ 821 / Có 3334 bằng 20% lãi, lãi sau thuế vào 421 | p45 | UAT-36 |
| AC-35.3 | **Cho** thuế suất 101% **khi** lưu cài đặt **thì** bị từ chối | p45 | UAT-36 |
| AC-35.4 | **Cho** kết chuyển chạy lần hai cùng ngày **thì** không tạo bút toán trùng | p35 | UAT-35 |
| AC-36.1 | **Cho** tháng liền sau tháng đã đóng **khi** đóng tháng **thì** chứng từ trong tháng bị khóa và tồn cuối kỳ được chụp | p14, p23 | UAT-37 |
| AC-36.2 | **Cho** tháng không liền kề **khi** đóng **thì** bị từ chối | p14 | UAT-37 |
| AC-37.1 | **Cho** hóa đơn đầu ra và đầu vào trong kỳ **khi** lập tờ khai **thì** thuế phải nộp = đầu ra − đầu vào được khấu trừ, tách theo thuế suất | p19, p23 | UAT-38 |

## US-40 – US-42 Lương
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-40.1 | **Cho** nhân viên **khi** chấm công đi làm, nửa ngày, phép, lễ, vắng, tăng ca **thì** tổng hợp công tháng đúng | p33 | UAT-39 |
| AC-41.1 | **Cho** thu nhập tính thuế ≤ 0 **thì** thuế TNCN bằng 0 | unit | UAT-40 |
| AC-41.2 | **Cho** thu nhập tính thuế vượt các bậc **thì** thuế tính lũy tiến từng bậc đúng biểu | unit, p18 | UAT-40 |
| AC-41.3 | **Cho** bảng lương đã ghi sổ **thì** có Nợ 642 / Có 334, 3383, 3335 và cân | p18, p33 | UAT-41 |
| AC-42.1 | **Cho** biểu thuế thay đổi sau ngày hiệu lực **khi** mở bảng lương tháng cũ **thì** số liệu giữ nguyên | p18 | UAT-42 |

## US-50 – US-55 Báo cáo, hệ thống
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-50.1 | **Cho** người có quyền **khi** mở bảng điều khiển **thì** thấy các biểu đồ SVG kèm chú thích khi rê chuột | p44 | UAT-43 |
| AC-50.2 | **Cho** người không có quyền giá vốn **thì** không thấy biểu đồ giá trị tồn kho | p44 | UAT-43 |
| AC-51.1 | **Cho** báo cáo **khi** bấm *Xuất Excel* **thì** tải được tệp | p13, p46 | UAT-44 |
| AC-51.2 | **Cho** báo cáo **khi** bấm *In / Lưu PDF* **thì** mở hộp thoại in, bản in ẩn menu và lặp tiêu đề cột | p46 | UAT-44 |
| AC-52.1 | **Cho** người quản trị **khi** sao lưu rồi khôi phục **thì** dữ liệu trở lại đúng thời điểm sao lưu | p26 | UAT-45 |
| AC-52.2 | **Cho** tệp sao lưu bị sửa độc hại **khi** khôi phục **thì** bị từ chối, dữ liệu không đổi | p26 | UAT-45 |
| AC-53.1 | **Cho** tệp nhập có 1 dòng lỗi **khi** tải lên **thì** không ghi dòng nào và có báo lỗi theo dòng | p25 | UAT-46 |
| AC-54.1 | **Cho** thao tác tạo/sửa/xóa **thì** nhật ký ghi người, thời điểm, nội dung | p13 | UAT-47 |
| AC-55.1 | **Cho** từ khóa **khi** tìm nhanh **thì** trả kết quả từ các phân hệ người dùng có quyền xem | p36 | UAT-48 |

## Tiêu chí phi chức năng
| ID | Tiêu chí | Tự động | UAT |
|---|---|---|---|
| AC-NF.1 | Mọi POST thiếu token CSRF trả 419 | p6 | UAT-49 |
| AC-NF.2 | Chuỗi `<script>` nhập vào trường văn bản được hiển thị dạng chữ, không thực thi | p37 | UAT-50 |
| AC-NF.3 | Tệp `.php` trong thư mục mã nguồn, nhật ký, sao lưu không truy cập trực tiếp được | p6 | UAT-51 |
| AC-NF.4 | Khi bật HTTPS bắt buộc, truy cập HTTP bị chuyển 301 | p43 | UAT-52 |
