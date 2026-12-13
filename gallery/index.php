<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

$directory = DATA . '/gallery';
$originals = $directory . '/originals';
$thumbnails = $directory . '/thumbnails';
$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];

// Эта же страница выдаёт защищённо хранящийся оригинал или миниатюру.
$imageName = param($_GET, 'image');
if ($imageName !== '') {
    if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|gif|webp)$/D', $imageName, $match)) {
        http_response_code(404); exit;
    }
    $thumb = param($_GET, 'thumb') === '1';
    $file = $thumb ? $thumbnails . '/' . substr($imageName, 0, 32) . '.png' : $originals . '/' . $imageName;
    if (!is_file($file)) { http_response_code(404); exit; }
    session_write_close();
    header('Content-Type: ' . ($thumb ? 'image/png' : $types[$match[1]]));
    header('Content-Length: ' . filesize($file));
    header('Content-Disposition: inline');
    header('X-Content-Type-Options: nosniff');
    readfile($file);
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $file = $_FILES['photo'] ?? null;
    try {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Загрузка не выполнена. Выберите изображение подходящего размера.');
        }
        if ($file['size'] <= 0 || $file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Размер изображения должен быть не более 5 МБ.');
        }
        if (!extension_loaded('gd')) {
            throw new RuntimeException('В PHP необходимо включить расширение GD.');
        }
        $info = @getimagesize($file['tmp_name']);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = array_search($mime, $types, true);
        if ($info === false || $ext === false || ($info['mime'] ?? '') !== $mime) {
            throw new RuntimeException('Разрешены только настоящие JPG, PNG, GIF и WebP.');
        }
        [$width, $height] = $info;
        if ($width < 1 || $height < 1 || $width * $height > 10000000) {
            throw new RuntimeException('Слишком большое разрешение: максимум 10 миллионов пикселей.');
        }

        // Декодируем изображение, затем создаём новую копию не более 320×240.
        $source = @imagecreatefromstring(file_get_contents($file['tmp_name']));
        if ($source === false) {
            throw new RuntimeException('Изображение повреждено или не поддерживается GD.');
        }
        $ratio = min(1, 320 / $width, 240 / $height);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));
        $copy = imagecreatetruecolor($newWidth, $newHeight);
        if (!$copy) { imagedestroy($source); throw new RuntimeException('Не удалось создать миниатюру.'); }
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagefill($copy, 0, 0, imagecolorallocatealpha($copy, 0, 0, 0, 127));
        imagecopyresampled($copy, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        foreach ([$originals, $thumbnails] as $folder) {
            if (!is_dir($folder) && !mkdir($folder, 0700, true)) {
                imagedestroy($source); imagedestroy($copy);
                throw new RuntimeException('Не удалось создать серверное хранилище.');
            }
        }
        $id = bin2hex(random_bytes(16));
        $originalPath = $originals . '/' . $id . '.' . $ext;
        $thumbPath = $thumbnails . '/' . $id . '.png';
        $ok = imagepng($copy, $thumbPath);
        imagedestroy($source);
        imagedestroy($copy);
        if (!$ok || !move_uploaded_file($file['tmp_name'], $originalPath)) {
            @unlink($thumbPath);
            @unlink($originalPath);
            throw new RuntimeException('Не удалось сохранить фотографии.');
        }
        $_SESSION['gallery_message'] = 'Фотография загружена.';
        go('index.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
$message = $_SESSION['gallery_message'] ?? '';
unset($_SESSION['gallery_message']);

$photos = [];
foreach (glob($originals . '/*') ?: [] as $file) {
    $name = basename($file);
    if (preg_match('/^[a-f0-9]{32}\.(jpg|png|gif|webp)$/D', $name) &&
        is_file($thumbnails . '/' . substr($name, 0, 32) . '.png')) {
        $photos[] = $name;
    }
}
pageStart('Фотогалерея', '../');
?>
<section class="lab7-panel">
    <?php notice($error, true); notice($message); ?>
    <form method="post" enctype="multipart/form-data" class="lab7-filter">
        <input type="hidden" name="csrf" value="<?=h(csrf())?>">
        <label>Новое изображение (JPG, PNG, GIF, WebP, до 5 МБ)
            <input type="file" name="photo" accept="image/jpeg,image/png,image/gif,image/webp" required>
        </label>
        <button>Загрузить фотографию</button>
    </form>
</section>
<?php if (!$photos): ?>
    <p>В галерее пока нет фотографий.</p>
<?php else: ?>
    <div class="lab7-gallery">
        <?php foreach ($photos as $photo): ?>
            <a href="index.php?image=<?=h($photo)?>" target="_blank" rel="noopener">
                <img src="index.php?image=<?=h($photo)?>&amp;thumb=1" alt="Открыть оригинал фотографии" loading="lazy">
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php pageEnd(); ?>
