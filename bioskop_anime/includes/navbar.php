<?php
require_once __DIR__ . '/auth.php';
// Menentukan halaman aktif untuk styling nav-link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-cinema">
    <div class="container">
        <a class="navbar-brand navbar-brand-cinema" href="index.php">
            <i class="fa-solid fa-clapperboard"></i> ANIME<span>PLEX</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCinema">
            <i class="fa-solid fa-bars text-white"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarCinema">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#now-showing">Now Showing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#coming-soon">Coming Soon</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#top-rated">Top Rated</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#faq">FAQ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#contact">Kontak</a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="sidebar-avatar" style="width:32px;height:32px;font-size:0.8rem;"><?= strtoupper(substr($_SESSION['nama'],0,1)) ?></span>
                            <span class="d-none d-lg-inline"><?= htmlspecialchars(explode(' ', $_SESSION['nama'])[0]) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="background:var(--color-dark-2); border:1px solid rgba(255,255,255,0.08);">
                            <li><a class="dropdown-item text-white" href="<?= isAdmin() ? 'dashboard_admin.php' : 'dashboard_user.php' ?>"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a></li>
                            <li><hr class="dropdown-divider" style="border-color:rgba(255,255,255,0.08);"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Keluar</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-2">
                        <a href="login.php" class="nav-link">Masuk</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="index.php#now-showing" class="btn btn-cinema-primary btn-sm ripple">
                            <i class="fa-solid fa-ticket"></i> Pesan Tiket
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
