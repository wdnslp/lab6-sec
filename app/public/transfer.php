<?php require __DIR__ . '/../src/db.php'; page_start('Переказ коштів');
if (!isset($_SESSION['uid'])) { echo 'Спершу увійдіть.'; page_end(); exit; }

function transfer(PDO $pdo, int $from, int $to, string $amount): string {
    $pdo->beginTransaction();
    // блокуємо обидва рядки, завжди за зростанням id
    $st = $pdo->prepare('SELECT id FROM users WHERE id IN (?, ?) ORDER BY id FOR UPDATE');
    $st->execute([$from, $to]);
    if (count($st->fetchAll()) !== 2) {
        $pdo->rollBack();
        return 'Отримувача не знайдено';
    }
    // списуємо, лише якщо грошей вистачає
    $take = $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ? AND balance >= ?');
    $take->execute([$amount, $from, $amount]);
    if ($take->rowCount() !== 1) {
        $pdo->rollBack();
        return 'Недостатньо коштів';
    }
    $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?')->execute([$amount, $to]);
    $pdo->commit();
    return "Переказано $amount користувачу #$to";
}

$uid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $to     = filter_var($_POST['to'] ?? null, FILTER_VALIDATE_INT);
    $amount = v_amount($_POST['amount'] ?? null);

    if (!$to || $to === $uid) $msg = 'Невірний отримувач';
    elseif ($amount === null) $msg = 'Сума має бути більшою за 0, не більше двох знаків після крапки';
    else $msg = transfer($pdo, $uid, $to, $amount);
    echo '<p>' . h($msg) . '</p>';
}

$st = $pdo->prepare('SELECT balance FROM users WHERE id = ?');
$st->execute([$uid]);
echo '<p>Ваш баланс: ' . h($st->fetchColumn()) . '</p>';
?>
<form method="post">
  <?= csrf_input() ?>
  Кому (ID): <input name="to" required> Сума: <input name="amount" required> <button>Надіслати</button>
</form>
<?php page_end();
