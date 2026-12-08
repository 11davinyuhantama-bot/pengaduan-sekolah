# Sistem Pengaduan Layanan Sekolah

Aplikasi PHP Native dan MySQL untuk praktik pengaduan layanan sekolah dengan peran Pelapor, Petugas, dan Admin.

## Menjalankan di XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\pengaduan-sekolah`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor `database/pengaduan_sekolah.sql`.
4. Jika username/password MySQL lokal bukan `root`/kosong, sesuaikan `config/database.php`.
5. Buka `http://localhost/pengaduan-sekolah`.

## Akun demo

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Petugas | `petugas` | `petugas123` |
| Pelapor | `pelapor` | `pelapor123` |

Segera ganti password demo sebelum aplikasi digunakan di luar praktik lokal. Password pada database tersimpan sebagai hash.

## Fitur

- Login dan logout dengan session serta pemeriksaan peran.
- Pelapor membuat pengaduan dan hanya melihat pengaduan miliknya.
- Nomor pengaduan unik dan tanggal tercatat otomatis.
- Petugas dan Admin melihat semua pengaduan serta memperbarui status Baru, Diproses, atau Selesai.
- Admin menambah, mengubah, dan menghapus akun. Akun dengan pengaduan terkait tidak dapat dihapus karena relasi database.
- Formulir POST dilindungi token CSRF dan query database menggunakan prepared statement.

Gunakan data contoh saja untuk praktik. Jangan masukkan data pribadi atau isi pengaduan nyata yang sensitif.
