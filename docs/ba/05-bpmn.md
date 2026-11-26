# 05. Sơ đồ quy trình nghiệp vụ (BPMN)

Các sơ đồ vẽ theo ký pháp BPMN (làn bơi = vai trò, hình thoi = cổng quyết định, hình tròn = bắt đầu/kết thúc) bằng Mermaid để hiển thị ngay trên GitHub. Đây là mô hình BPMN mức nghiệp vụ; nếu cần tệp `.bpmn` chuẩn 2.0 để mở bằng bpmn.io hoặc Camunda, có thể chuyển từ các sơ đồ này.

Quy ước: `((...))` sự kiện; `{...}` cổng quyết định; `[...]` tác vụ; `[(...)]` kho dữ liệu.

## BPMN-01. Bán hàng đến thu tiền (Order-to-Cash)
```mermaid
flowchart LR
    S((Khách đặt hàng))
    subgraph KD[Kinh doanh]
        A[Lập đơn hàng, giá lấy từ bảng giá]
        B[Xác nhận đơn]
    end
    subgraph HT[Hệ thống]
        C{Vượt hạn mức công nợ?}
        D[Giữ hàng, ghi công nợ, hạch toán Nợ 131 / Có 511, 3331]
    end
    subgraph TK[Thủ kho]
        E{Đủ tồn?}
        F[Lập phiếu xuất kho: trừ tồn, tính giá vốn]
    end
    subgraph KT[Kế toán]
        G[Phát hành hóa đơn GTGT]
        H[Lập phiếu thu]
        I{Giao đủ và thu đủ?}
    end
    Z((Hoàn tất))
    S --> A --> B --> C
    C -- Có --> A
    C -- Không --> D --> E
    E -- Không --> E1[Chờ nhập hàng / đề xuất mua] --> E
    E -- Có --> F --> G --> H --> I
    I -- Chưa --> H
    I -- Rồi --> Z
```

## BPMN-02. Mua hàng đến thanh toán (Procure-to-Pay)
```mermaid
flowchart LR
    S((Tồn dưới mức tối thiểu))
    subgraph MH[Mua hàng]
        A[Xem đề xuất mua]
        B[Lập đơn đặt nhà cung cấp]
        C[Xác nhận đơn]
    end
    subgraph NCC[Nhà cung cấp]
        D[Giao hàng]
    end
    subgraph TK[Thủ kho]
        E[Nhận hàng, lập hóa đơn nhận hàng]
        F{Hàng đạt?}
        G[Trả lại hàng nhà cung cấp]
    end
    subgraph KT[Kế toán]
        H[Ghi sổ: Nợ 156, 133 / Có 331]
        I[Ghi nhận chi phí bổ sung, phân bổ vào giá vốn]
        J[Lập phiếu chi trả nhà cung cấp, quỹ không âm]
    end
    Z((Hoàn tất))
    S --> A --> B --> C --> D --> E --> F
    F -- Không --> G --> E
    F -- Có --> H --> I --> J --> Z
```

## BPMN-03. Sản xuất
```mermaid
flowchart LR
    S((Có nhu cầu sản xuất))
    subgraph SX[Quản lý sản xuất]
        A[Chọn định mức, lập lệnh sản xuất]
        B{Đủ nguyên liệu?}
    end
    subgraph HT[Hệ thống]
        C[Báo thiếu nguyên liệu]
        D[Ghi sổ lệnh: trừ nguyên liệu, nhập thành phẩm, tính giá thành]
    end
    subgraph TK[Thủ kho]
        E[Xác nhận nhập thành phẩm]
    end
    Z((Hoàn tất))
    S --> A --> B
    B -- Không --> C --> A
    B -- Có --> D --> E --> Z
```

## BPMN-04. Chấm công, lương và nộp thuế
```mermaid
flowchart LR
    S((Hết tháng))
    subgraph NS[Nhân sự]
        A[Chấm công theo ngày, tăng ca, phép]
        B[Tổng hợp công]
    end
    subgraph HT[Hệ thống]
        C[Tính bảng lương: BHXH, giảm trừ gia cảnh, TNCN lũy tiến]
    end
    subgraph KT[Kế toán]
        D{Kiểm tra bảng lương}
        E[Ghi sổ: Nợ 642 / Có 334, 3383, 3335]
        F[Phiếu chi trả lương]
        G[Nộp thuế TNCN và BHXH]
    end
    Z((Hoàn tất))
    S --> A --> B --> C --> D
    D -- Sai --> C
    D -- Đúng --> E --> F --> G --> Z
```

## BPMN-05. Đóng tháng và khóa sổ
```mermaid
flowchart LR
    S((Cuối tháng))
    subgraph KT[Kế toán]
        A[Đối chiếu kho và sổ cái 156]
        B{Chênh lệch bằng 0?}
        C[Điều tra, sửa chứng từ hoặc bút toán]
        D[Kết chuyển lãi lỗ, tùy chọn ghi nhận thuế TNDN tạm tính]
        E[Đóng tháng]
    end
    subgraph HT[Hệ thống]
        F[Chụp tồn cuối kỳ và thông số lương]
        G[Khóa chứng từ của tháng]
    end
    Z((Kỳ đã khóa))
    S --> A --> B
    B -- Không --> C --> A
    B -- Có --> D --> E --> F --> G --> Z
```

## BPMN-06. Công ty mới đăng ký
```mermaid
flowchart LR
    S((Công ty đăng ký))
    subgraph CT[Công ty]
        A[Điền thông tin, tạo tài khoản quản trị]
    end
    subgraph QT[Quản trị hệ thống]
        B{Duyệt?}
        C[Gán gói dịch vụ, đặt hạn dùng]
        D[Từ chối]
    end
    subgraph HT[Hệ thống]
        E[Tạo 6 vai trò, hệ thống tài khoản, danh mục mặc định]
        F[Chặn đăng nhập khi hết hạn]
    end
    Z((Công ty hoạt động))
    S --> A --> B
    B -- Không --> D
    B -- Có --> C --> E --> Z
    Z -.-> F
```
