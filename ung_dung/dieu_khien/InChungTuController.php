<?php
declare(strict_types=1);

/** In chứng từ: trang in riêng (A4), dùng chung cho các loại chứng từ. Quyền xem của từng loại do tuyến kiểm tra. */
final class InChungTuController extends Controller
{
    private const CK = ['Người lập phiếu', 'Người nhận', 'Thủ kho', 'Kế toán', 'Giám đốc'];

    public function in(array $t): void
    {
        $loai = (string) ($this->co_dinh['loai'] ?? '');
        $id = (int) $t['id'];
        $p = match ($loai) {
            'don_hang_khach' => $this->don_hang($id),
            'bao_gia' => $this->bao_gia($id),
            'don_dat_ncc' => $this->don_dat_ncc($id),
            'hoa_don_nhan_hang' => $this->nhan_hang($id),
            'phieu_xuat_kho' => $this->xuat_kho($id),
            'phieu_kho' => $this->phieu_kho($id),
            'phieu_chuyen_kho' => $this->chuyen_kho($id),
            'phieu_kiem_ke' => $this->kiem_ke($id),
            'phieu_thu_chi' => $this->thu_chi($id),
            'hoa_don_gtgt' => $this->hoa_don_gtgt($id),
            'chi_phi_bo_sung' => $this->chi_phi_bo_sung($id),
            default => $this->khong_tim_thay(),
        };
        $ct = CoSoDuLieu::lay_mot('SELECT ten, ten_hien_thi, ma_so_thue, dia_chi, dien_thoai FROM cong_ty WHERE id = ?', [CongTyHienTai::bat_buoc()]) ?? [];
        NhatKy::ghi('in', $loai, $id);
        $this->hien('in/phieu', ['tieu_de' => $p['tieu_de'] . ' ' . $p['so'], 'p' => $p, 'ct' => $ct], 'in');
    }

    private const CT_HANG = [['#', 'so_dong', 'ct'], ['Mặt hàng', 'ten_mat_hang', 'mh'], ['ĐVT', 'ten_don_vi', 'ct'], ['Số lượng', 'so_luong', 'sl'], ['Đơn giá', 'don_gia', 'tien'], ['CK %', 'chiet_khau_phan_tram', 'so'], ['Thuế %', 'thue_gtgt', 'so'], ['Thành tiền', 'thanh_tien', 'tien']];
    private const CT_KHO = [['#', 'so_dong', 'ct'], ['Mặt hàng', 'ten_mat_hang', 'mh'], ['ĐVT', 'ten_don_vi', 'ct'], ['Số lượng', 'so_luong', 'sl']];

    private function tong(array $d): array
    {
        return [['Tiền hàng', $d['tong_tien_hang']], ['Chiết khấu', $d['tong_chiet_khau']], ['Thuế GTGT', $d['tong_thue']], ['Tổng thanh toán', $d['tong_thanh_toan'], true]];
    }

    private function don_hang(int $id): array
    {
        $mo = new DonHangKhachMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        return ['tieu_de' => 'ĐƠN HÀNG', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => $d['trang_thai'] === 'nhap',
            'thong_tin' => [['Khách hàng', $d['ten_khach'] . ' (' . $d['ma_khach'] . ')'], ['Chi nhánh', $d['ten_chi_nhanh']], ['Hạn thanh toán', ngay($d['ngay_den_han'])], ['Giao dự kiến', ngay($d['ngay_giao_du_kien'])]],
            'cot' => self::CT_HANG, 'dong' => $mo->dong_cua($id), 'tong' => $this->tong($d), 'ghi_chu' => $d['ghi_chu'], 'ky' => ['Người lập phiếu', 'Khách hàng', 'Giám đốc']];
    }

    private function bao_gia(int $id): array
    {
        $mo = new DonHangKhachMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        $hl = max(1, min(365, (int) (CaiDatHeThong::lay('bao_gia_hieu_luc_ngay', '15') ?? 15)));
        $den = date('d.m.Y', strtotime($d['ngay'] . " +$hl day"));
        return ['tieu_de' => 'BÁO GIÁ', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => false,
            'thong_tin' => [['Kính gửi', $d['ten_khach'] . ' (' . $d['ma_khach'] . ')'], ['Hiệu lực đến', $den], ['Giao hàng dự kiến', ngay($d['ngay_giao_du_kien'])], ['Chi nhánh', $d['ten_chi_nhanh']]],
            'cot' => self::CT_HANG, 'dong' => $mo->dong_cua($id), 'tong' => $this->tong($d),
            'ghi_chu' => trim('Báo giá có hiệu lực ' . $hl . ' ngày kể từ ngày lập, giá đã bao gồm chiết khấu và thuế GTGT như trên. ' . (string) ($d['ghi_chu'] ?? '')), 'ky' => ['Người lập báo giá', 'Khách hàng xác nhận', 'Giám đốc']];
    }

