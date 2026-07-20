<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Jika sudah login, langsung arahkan ke dashboard sesuai role
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'dashboard_admin.php' : 'dashboard_user.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            header('Location: ' . ($user['role'] === 'admin' ? 'dashboard_admin.php' : 'dashboard_user.php'));
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - AnimePlex</title>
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
                    <h3 class="mb-1">Selamat Datang Kembali</h3>
                    <p style="color:var(--color-gray)" class="mb-4">Masuk untuk memesan tiket dan mengelola reservasi Anda.</p>

                    <?php if ($error): ?>
                        <div class="alert-cinema-error mb-3"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="login.php" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" class="btn btn-cinema-primary w-100 py-3 ripple mt-2">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-0" style="color:var(--color-gray); font-size:0.9rem;">
                        Belum punya akun? <a href="register.php" style="color:var(--color-red-glow); font-weight:600;">Daftar di sini</a>
                    </p>
                    <p class="text-center mt-2 mb-0">
                        <a href="index.php" style="color:var(--color-gray); font-size:0.85rem;"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                    </p>

                    <div class="auth-demo-box mt-4">
                        <p class="mb-1"><b>Demo Admin:</b> admin@animeplex.id / admin123</p>
                        <p class="mb-0"><b>Demo User:</b> rangga@example.com / user123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
