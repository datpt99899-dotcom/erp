<?php
declare(strict_types=1);

final class TraLaiHangKhachMo extends TraLaiHangMo
{
    protected string $bang = 'tra_lai_hang_khach';

    public static function loai(): string
    {
        return 'khach';
    }
}
