<?php
declare(strict_types=1);

/** Dữ liệu gốc cho bộ dữ liệu mẫu: Công ty TNHH Thương mại Lộc Việt - phân phối văn phòng phẩm, thiết bị văn phòng, vật tư in. */

const NGAY_BAT_DAU = '2026-07-01';
const HE_SO_GIA_BAN = 1.08;
const HE_SO_LUONG = 0.7;

function lam_tron_gia(float $g): float
{
    return $g >= 20000 ? round($g / 1000) * 1000 : round($g / 500) * 500;
}

function nhom_mat_hang(): array
{
    return [['GIAY', 'Giấy và sổ ghi chép'], ['BUT', 'Bút viết'], ['TBVP', 'Thiết bị văn phòng'], ['PKMT', 'Phụ kiện máy tính'], ['MUC', 'Mực in và vật tư in'], ['TAP', 'Tạp phẩm văn phòng'], ['DV', 'Dịch vụ']];
}

/** [mã, tên, nhóm, đơn vị(mã), giá mua, giá bán, thuế(mã), tồn tối thiểu, nhu cầu bán/ngày toàn công ty, nhà cung cấp(mã)] */
function mat_hang(): array
{
    return [
        ['GIAY-A4-70', 'Giấy A4 Double A 70gsm (500 tờ)', 'GIAY', 'ram', 62000, 78000, '8', 150, 18, 'NCC01'],
        ['GIAY-A4-80', 'Giấy A4 Double A 80gsm (500 tờ)', 'GIAY', 'ram', 72000, 92000, '8', 120, 14, 'NCC01'],
        ['GIAY-A3-70', 'Giấy A3 IK Plus 70gsm (500 tờ)', 'GIAY', 'ram', 138000, 168000, '8', 30, 2.5, 'NCC01'],
        ['GIAY-NOTE', 'Giấy ghi chú Pronoti 3x3 (xấp)', 'GIAY', 'cai', 4500, 7500, '8', 200, 12, 'NCC01'],
        ['GIAY-NHIET', 'Giấy in nhiệt K80 (cuộn)', 'GIAY', 'cuon', 11000, 17000, '8', 200, 9, 'NCC01'],
        ['SO-LOXO-A5', 'Sổ lò xo A5 200 trang', 'GIAY', 'cai', 14000, 25000, '8', 100, 5, 'NCC01'],
        ['BUT-BI-027', 'Bút bi Thiên Long TL-027 (hộp 20 cây)', 'BUT', 'hop', 42000, 68000, '8', 60, 6, 'NCC01'],
        ['BUT-GEL-08', 'Bút gel Thiên Long GEL-08 (hộp 12 cây)', 'BUT', 'hop', 48000, 79000, '8', 40, 3.5, 'NCC01'],
        ['BUT-LD-PM09', 'Bút lông dầu Thiên Long PM-09 (hộp 10 cây)', 'BUT', 'hop', 52000, 86000, '8', 30, 2.2, 'NCC01'],
        ['BUT-DQ-STB', 'Bút dạ quang Stabilo Boss (hộp 10 cây)', 'BUT', 'hop', 95000, 152000, '8', 20, 1.5, 'NCC01'],
        ['BUT-CHI-2B', 'Bút chì gỗ 2B Điểm 10 (hộp 12 cây)', 'BUT', 'hop', 28000, 46000, '8', 30, 2, 'NCC01'],
        ['BUT-LB-WB03', 'Bút lông bảng Thiên Long WB-03 (hộp 10 cây)', 'BUT', 'hop', 62000, 99000, '8', 25, 2, 'NCC01'],
        ['DAP-GHIM-KW', 'Dập ghim KW-Trio 50SA', 'TBVP', 'cai', 85000, 136000, '10', 20, 1.2, 'NCC02'],
        ['GHIM-BAM-10', 'Ghim bấm số 10 (hộp)', 'TBVP', 'hop', 3200, 6000, '10', 300, 14, 'NCC02'],
        ['KEP-GIAY-32', 'Kẹp giấy 32mm (hộp 12 cái)', 'TBVP', 'hop', 9000, 16000, '10', 80, 4, 'NCC02'],
        ['FILE-CONG-7', 'File còng Plus 7cm', 'TBVP', 'cai', 28000, 47000, '10', 60, 4, 'NCC02'],
        ['BANG-TRANG', 'Bảng trắng treo tường 80x120cm', 'TBVP', 'cai', 380000, 595000, '10', 8, 0.5, 'NCC02'],
        ['MAY-HUY-PS500', 'Máy hủy giấy Silicon PS-500C', 'TBVP', 'cai', 2900000, 3950000, '10', 4, 0.22, 'NCC02'],
        ['MAY-TINH-CASIO', 'Máy tính Casio FX-580VN X', 'TBVP', 'cai', 520000, 695000, '10', 15, 0.8, 'NCC02'],
        ['MAY-DEM-MC2200', 'Máy đếm tiền Silicon MC-2200', 'TBVP', 'cai', 3200000, 4550000, '10', 3, 0.12, 'NCC02'],
        ['MAY-IN-XP160', 'Máy in hóa đơn nhiệt Xprinter XP-N160II', 'TBVP', 'cai', 1650000, 2350000, '10', 6, 0.35, 'NCC03'],
        ['CHUOT-B175', 'Chuột không dây Logitech B175', 'PKMT', 'cai', 175000, 259000, '10', 20, 1.6, 'NCC03'],
        ['BANPHIM-K120', 'Bàn phím có dây Logitech K120', 'PKMT', 'cai', 195000, 285000, '10', 15, 1.1, 'NCC03'],
        ['USB-KING-32', 'USB Kingston DataTraveler 32GB', 'PKMT', 'cai', 85000, 137000, '10', 25, 1.8, 'NCC03'],
        ['OCUNG-WD-1TB', 'Ổ cứng di động WD Elements 1TB', 'PKMT', 'cai', 1150000, 1560000, '10', 6, 0.4, 'NCC03'],
        ['CAP-HDMI-15', 'Cáp HDMI 1.5m', 'PKMT', 'cai', 35000, 76000, '10', 25, 1.4, 'NCC03'],
        ['MUC-HP-12A', 'Hộp mực HP 12A', 'MUC', 'hop', 580000, 795000, '10', 10, 0.9, 'NCC04'],
        ['MUC-CANON-303', 'Hộp mực Canon 303', 'MUC', 'hop', 540000, 745000, '10', 10, 0.8, 'NCC04'],
        ['MUC-EPSON-664', 'Mực in phun Epson 664 (bộ 4 màu)', 'MUC', 'bo', 210000, 335000, '10', 12, 1.2, 'NCC04'],
        ['NUOC-AQUA-500', 'Nước suối Aquafina 500ml (thùng 24 chai)', 'TAP', 'thung', 98000, 129000, '8', 40, 4.5, 'NCC05'],
        ['CAPHE-G7', 'Cà phê hòa tan G7 3in1 (hộp 18 gói)', 'TAP', 'hop', 42000, 59000, '8', 40, 3, 'NCC05'],
        ['TRA-LIPTON', 'Trà Lipton nhãn vàng (hộp 25 túi)', 'TAP', 'hop', 28000, 43000, '8', 40, 2.6, 'NCC05'],
        ['DV-VANCHUYEN', 'Phí vận chuyển giao hàng', 'DV', 'cai', 0, 40000, 'kct', 0, 0, ''],
        ['DV-CAIDAT', 'Dịch vụ cài đặt thiết bị tại chỗ', 'DV', 'cai', 0, 350000, 'kct', 0, 0, ''],
    ];
}

