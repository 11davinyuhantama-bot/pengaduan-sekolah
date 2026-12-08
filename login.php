<?php
require_once __DIR__ . '/auth.php';
if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id,nama,username,password,role FROM users WHERE username=?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $account = $stmt->get_result()->fetch_assoc();
    if ($account && password_verify($password, $account['password'])) {
        session_regenerate_id(true);
        unset($account['password']);
        $_SESSION['user'] = $account;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
layout_start('Masuk');
?>
<section class="auth-wrap">
<div class="auth-copy">
<span class="pill">RUANG LAPORAN SEKOLAH</span>
<h2>Sampaikan kendala,<br>
<em>pantau tindak lanjutnya.</em>
</h2>
<p>Masuk untuk membuat atau menindaklanjuti pengaduan layanan sekolah.</p>
<div class="auth-note">Setiap laporan tercatat dan diteruskan kepada petugas.</div>
</div>
<div class="card auth-card">
<h2>Selamat datang</h2>
<p class="muted">Masuk dengan akun praktik kamu.</p>
<?php if ($error): ?>
<div class="error">
<?= e($error) ?>
</div>
<?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<label>Username<input name="username" required autocomplete="username" autofocus>
</label>
<label>Password<input type="password" name="password" required autocomplete="current-password">
</label>
<button class="button full">Masuk ke aplikasi <span>→</span>
</button>
</form>
<p class="hint">Akun demo tersedia di README.md.</p>
</div>
</section>
<?php layout_end(); ?>
