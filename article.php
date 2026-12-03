<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.*, u.nama AS penulis, u.kelas, c.nama_kategori
    FROM articles a
    JOIN users u ON a.user_id = u.id
    JOIN categories c ON a.category_id = c.id
    WHERE a.id = :id
");
$stmt->execute([':id' => $id]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="empty-state"><h2>Artikel tidak ditemukan</h2><a href="index.php" class="btn btn-primary">Kembali ke Beranda</a></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireLogin();
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $komentar = trim($_POST['komentar'] ?? '');
        if ($komentar === '') {
            $error = 'Komentar tidak boleh kosong.';
        } else {
            $ins = $pdo->prepare('INSERT INTO comments (article_id, user_id, komentar) VALUES (:article_id, :user_id, :komentar)');
            $ins->execute([
                ':article_id' => $id,
                ':user_id'    => currentUser()['id'],
                ':komentar'   => $komentar,
            ]);
            header('Location: article.php?id=' . $id . '#komentar');
            exit;
        }
    }
}

$cStmt = $pdo->prepare("
    SELECT cm.*, u.nama, u.kelas
    FROM comments cm
    JOIN users u ON cm.user_id = u.id
    WHERE cm.article_id = :id
    ORDER BY cm.created_at ASC
");
$cStmt->execute([':id' => $id]);
$comments = $cStmt->fetchAll();

$pageTitle = $article['judul'] . ' - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb">
    <a href="index.php">&larr; Kembali ke Forum</a>
</div>

<article class="card article-detail">
    <div class="article-meta">
        <span class="badge"><?= e($article['nama_kategori']) ?></span>
        <span>Oleh <strong><?= e($article['penulis']) ?></strong> (<?= e($article['kelas']) ?>)</span>
        <span>&bull; <?= e(formatDateIndo($article['created_at'])) ?></span>
    </div>

    <h1><?= e($article['judul']) ?></h1>

    <?php if (canModifyArticle($article)): ?>
        <div class="article-actions">
            <a href="edit.php?id=<?= (int) $article['id'] ?>" class="btn btn-outline btn-sm">Edit Artikel</a>
            <form method="POST" action="delete.php" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');" style="display:inline;">
                <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="article-body">
        <?= nl2br(e($article['konten'])) ?>
    </div>
</article>

<section id="komentar" class="card comments-section">
    <h3>Diskusi &amp; Komentar (<?= count($comments) ?>)</h3>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (isLoggedIn()): ?>
        <form method="POST" action="article.php?id=<?= (int) $id ?>" class="comment-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <textarea name="komentar" rows="3" placeholder="Tulis komentar atau tanggapanmu di sini..." required></textarea>
            <button type="submit" class="btn btn-primary">Kirim Komentar</button>
        </form>
    <?php else: ?>
        <p class="login-prompt">
            <a href="login.php">Masuk</a> atau <a href="register.php">Daftar</a> untuk ikut berdiskusi di artikel ini.
        </p>
    <?php endif; ?>

    <div class="comment-list">
        <?php if (empty($comments)): ?>
            <p class="muted">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
        <?php else: ?>
            <?php foreach ($comments as $cm): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <strong><?= e($cm['nama']) ?></strong>
                        <span class="muted">(<?= e($cm['kelas']) ?>) &bull; <?= e(formatDateIndo($cm['created_at'])) ?></span>
                    </div>
                    <p><?= nl2br(e($cm['komentar'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
