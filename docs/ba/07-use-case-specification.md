# 07. Use Case Specification – Đặc tả chức năng

Mỗi use case gồm: tác nhân, điều kiện trước/sau, luồng chính, luồng thay thế/ngoại lệ, quy tắc nghiệp vụ (BR). Mã kiểm thử tham chiếu `docs/kiem-thu.md`.

---
## UC-01. Đăng nhập
| Mục | Nội dung |
|---|---|
| Tác nhân | Mọi người dùng công ty |
| Điều kiện trước | Công ty đã được duyệt và còn hạn dùng; tài khoản đang hoạt động |
| Điều kiện sau | Phiên đăng nhập mở; menu chỉ hiện chức năng được phép |
| Luồng chính | 1. Nhập mã công ty, tên đăng nhập, mật khẩu. 2. Hệ thống kiểm tra IP không bị chặn. 3. Kiểm tra mật khẩu (bcrypt). 4. Đổi mã phiên. 5. Nếu cờ "phải đổi mật khẩu" bật thì chuyển sang đổi mật khẩu. 6. Vào bảng điều khiển |
| Luồng thay thế | A1. Sai mật khẩu: tăng bộ đếm, báo lỗi chung (không lộ tài khoản có tồn tại hay không) |
| Ngoại lệ | E1. Sai 5 lần: khóa tài khoản 15 phút. E2. Quá 20 lần sai từ một IP trong 15 phút: trả 429 cho mọi lần đăng nhập từ IP đó. E3. Công ty hết hạn/bị khóa: từ chối. E4. Không hoạt động 120 phút: hết phiên |
| Quy tắc | BR-05; khu công ty và khu quản trị hệ thống có phiên tách biệt |
| Kiểm thử | p2, p5, p6, p41 |

---
## UC-02. Lập và xác nhận đơn hàng bán
| Mục | Nội dung |
|---|---|
| Tác nhân | Kinh doanh |
| Điều kiện trước | Có quyền `don_hang_khach.tao`; khách hàng và mặt hàng đã có |
| Điều kiện sau | Đơn ở trạng thái `dang_xu_ly`; tồn được giữ; công nợ và doanh thu được ghi |
| Luồng chính | 1. Chọn khách hàng. 2. Thêm dòng hàng: hệ thống tự điền giá theo bảng giá phù hợp nhất (khách riêng, nhóm khách, số lượng, hiệu lực). 3. Chọn tiền tệ (nếu ngoại tệ, ghi tỷ giá lúc lập). 4. Lưu nháp (`nhap`). 5. Xác nhận. 6. Hệ thống kiểm tra hạn mức công nợ. 7. Giữ hàng, ghi công nợ, hạch toán Nợ 131 / Có 511, 3331 |
| Luồng thay thế | A1. Hủy đơn nháp hoặc đang xử lý → `da_huy`, nhả hàng giữ. A2. Sửa đơn nháp |
| Ngoại lệ | E1. Vượt hạn mức: tùy cài đặt công ty *chỉ cảnh báo* hoặc *chặn không cho ghi sổ*. E2. Số lượng, giá bất hợp lý (âm, quá lớn) bị từ chối. E3. Hai người sửa cùng lúc: người lưu sau nhận báo xung đột (khóa lạc quan). E4. Bản ghi của người khác với vai trò "của mình": không thấy (404) |
| Quy tắc | BR-21, BR-22, BR-26, NF-01 |
| Kiểm thử | p9, p20, p37 |

---
## UC-03. Xuất kho bán hàng
| Mục | Nội dung |
|---|---|
| Tác nhân | Thủ kho |
| Điều kiện trước | Đơn ở `dang_xu_ly` hoặc `da_san_xuat_xong`; có quyền `phieu_xuat_kho.tao`, `.ghi_so` |
| Điều kiện sau | Tồn giảm; giá vốn được tính; bút toán Nợ 632 / Có 156; đơn sang `da_giao_hang` khi xuất đủ |
| Luồng chính | 1. Tạo phiếu xuất từ đơn. 2. Chọn kho, nhập số lượng thực giao (tra nhanh tồn trên biểu mẫu). 3. Ghi sổ. 4. Hệ thống trừ tồn theo giá vốn bình quân, ghi sổ kho, hạch toán giá vốn |
| Ngoại lệ | E1. Xuất quá tồn khả dụng (tồn trừ phần giữ cho đơn khác): từ chối, trừ khi bật "cho phép tồn âm". E2. Kỳ đã đóng tháng: không ghi sổ được. E3. Bỏ ghi sổ: tồn và sổ cái đảo ngược |
| Quy tắc | BR-23, BR-41, BR-42 |
| Kiểm thử | p14, p37, p42 |

