<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $koneksi->prepare("SELECT * FROM film WHERE id_film = :id");
$stmt->execute(['id' => $id]);
$film = $stmt->fetch();

// Jika film tidak ditemukan, kembalikan ke beranda
if (!$film) {
    header('Location: index.php');
    exit;
}

$jadwalArray = array_filter(array_map('trim', explode(',', $film['jadwal'])));

// Rekomendasi film lain dengan genre serupa
$stmtRekomendasi = $koneksi->prepare("SELECT * FROM film WHERE id_film != :id ORDER BY RAND() LIMIT 4");
$stmtRekomendasi->execute(['id' => $id]);
$rekomendasi = $stmtRekomendasi->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($film['judul']) ?> - AnimePlex</title>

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

<!-- BREADCRUMB -->
<div class="breadcrumb-cinema">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="index.php#now-showing">Daftar Film</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($film['judul']) ?></li>
        </ol>
    </div>
</div>

<!-- DETAIL HERO -->
<section class="detail-hero" style="background-image:url('assets/images/posters/<?= htmlspecialchars($film['poster']) ?>');">
    <div class="detail-hero-overlay"></div>
    <div class="container position-relative">
        <div class="row g-5">
            <div class="col-lg-4 reveal">
                <img src="assets/images/posters/<?= htmlspecialchars($film['poster']) ?>" alt="<?= htmlspecialchars($film['judul']) ?>" class="detail-poster">
            </div>
            <div class="col-lg-8 reveal">
                <span class="badge-status <?= $film['status'] === 'Now Showing' ? 'badge-now' : 'badge-soon' ?>" style="position:static; display:inline-block; margin-bottom:14px;">
                    <?= $film['status'] === 'Now Showing' ? 'Now Showing' : 'Coming Soon' ?>
                </span>
                <h1 class="hero-title mb-3" style="font-size:clamp(2rem,4vw,3.2rem);"><?= htmlspecialchars($film['judul']) ?></h1>
                <div class="mb-4">
                    <span class="detail-info-pill"><i class="fa-solid fa-star text-warning me-1"></i> <?= number_format($film['rating'], 1) ?> / 5.0</span>
                    <span class="detail-info-pill"><i class="fa-regular fa-clock me-1"></i> <?= $film['durasi'] ?> Menit</span>
                    <span class="detail-info-pill"><i class="fa-solid fa-film me-1"></i> <?= htmlspecialchars($film['genre']) ?></span>
                    <span class="detail-info-pill"><i class="fa-solid fa-door-open me-1"></i> <?= htmlspecialchars($film['studio']) ?></span>
                </div>
                <h5 class="mb-2">Sinopsis</h5>
                <p style="color:var(--color-gray-light); line-height:1.8; max-width:700px;"><?= nl2br(htmlspecialchars($film['sinopsis'])) ?></p>

                <h5 class="mt-4 mb-3">Harga Tiket</h5>
                <p class="fs-3 fw-bold" style="color:var(--color-red-glow)">Rp <?= number_format($film['harga'], 0, ',', '.') ?> <span class="fs-6 fw-normal" style="color:var(--color-gray)">/ tiket</span></p>

                <?php if ($film['status'] === 'Now Showing'): ?>
                    <a href="reservasi.php?id=<?= $film['id_film'] ?>" class="btn btn-cinema-primary btn-lg mt-3 ripple">
                        <i class="fa-solid fa-ticket me-2"></i> Pesan Tiket Sekarang
                    </a>
                <?php else: ?>
                    <button class="btn btn-cinema-outline btn-lg mt-3" disabled>
                        <i class="fa-solid fa-clock me-2"></i> Segera Tayang
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- JADWAL TAYANG -->
<?php if (!empty($jadwalArray) && $film['status'] === 'Now Showing'): ?>
<section class="section-pad" style="padding-top:50px;">
    <div class="container reveal">
        <h5 class="mb-3">Jadwal Tayang Hari Ini</h5>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($jadwalArray as $jam): ?>
                <span class="schedule-btn"><i class="fa-regular fa-clock me-1"></i> <?= htmlspecialchars($jam) ?> WIB</span>
            <?php endforeach; ?>
        </div>
        <small style="color:var(--color-gray)" class="d-block mt-2">* Pilih jadwal lengkap pada halaman reservasi tiket.</small>
    </div>
</section>
<?php endif; ?>

<!-- TRAILER -->
<?php if ($film['trailer_url']): ?>
<section class="section-pad" style="background:var(--color-dark); padding-top:20px;">
    <div class="container reveal">
        <h5 class="mb-3">Trailer</h5>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="trailer-frame-wrap">
                    <?php
                    preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11}).*/', $film['trailer_url'], $m);
                    $ytId = $m[1] ?? '';
                    ?>
                    <iframe src="https://www.youtube.com/embed/<?= $ytId ?>" title="Trailer" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- REKOMENDASI FILM LAIN -->
<section class="section-pad">
    <div class="container">
        <div class="section-title-wrap reveal">
            <span class="section-eyebrow">Rekomendasi</span>
            <h2 class="section-title">Film Lainnya</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($rekomendasi as $r): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 reveal">
                    <div class="movie-card">
                        <span class="badge-status <?= $r['status'] === 'Now Showing' ? 'badge-now' : 'badge-soon' ?>"><?= $r['status'] ?></span>
                        <span class="badge-rating"><i class="fa-solid fa-star"></i> <?= number_format($r['rating'], 1) ?></span>
                        <div class="poster-wrap">
                            <img src="assets/images/posters/<?= htmlspecialchars($r['poster']) ?>" alt="<?= htmlspecialchars($r['judul']) ?>" loading="lazy">
                            <div class="poster-overlay">
                                <a href="detail.php?id=<?= $r['id_film'] ?>" class="btn btn-cinema-primary btn-sm ripple">Lihat Detail</a>
                            </div>
                        </div>
                        <div class="movie-card-body">
                            <p class="genre"><?= htmlspecialchars($r['genre']) ?></p>
                            <h5><?= htmlspecialchars($r['judul']) ?></h5>
                            <div class="movie-meta">
                                <span><i class="fa-regular fa-clock"></i> <?= $r['durasi'] ?> menit</span>
                                <span class="price">Rp <?= number_format($r['harga'], 0, ',', '.') ?></span>
                            </div>
                            <a href="detail.php?id=<?= $r['id_film'] ?>" class="btn-detail ripple">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
