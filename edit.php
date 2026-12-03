<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = :id');
$stmt->execute([':id' => $id]);
$article = $stmt->fetch();

if (!$article || !canModifyArticle($article)) {
    http_response_code(403);
    die('Anda tidak memiliki izin untuk mengedit artikel ini.');
}

$categories = $pdo->query('SELECT id, nama_kategori FROM categories ORDER BY nama_kategori ASC')->fetchAll();
$error = '';
$judul = $article['judul'];
$konten = $article['konten'];
$categoryId = (int) $article['category_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $judul = trim($_POST['judul'] ?? '');
        $konten = trim($_POST['konten'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);

        if ($judul === '' || $konten === '' || $categoryId <= 0) {
            $error = 'Judul, kategori, dan isi artikel wajib diisi.';
        } elseif (mb_strlen($judul) > 200) {
            $error = 'Judul maksimal 200 karakter.';
        } else {
            $upd = $pdo->prepare('UPDATE articles SET category_id = :category_id, judul = :judul, konten = :konten WHERE id = :id');
            $upd->execute([
                ':category_id' => $categoryId,
                ':judul'       => $judul,
                ':konten'      => $konten,
                ':id'          => $id,
            ]);
            header('Location: article.php?id=' . $id);
            exit;
        }
    }
}

$pageTitle = 'Edit Artikel - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card form-card">
    <h1>Edit Artikel</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= (int) $id ?>" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input type="text" id="judul" name="judul" maxlength="200" value="<?= e($judul) ?>" required>
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="konten">Isi Artikel</label>
            <textarea id="konten" name="konten" rows="10" required><?= e($konten) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="article.php?id=<?= (int) $id ?>" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