---
## UC-04. Lập phiếu thu từ khách hàng
| Mục | Nội dung |
|---|---|
| Tác nhân | Kế toán |
| Điều kiện trước | Có quyền `phieu_thu_chi.tao`; quỹ tồn tại |
| Điều kiện sau | Quỹ tăng; công nợ khách giảm; bút toán Nợ 111/112 / Có 131 |
| Luồng chính | 1. Chọn loại *Thu*, đối tác, quỹ, số tiền, đơn liên quan. 2. Ghi sổ. 3. Hệ thống giảm công nợ, tăng quỹ, hạch toán |
| Luồng thay thế | A1. Thu bằng ngoại tệ ở tỷ giá khác lúc lập đơn: công nợ giảm theo giá trị gốc; phần chênh hạch toán 515 (lãi) hoặc 635 (lỗ). A2. Thu khác (không công nợ): Có 711 |
| Ngoại lệ | E1. Số tiền ≤ 0 hoặc số đã thu vượt tổng giá trị đơn: từ chối. E2. Khi đã giao đủ và thu đủ, đơn tự chuyển `hoan_tat` |
| Quy tắc | BR-50, BR-52 |
| Kiểm thử | p9, p29, p31 |

---
## UC-05. Lập phiếu chi trả nhà cung cấp
| Mục | Nội dung |
|---|---|
| Tác nhân | Kế toán |
| Điều kiện trước | Có hóa đơn nhận hàng đã ghi sổ; quyền `phieu_thu_chi.ghi_so` |
| Điều kiện sau | Quỹ giảm; công nợ phải trả giảm; Nợ 331 / Có 111/112 |
| Luồng chính | 1. Chọn nhà cung cấp, quỹ, số tiền. 2. Ghi sổ. 3. Hệ thống giảm công nợ, giảm quỹ |
| Ngoại lệ | E1. **Số dư quỹ không đủ**: không ghi sổ được (quỹ không âm). E2. Số tiền trả vượt tổng giá trị đơn đặt: từ chối |
| Quy tắc | BR-50 |
| Kiểm thử | p9, p10 |

---
## UC-06. Nhận hàng nhà cung cấp và phân bổ chi phí bổ sung
| Mục | Nội dung |
|---|---|
| Tác nhân | Mua hàng, Thủ kho, Kế toán |
| Điều kiện trước | Có đơn đặt NCC đã xác nhận (hoặc lập hóa đơn trực tiếp) |
| Điều kiện sau | Tồn kho tăng; công nợ phải trả tăng; giá vốn nhập được cập nhật |
| Luồng chính | 1. Lập hóa đơn nhận hàng từ đơn. 2. Ghi sổ: Nợ 156, 133 / Có 331; nhập kho. 3. Lập *chi phí bổ sung* (vận chuyển, bốc xếp), chọn phân bổ theo giá trị hoặc số lượng. 4. Ghi sổ: giá vốn mặt hàng tăng (Nợ 156 / Có 642) |
| Ngoại lệ | E1. Hết tồn của hàng cần phân bổ: không ghi sổ chi phí. E2. Bỏ ghi sổ hóa đơn gốc khi đã có chi phí bổ sung gắn vào: bị chặn |
| Quy tắc | BR-31, BR-32 |
| Kiểm thử | p9, p22, p42 |

---
## UC-07. Kiểm kê và chuyển kho
| Mục | Nội dung |
|---|---|
| Tác nhân | Thủ kho |
| Điều kiện sau | Tồn khớp thực tế; chênh lệch được ghi nhận (thừa Có 711, thiếu Nợ 811); chuyển kho giữ giá vốn |
| Luồng chính | Kiểm kê: 1. Tạo phiếu kiểm kê, nhập số thực tế. 2. Hệ thống tính chênh lệch so với sổ sách. 3. Ghi sổ điều chỉnh tồn. Chuyển kho: 1. Chọn kho đi, kho đến, hàng, số lượng. 2. Ghi sổ: xuất kho A, nhập kho B cùng giá vốn |
| Ngoại lệ | E1. Chuyển quá tồn: từ chối. E2. Kiểm kê không được lấy mất hàng đã giữ cho đơn |
| Quy tắc | BR-40, BR-41, BR-42 |
| Kiểm thử | p11, p14, p40 |

---
## UC-08. Lập bảng lương
| Mục | Nội dung |
|---|---|
| Tác nhân | Kế toán, Nhân sự |
| Điều kiện trước | Đã chấm công tháng; hồ sơ nhân viên có lương cơ bản, người phụ thuộc |
| Điều kiện sau | Bảng lương ghi sổ: Nợ 642 / Có 334, 3383, 3335; có phiếu lương từng người |
| Luồng chính | 1. Chọn tháng. 2. Hệ thống tổng hợp công, tăng ca. 3. Tính thu nhập, BHXH người lao động, giảm trừ gia cảnh (bản thân + người phụ thuộc), thuế TNCN lũy tiến. 4. Kiểm tra, ghi sổ. 5. In phiếu lương |
| Quy tắc | Biểu thuế và thông số chọn theo ngày hiệu lực; chụp lại trên bảng lương nên bảng cũ không đổi khi quy định đổi |
| Ngoại lệ | E1. Thiếu chấm công hoặc hồ sơ: cảnh báo. E2. Tháng đã đóng: không sửa |
| Quy tắc nghiệp vụ | BR-72, BR-73 |
| Kiểm thử | p18, p33, unit |

