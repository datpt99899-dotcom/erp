<?php
declare(strict_types=1);

final class CaiDatCongTyController extends Controller
{
    private const NHAN = [
        'cho_phep_ton_am' => ['Cho phép xuất kho khi tồn âm', 'chon', ['0' => 'Không', '1' => 'Có']],
        'so_le_so_luong' => ['Số chữ số thập phân của số lượng', 'so', [0, 4]],
        'so_le_don_gia' => ['Số chữ số thập phân của đơn giá', 'so', [0, 4]],
        'chan_vuot_han_muc' => ['Khi vượt hạn mức công nợ', 'chon', ['canh_bao' => 'Chỉ cảnh báo', 'chan' => 'Chặn không cho ghi sổ']],
        'so_ngay_bao_truoc_giao' => ['Báo trước hạn giao hàng (ngày)', 'so', [0, 60]],
        'so_ngay_bao_truoc_no' => ['Báo trước hạn thanh toán (ngày)', 'so', [0, 60]],
        'thue_suat_tndn' => ['Thuế suất thuế TNDN tạm tính (%)', 'so', [0, 100]],
        'phuong_phap_gia_von' => ['Phương pháp tính giá vốn', 'chon', ['binh_quan' => 'Bình quân gia quyền theo kho']],
    ];

