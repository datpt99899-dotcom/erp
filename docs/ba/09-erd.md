# 09. ERD – Thiết kế cơ sở dữ liệu

CSDL gồm **88 bảng**, **95 khóa ngoại** (InnoDB, utf8mb4). Các sơ đồ dưới đây sinh tự động từ CSDL thật, chia theo phân hệ; mỗi sơ đồ chỉ hiện khóa chính, khóa ngoại và các cột chính. Từ điển đầy đủ cột và chỉ mục: [`../co-so-du-lieu.md`](../co-so-du-lieu.md), cấu trúc nguồn: `co_so_du_lieu/cau_truc.sql`.

## Nguyên tắc thiết kế
| Nguyên tắc | Cách làm |
|---|---|
| Đa công ty | Hầu hết bảng có `cong_ty_id`; lớp Model tự gắn điều kiện này vào mọi truy vấn |
| Chứng từ đầu – dòng | `xxx` và `xxx_dong` (đơn hàng, phiếu kho, hóa đơn, bút toán...) |
| Xóa mềm | Cột `da_xoa`; không xóa vật lý dữ liệu nghiệp vụ |
| Khóa lạc quan | Cột `phien_ban`, tăng mỗi lần sửa |
| Số chứng từ | Bảng `day_so_chung_tu`, `bo_dem_chung_tu` cấp số liên tục theo công ty |
| Số tiền | `DECIMAL`, không dùng số thực |
| Sổ cái | `but_toan` (đầu) và `but_toan_dong` (Nợ/Có); `nguon` phân biệt tự động và nhập tay |

## Quan hệ tổng quát giữa các phân hệ
```mermaid
erDiagram
    cong_ty ||--o{ nguoi_dung : "có"
    cong_ty ||--o{ doi_tac : "có"
    cong_ty ||--o{ mat_hang : "có"
    doi_tac ||--o{ don_hang_khach : "mua"
    don_hang_khach ||--o{ don_hang_khach_dong : "gồm"
    mat_hang ||--o{ don_hang_khach_dong : "bán"
    don_hang_khach ||--o{ phieu_xuat_kho : "giao"
    don_hang_khach ||--o{ hoa_don_gtgt : "xuất hóa đơn"
    doi_tac ||--o{ don_dat_ncc : "cung cấp"
    don_dat_ncc ||--o{ hoa_don_nhan_hang : "nhận"
    kho ||--o{ ton_kho : "chứa"
    mat_hang ||--o{ ton_kho : "tồn"
    doi_tac ||--o{ phieu_thu_chi : "thu chi"
    but_toan ||--o{ but_toan_dong : "gồm"
    tai_khoan_ke_toan ||--o{ but_toan_dong : "hạch toán"
    nhan_vien ||--o{ cham_cong : "chấm công"
    bang_luong ||--o{ bang_luong_dong : "gồm"
    nhan_vien ||--o{ bang_luong_dong : "nhận lương"
```

# Sơ đồ chi tiết theo phân hệ

### Nền tảng, công ty và phân quyền

```mermaid
erDiagram
    chi_nhanh ||--o{ nguoi_dung_chi_nhanh : "chi_nhanh_id"
    nguoi_dung ||--o{ nguoi_dung_chi_nhanh : "nguoi_dung_id"
    cong_ty ||--o{ nguoi_dung : "cong_ty_id"
    vai_tro ||--o{ nguoi_dung : "vai_tro_id"
    cong_ty ||--o{ vai_tro : "cong_ty_id"
    cong_ty ||--o{ cai_dat : "cong_ty_id"
    nguoi_dung ||--o{ thong_bao : "nguoi_dung_id"
    quyen ||--o{ vai_tro_quyen : "quyen_id"
    vai_tro ||--o{ vai_tro_quyen : "vai_tro_id"
    cong_ty ||--o{ chi_nhanh : "cong_ty_id"
    goi_dich_vu ||--o{ cong_ty : "goi_id"
    cong_ty {
        bigint id PK
        varchar ten
        bigint goi_id FK
        enum trang_thai
        tinyint da_xoa
    }
    goi_dich_vu {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    chi_nhanh {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    nguoi_dung {
        bigint id PK
        bigint vai_tro_id FK
        tinyint da_xoa
    }
    nguoi_dung_chi_nhanh {
        bigint nguoi_dung_id PK
        bigint chi_nhanh_id PK
    }
    vai_tro {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    quyen {
        bigint id PK
        varchar ma
        varchar ten
    }
    vai_tro_quyen {
        bigint vai_tro_id PK
        bigint quyen_id PK
    }
    nhat_ky {
        bigint id PK
    }
    thong_bao {
        bigint id PK
        bigint nguoi_dung_id FK
    }
    cai_dat {
        bigint id PK
    }
```