---
## UC-09. Kết chuyển và đóng tháng
| Mục | Nội dung |
|---|---|
| Tác nhân | Kế toán (quyền `dong`) |
| Điều kiện trước | Mọi chứng từ tháng đã ghi sổ; tháng cần đóng là tháng liền sau tháng đã đóng, trước tháng hiện tại |
| Điều kiện sau | Doanh thu, chi phí về 0; lãi lỗ chuyển vào 421; tồn cuối kỳ và thông số lương được chụp; chứng từ kỳ khóa |
| Luồng chính | 1. Chạy đối chiếu kho – sổ cái 156. 2. Kết chuyển cuối kỳ: hệ thống tạo bút toán nhập tay đưa tài khoản doanh thu, chi phí về 0, ghi lãi lỗ vào 421. 3. Tùy chọn *ghi nhận thuế TNDN tạm tính* (khi có lãi): Nợ 821 / Có 3334, chỉ lãi sau thuế vào 421. 4. Đóng tháng |
| Ngoại lệ | E1. Đóng tháng không liên tiếp: từ chối. E2. Ngày tương lai: không tạo. E3. Chạy lại không tạo bút toán trùng |
| Quy tắc | BR-44, BR-63, BR-64 |
| Kiểm thử | p14, p23, p35, p45 |

---
## UC-10. Quản lý vai trò và phân quyền
| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị công ty |
| Điều kiện sau | Người dùng chỉ thao tác trong quyền và phạm vi được gán |
| Luồng chính | 1. Mở *Vai trò*. 2. Tạo vai trò hoặc sửa 1 trong 6 vai trò mặc định. 3. Tick quyền theo phân hệ và hành động. 4. Chọn phạm vi dữ liệu (của mình / chi nhánh / tất cả). 5. Gán người dùng cho vai trò và chi nhánh |
| Ngoại lệ | E1. Vai trò *Quản trị công ty* không sửa hoặc xóa được. E2. Xóa vai trò đang có người dùng: chặn, phải chuyển họ sang vai trò khác trước. E3. Truy cập trái quyền: 403 |
| Quy tắc | BR-03, BR-04 |
| Kiểm thử | p2, p4, p6 |

---
## UC-11. Sao lưu và khôi phục
| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị công ty |
| Luồng chính | Sao lưu: tạo tệp nén `.sql.gz` thủ công hoặc tự động theo lịch. Khôi phục: tải tệp lên, hệ thống kiểm tra cấu trúc rồi khôi phục |
| Ngoại lệ | E1. Tệp độc hoặc sai cấu trúc: từ chối, không ghi gì |
| Kiểm thử | p26, p28 |

---
## UC-12. Nhập dữ liệu từ Excel/CSV
| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị công ty, Kế toán |
| Luồng chính | 1. Tải mẫu. 2. Điền khách hàng, mặt hàng, tồn đầu kỳ hoặc công nợ đầu kỳ. 3. Tải lên: hệ thống kiểm tra toàn bộ trước khi ghi. 4. Ghi |
| Ngoại lệ | E1. Có dòng lỗi: **không ghi gì**, trả tệp lỗi chỉ rõ dòng và lý do |
| Kiểm thử | p25 |

---
## UC-13. Xem báo cáo, xuất Excel, in/lưu PDF
| Mục | Nội dung |
|---|---|
| Tác nhân | Kế toán, Giám đốc, theo quyền `bao_cao.xem`, `bao_cao.xuat` |
| Luồng chính | 1. Chọn báo cáo, lọc kỳ, kho, tài khoản. 2. Xem bảng. 3. *Xuất Excel* tải tệp. 4. *In / Lưu PDF* mở hộp thoại in (A4 ngang, lặp tiêu đề cột) |
| Ngoại lệ | E1. Thiếu quyền xuất: không thấy nút Xuất Excel. E2. Báo cáo giá vốn cần thêm quyền `bao_cao_gia_von.xem` |
| Kiểm thử | p13, p30, p44, p46 |

---
## UC-14. Duyệt công ty đăng ký (khu quản trị hệ thống)
| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị hệ thống |
| Luồng chính | 1. Xem danh sách công ty chờ duyệt. 2. Duyệt hoặc từ chối. 3. Gán gói dịch vụ, đặt hạn dùng. 4. Hệ thống khởi tạo 6 vai trò và hệ thống tài khoản |
| Ngoại lệ | E1. Công ty hết hạn hoặc bị khóa: người dùng không đăng nhập được |
| Kiểm thử | p5 |
