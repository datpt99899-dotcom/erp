# 11. User Story – Yêu cầu theo góc nhìn người dùng

Mẫu: **Là** <vai trò>, **tôi muốn** <việc cần làm>, **để** <giá trị nhận được>. Ưu tiên MoSCoW; điểm ước lượng theo thang Fibonacci (độ phức tạp tương đối). Tiêu chí nghiệm thu chi tiết ở [12-acceptance-criteria.md](12-acceptance-criteria.md).

## Epic E1. Truy cập và phân quyền
| ID | Câu chuyện | Ưu tiên | Điểm | BR |
|---|---|---|---|---|
| US-01 | Là nhân viên, tôi muốn đăng nhập bằng mã công ty, tên và mật khẩu, để vào làm việc an toàn | M | 3 | BR-05 |
| US-02 | Là quản trị công ty, tôi muốn tạo vai trò và tick quyền theo từng hành động, để mỗi người chỉ làm đúng phần việc của mình | M | 8 | BR-03 |
| US-03 | Là quản trị công ty, tôi muốn giới hạn nhân viên kinh doanh chỉ thấy khách và đơn của mình, để tránh lộ dữ liệu và tranh khách | M | 5 | BR-04 |
| US-04 | Là chủ doanh nghiệp, tôi muốn dữ liệu của công ty tôi hoàn toàn tách biệt khỏi công ty khác dùng chung hệ thống, để yên tâm về bí mật kinh doanh | M | 8 | BR-01 |
| US-05 | Là quản trị hệ thống, tôi muốn duyệt, khóa và đặt hạn dùng cho công ty đăng ký, để kiểm soát khách hàng của dịch vụ | M | 5 | BR-02 |

## Epic E2. Bán hàng và CRM
| ID | Câu chuyện | Ưu tiên | Điểm | BR |
|---|---|---|---|---|
| US-10 | Là nhân viên kinh doanh, tôi muốn theo dõi cơ hội bán hàng theo giai đoạn, để biết khách nào sắp chốt | S | 5 | BR-20 |
| US-11 | Là nhân viên kinh doanh, tôi muốn giá tự điền theo bảng giá của khách, để báo giá nhanh và thống nhất | M | 5 | BR-12, BR-21 |
| US-12 | Là nhân viên kinh doanh, tôi muốn lập và xác nhận đơn hàng, để giữ hàng cho khách | M | 8 | BR-21 |
| US-13 | Là giám đốc, tôi muốn hệ thống cảnh báo hoặc chặn khi khách vượt hạn mức nợ, để hạn chế nợ xấu | M | 5 | BR-22 |
| US-14 | Là thủ kho, tôi muốn xuất kho theo đơn và bị chặn khi xuất quá tồn, để không giao hàng không có | M | 5 | BR-23 |
| US-15 | Là kế toán, tôi muốn phát hành hóa đơn GTGT từ đơn đã giao, để đúng quy định thuế | M | 5 | BR-25 |
| US-16 | Là nhân viên kinh doanh, tôi muốn ghi nhận khách trả lại hàng, để doanh thu và công nợ được điều chỉnh đúng | M | 5 | BR-24 |

## Epic E3. Mua hàng và kho
| ID | Câu chuyện | Ưu tiên | Điểm | BR |
|---|---|---|---|---|
| US-20 | Là nhân viên mua hàng, tôi muốn xem danh sách hàng cần mua theo tồn tối thiểu, để không bị hết hàng | S | 5 | BR-30 |
| US-21 | Là nhân viên mua hàng, tôi muốn lập đơn đặt nhà cung cấp và nhận hàng theo đơn, để theo dõi hàng chờ về | M | 8 | BR-31 |
| US-22 | Là kế toán, tôi muốn phân bổ chi phí vận chuyển vào giá vốn, để giá vốn phản ánh đúng | S | 5 | BR-32 |
| US-23 | Là thủ kho, tôi muốn chuyển kho và kiểm kê, để tồn khớp thực tế | M | 8 | BR-40 |
| US-24 | Là thủ kho, tôi muốn xem thẻ kho và nhập xuất tồn, để đối chiếu hàng | M | 3 | BR-40 |
| US-25 | Là quản lý sản xuất, tôi muốn lập lệnh sản xuất theo định mức và biết thiếu nguyên liệu nào, để chủ động mua | S | 8 | BR-43 |

