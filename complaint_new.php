<?php
require_once __DIR__ . '/auth.php';
require_role('pelapor');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $category = (int)($_POST['category_id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($category < 1 || $judul === '' || $isi === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {
        $check = $conn->prepare('SELECT id FROM categories WHERE id=?');
        $check->bind_param('i', $category);
        $check->execute();
        if (!$check->get_result()->num_rows) {
            $error = 'Pilih kategori yang tersedia.';
        } else {
            $uid = (int)$_SESSION['user']['id'];
            $nomor = 'PGD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
            $stmt = $conn->prepare('INSERT INTO complaints(nomor_pengaduan,user_id,category_id,judul,isi) VALUES(?,?,?,?,?)');
            $stmt->bind_param('siiss', $nomor, $uid, $category, $judul, $isi);
            $stmt->execute();
            $_SESSION['flash'] = 'Pengaduan berhasil dikirim dengan nomor '.$nomor.'.';
            header('Location: dashboard.php');
            exit;
        }
    }
}
$categories = $conn->query('SELECT id,nama_kategori FROM categories ORDER BY nama_kategori');
layout_start('Buat Pengaduan');
?>
<div class="form-layout">
<aside class="form-aside">
<span class="pill">FORMULIR PELAPOR</span>
<h2>Ceritakan apa yang perlu diperbaiki.</h2>
<p>Isi laporan dengan jelas agar petugas dapat memahami dan menindaklanjutinya.</p>
<ul>
<li>Gunakan data contoh untuk praktik.</li>
<li>Hindari mencantumkan informasi pribadi.</li>
<li>Nomor dan tanggal laporan dibuat otomatis.</li>
</ul>
</aside>
<section class="card form-card">
<div class="section-head">
<div>
<h2>Detail pengaduan</h2>
<p class="muted">Lengkapi informasi di bawah ini.</p>
</div>
<span class="required-note">* Wajib diisi</span>
</div>
<?php if (!empty($error)): ?>
<div class="error">
<?= e($error) ?>
</div>
<?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<label>Kategori <b>*</b>
<select name="category_id" required>
<option value="">Pilih kategori</option>
<?php while ($c = $categories->fetch_assoc()): ?>
<option value="<?= (int)$c['id'] ?>" <?= (($_POST['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
<?= e($c['nama_kategori']) ?>
</option>
<?php endwhile; ?>
</select>
</label>
<label>Judul pengaduan <b>*</b>
<input name="judul" maxlength="150" value="<?= e($_POST['judul'] ?? '') ?>" placeholder="Contoh: Lampu kelas tidak menyala" required>
</label>
<label>Isi pengaduan <b>*</b>
<textarea name="isi" rows="7" placeholder="Jelaskan situasi dan lokasi secara singkat..." required>
<?= e($_POST['isi'] ?? '') ?>
</textarea>
</label>
<div class="form-actions">
<a class="button secondary" href="dashboard.php">Batal</a>
<button class="button">Kirim Pengaduan <span>→</span>
</button>
</div>
</form>
</section>
</div>
<?php layout_end(); ?>
