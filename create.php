<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$categories = $pdo->query('SELECT id, nama_kategori FROM categories ORDER BY nama_kategori ASC')->fetchAll();
$error = '';
$judul = '';
$konten = '';
$categoryId = '';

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
            $stmt = $pdo->prepare('INSERT INTO articles (user_id, category_id, judul, konten) VALUES (:user_id, :category_id, :judul, :konten)');
            $stmt->execute([
                ':user_id'     => currentUser()['id'],
                ':category_id' => $categoryId,
                ':judul'       => $judul,
                ':konten'      => $konten,
            ]);
            $newId = $pdo->lastInsertId();
            header('Location: article.php?id=' . $newId);
            exit;
        }
    }
}

$pageTitle = 'Tulis Artikel Baru - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card form-card">
    <h1>Tulis Artikel Baru</h1>
    <p class="muted">Bagikan tulisan, tutorial, atau info kegiatan untuk teman-teman SMK Bangun Nusa Bangsa.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="create.php" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input type="text" id="judul" name="judul" maxlength="200" value="<?= e($judul) ?>" required placeholder="Contoh: Pengalaman PKL di Perusahaan Teknologi">
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (int) $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="konten">Isi Artikel</label>
            <textarea id="konten" name="konten" rows="10" required placeholder="Tulis isi artikelmu secara jelas dan sopan..."><?= e($konten) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Publikasikan Artikel</button>
            <a href="index.php" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
