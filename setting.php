<?php
require __DIR__ . '/includes/bootstrap.php';
$themes = ['light' => 'Светлое', 'dark' => 'Тёмное', 'green' => 'Зелёное'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $chosen = param($_POST, 'theme');
    if (isset($themes[$chosen])) {
        setcookie('lab7_theme', $chosen, [
            'expires' => time() + 365 * 86400,
            'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
        ]);
        go('setting.php');
    }
}
pageStart('Оформление сайта');
?>
<form method="post" class="lab7-panel auth">
    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
    <p>Выберите стиль. Он сохранится в cookie браузера.</p>
    <?php foreach ($themes as $key => $name): ?>
        <label class="radio"><input type="radio" name="theme" value="<?=h($key)?>" <?=theme() === $key ? 'checked' : ''?>> <?=h($name)?></label>
    <?php endforeach; ?>
    <button type="submit">Сохранить</button>
</form>
<?php pageEnd(); ?>
