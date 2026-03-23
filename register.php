<?php
session_start();
require 'db.php';

if (currentUser()) redirect('index.php');

$errors = [];
$name = $email = $apartment = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']      ?? '');
    $email     = trim($_POST['email']     ?? '');
    $apartment = trim($_POST['apartment'] ?? '');
    $password  = $_POST['password']  ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$name)                          $errors[] = 'Введите ваше имя.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный e-mail.';
    if (strlen($password) < 6)           $errors[] = 'Пароль — минимум 6 символов.';
    if ($password !== $password2)        $errors[] = 'Пароли не совпадают.';

    if (empty($errors)) {
        // Проверка уникальности e-mail
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Этот e-mail уже зарегистрирован.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, apartment) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $hash, $apartment ?: null]);
        $_SESSION['user_id'] = db()->lastInsertId();
        flash('success', 'Добро пожаловать, ' . $name . '! Регистрация прошла успешно.');
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — ЖК «Уютный»</title>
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
        <p>Создайте аккаунт жильца</p>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <div>⚠ <?= h($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="auth-form" novalidate>
        <div class="field">
            <label for="name">Имя и фамилия *</label>
            <input type="text" id="name" name="name" value="<?= h($name) ?>"
                   placeholder="Иван Петров" required>
        </div>
        <div class="field">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" value="<?= h($email) ?>"
                   placeholder="ivan@example.com" required>
        </div>
        <div class="field">
            <label for="apartment">Номер квартиры</label>
            <input type="text" id="apartment" name="apartment" value="<?= h($apartment) ?>"
                   placeholder="45 (необязательно)">
        </div>
        <div class="field">
            <label for="password">Пароль *</label>
            <input type="password" id="password" name="password"
                   placeholder="Минимум 6 символов" required>
        </div>
        <div class="field">
            <label for="password2">Повторите пароль *</label>
            <input type="password" id="password2" name="password2"
                   placeholder="Повторите пароль" required>
        </div>
        <button type="submit" class="btn btn-accent btn-full">Зарегистрироваться</button>
    </form>

    <p class="auth-switch">Уже есть аккаунт? <a href="login.php">Войдите</a></p>
    <p class="auth-switch"><a href="index.php">← Вернуться на главную</a></p>
</div>

</body>
</html>
