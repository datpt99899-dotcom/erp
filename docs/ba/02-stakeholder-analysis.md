# 02. Stakeholder Analysis – Phân tích các bên liên quan

## 1. Danh sách
| ID | Bên liên quan | Vai trò với hệ thống | Mối quan tâm chính | Ảnh hưởng | Quan tâm |
|---|---|---|---|---|---|
| S1 | Chủ doanh nghiệp / Giám đốc | Người phê duyệt, người xem báo cáo | Lãi lỗ, dòng tiền, công nợ, kiểm soát rủi ro | Cao | Cao |
| S2 | Kế toán | Người dùng chính | Hạch toán đúng, khớp kho, khóa sổ, thuế | Cao | Cao |
| S3 | Nhân viên kinh doanh | Người dùng thường xuyên | Báo giá nhanh, theo dõi khách, hoa hồng/đơn của mình | Trung bình | Cao |
| S4 | Nhân viên mua hàng | Người dùng | Đề xuất mua, theo dõi nhà cung cấp | Trung bình | Cao |
| S5 | Thủ kho | Người dùng | Nhập, xuất, chuyển, kiểm kê chính xác | Trung bình | Cao |
| S6 | Nhân sự / Kế toán lương | Người dùng | Chấm công, bảng lương, bảo hiểm, thuế TNCN | Trung bình | Cao |
| S7 | Quản lý sản xuất | Người dùng | Định mức, lệnh sản xuất, thiếu nguyên liệu | Trung bình | Trung bình |
| S8 | Quản trị công ty (IT nội bộ) | Cấu hình, phân quyền, sao lưu | Bảo mật, vai trò, nhật ký, sao lưu | Cao | Cao |
| S9 | Quản trị hệ thống (nhà cung cấp) | Duyệt công ty đăng ký, gói dịch vụ, hạn dùng | Vận hành đa công ty, doanh thu dịch vụ | Cao | Trung bình |
| S10 | Khách hàng của công ty | Bên ngoài, nhận chứng từ in | Hóa đơn, công nợ đúng | Thấp | Thấp |
| S11 | Nhà cung cấp | Bên ngoài | Đơn đặt hàng, thanh toán đúng hạn | Thấp | Thấp |
| S12 | Cơ quan thuế, bảo hiểm | Bên ngoài (tuân thủ) | Tờ khai GTGT, TNCN, TNDN đúng quy định | Cao | Trung bình |
| S13 | Kiểm toán / thanh tra | Bên ngoài | Nhật ký, truy vết, sổ sách khớp | Trung bình | Thấp |
| S14 | Nhà phát triển / bảo trì | Nội bộ | Mã dễ bảo trì, tài liệu, kiểm thử | Cao | Cao |

## 2. Ma trận ảnh hưởng – quan tâm
```mermaid
quadrantChart
    title Ma trận bên liên quan
    x-axis Quan tâm thấp --> Quan tâm cao
    y-axis Ảnh hưởng thấp --> Ảnh hưởng cao
    quadrant-1 Quản lý chặt
    quadrant-2 Giữ hài lòng
    quadrant-3 Theo dõi
    quadrant-4 Thông tin thường xuyên
    Giam doc: [0.9, 0.9]
    Ke toan: [0.9, 0.85]
    Quan tri cong ty: [0.8, 0.8]
    Phat trien: [0.85, 0.75]
    Co quan thue: [0.5, 0.8]
    Quan tri he thong: [0.45, 0.78]
    Kinh doanh: [0.85, 0.5]
    Mua hang: [0.8, 0.45]
    Thu kho: [0.85, 0.45]
    Nhan su: [0.8, 0.5]
    San xuat: [0.55, 0.45]
    Khach hang: [0.2, 0.2]
    Nha cung cap: [0.2, 0.2]
    Kiem toan: [0.25, 0.5]
```

## 3. Ánh xạ bên liên quan → vai trò trong hệ thống
| Bên liên quan | Vai trò hệ thống | Phạm vi dữ liệu |
|---|---|---|
| Chủ DN, Giám đốc | Giám đốc | Tất cả |
| Quản trị công ty | Quản trị công ty (không sửa/xóa được) | Tất cả |
| Kế toán, Nhân sự lương | Kế toán | Tất cả |
| Nhân viên kinh doanh | Kinh doanh | Của mình |
| Mua hàng | Mua hàng | Chi nhánh |
| Thủ kho | Thủ kho | Chi nhánh |
| Quản trị hệ thống | Khu quản trị riêng (đăng nhập tách biệt) | Toàn hệ thống |

## 4. Kế hoạch giao tiếp
| Bên | Hình thức | Tần suất |
|---|---|---|
| Giám đốc | Dashboard, báo cáo KQKD, tuổi nợ | Hằng ngày/tuần |
| Kế toán | Họp đối chiếu kho – sổ cái, khóa sổ | Cuối tháng |
| Người dùng nghiệp vụ | Hướng dẫn sử dụng, UAT | Mỗi đợt phát hành |
| Quản trị | Nhật ký, sao lưu, thông báo hệ thống | Liên tục |
