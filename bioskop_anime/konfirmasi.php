<?php
require_once 'config/database.php';

$id_reservasi = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $koneksi->prepare("
    SELECT r.*, f.judul, f.poster, f.genre, f.durasi
    FROM reservasi r
    JOIN film f ON f.id_film = r.id_film
    WHERE r.id_reservasi = :id
");
$stmt->execute(['id' => $id_reservasi]);
$reservasi = $stmt->fetch();

if (!$reservasi) {
    header('Location: index.php');
    exit;
}

// Data untuk QR Code dummy (berisi ringkasan kode booking)
$qrData = urlencode('AnimePlex|' . $reservasi['kode_booking'] . '|' . $reservasi['judul'] . '|' . $reservasi['nama_pemesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Ticket - <?= htmlspecialchars($reservasi['kode_booking']) ?> - AnimePlex</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>
    @media print {
        .navbar-cinema, .footer-cinema, #scrollTopBtn, .no-print, .breadcrumb-cinema { display: none !important; }
        body { background: #fff !important; }
        .ticket-wrap { padding: 0 !important; }
        .eticket { box-shadow: none !important; }
    }
</style>
</head>
<body>

<div id="loading-screen">
    <div class="loader-ring"></div>
    <div class="loader-text">ANIMEPLEX</div>
</div>

<?php include 'includes/navbar.php'; ?>

<div class="breadcrumb-cinema no-print">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item active">Konfirmasi Reservasi</li>
        </ol>
    </div>
</div>

<section class="ticket-wrap">
    <div class="container">
        <div class="text-center mb-5 reveal no-print">
            <div style="width:80px;height:80px;background:rgba(40,180,99,0.15);border:2px solid #28b463;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fa-solid fa-check fa-2x" style="color:#28b463;"></i>
            </div>
            <h2 class="section-title">Reservasi Berhasil!</h2>
            <p style="color:var(--color-gray)">Terima kasih telah memesan tiket di AnimePlex. Berikut e-ticket Anda.</p>
        </div>

        <div class="eticket reveal active">
            <div class="eticket-header">
                <span class="eticket-status"><i class="fa-solid fa-circle-check me-1"></i> <?= htmlspecialchars($reservasi['status_pemesanan']) ?></span>
                <div class="eticket-code"><?= htmlspecialchars($reservasi['kode_booking']) ?></div>
                <small class="text-white-50">Kode Booking</small>
            </div>

            <div class="eticket-body">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <img src="assets/images/posters/<?= htmlspecialchars($reservasi['poster']) ?>" alt="<?= htmlspecialchars($reservasi['judul']) ?>" style="width:70px;height:100px;object-fit:cover;border-radius:10px;">
                    <div>
                        <div class="eticket-movie-title"><?= htmlspecialchars($reservasi['judul']) ?></div>
                        <small style="color:var(--color-gray)"><?= htmlspecialchars($reservasi['genre']) ?> &bull; <?= $reservasi['durasi'] ?> Menit</small>
                    </div>
                </div>

                <div class="eticket-divider"></div>

                <div class="eticket-detail-grid">
                    <div class="eticket-detail-item">
                        <div class="label">Nama Pemesan</div>
                        <div class="value"><?= htmlspecialchars($reservasi['nama_pemesan']) ?></div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Nomor Telepon</div>
                        <div class="value"><?= htmlspecialchars($reservasi['no_telepon']) ?></div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Email</div>
                        <div class="value"><?= htmlspecialchars($reservasi['email']) ?></div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Jadwal Tayang</div>
                        <div class="value"><?= htmlspecialchars($reservasi['jadwal_tayang']) ?> WIB</div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Studio</div>
                        <div class="value"><?= htmlspecialchars($reservasi['studio']) ?></div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Nomor Kursi</div>
                        <div class="value"><?= htmlspecialchars($reservasi['nomor_kursi']) ?></div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Jumlah Tiket</div>
                        <div class="value"><?= $reservasi['jumlah_tiket'] ?> Tiket</div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Metode Pembayaran</div>
                        <div class="value"><?= htmlspecialchars($reservasi['metode_pembayaran']) ?></div>
                    </div>
                </div>

                <div class="eticket-divider"></div>

                <div class="eticket-detail-grid">
                    <div class="eticket-detail-item">
                        <div class="label">Harga / Tiket</div>
                        <div class="value">Rp <?= number_format($reservasi['harga_satuan'], 0, ',', '.') ?></div>
                    </div>
                    <div class="eticket-detail-item">
                        <div class="label">Total Pembayaran</div>
                        <div class="value" style="color:var(--color-red-glow); font-size:1.2rem;">Rp <?= number_format($reservasi['total_pembayaran'], 0, ',', '.') ?></div>
                    </div>
                </div>

                <div class="eticket-divider"></div>

                <div class="eticket-qr">
                    <div class="text-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&color=0-0-0&bgcolor=255-255-255&data=<?= $qrData ?>" alt="QR Code Tiket" width="150" height="150" style="border-radius:10px; background:#fff; padding:8px;">
                        <p class="mt-2 mb-0" style="font-size:0.75rem; color:var(--color-gray)">Tunjukkan QR Code ini kepada petugas</p>
                    </div>
                </div>
            </div>

            <div class="eticket-footer no-print">
                <button id="printTicketBtn" class="btn btn-cinema-outline flex-grow-1 ripple"><i class="fa-solid fa-print me-2"></i>Cetak Tiket</button>
                <a href="index.php" class="btn btn-cinema-primary flex-grow-1 text-center ripple"><i class="fa-solid fa-house me-2"></i>Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
    // Notifikasi sukses menggunakan SweetAlert2
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof showToast === 'function') {
            showToast('Tiket berhasil dipesan! Kode booking: <?= htmlspecialchars($reservasi['kode_booking']) ?>', 'success');
        }
    });
</script>
</body>
</html>
