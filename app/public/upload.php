<?php require __DIR__ . '/../src/db.php'; page_start('Завантаження файлів');
if (!isset($_SESSION['uid'])) { echo 'Спершу увійдіть.'; page_end(); exit; }

const STORAGE = '/var/www/storage';                  // поза public, за URL недоступно
const TYPES   = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];

function save_file(array $f): string {
    if ($f['error'] !== UPLOAD_ERR_OK) return 'Файл не завантажено';
    if ($f['size'] > 1024 * 1024)      return 'Файл більший за 1 МБ';

    $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset(TYPES[$ext]) || TYPES[$ext] !== $type) return 'Дозволено лише jpg, png і pdf';

    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], STORAGE . '/' . $name)) return 'Не вдалося зберегти файл';
    return 'Файл збережено: ' . $name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['f'])) {
    csrf_check();
    echo '<p>' . h(save_file($_FILES['f'])) . '</p>';
}
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_input() ?>
  <input type="file" name="f" required> <button>Завантажити</button>
</form>
<?php page_end();
