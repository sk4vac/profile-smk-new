<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Forum Artikel Siswa - SMK Bangun Nusa Bangsa';

$search = trim($_GET['q'] ?? '');
$categorySlug = trim($_GET['kategori'] ?? '');

// Ambil daftar kategori
$categories = $pdo->query('SELECT id, nama_kategori, slug FROM categories ORDER BY nama_kategori ASC')->fetchAll();

// Query artikel dengan filter pencarian & kategori
$sql = "
    SELECT a.id, a.judul, a.konten, a.created_at,
           u.nama AS penulis, u.kelas,
           c.nama_kategori, c.slug AS category_slug,
           (SELECT COUNT(*) FROM comments cm WHERE cm.article_id = a.id) AS total_komentar
    FROM articles a
    JOIN users u ON a.user_id = u.id
    JOIN categories c ON a.category_id = c.id
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $sql .= " AND (a.judul LIKE :q1 OR a.konten LIKE :q2 OR u.nama LIKE :q3)";
    $like = '%' . $search . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}

if ($categorySlug !== '') {
    $sql .= " AND c.slug = :slug";
    $params[':slug'] = $categorySlug;
}

$sql .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div>
        <h1>Forum Artikel Siswa SMK Bangun Nusa Bangsa</h1>
        <p>Wadah berbagi gagasan, karya tulis, tutorial teknologi, dan informasi kegiatan siswa.</p>
    </div>
    <div>
        <?php if (isLoggedIn()): ?>
            <a href="create.php" class="btn btn-accent">+ Tulis Artikel Baru</a>
        <?php else: ?>
            <a href="register.php" class="btn btn-accent">Gabung &amp; Mulai Menulis</a>
        <?php endif; ?>
    </div>
</section>

<section class="filter-bar">
    <form method="GET" action="index.php" class="search-form">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari judul artikel, isi, atau nama siswa...">
        <?php if ($categorySlug !== ''): ?>
            <input type="hidden" name="kategori" value="<?= e($categorySlug) ?>">
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($search !== '' || $categorySlug !== ''): ?>
            <a href="index.php" class="btn btn-outline">Reset</a>
        <?php endif; ?>
    </form>

    <div class="category-pills">
        <a href="index.php<?= $search !== '' ? '?q=' . urlencode($search) : '' ?>"
           class="pill <?= $categorySlug === '' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($categories as $cat): ?>
            <?php
            $url = 'index.php?kategori=' . urlencode($cat['slug']);
            if ($search !== '') {
                $url .= '&q=' . urlencode($search);
            }
            ?>
            <a href="<?= e($url) ?>"
               class="pill <?= $categorySlug === $cat['slug'] ? 'active' : '' ?>">
                <?= e($cat['nama_kategori']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="article-list">
    <?php if (empty($articles)): ?>
        <div class="empty-state">
            <h3>Belum ada artikel ditemukan</h3>
            <p>Coba ubah kata kunci pencarian atau jadilah yang pertama menulis artikel di kategori ini.</p>
        </div>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <?php
            $excerpt = mb_strimwidth(strip_tags($article['konten']), 0, 220, '...');
            ?>
            <article class="card article-card">
                <div class="article-meta">
                    <span class="badge"><?= e($article['nama_kategori']) ?></span>
                    <span>Oleh <strong><?= e($article['penulis']) ?></strong> (<?= e($article['kelas']) ?>)</span>
                    <span>&bull; <?= e(formatDateIndo($article['created_at'])) ?></span>
                </div>
                <h2 class="article-title">
                    <a href="article.php?id=<?= (int) $article['id'] ?>"><?= e($article['judul']) ?></a>
                </h2>
                <p class="article-excerpt"><?= nl2br(e($excerpt)) ?></p>
                <div class="article-footer">
                    <span class="comment-count"><?= (int) $article['total_komentar'] ?> Komentar</span>
                    <a href="article.php?id=<?= (int) $article['id'] ?>" class="read-more">Baca Selengkapnya &rarr;</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
