<?php
session_start();
require 'db.php';

$user = currentUser();
if (!$user) redirect('login.php');

$id  = (int)($_GET['id'] ?? 0);
$ref = ($_GET['ref'] ?? '') === 'cabinet' ? 'cabinet.php' : 'index.php';

if ($id) {
    // Удаляем только своё объявление
    $stmt = db()->prepare('DELETE FROM announcements WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $user['id']]);
    if ($stmt->rowCount()) {
        flash('success', 'Объявление удалено.');
    }
}

redirect($ref);
