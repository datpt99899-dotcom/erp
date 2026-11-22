<?php
declare(strict_types=1);

/** Phân trang danh sách. Đọc trang hiện tại từ ?trang=, giữ nguyên các tham số lọc khác. */
final class PhanTrang
{
    public int $trang;
    public int $tong_trang;
    public int $lech;

    public function __construct(public int $tong, public int $kich_thuoc = 0)
    {
        $this->kich_thuoc = $kich_thuoc > 0 ? $kich_thuoc : (int) cau_hinh('so_dong_moi_trang', 50);
        $this->tong_trang = max(1, (int) ceil($tong / $this->kich_thuoc));
        $this->trang = min(max(1, (int) ($_GET['trang'] ?? 1)), $this->tong_trang);
        $this->lech = ($this->trang - 1) * $this->kich_thuoc;
    }

    public function tu(): int
    {
        return $this->tong === 0 ? 0 : $this->lech + 1;
    }

    public function den(): int
    {
        return min($this->tong, $this->lech + $this->kich_thuoc);
    }

    /** Địa chỉ của một trang, giữ các tham số lọc đang dùng. */
    public function lien_ket(int $trang): string
    {
        $tham_so = $_GET;
        $tham_so['trang'] = $trang;
        $duong_dan = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
        return $duong_dan . '?' . http_build_query($tham_so);
    }
}
