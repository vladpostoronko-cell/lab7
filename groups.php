<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/XlsReader.php';

$filter = trim(param($_GET, 'name'));
$loaded = param($_GET, 'load') === '1';
$students = [];
$error = '';
if ($loaded) {
    try {
        $rows = (new XlsReader())->read(DATA . '/groups.xls');
        $headers = $rows[0] ?? [];
        if (($headers[1] ?? '') !== 'Фамилия' || ($headers[2] ?? '') !== 'Имя') {
            throw new RuntimeException('В первой строке XLS должны быть заголовки: №, Фамилия, Имя, Отчество.');
        }
        foreach ($rows as $i => $row) {
            if ($i === 0 || empty($row[2])) { continue; }
            // /iu обеспечивает регистронезависимый поиск кириллицы.
            if ($filter !== '' && !preg_match('/' . preg_quote($filter, '/') . '/iu', (string) $row[2])) {
                continue;
            }
            $students[] = $row;
        }
    } catch (Throwable $e) {
        $error = 'Ошибка чтения Excel: ' . $e->getMessage();
    }
}
pageStart('Список группы ИВТ-2');
?>
<section class="lab7-panel">
    <form method="get" class="lab7-filter">
        <label>Фильтр по имени <input name="name" value="<?=h($filter)?>" placeholder="Например, Кирилл"></label>
        <button name="load" value="1">Считать список из XLS</button>
        <?php if ($loaded): ?><a href="groups.php?load=1">Сбросить фильтр</a><?php endif; ?>
    </form>
    <?php notice($error, true); ?>
    <?php if ($loaded && $error === ''): ?>
        <p>Найдено: <?=count($students)?></p>
        <div class="lab7-table-wrap">
            <table class="lab7-table">
                <thead><tr><th>№</th><th>Фамилия</th><th>Имя</th><th>Отчество</th></tr></thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                    <?php for ($col = 0; $col < 4; $col++): ?><td><?=h($student[$col] ?? '')?></td><?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (!$students): ?><p>Студенты с таким именем не найдены.</p><?php endif; ?>
    <?php endif; ?>
</section>
<?php pageEnd(); ?>
