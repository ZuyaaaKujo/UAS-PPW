<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireAdmin();

$current_dash = 'dashboard';

// Statistik
$totalFilm      = (int) $koneksi->query("SELECT COUNT(*) FROM film")->fetchColumn();
$totalReservasi = (int) $koneksi->query("SELECT COUNT(*) FROM reservasi")->fetchColumn();
$totalUser      = (int) $koneksi->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalPendapatan = (int) $koneksi->query("SELECT COALESCE(SUM(total_pembayaran),0) FROM reservasi WHERE status_pemesanan = 'Berhasil'")->fetchColumn();

// Reservasi terbaru
$reservasiTerbaru = $koneksi->query("
    SELECT r.*, f.judul, f.poster
    FROM reservasi r JOIN film f ON f.id_film = r.id_film
    ORDER BY r.created_at DESC LIMIT 8
")->fetchAll();

function badgeStatus($status) {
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
<title>Dashboard Admin - AnimePlex</title>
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
            <span class="section-eyebrow">Dashboard</span>
            <h2 class="section-title" style="font-size:1.8rem;">Halo, <?= htmlspecialchars($_SESSION['nama']) ?> 👋</h2>
        </div>
        <a href="film_form.php" class="btn btn-cinema-primary ripple"><i class="fa-solid fa-plus me-2"></i>Tambah Film</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-film"></i></div>
                <div><h3><?= $totalFilm ?></h3><p>Total Film</p></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
                <div><h3><?= $totalReservasi ?></h3><p>Total Reservasi</p></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div><h3><?= $totalUser ?></h3><p>Total Pengguna</p></div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
                <div><h3>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h3><p>Total Pendapatan</p></div>
            </div>
        </div>
    </div>

    <div class="dash-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">Reservasi Terbaru</h5>
            <a href="reservasi_kelola.php" style="color:var(--color-red-glow); font-size:0.88rem;">Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-cinema">
                <thead>
                    <tr>
                        <th>Film</th><th>Kode Booking</th><th>Pemesan</th><th>Jadwal</th><th>Tiket</th><th>Total</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservasiTerbaru)): ?>
                        <tr><td colspan="7" class="text-center py-4" style="color:var(--color-gray)">Belum ada reservasi.</td></tr>
                    <?php else: foreach ($reservasiTerbaru as $r): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="assets/images/posters/<?= htmlspecialchars($r['poster']) ?>" class="table-poster-mini" alt="">
                                    <span class="text-truncate d-inline-block" style="max-width:140px;"><?= htmlspecialchars($r['judul']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($r['kode_booking']) ?></td>
                            <td><?= htmlspecialchars($r['nama_pemesan']) ?></td>
                            <td><?= htmlspecialchars($r['jadwal_tayang']) ?></td>
                            <td><?= $r['jumlah_tiket'] ?></td>
                            <td>Rp <?= number_format($r['total_pembayaran'], 0, ',', '.') ?></td>
                            <td><?= badgeStatus($r['status_pemesanan']) ?></td>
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
