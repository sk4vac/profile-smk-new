<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$nama = '';
$nis = '';
$kelas = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $nis = trim($_POST['nis'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $nis === '' || $kelas === '' || $username === '' || $password === '') {
            $error = 'Semua kolom wajib diisi.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter.';
        } else {
            $check = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
            $check->execute([':username' => $username]);
            if ($check->fetch()) {
                $error = 'Username sudah digunakan, silakan pilih yang lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare('INSERT INTO users (nama, nis, kelas, username, password, role) VALUES (:nama, :nis, :kelas, :username, :password, "siswa")');
                $ins->execute([
                    ':nama'     => $nama,
                    ':nis'      => $nis,
                    ':kelas'    => $kelas,
                    ':username' => $username,
                    ':password' => $hash,
                ]);
                $newUserId = $pdo->lastInsertId();

                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'       => $newUserId,
                    'nama'     => $nama,
                    'nis'      => $nis,
                    'kelas'    => $kelas,
                    'username' => $username,
                    'role'     => 'siswa',
                ];
                header('Location: index.php');
                exit;
            }
        }
    }
}

$pageTitle = 'Daftar Siswa - Forum SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card auth-card">
    <h1>Daftar Akun Siswa</h1>
    <p class="muted">SMK Bangun Nusa Bangsa &mdash; Lengkapi data dirimu untuk mulai menulis artikel.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required placeholder="Contoh: Andi Pratama">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" id="nis" name="nis" value="<?= e($nis) ?>" required placeholder="Contoh: 20260123">
            </div>
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" value="<?= e($kelas) ?>" required placeholder="Contoh: XI RPL 1">
            </div>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required placeholder="Tanpa spasi">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required placeholder="Minimal 6 karakter">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
