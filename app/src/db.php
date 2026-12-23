<?php
// Помилки пишемо в журнал (docker compose logs web), а не на сторінку
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ob_start();                                          // щоб код відповіді можна було змінити після початку сторінки
set_exception_handler(function (Throwable $e) {
    error_log((string)$e);
    ob_clean();
    http_response_code(500);
    echo 'Помилка сервера';
});

// Захисні заголовки
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

// Cookie сесії
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => isset($_SERVER['HTTPS'])]);
session_start();

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        getenv('DB_HOST') ?: 'db', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'secdemo'),
    getenv('DB_USER') ?: '', getenv('DB_PASS') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);

// Екранування виводу
function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// CSRF-токен
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Невірний CSRF-токен');
    }
}
function csrf_input(): string { return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">'; }

// Валідація
function v_login(string $s): ?string { return preg_match('/^[A-Za-z0-9_]{3,30}$/', $s) ? $s : null; }
function v_amount($v): ?string {
    return (is_string($v) && preg_match('/^\d{1,6}(\.\d{1,2})?$/', $v) && (float)$v > 0) ? $v : null;
}

function page_start(string $title): void {
    echo "<!doctype html><html lang='uk'><head><meta charset='utf-8'><title>" . h($title) . "</title></head><body>";
    echo '<h1>' . h($title) . "</h1><p><a href='/'>Головна</a> | <a href='/login.php'>Вхід</a> | <a href='/search.php'>Пошук студентів</a> | "
       . "<a href='/guestbook.php'>Гостьова книга</a> | <a href='/profile.php'>Профіль</a> | "
       . "<a href='/transfer.php'>Переказ</a> | <a href='/upload.php'>Файли</a></p><hr>";
}
function page_end(): void { echo '</body></html>'; }
