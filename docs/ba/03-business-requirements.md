# 03. Business Requirements – Yêu cầu nghiệp vụ

Mức ưu tiên theo MoSCoW: **M** bắt buộc, **S** nên có, **C** có thể có. Cột *Kiểm chứng* trỏ tới bộ kiểm thử tự động (xem `docs/kiem-thu.md`).

## 1. Nền tảng và bảo mật
| ID | Yêu cầu nghiệp vụ | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-01 | Nhiều công ty dùng chung hệ thống nhưng không thấy dữ liệu của nhau | M | p3 |
| BR-02 | Công ty tự đăng ký, quản trị hệ thống duyệt, khóa, gán gói, đặt hạn dùng | M | p5 |
| BR-03 | Phân quyền theo vai trò, theo hành động (xem, tạo, sửa, xóa, ghi sổ, xuất, đóng tháng) | M | p2, p6 |
| BR-04 | Giới hạn phạm vi dữ liệu: của mình, chi nhánh, toàn công ty | M | p15, p16 |
| BR-05 | Chống dò mật khẩu: khóa tài khoản, giới hạn theo IP | M | p41 |
| BR-06 | Mọi thao tác thay đổi có nhật ký (ai, khi nào, gì) | S | p13 |
| BR-07 | Sao lưu, khôi phục, sao lưu tự động | M | p26, p28 |
| BR-08 | Nhập dữ liệu ban đầu từ Excel/CSV, tệp lỗi không ghi gì | S | p25 |

## 2. Danh mục
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-10 | Quản lý đối tác (khách, nhà cung cấp), người liên hệ, nhóm, hạn mức công nợ | M | p3 |
| BR-11 | Quản lý mặt hàng, nhóm, đơn vị tính, thuế suất, tồn tối thiểu | M | p3 |
| BR-12 | Bảng giá bán theo khách, nhóm khách, số lượng, thời hạn; bảng giá mua | S | p20 |
| BR-13 | Đa tiền tệ và tỷ giá | S | p27, p29 |
| BR-14 | Chặn xóa dữ liệu đang được dùng; trùng mã bị từ chối | M | p37 |

## 3. Bán hàng và CRM
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-20 | Quản lý cơ hội bán hàng theo giai đoạn, sự kiện chăm sóc, công việc | S | p15, p16 |
| BR-21 | Lập đơn hàng, giá tự lấy theo bảng giá, xác nhận giữ hàng | M | p9 |
| BR-22 | Cảnh báo/chặn vượt hạn mức công nợ | M | p9 |
| BR-23 | Xuất kho bán hàng trừ tồn, tính giá vốn; không xuất quá tồn | M | p14, p37 |
| BR-24 | Trả lại hàng khách: nhập lại kho, giảm doanh thu, công nợ | M | p9 |
| BR-25 | Hóa đơn GTGT đầu ra: lập, phát hành, hủy, khóa sổ | M | p21 |
| BR-26 | Trạng thái đơn tự cập nhật theo giao hàng và thu tiền | M | p9 |

## 4. Mua hàng
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-30 | Đề xuất mua theo tồn dưới mức tối thiểu, trừ hàng đang chờ nhận | S | p32 |
| BR-31 | Đơn đặt NCC, hóa đơn nhận hàng nhập kho và ghi công nợ phải trả | M | p9 |
| BR-32 | Chi phí bổ sung (vận chuyển, bốc xếp) phân bổ vào giá vốn | S | p22 |
| BR-33 | Trả lại hàng nhà cung cấp | M | p9 |

## 5. Kho và sản xuất
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-40 | Nhập, xuất, chuyển kho, kiểm kê; thẻ kho; nhập xuất tồn | M | p11, p14 |
| BR-41 | Giá vốn bình quân gia quyền; chuyển kho giữ giá vốn | M | p14, unit |
| BR-42 | Tồn kho đã giữ cho đơn đang xử lý không bị lấy mất | M | p14 |
| BR-43 | Định mức, lệnh sản xuất trừ nguyên liệu, nhập thành phẩm, giá thành | S | p17 |
| BR-44 | Đóng tháng chụp tồn cuối kỳ, khóa chứng từ | M | p14, p23 |

## 6. Tiền và công nợ
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-50 | Phiếu thu, phiếu chi nhiều quỹ; số dư quỹ không âm | M | p9, p29 |
| BR-51 | Công nợ khách và NCC, tuổi nợ, điều chỉnh có lý do | M | p10 |
| BR-52 | Chênh lệch tỷ giá hạch toán 515/635, công nợ giảm theo giá trị gốc | S | p29, unit |

## 7. Kế toán và thuế
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-60 | Tự hạch toán chứng từ vào sổ cái, bút toán cân Nợ = Có | M | p31, p42 |
| BR-61 | Bút toán nhập tay; sổ nhật ký, sổ cái, cân đối phát sinh | M | p31 |
| BR-62 | Bảng cân đối kế toán, kết quả kinh doanh | M | p34 |
| BR-63 | Kết chuyển lãi lỗ vào 421; ghi nhận thuế TNDN tạm tính tùy chọn | S | p35, p45 |
| BR-64 | Đối chiếu kho với sổ cái 156 | S | p42 |
| BR-65 | Tờ khai GTGT theo kỳ và thuế suất; nộp thuế | M | p19, p23 |

## 8. Nhân sự và lương
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-70 | Hồ sơ nhân viên, người phụ thuộc, phụ cấp | M | p18, p38 |
| BR-71 | Chấm công theo ngày, tăng ca, phép, lễ | M | p33 |
| BR-72 | Bảng lương: BHXH, giảm trừ gia cảnh, TNCN lũy tiến; ghi sổ; phiếu lương | M | p18, p33, unit |
| BR-73 | Quy định đổi theo ngày hiệu lực, bảng lương cũ giữ nguyên | M | p18 |

## 9. Báo cáo và tiện ích
| ID | Yêu cầu | Ưu tiên | Kiểm chứng |
|---|---|---|---|
| BR-80 | Dashboard biểu đồ doanh thu, thu chi, khách nổi bật, cơ cấu, tồn kho | S | p30, p44 |
| BR-81 | Báo cáo xuất Excel; in/lưu PDF | S | p13, p46 |
| BR-82 | In chứng từ | S | p12, p24 |
| BR-83 | Tìm nhanh toàn hệ thống, thông báo | C | p36 |

## 10. Yêu cầu phi chức năng ở mức nghiệp vụ
| ID | Yêu cầu |
|---|---|
| NF-01 | Hai người sửa cùng bản ghi: người lưu sau được báo xung đột, không ghi đè |
| NF-02 | Giao diện tiếng Việt, định dạng tiền và ngày kiểu Việt Nam |
| NF-03 | Dữ liệu xóa là xóa mềm, phục hồi/truy vết được |
| NF-04 | Hệ thống chạy được trên XAMPP và Docker |
