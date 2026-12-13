<?php
// Чтение настоящего файла Excel 97–2003 (BIFF8/OLE).
// Поддерживается таблица небольшого размера: первый лист, текст и числовые ячейки.
// Используется только для ведомости группы с заголовками в первой строке.
class XlsReader {
    private const END = 0xFFFFFFFE;
    private string $file;
    private int $sectorSize;
    private int $miniSize;
    private array $fat = [];

    private static function u16(string $s, int $i): int {
        return unpack('v', substr($s, $i, 2))[1];
    }
    private static function u32(string $s, int $i): int {
        return unpack('V', substr($s, $i, 4))[1];
    }
    private static function unicode(string $data, bool $wide): string {
        if (!$wide) {
            // Сжатый Unicode BIFF8: каждый байт — младшая часть UTF-16.
            $wideData = '';
            for ($i = 0; $i < strlen($data); $i++) {
                $wideData .= $data[$i] . "\0";
            }
            $data = $wideData;
        }
        $value = iconv('UTF-16LE', 'UTF-8', $data);
        if ($value === false) { throw new RuntimeException('Ошибка кодировки XLS.'); }
        return $value;
    }
    private function sector(int $id): string {
        $offset = ($id + 1) * $this->sectorSize;
        if ($id < 0 || $offset + $this->sectorSize > strlen($this->file)) {
            throw new RuntimeException('Некорректный сектор XLS.');
        }
        return substr($this->file, $offset, $this->sectorSize);
    }
    private function chain(int $start, array $fat, callable $read): string {
        $data = '';
        $visited = [];
        while ($start !== self::END) {
            if (isset($visited[$start]) || !isset($fat[$start])) {
                throw new RuntimeException('Повреждённая цепочка XLS.');
            }
            $visited[$start] = true;
            $data .= $read($start);
            $start = $fat[$start];
        }
        return $data;
    }
    private function stream(string $path): string {
        $data = file_get_contents($path);
        if ($data === false || substr($data, 0, 8) !== hex2bin('D0CF11E0A1B11AE1')) {
            throw new RuntimeException('Ожидается файл Excel .xls (97–2003).');
        }
        $this->file = $data;
        $this->sectorSize = 1 << self::u16($data, 30);
        $this->miniSize = 1 << self::u16($data, 32);
        if (!in_array($this->sectorSize, [512, 4096], true) || $this->miniSize !== 64) {
            throw new RuntimeException('Неподдерживаемый формат XLS.');
        }
        $fatCount = self::u32($data, 44);
        if ($fatCount > 109) {
            throw new RuntimeException('Файл слишком большой для учебного считывателя.');
        }
        for ($i = 0; $i < $fatCount; $i++) {
            $sector = $this->sector(self::u32($data, 76 + 4 * $i));
            foreach (unpack('V*', $sector) as $entry) {
                $this->fat[] = $entry;
            }
        }
        $dir = $this->chain(self::u32($data, 48), $this->fat, fn($id) => $this->sector($id));
        $root = $workbook = null;
        for ($i = 0; $i + 128 <= strlen($dir); $i += 128) {
            $entry = substr($dir, $i, 128);
            $length = self::u16($entry, 64);
            if ($length < 2 || $length > 64) { continue; }
            $name = self::unicode(substr($entry, 0, $length - 2), true);
            $info = ['start' => self::u32($entry, 116), 'size' => self::u32($entry, 120)];
            if (ord($entry[66]) === 5) { $root = $info; }
            if (in_array($name, ['Workbook', 'Book'], true)) { $workbook = $info; }
        }
        if (!$root || !$workbook) {
            throw new RuntimeException('Лист Excel не найден.');
        }
        if ($workbook['size'] >= self::u32($data, 56)) {
            $stream = $this->chain($workbook['start'], $this->fat, fn($id) => $this->sector($id));
        } else {
            $miniFatBytes = $this->chain(self::u32($data, 60), $this->fat, fn($id) => $this->sector($id));
            $miniFat = array_values(unpack('V*', $miniFatBytes));
            $miniStream = $this->chain($root['start'], $this->fat, fn($id) => $this->sector($id));
            $stream = $this->chain($workbook['start'], $miniFat, function ($id) use ($miniStream) {
                return substr($miniStream, $id * $this->miniSize, $this->miniSize);
            });
        }
        return substr($stream, 0, $workbook['size']);
    }

    private static function sharedStrings(string $data): array {
        $count = self::u32($data, 4);
        $pos = 8;
        $strings = [];
        for ($i = 0; $i < $count; $i++) {
            if ($pos + 3 > strlen($data)) {
                throw new RuntimeException('Слишком большая таблица строк XLS. Сохраните небольшой список группы.');
            }
            $length = self::u16($data, $pos);
            $flags = ord($data[$pos + 2]);
            $pos += 3;
            $runs = 0;
            $extra = 0;
            if ($flags & 8) { $runs = self::u16($data, $pos); $pos += 2; }
            if ($flags & 4) { $extra = self::u32($data, $pos); $pos += 4; }
            $wide = (bool) ($flags & 1);
            $size = $length * ($wide ? 2 : 1);
            if ($pos + $size > strlen($data)) {
                throw new RuntimeException('Слишком большая таблица строк XLS.');
            }
            $strings[] = self::unicode(substr($data, $pos, $size), $wide);
            $pos += $size + 4 * $runs + $extra;
        }
        return $strings;
    }

    private static function rk(int $value): float {
        if ($value & 2) {
            // Знаковое 30-битное целое число.
            $number = $value >> 2;
            if ($number & 0x20000000) { $number -= 0x40000000; }
        } else {
            $number = unpack('e', pack('V2', 0, $value & 0xFFFFFFFC))[1];
        }
        return ($value & 1) ? $number / 100 : $number;
    }

    public function read(string $path): array {
        $stream = $this->stream($path);
        $strings = $rows = [];
        $sheetOffset = null;
        $inSheet = false;
        for ($pos = 0; $pos + 4 <= strlen($stream); ) {
            $type = self::u16($stream, $pos);
            $size = self::u16($stream, $pos + 2);
            $payload = substr($stream, $pos + 4, $size);
            if ($size !== strlen($payload)) { break; }
            if (!$inSheet && $type === 0x0085 && $sheetOffset === null) {
                $sheetOffset = self::u32($payload, 0);
            }
            if (!$inSheet && $type === 0x00FC) {
                $strings = self::sharedStrings($payload);
            }
            if (!$inSheet && $type === 0x000A && $sheetOffset !== null) {
                $pos = $sheetOffset;
                $inSheet = true;
                continue;
            }
            if ($inSheet) {
                if ($type === 0x000A) { break; }
                if ($size >= 6 && in_array($type, [0x00FD, 0x0203, 0x027E, 0x00BD], true)) {
                    $row = self::u16($payload, 0);
                    $col = self::u16($payload, 2);
                    if ($type === 0x00FD) {
                        $rows[$row][$col] = $strings[self::u32($payload, 6)] ?? '';
                    } elseif ($type === 0x0203) {
                        $rows[$row][$col] = unpack('e', substr($payload, 6, 8))[1];
                    } elseif ($type === 0x027E) {
                        $rows[$row][$col] = self::rk(self::u32($payload, 6));
                    } elseif ($type === 0x00BD) {
                        for ($i = 4; $i + 6 <= $size - 2; $i += 6, $col++) {
                            $rows[$row][$col] = self::rk(self::u32($payload, $i + 2));
                        }
                    }
                }
            }
            $pos += 4 + $size;
        }
        ksort($rows);
        return $rows;
    }
}