    public function cong_ty(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $b = CoSoDuLieu::lay_mot('SELECT * FROM cong_ty WHERE id = ?', [$ct]);
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!XacThuc::co_quyen('cai_dat_cong_ty.sua')) {
                Loi::hien(403);
            }
            $ten = $this->nhap('ten');
            if ($ten === '') {
                $loi[] = 'Hãy nhập tên công ty.';
            }
            if ($this->nhap('ma_so_thue') !== '' && !KiemTra::ma_so_thue($this->nhap('ma_so_thue'))) {
                $loi[] = 'Mã số thuế gồm 10 chữ số (hoặc 13 chữ số có dấu gạch).';
            }
            if ($this->nhap('email') !== '' && !KiemTra::email($this->nhap('email'))) {
                $loi[] = 'Email không đúng định dạng.';
            }
            if ($this->nhap('dien_thoai') !== '' && !KiemTra::dien_thoai($this->nhap('dien_thoai'))) {
                $loi[] = 'Số điện thoại không hợp lệ.';
            }
            $cd = [];
            foreach (self::NHAN as $khoa => [$_, $kieu, $tuy]) {
                $gt = $this->nhap($khoa, CaiDatCongTy::MAC_DINH[$khoa]);
                if ($kieu === 'chon' && !isset($tuy[$gt])) {
                    $loi[] = 'Giá trị cài đặt không hợp lệ.';
                } elseif ($kieu === 'so' && (!ctype_digit($gt) || (int) $gt < $tuy[0] || (int) $gt > $tuy[1])) {
                    $loi[] = self::NHAN[$khoa][0] . " phải từ {$tuy[0]} đến {$tuy[1]}.";
                }
                $cd[$khoa] = $gt;
            }
            if (!$loi) {
                CoSoDuLieu::thuc_thi(
                    'UPDATE cong_ty SET ten = ?, ten_hien_thi = ?, ma_so_thue = ?, dia_chi = ?, dien_thoai = ?, email = ? WHERE id = ?',
                    [$ten, $this->nhap('ten_hien_thi') ?: null, $this->nhap('ma_so_thue') ?: null, $this->nhap('dia_chi') ?: null,
                        $this->nhap('dien_thoai') ?: null, $this->nhap('email') ?: null, $ct]
                );
                foreach ($cd as $k => $gt) {
                    CaiDatCongTy::dat($k, $gt);
                }
                NhatKy::ghi('sua_cai_dat_cong_ty', 'cong_ty', $ct, $b, ['ten' => $ten] + $cd);
                Flash::thanh_cong('Đã lưu cài đặt công ty.');
                $this->chuyen_huong('/cai-dat/cong-ty');
            }
            $b = $_POST + $b;
        }
        $gia_tri = [];
        foreach (self::NHAN as $khoa => $_) {
            $gia_tri[$khoa] = $_SERVER['REQUEST_METHOD'] === 'POST' && $loi ? $this->nhap($khoa) : CaiDatCongTy::lay($khoa);
        }
        $this->hien('cai_dat/cong_ty', [
            'tieu_de' => 'Cài đặt công ty', 'b' => $b, 'loi' => $loi, 'nhan' => self::NHAN, 'gia_tri' => $gia_tri,
            'sua' => XacThuc::co_quyen('cai_dat_cong_ty.sua'),
        ]);
    }

    public function day_so(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $loi = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!XacThuc::co_quyen('day_so_chung_tu.sua')) {
                Loi::hien(403);
            }
            $them = [];
            foreach (CoSoDuLieu::lay_tat_ca('SELECT * FROM day_so_chung_tu WHERE cong_ty_id = ?', [$ct]) as $d) {
                $id = (int) $d['id'];
                $tien_to = trim((string) ($_POST['tien_to'][$id] ?? ''));
                $do_dai = (int) ($_POST['do_dai'][$id] ?? 0);
                if (!preg_match('/^[A-Za-z0-9\-\/_.]{0,10}$/', $tien_to)) {
                    $loi[] = "Tiền tố của \"{$d['ten']}\" chỉ gồm chữ, số, - / _ . (tối đa 10 ký tự).";
                }
                if ($do_dai < 3 || $do_dai > 10) {
                    $loi[] = "Độ dài số của \"{$d['ten']}\" phải từ 3 đến 10.";
                }
                $them[] = [$tien_to, $do_dai, isset($_POST['dat_lai'][$id]) ? 1 : 0, $id];
            }
            $da_dung = [];
            foreach (CoSoDuLieu::lay_tat_ca('SELECT id, ten FROM day_so_chung_tu WHERE cong_ty_id = ?', [$ct]) as $d) {
                $tt = mb_strtolower(trim((string) ($_POST['tien_to'][(int) $d['id']] ?? '')));
                if (isset($da_dung[$tt])) {
                    $loi[] = "Tiền tố của \"{$d['ten']}\" trùng với \"{$da_dung[$tt]}\". Mỗi loại chứng từ cần một tiền tố riêng để không trùng số.";
                }
                $da_dung[$tt] = $d['ten'];
            }
            if (!$loi) {
                foreach ($them as $x) {
                    CoSoDuLieu::thuc_thi('UPDATE day_so_chung_tu SET tien_to = ?, do_dai_so = ?, dat_lai_theo_nam = ? WHERE id = ? AND cong_ty_id = ?', array_merge($x, [$ct]));
                }
                NhatKy::ghi('sua_day_so', 'day_so_chung_tu', null);
                Flash::thanh_cong('Đã lưu dãy số chứng từ. Các chứng từ đã tạo giữ nguyên số cũ.');
                $this->chuyen_huong('/cai-dat/day-so');
            }
        }
        $dong = CoSoDuLieu::lay_tat_ca(
            'SELECT d.*, COALESCE((SELECT MAX(b.so_cuoi) FROM bo_dem_chung_tu b WHERE b.cong_ty_id = d.cong_ty_id AND b.loai_chung_tu = d.loai_chung_tu), 0) AS so_cuoi
               FROM day_so_chung_tu d WHERE d.cong_ty_id = ? ORDER BY d.id',
            [$ct]
        );
        $this->hien('cai_dat/day_so', ['tieu_de' => 'Dãy số chứng từ', 'dong' => $dong, 'loi' => $loi, 'sua' => XacThuc::co_quyen('day_so_chung_tu.sua')]);
    }

    public function nhat_ky(array $t): void
    {
        $ct = CongTyHienTai::bat_buoc();
        $dk = 'nk.cong_ty_id = ?';
        $ts = [$ct];
        $hd = $this->nhap('hanh_dong');
        $nd = $this->nhap_so('nguoi_dung');
        $tu = $this->nhap('tu_ngay');
        $den = $this->nhap('den_ngay');
        if ($hd !== '') {
            $dk .= ' AND nk.hanh_dong = ?';
            $ts[] = $hd;
        }
        if ($nd > 0) {
            $dk .= ' AND nk.nguoi_dung_id = ?';
            $ts[] = $nd;
        }
        if ($tu !== '' && KiemTra::ngay($tu)) {
            $dk .= ' AND nk.ngay_tao >= ?';
            $ts[] = $tu . ' 00:00:00';
        }
        if ($den !== '' && KiemTra::ngay($den)) {
            $dk .= ' AND nk.ngay_tao <= ?';
            $ts[] = $den . ' 23:59:59';
        }
        $pt = new PhanTrang((int) CoSoDuLieu::lay_gia_tri("SELECT COUNT(*) FROM nhat_ky nk WHERE $dk", $ts));
        $dong = CoSoDuLieu::lay_tat_ca(
            "SELECT nk.*, nd.ho_ten FROM nhat_ky nk LEFT JOIN nguoi_dung nd ON nd.id = nk.nguoi_dung_id
              WHERE $dk ORDER BY nk.id DESC LIMIT {$pt->kich_thuoc} OFFSET {$pt->lech}",
            $ts
        );
        $this->hien('cai_dat/nhat_ky', [
            'tieu_de' => 'Nhật ký thao tác', 'dong' => $dong, 'pt' => $pt, 'hd' => $hd, 'nd' => $nd, 'tu' => $tu, 'den' => $den,
            'hanh_dong' => array_column(CoSoDuLieu::lay_tat_ca('SELECT DISTINCT hanh_dong FROM nhat_ky WHERE cong_ty_id = ? ORDER BY hanh_dong', [$ct]), 'hanh_dong'),
            'nguoi_dung' => CoSoDuLieu::lay_tat_ca('SELECT id, ho_ten FROM nguoi_dung WHERE cong_ty_id = ? ORDER BY ho_ten', [$ct]),
        ]);
    }
}
