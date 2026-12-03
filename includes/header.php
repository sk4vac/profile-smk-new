<?php
require_once __DIR__ . '/auth.php';
$user = currentUser();
$pageTitle = $pageTitle ?? 'Forum Siswa - SMK Bangun Nusa Bangsa';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="navbar">
    <div class="container navbar-inner">
        <a href="index.php" class="brand">
            <span class="brand-badge">SMK BNB</span>
            <span class="brand-text">
                <strong>SMK Bangun Nusa Bangsa</strong>
                <small>Forum Artikel Siswa</small>
            </span>
        </a>
        <nav class="nav-links">
            <a href="index.php">Beranda</a>
            <?php if ($user): ?>
                <a href="create.php" class="btn btn-primary btn-sm">+ Tulis Artikel</a>
                <a href="my-articles.php">Artikel Saya</a>
                <span class="user-pill"><?= e($user['nama']) ?> (<?= e($user['kelas']) ?>)</span>
                <a href="logout.php" class="btn btn-outline btn-sm">Keluar</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline btn-sm">Masuk</a>
                <a href="register.php" class="btn btn-primary btn-sm">Daftar Siswa</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
