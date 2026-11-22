<?php
declare(strict_types=1);

/** Mô phỏng 5 tháng hoạt động: mua hàng, bán hàng, kho, thu chi, chấm công, lương, thuế. Chứng từ được tạo theo đúng thứ tự thời gian. */
return static function (MayKhach $u, stdClass $c): void {
    (new MoPhong($u, $c))->chay();
};

final class MoPhong
{
    private string $bat_dau;
    private string $ket_thuc;
    /** @var array<string, list<array{0:int,1:Closure}>> */
    private array $lich = [];
    /** tồn mô phỏng: [1|2][mã] */
    private array $ton = [1 => [], 2 => []];
    private array $dang_ve = [];
    private array $giu = [1 => [], 2 => []];      // hàng đã giữ cho đơn chưa xuất kho
    private array $don_dong = [];
    private array $ban = [];   // mã => [ymd => số lượng]
    private array $cham_cong_nv = [];
    private array $ly_do = ['thu' => [], 'chi' => []];
    private array $nguoi_pt = [];
    private array $doanh_so_thang = [];
    private int $so_don = 0;
    private int $so_po = 0;
    public array $thong_ke = ['don_ban' => 0, 'don_mua' => 0, 'phieu_thu' => 0, 'phieu_chi' => 0, 'chuyen_kho' => 0, 'het_hang' => 0];

    public function __construct(private MayKhach $u, private stdClass $c)
    {
        $this->bat_dau = NGAY_BAT_DAU;
        $this->ket_thuc = min('2026-11-20', date('Y-m-d'));
        foreach (array_keys($c->hang) as $m) {
            $this->ton[1][$m] = 0.0;
            $this->ton[2][$m] = 0.0;
            $this->dang_ve[$m] = 0.0;
            $this->ban[$m] = [];
        }
    }

    // ------------------------------------------------------------------ vòng lặp chính
    public function chay(): void
    {
        $u = $this->u;
        $this->ly_do['thu'] = $u->lua_chon('/phieu-thu-chi/tao-moi?loai=thu', 'ly_do_id');
        $this->ly_do['chi'] = $u->lua_chon('/phieu-thu-chi/tao-moi?loai=chi', 'ly_do_id');
        $this->nguoi_pt = $u->lua_chon('/don-hang-khach/tao-moi', 'nguoi_phu_trach_id');
        $ts = strtotime($this->bat_dau);
        $cuoi = strtotime($this->ket_thuc);
        $dem = 0;
        for (; $ts <= $cuoi; $ts = strtotime('+1 day', $ts)) {
            $ngay = date('Y-m-d', $ts);
            $dow = (int) date('N', $ts);
            $this->chay_su_kien($ngay);
            if ($dow !== 7) {
                $this->cham_cong($ngay);
                $this->ban_hang($ngay, $dow);
            }
            if (in_array($dow, [1, 4], true) || $ngay === $this->bat_dau) {
                $this->mua_hang($ngay);
            }
            if ($dow === 2 || $ngay === date('Y-m-d', strtotime($this->bat_dau . ' +3 day'))) {
                $this->chuyen_kho($ngay);
            }
            $this->chi_phi_dinh_ky($ngay, $dow);
            if ($ngay === date('Y-m-t', $ts)) {
                $this->cuoi_thang($ngay);
                if (in_array(substr($ngay, 0, 7), ['2026-08', '2026-10'], true)) { $this->kiem_ke($ngay, 1); }
                if (substr($ngay, 0, 7) === '2026-09') { $this->kiem_ke($ngay, 2); }
            }
            if ((int) date('j', $ts) === 20) {
                $this->nop_thue($ngay);
            }
            if (++$dem % 10 === 0) {
                echo '  ... ' . $ngay . ' (đơn bán ' . $this->thong_ke['don_ban'] . ', đơn mua ' . $this->thong_ke['don_mua'] . ", lỗi {$this->u->so_loi})\n";
            }
        }
        // Các sự kiện hẹn sau ngày kết thúc bị bỏ qua (công nợ còn mở).
        $this->c->thong_ke = $this->thong_ke;
        $this->c->cuoi = $this->ket_thuc;
        $this->c->ton = $this->ton;
        printf("  Đơn bán %d, đơn mua %d, phiếu thu %d, phiếu chi %d, chuyển kho %d, dòng hết hàng %d\n", ...array_values($this->thong_ke));
    }

    private function hen(string $ngay, int $uu_tien, Closure $f): void
    {
        if ($ngay > $this->ket_thuc) {
            return;
        }
        $this->lich[$ngay][] = [$uu_tien, $f];
    }

    private function chay_su_kien(string $ngay): void
    {
        $ds = $this->lich[$ngay] ?? [];
        usort($ds, static fn(array $a, array $b): int => $a[0] <=> $b[0]);
        foreach ($ds as [, $f]) {
            $f($ngay);
        }
        unset($this->lich[$ngay]);
    }

