<?php
require_once 'config/database.php';

/* ============================================================
   AMBIL DATA FILM DARI DATABASE
   ============================================================ */

// Pencarian berdasarkan judul film
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Pagination
$per_page = 8;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

if ($keyword !== '') {
    $stmtCount = $koneksi->prepare("SELECT COUNT(*) FROM film WHERE judul LIKE :kw");
    $stmtCount->execute(['kw' => '%' . $keyword . '%']);
    $totalFilm = (int) $stmtCount->fetchColumn();

    $stmt = $koneksi->prepare("SELECT * FROM film WHERE judul LIKE :kw ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':kw', '%' . $keyword . '%');
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
} else {
    $totalFilm = (int) $koneksi->query("SELECT COUNT(*) FROM film")->fetchColumn();

    $stmt = $koneksi->prepare("SELECT * FROM film ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
}
$daftarFilm = $stmt->fetchAll();
$totalPages = max(1, ceil($totalFilm / $per_page));

// Featured movies (untuk hero & badge featured)
$featured = $koneksi->query("SELECT * FROM film WHERE featured = 1 ORDER BY created_at DESC LIMIT 3")->fetchAll();

// Top Rated (berdasarkan rating tertinggi)
$topRated = $koneksi->query("SELECT * FROM film ORDER BY rating DESC LIMIT 5")->fetchAll();

// Film untuk trailer section (ambil salah satu featured yang punya trailer)
$trailerFilm = $koneksi->query("SELECT * FROM film WHERE trailer_url IS NOT NULL ORDER BY featured DESC LIMIT 1")->fetch();

function embedYoutube($url) {
    if (!$url) return '';
    preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11}).*/', $url, $match);
    $id = $match[1] ?? '';
    return "https://www.youtube.com/embed/{$id}";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AnimePlex - Reservasi Tiket Bioskop Anime Online</title>
<meta name="description" content="Pesan tiket bioskop anime favoritmu secara online, cepat dan mudah.">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<!-- Custom CSS -->
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- LOADING SCREEN -->
<div id="loading-screen">
    <div class="loader-ring"></div>
    <div class="loader-text">ANIMEPLEX</div>
</div>

<!-- NAVBAR -->
<?php include 'includes/navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero-section" id="beranda">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="hero-badge"><i class="fa-solid fa-fire"></i> Now Streaming di Bioskop</span>
                <h1 class="hero-title">Rasakan Sensasi<br>Nonton <span class="accent">Anime</span><br>Layar Lebar</h1>
                <p class="hero-desc">
                    AnimePlex menghadirkan film-film anime terbaik dengan kualitas gambar tajam dan suara sinematik.
                    Pesan tiketmu sekarang, hindari antrean, dan nikmati pengalaman menonton terbaik bersama kami.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#now-showing" class="btn btn-cinema-primary ripple"><i class="fa-solid fa-ticket me-2"></i>Pesan Tiket Sekarang</a>
                    <a href="#trailer" class="btn btn-cinema-outline ripple"><i class="fa-solid fa-play me-2"></i>Tonton Trailer</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat"><h3>12+</h3><p>Film Anime</p></div>
                    <div class="hero-stat"><h3>4</h3><p>Studio Premium</p></div>
                    <div class="hero-stat"><h3>15K+</h3><p>Penonton Puas</p></div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-poster-stack">
                    <?php if (isset($featured[2])): ?>
                        <img src="assets/images/posters/<?= htmlspecialchars($featured[2]['poster']) ?>" class="hero-poster-img hero-poster-3" alt="<?= htmlspecialchars($featured[2]['judul']) ?>">
                    <?php endif; ?>
                    <?php if (isset($featured[1])): ?>
                        <img src="assets/images/posters/<?= htmlspecialchars($featured[1]['poster']) ?>" class="hero-poster-img hero-poster-2" alt="<?= htmlspecialchars($featured[1]['judul']) ?>">
                    <?php endif; ?>
                    <?php if (isset($featured[0])): ?>
                        <img src="assets/images/posters/<?= htmlspecialchars($featured[0]['poster']) ?>" class="hero-poster-img hero-poster-1" alt="<?= htmlspecialchars($featured[0]['judul']) ?>">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SEARCH FORM -->
<div class="container">
    <div class="search-form-wrap">
        <form action="index.php" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-white"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="keyword" class="form-control" placeholder="Cari judul film anime favoritmu... (mis: Kimetsu, Suzume)" value="<?= htmlspecialchars($keyword) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-search w-100 ripple"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari Film</button>
            </div>
        </form>
    </div>
</div>

<!-- NOW SHOWING / DAFTAR FILM -->
<section class="section-pad" id="now-showing">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end section-title-wrap reveal">
            <div>
                <span class="section-eyebrow">Sedang Tayang</span>
                <h2 class="section-title">
                    <?= $keyword !== '' ? 'Hasil Pencarian: "' . htmlspecialchars($keyword) . '"' : 'Daftar Film Anime' ?>
                </h2>
            </div>
            <div class="filter-pills mt-3 mt-md-0">
                <span class="filter-pill active" data-filter="all">Semua</span>
                <span class="filter-pill" data-filter="Now Showing">Now Showing</span>
                <span class="filter-pill" data-filter="Coming Soon">Coming Soon</span>
            </div>
        </div>

        <?php if (empty($daftarFilm)): ?>
            <div class="empty-state reveal">
                <i class="fa-solid fa-film"></i>
                <h5>Film tidak ditemukan</h5>
                <p>Coba gunakan kata kunci lain atau <a href="index.php" class="text-danger">lihat semua film</a>.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($daftarFilm as $film): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 movie-col reveal">
                        <div class="movie-card" data-status="<?= htmlspecialchars($film['status']) ?>">
                            <span class="badge-status <?= $film['status'] === 'Now Showing' ? 'badge-now' : 'badge-soon' ?>">
                                <?= $film['status'] === 'Now Showing' ? 'Now Showing' : 'Coming Soon' ?>
                            </span>
                            <span class="badge-rating"><i class="fa-solid fa-star"></i> <?= number_format($film['rating'], 1) ?></span>
                            <div class="poster-wrap">
                                <img src="assets/images/posters/<?= htmlspecialchars($film['poster']) ?>" alt="<?= htmlspecialchars($film['judul']) ?>" loading="lazy">
                                <div class="poster-overlay">
                                    <a href="detail.php?id=<?= $film['id_film'] ?>" class="btn btn-cinema-primary btn-sm ripple">Lihat Detail</a>
                                </div>
                            </div>
                            <div class="movie-card-body">
                                <p class="genre"><?= htmlspecialchars($film['genre']) ?></p>
                                <h5 title="<?= htmlspecialchars($film['judul']) ?>"><?= htmlspecialchars($film['judul']) ?></h5>
                                <div class="movie-meta">
                                    <span><i class="fa-regular fa-clock"></i> <?= $film['durasi'] ?> menit</span>
                                    <span class="price">Rp <?= number_format($film['harga'], 0, ',', '.') ?></span>
                                </div>
                                <a href="detail.php?id=<?= $film['id_film'] ?>" class="btn-detail ripple">Lihat Detail <i class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" style="background:<?= $i === $page ? 'var(--color-red)' : 'var(--color-dark-2)' ?>;border-color:rgba(255,255,255,0.08);color:#fff;"
                               href="?page=<?= $i ?><?= $keyword !== '' ? '&keyword=' . urlencode($keyword) : '' ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<!-- COMING SOON -->
<section class="section-pad" id="coming-soon" style="background:var(--color-dark);">
    <div class="container">
        <div class="section-title-wrap reveal">
            <span class="section-eyebrow">Segera Tayang</span>
            <h2 class="section-title">Coming Soon</h2>
        </div>
        <?php
        $comingSoon = $koneksi->query("SELECT * FROM film WHERE status = 'Coming Soon' ORDER BY created_at DESC LIMIT 4")->fetchAll();
        ?>
        <?php if (empty($comingSoon)): ?>
            <p class="text-secondary">Belum ada film yang akan datang saat ini.</p>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($comingSoon as $film): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 reveal">
                    <div class="movie-card">
                        <span class="badge-status badge-soon">Coming Soon</span>
                        <span class="badge-rating"><i class="fa-solid fa-star"></i> <?= number_format($film['rating'], 1) ?></span>
                        <div class="poster-wrap">
                            <img src="assets/images/posters/<?= htmlspecialchars($film['poster']) ?>" alt="<?= htmlspecialchars($film['judul']) ?>" loading="lazy">
                            <div class="poster-overlay">
                                <a href="detail.php?id=<?= $film['id_film'] ?>" class="btn btn-cinema-primary btn-sm ripple">Lihat Detail</a>
                            </div>
                        </div>
                        <div class="movie-card-body">
                            <p class="genre"><?= htmlspecialchars($film['genre']) ?></p>
                            <h5><?= htmlspecialchars($film['judul']) ?></h5>
                            <div class="movie-meta">
                                <span><i class="fa-regular fa-clock"></i> <?= $film['durasi'] ?> menit</span>
                                <span class="price">Rp <?= number_format($film['harga'], 0, ',', '.') ?></span>
                            </div>
                            <a href="detail.php?id=<?= $film['id_film'] ?>" class="btn-detail ripple">Lihat Detail <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- TOP RATED -->
<section class="section-pad" id="top-rated">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 reveal">
                <span class="section-eyebrow">Paling Diminati</span>
                <h2 class="section-title mb-3">Top Rated Anime</h2>
                <p class="text-secondary" style="color:var(--color-gray)!important;">
                    Deretan film anime dengan rating tertinggi pilihan penonton AnimePlex. Jangan sampai ketinggalan!
                </p>
            </div>
            <div class="col-lg-7 reveal">
                <?php foreach ($topRated as $index => $film): ?>
                <a href="detail.php?id=<?= $film['id_film'] ?>" class="top-rated-item text-decoration-none text-white d-flex">
                    <span class="top-rated-rank"><?= $index + 1 ?></span>
                    <img src="assets/images/posters/<?= htmlspecialchars($film['poster']) ?>" alt="<?= htmlspecialchars($film['judul']) ?>">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><?= htmlspecialchars($film['judul']) ?></h6>
                        <small style="color:var(--color-gray)"><?= htmlspecialchars($film['genre']) ?></small>
                    </div>
                    <span class="badge-rating align-self-center position-static"><i class="fa-solid fa-star"></i> <?= number_format($film['rating'], 1) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- TRAILER SECTION -->
<?php if ($trailerFilm): ?>
<section class="section-pad" id="trailer" style="background:var(--color-dark);">
    <div class="container">
        <div class="section-title-wrap text-center reveal">
            <span class="section-eyebrow">Cuplikan Film</span>
            <h2 class="section-title">Trailer: <?= htmlspecialchars($trailerFilm['judul']) ?></h2>
        </div>
        <div class="row justify-content-center reveal">
            <div class="col-lg-9">
                <div class="trailer-frame-wrap">
                    <iframe src="<?= embedYoutube($trailerFilm['trailer_url']) ?>" title="Trailer <?= htmlspecialchars($trailerFilm['judul']) ?>" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- TESTIMONI -->
<section class="section-pad" id="testimoni">
    <div class="container">
        <div class="section-title-wrap text-center reveal">
            <span class="section-eyebrow">Kata Mereka</span>
            <h2 class="section-title">Testimoni Penonton</h2>
        </div>
        <div class="row g-4">
            <?php
            $testimonials = [
                ['nama' => 'Dimas Prakoso', 'isi' => 'Prosesnya cepat banget, tinggal pilih film, isi data, langsung dapat e-ticket. Gak perlu antre lagi di loket!', 'inisial' => 'DP'],
                ['nama' => 'Anisa Rahma', 'isi' => 'Tampilan websitenya keren, berasa nonton di bioskop premium beneran. Pilihan filmnya juga lengkap!', 'inisial' => 'AR'],
                ['nama' => 'Fajar Nugraha', 'isi' => 'Suka banget sama fitur pencarian filmnya, jadi gampang nemuin judul anime favorit saya.', 'inisial' => 'FN'],
            ];
            foreach ($testimonials as $t): ?>
            <div class="col-md-4 reveal">
                <div class="glass-card p-4 h-100">
                    <div class="stars-row mb-3">
                        <?php for ($i=0;$i<5;$i++) echo '<i class="fa-solid fa-star"></i>'; ?>
                    </div>
                    <p style="color:var(--color-gray-light)">"<?= htmlspecialchars($t['isi']) ?>"</p>
                    <div class="d-flex align-items-center gap-3 mt-4">
                        <div class="testi-avatar"><?= $t['inisial'] ?></div>
                        <div>
                            <h6 class="mb-0"><?= $t['nama'] ?></h6>
                            <small style="color:var(--color-gray)">Penonton AnimePlex</small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section-pad" id="faq" style="background:var(--color-dark);">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 reveal">
                <span class="section-eyebrow">Pertanyaan Umum</span>
                <h2 class="section-title mb-3">FAQ</h2>
                <p style="color:var(--color-gray)">Masih ada pertanyaan lain? Hubungi kami melalui form kontak di bawah.</p>
            </div>
            <div class="col-lg-7 reveal">
                <div class="accordion accordion-cinema" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Bagaimana cara memesan tiket di AnimePlex?</button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Pilih film yang ingin ditonton, klik "Lihat Detail", pilih jadwal tayang, lalu isi formulir reservasi hingga muncul e-ticket sebagai bukti pemesanan.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Apakah saya perlu mencetak e-ticket?</button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Tidak wajib. Anda cukup menunjukkan kode booking pada e-ticket kepada petugas di lokasi bioskop.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Metode pembayaran apa saja yang tersedia?</button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Saat ini tersedia metode Transfer Bank, E-Wallet, dan pembayaran di tempat (Bayar di Loket).</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">Bisakah saya membatalkan reservasi?</button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Pembatalan dapat dilakukan maksimal 2 jam sebelum jadwal tayang dengan menghubungi layanan pelanggan kami.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="section-pad newsletter-section">
    <div class="container">
        <div class="row justify-content-center text-center reveal">
            <div class="col-lg-7">
                <span class="section-eyebrow">Jangan Sampai Ketinggalan</span>
                <h2 class="section-title mb-3">Berlangganan Newsletter Kami</h2>
                <p style="color:var(--color-gray)" class="mb-4">Dapatkan info film anime terbaru, promo tiket, dan jadwal tayang eksklusif langsung ke email Anda.</p>
                <form id="newsletterForm" class="d-flex flex-wrap justify-content-center gap-2">
                    <input type="email" required class="form-control" style="max-width:340px;background:var(--color-dark-2);border:1px solid rgba(255,255,255,0.1);color:#fff;padding:12px 18px;border-radius:10px;" placeholder="Masukkan alamat email Anda">
                    <button type="submit" class="btn btn-cinema-primary ripple">Berlangganan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section-pad" id="contact">
    <div class="container">
        <div class="section-title-wrap text-center reveal">
            <span class="section-eyebrow">Hubungi Kami</span>
            <h2 class="section-title">Ada Pertanyaan?</h2>
        </div>
        <div class="row justify-content-center reveal">
            <div class="col-lg-7">
                <form id="contactForm" class="row g-3 needs-validation" novalidate>
                    <div class="col-md-6">
                        <input type="text" class="form-control" style="background:var(--color-dark-2);border:1px solid rgba(255,255,255,0.1);color:#fff;padding:12px 16px;border-radius:10px;" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" class="form-control" style="background:var(--color-dark-2);border:1px solid rgba(255,255,255,0.1);color:#fff;padding:12px 16px;border-radius:10px;" placeholder="Alamat Email" required>
                    </div>
                    <div class="col-12">
                        <textarea class="form-control" rows="4" style="background:var(--color-dark-2);border:1px solid rgba(255,255,255,0.1);color:#fff;padding:12px 16px;border-radius:10px;" placeholder="Tulis pesan Anda..." required></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-cinema-primary px-5 ripple"><i class="fa-solid fa-paper-plane me-2"></i>Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<?php include 'includes/footer.php'; ?>

</body>
</html>
