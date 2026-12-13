<?php
// 1. Возведение в целую степень с помощью рекурсии.
function power($val, $pow) {
    if (!is_int($pow)) {
        throw new InvalidArgumentException('Степень должна быть целым числом.');
    }
    if ($pow === 0) {
        return 1;
    }
    if ($pow < 0) {
        if ($val == 0) {
            throw new InvalidArgumentException('Ноль нельзя возвести в отрицательную степень.');
        }
        // В том числе безопасно для PHP_INT_MIN.
        $half = power($val, intdiv($pow, 2));
        return $half * $half / ($pow % 2 !== 0 ? $val : 1);
    }
    $half = power($val, intdiv($pow, 2));
    return $half * $half * ($pow % 2 !== 0 ? $val : 1);
}

// 2. Склонение слов и текущее время.
function plural(int $number, array $forms): string {
    $last = abs($number) % 100;
    if ($last >= 11 && $last <= 14) {
        return $forms[2];
    }
    switch ($last % 10) {
        case 1: return $forms[0];
        case 2:
        case 3:
        case 4: return $forms[1];
        default: return $forms[2];
    }
}
function currentTime(): string {
    $now = time();
    $hour = (int) date('G', $now);
    $minute = (int) date('i', $now);
    return $hour . ' ' . plural($hour, ['час', 'часа', 'часов']) . ' ' .
        $minute . ' ' . plural($minute, ['минута', 'минуты', 'минут']);
}

// 3. Числа, делящиеся на 3 (while).
function multiplesOfThree(): array {
    $numbers = [];
    $i = 0;
    while ($i <= 100) {
        if ($i % 3 === 0) {
            $numbers[] = $i;
        }
        $i++;
    }
    return $numbers;
}

// 4. Вывод чисел от 0 до 10 (do...while).
function parity(): void {
    $i = 0;
    do {
        if ($i === 0) {
            echo "0 – это ноль\n";
        } elseif ($i % 2 === 0) {
            echo $i . " – четное число\n";
        } else {
            echo $i . " – нечетное число\n";
        }
        $i++;
    } while ($i <= 10);
}

// 5. Цикл for с пустым телом: вывод в выражении обновления.
function emptyFor(): void {
    for ($i = 0; $i < 10; print($i . ' '), $i++) {
        // Здесь пусто.
    }
}

// 6–7. Массив областей; города в первых двух строках взяты из методички.
function regions(): array {
    return [
        'Московская область' => ['Москва', 'Зеленоград', 'Клин', 'Коломна'],
        'Ленинградская область' => ['Санкт-Петербург', 'Всеволожск', 'Павловск', 'Кронштадт'],
        'Рязанская область' => ['Рязань', 'Касимов', 'Скопин', 'Кораблино'],
    ];
}
function printRegions(bool $onlyK = false): void {
    foreach (regions() as $region => $cities) {
        if ($onlyK) {
            $cities = array_filter($cities, function ($city) {
                return strncmp($city, 'К', strlen('К')) === 0;
            });
        }
        echo h($region . ': ' . implode(', ', $cities)) . "\n";
    }
}

// 8. Транслитерация. Два регистра букв, остальные символы сохраняются.
function transliterate(string $text): string {
    $map = [
        'а'=>'a', 'б'=>'b', 'в'=>'v', 'г'=>'g', 'д'=>'d', 'е'=>'e', 'ё'=>'yo',
        'ж'=>'zh', 'з'=>'z', 'и'=>'i', 'й'=>'y', 'к'=>'k', 'л'=>'l', 'м'=>'m',
        'н'=>'n', 'о'=>'o', 'п'=>'p', 'р'=>'r', 'с'=>'s', 'т'=>'t', 'у'=>'u',
        'ф'=>'f', 'х'=>'kh', 'ц'=>'ts', 'ч'=>'ch', 'ш'=>'sh', 'щ'=>'shch',
        'ъ'=>'', 'ы'=>'y', 'ь'=>'', 'э'=>'e', 'ю'=>'yu', 'я'=>'ya',
        'А'=>'A', 'Б'=>'B', 'В'=>'V', 'Г'=>'G', 'Д'=>'D', 'Е'=>'E', 'Ё'=>'Yo',
        'Ж'=>'Zh', 'З'=>'Z', 'И'=>'I', 'Й'=>'Y', 'К'=>'K', 'Л'=>'L', 'М'=>'M',
        'Н'=>'N', 'О'=>'O', 'П'=>'P', 'Р'=>'R', 'С'=>'S', 'Т'=>'T', 'У'=>'U',
        'Ф'=>'F', 'Х'=>'Kh', 'Ц'=>'Ts', 'Ч'=>'Ch', 'Ш'=>'Sh', 'Щ'=>'Shch',
        'Ъ'=>'', 'Ы'=>'Y', 'Ь'=>'', 'Э'=>'E', 'Ю'=>'Yu', 'Я'=>'Ya'
    ];
    return strtr($text, $map);
}

// 9. Транслитерация и замена пробелов на подчёркивания.
function transliterateUnderscore(string $text): string {
    return str_replace(' ', '_', transliterate($text));
}

// 10. Операция выбирается по значению нажатой submit-кнопки.
function calculate(float $a, float $b, string $operation): float {
    switch ($operation) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/':
            if ($b == 0.0) {
                throw new InvalidArgumentException('Деление на ноль невозможно.');
            }
            return $a / $b;
        default:
            throw new InvalidArgumentException('Неизвестная операция.');
    }
}