    private static function sau(string $ngay, int $n): string
    {
        $ts = strtotime($ngay . " +$n day");
        if ((int) date('N', $ts) === 7) {
            $ts = strtotime('+1 day', $ts);
        }
        return date('Y-m-d', $ts);
    }

    private static function lam_tron(float $x, int $b = 1000): float
    {
        return round($x / $b) * $b;
    }

    private function he_so_thang(string $ngay): float
    {
        return match (substr($ngay, 0, 7)) { '2026-07' => 0.9, '2026-08' => 0.98, '2026-09' => 1.2, '2026-10' => 1.05, default => 1.22 };
    }

    // ------------------------------------------------------------------ bán hàng
    private function ban_hang(string $ngay, int $dow): void
    {
        $c = $this->c;
        $tb = 11.0 * $this->he_so_thang($ngay) * ($dow === 6 ? 0.5 : 1.0);
        $n = max(0, (int) round($tb + mt_rand(-18, 18) / 10));
        $kh = array_keys($c->khach);
        for ($i = 0; $i < $n; $i++) {
            $tong = 0.0;
            $w = [];
            foreach ($kh as $m) { $w[$m] = $c->khach[$m]['qm'] * ($c->khach[$m]['qm'] > 2.5 ? 1.0 : 1.2); }
            $m_kh = $this->chon_co_trong_so($w);
            $this->tao_don_ban($ngay, $m_kh);
        }
    }

    private function chon_co_trong_so(array $w): string
    {
        $t = array_sum($w);
        $r = mt_rand(0, 100000) / 100000 * $t;
        foreach ($w as $k => $v) {
            if (($r -= $v) <= 0) { return (string) $k; }
        }
        return (string) array_key_last($w);
    }

    private function tao_don_ban(string $ngay, string $ma_kh): void
    {
        $c = $this->c;
        $u = $this->u;
        $k = $c->khach[$ma_kh];
        $kho_i = $k['cn'];
        $hang = array_filter($c->hang, static fn(array $h): bool => !$h['dv']);
        $w = [];
        foreach ($hang as $m => $h) { $w[$m] = pow($h['cau'], 0.75) + 0.2; }
        $so_dong = 1 + mt_rand(1, 4);
        $da = [];
        $dong = [];
        $tong = 0.0;
        $co_may = false;
        for ($i = 0; $i < $so_dong * 3 && count($dong) < $so_dong; $i++) {
            $m = $this->chon_co_trong_so($w);
            if (isset($da[$m])) { continue; }
            $da[$m] = true;
            $h = $hang[$m];
            $q = (int) max(1, round($h['cau'] * 1.45 * $k['qm'] * (0.5 + mt_rand(0, 100) / 100)));
            $co = floor($this->ton[$kho_i][$m]);
            if ($co < 1) { $this->thong_ke['het_hang']++; continue; }
            $q = (int) min($q, $co);
            $gia = (float) $h['gb'];
            if (in_array($m, ['GIAY-A4-70', 'GIAY-A4-80', 'BUT-BI-027', 'MUC-HP-12A', 'MUC-CANON-303'], true) && $k['han'] >= 15 && $k['qm'] >= 2) {
                $gia = lam_tron_gia(['GIAY-A4-70' => 74000, 'GIAY-A4-80' => 87500, 'BUT-BI-027' => 63000, 'MUC-HP-12A' => 765000, 'MUC-CANON-303' => 718000][$m] * HE_SO_GIA_BAN);
            }
            $dong[] = ['m' => $m, 'q' => $q, 'gia' => $gia];
            $tong += $q * $gia;
            if (in_array($m, ['MAY-IN-XP160', 'MAY-DEM-MC2200', 'MAY-HUY-PS500'], true)) { $co_may = true; }
        }
        if (!$dong) {
            return;
        }
        $ck = $tong >= 5000000 ? $k['ck'] : 0;
        $dong_gui = [];
        foreach ($dong as $i => $d) {
            $dong_gui[$i] = ['mat_hang_id' => $c->hang[$d['m']]['id'], 'so_luong' => (string) $d['q'], 'don_gia' => (string) $d['gia'], 'chiet_khau_phan_tram' => (string) $ck];
        }
        if ($co_may && mt_rand(0, 100) < 60) {
            $dong_gui[] = ['mat_hang_id' => $c->hang['DV-CAIDAT']['id'], 'so_luong' => '1', 'don_gia' => '350000', 'chiet_khau_phan_tram' => '0'];
        }
        if ($tong < 6000000 && mt_rand(0, 100) < 30) {
            $dong_gui[] = ['mat_hang_id' => $c->hang['DV-VANCHUYEN']['id'], 'so_luong' => '1', 'don_gia' => '40000', 'chiet_khau_phan_tram' => '0'];
        }
        $nguoi = $k['cn'] === 2 ? MayKhach::chon($this->nguoi_pt, 'Trương Đình Phong') : MayKhach::chon($this->nguoi_pt, 'Nhân viên kinh doanh');
        $giao = self::sau($ngay, 1);
        [$ok, $lc] = $u->nop('/don-hang-khach/tao-moi', [
            'khach_hang_id' => $k['id'], 'ngay' => $ngay, 'chi_nhanh_id' => $c->cn[$k['cn']], 'kho_id' => $c->kho[$k['cn']], 'ngay_giao_du_kien' => $giao,
            'dieu_khoan_id' => $c->dieu_khoan[$k['han'] === 0 ? 'tra_ngay' : ($k['han'] === 15 ? '15_ngay' : ($k['han'] === 30 ? '30_ngay' : '45_ngay'))],
            'han_thanh_toan_ngay' => (string) $k['han'], 'nguoi_phu_trach_id' => $nguoi ?: '', 'dong' => $dong_gui,
        ], '/don-hang-khach/tao-moi');
        $id = MayKhach::id_tu($lc);
        if (!$ok || !$id) {
            return;
        }
        // trừ tồn mô phỏng ngay (đã giữ hàng)
        $this->don_dong[$id] = [$kho_i, $dong];
        foreach ($dong as $d) {
            $this->giu[$kho_i][$d['m']] = ($this->giu[$kho_i][$d['m']] ?? 0) + $d['q'];
            $this->ton[$kho_i][$d['m']] -= $d['q'];
            $this->ban[$d['m']][$ngay] = ($this->ban[$d['m']][$ngay] ?? 0) + $d['q'];
        }
        $u->nut("/don-hang-khach/$id/xac-nhan");
        $this->thong_ke['don_ban']++;
        $ngay_xuat = mt_rand(0, 100) < 55 ? $ngay : self::sau($ngay, 1);
        if ($ngay_xuat === $ngay) {
            $this->xuat_kho($id, $ngay_xuat, $k, $ma_kh);
        } else {
            $this->hen($ngay_xuat, 3, function () use ($id, $ngay_xuat, $k, $ma_kh): void {
                $this->xuat_kho($id, $ngay_xuat, $k, $ma_kh);
            });
        }
    }

