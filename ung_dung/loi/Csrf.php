<?php
declare(strict_types=1);

/** Chống tấn công CSRF: mọi yêu cầu POST phải kèm token đúng (trường _csrf hoặc tiêu đề X-CSRF-Token). */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf'];
    }

    public static function hop_le(): bool
    {
        $gui_len = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return is_string($gui_len) && $gui_len !== '' && hash_equals(self::token(), $gui_len);
    }

    public static function kiem_tra(): void
    {
        if (!self::hop_le()) {
            Loi::hien(419, 'Phiên làm việc không còn hiệu lực hoặc yêu cầu không hợp lệ. Hãy tải lại trang rồi thử lại.');
        }
    }
}
