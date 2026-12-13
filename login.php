<?php
require __DIR__ . '/includes/bootstrap.php';
if (loggedIn()) { go('index.php'); }
$error = '';
$login = trim(param($_POST, 'login'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $key = strtolower($login);
    try {
        $user = withUsers(function ($users) use ($key) { return $users[$key] ?? null; });
        if ($user && password_verify(param($_POST, 'password'), $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $key;
            go('index.php');
        }
        $error = 'Неверный логин или пароль.';
    } catch (Throwable $e) {
        $error = 'Не удалось открыть хранилище пользователей.';
    }
}
pageStart('Вход в систему');
?>
<form method="post" class="lab7-panel auth">
    <?php notice($error, true); ?>
    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
    <label>Логин <input name="login" value="<?=h($login)?>" required autocomplete="username"></label>
    <label>Пароль <input type="password" name="password" required autocomplete="current-password"></label>
    <button type="submit">Войти</button>
    <p>Нет аккаунта? <a href="reg.php">Зарегистрироваться</a></p>
</form>
<?php pageEnd(); ?>