    private function xuat_kho(int $don_id, string $ngay, array $k, string $ma_kh): void
    {
        $u = $this->u;
        [$ok, $lc] = $u->nop("/phieu-xuat-kho/tao-moi?don_hang_id=$don_id", ['ngay' => $ngay]);
        $px = MayKhach::id_tu($lc);
        if (!$ok || !$px) {
            return;
        }
        $u->nut("/phieu-xuat-kho/$px/ghi-so");
        [$ki, $dd] = $this->don_dong[$don_id] ?? [0, []];
        foreach ($dd as $d) { $this->giu[$ki][$d['m']] -= $d['q']; }
        unset($this->don_dong[$don_id]);
        $u->nut("/don-hang-khach/$don_id/ghi-so");
        if ($k['qm'] >= 2 || mt_rand(0, 100) < 40) {
            [$okh, $lch] = $u->nop('/hoa-don-gtgt/tao-moi', ['don_hang_id' => $don_id, 'ngay' => $ngay], '/hoa-don-gtgt/tao-moi', false);
            $hd = MayKhach::id_tu($lch);
            if ($okh && $hd) { $u->nut("/hoa-don-gtgt/$hd/phat-hanh"); }
        }
        // lịch thanh toán
        $han = $k['han'];
        $due = date('Y-m-d', strtotime($ngay . " +$han day"));
        $toc = $k['toc'];
        $khong_tra = ($toc === 'qua_han' && mt_rand(0, 100) < 24) || ($toc === 'cham' && mt_rand(0, 100) < 4) || ($toc === 'tot' && mt_rand(0, 100) < 1);
        if ($khong_tra) {
            return;
        }
        $lech = match ($toc) { 'tot' => mt_rand(-2, 3), 'cham' => mt_rand(4, 25), default => mt_rand(22, 70) };
        $ngay_tra = max($ngay, date('Y-m-d', strtotime($due . " $lech day")));
        if ((int) date('N', strtotime($ngay_tra)) === 7) {
            $ngay_tra = date('Y-m-d', strtotime($ngay_tra . ' +1 day'));
        }
        $mot_phan = $toc !== 'tra_ngay' && $han > 0 && mt_rand(0, 100) < 8;
        if ($ngay_tra === $ngay) {
            $this->thu_tien($don_id, $ngay, $k, $mot_phan ? 0.5 : 1.0);
        } else {
            $this->hen($ngay_tra, 4, function () use ($don_id, $ngay_tra, $k, $mot_phan): void {
                $this->thu_tien($don_id, $ngay_tra, $k, $mot_phan ? 0.5 : 1.0);
            });
        }
        if ($mot_phan) {
            $phan_con_lai = date('Y-m-d', strtotime($ngay_tra . ' +' . mt_rand(10, 20) . ' day'));
            $this->hen($phan_con_lai, 4, function () use ($don_id, $phan_con_lai, $k): void {
                $this->thu_tien($don_id, $phan_con_lai, $k, 1.0);
            });
        }
    }

