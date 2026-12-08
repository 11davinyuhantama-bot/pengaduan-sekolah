<?php
require_once __DIR__ . '/auth.php';
require_role('petugas', 'admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $conn->prepare('SELECT c.*,u.nama AS pelapor,k.nama_kategori FROM complaints c JOIN users u ON u.id=c.user_id JOIN categories k ON k.id=c.category_id WHERE c.id=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
if (!$item) {
    http_response_code(404);
    exit('Pengaduan tidak ditemukan.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $status = $_POST['status'] ?? '';
    if (!in_array($status, ['Baru','Diproses','Selesai'], true)) {
        $error = 'Status tidak valid.';
    } else {
        $update = $conn->prepare('UPDATE complaints SET status=? WHERE id=?');
        $update->bind_param('si', $status, $id);
        $update->execute();
        $_SESSION['flash'] = 'Status pengaduan berhasil diperbarui.';
        header('Location: dashboard.php');
        exit;
    }
}
layout_start('Perbarui Status');
?>
<section class="card form-card narrow">
<a class="back-link" href="dashboard.php">← Kembali ke daftar</a>
<span class="pill">PENGADUAN <?= e($item['nomor_pengaduan']) ?>
</span>
<h2>
<?= e($item['judul']) ?>
</h2>
<p class="muted">
<?= e($item['nama_kategori']) ?> · oleh <?= e($item['pelapor']) ?> · <?= e(date('d M Y', strtotime($item['tanggal']))) ?>
</p>
<div class="complaint-body">
<?= nl2br(e($item['isi'])) ?>
</div>
<?php if (!empty($error)): ?>
<div class="error">
<?= e($error) ?>
</div>
<?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<input type="hidden" name="id" value="<?= $id ?>">
<label>Status pengaduan<select name="status">
<?php foreach (['Baru','Diproses','Selesai'] as $s): ?>
<option <?= $item['status'] === $s ? 'selected' : '' ?>>
<?= $s ?>
</option>
<?php endforeach; ?>
</select>
</label>
<button class="button">Simpan Status <span>→</span>
</button>
</form>
</section>
<?php layout_end(); ?>
