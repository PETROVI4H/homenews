<?php
session_start();
require 'db.php';

$user = currentUser();

// ---- Фильтры ----
$category  = $_GET['cat']    ?? '';
$search    = trim($_GET['q'] ?? '');
$validCats = ['sale', 'services', 'free'];

$where  = [];
$params = [];

if ($category && in_array($category, $validCats, true)) {
    $where[]  = 'a.category = ?';
    $params[] = $category;
}
if ($search !== '') {
    $where[]  = 'a.title LIKE ?';
    $params[] = '%' . $search . '%';
}

$sql = '
    SELECT a.*, u.name AS author, u.apartment
    FROM announcements a
    JOIN users u ON u.id = a.user_id
' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . '
    ORDER BY a.created_at DESC
';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$ads  = $stmt->fetchAll();

$catLabels = [
    'sale'     => 'Продажа',
    'services' => 'Услуги',
    'free'     => 'Отдам даром',
];
$catIcons = [
    'sale'     => '🏷️',
    'services' => '🔧',
    'free'     => '🎁',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЖК «Уютный» — Доска объявлений</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="brand">
            <span class="brand-icon">🏡</span>
            <div>
                <h1>ЖК «Уютный»</h1>
                <p>Доска объявлений для жителей</p>
            </div>
        </div>
        <nav class="header-nav">
            <?php if ($user): ?>
                <span class="nav-user">Привет, <?= h($user['name']) ?>!</span>
                <a href="add.php" class="btn btn-accent">+ Подать объявление</a>
                <a href="cabinet.php" class="btn btn-outline">Мой кабинет</a>
                <a href="logout.php" class="btn btn-ghost">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Войти</a>
                <a href="register.php" class="btn btn-accent">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">

    <?php if ($msg = flash('success')): ?>
        <div class="alert alert-success"><?= h($msg) ?></div>
    <?php endif; ?>

    <!-- ---- Поиск и фильтр ---- -->
    <section class="filter-bar">
        <form method="get" class="search-form">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" name="q" value="<?= h($search) ?>"
                       placeholder="Поиск по объявлениям…" class="search-input">
                <?php if ($category): ?>
                    <input type="hidden" name="cat" value="<?= h($category) ?>">
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Найти</button>
        </form>

        <div class="cat-filters">
            <a href="index.php<?= $search ? '?q=' . urlencode($search) : '' ?>"
               class="cat-pill <?= !$category ? 'active' : '' ?>">Все</a>
            <?php foreach ($catLabels as $key => $label): ?>
                <a href="?cat=<?= $key ?><?= $search ? '&q=' . urlencode($search) : '' ?>"
                   class="cat-pill cat-<?= $key ?> <?= $category === $key ? 'active' : '' ?>">
                    <?= $catIcons[$key] ?> <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ---- Список объявлений ---- -->
    <section class="ads-grid">
        <?php if (empty($ads)): ?>
            <div class="empty-state">
                <span class="empty-icon">📭</span>
                <p>Объявлений не найдено.<br>Попробуйте изменить параметры поиска.</p>
                <a href="index.php" class="btn btn-outline">Сбросить фильтры</a>
            </div>
        <?php endif; ?>

        <?php foreach ($ads as $ad): ?>
            <article class="ad-card cat-border-<?= $ad['category'] ?>">
                <div class="ad-card-top">
                    <span class="ad-cat cat-badge-<?= $ad['category'] ?>">
                        <?= $catIcons[$ad['category']] ?> <?= $catLabels[$ad['category']] ?>
                    </span>
                    <time class="ad-date"><?= date('d.m.Y', strtotime($ad['created_at'])) ?></time>
                </div>
                <h2 class="ad-title"><?= h($ad['title']) ?></h2>
                <p class="ad-body"><?= nl2br(h($ad['body'])) ?></p>
                <footer class="ad-footer">
                    <span class="ad-author">
                        <span class="avatar-mini"><?= mb_substr($ad['author'], 0, 1) ?></span>
                        <?= h($ad['author']) ?>
                        <?php if ($ad['apartment']): ?>
                            <span class="ad-apt">кв. <?= h($ad['apartment']) ?></span>
                        <?php endif; ?>
                    </span>
                    <?php if ($user && $user['id'] == $ad['user_id']): ?>
                        <a href="delete.php?id=<?= $ad['id'] ?>&ref=index"
                           class="btn-delete" onclick="return confirm('Удалить объявление?')">✕</a>
                    <?php endif; ?>
                </footer>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<footer class="site-footer">
    <p>© 2026 ЖК «Уютный» · Все права защищены</p>
</footer>

<script src="script.js"></script>
</body>
</html>
