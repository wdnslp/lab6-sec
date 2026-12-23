<?php require __DIR__ . '/../src/db.php';

// прибирає керуючі символи (крім переносу рядка) і пробіли по краях
function clean(string $s): string { return trim(preg_replace('/[^\P{Cc}\n]/u', '', $s) ?? ''); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $author = clean((string)($_POST['author'] ?? ''));
    $body   = clean((string)($_POST['body'] ?? ''));

    if (mb_strlen($author) < 2 || mb_strlen($author) > 50) {
        $error = "Ім'я має бути від 2 до 50 символів";
    } elseif ($body === '' || mb_strlen($body) > 500) {
        $error = 'Повідомлення має бути від 1 до 500 символів';
    } else {
        $pdo->prepare('INSERT INTO messages (author, body) VALUES (?, ?)')->execute([$author, $body]);
        header('Location: /guestbook.php');
        exit;
    }
}

page_start('Гостьова книга');
if ($error !== '') echo '<p>' . h($error) . '</p>';
?>
<form method="post">
  <?= csrf_input() ?>
  Ім'я: <input name="author" maxlength="50" required><br>
  <textarea name="body" rows="3" cols="40" maxlength="500" required></textarea><br><button>Надіслати</button>
</form><hr>
<?php
foreach ($pdo->query('SELECT author, body, created_at FROM messages ORDER BY id DESC') as $m) {
    echo '<p><b>' . h($m['author']) . '</b> (' . h($m['created_at']) . '):<br>' . nl2br(h($m['body'])) . '</p>';
}
page_end();
