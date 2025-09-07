<!-- Spinner Start -->
<div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center" style="z-index: 9999;">
    <div class="spinner-container">
        <div class="spinner-grow text-primary" role="status"></div>
        <div class="spinner-text mt-3">
            <small class="text-muted">Memuat Agro Tiram Madani...</small>
        </div>
    </div>
</div>
<!-- Spinner End -->

<!-- Navbar Start -->
<div class="navbar-container fixed-top">
    <!-- Topbar -->
    <div class="topbar bg-primary d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center py-2">
                <div class="top-info d-flex align-items-center">
                    <small class="me-4 d-flex align-items-center">
                        <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                        <span class="text-white">Kota Tanjungpinang</span>
                    </small>
                    <small class="me-4 d-flex align-items-center">
                        <i class="fas fa-envelope me-2 text-warning"></i>
                        <a href="mailto:agrotirammadani@gmail.com" class="text-white text-decoration-none hover-effect">
                            agrotirammadani@gmail.com
                        </a>
                    </small>
                    <small class="d-flex align-items-center">
                        <i class="fas fa-phone me-2 text-warning"></i>
                        <a href="tel:+6282179003688" class="text-white text-decoration-none hover-effect">
                            +62 821-7900-3688
                        </a>
                    </small>
                </div>
                <div class="top-link d-flex align-items-center">
                    <span class="text-white me-3 small">Ikuti Kami:</span>
                    <a href="https://instagram.com/agti_ma" class="social-link text-white me-3" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com/" class="social-link text-white me-3" target="_blank">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://youtube.com/" class="social-link text-white" target="_blank">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="main-navbar navbar navbar-expand-xl navbar-light bg-white shadow-sm">
        <div class="container">
            <!-- Brand/Logo dengan PNG -->
           <a href="index.php" class="navbar-brand d-flex align-items-center">
    <div class="brand-container">
        <!-- Logo Image Container -->
        <div class="brand-logo me-3">
            <!-- Logo PNG - Path sudah benar -->
            <img src="img/logo-agtima.png" 
                 alt="Logo AGTIMA" 
                 class="logo-image"
                 onload="this.style.opacity='1'; this.parentElement.classList.add('loaded');"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            
            <!-- Fallback Icon jika logo tidak ada/gagal load -->
            <div class="logo-fallback" style="display: none;">
                <i class="fas fa-seedling"></i>
            </div>
        </div>
        
        <!-- Brand Text -->
        <div class="brand-text">
            <h1 class="brand-title mb-0">Agro Tiram Madani</h1>
            <small class="brand-subtitle text-muted">Budidaya Jamur Berkualitas</small>
        </div>
    </div>
</a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon-custom">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- Main Navigation -->
                <ul class="navbar-nav mx-auto mb-2 mb-xl-0">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link active" data-page="beranda">
                            <i class="fas fa-home me-2"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="produk.php" class="nav-link" data-page="produk">
                            <i class="fas fa-boxes me-2"></i>Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="tentang_kami.php" class="nav-link" data-page="tentang">
                            <i class="fas fa-users me-2"></i>Tentang Kami
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="galeri.php" class="nav-link" data-page="galeri">
                            <i class="fas fa-images me-2"></i>Galeri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link" data-page="kontak">
                            <i class="fas fa-envelope me-2"></i>Kontak
                        </a>
                    </li>
                </ul>

                <!-- CTA Button -->
                <div class="navbar-cta ms-xl-3">
                    <a href="https://wa.me/6282179003688?text=Halo, saya ingin bertanya tentang produk Agro Tiram Madani" 
                       class="btn btn-primary btn-cta rounded-pill px-4 py-2" 
                       target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </nav>
</div>
<!-- Navbar End -->

<style>
/* NAVBAR COMPLETE STYLING - FIXED RESPONSIVE */

/* Reset margin dan padding */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Fix body */
body {
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1.6;
}

/* Navbar container */
.navbar-container {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
    width: 100%;
}

/* Topbar */
.topbar {
    background: #123a08 !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
    padding: 8px 0;
}

.topbar .hover-effect:hover {
    color: #f7c03f !important;
    transition: color 0.3s ease;
}

.social-link {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
    font-size: 12px;
}

.social-link:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #f7c03f !important;
    transform: translateY(-2px);
}

