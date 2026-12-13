<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');
define('ROOT', dirname(__DIR__));
define('DATA', ROOT . '/data');
define('LAB7_RENDER', true);

session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();

function h($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function param(array $source, string $name, string $default = ''): string {
    return isset($source[$name]) && is_string($source[$name]) ? $source[$name] : $default;
}

function csrf(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifyCsrf(): void {
    if (!hash_equals(csrf(), param($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Некорректный запрос. Обновите страницу.');
    }
}

function go(string $page): void {
    header('Location: ' . $page, true, 303);
    exit;
}

function loggedIn(): bool {
    return isset($_SESSION['user']) && is_string($_SESSION['user']);
}

function requireLogin(): void {
    if (!loggedIn()) {
        go('login.php');
    }
}

function withUsers(callable $callback, bool $write = false) {
    $path = DATA . '/users.json';
    $file = fopen($path, 'c+');
    if ($file === false) {
        throw new RuntimeException('Нет доступа к хранилищу пользователей.');
    }
    try {
        if (!flock($file, $write ? LOCK_EX : LOCK_SH)) {
            throw new RuntimeException('Не удалось заблокировать хранилище.');
        }
        $raw = stream_get_contents($file);
        $users = $raw === '' ? [] : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($users)) {
            throw new RuntimeException('Хранилище повреждено.');
        }
        $result = $callback($users);
        if ($write) {
            $json = json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
            rewind($file);
            ftruncate($file, 0);
            if (fwrite($file, $json) !== strlen($json)) {
                throw new RuntimeException('Не удалось сохранить данные.');
            }
            fflush($file);
        }
        return $result;
    } finally {
        flock($file, LOCK_UN);
        fclose($file);
    }
}

function rememberPage(string $page): void {
    requireLogin();
    withUsers(function (&$users) use ($page) {
        if (isset($users[$_SESSION['user']])) {
            $users[$_SESSION['user']]['last_page'] = $page;
        }
    }, true);
}

function lastPage(): string {
    $page = withUsers(function ($users) {
        return $users[$_SESSION['user']]['last_page'] ?? 'a.php';
    });
    return in_array($page, ['a.php', 'b.php'], true) ? $page : 'a.php';
}

function theme(): string {
    $theme = param($_COOKIE, 'lab7_theme', 'light');
    return in_array($theme, ['light', 'dark', 'green'], true) ? $theme : 'light';
}

function menu(string $prefix = ''): void {
    ?>
    <div class="lab7-menu">
        <a class="lab7-brand" href="<?=h($prefix)?>index.php">ЛР №7</a>
        <div class="lab7-links">
            <?php if (loggedIn()): ?>
                <a href="<?=h($prefix)?>a.php">Страница А</a>
                <a href="<?=h($prefix)?>b.php">Страница Б</a>
            <?php endif; ?>
            <a href="<?=h($prefix)?>tasks.php">Задания 1–11</a>
            <a href="<?=h($prefix)?>setting.php">Настройки</a>
            <a href="<?=h($prefix)?>groups.php">Группа</a>
            <a href="<?=h($prefix)?>gallery/index.php">Галерея</a>
            <?php if (loggedIn()): ?>
                <form method="post" action="<?=h($prefix)?>logout.php">
                    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
                    <button type="submit">Выйти</button>
                </form>
            <?php else: ?>
                <a href="<?=h($prefix)?>login.php">Вход</a>
                <a href="<?=h($prefix)?>reg.php">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

function themeStyles(string $prefix = ''): void {
    ?>
    <link rel="stylesheet" href="<?=h($prefix)?>css/<?=h(theme())?>.css">
    <link rel="stylesheet" href="<?=h($prefix)?>css/base.css">
    <?php
}

function pageStart(string $title, string $prefix = ''): void {
    ?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?=h($title)?> — ЛР №7</title>
        <?php themeStyles($prefix); ?>
    </head>
    <body class="lab7">
    <?php menu($prefix); ?>
    <main class="lab7-main">
        <h1><?=h($title)?></h1>
    <?php
}

function pageEnd(): void {
    echo '</main></body></html>';
}

function notice(string $message, bool $error = false): void {
    if ($message !== '') {
        echo '<p class="lab7-notice' . ($error ? ' is-error' : '') . '" role="status">' . h($message) . '</p>';
    }
}
