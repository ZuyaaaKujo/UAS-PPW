<?php
/**
 * =========================================================
 * KONEKSI DATABASE - bioskop_anime
 * Menggunakan PDO (PHP Data Objects) agar aman dari SQL Injection
 * =========================================================
 */

// Konfigurasi koneksi database (sesuaikan jika perlu)
define('DB_HOST', 'localhost');
define('DB_NAME', 'bioskop_anime');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $koneksi = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;background:#1a1a1a;color:#ff4d4d;padding:30px;">
            <h2>Koneksi Database Gagal</h2>
            <p>Pastikan database <b>bioskop_anime</b> sudah diimport melalui phpMyAdmin.</p>
            <p style="color:#aaa;">Detail teknis: ' . htmlspecialchars($e->getMessage()) . '</p>
         </div>');
}

// Base URL relatif untuk path asset (mempermudah pengembangan di masa depan)
define('BASE_URL', '');
