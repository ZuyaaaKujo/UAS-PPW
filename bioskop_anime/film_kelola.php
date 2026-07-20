<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireAdmin();

$current_dash = 'film';

// Proses hapus film
if (isset($_GET['hapus'])) {
    $idHapus = (int) $_GET['hapus'];
    $stmt = $koneksi->prepare("DELETE FROM film WHERE id_film = :id");
    $stmt->execute(['id' => $idHapus]);
    header('Location: film_kelola.php?deleted=1');
    exit;
}

$daftarFilm = $koneksi->query("SELECT * FROM film ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Film - AnimePlex</title>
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
            <h2 class="section-title" style="font-size:1.8rem;">Kelola Film</h2>
        </div>
        <a href="film_form.php" class="btn btn-cinema-primary ripple"><i class="fa-solid fa-plus me-2"></i>Tambah Film</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert-cinema-error mb-3" style="background:rgba(40,180,99,0.12); border-color:rgba(40,180,99,0.4); color:#28b463;">
            <i class="fa-solid fa-circle-check me-2"></i>Film berhasil dihapus.
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['saved'])): ?>
        <div class="alert-cinema-error mb-3" style="background:rgba(40,180,99,0.12); border-color:rgba(40,180,99,0.4); color:#28b463;">
            <i class="fa-solid fa-circle-check me-2"></i>Data film berhasil disimpan.
        </div>
    <?php endif; ?>

    <div class="dash-panel">
        <h5>Daftar Seluruh Film (<?= count($daftarFilm) ?>)</h5>
        <div class="table-responsive">
            <table class="table table-cinema">
                <thead>
                    <tr><th>Poster</th><th>Judul</th><th>Genre</th><th>Harga</th><th>Status</th><th>Rating</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarFilm)): ?>
                        <tr><td colspan="7" class="text-center py-4" style="color:var(--color-gray)">Belum ada data film.</td></tr>
                    <?php else: foreach ($daftarFilm as $f): ?>
                        <tr>
                            <td><img src="assets/images/posters/<?= htmlspecialchars($f['poster']) ?>" class="table-poster-mini" alt=""></td>
                            <td><?= htmlspecialchars($f['judul']) ?></td>
                            <td><?= htmlspecialchars($f['genre']) ?></td>
                            <td>Rp <?= number_format($f['harga'], 0, ',', '.') ?></td>
                            <td><span class="badge-pill-status <?= $f['status'] === 'Now Showing' ? 'badge-berhasil' : 'badge-menunggu' ?>"><?= htmlspecialchars($f['status']) ?></span></td>
                            <td><i class="fa-solid fa-star text-warning"></i> <?= number_format($f['rating'], 1) ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="film_form.php?id=<?= $f['id_film'] ?>" class="btn-icon-sm edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="film_kelola.php?hapus=<?= $f['id_film'] ?>" class="btn-icon-sm delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus film ini beserta seluruh reservasinya?');"><i class="fa-solid fa-trash"></i></a>
                                </div>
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
