<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/tasks.php';

$pbase = param($_POST, 'base', '2');
$pow = param($_POST, 'pow', '5');
$text8 = param($_POST, 'text8', 'Привет, мир!');
$text9 = param($_POST, 'text9', 'Моя лабораторная работа');
$first = param($_POST, 'first', '10');
$second = param($_POST, 'second', '2');
$operation = param($_POST, 'operation');
$powerResult = '';
$calcResult = '';
$powerError = $calcError = $uploadError = '';
$uploadedName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $task = param($_POST, 'task');
    if ($task === 'power') {
        try {
            if (!is_numeric($pbase) || !is_finite((float)$pbase)) {
                throw new InvalidArgumentException('Введите число.');
            }
            $exponent = filter_var($pow, FILTER_VALIDATE_INT);
            if ($exponent === false) {
                throw new InvalidArgumentException('Введите целую степень.');
            }
            $answer = power((float)$pbase, $exponent);
            if (!is_finite((float)$answer)) {
                throw new InvalidArgumentException('Результат слишком велик.');
            }
            $powerResult = $pbase . ' ^ ' . $pow . ' = ' . $answer;
        } catch (Throwable $e) {
            $powerError = $e->getMessage();
        }
    } elseif ($task === 'calculator') {
        try {
            if (!is_numeric($first) || !is_numeric($second) ||
                !is_finite((float)$first) || !is_finite((float)$second)) {
                throw new InvalidArgumentException('Введите два корректных числа.');
            }
            $result = calculate((float)$first, (float)$second, $operation);
            if (!is_finite($result)) {
                throw new InvalidArgumentException('Результат слишком велик.');
            }
            $calcResult = "$first $operation $second = $result";
        } catch (Throwable $e) {
            $calcError = $e->getMessage();
        }
    } elseif ($task === 'upload') {
        // 11. Загружаем обычный файл в закрытое серверное хранилище.
        $file = $_FILES['file'] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $uploadError = 'Не удалось загрузить файл. Проверьте размер и настройки PHP.';
        } elseif ($file['size'] > 5 * 1024 * 1024 || $file['size'] <= 0) {
            $uploadError = 'Разрешены файлы размером до 5 МБ.';
        } else {
            $dir = DATA . '/uploads';
            if (!is_dir($dir)) { mkdir($dir, 0700, true); }
            $target = $dir . '/' . bin2hex(random_bytes(16)) . '.dat';
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $uploadedName = basename(str_replace('\\', '/', $file['name']));
            } else {
                $uploadError = 'Не удалось сохранить файл на сервере.';
            }
        }
    }
}
function tokenField(): void { ?>
    <input type="hidden" name="csrf" value="<?=h(csrf())?>">
<?php }
pageStart('Основные задания PHP');
?>
<div class="lab7-grid">
    <section class="lab7-panel" id="power">
        <h2>1. Рекурсивная степень</h2>
        <form method="post" action="#power">
            <?php tokenField(); ?>
            <input type="hidden" name="task" value="power">
            <label>Число <input type="number" step="any" name="base" value="<?=h($pbase)?>" required></label>
            <label>Степень <input type="number" step="1" name="pow" value="<?=h($pow)?>" required></label>
            <button>Вычислить</button>
        </form>
        <?php notice($powerError, true); ?>
        <?php notice($powerResult !== '' ? $powerResult : ($powerError === '' ? '2 ^ 5 = ' . power(2, 5) : '')); ?>
    </section>
    <section class="lab7-panel"><h2>2. Текущее время</h2><p class="lab7-result"><?=h(currentTime())?></p><p>Московское время</p></section>
    <section class="lab7-panel"><h2>3. Делятся на 3 (while)</h2><p><?=h(implode(', ', multiplesOfThree()))?></p></section>
    <section class="lab7-panel"><h2>4. Чётность (do…while)</h2><pre><?php parity(); ?></pre></section>
    <section class="lab7-panel"><h2>5. Числа от 0 до 9 (for)</h2><p><?php emptyFor(); ?></p></section>
    <section class="lab7-panel"><h2>6. Области и города</h2><pre><?php printRegions(); ?></pre></section>
    <section class="lab7-panel"><h2>7. Города на «К»</h2><pre><?php printRegions(true); ?></pre></section>
    <section class="lab7-panel" id="translit">
        <h2>8. Транслитерация</h2>
        <form method="post" action="#translit">
            <?php tokenField(); ?>
            <input type="hidden" name="task" value="translit">
            <label>Русский текст <input name="text8" value="<?=h($text8)?>" maxlength="500"></label>
            <button>Преобразовать</button>
        </form>
        <p class="lab7-result"><?=h(transliterate($text8))?></p>
    </section>
    <section class="lab7-panel" id="underscore">
        <h2>9. Транслитерация с подчёркиваниями</h2>
        <form method="post" action="#underscore">
            <?php tokenField(); ?>
            <input type="hidden" name="task" value="underscore">
            <label>Русский текст <input name="text9" value="<?=h($text9)?>" maxlength="500"></label>
            <button>Преобразовать</button>
        </form>
        <p class="lab7-result"><?=h(transliterateUnderscore($text9))?></p>
    </section>
    <section class="lab7-panel" id="calculator">
        <h2>10. Калькулятор</h2>
        <form method="post" action="#calculator">
            <?php tokenField(); ?>
            <input type="hidden" name="task" value="calculator">
            <label>Первое число <input type="number" step="any" name="first" value="<?=h($first)?>" required></label>
            <label>Второе число <input type="number" step="any" name="second" value="<?=h($second)?>" required></label>
            <div class="lab7-operations">
                <?php foreach (['+', '-', '*', '/'] as $sign): ?>
                    <button name="operation" value="<?=h($sign)?>"><?=h($sign)?></button>
                <?php endforeach; ?>
            </div>
        </form>
        <?php notice($calcError, true); notice($calcResult); ?>
    </section>
    <section class="lab7-panel" id="upload">
        <h2>11. Загрузка файла</h2>
        <form method="post" enctype="multipart/form-data" action="#upload">
            <?php tokenField(); ?>
            <input type="hidden" name="task" value="upload">
            <label>Файл (до 5 МБ) <input type="file" name="file" required></label>
            <button>Загрузить</button>
        </form>
        <?php notice($uploadError, true); ?>
        <?php if ($uploadedName !== '') { notice('Загружен файл: ' . $uploadedName); } ?>
    </section>
</div>
<?php pageEnd(); ?>
