<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    die('Token keamanan tidak valid.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT user_id FROM articles WHERE id = :id');
$stmt->execute([':id' => $id]);
$article = $stmt->fetch();

if (!$article || !canModifyArticle($article)) {
    http_response_code(403);
    die('Anda tidak memiliki izin untuk menghapus artikel ini.');
}

$del = $pdo->prepare('DELETE FROM articles WHERE id = :id');
$del->execute([':id' => $id]);

header('Location: index.php');
exit;
