<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'dashboard_admin.php' : 'dashboard_user.php'));
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Seluruh data wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmtCek = $koneksi->prepare("SELECT id_user FROM users WHERE email = :email");
        $stmtCek->execute(['email' => $email]);

        if ($stmtCek->fetch()) {
            $error = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = $koneksi->prepare("INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, 'user')");
            $stmtInsert->execute(['nama' => $nama, 'email' => $email, 'password' => $hash]);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun - AnimePlex</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/auth.css" rel="stylesheet">
</head>
<body>

<div id="loading-screen">
    <div class="loader-ring"></div>
    <div class="loader-text">ANIMEPLEX</div>
</div>

<section class="auth-section">
    <div class="auth-bg"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card reveal active">
                    <a href="index.php" class="navbar-brand-cinema d-inline-flex mb-4">
                        <i class="fa-solid fa-clapperboard"></i> ANIME<span>PLEX</span>
                    </a>

                    <?php if ($success): ?>
                        <div style="width:70px;height:70px;background:rgba(40,180,99,0.15);border:2px solid #28b463;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                            <i class="fa-solid fa-check fa-xl" style="color:#28b463;"></i>
                        </div>
                        <h3 class="mb-2">Pendaftaran Berhasil!</h3>
                        <p style="color:var(--color-gray)" class="mb-4">Akun Anda sudah aktif. Silakan login untuk mulai memesan tiket.</p>
                        <a href="login.php" class="btn btn-cinema-primary w-100 py-3 ripple"><i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang</a>
                    <?php else: ?>
                        <h3 class="mb-1">Buat Akun Baru</h3>
                        <p style="color:var(--color-gray)" class="mb-4">Daftar untuk memesan tiket lebih cepat dan melihat riwayat reservasi Anda.</p>

                        <?php if ($error): ?>
                            <div class="alert-cinema-error mb-3"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="register.php" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required minlength="3" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
                            </div>
                            <div class="mb-3">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-cinema-primary w-100 py-3 ripple mt-2">
                                <i class="fa-solid fa-user-plus me-2"></i> Daftar Sekarang
                            </button>
                        </form>

                        <p class="text-center mt-4 mb-0" style="color:var(--color-gray); font-size:0.9rem;">
                            Sudah punya akun? <a href="login.php" style="color:var(--color-red-glow); font-weight:600;">Masuk di sini</a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
