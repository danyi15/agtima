<?php include 'partials/head.php'; ?>
<?php include 'partials/navbar.php'; ?>

<style>
/* Modern Brand Color Palette */
:root {
    --primary-gold: #f7c03f;
    --primary-green: #123a08;
    --light-gold: #ffd700;
    --light-green: #c8d4a3;
    --dark-green: #0d2b06;
    --accent-green: #2d5016;
    --text-light: #ffffff;
    --text-dark: #2c3e50;
    --bg-light: #f8f9fa;
}

/* Hero Section Styles */
.hero-header {
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 50%, var(--accent-green) 100%);
    position: relative;
    overflow: hidden;
    min-height: 90vh;
    display: flex;
    align-items: center;
}

.hero-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="mushroom-pattern" width="50" height="50" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="2" fill="%23f7c03f" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23mushroom-pattern)"/></svg>');
    pointer-events: none;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-subtitle {
    color: var(--primary-gold);
    font-weight: 600;
    font-size: 1.2rem;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-title {
    background: linear-gradient(45deg, var(--text-light), var(--light-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 800;
    font-size: 3.5rem;
    line-height: 1.2;
    margin-bottom: 2rem;
}

.hero-description {
    color: var(--light-green);
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 2.5rem;
}

.btn-hero {
    background: linear-gradient(45deg, var(--primary-gold), var(--light-gold));
    border: none;
    color: var(--primary-green);
    font-weight: 700;
    padding: 15px 35px;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.4s ease;
    box-shadow: 0 8px 25px rgba(247, 192, 63, 0.3);
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    display: inline-block;
}

.btn-hero:hover {
    background: linear-gradient(45deg, var(--light-gold), var(--primary-gold));
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(247, 192, 63, 0.4);
    color: var(--primary-green);
    text-decoration: none;
}

.hero-carousel {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.hero-carousel img {
    border-radius: 20px;
    transition: transform 0.5s ease;
}

.hero-carousel:hover img {
    transform: scale(1.05);
}

/* Search Modal */
.modal-content {
    background: rgba(18, 58, 8, 0.95);
    backdrop-filter: blur(20px);
    border: none;
}

.modal-header {
    border-bottom: 1px solid rgba(247, 192, 63, 0.2);
}

.modal-title {
    color: var(--primary-gold);
    font-weight: 600;
}

.form-control {
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(247, 192, 63, 0.3);
    color: white;
    border-radius: 50px;
}

.form-control:focus {
    background: rgba(255, 255, 255, 0.15);
    border-color: var(--primary-gold);
    color: white;
    box-shadow: 0 0 20px rgba(247, 192, 63, 0.3);
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.input-group-text {
    background: var(--primary-gold);
    border: none;
    color: var(--primary-green);
    border-radius: 0 50px 50px 0;
}

/* Support Section */
.support-section {
    background: var(--bg-light);
    padding: 80px 0;
}

.support-title {
    background: linear-gradient(45deg, var(--primary-green), var(--accent-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    margin-bottom: 3rem;
}

.logo-container {
    background: white;
    border-radius: 20px;
    padding: 20px;
    transition: all 0.4s ease;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-container:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.logo-container img {
    max-width: 80px;
    max-height: 80px;
    object-fit: contain;
    filter: grayscale(100%);
    transition: all 0.3s ease;
}

.logo-container:hover img {
    filter: grayscale(0%);
}

/* Banner Section */
.banner-section {
    background: linear-gradient(135deg, var(--primary-gold) 0%, #e6ac36 100%);
    position: relative;
    overflow: hidden;
}

.banner-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="banner-pattern" width="30" height="30" patternUnits="userSpaceOnUse"><path d="M15 5 L25 15 L15 25 L5 15 Z" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23banner-pattern)"/></svg>');
    pointer-events: none;
}

.banner-content {
    position: relative;
    z-index: 2;
}

.banner-title {
    color: white;
    font-weight: 800;
    font-size: 3rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.banner-subtitle {
    color: var(--primary-green);
    font-weight: 600;
    font-size: 2rem;
}

.banner-description {
    color: var(--primary-green);
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 2rem;
}

.btn-banner {
    background: var(--primary-green);
    border: 3px solid var(--primary-green);
    color: white;
    font-weight: 700;
    padding: 15px 40px;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.4s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    display: inline-block;
}

.btn-banner:hover {
    background: transparent;
    color: var(--primary-green);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(18, 58, 8, 0.3);
    text-decoration: none;
}

/* About Section */
.about-section {
    background: white;
    padding: 100px 0;
}

.about-title {
    color: var(--primary-green);
    font-weight: 700;
    font-size: 2.8rem;
    margin-bottom: 1.5rem;
}

.about-description {
    color: var(--text-dark);
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 2rem;
}

.feature-item {
    background: rgba(247, 192, 63, 0.1);
    border-left: 4px solid var(--primary-gold);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.feature-item:hover {
    background: rgba(247, 192, 63, 0.15);
    transform: translateX(10px);
}

.feature-icon {
    color: var(--primary-gold);
    font-size: 2rem;
    margin-right: 15px;
}

.feature-title {
    color: var(--primary-green);
    font-weight: 600;
    margin-bottom: 10px;
}

.feature-text {
    color: var(--text-dark);
    margin: 0;
}

/* Stats Section */
.stats-section {
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
    padding: 80px 0;
}

.stat-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(247, 192, 63, 0.2);
    border-radius: 20px;
    padding: 40px 20px;
    text-align: center;
    transition: all 0.4s ease;
}

.stat-card:hover {
    background: rgba(247, 192, 63, 0.1);
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.stat-icon {
    color: var(--primary-gold);
    font-size: 3rem;
    margin-bottom: 20px;
}

.stat-number {
    color: white;
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.stat-label {
    color: var(--light-green);
    font-size: 1.1rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Testimonial Section */
.testimonial-section {
    background: var(--bg-light);
    padding: 100px 0;
}

.testimonial-header h4 {
    color: var(--primary-gold);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.testimonial-header h1 {
    color: var(--primary-green);
    font-weight: 700;
}

.testimonial-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.testimonial-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, var(--primary-gold), var(--light-gold));
}

.testimonial-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

.testimonial-text {
    color: var(--text-dark);
    font-size: 1.1rem;
    line-height: 1.8;
    font-style: italic;
    margin-bottom: 30px;
}

.testimonial-author {
    display: flex;
    align-items: center;
}

.author-image {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--primary-gold);
    margin-right: 20px;
}

.author-name {
    color: var(--primary-green);
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 5px;
}

.author-role {
    color: var(--primary-gold);
    font-weight: 500;
    margin-bottom: 10px;
}

.rating {
    color: var(--primary-gold);
    font-size: 1.1rem;
}

/* WhatsApp Float Button */
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 40px;
    right: 40px;
    background: #25d366;
    color: white;
    border-radius: 50%;
    text-align: center;
    font-size: 30px;
    line-height: 60px;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    z-index: 1000;
    transition: all 0.3s ease;
    text-decoration: none;
}

.whatsapp-float:hover {
    background: #20ba5a;
    transform: scale(1.1);
    color: white;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .banner-title {
        font-size: 2rem;
    }
    
    .banner-subtitle {
        font-size: 1.5rem;
    }
    
    .about-title {
        font-size: 2rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .feature-item {
        margin-bottom: 15px;
    }
    
    .whatsapp-float {
        width: 50px;
        height: 50px;
        line-height: 50px;
        font-size: 24px;
        bottom: 20px;
        right: 20px;
    }
}

/* Animation Classes */
.fade-up {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s ease;
}

.fade-up.animate {
    opacity: 1;
    transform: translateY(0);
}

.fade-in {
    opacity: 0;
    transition: opacity 0.8s ease;
}

.fade-in.animate {
    opacity: 1;
}
</style>

<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content rounded-0">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="searchModalLabel">
                    <i class="fas fa-search me-2"></i>Cari Produk Jamur Tiram
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex align-items-center">
                <div class="input-group w-75 mx-auto">
                    <input type="search" class="form-control p-4" placeholder="Cari jamur segar, jamur krispy, dll..." aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="input-group-text p-4">
                        <i class="fa fa-search"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Search End -->

<!-- Hero Start -->
<section class="hero-header">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7 hero-content fade-up">
                <h4 class="hero-subtitle">Dari Mahasiswa untuk Negeri</h4>
                <h1 class="hero-title">Jamur Tiram Lokal, Sehat & Berkelanjutan</h1>
                <p class="hero-description">
                    Kami menghadirkan jamur tiram berkualitas premium hasil budidaya lokal Tanjungpinang. 
                    Diproduksi dengan metode organik ramah lingkungan, menjamin kesegaran dan cita rasa terbaik 
                    untuk keluarga Indonesia.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#produk" class="btn btn-hero">
                        <i class="fas fa-shopping-cart me-2"></i>Pesan Sekarang
                    </a>
                    <a href="#about" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-play me-2"></i>Pelajari Lebih
                    </a>
                </div>
            </div>
            <div class="col-lg-5 fade-up">
                <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="img/produk_segar.png" class="img-fluid w-100" alt="Jamur Tiram Segar" style="height: 500px; object-fit: cover;">
                        </div>
                        <div class="carousel-item">
                            <img src="img/produk_segar_1_.png" class="img-fluid w-100" alt="Budidaya Jamur" style="height: 500px; object-fit: cover;">
                        </div>
                        <div class="carousel-item">
                            <img src="img/produk_segar_2_.png" class="img-fluid w-100" alt="Budidaya Jamur" style="height: 500px; object-fit: cover;">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero End -->

<!-- Support Section Start -->
<section class="support-section fade-up">
    <div class="container">
        <h1 class="support-title text-center mb-5">Didukung Oleh</h1>
        <div class="row justify-content-center g-4">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="logo-container">
                    <img src="img/Logo Kemdiktisaintek RI Warna.png" alt="Kemendikbud Ristek" class="img-fluid">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="logo-container">
                    <img src="img/Logo Diktisaintek Berdampak_Vertikal Logo.png" alt="Dikti Saintek" class="img-fluid">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="logo-container">
                    <img src="img/Logo Belmawa Bersinergi - Warna.png" alt="Belmawa" class="img-fluid">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="logo-container">
                    <img src="img/Logo P2MW.png" alt="P2MW" class="img-fluid">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="logo-container">
                    <img src="img/Logo_umrah.png" alt="UMRAH" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Support Section End -->

<!-- Products Section -->
<section id="produk" class="fade-up">
    <?php
    // Check if the produk component exists before including
    if (file_exists('component/produk.php')) {
        include 'component/produk.php';
    } else {
        echo '<div class="container py-5 text-center">
                <h2>Produk Kami</h2>
                <p>Halaman produk sedang dalam pengembangan.</p>
              </div>';
    }
    ?>
</section>

<!-- About Section Start -->
<section id="about" class="about-section fade-up">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h1 class="about-title">Mengapa Memilih Agro Tiram Madani?</h1>
                <p class="about-description">
                    Sebagai pelopor budidaya jamur tiram berkualitas di Tanjungpinang, kami berkomitmen 
                    menghadirkan produk segar dan bergizi tinggi dengan standar keamanan pangan terbaik.
                </p>
                
                <div class="feature-item">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-leaf feature-icon"></i>
                        <div>
                            <h5 class="feature-title">100% Organik & Natural</h5>
                            <p class="feature-text">Dibudidayakan tanpa pestisida dan bahan kimia berbahaya</p>
                        </div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-award feature-icon"></i>
                        <div>
                            <h5 class="feature-title">Kualitas Premium</h5>
                            <p class="feature-text">Jamur dipetik pada waktu optimal untuk rasa dan nutrisi terbaik</p>
                        </div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-shipping-fast feature-icon"></i>
                        <div>
                            <h5 class="feature-title">Pengiriman Cepat</h5>
                            <p class="feature-text">Sistem cold chain untuk menjaga kesegaran hingga sampai tujuan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="img/produk_segar.png" class="img-fluid rounded" alt="Jamur Segar">
                    </div>
                    <div class="col-6">
                        <img src="img/produk_segar_1_.png" class="img-fluid rounded" alt="Budidaya Jamur">
                    </div>
                    <div class="col-12">
                        <img src="img/produk_segar_2_.png" class="img-fluid rounded" alt="Proses Budidaya">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Section End -->

<!-- Banner Section Start -->
<section class="banner-section py-5 fade-up">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6 banner-content">
                <h1 class="banner-title">Fresh Oyster Mushrooms</h1>
                <p class="banner-subtitle mb-4">from Agro Tiram Madani</p>
                <p class="banner-description">
                    Jamur tiram segar hasil budidaya lokal Tanjungpinang. Diproduksi secara alami, higienis, 
                    dan ramah lingkungan untuk memastikan cita rasa dan kualitas terbaik bagi Anda.
                </p>
                <a href="https://wa.me/6281234567890" class="btn btn-banner" target="_blank">
                    <i class="fab fa-whatsapp me-2"></i>Pesan Sekarang
                </a>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="img/produk_segar.png" class="img-fluid rounded" alt="Jamur Tiram Premium">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Banner Section End -->

<!-- Stats Section Start -->
<section class="stats-section fade-up">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number" data-count="500">0</div>
                    <div class="stat-label">Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number" data-count="98">0</div>
                    <div class="stat-label">Rating Kepuasan</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="stat-number" data-count="1000">0</div>
                    <div class="stat-label">Kg Jamur Diproduksi</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-number" data-count="5">0</div>
                    <div class="stat-label">Varian Produk</div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Stats Section End -->

<!-- Testimonial Section Start -->
<section class="testimonial-section fade-up">
    <div class="container">
        <div class="testimonial-header text-center mb-5">
            <h4>Testimoni Pelanggan</h4>
            <h1>Apa Kata Mereka Tentang Kami</h1>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="testimonial-card">
                    <p class="testimonial-text">
                        "Jamur tiram dari Agro Tiram Madani selalu segar, rasanya lezat, dan kualitasnya konsisten. 
                        Cocok untuk masakan rumahan maupun usaha kuliner. Pelayanannya cepat dan ramah!"
                    </p>
                    <div class="testimonial-author">
                        <img src="img/testimonial-1.jpg" alt="Danyi Aprizal" class="author-image">
                        <div>
                            <h5 class="author-name">Danyi Aprizal</h5>
                            <p class="author-role">Founder Agro Tiram Madani</p>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="testimonial-card">
                    <p class="testimonial-text">
                        "Sebagai Pembimbing, saya sangat memperhatikan kualitas bahan baku. Jamur dari Agro Tiram Madani 
                        selalu memenuhi ekspektasi dengan tekstur yang sempurna dan rasa yang autentik."
                    </p>
                    <div class="testimonial-author">
                        <img src="img/nolan.jpg" alt="Chef Maria" class="author-image">
                        <div>
                            <h5 class="author-name">Nolan Efrannda</h5>
                            <p class="author-role">Dosen Pembimbing</p>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Testimonial Section End -->

<!-- WhatsApp Float Button -->
<a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20produk%20jamur%20tiram%20Agro%20Tiram%20Madani" target="_blank" class="whatsapp-float">
    <i class="fab fa-whatsapp"></i>
</a>

<?php
// Check if footer exists before including
if (file_exists('partials/footer.php')) {
    include 'partials/footer.php';
}
?>

<?php
// Check if scripts exists before including
if (file_exists('partials/scripts.php')) {
    include 'partials/scripts.php';
}
?>

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, observerOptions);

    // Observe all fade-up elements
    document.querySelectorAll('.fade-up').forEach(el => {
        observer.observe(el);
    });

    // Counter animation for stats
    const animateCounters = () => {
        const counters = document.querySelectorAll('[data-count]');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const increment = target / 100;
            let current = 0;
            
            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            updateCounter();
        });
    };

    // Stats section observer
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        statsObserver.observe(statsSection);
    }

    // Hero carousel auto-play
    const heroCarousel = document.querySelector('#heroCarousel');
    if (heroCarousel) {
        const carousel = new bootstrap.Carousel(heroCarousel, {
            interval: 5000,
            wrap: true
        });
    }

    // Search functionality
    const searchInput = document.querySelector('#searchModal input[type="search"]');
    const searchIcon = document.querySelector('#search-icon-1');
    
    if (searchInput && searchIcon) {
        searchIcon.addEventListener('click', function() {
            const searchTerm = searchInput.value.trim();
            if (searchTerm) {
                // Check if produk.php exists, otherwise show alert
                if (typeof window.location !== 'undefined') {
                    window.location.href = `produk.php?search=${encodeURIComponent(searchTerm)}`;
                } else {
                    alert('Fitur pencarian akan segera tersedia');
                }
            }
        });

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchIcon.click();
            }
        });
    }

    // Error handling for images
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2VlZSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5OTkiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JbWFnZSBOb3QgRm91bmQ8L3RleHQ+PC9zdmc+';
            this.alt = 'Image not found';
        });
    });

    // Logo hover effects with error handling
    document.querySelectorAll('.logo-container').forEach(logo => {
        logo.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.05)';
        });
        
        logo.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Feature items animation delay
    document.querySelectorAll('.feature-item').forEach((item, index) => {
        item.style.transitionDelay = `${index * 0.1}s`;
    });

    // Initialize tooltips if Bootstrap is available
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Console log for debugging
    console.log('Agro Tiram Madani website loaded successfully');
    
    // Check for required files
    const requiredFiles = ['partials/head.php', 'partials/navbar.php', 'partials/footer.php'];
    console.log('Please ensure these files exist:', requiredFiles);
});

// Utility functions
const utils = {
    // Smooth reveal animation
    revealOnScroll: function(selector, options = {}) {
        const elements = document.querySelectorAll(selector);
        const defaultOptions = {
            threshold: 0.15,
            rootMargin: '0px',
            ...options
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, defaultOptions);

        elements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.8s ease';
            observer.observe(el);
        });
    },

    // Debounce function for performance
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
};

// Export utils for potential use in other scripts
window.AgroTiramUtils = utils;
</script>

</body>
</html>