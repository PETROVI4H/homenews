<?php
session_start();
require 'db.php';

if (currentUser()) redirect('index.php');

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch();

    if ($row && password_verify($password, $row['password_hash'])) {
        $_SESSION['user_id'] = $row['id'];
        flash('success', 'С возвращением, ' . $row['name'] . '!');
        redirect('index.php');
    } else {
        $error = 'Неверный e-mail или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — ЖК «Уютный»</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">

<div class="auth-card">
    <div class="auth-brand">
        <span class="brand-icon-lg">🏡</span>
        <h1>ЖК «Уютный»</h1>
        <p>Войдите в свой аккаунт</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" class="auth-form" novalidate>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= h($email) ?>"
                   placeholder="ivan@example.com" required autofocus>
        </div>
        <div class="field">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password"
                   placeholder="Ваш пароль" required>
        </div>
        <button type="submit" class="btn btn-accent btn-full">Войти</button>
    </form>

    <p class="auth-switch">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
    <p class="auth-switch"><a href="index.php">← Вернуться на главную</a></p>
</div>

</body>
</html>
