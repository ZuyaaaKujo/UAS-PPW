<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireAdmin();

$current_dash = 'film';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$film = null;
$error = '';

if ($id) {
    $stmt = $koneksi->prepare("SELECT * FROM film WHERE id_film = :id");
    $stmt->execute(['id' => $id]);
    $film = $stmt->fetch();
    if (!$film) { header('Location: film_kelola.php'); exit; }
}

// Daftar file poster yang tersedia di folder (untuk dipilih admin)
$posterDir = __DIR__ . '/assets/images/posters/';
$daftarPoster = is_dir($posterDir) ? array_diff(scandir($posterDir), ['.', '..']) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = trim($_POST['judul'] ?? '');
    $genre     = trim($_POST['genre'] ?? '');
    $durasi    = (int) ($_POST['durasi'] ?? 0);
    $sinopsis  = trim($_POST['sinopsis'] ?? '');
    $poster    = trim($_POST['poster'] ?? '');
    $harga     = (int) ($_POST['harga'] ?? 0);
    $jadwal    = trim($_POST['jadwal'] ?? '');
    $studio    = trim($_POST['studio'] ?? 'Studio 1');
    $rating    = (float) ($_POST['rating'] ?? 4.5);
    $status    = $_POST['status'] ?? 'Now Showing';
    $featured  = isset($_POST['featured']) ? 1 : 0;
    $trailer   = trim($_POST['trailer_url'] ?? '');

    if (!$judul || !$genre || !$durasi || !$sinopsis || !$poster || !$harga || !$jadwal) {
        $error = 'Seluruh field bertanda * wajib diisi.';
    } else {
        if ($id) {
            $stmt = $koneksi->prepare("UPDATE film SET judul=:judul, genre=:genre, durasi=:durasi, sinopsis=:sinopsis, poster=:poster, harga=:harga, jadwal=:jadwal, studio=:studio, rating=:rating, status=:status, featured=:featured, trailer_url=:trailer WHERE id_film=:id");
            $stmt->execute(compact('judul','genre','durasi','sinopsis','poster','harga','jadwal','studio','rating','status','featured') + ['trailer' => $trailer, 'id' => $id]);
        } else {
            $stmt = $koneksi->prepare("INSERT INTO film (judul, genre, durasi, sinopsis, poster, harga, jadwal, studio, rating, status, featured, trailer_url) VALUES (:judul,:genre,:durasi,:sinopsis,:poster,:harga,:jadwal,:studio,:rating,:status,:featured,:trailer)");
            $stmt->execute(compact('judul','genre','durasi','sinopsis','poster','harga','jadwal','studio','rating','status','featured') + ['trailer' => $trailer]);
        }
        header('Location: film_kelola.php?saved=1');
        exit;
    }
}

// Isi form (untuk mode edit / re-populate saat error)
$v = fn($key, $default = '') => htmlspecialchars($film[$key] ?? $_POST[$key] ?? $default);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $id ? 'Edit Film' : 'Tambah Film' ?> - AnimePlex</title>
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
            <h2 class="section-title" style="font-size:1.8rem;"><?= $id ? 'Edit Film' : 'Tambah Film Baru' ?></h2>
        </div>
        <a href="film_kelola.php" class="btn btn-cinema-outline ripple"><i class="fa-solid fa-arrow-left me-2"></i>Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert-cinema-error mb-3"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="dash-panel">
        <form method="POST" class="row g-3 needs-validation" novalidate>
            <div class="col-md-8">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Judul Film *</label>
                <input type="text" name="judul" class="form-control" value="<?= $v('judul') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Genre *</label>
                <input type="text" name="genre" class="form-control" value="<?= $v('genre') ?>" placeholder="Action, Fantasy" required>
            </div>

            <div class="col-md-3">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Durasi (menit) *</label>
                <input type="number" name="durasi" class="form-control" value="<?= $v('durasi') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Harga Tiket *</label>
                <input type="number" name="harga" class="form-control" value="<?= $v('harga') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Studio</label>
                <input type="text" name="studio" class="form-control" value="<?= $v('studio', 'Studio 1') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Rating (0-5)</label>
                <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="<?= $v('rating', '4.5') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Poster (pilih dari folder assets/images/posters) *</label>
                <select name="poster" class="form-select" required>
                    <option value="" disabled <?= empty($film['poster']) ? 'selected' : '' ?>>-- Pilih Poster --</option>
                    <?php foreach ($daftarPoster as $p): ?>
                        <option value="<?= htmlspecialchars($p) ?>" <?= ($film['poster'] ?? '') === $p ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Status</label>
                <select name="status" class="form-select">
                    <option value="Now Showing" <?= ($film['status'] ?? '') === 'Now Showing' ? 'selected' : '' ?>>Now Showing</option>
                    <option value="Coming Soon" <?= ($film['status'] ?? '') === 'Coming Soon' ? 'selected' : '' ?>>Coming Soon</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Sinopsis *</label>
                <textarea name="sinopsis" rows="4" class="form-control" required><?= $v('sinopsis') ?></textarea>
            </div>

            <div class="col-md-8">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">Jadwal Tayang * (pisahkan dengan koma, contoh: 10:00,13:00,16:00)</label>
                <input type="text" name="jadwal" class="form-control" value="<?= $v('jadwal') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" style="color:var(--color-gray-light); font-weight:600; font-size:0.86rem;">URL Trailer YouTube</label>
                <input type="text" name="trailer_url" class="form-control" value="<?= $v('trailer_url') ?>" placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="featured" name="featured" <?= !empty($film['featured']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="featured" style="color:var(--color-gray-light)">Jadikan Featured Movie (tampil di hero beranda)</label>
                </div>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-cinema-primary px-5 py-3 ripple"><i class="fa-solid fa-floppy-disk me-2"></i> Simpan Film</button>
            </div>
        </form>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
