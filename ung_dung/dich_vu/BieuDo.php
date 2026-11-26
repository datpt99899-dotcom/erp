<?php
declare(strict_types=1);

/**
 * Biểu đồ SVG dựng ở máy chủ (không cần JavaScript hay thư viện ngoài): chạy được dưới CSP chặt, in được, co giãn theo màn hình.
 * Mỗi cột hoặc lát có <title> nên rê chuột là thấy số chính xác; có role="img" và aria-label cho trình đọc màn hình.
 * Màu lấy từ lớp CSS .bd-m0 ... .bd-m5 trong giao_dien.css (đồng bộ với biến màu của giao diện).
 */
final class BieuDo
{
    /** Số rút gọn cho nhãn trục: 1,2 tỷ, 350 tr, 12 k. */
    public static function rut_gon(float $v): string
    {
        $a = abs($v);
        $d = static fn(float $x): string => rtrim(rtrim(number_format($x, 1, ',', '.'), '0'), ',');
        return match (true) {
            $a >= 1e9 => $d($v / 1e9) . ' tỷ',
            $a >= 1e6 => $d($v / 1e6) . ' tr',
            $a >= 1e3 => $d($v / 1e3) . ' k',
            default   => $d($v),
        };
    }

    /** Làm tròn lên một mốc "đẹp" (1, 2, 2.5, 5 × 10^n) để trục có các vạch đều. */
    private static function moc_dep(float $max): float
    {
        if ($max <= 0) {
            return 1.0;
        }
        $mu = 10 ** floor(log10($max));
        foreach ([1, 2, 2.5, 5, 10] as $b) {
            if ($max <= $b * $mu) {
                return $b * $mu;
            }
        }
        return 10 * $mu;
    }

    /**
     * Cột đứng, một hoặc nhiều chuỗi cạnh nhau.
     * @param string[] $nhan nhãn trục ngang
     * @param array<int,array{0:string,1:array<int,float>,2?:int}> $chuoi [tên chuỗi, giá trị theo từng nhãn, số thứ tự màu (tùy chọn)]
     */
    public static function cot(string $tieu_de, array $nhan, array $chuoi, string $don_vi = '₫'): string
    {
        $n = count($nhan);
        $k = max(1, count($chuoi));
        $rong = 560; $cao = 240; $le_t = 56; $le_p = 10; $le_tr = 14; $le_d = 30;
        $vung_r = $rong - $le_t - $le_p; $vung_c = $cao - $le_tr - $le_d;
        $max = 0.0;
        foreach ($chuoi as $cs) {
            $gt = $cs[1];
            foreach ($gt as $x) {
                $max = max($max, (float) $x);
            }
        }
        $dinh = self::moc_dep($max);
        $o = '<svg class="bieu-do" viewBox="0 0 ' . $rong . ' ' . $cao . '" role="img" aria-label="' . e($tieu_de) . '" preserveAspectRatio="xMidYMid meet">';
        for ($i = 0; $i <= 4; $i++) {
            $y = $le_tr + $vung_c - $vung_c * $i / 4;
            $o .= '<line class="bd-luoi" x1="' . $le_t . '" x2="' . ($rong - $le_p) . '" y1="' . round($y, 1) . '" y2="' . round($y, 1) . '"/>'
                . '<text class="bd-chu bd-trai" x="' . ($le_t - 6) . '" y="' . round($y + 4, 1) . '">' . e(self::rut_gon($dinh * $i / 4)) . '</text>';
        }
        $o_r = $n > 0 ? $vung_r / $n : $vung_r;
        $c_r = max(3.0, min(34.0, ($o_r * 0.7) / $k));
        foreach ($nhan as $i => $nh) {
            $x0 = $le_t + $o_r * $i + ($o_r - $c_r * $k) / 2;
            foreach ($chuoi as $j => $cs) {
                [$ten, $gt] = $cs;
                $mau = (int) ($cs[2] ?? $j) % 6;
                $v = (float) ($gt[$i] ?? 0);
                $h = $dinh > 0 ? $vung_c * min(1.0, $v / $dinh) : 0.0;
                $o .= '<rect class="bd-m' . $mau . '" x="' . round($x0 + $c_r * $j, 1) . '" y="' . round($le_tr + $vung_c - $h, 1) . '" width="' . round($c_r - 1, 1) . '" height="' . round($h, 1) . '" rx="2">'
                    . '<title>' . e($nh . ($k > 1 ? ' · ' . $ten : '') . ': ' . tien($v, false) . ' ' . $don_vi) . '</title></rect>';
            }
            $o .= '<text class="bd-chu bd-giua" x="' . round($le_t + $o_r * ($i + 0.5), 1) . '" y="' . ($cao - 10) . '">' . e($nh) . '</text>';
        }
        $o .= '<line class="bd-truc" x1="' . $le_t . '" x2="' . ($rong - $le_p) . '" y1="' . ($le_tr + $vung_c) . '" y2="' . ($le_tr + $vung_c) . '"/></svg>';
        if ($k > 1) {
            $o .= '<div class="bd-chu-giai">';
            foreach ($chuoi as $j => $cs) {
                $o .= '<span><i class="bd-o bd-b' . ((int) ($cs[2] ?? $j) % 6) . '"></i>' . e($cs[0]) . '</span>';
            }
            $o .= '</div>';
        }
        return $o;
    }