/** [mã, tên, MST, điện thoại, email, địa chỉ, người liên hệ, chức vụ, điều khoản(mã), hạn mức, chi nhánh(1=HN,2=HCM), tốc độ trả, quy mô, chiết khấu %, nhóm] */
function khach_hang(): array
{
    return [
        ['KH001', 'Công ty CP Công nghệ Thiên Phú', '0108123456', '024 3935 1122', 'mua.hang@thienphu.example.vn', 'Số 18 Duy Tân, Cầu Giấy, Hà Nội', 'Phạm Thu Hương', 'Trưởng phòng hành chính', '30_ngay', 300000000, 1, 'tot', 3.0, 5, 'dai_ly'],
        ['KH002', 'Trường THCS Ánh Dương', '0107654321', '024 3857 6677', 'vanphong@anhduong.example.edu.vn', '45 Nguyễn Văn Cừ, Long Biên, Hà Nội', 'Lê Văn Quang', 'Kế toán', '30_ngay', 120000000, 1, 'cham', 1.5, 3, 'dai_ly'],
        ['KH003', 'Công ty TNHH Xây dựng Hòa Bình An', '0109988776', '024 3765 4433', 'ketoan@hoabinhan.example.vn', '102 Trường Chinh, Đống Đa, Hà Nội', 'Nguyễn Minh Tuấn', 'Kế toán trưởng', '45_ngay', 250000000, 1, 'qua_han', 2.0, 3, 'dai_ly'],
        ['KH004', 'Công ty CP Dược phẩm Sao Việt', '0106677889', '024 3622 8899', 'hcns@saoviet.example.vn', 'KCN Quang Minh, Mê Linh, Hà Nội', 'Đỗ Thị Lan', 'Trưởng phòng HCNS', '30_ngay', 400000000, 1, 'tot', 4.0, 5, 'dai_ly'],
        ['KH005', 'Văn phòng Luật sư Đại Nam', '0105544332', '024 3944 2211', 'lienhe@luatdainam.example.vn', '27 Lý Thường Kiệt, Hoàn Kiếm, Hà Nội', 'Trần Quốc Bảo', 'Luật sư điều hành', '15_ngay', 50000000, 1, 'tot', 0.8, 2, 'khach_le'],
        ['KH006', 'Công ty TNHH Giáo dục Tri Thức Mới', '0104433221', '024 3868 5544', 'mua.sam@trithucmoi.example.vn', '9 Nguyễn Chí Thanh, Đống Đa, Hà Nội', 'Vũ Hải Yến', 'Quản lý vận hành', '30_ngay', 150000000, 1, 'cham', 1.8, 3, 'dai_ly'],
        ['KH007', 'Nhà sách Phương Nam', '0103322110', '024 3512 7788', 'nhasach@phuongnam.example.vn', '63 Phố Huế, Hai Bà Trưng, Hà Nội', 'Hoàng Đức Thịnh', 'Chủ cửa hàng', '15_ngay', 80000000, 1, 'tot', 1.5, 8, 'dai_ly'],
        ['KH008', 'Công ty CP Logistics Bến Thành', '0312345670', '028 3822 3344', 'admin@logisticsbenthanh.example.vn', '215 Điện Biên Phủ, Quận 3, TP.HCM', 'Lý Thanh Tùng', 'Trưởng phòng hành chính', '30_ngay', 350000000, 2, 'tot', 3.0, 5, 'dai_ly'],
        ['KH009', 'Công ty TNHH Thời trang Sài Gòn Xanh', '0311223340', '028 3930 1212', 'mua.hang@saigonxanh.example.vn', '88 Nguyễn Thị Minh Khai, Quận 3, TP.HCM', 'Mai Ngọc Châu', 'Nhân viên mua hàng', '30_ngay', 120000000, 2, 'cham', 1.5, 3, 'dai_ly'],
        ['KH010', 'Phòng khám Đa khoa Hòa Hảo', '0310099880', '028 3855 6677', 'hanhchinh@hoahao.example.vn', '14 Hòa Hảo, Quận 10, TP.HCM', 'Bùi Thị Hạnh', 'Điều dưỡng trưởng', '30_ngay', 60000000, 2, 'qua_han', 1.0, 2, 'khach_le'],
        ['KH011', 'Công ty CP Phần mềm Kiến Tạo', '0313344556', '028 3636 9090', 'it@kientao.example.vn', 'Tòa Etown, Tân Bình, TP.HCM', 'Đặng Quốc Việt', 'IT Manager', '30_ngay', 220000000, 2, 'tot', 2.5, 5, 'dai_ly'],
        ['KH012', 'Công ty TNHH Nội thất An Cư', '0314455667', '028 3770 1010', 'ketoan@ancu.example.vn', '122 Phan Văn Trị, Gò Vấp, TP.HCM', 'Cao Thị Mỹ Linh', 'Kế toán', '45_ngay', 180000000, 2, 'cham', 2.0, 3, 'dai_ly'],
        ['KH013', 'Trường Mầm non Hoa Sen', '0315566778', '028 3811 2020', 'hoasen@mamnon.example.edu.vn', '31 Lê Văn Sỹ, Phú Nhuận, TP.HCM', 'Ngô Thị Thu', 'Hiệu phó', '15_ngay', 40000000, 2, 'tot', 0.7, 2, 'khach_le'],
        ['KH014', 'Cửa hàng Văn phòng phẩm Minh Châu', '0316677889', '028 3920 3030', 'minhchau@vpp.example.vn', '5 Trần Hưng Đạo, Quận 5, TP.HCM', 'Châu Minh Khoa', 'Chủ cửa hàng', 'tra_ngay', 0, 2, 'tot', 1.2, 6, 'khach_le'],
    ];
}

