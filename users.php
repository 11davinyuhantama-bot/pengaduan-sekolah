<?php
require_once __DIR__ . '/auth.php';
require_role('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user']['id']) {
            $error = 'Akun yang sedang digunakan tidak dapat dihapus.';
        } else {
            try {
                $stmt = $conn->prepare('DELETE FROM users WHERE id=? AND role<>"admin"');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $_SESSION['flash'] = 'Akun berhasil dihapus.';
                header('Location: users.php');
                exit;
            } catch (mysqli_sql_exception $ex) {
                $error = 'Akun tidak dapat dihapus karena masih terkait dengan pengaduan.';
            }
        }
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($nama === '' || $username === '' || !in_array($role, ['pelapor','petugas','admin'], true) || ($id === 0 && strlen($password) < 8) || ($password !== '' && strlen($password) < 8)) {
            $error = 'Lengkapi data dengan benar. Password baru minimal 8 karakter.';
        } else {
            try {
                if ($id) {
                    if ($password !== '') {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare('UPDATE users SET nama=?,username=?,role=?,password=? WHERE id=?');
                        $stmt->bind_param('ssssi', $nama, $username, $role, $hash, $id);
                    } else {
                        $stmt = $conn->prepare('UPDATE users SET nama=?,username=?,role=? WHERE id=?');
                        $stmt->bind_param('sssi', $nama, $username, $role, $id);
                    }$stmt->execute();
                    $_SESSION['flash'] = 'Data akun berhasil diperbarui.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare('INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)');
                    $stmt->bind_param('ssss', $nama, $username, $hash, $role);
                    $stmt->execute();
                    $_SESSION['flash'] = 'Akun baru berhasil ditambahkan.';
                }header('Location: users.php');
                exit;
            } catch (mysqli_sql_exception $ex) {
                $error = $ex->getCode() === 1062 ? 'Username tersebut sudah digunakan.' : 'Data akun tidak dapat disimpan.';
            }
        }
    }
}
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT id,nama,username,role FROM users WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$users = $conn->query('SELECT id,nama,username,role,created_at FROM users ORDER BY FIELD(role,"admin","petugas","pelapor"),nama');
layout_start('Kelola Akun');
?>
<section class="welcome">
<div>
<span class="pill">ADMINISTRATOR</span>
<h2>Akun pengguna</h2>
<p>Tambahkan dan perbarui akses pengguna aplikasi.</p>
</div>
</section>
<div class="admin-grid">
<section class="card form-card">
<h2>
<?= $edit ? 'Ubah akun' : 'Tambah akun' ?>
</h2>
<p class="muted">Password disimpan dalam bentuk hash.</p>
<?php if ($error): ?>
<div class="error">
<?= e($error) ?>
</div>
<?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<input type="hidden" name="action" value="save">
<input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<label>Nama<input name="nama" required value="<?= e($_POST['nama'] ?? $edit['nama'] ?? '') ?>">
</label>
<label>Username<input name="username" required value="<?= e($_POST['username'] ?? $edit['username'] ?? '') ?>">
</label>
<label>
<?= $edit ? 'Password baru (kosongkan jika tidak diubah)' : 'Password' ?>
<input type="password" name="password" <?= $edit ? '' : 'required' ?> minlength="8" autocomplete="new-password">
</label>
<label>Peran<select name="role">
<?php foreach (['pelapor' => 'Pelapor','petugas' => 'Petugas','admin' => 'Admin'] as $key => $label): ?>
<option value="<?= $key ?>" <?= (($_POST['role'] ?? $edit['role'] ?? 'pelapor') === $key) ? 'selected' : '' ?>>
<?= $label ?>
</option>
<?php endforeach; ?>
</select>
</label>
<button class="button full">
<?= $edit ? 'Simpan Perubahan' : 'Tambah Akun' ?>
</button>
<?php if ($edit): ?>
<a class="cancel-link" href="users.php">Batal mengubah</a>
<?php endif; ?>
</form>
</section>
<section class="card table-card">
<div class="section-head">
<div>
<h2>Daftar pengguna</h2>
<p class="muted">
<?= $users->num_rows ?> akun terdaftar</p>
</div>
</div>
<div class="table-scroll">
<table>
<thead>
<tr>
<th>Nama</th>
<th>Username</th>
<th>Peran</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($u = $users->fetch_assoc()): ?>
<tr>
<td>
<strong>
<?= e($u['nama']) ?>
</strong>
</td>
<td>
<?= e($u['username']) ?>
</td>
<td>
<span class="role-tag">
<?= e(ucfirst($u['role'])) ?>
</span>
</td>
<td class="actions">
<a class="table-link" href="users.php?edit=<?= (int)$u['id'] ?>">Ubah</a>
<?php if ($u['role'] !== 'admin'): ?>
<form method="post" onsubmit="return confirm('Hapus akun ini?')">
<?= csrf_field() ?>
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
<button class="danger-link">Hapus</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</section>
</div>
<?php layout_end(); ?>
