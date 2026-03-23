<?php
// db.php — Подключение к MySQL через PDO
// Измените DB_HOST, DB_NAME, DB_USER, DB_PASS под свою среду.

define('DB_HOST', 'localhost');
define('DB_NAME', 'uytny');
define('DB_USER', 'root');      // ← ваш пользователь MySQL
define('DB_PASS', '');          // ← ваш пароль MySQL
define('DB_CHARSET', 'utf8mb4');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('<p style="font-family:sans-serif;color:red">Ошибка подключения к БД: ' . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }
    return $pdo;
}

// ---------- Вспомогательные функции ----------

function currentUser(): ?array {
    if (!isset($_SESSION['user_id'])) return null;
    $stmt = db()->prepare('SELECT id, name, email, apartment FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function flash(string $key, string $msg = ''): string {
    if ($msg) {
        $_SESSION['flash'][$key] = $msg;
        return '';
    }
    $val = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $val;
}
