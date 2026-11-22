<?php
declare(strict_types=1);

// Cửa vào duy nhất của hệ thống.
// Máy chủ tích hợp của PHP (php -S): để các tệp tĩnh (css, js, ảnh) được phục vụ bình thường.
if (PHP_SAPI === 'cli-server') {
    $duong = (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($duong !== '/' && is_file(__DIR__ . $duong)) {
        return false;
    }
}

define('GOC', dirname(__DIR__));
require GOC . '/ung_dung/loi/khoi_dong.php';