/* Main Navbar */
.main-navbar {
    padding: 12px 0 !important;
    background: rgba(255, 255, 255, 0.98) !important;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.main-navbar.scrolled {
    padding: 8px 0 !important;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}

/* Logo styling */
.brand-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
    position: relative;
}

.logo-image {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 8px;
    transition: all 0.3s ease;
    filter: drop-shadow(0 2px 8px rgba(0,0,0,0.1));
    opacity: 1 !important;
    background: none !important;
    animation: none !important;
}

.logo-fallback {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #f7c03f, #ffd700);
    border-radius: 12px;
    color: #123a08;
    box-shadow: 0 4px 15px rgba(247, 192, 63, 0.3);
    font-size: 1.8rem;
}

/* Brand container styles */
.brand-container {
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.brand-title {
    font-size: 1.6rem !important;
    font-weight: 700;
    background: linear-gradient(45deg, #123a08, #2d5016);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.1;
    margin: 0;
    letter-spacing: -0.5px;
}

.brand-subtitle {
    font-size: 0.7rem;
    color: #666;
    font-weight: 500;
    line-height: 1;
    margin: 0;
    letter-spacing: 0.5px;
}

/* FIXED: Custom Toggler untuk burger menu */
.navbar-toggler {
    padding: 0.25rem;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    background: transparent !important;
}

.navbar-toggler:focus {
    box-shadow: none !important;
}

.navbar-toggler-icon-custom {
    display: flex;
    flex-direction: column;
    width: 22px;
    height: 16px;
    justify-content: space-between;
    position: relative;
}

.navbar-toggler-icon-custom span {
    width: 100%;
    height: 2px;
    background: #123a08;
    border-radius: 2px;
    transition: all 0.3s ease;
    display: block;
}

/* Burger animation */
.navbar-toggler[aria-expanded="true"] .navbar-toggler-icon-custom span:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-icon-custom span:nth-child(2) {
    opacity: 0;
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-icon-custom span:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
}

/* Navigation Links */
.navbar-nav .nav-link {
    position: relative;
    font-weight: 600;
    color: #495057 !important;
    padding: 8px 16px !important;
    transition: all 0.3s ease;
    border-radius: 8px;
    margin: 0 4px;
    font-size: 0.95rem;
}

.navbar-nav .nav-link i {
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.navbar-nav .nav-link:hover {
    color: #123a08 !important;
    background: rgba(18, 58, 8, 0.05);
    transform: translateY(-1px);
}

.navbar-nav .nav-link:hover i {
    color: #f7c03f;
    transform: scale(1.1);
}

.navbar-nav .nav-link.active {
    color: #123a08 !important;
    background: linear-gradient(135deg, rgba(18, 58, 8, 0.1), rgba(247, 192, 63, 0.1));
    box-shadow: 0 2px 8px rgba(18, 58, 8, 0.1);
}

.navbar-nav .nav-link.active::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 24px;
    height: 2px;
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    border-radius: 1px;
}

/* CTA Button */
.btn-cta {
    font-weight: 600;
    border: 2px solid transparent;
    background: linear-gradient(45deg, #123a08, #2d5016);
    box-shadow: 0 3px 12px rgba(18, 58, 8, 0.3);
    transition: all 0.3s ease;
    font-size: 0.9rem;
    padding: 8px 20px !important;
}

.btn-cta:hover {
    background: linear-gradient(45deg, #2d5016, #123a08);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(18, 58, 8, 0.4);
    border-color: #f7c03f;
}

/* Spinner */
.spinner-container {
    text-align: center;
}

.spinner-grow {
    width: 2.5rem;
    height: 2.5rem;
    background: linear-gradient(45deg, #123a08, #2d5016);
}

.spinner-text {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Hover effects */
.navbar-brand:hover .brand-container {
    transform: translateY(-2px);
}

.navbar-brand:hover .logo-image {
    transform: scale(1.05);
    filter: drop-shadow(0 4px 15px rgba(18, 58, 8, 0.2));
}

.navbar-brand:hover .logo-fallback {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(247, 192, 63, 0.4);
}

.navbar-brand:hover .brand-title {
    color: #f7c03f;
    -webkit-text-fill-color: #f7c03f;
}

.navbar-brand:hover .brand-subtitle {
    color: #123a08;
}

/* RESPONSIVE DESIGN - FIXED */
@media (max-width: 1199.98px) {
    .navbar-collapse {
        background: white;
        margin-top: 15px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 1rem;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
    }
    
    .navbar-nav {
        margin-bottom: 0.5rem;
    }
    
    .navbar-nav .nav-link {
        padding: 0.75rem 1rem !important;
        margin: 0.2rem 0;
        border-radius: 8px;
    }
    
    .btn-cta {
        width: 100%;
        justify-content: center;
        margin-top: 0.5rem;
    }
    
    /* Make sure toggler is visible */
    .navbar-toggler {
        display: block !important;
    }
}

@media (max-width: 767.98px) {
    .brand-logo {
        width: 45px;
        height: 45px;
        margin-right: 10px;
    }
    
    .logo-fallback {
        width: 45px;
        height: 45px;
        font-size: 1.5rem;
    }
    
    .brand-title {
        font-size: 1.4rem !important;
    }
    
    .brand-subtitle {
        font-size: 0.65rem;
    }
    
    .topbar {
        display: none !important;
    }
    
    .main-navbar {
        padding: 10px 0 !important;
    }
    
    .navbar-nav .nav-link {
        font-size: 0.9rem;
        padding: 10px 12px !important;
    }
    
    /* Ensure toggler is visible on mobile */
    .navbar-toggler {
        display: inline-block !important;
        position: relative;
        z-index: 1001;
    }
    
    .navbar-toggler-icon-custom {
        width: 24px;
        height: 18px;
    }
}

@media (max-width: 575.98px) {
    .brand-logo {
        width: 40px;
        height: 40px;
        margin-right: 8px;
    }
    
    .logo-fallback {
        width: 40px;
        height: 40px;
        font-size: 1.3rem;
    }
    
    .brand-text {
        display: none;
    }
    
    .navbar-brand::after {
        content: 'ATM';
        font-weight: 700;
        font-size: 1.1rem;
        color: #123a08;
        margin-left: 0.5rem;
        letter-spacing: 1px;
    }
    
    /* Extra emphasis for mobile toggler */
    .navbar-toggler {
        padding: 8px !important;
        border: 1px solid rgba(18, 58, 8, 0.2) !important;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.9) !important;
    }
    
    .navbar-toggler:hover {
        background: rgba(18, 58, 8, 0.05) !important;
    }
}

/* Content sections spacing fix */
.hero-header,
.product-section,
.support-section,
.about-section,
.banner-section,
.stats-section,
.testimonial-section {
    margin-top: 0 !important;
    position: relative;
}

/* Calculate exact navbar height */
.hero-header {
    padding-top: 140px; /* Topbar (40px) + Navbar (60px) + buffer (40px) */
}

@media (max-width: 991.98px) {
    .hero-header {
        padding-top: 100px;
    }
}

@media (max-width: 767.98px) {
    .hero-header {
        padding-top: 80px;
    }
}

/* Active page detection */
body[data-page="beranda"] .nav-link[data-page="beranda"],
body[data-page="produk"] .nav-link[data-page="produk"],
body[data-page="tentang"] .nav-link[data-page="tentang"],
body[data-page="galeri"] .nav-link[data-page="galeri"],
body[data-page="kontak"] .nav-link[data-page="kontak"] {
    color: #123a08 !important;
    background: linear-gradient(135deg, rgba(18, 58, 8, 0.1), rgba(247, 192, 63, 0.1));
    box-shadow: 0 2px 8px rgba(18, 58, 8, 0.1);
}

/* Smooth transitions */
* {
    -webkit-tap-highlight-color: transparent;
}

/* DEBUGGING: Temporary visual aids (remove after testing) */
/*
.navbar-toggler {
    border: 2px solid red !important;
}

.navbar-toggler-icon-custom {
    border: 1px solid blue !important;
}
*/
</style>

<script>
// COMPLETE: Navbar JavaScript dengan logo dan responsive fixes
document.addEventListener('DOMContentLoaded', function() {
    console.log('Loading Complete Navbar...');
    
    // Logo Management
    const logoImage = document.querySelector('.logo-image');
    const logoFallback = document.querySelector('.logo-fallback');
    
    if (logoImage) {
        logoImage.addEventListener('error', function() {
            console.warn('Logo tidak ditemukan di: ' + this.src);
            this.style.display = 'none';
            
            if (logoFallback) {
                logoFallback.style.display = 'flex';
            }
        });
        
        logoImage.addEventListener('load', function() {
            console.log('Logo berhasil dimuat');
            this.style.opacity = '1';
            
            if (logoFallback) {
                logoFallback.style.display = 'none';
            }
        });
        
        if (logoImage.complete && logoImage.naturalWidth > 0) {
            console.log('Logo sudah ter-cache');
            logoImage.style.opacity = '1';
            if (logoFallback) {
                logoFallback.style.display = 'none';
            }
        }
    }
    
    // Spinner Management
    const spinner = document.getElementById('spinner');
    
    window.addEventListener('load', function() {
        setTimeout(() => {
            if (spinner) {
                spinner.classList.remove('show');
                setTimeout(() => {
                    spinner.style.display = 'none';
                }, 300);
            }
        }, 500);
    });
    
    // Navbar Scroll Effects
    const navbar = document.querySelector('.main-navbar');
    const topbar = document.querySelector('.topbar');
    
    if (navbar) {
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > 50) {
                navbar.classList.add('scrolled');
                if (topbar) {
                    topbar.style.transform = 'translateY(-100%)';
                    topbar.style.opacity = '0';
                }
            } else {
                navbar.classList.remove('scrolled');
                if (topbar) {
                    topbar.style.transform = 'translateY(0)';
                    topbar.style.opacity = '1';
                }
            }
        });
    }
    
    // Active Page Detection
    function setActivePage() {
        const currentPage = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link[data-page]');
        
        navLinks.forEach(link => link.classList.remove('active'));
        
        if (currentPage.includes('produk.php')) {
            document.querySelector('[data-page="produk"]')?.classList.add('active');
            document.body.setAttribute('data-page', 'produk');
        } else if (currentPage.includes('tentang_kami.php')) {
            document.querySelector('[data-page="tentang"]')?.classList.add('active');
            document.body.setAttribute('data-page', 'tentang');
        } else if (currentPage.includes('galeri.php')) {
            document.querySelector('[data-page="galeri"]')?.classList.add('active');
            document.body.setAttribute('data-page', 'galeri');
        } else if (currentPage.includes('contact.php')) {
            document.querySelector('[data-page="kontak"]')?.classList.add('active');
            document.body.setAttribute('data-page', 'kontak');
        } else {
            document.querySelector('[data-page="beranda"]')?.classList.add('active');
            document.body.setAttribute('data-page', 'beranda');
        }
    }
    
    setActivePage();
    
    // Mobile Menu Management - FIXED
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggler && navbarCollapse) {
        console.log('Navbar toggler found and initialized');
        
        // Ensure toggler is clickable
        navbarToggler.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Toggler clicked');
            
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            
            if (isExpanded) {
                navbarCollapse.classList.remove('show');
            } else {
                navbarCollapse.classList.add('show');
            }
        });
        
        // Close menu when clicking nav links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1200) {
                    navbarCollapse.classList.remove('show');
                    navbarToggler.setAttribute('aria-expanded', 'false');
                }
            });
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navbarToggler.contains(e.target) && !navbarCollapse.contains(e.target)) {
                navbarCollapse.classList.remove('show');
                navbarToggler.setAttribute('aria-expanded', 'false');
            }
        });
    } else {
        console.warn('Navbar toggler or collapse not found');
    }
    
    console.log('Navbar initialized successfully');
});

// Debug function
window.debugNavbar = function() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('.navbar-collapse');
    
    console.log('=== NAVBAR DEBUG ===');
    console.log('Toggler found:', !!toggler);
    console.log('Toggler display:', toggler ? window.getComputedStyle(toggler).display : 'N/A');
    console.log('Toggler visibility:', toggler ? window.getComputedStyle(toggler).visibility : 'N/A');
    console.log('Collapse found:', !!collapse);
    console.log('Window width:', window.innerWidth);
    
    if (toggler) {
        toggler.style.border = '2px solid red';
        setTimeout(() => toggler.style.border = '', 2000);
    }
};
</script>