    private function don_dat_ncc(int $id): array
    {
        $mo = new DonDatNccMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        return ['tieu_de' => 'ĐƠN ĐẶT HÀNG NHÀ CUNG CẤP', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => $d['trang_thai'] === 'nhap',
            'thong_tin' => [['Nhà cung cấp', $d['ten_ncc'] . ' (' . $d['ma_ncc'] . ')'], ['Chi nhánh', $d['ten_chi_nhanh']], ['Nhận dự kiến', ngay($d['ngay_nhan_du_kien'])], ['Hạn thanh toán', ngay($d['ngay_den_han'])]],
            'cot' => self::CT_HANG, 'dong' => $mo->dong_cua($id), 'tong' => $this->tong($d), 'ghi_chu' => $d['ghi_chu'], 'ky' => ['Người lập phiếu', 'Nhà cung cấp', 'Giám đốc']];
    }

    private function nhan_hang(int $id): array
    {
        $mo = new HoaDonNhanHangMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        return ['tieu_de' => 'PHIẾU NHẬN HÀNG', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !(int) $d['da_ghi_so'],
            'thong_tin' => [['Nhà cung cấp', $d['ten_ncc']], ['Kho nhập', $d['ten_kho']], ['Theo đơn đặt', $d['so_don']], ['Số hóa đơn NCC', $d['so_hoa_don_ncc']]],
            'cot' => [['#', 'so_dong', 'ct'], ['Mặt hàng', 'ten_mat_hang', 'mh'], ['ĐVT', 'ten_don_vi', 'ct'], ['Số lượng', 'so_luong', 'sl'], ['Đơn giá', 'don_gia', 'tien'], ['Tiền thuế', 'tien_thue', 'tien'], ['Thành tiền', 'thanh_tien', 'tien']],
            'dong' => $mo->dong_cua($id), 'tong' => $this->tong($d), 'ghi_chu' => $d['ghi_chu'], 'ky' => ['Người lập phiếu', 'Người giao hàng', 'Thủ kho', 'Kế toán']];
    }

    private function xuat_kho(int $id): array
    {
        $mo = new PhieuXuatKhoMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        return ['tieu_de' => 'PHIẾU XUẤT KHO', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !(int) $d['da_ghi_so'],
            'thong_tin' => [['Khách hàng', $d['ten_khach']], ['Kho xuất', $d['ten_kho']], ['Theo đơn hàng', $d['so_don']]],
            'cot' => self::CT_KHO, 'dong' => $mo->dong_cua($id), 'tong' => [], 'ghi_chu' => $d['ghi_chu'], 'ky' => ['Người lập phiếu', 'Người nhận hàng', 'Thủ kho', 'Giám đốc']];
    }

    private function phieu_kho(int $id): array
    {
        $mo = new PhieuKhoMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        return ['tieu_de' => $d['loai'] === 'nhap' ? 'PHIẾU NHẬP KHO' : 'PHIẾU XUẤT KHO', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !(int) $d['da_ghi_so'],
            'thong_tin' => [['Kho', $d['ten_kho']], ['Chi nhánh', $d['ten_chi_nhanh']], ['Lý do', $d['ly_do']]],
            'cot' => self::CT_KHO, 'dong' => $mo->dong_cua($id), 'tong' => [], 'ghi_chu' => null, 'ky' => ['Người lập phiếu', 'Người giao/nhận', 'Thủ kho', 'Kế toán']];
    }

    private function chuyen_kho(int $id): array
    {
        $mo = new PhieuChuyenKhoMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        return ['tieu_de' => 'PHIẾU CHUYỂN KHO', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !(int) $d['da_ghi_so'],
            'thong_tin' => [['Kho đi', $d['ten_kho_di']], ['Kho đến', $d['ten_kho_den']], ['Chi nhánh', $d['ten_chi_nhanh']], ['Lý do', $d['ly_do']]],
            'cot' => self::CT_KHO, 'dong' => $mo->dong_cua($id), 'tong' => [], 'ghi_chu' => null, 'ky' => ['Người lập phiếu', 'Thủ kho đi', 'Thủ kho đến', 'Giám đốc']];
    }

    private function kiem_ke(int $id): array
    {
        $mo = new PhieuKiemKeMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        $ghi = (bool) (int) $d['da_ghi_so'];
        $cot = [['#', 'so_dong', 'ct'], ['Mặt hàng', 'ten_mat_hang', 'mh'], ['ĐVT', 'ten_don_vi', 'ct']];
        if ($ghi) {
            $cot[] = ['Sổ sách', 'so_luong_so_sach', 'sl'];
        }
        $cot[] = ['Thực tế', 'so_luong_thuc_te', 'sl'];
        if ($ghi) {
            $cot[] = ['Chênh lệch', 'chenh_lech', 'sl'];
        }
        return ['tieu_de' => 'BIÊN BẢN KIỂM KÊ KHO', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !$ghi,
            'thong_tin' => [['Kho', $d['ten_kho']], ['Chi nhánh', $d['ten_chi_nhanh']], ['Lý do', $d['ly_do']]],
            'cot' => $cot, 'dong' => $mo->dong_cua($id), 'tong' => [], 'ghi_chu' => null, 'ky' => ['Người lập phiếu', 'Thủ kho', 'Kế toán', 'Giám đốc']];
    }

