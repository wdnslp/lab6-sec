<?php require __DIR__ . '/../src/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = v_login((string)($_POST['login'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');

    $st = $pdo->prepare('SELECT id, login, role, password_hash FROM users WHERE login = ?');
    $st->execute([$login]);
    $user = $st->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true);                 // новий ID сесії після входу
        $_SESSION['uid']   = (int)$user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['role']  = $user['role'];
        header('Location: /login.php');
        exit;
    }
    $error = 'Невірний логін або пароль';            // однаково для логіна і пароля
}

page_start('Вхід');
if ($error !== '') echo '<p>' . $error . '</p>';
elseif (isset($_SESSION['login'])) echo '<p>Вітаю, ' . h($_SESSION['login']) . '!</p>';
?>
<form method="post">
  <?= csrf_input() ?>
  Логін: <input name="login" maxlength="30" required> Пароль: <input name="password" type="password" required>
  <button>Увійти</button>
</form>
<?php page_end();
