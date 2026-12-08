<?php
require_once __DIR__ . '/auth.php';
require_login();
$role = $_SESSION['user']['role'];
$uid = (int)$_SESSION['user']['id'];
if ($role === 'pelapor') {
    $stmt = $conn->prepare('SELECT c.*,k.nama_kategori FROM complaints c JOIN categories k ON k.id=c.category_id WHERE c.user_id=? ORDER BY c.tanggal DESC');
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $rows = $stmt->get_result();
    $countStmt = $conn->prepare("SELECT COUNT(*) total, SUM(status='Baru') baru, SUM(status='Diproses') proses, SUM(status='Selesai') selesai FROM complaints WHERE user_id=?");
    $countStmt->bind_param('i', $uid);
    $countStmt->execute();
    $stats = $countStmt->get_result()->fetch_assoc();
} else {
    $rows = $conn->query('SELECT c.*,k.nama_kategori,u.nama AS nama_pelapor FROM complaints c JOIN categories k ON k.id=c.category_id JOIN users u ON u.id=c.user_id ORDER BY FIELD(c.status,"Baru","Diproses","Selesai"),c.tanggal DESC');
    $stats = $conn->query("SELECT COUNT(*) total,SUM(status='Baru') baru,SUM(status='Diproses') proses,SUM(status='Selesai') selesai FROM complaints")->fetch_assoc();
}
layout_start('Dashboard');
?>
<section class="welcome">
<div>
<span class="pill">
<?= $role === 'pelapor' ? 'PORTAL PELAPOR' : 'RUANG KERJA '.strtoupper(e($role)) ?>
</span>
<h2>
<?= $role === 'pelapor' ? 'Halo, '.e($_SESSION['user']['nama']).'.' : 'Halo, '.e($_SESSION['user']['nama']).'.' ?>
</h2>
<p>
<?= $role === 'pelapor' ? 'Buat laporan baru dan pantau perkembangannya di sini.' : 'Berikut ringkasan pengaduan yang masuk ke sekolah.' ?>
</p>
</div>
<?php if ($role === 'pelapor'): ?>
<a class="button" href="complaint_new.php">＋ Buat Pengaduan</a>
<?php elseif ($role === 'admin'): ?>
<a class="button" href="users.php">Kelola Akun →</a>
<?php endif; ?>
</section>
<section class="stats">
<article class="stat">
<span>Total pengaduan</span>
<strong>
<?= (int)($stats['total'] ?? 0) ?>
</strong>
<small>Seluruh laporan</small>
</article>
<article class="stat">
<span>Baru</span>
<strong>
<?= (int)($stats['baru'] ?? 0) ?>
</strong>
<small>Menunggu ditinjau</small>
</article>
<article class="stat">
<span>Diproses</span>
<strong>
<?= (int)($stats['proses'] ?? 0) ?>
</strong>
<small>Sedang ditindaklanjuti</small>
</article>
<article class="stat">
<span>Selesai</span>
<strong>
<?= (int)($stats['selesai'] ?? 0) ?>
</strong>
<small>Sudah ditangani</small>
</article>
</section>
<section class="card table-card">
<div class="section-head">
<div>
<h2>
<?= $role === 'pelapor' ? 'Pengaduan Saya' : 'Daftar Pengaduan' ?>
</h2>
<p class="muted">Pembaruan status laporan dapat dilihat di sini.</p>
</div>
</div>
<?php if ($rows->num_rows): ?>
<div class="table-scroll">
<table>
<thead>
<tr>
<th>No. Pengaduan</th>
<?php if ($role !== 'pelapor') {
    echo '<th>Pelapor</th>';
} ?>
<th>Judul & kategori</th>
<th>Tanggal</th>
<th>Status</th>
<?php if (in_array($role, ['petugas','admin'], true)) {
    echo '<th>Aksi</th>';
} ?>
</tr>
</thead>
<tbody>
<?php while ($row = $rows->fetch_assoc()): ?>
<tr>
<td class="ticket">
<?= e($row['nomor_pengaduan']) ?>
</td>
<?php if ($role !== 'pelapor'): ?>
<td>
<?= e($row['nama_pelapor']) ?>
</td>
<?php endif; ?>
<td>
<strong>
<?= e($row['judul']) ?>
</strong>
<small>
<?= e($row['nama_kategori']) ?>
</small>
<details>
<summary>Lihat isi</summary>
<p>
<?= nl2br(e($row['isi'])) ?>
</p>
</details>
</td>
<td>
<?= e(date('d M Y', strtotime($row['tanggal']))) ?>
</td>
<td>
<span class="status status-<?= strtolower($row['status']) ?>">
<?= e($row['status']) ?>
</span>
</td>
<?php if (in_array($role, ['petugas','admin'], true)): ?>
<td>
<a class="table-link" href="complaint_status.php?id=<?= (int)$row['id'] ?>">Perbarui status →</a>
</td>
<?php endif; ?>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="empty">
<span>◎</span>
<h3>Belum ada pengaduan</h3>
<p>
<?= $role === 'pelapor' ? 'Pengaduan yang kamu buat akan muncul di halaman ini.' : 'Pengaduan baru akan muncul di sini.' ?>
</p>
<?php if ($role === 'pelapor'): ?>
<a class="button" href="complaint_new.php">Buat Pengaduan Pertama</a>
<?php endif; ?>
</div>
<?php endif; ?>
</section>
<?php layout_end(); ?>
