-- =========================================================
-- DATABASE: bioskop_anime
-- Website Reservasi Tiket Bioskop Anime Movie Cinema
-- =========================================================

CREATE DATABASE IF NOT EXISTS bioskop_anime CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bioskop_anime;

-- ---------------------------------------------------------
-- Hapus tabel lama jika ada (agar import ulang selalu bersih
-- dan tidak bentrok dengan skema versi sebelumnya)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS reservasi;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS film;

-- ---------------------------------------------------------
-- Tabel: film
-- ---------------------------------------------------------
CREATE TABLE film (
    id_film INT(11) NOT NULL AUTO_INCREMENT,
    judul VARCHAR(150) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    durasi INT(11) NOT NULL COMMENT 'Durasi dalam menit',
    sinopsis TEXT NOT NULL,
    poster VARCHAR(255) NOT NULL,
    harga INT(11) NOT NULL,
    jadwal VARCHAR(255) NOT NULL COMMENT 'Daftar jadwal tayang, dipisah koma',
    studio VARCHAR(50) NOT NULL DEFAULT 'Studio 1',
    rating DECIMAL(2,1) NOT NULL DEFAULT 4.5,
    status ENUM('Now Showing','Coming Soon') NOT NULL DEFAULT 'Now Showing',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    trailer_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_film)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Tabel: users (Admin & User)
-- ---------------------------------------------------------
CREATE TABLE users (
    id_user INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_user),
    UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Tabel: reservasi