### Danh mục và đối tác

```mermaid
erDiagram
    tien_te ||--o{ ty_gia : "tien_te_id"
    doi_tac ||--o{ nguoi_lien_he : "doi_tac_id"
    bang_gia ||--o{ bang_gia_dong : "bang_gia_id"
    mat_hang ||--o{ bang_gia_dong : "mat_hang_id"
    doi_tac {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
    nguoi_lien_he {
        bigint id PK
        bigint doi_tac_id FK
    }
    nhom_doi_tac {
        bigint id PK
        varchar ma
        varchar ten
        bigint nhom_cha_id FK
        tinyint da_xoa
    }
    mat_hang {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
    nhom_mat_hang {
        bigint id PK
        varchar ma
        varchar ten
        bigint nhom_cha_id FK
        tinyint da_xoa
    }
    don_vi_tinh {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    thue_suat {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    tien_te {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    ty_gia {
        bigint id PK
        bigint tien_te_id FK
        date ngay
    }
    bang_gia {
        bigint id PK
        varchar ten
        int phien_ban
        tinyint da_xoa
    }
    bang_gia_dong {
        bigint id PK
        bigint bang_gia_id FK
        bigint mat_hang_id FK
    }
    kho {
        bigint id PK
        bigint chi_nhanh_id FK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
```

### CRM và công việc

```mermaid
erDiagram
    doi_tac ||--o{ co_hoi_ban_hang : "khach_hang_id"
    co_hoi_ban_hang ||--o{ cong_viec : "co_hoi_id"
    doi_tac ||--o{ cong_viec : "khach_hang_id"
    nguoi_dung ||--o{ cong_viec : "nguoi_nhan_id"
    co_hoi_ban_hang ||--o{ su_kien_crm : "co_hoi_id"
    doi_tac ||--o{ su_kien_crm : "khach_hang_id"
    doi_tac {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
    co_hoi_ban_hang {
        bigint id PK
        varchar so
        varchar ten
        bigint chi_nhanh_id FK
        bigint khach_hang_id FK
        int phien_ban
        tinyint da_xoa
    }
    giai_doan_co_hoi {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    su_kien_crm {
        bigint id PK
        bigint chi_nhanh_id FK
        bigint khach_hang_id FK
        bigint co_hoi_id FK
        int phien_ban
        tinyint da_xoa
    }
    loai_su_kien {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    cong_viec {
        bigint id PK
        bigint nguoi_nhan_id FK
        enum trang_thai
        bigint khach_hang_id FK
        bigint co_hoi_id FK
        int phien_ban
        tinyint da_xoa
    }
    nguoi_dung {
        bigint id PK
        bigint vai_tro_id FK
        tinyint da_xoa
    }
```

### Bán hàng

```mermaid
erDiagram
    don_hang_khach ||--o{ phieu_xuat_kho : "don_hang_id"
    doi_tac ||--o{ don_hang_khach : "khach_hang_id"
    tra_lai_hang_khach ||--o{ tra_lai_hang_khach_dong : "phieu_id"
    don_hang_khach ||--o{ don_hang_khach_dong : "don_hang_id"
    mat_hang ||--o{ don_hang_khach_dong : "mat_hang_id"
    don_hang_khach ||--o{ hoa_don_gtgt : "don_hang_id"
    phieu_xuat_kho ||--o{ phieu_xuat_kho_dong : "phieu_id"
    hoa_don_gtgt ||--o{ hoa_don_gtgt_dong : "hoa_don_id"
    doi_tac ||--o{ tra_lai_hang_khach : "doi_tac_id"
    doi_tac {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
    don_hang_khach {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        bigint khach_hang_id FK
        enum trang_thai
        tinyint da_xoa
        int phien_ban
    }
    don_hang_khach_dong {
        bigint id PK
        bigint don_hang_id FK
        bigint mat_hang_id FK
        decimal so_luong
    }
    phieu_xuat_kho {
        bigint id PK
        varchar so
        date ngay
        bigint don_hang_id FK
        int phien_ban
        tinyint da_xoa
    }
    phieu_xuat_kho_dong {
        bigint id PK
        bigint phieu_id FK
        decimal so_luong
    }
    tra_lai_hang_khach {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        bigint doi_tac_id FK
        int phien_ban
        tinyint da_xoa
    }
    tra_lai_hang_khach_dong {
        bigint id PK
        bigint phieu_id FK
        decimal so_luong
    }
    hoa_don_gtgt {
        bigint id PK
        varchar so
        date ngay
        bigint don_hang_id FK
        enum trang_thai
        int phien_ban
        tinyint da_xoa
    }
    hoa_don_gtgt_dong {
        bigint id PK
        bigint hoa_don_id FK
        decimal so_luong
    }
    mat_hang {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
```

