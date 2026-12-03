<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();
$user = currentUser();

$stmt = $pdo->prepare("
    SELECT a.id, a.judul, a.created_at, c.nama_kategori,
           (SELECT COUNT(*) FROM comments cm WHERE cm.article_id = a.id) AS total_komentar
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE a.user_id = :user_id
    ORDER BY a.created_at DESC
");
$stmt->execute([':user_id' => $user['id']]);
$articles = $stmt->fetchAll();

$pageTitle = 'Artikel Saya - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Artikel Saya</h1>
        <p class="muted">Daftar artikel yang ditulis oleh <?= e($user['nama']) ?> (<?= e($user['kelas']) ?>).</p>
    </div>
    <a href="create.php" class="btn btn-primary">+ Tulis Artikel Baru</a>
</div>

<?php if (empty($articles)): ?>
    <div class="empty-state">
        <h3>Kamu belum menulis artikel</h3>
        <p>Yuk bagikan tulisan pertamamu di forum SMK Bangun Nusa Bangsa!</p>
        <a href="create.php" class="btn btn-primary">Mulai Menulis</a>
    </div>
<?php else: ?>
    <div class="article-list">
        <?php foreach ($articles as $article): ?>
            <article class="card article-card">
                <div class="article-meta">
                    <span class="badge"><?= e($article['nama_kategori']) ?></span>
                    <span><?= e(formatDateIndo($article['created_at'])) ?></span>
                    <span>&bull; <?= (int) $article['total_komentar'] ?> Komentar</span>
                </div>
                <h2 class="article-title">
                    <a href="article.php?id=<?= (int) $article['id'] ?>"><?= e($article['judul']) ?></a>
                </h2>
                <div class="article-actions">
                    <a href="article.php?id=<?= (int) $article['id'] ?>" class="btn btn-outline btn-sm">Lihat</a>
                    <a href="edit.php?id=<?= (int) $article['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                    <form method="POST" action="delete.php" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
