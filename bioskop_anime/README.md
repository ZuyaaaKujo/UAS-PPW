# AnimePlex - Website Reservasi Tiket Bioskop Anime

Studi Kasus B - UAS Perancangan dan Pemrograman Web
Dibangun dengan **PHP Native**, **MySQL**, dan **Bootstrap 5**.

## Cara Menjalankan di XAMPP

1. Copy folder `bioskop_anime` ke dalam `C:\xampp\htdocs\`
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin`
4. Buat database baru bernama `bioskop_anime` (atau langsung import, database akan otomatis dibuat)
5. Import file `database/bioskop_anime.sql` melalui tab **Import** di phpMyAdmin
6. Buka browser dan akses: `http://localhost/bioskop_anime/index.php`

## Struktur Folder

```
bioskop_anime/
├── assets/
│   ├── css/style.css        -> Seluruh styling website
│   ├── js/script.js         -> Seluruh interaksi & animasi
│   └── images/
│       ├── posters/         -> Poster 12 film anime
│       ├── banner/          -> Placeholder banner
│       ├── background/      -> Placeholder background
│       └── logo/            -> Placeholder logo
├── config/database.php      -> Koneksi PDO ke MySQL
├── includes/
│   ├── navbar.php
│   └── footer.php
├── database/bioskop_anime.sql
├── index.php                -> Halaman Beranda
├── detail.php                -> Halaman Detail Film
├── reservasi.php              -> Halaman Form Reservasi
├── proses_reservasi.php     -> Backend proses simpan data
├── konfirmasi.php           -> Halaman E-Ticket
├── login.php                -> Login Admin & User
├── register.php             -> Pendaftaran akun User
├── logout.php                -> Proses logout
├── includes/auth.php         -> Helper session & proteksi halaman
├── includes/dashboard_sidebar.php -> Sidebar dashboard (dinamis admin/user)
├── dashboard_admin.php       -> Dashboard Admin
├── dashboard_user.php        -> Dashboard User
├── film_kelola.php           -> Kelola data film (admin)
├── film_form.php             -> Tambah/Edit film (admin)
└── reservasi_kelola.php      -> Kelola & ubah status reservasi (admin)
```

## Akun Demo (Login & Dashboard)

| Role  | Email                  | Password  |
|-------|------------------------|-----------|
| Admin | admin@animeplex.id     | admin123  |
| User  | rangga@example.com     | user123   |

Atau daftar akun baru melalui halaman **Daftar** (`register.php`).

- **Admin** (`dashboard_admin.php`): statistik total film/reservasi/user/pendapatan, kelola film (tambah/edit/hapus), kelola reservasi (ubah status pemesanan).
- **User** (`dashboard_user.php`): statistik transaksi pribadi & riwayat reservasi (bisa lihat ulang e-ticket).
- Pemesanan tiket tetap bisa dilakukan tanpa login (sebagai tamu); jika sedang login, reservasi otomatis tertaut ke akun dan form nama/email terisi otomatis.

## Konfigurasi Database

Jika username/password MySQL Anda berbeda dari default XAMPP (`root` tanpa password), ubah di `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bioskop_anime');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Catatan Penting

- Poster 12 film sudah menggunakan gambar yang Anda lampirkan (`assets/images/posters/`).
- File `logo.svg`, `banner-default.svg`, dan `bg-pattern.svg` adalah **placeholder** karena file logo/banner/background terpisah tidak dilampirkan — silakan ganti dengan aset asli kapan saja tanpa mengubah struktur folder.
- QR Code pada e-ticket bersifat dummy, digenerate otomatis via API publik (api.qrserver.com) berdasarkan kode booking.
- Seluruh perhitungan total pembayaran dihitung ulang di sisi server (`proses_reservasi.php`) menggunakan harga dari database, bukan dari input client, demi keamanan data.
