<?php
// $current_dash harus di-set di halaman pemanggil untuk menandai menu aktif
$current_dash = $current_dash ?? '';
$isAdminUser  = isAdmin();
$inisial = strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1));
?>
<button class="sidebar-toggle-btn no-print" id="sidebarToggleBtn"><i class="fa-solid fa-bars"></i></button>

<aside class="sidebar-cinema" id="sidebarCinema">
    <a href="index.php" class="navbar-brand-cinema d-inline-flex mb-4">
        <i class="fa-solid fa-clapperboard"></i> ANIME<span>PLEX</span>
    </a>

    <div class="sidebar-user">
        <div class="sidebar-avatar"><?= $inisial ?></div>
        <div class="overflow-hidden">
            <h6 class="mb-0 text-truncate" style="font-size:0.92rem;"><?= htmlspecialchars($_SESSION['nama']) ?></h6>
            <small style="color:var(--color-gray)"><?= $isAdminUser ? 'Administrator' : 'Pengguna' ?></small>
        </div>
    </div>

    <nav class="flex-grow-1">
        <?php if ($isAdminUser): ?>
            <a href="dashboard_admin.php" class="nav-link-dash <?= $current_dash === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="film_kelola.php" class="nav-link-dash <?= $current_dash === 'film' ? 'active' : '' ?>"><i class="fa-solid fa-film"></i> Kelola Film</a>
            <a href="reservasi_kelola.php" class="nav-link-dash <?= $current_dash === 'reservasi' ? 'active' : '' ?>"><i class="fa-solid fa-ticket"></i> Kelola Reservasi</a>
        <?php else: ?>
            <a href="dashboard_user.php" class="nav-link-dash <?= $current_dash === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="dashboard_user.php#riwayat" id="navRiwayat" class="nav-link-dash <?= $current_dash === 'riwayat' ? 'active' : '' ?>" data-scroll-target="riwayat"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Reservasi</a>
            <a href="index.php#now-showing" class="nav-link-dash"><i class="fa-solid fa-clapperboard"></i> Pesan Tiket</a>
        <?php endif; ?>
        <a href="index.php" class="nav-link-dash"><i class="fa-solid fa-house"></i> Kembali ke Beranda</a>
    </nav>

    <a href="logout.php" class="nav-link-dash logout-link"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
</aside>

<script>
    document.getElementById('sidebarToggleBtn')?.addEventListener('click', function () {
        document.getElementById('sidebarCinema').classList.toggle('show');
    });

    // Perbaikan: klik menu dengan anchor (#) di halaman yang sama
    // tidak selalu memicu scroll bawaan browser jika hash URL tidak berubah
    // (misalnya setelah reload). Maka scroll dipaksa secara manual via JS.
    document.querySelectorAll('.nav-link-dash[data-scroll-target]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var currentPage = window.location.pathname.split('/').pop();
            var linkPage = this.getAttribute('href').split('#')[0];
            var targetId = this.getAttribute('data-scroll-target');
            var targetEl = document.getElementById(targetId);

            // Hanya cegah reload jika kita memang sudah berada di halaman yang sama
            if (targetEl && (linkPage === currentPage || linkPage === '')) {
                e.preventDefault();
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.pushState(null, '', '#' + targetId);
                // Tutup sidebar mobile setelah klik
                document.getElementById('sidebarCinema')?.classList.remove('show');
            }
        });
    });

    // Jika halaman dimuat langsung dengan hash #riwayat, scroll otomatis ke sana
    window.addEventListener('load', function () {
        if (window.location.hash === '#riwayat') {
            var el = document.getElementById('riwayat');
            if (el) setTimeout(function () { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 600);
        }
    });
</script>
