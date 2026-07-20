<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireAdmin();

$current_dash = 'reservasi';

// Update status reservasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $idR = (int) $_POST['id_reservasi'];
    $statusBaru = $_POST['status_pemesanan'];
    if (in_array($statusBaru, ['Menunggu Pembayaran', 'Berhasil', 'Dibatalkan'])) {
        $stmt = $koneksi->prepare("UPDATE reservasi SET status_pemesanan = :status WHERE id_reservasi = :id");
        $stmt->execute(['status' => $statusBaru, 'id' => $idR]);
    }
    header('Location: reservasi_kelola.php?updated=1');
    exit;
}

$daftarReservasi = $koneksi->query("
    SELECT r.*, f.judul, f.poster
    FROM reservasi r JOIN film f ON f.id_film = r.id_film
    ORDER BY r.created_at DESC
")->fetchAll();

function badgeStatus2($status) {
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
<title>Kelola Reservasi - AnimePlex</title>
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
            <span class="section-eyebrow">Kelola Data</span>
            <h2 class="section-title" style="font-size:1.8rem;">Kelola Reservasi</h2>
        </div>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert-cinema-error mb-3" style="background:rgba(40,180,99,0.12); border-color:rgba(40,180,99,0.4); color:#28b463;">
            <i class="fa-solid fa-circle-check me-2"></i>Status reservasi berhasil diperbarui.
        </div>
    <?php endif; ?>

    <div class="dash-panel">
        <h5>Seluruh Reservasi (<?= count($daftarReservasi) ?>)</h5>
        <div class="table-responsive">
            <table class="table table-cinema">
                <thead>
                    <tr><th>Film</th><th>Kode Booking</th><th>Pemesan</th><th>Kontak</th><th>Jadwal</th><th>Kursi</th><th>Tiket</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarReservasi)): ?>
                        <tr><td colspan="10" class="text-center py-4" style="color:var(--color-gray)">Belum ada reservasi.</td></tr>
                    <?php else: foreach ($daftarReservasi as $r): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="assets/images/posters/<?= htmlspecialchars($r['poster']) ?>" class="table-poster-mini" alt="">
                                    <span class="text-truncate d-inline-block" style="max-width:130px;"><?= htmlspecialchars($r['judul']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($r['kode_booking']) ?></td>
                            <td><?= htmlspecialchars($r['nama_pemesan']) ?></td>
                            <td><small><?= htmlspecialchars($r['no_telepon']) ?><br><?= htmlspecialchars($r['email']) ?></small></td>
                            <td><?= htmlspecialchars($r['jadwal_tayang']) ?></td>
                            <td><?= htmlspecialchars($r['nomor_kursi']) ?></td>
                            <td><?= $r['jumlah_tiket'] ?></td>
                            <td>Rp <?= number_format($r['total_pembayaran'], 0, ',', '.') ?></td>
                            <td><?= badgeStatus2($r['status_pemesanan']) ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="id_reservasi" value="<?= $r['id_reservasi'] ?>">
                                    <select name="status_pemesanan" class="form-select form-select-sm" style="background:var(--color-dark-3); color:#fff; border-color:rgba(255,255,255,0.1); font-size:0.78rem;">
                                        <option value="Menunggu Pembayaran" <?= $r['status_pemesanan']==='Menunggu Pembayaran'?'selected':'' ?>>Menunggu</option>
                                        <option value="Berhasil" <?= $r['status_pemesanan']==='Berhasil'?'selected':'' ?>>Berhasil</option>
                                        <option value="Dibatalkan" <?= $r['status_pemesanan']==='Dibatalkan'?'selected':'' ?>>Batal</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-icon-sm edit" title="Update"><i class="fa-solid fa-check"></i></button>
                                </form>
                            </td>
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
