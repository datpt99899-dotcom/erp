# Cơ sở dữ liệu

88 bảng, MySQL 5.7+ / MariaDB 10.4+, bộ ký tự `utf8mb4`. Cấu trúc đầy đủ nằm ở `co_so_du_lieu/cau_truc.sql`; `co_so_du_lieu/nang_cap/` chứa các tệp nâng cấp tăng dần (002 đến 025) cho người đang dùng bản cũ.

## Quy ước

| Quy ước | Ý nghĩa |
|---|---|
| Tên | tiếng Việt không dấu, snake_case: `don_hang_khach`, `so_tien_cong_no` |
| `cong_ty_id` | có ở mọi bảng nghiệp vụ; mọi truy vấn qua `Model` đều bị giới hạn theo công ty |
| `da_xoa` | xóa mềm; dòng chi tiết xóa theo bảng cha |
| `phien_ban` | khóa lạc quan; tăng 1 mỗi lần sửa |
| `da_ghi_so` | chứng từ đã ghi sổ mới ảnh hưởng tồn kho, công nợ, sổ cái |
| `nguoi_tao_id`, `ngay_tao`, `ngay_cap_nhat` | dấu vết tạo và sửa |
| Bảng dòng | `<chứng_từ>_dong`: `don_hang_khach_dong`, `phieu_xuat_kho_dong`... |
| Tiền | `DECIMAL`, không dùng số thực dấu phẩy động |

## Nhóm bảng

| Nhóm | Bảng chính |
|---|---|
| Tổ chức, người dùng | `cong_ty`, `chi_nhanh`, `nguoi_dung`, `nguoi_dung_chi_nhanh`, `vai_tro`, `vai_tro_quyen`, `quyen`, `goi_dich_vu`, `lan_dang_ky`, `quan_tri_vien_he_thong` |
| Danh mục | `doi_tac` (khách và nhà cung cấp), `nguoi_lien_he`, `mat_hang`, `nhom_mat_hang`, `don_vi_tinh`, `kho`, `thue_suat`, `tien_te`, `ty_gia`, `dieu_khoan_thanh_toan`, `ngan_hang`, `ly_do_*`, `phan_khuc`, `nguon_khach_hang` |
| Bán hàng | `don_hang_khach(_dong)`, `phieu_xuat_kho(_dong)`, `tra_lai_hang_khach(_dong)`, `bang_gia(_dong)`, `hoa_don_gtgt(_dong)` |
| Mua hàng | `don_dat_ncc(_dong)`, `hoa_don_nhan_hang(_dong)`, `tra_lai_hang_ncc(_dong)`, `chi_phi_bo_sung(_dong)` |
| Kho | `ton_kho`, `so_kho`, `phieu_kho(_dong)`, `phieu_chuyen_kho(_dong)`, `phieu_kiem_ke(_dong)`, `ky_khoa_so`, `ky_khoa_so_ton`, `dinh_muc(_dong)`, `lenh_san_xuat(_dong)` |
| Tiền | `tai_khoan_quy`, `phieu_thu_chi`, `dieu_chinh_cong_no` |
| Kế toán | `tai_khoan_ke_toan`, `but_toan`, `but_toan_dong` |
| Nhân sự, lương, thuế | `nhan_vien`, `cham_cong`, `cau_hinh_luong`, `bang_luong(_dong)`, `nop_thue` |
| CRM, việc | `co_hoi_ban_hang`, `giai_doan_co_hoi`, `su_kien_crm`, `loai_su_kien`, `cong_viec` |
| Hệ thống | `nhat_ky`, `thong_bao`, `thong_bao_he_thong`, `lan_dang_nhap_sai`, `day_so_chung_tu`, `bo_dem_chung_tu`, `cai_dat`, `cai_dat_he_thong`, `lich_su_truy_cap` |

## Sơ đồ quan hệ: người dùng và phân quyền

```mermaid
erDiagram
    cong_ty ||--o{ chi_nhanh : "có"
    cong_ty ||--o{ nguoi_dung : "có"
    cong_ty ||--o{ vai_tro : "định nghĩa"
    vai_tro ||--o{ nguoi_dung : "gán cho"
    vai_tro ||--o{ vai_tro_quyen : "cấp"
    quyen ||--o{ vai_tro_quyen : "được cấp"
    nguoi_dung ||--o{ nguoi_dung_chi_nhanh : "làm việc ở"
    chi_nhanh ||--o{ nguoi_dung_chi_nhanh : "gồm"
    chi_nhanh ||--o{ kho : "có"
    nguoi_dung {
        bigint id PK
        bigint cong_ty_id FK
        varchar ten_dang_nhap
        varchar mat_khau_bam
        bigint vai_tro_id FK
        int so_lan_sai
        datetime khoa_den
    }
    vai_tro {
        bigint id PK
        bigint cong_ty_id FK
        varchar ma
        enum pham_vi_du_lieu
        tinyint la_quan_tri
    }
```

## Sơ đồ quan hệ: bán hàng, kho, tiền

