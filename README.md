# Forum Artikel Siswa — SMK Bangun Nusa Bangsa

Website forum sederhana berbasis **PHP** dan **MariaDB** untuk siswa SMK Bangun Nusa Bangsa menulis, membaca, mencari, dan berdiskusi melalui artikel.

## Fitur
- **Beranda Forum**: Daftar artikel terbaru, filter berdasarkan kategori, dan pencarian artikel/penulis.
- **Akun Siswa**: Registrasi siswa (Nama, NIS, Kelas, Username, Password) dan Login/Logout dengan `password_hash()`.
- **Kelola Artikel**: Siswa yang login dapat menulis artikel baru (`create.php`), mengedit (`edit.php`), dan menghapus (`delete.php`) artikel miliknya sendiri.
- **Komentar Diskusi**: Siswa yang login dapat berkomentar di setiap artikel.
- **Keamanan Dasar**: Menggunakan PDO Prepared Statements (anti SQL Injection), `htmlspecialchars()` (anti XSS), dan token CSRF pada form.

## Cara Menjalankan (XAMPP / Laragon / LAMP)
1. Salin folder project ini ke direktori web server (`htdocs/` untuk XAMPP, `www/` untuk Laragon, atau `/var/www/html/` untuk Linux).
2. Nyalakan service **Apache** dan **MariaDB / MySQL**.
3. Import file `database.sql` melalui phpMyAdmin atau terminal:
   ```bash
   mysql -u root -p < database.sql
   ```
4. Sesuaikan konfigurasi database di `config/db.php` jika username/password MariaDB berbeda (default: user `root`, password kosong).
5. Buka di browser, misalnya `http://localhost/profile-smk-new`.

## Akun Demo
- **Admin**: username `admin` | password `password123`
- **Siswa 1**: username `budi` | password `password123`
- **Siswa 2**: username `siti` | password `password123`