/** [mã, tên, MST, điện thoại, email, địa chỉ, người liên hệ, điều khoản, tốc độ trả] */
function nha_cung_cap(): array
{
    return [
        ['NCC01', 'Công ty CP Văn phòng phẩm Đại Phát', '0101234567', '024 3552 1010', 'kinhdoanh@daiphat.example.vn', 'KCN Sài Đồng B, Long Biên, Hà Nội', 'Trịnh Văn Lợi', '30_ngay', 'tot'],
        ['NCC02', 'Công ty TNHH Thiết bị Văn phòng Minh Quân', '0102345678', '024 3766 2020', 'banhang@minhquan.example.vn', '210 Nguyễn Trãi, Thanh Xuân, Hà Nội', 'Đinh Quang Minh', '30_ngay', 'tot'],
        ['NCC03', 'Công ty CP Phân phối Vi tính Hoàng Gia', '0103456789', '024 3622 3030', 'sales@hoanggia.example.vn', '76 Thái Hà, Đống Đa, Hà Nội', 'Phan Gia Huy', '15_ngay', 'tot'],
        ['NCC04', 'Công ty TNHH Mực in Nam Sơn', '0104567890', '024 3828 4040', 'muc@namson.example.vn', '15 Hào Nam, Đống Đa, Hà Nội', 'Lương Thị Hoa', '30_ngay', 'cham'],
        ['NCC05', 'Công ty TNHH Thực phẩm và Đồ uống An Khang', '0105678901', '024 3555 5050', 'dathang@ankhang.example.vn', 'KCN Thạch Thất, Hà Nội', 'Kiều Văn Thắng', 'tra_ngay', 'tot'],
    ];
}