### Mua hàng

```mermaid
erDiagram
    hoa_don_nhan_hang ||--o{ hoa_don_nhan_hang_dong : "phieu_id"
    chi_phi_bo_sung ||--o{ chi_phi_bo_sung_dong : "chi_phi_id"
    tra_lai_hang_ncc ||--o{ tra_lai_hang_ncc_dong : "phieu_id"
    doi_tac ||--o{ tra_lai_hang_ncc : "doi_tac_id"
    doi_tac ||--o{ don_dat_ncc : "nha_cung_cap_id"
    don_dat_ncc ||--o{ hoa_don_nhan_hang : "don_id"
    hoa_don_nhan_hang ||--o{ chi_phi_bo_sung : "hoa_don_id"
    don_dat_ncc ||--o{ don_dat_ncc_dong : "don_id"
    mat_hang ||--o{ don_dat_ncc_dong : "mat_hang_id"
    doi_tac {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
    don_dat_ncc {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        bigint nha_cung_cap_id FK
        enum trang_thai
        tinyint da_xoa
        int phien_ban
    }
    don_dat_ncc_dong {
        bigint id PK
        bigint don_id FK
        bigint mat_hang_id FK
        decimal so_luong
    }
    hoa_don_nhan_hang {
        bigint id PK
        varchar so
        date ngay
        bigint don_id FK
        int phien_ban
        tinyint da_xoa
    }
    hoa_don_nhan_hang_dong {
        bigint id PK
        bigint phieu_id FK
        decimal so_luong
    }
    chi_phi_bo_sung {
        bigint id PK
        varchar so
        date ngay
        bigint hoa_don_id FK
        int phien_ban
        tinyint da_xoa
    }
    chi_phi_bo_sung_dong {
        bigint id PK
        bigint chi_phi_id FK
    }
    tra_lai_hang_ncc {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        bigint doi_tac_id FK
        int phien_ban
        tinyint da_xoa
    }
    tra_lai_hang_ncc_dong {
        bigint id PK
        bigint phieu_id FK
        decimal so_luong
    }
    mat_hang {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
```

### Kho và sản xuất

```mermaid
erDiagram
    phieu_kiem_ke ||--o{ phieu_kiem_ke_dong : "phieu_id"
    phieu_chuyen_kho ||--o{ phieu_chuyen_kho_dong : "phieu_id"
    lenh_san_xuat ||--o{ lenh_san_xuat_dong : "lenh_id"
    dinh_muc ||--o{ dinh_muc_dong : "dinh_muc_id"
    mat_hang ||--o{ dinh_muc_dong : "mat_hang_id"
    mat_hang ||--o{ dinh_muc : "thanh_pham_id"
    phieu_kho ||--o{ phieu_kho_dong : "phieu_id"
    dinh_muc ||--o{ lenh_san_xuat : "dinh_muc_id"
    kho {
        bigint id PK
        bigint chi_nhanh_id FK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    ton_kho {
        bigint kho_id PK
        bigint mat_hang_id PK
        decimal so_luong
        decimal gia_von
    }
    phieu_kho {
        bigint id PK
        varchar so
        date ngay
        int phien_ban
        tinyint da_xoa
    }
    phieu_kho_dong {
        bigint id PK
        bigint phieu_id FK
        decimal so_luong
    }
    phieu_chuyen_kho {
        bigint id PK
        varchar so
        date ngay
        int phien_ban
        tinyint da_xoa
    }
    phieu_chuyen_kho_dong {
        bigint id PK
        bigint phieu_id FK
        decimal so_luong
    }
    phieu_kiem_ke {
        bigint id PK
        varchar so
        date ngay
        int phien_ban
        tinyint da_xoa
    }
    phieu_kiem_ke_dong {
        bigint id PK
        bigint phieu_id FK
    }
    dinh_muc {
        bigint id PK
        varchar ma
        varchar ten
        bigint thanh_pham_id FK
        int phien_ban
        tinyint da_xoa
    }
    dinh_muc_dong {
        bigint id PK
        bigint dinh_muc_id FK
        bigint mat_hang_id FK
        decimal so_luong
    }
    lenh_san_xuat {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        bigint dinh_muc_id FK
        int phien_ban
        tinyint da_xoa
    }
    lenh_san_xuat_dong {
        bigint id PK
        bigint lenh_id FK
        decimal so_luong
    }
    mat_hang {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
```

