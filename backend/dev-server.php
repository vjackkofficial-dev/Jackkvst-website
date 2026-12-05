<?php
// Local dev router for `php -S` (same idea as `php artisan serve`), independent of the working directory.
$public = __DIR__ . '/public';
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
if ($uri !== '/' && is_file($public . $uri)) {
    return false;
}
require_once $public . '/index.php';