    /**
     * Thanh ngang xếp hạng.
     * @param array<int,array{0:string,1:float}> $muc [nhãn, giá trị] đã sắp theo thứ tự muốn hiện
     */
    public static function ngang(string $tieu_de, array $muc, string $don_vi = '₫'): string
    {
        if (!$muc) {
            return '';
        }
        $max = max(1.0, ...array_map(static fn(array $m): float => (float) $m[1], $muc));
        $dong = 30; $rong = 520; $le_t = 160; $le_p = 64;
        $cao = count($muc) * $dong + 6;
        $o = '<svg class="bieu-do" viewBox="0 0 ' . $rong . ' ' . $cao . '" role="img" aria-label="' . e($tieu_de) . '" preserveAspectRatio="xMidYMid meet">';
        foreach ($muc as $i => [$nh, $gt]) {
            $y = 4 + $i * $dong;
            $w = ($rong - $le_t - $le_p) * max(0.0, (float) $gt) / $max;
            $ten = preg_replace('/^Công ty\s+/u', '', $nh);
            $ten = mb_strlen($ten) > 24 ? mb_substr($ten, 0, 23) . '…' : $ten;
            $o .= '<text class="bd-chu bd-trai" x="' . ($le_t - 8) . '" y="' . ($y + 15) . '">' . e($ten) . '</text>'
                . '<rect class="bd-m' . ($i % 6 === 0 ? 0 : 1) . '" x="' . $le_t . '" y="' . $y . '" width="' . round($w, 1) . '" height="20" rx="3"><title>' . e($nh . ': ' . tien($gt, false) . ' ' . $don_vi) . '</title></rect>'
                . '<text class="bd-chu" x="' . round($le_t + $w + 6, 1) . '" y="' . ($y + 15) . '">' . e(self::rut_gon((float) $gt)) . '</text>';
        }
        return $o . '</svg>';
    }

    /**
     * Biểu đồ vành khuyên kèm chú giải (HTML). Quá 6 mục thì gộp phần còn lại thành "Khác".
     * @param array<int,array{0:string,1:float}> $muc [nhãn, giá trị] đã sắp giảm dần
     */
    public static function banh(string $tieu_de, array $muc, string $don_vi = '₫'): string
    {
        $muc = array_values(array_filter($muc, static fn(array $m): bool => (float) $m[1] > 0));
        if (!$muc) {
            return '';
        }
        if (count($muc) > 6) {
            $khac = array_sum(array_map(static fn(array $m): float => (float) $m[1], array_slice($muc, 5)));
            $muc = array_merge(array_slice($muc, 0, 5), [['Khác', $khac]]);
        }
        $tong = array_sum(array_map(static fn(array $m): float => (float) $m[1], $muc));
        $r = 62; $c = 2 * M_PI * $r; $lech = 0.0;
        $o = '<div class="bd-banh"><svg class="bieu-do bd-vong" viewBox="0 0 160 160" role="img" aria-label="' . e($tieu_de) . '">';
        foreach ($muc as $i => [$nh, $gt]) {
            $d = $c * (float) $gt / $tong;
            $o .= '<circle class="bd-s' . ($i % 6) . '" cx="80" cy="80" r="' . $r . '" fill="none" stroke-width="26" stroke-dasharray="' . round($d, 2) . ' ' . round($c - $d, 2)
                . '" stroke-dashoffset="' . round(-$lech, 2) . '" transform="rotate(-90 80 80)"><title>' . e($nh . ': ' . tien($gt, false) . ' ' . $don_vi . ' (' . number_format($gt / $tong * 100, 1, ',', '.') . '%)') . '</title></circle>';
            $lech += $d;
        }
        $o .= '<text class="bd-chu bd-giua bd-lon" x="80" y="78">' . e(self::rut_gon($tong)) . '</text><text class="bd-chu bd-giua" x="80" y="96">' . e($don_vi) . '</text></svg><ul class="bd-chu-giai bd-doc">';
        foreach ($muc as $i => [$nh, $gt]) {
            $o .= '<li><i class="bd-o bd-b' . ($i % 6) . '"></i><span class="bd-ten">' . e($nh) . '</span><span class="so">' . number_format($gt / $tong * 100, 1, ',', '.') . '%</span></li>';
        }
        return $o . '</ul></div>';
    }
}
