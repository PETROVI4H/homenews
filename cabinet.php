<?php
session_start();
require 'db.php';

$user = currentUser();
if (!$user) redirect('login.php');

// Получаем объявления пользователя
$stmt = db()->prepare(
    'SELECT * FROM announcements WHERE user_id = ? ORDER BY created_at DESC'
);
$stmt->execute([$user['id']]);
$myAds = $stmt->fetchAll();

$catLabels = ['sale' => 'Продажа', 'services' => 'Услуги', 'free' => 'Отдам даром'];
$catIcons  = ['sale' => '🏷️', 'services' => '🔧', 'free' => '🎁'];

// Статистика
$counts = ['sale' => 0, 'services' => 0, 'free' => 0];
foreach ($myAds as $a) $counts[$a['category']]++;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой кабинет — ЖК «Уютный»</title>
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
            <a href="add.php" class="btn btn-accent">+ Подать объявление</a>
            <a href="logout.php" class="btn btn-ghost">Выйти</a>
        </nav>
    </div>
</header>

<main class="container">

    <!-- ---- Профиль ---- -->
    <section class="cabinet-hero">
        <div class="cabinet-avatar">
            <?= mb_substr($user['name'], 0, 1) ?>
        </div>
        <div class="cabinet-info">
            <h2><?= h($user['name']) ?></h2>
            <p><?= h($user['email']) ?>
                <?php if ($user['apartment']): ?>
                    · <strong>кв. <?= h($user['apartment']) ?></strong>
                <?php endif; ?>
            </p>
        </div>
    </section>

    <!-- ---- Статистика ---- -->
    <section class="stats-row">
        <div class="stat-card">
            <span class="stat-num"><?= count($myAds) ?></span>
            <span class="stat-label">Всего объявлений</span>
        </div>
        <?php foreach ($catLabels as $key => $label): ?>
            <div class="stat-card stat-<?= $key ?>">
                <span class="stat-num"><?= $counts[$key] ?></span>
                <span class="stat-label"><?= $catIcons[$key] ?> <?= $label ?></span>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- ---- Мои объявления ---- -->
    <section>
        <div class="section-head">
            <h3>Мои объявления</h3>
            <a href="add.php" class="btn btn-accent btn-sm">+ Новое</a>
        </div>

        <?php if (empty($myAds)): ?>
            <div class="empty-state">
                <span class="empty-icon">📝</span>
                <p>Вы ещё не подавали объявлений.</p>
                <a href="add.php" class="btn btn-accent">Подать первое</a>
            </div>
        <?php else: ?>
            <div class="ads-grid">
                <?php foreach ($myAds as $ad): ?>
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
                                <span class="avatar-mini"><?= mb_substr($user['name'], 0, 1) ?></span>
                                <?= h($user['name']) ?>
                            </span>
                            <a href="delete.php?id=<?= $ad['id'] ?>&ref=cabinet"
                               class="btn-delete" onclick="return confirm('Удалить это объявление?')">✕ Удалить</a>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer class="site-footer">
    <p>© 2026 ЖК «Уютный» · Все права защищены</p>
</footer>

<script src="script.js"></script>
</body>
</html>