    private function quy_theo_so_tien(float $so_tien): int
    {
        $q = $this->c->quy;
        if ($so_tien <= 6000000 && mt_rand(0, 100) < 30) {
            return $q['tm'];
        }
        return mt_rand(0, 100) < 70 ? $q['vcb'] : $q['tcb'];
    }

    /** Số dư các quỹ đọc từ trang Phiếu thu chi: ['tm'=>..., 'vcb'=>..., 'tcb'=>...] */
    private function so_du(): array
    {
        [, $h] = $this->u->lay('/phieu-thu-chi');
        $t = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($h)));
        $kq = [];
        foreach (['tm' => 'Quỹ tiền mặt', 'vcb' => 'Vietcombank - TK chính', 'tcb' => 'Techcombank - TK thanh toán'] as $k => $ten) {
            $kq[$k] = preg_match('/' . preg_quote($ten, '/') . '\s*(-?[\d\.]+),\d\d/u', $t, $m) ? (float) str_replace('.', '', $m[1]) : 0.0;
        }
        return $kq;
    }

    /** Chọn quỹ đủ tiền để chi (ưu tiên ngân hàng); null nếu không quỹ nào đủ. */
    private function quy_chi(float $so_tien, bool $duoc_tien_mat = true): ?int
    {
        $sd = $this->so_du();
        $thu_tu = mt_rand(0, 100) < 65 ? ['vcb', 'tcb'] : ['tcb', 'vcb'];
        if ($duoc_tien_mat && $so_tien <= 8000000 && mt_rand(0, 100) < 35) { array_unshift($thu_tu, 'tm'); }
        if ($duoc_tien_mat) { $thu_tu[] = 'tm'; }
        foreach ($thu_tu as $k) {
            if ($sd[$k] >= $so_tien + 15000000) { return $this->c->quy[$k]; }
        }
        return null;
    }

    private function thu_tien(int $don_id, string $ngay, array $k, float $ty_le): void
    {
        $u = $this->u;
        [, $html] = $u->lay("/phieu-thu-chi/tao-moi?loai=thu&don_hang_id=$don_id");
        $mac = MayKhach::truong_mac_dinh($html);
        $so_tien = 0.0;
        foreach ($mac as [$t, $v]) { if ($t === 'so_tien') { $so_tien = (float) $v; } }
        if ($so_tien <= 0) {
            return;
        }
        $tra = $ty_le < 1 ? self::lam_tron($so_tien * $ty_le, 1000) : $so_tien;
        $quy = $this->quy_theo_so_tien($tra);
        [$ok, $lc] = $u->nop("/phieu-thu-chi/tao-moi?loai=thu&don_hang_id=$don_id", [
            'ngay' => $ngay, 'so_tien' => (string) $tra, 'tai_khoan_id' => $quy, 'chi_nhanh_id' => $this->c->cn[$k['cn']],
            'ly_do_id' => MayKhach::chon($this->ly_do['thu'], 'Thu tiền hàng'),
        ], '/phieu-thu-chi/tao-moi?loai=thu&don_hang_id=' . $don_id);
        $id = MayKhach::id_tu($lc);
        if ($ok && $id) {
            $u->nut("/phieu-thu-chi/$id/ghi-so");
            $this->thong_ke['phieu_thu']++;
        }
    }

    // ------------------------------------------------------------------ mua hàng
    private function nhu_cau(string $m, string $ngay): float
    {
        $h = $this->c->hang[$m];
        $ban30 = 0.0;
        for ($i = 1; $i <= 30; $i++) {
            $ban30 += $this->ban[$m][date('Y-m-d', strtotime($ngay . " -$i day"))] ?? 0;
        }
        $ngay_qua = max(1, min(30, (int) ((strtotime($ngay) - strtotime($this->bat_dau)) / 86400)));
        $thuc = $ban30 / $ngay_qua;
        return $ngay_qua < 10 ? $h['cau'] * 1.6 : max($h['cau'] * 0.6, $thuc);
    }

    private function mua_hang(string $ngay): void
    {
        $c = $this->c;
        foreach ($c->hang_theo_ncc as $ma_ncc => $ds) {
            $dong = [];
            foreach ($ds as $m) {
                $h = $c->hang[$m];
                $cau = $this->nhu_cau($m, $ngay);
                $tong = $this->ton[1][$m] + $this->ton[2][$m] + $this->dang_ve[$m];
                $dau = $ngay === $this->bat_dau;
                $muc_dat = $dau ? 1e9 : $cau * 10;
                if ($tong >= $muc_dat) { continue; }
                $muc_tieu = $cau * ($dau ? 19 : 21);
                $q = (int) ceil(max($muc_tieu - $tong, 0));
                $goi = $h['cau'] >= 5 ? 10 : ($h['cau'] >= 1 ? 5 : 1);
                $q = (int) (ceil($q / $goi) * $goi);
                if ($q <= 0) { continue; }
                $gia = self::lam_tron($h['gm'] * (1 + (mt_rand(-15, 15) / 1000) + ($ngay >= '2026-09-01' && in_array($m, ['GIAY-A4-70', 'GIAY-A4-80', 'GIAY-A3-70'], true) ? 0.035 : 0)), 100);
                $dong[] = ['m' => $m, 'q' => $q, 'gia' => $gia];
            }
            if (!$dong) { continue; }
            $this->dat_hang_ncc($ngay, $ma_ncc, $dong);
        }
    }

    private function dat_hang_ncc(string $ngay, string $ma_ncc, array $dong): void
    {
        $c = $this->c;
        $u = $this->u;
        $n = $c->ncc[$ma_ncc];
        $dg = [];
        foreach ($dong as $i => $d) {
            $dg[$i] = ['mat_hang_id' => $c->hang[$d['m']]['id'], 'so_luong' => (string) $d['q'], 'don_gia' => (string) $d['gia'], 'chiet_khau_phan_tram' => '0'];
        }
        $nhan = self::sau($ngay, mt_rand(2, 4));
        [$ok, $lc] = $u->nop('/don-dat-ncc/tao-moi', [
            'nha_cung_cap_id' => $n['id'], 'ngay' => $ngay, 'chi_nhanh_id' => $c->cn[1], 'kho_id' => $c->kho[1], 'ngay_nhan_du_kien' => $nhan,
            'dieu_khoan_id' => $c->dieu_khoan[$n['han'] === 0 ? 'tra_ngay' : ($n['han'] === 15 ? '15_ngay' : '30_ngay')], 'han_thanh_toan_ngay' => (string) $n['han'],
            'nguoi_phu_trach_id' => MayKhach::chon($this->nguoi_pt, 'Nhân viên kinh doanh'), 'dong' => $dg,
        ], '/don-dat-ncc/tao-moi');
        $id = MayKhach::id_tu($lc);
        if (!$ok || !$id) { return; }
        $u->nut("/don-dat-ncc/$id/xac-nhan");
        $this->thong_ke['don_mua']++;
        foreach ($dong as $d) { $this->dang_ve[$d['m']] += $d['q']; }
        $this->hen($nhan, 1, function () use ($id, $nhan, $dong, $n): void {
            $this->nhan_hang($id, $nhan, $dong, $n);
        });
    }

    private function nhan_hang(int $po, string $ngay, array $dong, array $n): void
    {
        $u = $this->u;
        $so_hd = sprintf('%07d', mt_rand(1000, 9999999));
        [$ok, $lc] = $u->nop("/hoa-don-nhan-hang/tao-moi?don_id=$po", ['ngay' => $ngay, 'so_hoa_don_ncc' => $so_hd]);
        $hd = MayKhach::id_tu($lc);
        if (!$ok || !$hd) { return; }
        $u->nut("/hoa-don-nhan-hang/$hd/ghi-so");
        foreach ($dong as $d) {
            $this->ton[1][$d['m']] += $d['q'];
            $this->dang_ve[$d['m']] -= $d['q'];
        }
        $this->c->hoa_don_nhap[] = ['id' => $hd, 'ngay' => $ngay, 'po' => $po];
        if (mt_rand(0, 100) < 14) {
            [$okc, $lcc] = $u->nop('/chi-phi-bo-sung/tao-moi', ['hoa_don_id' => $hd, 'ngay' => $ngay, 'ten_chi_phi' => mt_rand(0, 1) ? 'Cước vận chuyển nhập hàng' : 'Phí bốc xếp và lưu kho', 'so_tien' => (string) self::lam_tron(mt_rand(700000, 3800000), 10000), 'cach_phan_bo' => 'gia_tri'], '/chi-phi-bo-sung/tao-moi', false);
            $cp = MayKhach::id_tu($lcc);
            if ($okc && $cp) { $u->nut("/chi-phi-bo-sung/$cp/ghi-so"); }
        }
        $due = date('Y-m-d', strtotime($ngay . ' +' . $n['han'] . ' day'));
        $lech = $n['toc'] === 'tot' ? mt_rand(-1, 2) : mt_rand(6, 20);
        $ngay_tra = max($ngay, date('Y-m-d', strtotime($due . " $lech day")));
        if ((int) date('N', strtotime($ngay_tra)) === 7) { $ngay_tra = date('Y-m-d', strtotime($ngay_tra . ' +1 day')); }
        if ($n['han'] === 0) { $ngay_tra = $ngay; }
        $tra = function () use ($po, $ngay_tra): void { $this->tra_ncc($po, $ngay_tra); };
        if ($ngay_tra === $ngay) { $tra(); } else { $this->hen($ngay_tra, 4, $tra); }
    }

    private function tra_ncc(int $po, string $ngay, int $lan = 0): void
    {
        $u = $this->u;
        [, $html] = $u->lay("/phieu-thu-chi/tao-moi?loai=chi&don_dat_ncc_id=$po");
        $so_tien = 0.0;
        foreach (MayKhach::truong_mac_dinh($html) as [$t, $v]) { if ($t === 'so_tien') { $so_tien = (float) $v; } }
        if ($so_tien <= 0) { return; }
        $quy = $this->quy_chi($so_tien);
        if ($quy === null) {
            if ($lan < 4) {
                $moi = self::sau($ngay, 4);
                $this->hen($moi, 4, function () use ($po, $moi, $lan): void { $this->tra_ncc($po, $moi, $lan + 1); });
            }
            return;
        }
        [$ok, $lc] = $u->nop("/phieu-thu-chi/tao-moi?loai=chi&don_dat_ncc_id=$po", [
            'ngay' => $ngay, 'tai_khoan_id' => $quy, 'chi_nhanh_id' => $this->c->cn[1],
            'ly_do_id' => MayKhach::chon($this->ly_do['chi'], 'Trả tiền cho nhà cung cấp'),
        ], "/phieu-thu-chi/tao-moi?loai=chi&don_dat_ncc_id=$po");
        $id = MayKhach::id_tu($lc);
        if ($ok && $id) {
            $u->nut("/phieu-thu-chi/$id/ghi-so");
            $this->thong_ke['phieu_chi']++;
        }
    }

    // ------------------------------------------------------------------ chuyển kho HN → HCM
    private function chuyen_kho(string $ngay): void
    {
        $c = $this->c;
        $dong = [];
        foreach ($c->hang as $m => $h) {
            if ($h['dv']) { continue; }
            $cau_hcm = $this->nhu_cau($m, $ngay) * 0.42;
            $muc_tieu = $cau_hcm * 16;
            if ($this->ton[2][$m] >= $cau_hcm * 7) { continue; }
            $can = (int) ceil($muc_tieu - $this->ton[2][$m]);
            $co_the = (int) floor($this->ton[1][$m] - $this->nhu_cau($m, $ngay) * 0.58 * 5);
            $q = min($can, $co_the);
            if ($q >= 1) { $dong[$m] = $q; }
        }
        if (!$dong) { return; }
        $dg = [];
        $i = 0;
        foreach ($dong as $m => $q) {
            $dg[$i++] = ['mat_hang_id' => $c->hang[$m]['id'], 'so_luong' => (string) $q];
        }
        [$ok, $lc] = $this->u->nop('/phieu-chuyen-kho/tao-moi', [
            'ngay' => $ngay, 'chi_nhanh_id' => $c->cn[1], 'kho_di_id' => $c->kho[1], 'kho_den_id' => $c->kho[2], 'ly_do' => 'Cấp hàng bổ sung cho chi nhánh TP.HCM', 'dong' => $dg,
        ], '/phieu-chuyen-kho/tao-moi');
        $id = MayKhach::id_tu($lc);
        if (!$ok || !$id) { return; }
        $this->u->nut("/phieu-chuyen-kho/$id/ghi-so");
        foreach ($dong as $m => $q) {
            $this->ton[1][$m] -= $q;
            $this->ton[2][$m] += $q;
        }
        $this->thong_ke['chuyen_kho']++;
    }

    // ------------------------------------------------------------------ chi phí, chấm công, lương, thuế
    private function chi_khac(string $ngay, int $cn, string $quy, float $so_tien, string $dien_giai): void
    {
        $u = $this->u;
        $q = $this->quy_chi($so_tien, $quy === 'tm');
        if ($q === null) { return; }
        [$ok, $lc] = $u->nop('/phieu-thu-chi/tao-moi?loai=chi', [
            'ngay' => $ngay, 'so_tien' => (string) $so_tien, 'tai_khoan_id' => $q, 'chi_nhanh_id' => $this->c->cn[$cn],
            'ly_do_id' => MayKhach::chon($this->ly_do['chi'], 'Chi khác'), 'dien_giai' => $dien_giai, 'doi_tac_id' => '',
        ], '/phieu-thu-chi/tao-moi?loai=chi');
        $id = MayKhach::id_tu($lc);
        if ($ok && $id) {
            $u->nut("/phieu-thu-chi/$id/ghi-so");
            $this->thong_ke['phieu_chi']++;
        }
    }

    private function chi_phi_dinh_ky(string $ngay, int $dow): void
    {
        $thang = date('m/Y', strtotime($ngay));
        $j = (int) date('j', strtotime($ngay));
        $r = static fn(int $a, int $b): float => (float) (round(mt_rand($a, $b) / 1000) * 1000);
        if ($j === 5) {
            $this->chi_khac($ngay, 1, 'vcb', 38000000, "Thuê mặt bằng văn phòng và kho Hà Nội tháng $thang");
            $this->chi_khac($ngay, 2, 'tcb', 22000000, "Thuê mặt bằng chi nhánh TP.HCM tháng $thang");
        }
        if ($j === 8) {
            $this->chi_khac($ngay, 1, 'vcb', $r(6800000, 8900000), "Tiền điện, nước Hà Nội tháng $thang");
            $this->chi_khac($ngay, 2, 'tcb', $r(4200000, 5900000), "Tiền điện, nước TP.HCM tháng $thang");
            $this->chi_khac($ngay, 1, 'vcb', 2160000, "Cước internet và điện thoại tháng $thang");
        }
        if ($j === 12) {
            $this->chi_khac($ngay, 1, 'vcb', $r(6500000, 10500000), "Chi phí quảng cáo và marketing tháng $thang");
        }
        if ($j === 15) {
            $this->chi_khac($ngay, 1, 'tm', $r(1200000, 3200000), "Tiếp khách, hội nghị khách hàng tháng $thang");
            $this->chi_khac($ngay, 2, 'tm', $r(900000, 2200000), "Tiếp khách chi nhánh TP.HCM tháng $thang");
        }
        if ($j === 28) {
            $this->chi_khac($ngay, 1, 'vcb', 330000, "Phí quản lý tài khoản và phí chuyển khoản tháng $thang");
        }
        if ($dow === 5) {
            $this->chi_khac($ngay, 1, 'tm', $r(2600000, 4800000), 'Chi phí giao hàng, xăng xe tuần');
            $this->chi_khac($ngay, 2, 'tm', $r(1500000, 3100000), 'Chi phí giao hàng, xăng xe tuần chi nhánh TP.HCM');
        }
        if ($j === 22 && mt_rand(0, 100) < 50) {
            $this->chi_khac($ngay, 1, 'tm', $r(600000, 1800000), 'Mua văn phòng phẩm, vật dụng nội bộ');
        }
    }

    private function kiem_ke(string $ngay, int $cn): void
    {
        $c = $this->c;
        $ds = array_keys(array_filter($c->hang, static fn(array $h): bool => !$h['dv']));
        shuffle($ds);
        $dong = [];
        $lech = [];
        foreach (array_slice($ds, 0, 14) as $m) {
            $so = $this->ton[$cn][$m] + ($this->giu[$cn][$m] ?? 0);
            if ($this->ton[$cn][$m] < 1) { continue; }
            $d = mt_rand(0, 100) < 65 ? 0 : mt_rand(-3, 2);
            $lech[$m] = $d;
            $dong[] = ['mat_hang_id' => $c->hang[$m]['id'], 'so_luong' => (string) max(0, (int) $so + $d)];
        }
        if (!$dong) { return; }
        [$ok, $lc] = $this->u->nop('/phieu-kiem-ke/tao-moi', ['ngay' => $ngay, 'chi_nhanh_id' => $c->cn[$cn], 'kho_id' => $c->kho[$cn], 'ly_do' => 'Kiểm kê định kỳ cuối tháng ' . date('m/Y', strtotime($ngay)), 'dong' => $dong], '/phieu-kiem-ke/tao-moi');
        $id = MayKhach::id_tu($lc);
        if (!$ok || !$id) { return; }
        $this->u->nut("/phieu-kiem-ke/$id/ghi-so");
        foreach ($lech as $m => $d) { $this->ton[$cn][$m] = max(-($this->giu[$cn][$m] ?? 0), $this->ton[$cn][$m] + $d); }
    }

    private function cham_cong(string $ngay): void
    {
        $u = $this->u;
        foreach ([1, 2] as $cn) {
            [, $html] = $u->lay('/cham-cong?ngay=' . $ngay . '&chi_nhanh_id=' . $this->c->cn[$cn]);
            $mac = MayKhach::truong_mac_dinh($html);
            $ids = [];
            foreach ($mac as [$t]) {
                if (preg_match('/^nv\[(\d+)\]\[trang_thai\]$/', $t, $m)) { $ids[] = (int) $m[1]; }
            }
            if (!$ids) { continue; }
            $f = [];
            $le = in_array($ngay, ['2026-09-01', '2026-09-02'], true);
            foreach ($ids as $id) {
                $tt = 'di_lam';
                $tc = 0;
                $gc = '';
                $r = mt_rand(0, 1000);
                if ($le) { $tt = 'nghi_le'; }
                elseif ($r < 14) { $tt = 'nghi_phep'; $gc = 'Nghỉ phép năm'; }
                elseif ($r < 20) { $tt = 'nua_ngay'; $gc = 'Việc riêng buổi chiều'; }
                elseif ($r < 22) { $tt = 'vang'; }
                elseif ($r > 940) { $tc = mt_rand(1, 3); }
                $f["nv[$id][trang_thai]"] = $tt;
                $f["nv[$id][gio_tang_ca]"] = (string) $tc;
                $f["nv[$id][ghi_chu]"] = $gc;
            }
            $u->nop('/cham-cong?ngay=' . $ngay . '&chi_nhanh_id=' . $this->c->cn[$cn], $f);
        }
    }

    private function cuoi_thang(string $ngay): void
    {
        $u = $this->u;
        $nam = (int) date('Y', strtotime($ngay));
        $thang = (int) date('n', strtotime($ngay));
        $tong_luong_bh = 0.0;
        foreach ([1, 2] as $cn) {
            [$ok, $lc] = $u->nop('/bang-luong/tao-moi', ['thang' => (string) $thang, 'nam' => (string) $nam, 'chi_nhanh_id' => $this->c->cn[$cn], 'ghi_chu' => "Lương tháng $thang/$nam"], '/bang-luong/tao-moi', false);
            $id = MayKhach::id_tu($lc);
            if (!$ok || !$id) { continue; }
            // nhập thưởng
            [, $html] = $u->lay("/bang-luong/$id/sua");
            $thuong = [];
            if (preg_match_all('#<tr><td>([^<]*)</td><td>([^<]*)</td>.*?name="dong\[(\d+)\]\[ngay_cong\]"#s', $html, $mm, PREG_SET_ORDER)) {
                foreach ($mm as $row) {
                    $ten = html_entity_decode($row[2]);
                    $kd = false;
                    foreach ($this->c->nhan_vien as $nv) { if ($nv['ten'] === $ten) { $kd = (bool) $nv['kd']; } }
                    $thuong["dong[{$row[3]}][thuong]"] = (string) ($kd ? self::lam_tron(mt_rand(1200000, 4200000), 100000) : (mt_rand(0, 100) < 30 ? 500000 : 0));
                }
            }
            $u->nop("/bang-luong/$id/sua", $thuong);
            $u->nut("/bang-luong/$id/ghi-so");
            [$ok2, $lc2] = $u->nut("/bang-luong/$id/phieu-chi", ['ngay' => min($ngay, $this->ket_thuc), 'tai_khoan_id' => $this->quy_chi(260000000, false) ?? $this->c->quy['vcb']]);
            $pc = MayKhach::id_tu($lc2);
            if ($ok2 && $pc) {
                $u->nut("/phieu-thu-chi/$pc/ghi-so");
                $this->thong_ke['phieu_chi']++;
            }
        }
        // BHXH, BHYT, BHTN do doanh nghiệp và người lao động đóng (ước tính theo lương cơ bản của người có đóng BH)
        $luong_bh = 0.0;
        foreach (nhan_vien() as $nv) { if ($nv[8] === 1) { $luong_bh += min(round($nv[4] * HE_SO_LUONG / 500000) * 500000, 50600000); } }
        $bh = self::lam_tron($luong_bh * 0.105, 1000);
        $u->nop('/nop-thue/tao-moi', ['loai_thue' => 'khac', 'ngay' => $ngay, 'thang' => (string) $thang, 'nam' => (string) $nam, 'so_tien' => (string) $bh,
            'tai_khoan_id' => $this->quy_chi($bh, false) ?? $this->c->quy['vcb'], 'chi_nhanh_id' => $this->c->cn[1], 'ghi_chu' => "Nộp BHXH, BHYT, BHTN (phần người lao động) tháng $thang/$nam"], '/nop-thue/tao-moi');
        $pc = $u->id_moi_nhat('/phieu-thu-chi');
        if ($pc) { $u->nut("/phieu-thu-chi/$pc/ghi-so"); $this->thong_ke['phieu_chi']++; }
    }

    private function nop_thue(string $ngay): void
    {
        $u = $this->u;
        $truoc = strtotime(date('Y-m-01', strtotime($ngay)) . ' -1 month');
        $thang = (int) date('n', $truoc);
        $nam = (int) date('Y', $truoc);
        foreach (['gtgt' => 'GTGT', 'tncn' => 'TNCN'] as $loai => $ten) {
            [, $js] = $u->lay("/nop-thue/goi-y?loai_thue=$loai&thang=$thang&nam=$nam");
            $j = json_decode($js, true);
            $con = (float) ($j['con_lai'] ?? 0);
            if ($con <= 0) { continue; }
            [$ok] = $u->nop('/nop-thue/tao-moi', ['loai_thue' => $loai, 'ngay' => $ngay, 'thang' => (string) $thang, 'nam' => (string) $nam, 'so_tien' => (string) round($con),
                'tai_khoan_id' => $this->quy_chi($con, false) ?? $this->c->quy['vcb'], 'chi_nhanh_id' => $this->c->cn[1], 'ghi_chu' => "Nộp thuế $ten tháng $thang/$nam"], '/nop-thue/tao-moi');
            $pc = $ok ? $u->id_moi_nhat('/phieu-thu-chi') : 0;
            if ($pc) { $u->nut("/phieu-thu-chi/$pc/ghi-so"); $this->thong_ke['phieu_chi']++; }
        }
    }
}
