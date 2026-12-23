<?php require __DIR__ . '/../src/db.php'; page_start('Пошук студентів');
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
?>
<form method="get"><input name="q" maxlength="50" value="<?= h($q) ?>"> <button>Шукати</button></form>
<?php
if ($q !== '' && !preg_match('/^[\p{L}\p{N} -]{1,50}$/u', $q)) {
    echo '<p>Можна вводити лише літери, цифри, пробіл і дефіс (до 50 символів).</p>';
} elseif ($q !== '') {
    $st = $pdo->prepare('SELECT id, full_name, group_name, email FROM students WHERE full_name LIKE ?');
    $st->execute(['%' . addcslashes($q, '%_\\') . '%']);

    echo '<p>Результати для: ' . h($q) . '</p>';
    echo '<table border="1"><tr><th>ID</th><th>ПІБ</th><th>Група</th><th>Email</th></tr>';
    foreach ($st as $r) {
        echo '<tr>';
        foreach (['id', 'full_name', 'group_name', 'email'] as $col) echo '<td>' . h((string)$r[$col]) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
}
page_end();
