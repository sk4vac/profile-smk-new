<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'       => $user['id'],
                    'nama'     => $user['nama'],
                    'nis'      => $user['nis'],
                    'kelas'    => $user['kelas'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                ];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Username atau password salah.';
            }
        }
    }
}

$pageTitle = 'Masuk - Forum SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card auth-card">
    <h1>Masuk ke Forum</h1>
    <p class="muted">Gunakan akun siswa SMK Bangun Nusa Bangsa untuk menulis artikel dan berkomentar.</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sebagai Siswa</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