/** [họ tên, chức vụ, chi nhánh(1/2), ngày vào, lương cơ bản, phụ cấp, phụ thuộc, đt, bảo hiểm(1/0), ngày sinh, ngân hàng, vai trò kinh doanh(0/1)] */
function nhan_vien(): array
{
    return [
        ['Nguyễn Hoàng Long', 'Giám đốc', 1, '2022-03-01', 45000000, 5000000, 2, '0903 111 001', 1, '1985-04-12', 'VCB', 0],
        ['Trần Thị Mai Anh', 'Kế toán trưởng', 1, '2022-03-01', 28000000, 3000000, 1, '0903 111 002', 1, '1988-09-23', 'VCB', 0],
        ['Lê Thu Trang', 'Kế toán tổng hợp', 1, '2023-02-15', 15000000, 1500000, 0, '0903 111 003', 1, '1994-01-30', 'TCB', 0],
        ['Phạm Văn Đức', 'Trưởng phòng kinh doanh', 1, '2022-06-01', 25000000, 3000000, 2, '0903 111 004', 1, '1987-11-05', 'VCB', 1],
        ['Hoàng Minh Quân', 'Nhân viên kinh doanh', 1, '2023-08-01', 12000000, 1000000, 0, '0903 111 005', 1, '1996-07-19', 'TCB', 1],
        ['Vũ Thị Hồng Nhung', 'Nhân viên kinh doanh', 1, '2024-01-10', 11000000, 1000000, 0, '0903 111 006', 1, '1998-03-08', 'TCB', 1],
        ['Đỗ Mạnh Cường', 'Thủ kho', 1, '2022-09-01', 11000000, 1500000, 1, '0903 111 007', 1, '1990-12-02', 'VCB', 0],
        ['Bùi Quốc Khánh', 'Nhân viên mua hàng', 1, '2023-05-01', 13000000, 1000000, 0, '0903 111 008', 1, '1995-05-27', 'VCB', 0],
        ['Ngô Văn Hải', 'Nhân viên giao hàng', 1, '2024-03-01', 9500000, 1000000, 1, '0903 111 009', 1, '1992-10-14', 'TCB', 0],
        ['Trương Đình Phong', 'Giám đốc chi nhánh TP.HCM', 2, '2023-01-01', 32000000, 4000000, 1, '0903 222 001', 1, '1986-02-17', 'VCB', 1],
        ['Lâm Thị Bích Ngọc', 'Kế toán chi nhánh', 2, '2023-04-01', 14000000, 1000000, 0, '0903 222 002', 1, '1993-06-21', 'TCB', 0],
        ['Huỳnh Tấn Phát', 'Nhân viên kinh doanh', 2, '2023-10-01', 11500000, 1000000, 0, '0903 222 003', 1, '1997-08-09', 'VCB', 1],
        ['Võ Ngọc Hân', 'Nhân viên kinh doanh', 2, '2024-05-01', 10500000, 1000000, 0, '0903 222 004', 1, '1999-12-25', 'TCB', 1],
        ['Dương Văn Tài', 'Thủ kho kiêm giao hàng', 2, '2023-06-01', 10000000, 1500000, 1, '0903 222 005', 1, '1991-09-03', 'VCB', 0],
        ['Phan Thị Cẩm Tú', 'Nhân viên hành chính (thử việc)', 2, '2026-06-15', 8000000, 500000, 0, '0903 222 006', 0, '2002-04-11', 'TCB', 0],
    ];
}