```mermaid
erDiagram
    doi_tac ||--o{ don_hang_khach : "đặt"
    don_hang_khach ||--|{ don_hang_khach_dong : "gồm"
    mat_hang ||--o{ don_hang_khach_dong : "được bán"
    don_hang_khach ||--o{ phieu_xuat_kho : "giao bằng"
    phieu_xuat_kho ||--|{ phieu_xuat_kho_dong : "gồm"
    kho ||--o{ phieu_xuat_kho : "xuất từ"
    kho ||--o{ ton_kho : "chứa"
    mat_hang ||--o{ ton_kho : "tồn"
    phieu_xuat_kho ||--o{ so_kho : "ghi sổ"
    don_hang_khach ||--o{ phieu_thu_chi : "thu tiền"
    doi_tac ||--o{ phieu_thu_chi : "thu chi với"
    tai_khoan_quy ||--o{ phieu_thu_chi : "qua quỹ"
    don_hang_khach ||--o{ hoa_don_gtgt : "xuất hóa đơn"
    don_hang_khach ||--o{ tra_lai_hang_khach : "bị trả"
    don_hang_khach {
        bigint id PK
        bigint cong_ty_id
        varchar so
        date ngay
        bigint khach_hang_id FK
        enum trang_thai
        decimal tong_thanh_toan
        decimal ty_gia
        int phien_ban
    }
    phieu_thu_chi {
        bigint id PK
        enum loai "thu | chi"
        decimal so_tien "VND theo quỹ"
        decimal so_tien_cong_no "VND theo công nợ"
        bigint tai_khoan_id FK
        bigint ly_do_id FK
    }
    ton_kho {
        bigint kho_id PK
        bigint mat_hang_id PK
        decimal so_luong
        decimal gia_von
    }
    so_kho {
        date ngay
        varchar loai_chung_tu
        bigint chung_tu_id
        decimal so_luong
        decimal gia_von
    }
```

`ton_kho` là bảng tồn hiện tại; `so_kho` là sổ ghi mọi biến động (số lượng dương là nhập, âm là xuất) và là nguồn để báo cáo nhập xuất tồn, thẻ kho, giá vốn.

## Sơ đồ quan hệ: mua hàng

```mermaid
erDiagram
    doi_tac ||--o{ don_dat_ncc : "nhận đặt"
    don_dat_ncc ||--|{ don_dat_ncc_dong : "gồm"
    don_dat_ncc ||--o{ hoa_don_nhan_hang : "nhận hàng"
    hoa_don_nhan_hang ||--|{ hoa_don_nhan_hang_dong : "gồm"
    hoa_don_nhan_hang ||--o{ chi_phi_bo_sung : "cộng chi phí"
    hoa_don_nhan_hang ||--o{ tra_lai_hang_ncc : "bị trả"
    don_dat_ncc ||--o{ phieu_thu_chi : "thanh toán"
```

## Sơ đồ quan hệ: kế toán, lương, thuế

```mermaid
erDiagram
    tai_khoan_ke_toan ||--o{ but_toan_dong : "ghi nợ, có"
    but_toan ||--|{ but_toan_dong : "gồm"
    doi_tac ||--o{ but_toan_dong : "chi tiết đối tượng"
    nhan_vien ||--o{ cham_cong : "chấm công"
    bang_luong ||--|{ bang_luong_dong : "gồm"
    nhan_vien ||--o{ bang_luong_dong : "nhận lương"
    bang_luong ||--o{ nop_thue : "nộp TNCN, BHXH"
    nop_thue ||--o| phieu_thu_chi : "chi bằng"
    but_toan {
        bigint id PK
        varchar so
        date ngay
        varchar nguon "chứng từ sinh ra hoặc thu_cong"
        bigint nguon_id
    }
    but_toan_dong {
        bigint tai_khoan_id FK
        decimal no
        decimal co
        bigint doi_tac_id FK
    }
```

`but_toan` sinh ra từ chứng từ (`nguon` khác `thu_cong`) được xóa và dựng lại khi dữ liệu nguồn đổi (so dấu vân tay lưu ở `cai_dat`, khóa `so_cai_dau_van_tay`); bút toán nhập tay (`nguon = 'thu_cong'`) không bị đụng tới. Xem [ke-toan-hach-toan.md](ke-toan-hach-toan.md).

## Lưu ý thiết kế

- **Hai số tiền trên phiếu thu chi**: `so_tien` là số tiền thực vào hoặc ra quỹ (quy VND), `so_tien_cong_no` là giá trị công nợ được giảm (theo tỷ giá của đơn). Chênh lệch là lãi hoặc lỗ tỷ giá (515 hoặc 635).
- **Chụp số liệu khi đóng tháng**: `ky_khoa_so` và `ky_khoa_so_ton` lưu tồn kho cuối tháng để báo cáo kỳ cũ không đổi khi dữ liệu sau này thay đổi.
- **Thông số lương được chụp lại**: `cau_hinh_luong` giữ thông số hiện hành của công ty (giảm trừ, tỷ lệ và trần bảo hiểm, ngày công chuẩn); mỗi `bang_luong` lưu bản sao thông số lúc lập nên đổi thông số sau này không làm lệch bảng lương cũ. Biểu thuế TNCN lũy tiến nằm ở `cau_hinh/thue_tncn.php`, chọn theo ngày hiệu lực.
- **Ràng buộc**: cấu trúc có khoảng 100 khóa ngoại và hơn 300 khai báo khóa, chỉ mục; phần còn lại (cô lập công ty, trạng thái hợp lệ, kỳ khóa sổ) do tầng ứng dụng bảo đảm và có kiểm thử.
