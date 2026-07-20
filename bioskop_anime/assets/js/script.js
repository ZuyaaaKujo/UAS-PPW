/* =========================================================
   ANIME MOVIE CINEMA - MAIN JAVASCRIPT
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* -----------------------------------------------------
       1. LOADING SCREEN
    ----------------------------------------------------- */
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        window.addEventListener('load', function () {
            setTimeout(() => loadingScreen.classList.add('hide'), 400);
        });
        // Fallback jika event load lambat / gambar berat
        setTimeout(() => loadingScreen.classList.add('hide'), 2000);
    }

    /* -----------------------------------------------------
       2. STICKY NAVBAR ON SCROLL
    ----------------------------------------------------- */
    const navbar = document.querySelector('.navbar-cinema');
    function handleNavbarScroll() {
        if (!navbar) return;
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    window.addEventListener('scroll', handleNavbarScroll);
    handleNavbarScroll();

    /* -----------------------------------------------------
       3. SCROLL REVEAL ANIMATION
    ----------------------------------------------------- */
    const revealEls = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    revealEls.forEach(el => revealObserver.observe(el));

    /* -----------------------------------------------------
       4. SCROLL TO TOP BUTTON
    ----------------------------------------------------- */
    const scrollTopBtn = document.getElementById('scrollTopBtn');
    if (scrollTopBtn) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 400) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });
        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* -----------------------------------------------------
       5. RIPPLE EFFECT ON BUTTONS
    ----------------------------------------------------- */
    document.querySelectorAll('.ripple').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const rect = btn.getBoundingClientRect();
            const circle = document.createElement('span');
            const diameter = Math.max(rect.width, rect.height);
            circle.style.width = circle.style.height = diameter + 'px';
            circle.style.left = (e.clientX - rect.left - diameter / 2) + 'px';
            circle.style.top = (e.clientY - rect.top - diameter / 2) + 'px';
            circle.classList.add('ripple-effect');
            const old = btn.querySelector('.ripple-effect');
            if (old) old.remove();
            btn.appendChild(circle);
            setTimeout(() => circle.remove(), 600);
        });
    });

    /* -----------------------------------------------------
       6. FILM CARD FILTER (Now Showing / Coming Soon / All)
    ----------------------------------------------------- */
    const filterPills = document.querySelectorAll('.filter-pill');
    const movieCards = document.querySelectorAll('[data-status]');
    filterPills.forEach(pill => {
        pill.addEventListener('click', function () {
            filterPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            const filter = this.getAttribute('data-filter');
            movieCards.forEach(card => {
                if (filter === 'all' || card.getAttribute('data-status') === filter) {
                    card.closest('.movie-col').style.display = '';
                } else {
                    card.closest('.movie-col').style.display = 'none';
                }
            });
        });
    });

    /* -----------------------------------------------------
       7. JADWAL TAYANG SELECTOR (Halaman Detail)
    ----------------------------------------------------- */
    const scheduleButtons = document.querySelectorAll('.schedule-btn');
    const scheduleHiddenInput = document.getElementById('selected_jadwal');
    scheduleButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            scheduleButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            if (scheduleHiddenInput) scheduleHiddenInput.value = this.getAttribute('data-jadwal');
        });
    });

    /* -----------------------------------------------------
       8. HITUNG TOTAL PEMBAYARAN (Halaman Reservasi)
    ----------------------------------------------------- */
    const jumlahTiketInput = document.getElementById('jumlah_tiket');
    const hargaSatuan = document.getElementById('harga_satuan');
    const totalDisplay = document.getElementById('total_display');
    const totalHiddenInput = document.getElementById('total_pembayaran');
    const ringkasanJumlah = document.getElementById('ringkasan_jumlah');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        if (!jumlahTiketInput || !hargaSatuan) return;
        let jumlah = parseInt(jumlahTiketInput.value) || 0;
        if (jumlah < 1) jumlah = 1;
        if (jumlah > 10) jumlah = 10;
        jumlahTiketInput.value = jumlah;
        const harga = parseInt(hargaSatuan.value) || 0;
        const total = jumlah * harga;
        if (totalDisplay) totalDisplay.textContent = formatRupiah(total);
        if (totalHiddenInput) totalHiddenInput.value = total;
        if (ringkasanJumlah) ringkasanJumlah.textContent = jumlah + ' Tiket';
    }
    if (jumlahTiketInput) {
        jumlahTiketInput.addEventListener('input', hitungTotal);
        hitungTotal();
    }

    /* -----------------------------------------------------
       9. FORM VALIDATION (Bootstrap custom validation)
    ----------------------------------------------------- */
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                showToast('Mohon lengkapi seluruh data dengan benar.', 'error');
            }
            form.classList.add('was-validated');
        }, false);
    });

    /* -----------------------------------------------------
       10. TOAST NOTIFICATION (custom, tanpa dependency tambahan)
    ----------------------------------------------------- */
    window.showToast = function (message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.style.cssText = 'position:fixed;top:90px;right:20px;z-index:99999;display:flex;flex-direction:column;gap:10px;';
            document.body.appendChild(container);
        }
        const toast = document.createElement('div');
        const bg = type === 'error' ? '#e50914' : (type === 'info' ? '#2b6cb0' : '#1a7a3c');
        toast.style.cssText = `background:${bg};color:#fff;padding:14px 22px;border-radius:10px;font-size:0.9rem;font-weight:500;box-shadow:0 10px 30px rgba(0,0,0,0.4);opacity:0;transform:translateX(30px);transition:all 0.35s ease;max-width:320px;`;
        toast.textContent = message;
        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(0)';
        });
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(30px)';
            setTimeout(() => toast.remove(), 350);
        }, 3500);
    };

    /* -----------------------------------------------------
       11. NEWSLETTER FORM (dummy submit + toast)
    ----------------------------------------------------- */
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('input[type="email"]');
            if (emailInput && emailInput.checkValidity()) {
                showToast('Terima kasih telah berlangganan newsletter kami! 🎬', 'success');
                newsletterForm.reset();
            } else {
                showToast('Masukkan alamat email yang valid.', 'error');
            }
        });
    }

    /* -----------------------------------------------------
       12. CONTACT FORM (dummy submit + toast)
    ----------------------------------------------------- */
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (contactForm.checkValidity()) {
                showToast('Pesan Anda berhasil dikirim. Kami akan segera merespons!', 'success');
                contactForm.reset();
                contactForm.classList.remove('was-validated');
            } else {
                contactForm.classList.add('was-validated');
            }
        });
    }

    /* -----------------------------------------------------
       13. PRINT E-TICKET
    ----------------------------------------------------- */
    const printBtn = document.getElementById('printTicketBtn');
    if (printBtn) {
        printBtn.addEventListener('click', () => window.print());
    }

    /* -----------------------------------------------------
       14. AUTO-DISMISS SweetAlert-STYLE (SweetAlert2 handled inline via CDN if tersedia)
    ----------------------------------------------------- */
    // Lihat penggunaan Swal.fire() langsung pada halaman konfirmasi.php / reservasi.php

});
