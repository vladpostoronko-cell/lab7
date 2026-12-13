<?php
require __DIR__ . '/includes/bootstrap.php';
if (loggedIn()) { go('index.php'); }
$error = '';
$login = trim(param($_POST, 'login'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $password = param($_POST, 'password');
    if (!preg_match('/^[a-zA-Z0-9_-]{3,32}$/', $login)) {
        $error = 'Логин: от 3 до 32 латинских букв, цифр, дефисов или подчёркиваний.';
    } elseif (strlen($password) < 6 || strlen($password) > 72) {
        $error = 'Пароль должен содержать от 6 до 72 байт.';
    } elseif ($password !== param($_POST, 'repeat')) {
        $error = 'Пароли не совпадают.';
    } else {
        $key = strtolower($login);
        try {
            $created = withUsers(function (&$users) use ($key, $password) {
                if (isset($users[$key])) { return false; }
                $users[$key] = [
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'last_page' => null
                ];
                return true;
            }, true);
            if ($created) {
                session_regenerate_id(true);
                $_SESSION['user'] = $key;
                go('index.php');
            }
            $error = 'Такой логин уже существует.';
        } catch (Throwable $e) {
            $error = 'Не удалось сохранить пользователя. Проверьте права доступа к data.';
        }
    }
}
pageStart('Регистрация');
?>
<form method="post" class="lab7-panel auth">
    <?php notice($error, true); ?>
    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
    <label>Логин <input name="login" value="<?=h($login)?>" required minlength="3" maxlength="32" autocomplete="username"></label>
    <label>Пароль <input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
    <label>Повторите пароль <input type="password" name="repeat" required minlength="6" autocomplete="new-password"></label>
    <button type="submit">Зарегистрироваться</button>
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</form>
<?php pageEnd(); ?>
