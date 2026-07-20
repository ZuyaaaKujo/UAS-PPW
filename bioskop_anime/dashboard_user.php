<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireUser();

$current_dash = 'dashboard';

$riwayat = [];
$dbError = '';
try {
    $stmt = $koneksi->prepare("
        SELECT r.*, f.judul, f.poster, f.genre
        FROM reservasi r JOIN film f ON f.id_film = r.id_film
        WHERE r.id_user = :id OR r.email = :email
        ORDER BY r.created_at DESC
    ");
    $stmt->execute(['id' => $_SESSION['user_id'], 'email' => $_SESSION['email']]);
    $riwayat = $stmt->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Struktur database belum sesuai (kemungkinan tabel "reservasi" belum memiliki kolom "id_user"). Silakan import ulang file database/bioskop_anime.sql yang terbaru melalui phpMyAdmin.';
}

$totalTiket = array_sum(array_column($riwayat, 'jumlah_tiket'));
$totalTransaksi = count($riwayat);
$totalBelanja = array_sum(array_column($riwayat, 'total_pembayaran'));

function badgeStatusUser($status) {
    $map = ['Berhasil' => 'badge-berhasil', 'Menunggu Pembayaran' => 'badge-menunggu', 'Dibatalkan' => 'badge-batal'];
    $class = $map[$status] ?? 'badge-berhasil';
    return "<span class='badge-pill-status {$class}'>" . htmlspecialchars($status) . "</span>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Saya - AnimePlex</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/auth.css" rel="stylesheet">
</head>
<body class="dashboard-body">

<?php include 'includes/dashboard_sidebar.php'; ?>

<main class="dashboard-main">
    <div class="dashboard-topbar">
        <div>
            <span class="section-eyebrow">Dashboard Saya</span>
            <h2 class="section-title" style="font-size:1.8rem;">Halo, <?= htmlspecialchars($_SESSION['nama']) ?> 👋</h2>
        </div>
        <a href="index.php#now-showing" class="btn btn-cinema-primary ripple"><i class="fa-solid fa-ticket me-2"></i>Pesan Tiket Baru</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
                <div><h3><?= $totalTransaksi ?></h3><p>Total Transaksi</p></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-chair"></i></div>
                <div><h3><?= $totalTiket ?></h3><p>Total Tiket Dipesan</p></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
                <div><h3>Rp <?= number_format($totalBelanja, 0, ',', '.') ?></h3><p>Total Pengeluaran</p></div>
            </div>
        </div>
    </div>

    <div class="dash-panel" id="riwayat">
        <h5>Riwayat Reservasi Saya</h5>
        <?php if ($dbError): ?>
            <div class="alert-cinema-error mb-3"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($dbError) ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-cinema">
                <thead>
                    <tr><th>Film</th><th>Kode Booking</th><th>Jadwal</th><th>Kursi</th><th>Tiket</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fa-solid fa-ticket"></i>
                                <h6>Anda belum memiliki riwayat reservasi</h6>
                                <p class="mb-0">Yuk pesan tiket film anime favoritmu sekarang!</p>
                            </div>
                        </td></tr>
                    <?php else: foreach ($riwayat as $r): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="assets/images/posters/<?= htmlspecialchars($r['poster']) ?>" class="table-poster-mini" alt="">
                                    <span class="text-truncate d-inline-block" style="max-width:140px;"><?= htmlspecialchars($r['judul']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($r['kode_booking']) ?></td>
                            <td><?= htmlspecialchars($r['jadwal_tayang']) ?></td>
                            <td><?= htmlspecialchars($r['nomor_kursi']) ?></td>
                            <td><?= $r['jumlah_tiket'] ?></td>
                            <td>Rp <?= number_format($r['total_pembayaran'], 0, ',', '.') ?></td>
                            <td><?= badgeStatusUser($r['status_pemesanan']) ?></td>
                            <td><a href="konfirmasi.php?id=<?= $r['id_reservasi'] ?>" class="btn-icon-sm edit" title="Lihat E-Ticket"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
