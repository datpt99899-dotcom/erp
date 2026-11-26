# 06. Use Case Diagram – Sơ đồ chức năng hệ thống

## 1. Tác nhân (Actor)
| Actor | Mô tả |
|---|---|
| Kinh doanh | Bán hàng, CRM |
| Mua hàng | Mua hàng, nhà cung cấp |
| Thủ kho | Kho |
| Kế toán | Sổ sách, thu chi, thuế, lương |
| Nhân sự | Hồ sơ, chấm công |
| Giám đốc | Duyệt và xem báo cáo |
| Quản trị công ty | Người dùng, vai trò, cài đặt, sao lưu |
| Quản trị hệ thống | Duyệt công ty, gói dịch vụ |

## 2. Tổng quan theo phân hệ
```mermaid
flowchart LR
    KD([Kinh doanh]); MH([Mua hàng]); TK([Thủ kho]); KT([Kế toán]); NS([Nhân sự]); GD([Giám đốc]); QC([Quản trị công ty]); QH([Quản trị hệ thống])
    subgraph CRM[CRM và công việc]
        U1(Quản lý khách hàng)
        U2(Quản lý cơ hội và sự kiện)
        U3(Quản lý công việc)
    end
    subgraph BH[Bán hàng]
        U4(Lập và xác nhận đơn hàng)
        U5(Xuất kho bán hàng)
        U6(Trả lại hàng khách)
        U7(Phát hành hóa đơn GTGT)
        U8(Quản lý bảng giá)
    end
    subgraph MUA[Mua hàng]
        U9(Đề xuất mua)
        U10(Đặt hàng nhà cung cấp)
        U11(Nhận hàng và chi phí bổ sung)
        U12(Trả lại hàng nhà cung cấp)
    end
    subgraph KHO[Kho và sản xuất]
        U13(Chuyển kho)
        U14(Kiểm kê)
        U15(Xem thẻ kho, nhập xuất tồn)
        U16(Định mức và lệnh sản xuất)
    end
    subgraph TIEN[Tiền và kế toán]
        U17(Lập phiếu thu, phiếu chi)
        U18(Điều chỉnh công nợ)
        U19(Bút toán nhập tay, sổ cái)
        U20(Kết chuyển và đóng tháng)
        U21(Tờ khai và nộp thuế)
    end
    subgraph LUONG[Nhân sự và lương]
        U22(Hồ sơ nhân viên)
        U23(Chấm công)
        U24(Lập bảng lương)
    end
    subgraph BC[Báo cáo]
        U25(Xem dashboard)
        U26(Xem báo cáo, xuất Excel, in PDF)
    end
    subgraph HTH[Hệ thống]
        U27(Quản lý người dùng và vai trò)
        U28(Sao lưu và khôi phục)
        U29(Nhập dữ liệu Excel/CSV)
        U30(Duyệt công ty đăng ký)
    end
    KD --- U1 & U2 & U3 & U4 & U8 & U25
    MH --- U9 & U10 & U11 & U12
    TK --- U5 & U6 & U13 & U14 & U15 & U16
    KT --- U7 & U17 & U18 & U19 & U20 & U21 & U24 & U26
    NS --- U22 & U23 & U24
    GD --- U25 & U26
    QC --- U27 & U28 & U29
    QH --- U30
```

## 3. Quan hệ include / extend chính
```mermaid
flowchart LR
    UC1(Lập đơn hàng) -. include .-> UC2(Tra giá từ bảng giá)
    UC1 -. include .-> UC3(Kiểm tra hạn mức công nợ)
    UC4(Xuất kho bán hàng) -. include .-> UC5(Tính giá vốn bình quân)
    UC4 -. include .-> UC6(Tự hạch toán sổ cái)
    UC7(Lập phiếu thu) -. include .-> UC6
    UC7 -. extend .-> UC8(Hạch toán chênh lệch tỷ giá)
    UC9(Lập bảng lương) -. include .-> UC10(Tính thuế TNCN và BHXH)
    UC11(Kết chuyển lãi lỗ) -. extend .-> UC12(Ghi nhận thuế TNDN tạm tính)
    UC13(Mọi thao tác) -. include .-> UC14(Kiểm tra quyền và phạm vi dữ liệu)
    UC13 -. include .-> UC15(Ghi nhật ký)
```

## 4. Ma trận actor – phân hệ
| Phân hệ | KD | MH | TK | KT | NS | GD | QC |
|---|---|---|---|---|---|---|---|
| CRM, công việc | ✔ | | | | | xem | |
| Bán hàng | ✔ | | xuất kho | hóa đơn | | xem, duyệt | |
| Mua hàng | | ✔ | nhận hàng | ghi sổ | | xem | |
| Kho | | | ✔ | xem | | xem | |
| Sản xuất | | | ✔ | xem | | xem | |
| Tiền, công nợ | | | | ✔ | | xem | |
| Kế toán, thuế | | | | ✔ | | xem | |
| Nhân sự, lương | | | | ✔ | ✔ | xem | |
| Báo cáo | của mình | chi nhánh | chi nhánh | tất cả | | tất cả | |
| Hệ thống | | | | | | | ✔ |

> Ma trận mang tính điển hình theo 6 vai trò mặc định. Quyền thực tế sửa được từng hành động ở màn hình Vai trò.