    private function thu_chi(int $id): array
    {
        $d = (new PhieuThuChiMo())->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        $thu = $d['loai'] === 'thu';
        return ['tieu_de' => $thu ? 'PHIẾU THU' : 'PHIẾU CHI', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !(int) $d['da_ghi_so'],
            'thong_tin' => [[$thu ? 'Người nộp tiền' : 'Người nhận tiền', $d['ten_doi_tac']], ['Quỹ', $d['ten_quy']], ['Lý do', $d['ten_ly_do']], ['Theo chứng từ', $d['so_don']], ['Diễn giải', $d['dien_giai']]],
            'cot' => [], 'dong' => [], 'tong' => [['Số tiền', $d['so_tien'], true]], 'bang_chu' => doc_so_tien($d['so_tien']), 'ghi_chu' => null,
            'ky' => $thu ? ['Giám đốc', 'Kế toán', 'Thủ quỹ', 'Người lập phiếu', 'Người nộp tiền'] : ['Giám đốc', 'Kế toán', 'Thủ quỹ', 'Người lập phiếu', 'Người nhận tiền']];
    }

    private function hoa_don_gtgt(int $id): array
    {
        $mo = new HoaDonGtgtMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        $dong = array_map(static function (array $x): array {
            $x['ten_mat_hang'] = $x['ten_hang'];
            $x['ten_don_vi'] = $x['don_vi'];
            return $x;
        }, $mo->dong_cua($id));
        $huy = $d['trang_thai'] === 'da_huy';
        return ['tieu_de' => 'HÓA ĐƠN GIÁ TRỊ GIA TĂNG (BẢN THỂ HIỆN NỘI BỘ)', 'so' => $d['so'] ?? '', 'ngay' => $d['ngay'], 'nhap' => $d['trang_thai'] === 'nhap',
            'thong_tin' => array_merge(
                [['Ký hiệu', $d['ky_hieu']], ['Người mua', $d['ten_nguoi_mua']], ['Mã số thuế', $d['ma_so_thue']], ['Địa chỉ', $d['dia_chi']], ['Theo đơn hàng', $d['so_don']]],
                $huy ? [['TRẠNG THÁI', 'ĐÃ HỦY – ' . $d['ly_do_huy']]] : []
            ),
            'cot' => self::CT_HANG, 'dong' => $dong, 'tong' => $this->tong($d), 'bang_chu' => doc_so_tien($d['tong_thanh_toan']), 'ghi_chu' => $d['ghi_chu'],
            'ky' => ['Người mua hàng', 'Người bán hàng', 'Thủ trưởng đơn vị']];
    }

    private function chi_phi_bo_sung(int $id): array
    {
        $mo = new ChiPhiBoSungMo();
        $d = $mo->tim_cho_man_hinh($id) ?? $this->khong_tim_thay();
        $ghi = (int) $d['da_ghi_so'] === 1;
        if ($ghi) {
            $dong = $mo->dong_cua($id);
        } else {
            $dong = [];
            foreach (ChiPhiBoSungMo::phan_bo((int) $d['hoa_don_id'], (float) $d['so_tien'], (string) $d['cach_phan_bo']) as $mh => $tien) {
                $m = CoSoDuLieu::lay_mot('SELECT ma, ten FROM mat_hang WHERE id = ? AND cong_ty_id = ?', [$mh, CongTyHienTai::bat_buoc()]);
                $dong[] = ['ten_mat_hang' => $m['ten'] ?? '', 'ma_mat_hang' => $m['ma'] ?? '', 'so_tien' => $tien];
            }
        }
        $dong = array_values(array_map(static function (array $x, int $i): array {
            $x['so_dong'] = $i + 1;
            return $x;
        }, $dong, array_keys($dong)));
        return ['tieu_de' => 'PHIẾU PHÂN BỔ CHI PHÍ MUA HÀNG', 'so' => $d['so'], 'ngay' => $d['ngay'], 'nhap' => !$ghi,
            'thong_tin' => [['Chi phí', $d['ten_chi_phi']], ['Theo phiếu nhận hàng', $d['so_hoa_don']], ['Cách phân bổ', ChiPhiBoSungMo::CACH[$d['cach_phan_bo']] ?? '']],
            'cot' => [['#', 'so_dong', 'ct'], ['Mặt hàng', 'ten_mat_hang', 'mh'], ['Chi phí phân bổ', 'so_tien', 'tien']], 'dong' => $dong,
            'tong' => [['Tổng chi phí', $d['so_tien'], true]], 'bang_chu' => doc_so_tien($d['so_tien']), 'ghi_chu' => $d['ghi_chu'], 'ky' => ['Người lập phiếu', 'Kế toán', 'Giám đốc']];
    }
}
