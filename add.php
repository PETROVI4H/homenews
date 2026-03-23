<?php
session_start();
require 'db.php';

$user = currentUser();
if (!$user) {
    flash('success', '');
    redirect('login.php');
}

$errors   = [];
$title    = $body = $category = '';

$catLabels = [
    'sale'     => '🏷️ Продажа',
    'services' => '🔧 Услуги',
    'free'     => '🎁 Отдам даром',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']    ?? '');
    $body     = trim($_POST['body']     ?? '');
    $category = $_POST['category'] ?? '';

    if (!$title)                              $errors[] = 'Введите заголовок.';
    if (mb_strlen($title) > 200)              $errors[] = 'Заголовок слишком длинный (макс. 200 символов).';
    if (!$body)                               $errors[] = 'Введите текст объявления.';
    if (!array_key_exists($category, $catLabels)) $errors[] = 'Выберите категорию.';

    if (empty($errors)) {
        $stmt = db()->prepare('INSERT INTO announcements (user_id, title, body, category) VALUES (?, ?, ?, ?)');
        $stmt->execute([$user['id'], $title, $body, $category]);
        flash('success', 'Объявление успешно опубликовано!');
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить объявление — ЖК «Уютный»</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="brand">
            <a href="index.php" class="brand-link">
                <span class="brand-icon">🏡</span>
                <div>
                    <h1>ЖК «Уютный»</h1>
                    <p>Доска объявлений</p>
                </div>
            </a>
        </div>
        <nav class="header-nav">
            <a href="cabinet.php" class="btn btn-outline">Мой кабинет</a>
            <a href="logout.php" class="btn btn-ghost">Выйти</a>
        </nav>
    </div>
</header>

<main class="container narrow">
    <div class="page-card">
        <h2 class="page-title">📋 Новое объявление</h2>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?>
                    <div>⚠ <?= h($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="add-form" novalidate>
            <div class="field">
                <label for="category">Категория *</label>
                <div class="cat-radio-group">
                    <?php foreach ($catLabels as $key => $label): ?>
                        <label class="cat-radio cat-radio-<?= $key ?> <?= $category === $key ? 'selected' : '' ?>">
                            <input type="radio" name="category" value="<?= $key ?>"
                                   <?= $category === $key ? 'checked' : '' ?> required>
                            <?= $label ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="field">
                <label for="title">Заголовок *</label>
                <input type="text" id="title" name="title" value="<?= h($title) ?>"
                       placeholder="Краткое, ёмкое название" maxlength="200" required>
                <small class="field-hint" id="title-counter">0 / 200</small>
            </div>

            <div class="field">
                <label for="body">Текст объявления *</label>
                <textarea id="body" name="body" rows="6"
                          placeholder="Подробное описание, контакты, цена…" required><?= h($body) ?></textarea>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-ghost">Отмена</a>
                <button type="submit" class="btn btn-accent">Опубликовать</button>
            </div>
        </form>
    </div>
</main>

<footer class="site-footer">
    <p>© 2026 ЖК «Уютный» · Все права защищены</p>
</footer>

<script src="script.js"></script>
</body>
</html>
