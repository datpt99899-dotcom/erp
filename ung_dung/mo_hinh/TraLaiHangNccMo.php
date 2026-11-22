<?php
declare(strict_types=1);

final class TraLaiHangNccMo extends TraLaiHangMo
{
    protected string $bang = 'tra_lai_hang_ncc';

    public static function loai(): string
    {
        return 'ncc';
    }
}