-- ---------------------------------------------------------
CREATE TABLE reservasi (
    id_reservasi INT(11) NOT NULL AUTO_INCREMENT,
    kode_booking VARCHAR(20) NOT NULL,
    id_film INT(11) NOT NULL,
    id_user INT(11) DEFAULT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    jadwal_tayang VARCHAR(100) NOT NULL,
    studio VARCHAR(50) NOT NULL DEFAULT 'Studio 1',
    nomor_kursi VARCHAR(100) DEFAULT NULL,
    jumlah_tiket INT(11) NOT NULL,
    harga_satuan INT(11) NOT NULL,
    total_pembayaran INT(11) NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL DEFAULT 'Transfer Bank',
    status_pemesanan ENUM('Menunggu Pembayaran','Berhasil','Dibatalkan') NOT NULL DEFAULT 'Berhasil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_reservasi),
    KEY fk_film (id_film),
    KEY fk_user (id_user),
    CONSTRAINT fk_reservasi_film FOREIGN KEY (id_film) REFERENCES film (id_film) ON DELETE CASCADE,
    CONSTRAINT fk_reservasi_user FOREIGN KEY (id_user) REFERENCES users (id_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Data Dummy: film (12 Anime Movie)
-- ---------------------------------------------------------
INSERT INTO film (judul, genre, durasi, sinopsis, poster, harga, jadwal, studio, rating, status, featured, trailer_url) VALUES
('Kimetsu no Yaiba: Infinity Castle', 'Action, Fantasy, Drama', 155, 'Tanjiro dan para Hashira memasuki Istana Tak Terbatas milik Muzan Kibutsuji untuk pertarungan terakhir demi menyelamatkan umat manusia dari ancaman iblis.', 'kimetsu.jpg', 55000, '10:00,13:00,16:00,19:00,21:30', 'Studio 1', 4.9, 'Now Showing', 1, 'https://www.youtube.com/watch?v=T7O9ycikG_g'),
('Jujutsu Kaisen 0', 'Action, Supernatural, Dark Fantasy', 105, 'Yuta Okkotsu dihantui oleh kutukan sahabat masa kecilnya dan bergabung dengan Sekolah Jujutsu Tokyo untuk belajar mengendalikan kekuatannya.', 'jjk0.webp', 50000, '11:00,14:00,17:00,20:00', 'Studio 2', 4.8, 'Now Showing', 1, 'https://www.youtube.com/watch?v=4gYaWvbTOsE'),
('Suzume', 'Fantasy, Adventure, Drama', 122, 'Suzume, gadis berusia 17 tahun, memulai perjalanan menutup pintu-pintu misterius yang mendatangkan bencana di seluruh Jepang.', 'suzume.jpg', 48000, '10:30,13:30,16:30,19:30', 'Studio 1', 4.7, 'Now Showing', 0, 'https://www.youtube.com/watch?v=OrK-14ZzFB8'),
('Your Name', 'Romance, Fantasy, Drama', 106, 'Dua remaja asing, Mitsuha dan Taki, secara ajaib bertukar tubuh dan menjalin ikatan yang melampaui ruang dan waktu.', 'yourname.webp', 45000, '11:15,14:15,17:15,20:15', 'Studio 3', 4.9, 'Now Showing', 1, 'https://www.youtube.com/watch?v=xU47nhruN-Q'),
('Weathering With You', 'Romance, Fantasy, Drama', 112, 'Hodaka bertemu Hina, gadis yang memiliki kekuatan untuk mengendalikan cuaca, di tengah kota Tokyo yang diguyur hujan tanpa henti.', 'weathering.jpg', 48000, '12:00,15:00,18:00,21:00', 'Studio 2', 4.6, 'Now Showing', 0, 'https://www.youtube.com/watch?v=Q6iK6DjV_iE'),
('One Piece Film: Red', 'Action, Adventure, Musical', 115, 'Uta, penyanyi paling dicintai di dunia sekaligus putri Shanks, mengungkap masa lalunya di hadapan Luffy dan kru Topi Jerami.', 'onepiece.jpg', 50000, '10:00,13:00,16:00,19:00', 'Studio 4', 4.7, 'Now Showing', 0, 'https://www.youtube.com/watch?v=8G-KIVBWkfE'),
('Blue Lock: Episode Nagi', 'Sport, Drama', 100, 'Kisah asal-usul Seishiro Nagi sebelum bergabung ke proyek Blue Lock, mengungkap ambisi tersembunyi di balik sikap santainya.', 'bluelock.jpeg', 47000, '11:00,14:00,17:00,20:00', 'Studio 3', 4.5, 'Coming Soon', 0, 'https://www.youtube.com/watch?v=eYqW6PYxk10'),
('Spy x Family Code: White', 'Action, Comedy, Family', 110, 'Keluarga Forger menjalankan misi rahasia yang membawa mereka ke kota bersalju demi menjaga perdamaian dunia sekaligus menjaga kedok keluarga.', 'spyfamily.png', 49000, '10:15,13:15,16:15,19:15', 'Studio 1', 4.8, 'Now Showing', 1, 'https://www.youtube.com/watch?v=hyfeQ5c8gpU'),
('Detective Conan: The Million-Dollar Pentagram', 'Mystery, Action, Adventure', 111, 'Conan dan kawan-kawan terlibat kasus pencurian misterius yang berkaitan dengan legenda harta karun berharga jutaan dolar.', 'conan.jpg', 46000, '12:30,15:30,18:30,21:30', 'Studio 2', 4.6, 'Now Showing', 0, 'https://www.youtube.com/watch?v=6MazcH4X-Xw'),
('Haikyuu!! The Dumpster Battle', 'Sport, Drama, Comedy', 85, 'Pertarungan sengit antara Karasuno dan Nekoma dalam laga persahabatan yang menegangkan penuh semangat juang para pemain voli.', 'haikyuu.jpg', 44000, '11:30,14:30,17:30,20:30', 'Studio 3', 4.7, 'Coming Soon', 0, 'https://www.youtube.com/watch?v=r5jSDlx4Xkg'),
('Violet Evergarden: The Movie', 'Drama, Romance, Fantasy', 140, 'Violet mencari makna dari kata "aku mencintaimu" sambil menghadapi kenangan masa lalunya bersama Major Gilbert.', 'violet.jpg', 48000, '10:45,14:00,17:15,20:30', 'Studio 4', 4.9, 'Now Showing', 0, 'https://www.youtube.com/watch?v=+HB1CwsHhwR8'),
('The Boy and the Heron', 'Fantasy, Adventure, Drama', 124, 'Mahito memasuki dunia magis penuh misteri untuk mencari ibunya, ditemani seekor bangau kelabu yang aneh dan penuh teka-teki.', 'heron.jpg', 52000, '11:45,15:00,18:15,21:15', 'Studio 1', 4.8, 'Coming Soon', 1, 'https://www.youtube.com/watch?v=aBb4ftUnhV8');

-- ---------------------------------------------------------
-- Data Dummy: users (Akun demo Admin & User)
-- Password Admin : admin123
-- Password User  : user123
-- ---------------------------------------------------------
INSERT INTO users (nama, email, password, role) VALUES
('Admin AnimePlex', 'admin@animeplex.id', '$2y$10$BipfW/59qdEoncWxM0KOhehK4x/f3gDkw/TrZIzTGX.91DiA4Ebym', 'admin'),
('Rangga Saputra', 'rangga@example.com', '$2y$10$1YVGAxg84KJKbjAH9CZQL.KTbhoNytXwrW2r/1ir6TgPUwjg5bWki', 'user');

-- ---------------------------------------------------------
-- Data Dummy: reservasi (contoh)
-- ---------------------------------------------------------
INSERT INTO reservasi (kode_booking, id_film, id_user, nama_pemesan, no_telepon, email, jadwal_tayang, studio, nomor_kursi, jumlah_tiket, harga_satuan, total_pembayaran, metode_pembayaran, status_pemesanan) VALUES
('BKA20260001', 1, 2, 'Rangga Saputra', '081234567890', 'rangga@example.com', '19:00', 'Studio 1', 'D5, D6', 2, 55000, 110000, 'Transfer Bank', 'Berhasil');