### Tiền, công nợ và kế toán

```mermaid
erDiagram
    doi_tac ||--o{ dieu_chinh_cong_no : "doi_tac_id"
    but_toan ||--o{ but_toan_dong : "but_toan_id"
    phieu_thu_chi {
        bigint id PK
        varchar so
        date ngay
        int phien_ban
        tinyint da_xoa
    }
    tai_khoan_quy {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    ly_do_thu_chi {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    dieu_chinh_cong_no {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        bigint doi_tac_id FK
        int phien_ban
        tinyint da_xoa
    }
    but_toan {
        bigint id PK
        varchar so
        date ngay
    }
    but_toan_dong {
        bigint id PK
        bigint but_toan_id FK
    }
    tai_khoan_ke_toan {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
    }
    doi_tac {
        bigint id PK
        varchar ma
        varchar ten
        tinyint da_xoa
        int phien_ban
    }
```

### Nhân sự, lương và thuế

```mermaid
erDiagram
    nhan_vien ||--o{ cham_cong : "nhan_vien_id"
    bang_luong ||--o{ bang_luong_dong : "bang_luong_id"
    nhan_vien ||--o{ bang_luong_dong : "nhan_vien_id"
    nhan_vien {
        bigint id PK
        varchar ma
        bigint chi_nhanh_id FK
        int phien_ban
        tinyint da_xoa
    }
    cham_cong {
        bigint id PK
        bigint nhan_vien_id FK
        date ngay
        enum trang_thai
    }
    bang_luong {
        bigint id PK
        varchar so
        bigint chi_nhanh_id FK
        int phien_ban
        tinyint da_xoa
    }
    bang_luong_dong {
        bigint id PK
        bigint bang_luong_id FK
        bigint nhan_vien_id FK
    }
    cau_hinh_luong {
        bigint cong_ty_id PK
    }
    nop_thue {
        bigint id PK
        varchar so
        date ngay
        bigint chi_nhanh_id FK
        int phien_ban
        tinyint da_xoa
    }
    phieu_thu_chi {
        bigint id PK
        varchar so
        date ngay
        int phien_ban
        tinyint da_xoa
    }
```

## Từ điển bảng theo nhóm
| Nhóm | Bảng |
|---|---|
| Nền tảng | cong_ty, goi_dich_vu, lan_dang_ky, quan_tri_vien_he_thong, chi_nhanh, nguoi_dung, nguoi_dung_chi_nhanh, vai_tro, quyen, vai_tro_quyen, cai_dat, cai_dat_he_thong, nhat_ky, lich_su_truy_cap, lan_dang_nhap_sai, thong_bao, thong_bao_he_thong |
| Danh mục | doi_tac, nguoi_lien_he, nhom_doi_tac, nguon_khach_hang, phan_khuc, nhan_danh_dau, muc_yeu_thich, mat_hang, nhom_mat_hang, don_vi_tinh, thue_suat, tien_te, ty_gia, bang_gia, bang_gia_dong, dieu_khoan_thanh_toan, ngan_hang, kho, ly_do_kho, ly_do_thu_chi, ly_do_tra_hang |
| CRM, công việc | co_hoi_ban_hang, giai_doan_co_hoi, su_kien_crm, loai_su_kien, cong_viec |
| Bán hàng | don_hang_khach(+_dong), phieu_xuat_kho(+_dong), tra_lai_hang_khach(+_dong), hoa_don_gtgt(+_dong) |
| Mua hàng | don_dat_ncc(+_dong), hoa_don_nhan_hang(+_dong), chi_phi_bo_sung(+_dong), tra_lai_hang_ncc(+_dong) |
| Kho, sản xuất | ton_kho, so_kho, phieu_kho(+_dong), phieu_chuyen_kho(+_dong), phieu_kiem_ke(+_dong), dinh_muc(+_dong), lenh_san_xuat(+_dong), ky_khoa_so, ky_khoa_so_ton |
| Tiền, kế toán | tai_khoan_quy, phieu_thu_chi, dieu_chinh_cong_no, tai_khoan_ke_toan, but_toan, but_toan_dong |
| Nhân sự, thuế | nhan_vien, cham_cong, cau_hinh_luong, bang_luong(+_dong), nop_thue |
| Hạ tầng số | day_so_chung_tu, bo_dem_chung_tu |
