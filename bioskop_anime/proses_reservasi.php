<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Jika user sedang login, reservasi otomatis terhubung ke akunnya
$id_user_login = isLoggedIn() ? $_SESSION['user_id'] : null;

// Pastikan request menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/* ============================================================
   AMBIL & VALIDASI INPUT DARI FORM RESERVASI
   ============================================================ */
$id_film        = isset($_POST['id_film']) ? (int) $_POST['id_film'] : 0;
$nama_pemesan   = trim($_POST['nama_pemesan'] ?? '');
$no_telepon     = trim($_POST['no_telepon'] ?? '');
$email          = trim($_POST['email'] ?? '');
$jadwal_tayang  = trim($_POST['jadwal_tayang'] ?? '');
$jumlah_tiket   = isset($_POST['jumlah_tiket']) ? (int) $_POST['jumlah_tiket'] : 1;
$metode_bayar   = trim($_POST['metode_pembayaran'] ?? 'Transfer Bank');

// Validasi dasar - jika ada data kosong, kembali ke halaman reservasi
if (!$id_film || !$nama_pemesan || !$no_telepon || !$email || !$jadwal_tayang || $jumlah_tiket < 1) {
    header('Location: reservasi.php?id=' . $id_film . '&error=1');
    exit;
}

// Batasi jumlah tiket maksimal 10
if ($jumlah_tiket > 10) $jumlah_tiket = 10;

// Ambil data film untuk perhitungan harga (harga diambil dari server, bukan dari input client, demi keamanan)
$stmt = $koneksi->prepare("SELECT * FROM film WHERE id_film = :id");
$stmt->execute(['id' => $id_film]);
$film = $stmt->fetch();

if (!$film) {
    header('Location: index.php');
    exit;
}

$harga_satuan     = (int) $film['harga'];
$total_pembayaran = $harga_satuan * $jumlah_tiket;

/* ============================================================
   GENERATE KODE BOOKING & NOMOR KURSI OTOMATIS (DUMMY)
   ============================================================ */
$kode_booking = 'AXP' . date('ymd') . strtoupper(substr(uniqid(), -5));

$barisKursi = ['A', 'B', 'C', 'D', 'E', 'F'];
$kursiTerpilih = [];
for ($i = 0; $i < $jumlah_tiket; $i++) {
    $baris = $barisKursi[array_rand($barisKursi)];
    $nomor = rand(1, 12);
    $kursiTerpilih[] = $baris . $nomor;
}
$nomor_kursi = implode(', ', array_unique($kursiTerpilih));

/* ============================================================
   SIMPAN DATA RESERVASI KE DATABASE
   ============================================================ */
try {
    $stmtInsert = $koneksi->prepare("
        INSERT INTO reservasi
        (kode_booking, id_film, id_user, nama_pemesan, no_telepon, email, jadwal_tayang, studio, nomor_kursi, jumlah_tiket, harga_satuan, total_pembayaran, metode_pembayaran, status_pemesanan)
        VALUES
        (:kode_booking, :id_film, :id_user, :nama_pemesan, :no_telepon, :email, :jadwal_tayang, :studio, :nomor_kursi, :jumlah_tiket, :harga_satuan, :total_pembayaran, :metode_pembayaran, 'Berhasil')
    ");
    $stmtInsert->execute([
        'kode_booking'      => $kode_booking,
        'id_film'           => $id_film,
        'id_user'           => $id_user_login,
        'nama_pemesan'      => $nama_pemesan,
        'no_telepon'        => $no_telepon,
        'email'             => $email,
        'jadwal_tayang'     => $jadwal_tayang,
        'studio'            => $film['studio'],
        'nomor_kursi'       => $nomor_kursi,
        'jumlah_tiket'      => $jumlah_tiket,
        'harga_satuan'      => $harga_satuan,
        'total_pembayaran'  => $total_pembayaran,
        'metode_pembayaran' => $metode_bayar,
    ]);

    $id_reservasi = $koneksi->lastInsertId();

    // Redirect ke halaman konfirmasi / e-ticket
    header('Location: konfirmasi.php?id=' . $id_reservasi);
    exit;

} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;background:#1a1a1a;color:#ff4d4d;padding:30px;">
            <h2>Gagal Menyimpan Reservasi</h2>
            <p>Terjadi kesalahan saat memproses pemesanan Anda. Silakan coba kembali.</p>
            <a href="reservasi.php?id=' . $id_film . '" style="color:#fff;">Kembali ke Form Reservasi</a>
         </div>');
}
