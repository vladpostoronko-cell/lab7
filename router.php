<?php
// Защита закрытых данных при запуске через встроенный PHP-сервер.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
if (preg_match('~(?:^|/)(data|includes)(?:/|$)~i', $path) ||
    preg_match('~(?:^|/)\.[^/]+~', $path)) {
    http_response_code(403);
    exit('Доступ запрещён.');
}
return false;