## Epic E4. Tiền, kế toán và thuế
| ID | Câu chuyện | Ưu tiên | Điểm | BR |
|---|---|---|---|---|
| US-30 | Là kế toán, tôi muốn lập phiếu thu, phiếu chi và công nợ tự cập nhật, để khỏi nhập hai lần | M | 8 | BR-50, BR-51 |
| US-31 | Là kế toán, tôi muốn quỹ không bao giờ âm, để số liệu tiền luôn hợp lý | M | 3 | BR-50 |
| US-32 | Là kế toán, tôi muốn thu tiền USD ở tỷ giá khác và hệ thống tự ghi lãi lỗ tỷ giá, để không tính tay | S | 5 | BR-52 |
| US-33 | Là kế toán, tôi muốn mọi chứng từ tự lên sổ cái cân Nợ Có, để lập báo cáo tài chính ngay | M | 13 | BR-60 |
| US-34 | Là kế toán, tôi muốn thấy kho và sổ cái 156 khớp nhau, để tin vào số liệu | S | 5 | BR-64 |
| US-35 | Là kế toán, tôi muốn kết chuyển lãi lỗ và tùy chọn ghi thuế TNDN tạm tính, để chốt kỳ nhanh | S | 5 | BR-63 |
| US-36 | Là kế toán, tôi muốn đóng tháng để không ai sửa chứng từ cũ, để số đã chốt không đổi | M | 5 | BR-44 |
| US-37 | Là kế toán, tôi muốn lập tờ khai GTGT từ hóa đơn, để nộp thuế đúng | M | 5 | BR-65 |

## Epic E5. Nhân sự và lương
| ID | Câu chuyện | Ưu tiên | Điểm | BR |
|---|---|---|---|---|
| US-40 | Là nhân sự, tôi muốn chấm công theo ngày, tăng ca, phép, để làm cơ sở tính lương | M | 5 | BR-71 |
| US-41 | Là kế toán lương, tôi muốn bảng lương tự tính BHXH, giảm trừ gia cảnh và thuế TNCN, để khỏi sai công thức | M | 13 | BR-72 |
| US-42 | Là kế toán lương, tôi muốn bảng lương cũ giữ nguyên khi quy định đổi, để tra cứu lại đúng | M | 5 | BR-73 |

## Epic E6. Báo cáo và quản trị
| ID | Câu chuyện | Ưu tiên | Điểm | BR |
|---|---|---|---|---|
| US-50 | Là giám đốc, tôi muốn dashboard biểu đồ doanh thu, thu chi và cơ cấu, để nắm tình hình trong một màn hình | S | 8 | BR-80 |
| US-51 | Là kế toán, tôi muốn xuất báo cáo ra Excel và lưu PDF, để gửi cho giám đốc và cơ quan thuế | S | 5 | BR-81 |
| US-52 | Là quản trị công ty, tôi muốn sao lưu tự động và khôi phục được, để không mất dữ liệu | M | 8 | BR-07 |
| US-53 | Là quản trị công ty, tôi muốn nhập khách hàng và tồn đầu kỳ từ Excel, để bắt đầu dùng nhanh | S | 8 | BR-08 |
| US-54 | Là chủ doanh nghiệp, tôi muốn xem nhật ký ai sửa gì, để truy vết khi có sai sót | S | 3 | BR-06 |
| US-55 | Là người dùng, tôi muốn tìm nhanh khách, đơn, mặt hàng từ một ô tìm kiếm, để đỡ mở nhiều menu | C | 3 | BR-83 |

## Tổng hợp
- 35 câu chuyện, 6 epic. Bắt buộc (M): 23; nên có (S): 11; có thể có (C): 1.
- Toàn bộ đã được hiện thực; xem trạng thái nghiệm thu ở tài liệu 14.
