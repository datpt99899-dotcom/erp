<?php
declare(strict_types=1);

/** Máy khách HTTP nhỏ: giữ phiên, lấy mã CSRF, đọc giá trị mặc định của biểu mẫu và gửi lại. */
final class MayKhach
{
    public int $so_thao_tac = 0;
    public int $so_loi = 0;
    public string $trang = '';
    private \CurlHandle $ch;
    private string $cookie;
    private string $csrf = '';

    public function __construct(private string $goc)
    {
        $this->cookie = tempnam(sys_get_temp_dir(), 'erp_mau_');
        $this->ch = curl_init();
        curl_setopt_array($this->ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_COOKIEJAR => $this->cookie, CURLOPT_COOKIEFILE => $this->cookie, CURLOPT_TIMEOUT => 120, CURLOPT_FOLLOWLOCATION => false]);
    }

    public function __destruct()
    {
        @unlink($this->cookie);
    }

    /** @return array{0:int,1:string,2:string} mã HTTP, nội dung, địa chỉ chuyển hướng */
    public function lay(string $duong): array
    {
        curl_setopt_array($this->ch, [CURLOPT_URL => $this->goc . $duong, CURLOPT_HTTPGET => true]);
        return $this->chay();
    }

    /** @param list<array{0:string,1:string}> $truong */
    public function gui(string $duong, array $truong): array
    {
        $this->so_thao_tac++;
        $cap = [['_csrf', $this->csrf]];
        foreach ($truong as $c) {
            $cap[] = $c;
        }
        $chuoi = implode('&', array_map(static fn(array $c): string => rawurlencode($c[0]) . '=' . rawurlencode($c[1]), $cap));
        curl_setopt_array($this->ch, [CURLOPT_URL => $this->goc . $duong, CURLOPT_POST => true, CURLOPT_POSTFIELDS => $chuoi]);
        return $this->chay();
    }

    private function chay(): array
    {
        $r = curl_exec($this->ch);
        if ($r === false) {
            throw new RuntimeException('Không kết nối được: ' . curl_error($this->ch));
        }
        $ma = (int) curl_getinfo($this->ch, CURLINFO_RESPONSE_CODE);
        $kt = (int) curl_getinfo($this->ch, CURLINFO_HEADER_SIZE);
        $dau = substr($r, 0, $kt);
        $than = substr($r, $kt);
        $lc = preg_match('/^location:\s*(\S+)/mi', $dau, $m) ? $m[1] : '';
        if (preg_match('/name="_csrf" value="([^"]+)"/', $than, $m)) {
            $this->csrf = html_entity_decode($m[1]);
        }
        $this->trang = $than;
        return [$ma, $than, $lc];
    }

    public function dang_nhap(string $cong_ty, string $ten, string $mk): void
    {
        $this->lay('/dang-nhap');
        [$ma, , $lc] = $this->gui('/dang-nhap', [['ma_cong_ty', $cong_ty], ['ten_dang_nhap', $ten], ['mat_khau', $mk]]);
        if ($ma !== 302 && $ma !== 303) {
            throw new RuntimeException('Đăng nhập không thành công (mã ' . $ma . '). Kiểm tra mã công ty, tài khoản, mật khẩu.');
        }
        [$m2, , $l2] = $this->lay('/bang-dieu-khien');
        if ($m2 !== 200) {
            throw new RuntimeException('Tài khoản cần đổi mật khẩu hoặc không vào được bảng điều khiển (mã ' . $m2 . ' ' . $l2 . '). Hãy đổi mật khẩu trước rồi chạy lại.');
        }
    }

    /**
     * Đọc các trường mặc định của biểu mẫu (trừ mẫu dòng trong <template>).
     * @return list<array{0:string,1:string}>
     */
    public static function truong_mac_dinh(string $html): array
    {
        $html = preg_replace('#<template.*?</template>#s', '', $html) ?? $html;
        $html = preg_replace('#<datalist.*?</datalist>#s', '', $html) ?? $html;
        $d = new DOMDocument();
        @$d->loadHTML('<?xml encoding="utf-8"?>' . $html);
        $forms = $d->getElementsByTagName('form');
        $form = null;
        foreach ($forms as $f) {
            if (strtolower($f->getAttribute('method')) === 'post' && !str_contains($f->getAttribute('action'), 'dang-xuat') && !str_contains($f->getAttribute('action'), 'thanh-phai') && !str_contains($f->getAttribute('action'), 'doi-cong-ty')) {
                $form = $f;
                if ($f->getElementsByTagName('input')->length > 2) {
                    break;
                }
            }
        }
        $kq = [];
        if (!$form) {
            return $kq;
        }
        $x = new DOMXPath($d);
        foreach ($x->query('.//input|.//select|.//textarea', $form) as $n) {
            /** @var DOMElement $n */
            $ten = $n->getAttribute('name');
            if ($ten === '' || $ten === '_csrf' || $n->hasAttribute('disabled')) {
                continue;
            }
            $tag = $n->tagName;
            if ($tag === 'select') {
                $chon = null;
                $dau = null;
                foreach ($n->getElementsByTagName('option') as $o) {
                    $dau ??= $o->getAttribute('value');
                    if ($o->hasAttribute('selected')) {
                        $chon = $o->getAttribute('value');
                    }
                }
                $kq[] = [$ten, $chon ?? $dau ?? ''];
            } elseif ($tag === 'textarea') {
                $kq[] = [$ten, $n->textContent];
            } else {
                $loai = strtolower($n->getAttribute('type') ?: 'text');
                if ($loai === 'checkbox' || $loai === 'radio') {
                    if ($n->hasAttribute('checked')) {
                        $kq[] = [$ten, $n->getAttribute('value') ?: 'on'];
                    }
                } elseif ($loai !== 'submit' && $loai !== 'button' && $loai !== 'file') {
                    $kq[] = [$ten, $n->getAttribute('value')];
                }
            }
        }
        return $kq;
    }

    /** Ghi đè/thêm trường: $gia_tri là mảng phẳng tên => giá trị (mảng con sẽ được duỗi ra dạng a[b][c]). */
    public static function tron(array $truong, array $ghi_de): array
    {
        $phang = [];
        $duoi = static function (array $a, string $tien) use (&$duoi, &$phang): void {
            foreach ($a as $k => $v) {
                $ten = $tien === '' ? (string) $k : $tien . '[' . $k . ']';
                if (is_array($v)) {
                    $duoi($v, $ten);
                } else {
                    $phang[$ten] = (string) $v;
                }
            }
        };
        $duoi($ghi_de, '');
        $kq = [];
        $da = [];
        foreach ($truong as [$t, $v]) {
            if (array_key_exists($t, $phang)) {
                if (!isset($da[$t])) {
                    $kq[] = [$t, $phang[$t]];
                    $da[$t] = true;
                }
            } else {
                $kq[] = [$t, $v];
            }
        }
        foreach ($phang as $t => $v) {
            if (!isset($da[$t])) {
                $kq[] = [$t, $v];
            }
        }
        return $kq;
    }

    /** Mở biểu mẫu, ghi đè trường rồi gửi. Trả về [thành công?, địa chỉ chuyển hướng, nội dung]. */
    public function nop(string $duong_form, array $ghi_de, ?string $duong_gui = null, bool $giu_mac_dinh = true): array
    {
        [$ma, $html] = $this->lay($duong_form);
        if ($ma !== 200) {
            return $this->hong("Không mở được $duong_form (mã $ma)", $html);
        }
        $tr = $giu_mac_dinh ? self::truong_mac_dinh($html) : [];
        return $this->gui_va_xet($duong_gui ?? $this->hanh_dong($html, strtok($duong_form, '?')), self::tron($tr, $ghi_de), $duong_form);
    }

    /** Địa chỉ gửi của biểu mẫu (đã bỏ phần thư mục gốc của hệ thống). */
    private function hanh_dong(string $html, string $mac_dinh): string
    {
        $goc = (string) parse_url($this->goc, PHP_URL_PATH);
        if (preg_match_all('#<form[^>]*method="post"[^>]*action="([^"]+)"#i', $html, $m)) {
            foreach ($m[1] as $a) {
                $a = html_entity_decode($a);
                if (str_contains($a, 'dang-xuat') || str_contains($a, 'thanh-phai') || str_contains($a, 'doi-cong-ty') || str_contains($a, 'tim-kiem')) {
                    continue;
                }
                return ($goc !== '' && str_starts_with($a, $goc)) ? substr($a, strlen($goc)) : $a;
            }
        }
        return $mac_dinh;
    }

    public function gui_va_xet(string $duong, array $truong, string $nhan = ''): array
    {
        [$ma, $html, $lc] = $this->gui($duong, $truong);
        if ($ma === 302 || $ma === 303) {
            return [true, $lc, $html];
        }
        return $this->hong("POST $duong → $ma", $html);
    }

    /** Gửi một nút POST đơn giản (xác nhận, ghi sổ...). Cần đã lấy mã CSRF từ một trang trước đó. */
    public function nut(string $duong, array $them = []): array
    {
        $cap = [];
        foreach ($them as $k => $v) {
            $cap[] = [$k, (string) $v];
        }
        return $this->gui_va_xet($duong, $cap);
    }

    private function hong(string $tt, string $html): array
    {
        $this->so_loi++;
        $loi = [];
        if (preg_match_all('#<li>(.*?)</li>#s', (string) (preg_match('#thong-bao-hop loi.*?</ul>#s', $html, $m) ? $m[0] : ''), $mm)) {
            $loi = array_map(static fn(string $s): string => html_entity_decode(strip_tags($s)), $mm[1]);
        }
        if (!$loi && preg_match('#<h1[^>]*>(.*?)</h1>#s', $html, $m)) {
            $loi[] = trim(html_entity_decode(strip_tags($m[1])));
        }
        fwrite(STDERR, "  ! $tt: " . implode(' | ', $loi) . "\n");
        return [false, '', $html];
    }

    /** Đọc các lựa chọn của một ô chọn: nhãn => giá trị. */
    public function lua_chon(string $duong, string $ten_o): array
    {
        [, $html] = $this->lay($duong);
        $kq = [];
        if (preg_match('#<select[^>]*name="' . preg_quote($ten_o, '#') . '"[^>]*>(.*?)</select>#s', $html, $m)) {
            preg_match_all('#<option value="([^"]*)"[^>]*>(.*?)</option>#s', $m[1], $mm, PREG_SET_ORDER);
            foreach ($mm as $o) {
                $kq[trim(html_entity_decode(strip_tags($o[2])))] = $o[1];
            }
        }
        return $kq;
    }

    /** Tìm giá trị của lựa chọn có nhãn bắt đầu bằng $tien_to. */
    public static function chon(array $map, string $tien_to): string
    {
        foreach ($map as $nhan => $gt) {
            if (str_starts_with((string) $nhan, $tien_to)) {
                return (string) $gt;
            }
        }
        return '';
    }

    /** Tìm id của bản ghi đầu tiên trên trang danh sách khi tìm theo từ khóa. */
    public function id_theo_ma(string $ds, string $q): int
    {
        [, $h] = $this->lay($ds . '?q=' . rawurlencode($q));
        return preg_match('#href="[^"]*' . preg_quote($ds, '#') . '/(\d+)/sua"#', $h, $m) ? (int) $m[1] : 0;
    }

    /** Id lớn nhất xuất hiện trên trang đầu của danh sách (chứng từ vừa tạo). */
    public function id_moi_nhat(string $ds, string $tham_so = ''): int
    {
        [, $h] = $this->lay($ds . $tham_so);
        preg_match_all('#href="[^"]*' . preg_quote($ds, '#') . '/(\d+)(?:/[a-z\-]+)?["?]#', $h, $m);
        return $m[1] ? max(array_map('intval', $m[1])) : 0;
    }

    /** Lấy mã số (id) cuối cùng từ địa chỉ chuyển hướng dạng /xxx/123 */
    public static function id_tu(string $lc): int
    {
        return preg_match('#/(\d+)(?:/[a-z\-]+)?(?:\?.*)?$#', $lc, $m) ? (int) $m[1] : 0;
    }
}
