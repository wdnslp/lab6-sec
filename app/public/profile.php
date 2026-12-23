<?php require __DIR__ . '/../src/db.php'; page_start('Профіль');
if (!isset($_SESSION['uid'])) { echo 'Спершу увійдіть.'; page_end(); exit; }

$id = filter_var($_GET['id'] ?? $_SESSION['uid'], FILTER_VALIDATE_INT);
if ($id === false || ($id !== $_SESSION['uid'] && $_SESSION['role'] !== 'admin')) {
    http_response_code(403);
    echo 'Немає доступу до цього профілю.';
    page_end();
    exit;
}

$st = $pdo->prepare('SELECT login, email, balance, secret_note FROM users WHERE id = ?');
$st->execute([$id]);
$row = $st->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo '<p>Логін: ' . h($row['login']) . '<br>Email: ' . h($row['email'])
       . '<br>Баланс: ' . h($row['balance']) . '<br>Нотатка: ' . h($row['secret_note']) . '</p>';
} else {
    echo 'Не знайдено';
}
page_end();
