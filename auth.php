<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/config/database.php';
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function require_login(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}
function require_role(string ...$roles): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak. <a href="dashboard.php">Kembali</a>');
    }
}
function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function check_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}
function layout_start(string $title): void
{
    $u = $_SESSION['user'] ?? null;
    echo '<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>' . e($title) . ' · Pengaduan Sekolah</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>';
    echo '<header class="topbar">
<a class="brand" href="dashboard.php">Lapor<span>Sekolah</span>
</a>';
    if ($u) {
        echo '<nav>
<a href="dashboard.php">Dashboard</a>';
        if ($u['role'] === 'pelapor') {
            echo '<a href="complaint_new.php">Buat Pengaduan</a>';
        }
        if ($u['role'] === 'admin') {
            echo '<a href="users.php">Kelola Akun</a>';
        }
        echo '<span class="nav-user">' . e($u['nama']) . ' · ' . e(ucfirst($u['role'])) . '</span>
<form class="inline" method="post" action="logout.php">' . csrf_field() . '<button class="link-button">Keluar</button>
</form>
</nav>';
    }
    echo '</header>
<main class="container">
<div class="page-heading">
<div>
<p class="eyebrow">SISTEM PENGADUAN LAYANAN SEKOLAH</p>
<h1>' . e($title) . '</h1>
</div>
</div>';
    if (!empty($_SESSION['flash'])) {
        echo '<div class="notice">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function layout_end(): void
{
    echo '</main>
<footer>Gunakan data contoh untuk praktik · Sistem Pengaduan Layanan Sekolah</footer>
</body>
</html>';
}
