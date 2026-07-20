<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$prefillNama  = isLoggedIn() ? $_SESSION['nama']  : '';
$prefillEmail = isLoggedIn() ? $_SESSION['email'] : '';

$stmt = $koneksi->prepare("SELECT * FROM film WHERE id_film = :id");
$stmt->execute(['id' => $id]);
$film = $stmt->fetch();

if (!$film) {
    header('Location: index.php');
    exit;
}

$jadwalArray = array_filter(array_map('trim', explode(',', $film['jadwal'])));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservasi Tiket - <?= htmlspecialchars($film['judul']) ?> - AnimePlex</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div id="loading-screen">
    <div class="loader-ring"></div>
    <div class="loader-text">ANIMEPLEX</div>
</div>

<?php include 'includes/navbar.php'; ?>

<div class="breadcrumb-cinema">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="detail.php?id=<?= $film['id_film'] ?>"><?= htmlspecialchars($film['judul']) ?></a></li>
            <li class="breadcrumb-item active">Reservasi Tiket</li>
        </ol>
    </div>
</div>

<section class="reservasi-wrap">
    <div class="container">
        <div class="section-title-wrap reveal">
            <span class="section-eyebrow">Form Pemesanan</span>
            <h2 class="section-title">Reservasi Tiket</h2>
        </div>

        <div class="row g-4">
            <!-- FORM RESERVASI -->
            <div class="col-lg-7 reveal">
                <div class="form-cinema-card">
                    <form action="proses_reservasi.php" method="POST" class="needs-validation" novalidate id="reservasiForm">
                        <input type="hidden" name="id_film" value="<?= $film['id_film'] ?>">
                        <input type="hidden" name="total_pembayaran" id="total_pembayaran" value="<?= $film['harga'] ?>">

                        <div class="mb-3">
                            <label for="nama_pemesan">Nama Pemesan</label>
                            <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" placeholder="Masukkan nama lengkap Anda" required minlength="3" value="<?= htmlspecialchars($prefillNama) ?>">
                            <div class="invalid-feedback">Nama pemesan wajib diisi (minimal 3 karakter).</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="no_telepon">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="no_telepon" name="no_telepon" placeholder="08xxxxxxxxxx" pattern="[0-9]{9,15}" required>
                                <div class="invalid-feedback">Masukkan nomor telepon yang valid (9-15 digit).</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required value="<?= htmlspecialchars($prefillEmail) ?>">
                                <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Judul Film</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($film['judul']) ?>" readonly style="opacity:0.75;">
                        </div>

                        <div class="mb-3">
                            <label for="jadwal_tayang">Jadwal Tayang</label>
                            <select class="form-select" id="jadwal_tayang" name="jadwal_tayang" required>
                                <option value="" selected disabled>-- Pilih Jam Tayang --</option>
                                <?php foreach ($jadwalArray as $jam): ?>
                                    <option value="<?= htmlspecialchars($jam) ?>"><?= htmlspecialchars($jam) ?> WIB - <?= htmlspecialchars($film['studio']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Silakan pilih jadwal tayang.</div>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_tiket">Jumlah Tiket</label>
                            <input type="number" class="form-control" id="jumlah_tiket" name="jumlah_tiket" value="1" min="1" max="10" required>
                            <input type="hidden" id="harga_satuan" value="<?= $film['harga'] ?>">
                            <small style="color:var(--color-gray)">Maksimal 10 tiket per pemesanan.</small>
                        </div>

                        <div class="mb-4">
                            <label for="metode_pembayaran">Metode Pembayaran</label>
                            <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="E-Wallet">E-Wallet (OVO/DANA/GoPay)</option>
                                <option value="Bayar di Loket">Bayar di Loket</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-cinema-primary w-100 py-3 ripple">
                            <i class="fa-solid fa-ticket me-2"></i> Konfirmasi Pemesanan
                        </button>
                    </form>
                </div>
            </div>

            <!-- RINGKASAN PEMESANAN -->
            <div class="col-lg-5 reveal">
                <div class="summary-card">
                    <div class="d-flex gap-3 mb-4">
                        <img src="assets/images/posters/<?= htmlspecialchars($film['poster']) ?>" class="poster-mini" alt="<?= htmlspecialchars($film['judul']) ?>">
                        <div>
                            <h5 class="mb-1"><?= htmlspecialchars($film['judul']) ?></h5>
                            <p class="mb-1" style="color:var(--color-gray); font-size:0.85rem;"><?= htmlspecialchars($film['genre']) ?></p>
                            <span class="badge-rating position-static d-inline-block"><i class="fa-solid fa-star"></i> <?= number_format($film['rating'], 1) ?></span>
                        </div>
                    </div>
                    <div class="summary-row"><span>Studio</span><span><?= htmlspecialchars($film['studio']) ?></span></div>
                    <div class="summary-row"><span>Durasi</span><span><?= $film['durasi'] ?> Menit</span></div>
                    <div class="summary-row"><span>Harga / Tiket</span><span>Rp <?= number_format($film['harga'], 0, ',', '.') ?></span></div>
                    <div class="summary-row"><span>Jumlah Tiket</span><span id="ringkasan_jumlah">1 Tiket</span></div>
                    <div class="summary-total"><span>Total Bayar</span><span id="total_display">Rp <?= number_format($film['harga'], 0, ',', '.') ?></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
