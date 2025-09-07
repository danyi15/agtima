<?php include 'partials/head.php'; ?>
<?php include 'partials/navbar.php'; ?>

<style>
/* Gallery Page Styles - FIXED VERSION */

/* Reset dan base styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Hero section dengan spacing yang tepat */
.gallery-hero {
    background: linear-gradient(135deg, #123a08 0%, #1a5d0c 50%, #2d5016 100%);
    padding: 160px 0 80px; /* Top padding untuk kompensasi navbar */
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.gallery-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="gallery-pattern" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1.5" fill="%23f7c03f" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23gallery-pattern)"/></svg>');
    pointer-events: none;
}

.gallery-hero .container {
    position: relative;
    z-index: 2;
}

.gallery-hero h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    background: linear-gradient(45deg, #ffffff, #f7c03f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.gallery-hero .tagline {
    font-size: 1.4rem;
    font-style: italic;
    color: #f7c03f;
    margin-bottom: 25px;
    font-weight: 500;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
}

.gallery-hero .description {
    font-size: 1.2rem;
    line-height: 1.7;
    max-width: 900px;
    margin: 0 auto;
    color: rgba(255,255,255,0.95);
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

/* Filter section */
.filter-section {
    padding: 50px 0 30px;
    background: linear-gradient(to bottom, #f8f9fa, #ffffff);
    position: relative;
}

.filter-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(18, 58, 8, 0.2), transparent);
}

.filter-buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 40px;
}

.filter-btn {
    padding: 14px 28px;
    border: 2px solid #123a08;
    background: white;
    color: #123a08;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.4s ease;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(18, 58, 8, 0.1);
}

.filter-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(247, 192, 63, 0.3), transparent);
    transition: left 0.5s ease;
}

.filter-btn:hover::before {
    left: 100%;
}

.filter-btn:hover,
.filter-btn.active {
    background: linear-gradient(45deg, #123a08, #2d5016);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(18, 58, 8, 0.3);
    border-color: #f7c03f;
}

/* Gallery grid - FIXED */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    padding: 30px 0 80px;
    position: relative;
    min-height: 400px; /* Prevent layout shift */
}

.gallery-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    border: 1px solid rgba(18, 58, 8, 0.05);
    opacity: 1;
    transform: scale(1) translateY(0);
}

/* FIXED: Gallery card states untuk filter */
.gallery-card.hidden {
    pointer-events: none;
    opacity: 0 !important;
    transform: scale(0.8) translateY(20px) !important;
    position: absolute;
    z-index: -1;
}

.gallery-card.visible {
    pointer-events: auto;
    position: relative;
    z-index: 1;
}

.gallery-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 20px 50px rgba(18, 58, 8, 0.2);
    border-color: rgba(247, 192, 63, 0.3);
}

.gallery-card.hidden:hover {
    transform: scale(0.8) translateY(20px) !important; /* Override hover untuk hidden cards */
}

.gallery-card img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.gallery-card:hover img {
    transform: scale(1.15);
}

.gallery-card.hidden img {
    transform: scale(1) !important; /* Reset image transform untuk hidden cards */
}

.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, transparent 0%, rgba(18, 58, 8, 0.3) 50%, rgba(18, 58, 8, 0.9) 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
    display: flex;
    align-items: flex-end;
    padding: 25px;
    backdrop-filter: blur(2px);
}

.gallery-card:hover .card-overlay {
    opacity: 1;
}

.gallery-card.hidden .card-overlay {
    opacity: 0 !important;
}

.card-info {
    color: white;
    width: 100%;
}

.card-info h3 {
    font-size: 1.3rem;
    margin-bottom: 10px;
    font-weight: 700;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
}

.card-info .category {
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    padding: 6px 16px;
    border-radius: 25px;
    font-size: 0.9rem;
    display: inline-block;
    color: #123a08;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(247, 192, 63, 0.3);
}

/* FIXED: Loading state */
.gallery-loading {
    grid-column: 1 / -1; /* Span all columns */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 200px;
    color: #123a08;
    font-size: 1.2rem;
    font-weight: 600;
}

.gallery-loading::after {
    content: '';
    width: 40px;
    height: 40px;
    border: 4px solid #f7c03f;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s ease-in-out infinite;
    margin-left: 15px;
}

/* Enhanced Lightbox */
.lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.95);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(5px);
}

.lightbox.active {
    display: flex;
    animation: lightboxFadeIn 0.4s ease;
}

.lightbox-content {
    max-width: 95%;
    max-height: 95%;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox img {
    max-width: 100%;
    max-height: 100%;
    border-radius: 15px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.8);
    transition: opacity 0.3s ease;
}

.lightbox-close {
    position: absolute;
    top: -50px;
    right: 0;
    color: white;
    font-size: 2.5rem;
    cursor: pointer;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.lightbox-close:hover {
    background: rgba(247, 192, 63, 0.3);
    transform: scale(1.1);
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: white;
    font-size: 2.5rem;
    cursor: pointer;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.lightbox-nav:hover {
    background: rgba(247, 192, 63, 0.3);
    transform: translateY(-50%) scale(1.1);
}

.lightbox-prev {
    left: -100px;
}

.lightbox-next {
    right: -100px;
}

.lightbox-counter {
    position: absolute;
    bottom: -50px;
    left: 50%;
    transform: translateX(-50%);
    color: white;
    background: rgba(255,255,255,0.15);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    backdrop-filter: blur(10px);
}

/* Scroll indicator */
.scroll-indicator {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: rgba(247, 192, 63, 0.2);
    z-index: 1000;
}

.scroll-progress {
    height: 100%;
    background: linear-gradient(90deg, #f7c03f, #ffd700);
    width: 0%;
    transition: width 0.1s ease;
}

/* Animasi */
@keyframes lightboxFadeIn {
    from { 
        opacity: 0; 
        transform: scale(0.8);
    }
    to { 
        opacity: 1; 
        transform: scale(1);
    }
}

@keyframes slideInUp {
    from { 
        opacity: 0; 
        transform: scale(0.8) translateY(30px);
    }
    to { 
        opacity: 1; 
        transform: scale(1) translateY(0);
    }
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.gallery-card.animate {
    animation: slideInUp 0.6s ease forwards;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .gallery-hero {
        padding: 140px 0 60px;
    }
    
    .gallery-hero h1 {
        font-size: 2.5rem;
    }
    
    .gallery-hero .tagline {
        font-size: 1.2rem;
    }
    
    .gallery-hero .description {
        font-size: 1rem;
        padding: 0 20px;
    }
    
    .gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px 15px 60px;
        min-height: 300px;
    }
    
    .filter-buttons {
        padding: 0 15px;
        gap: 10px;
    }
    
    .filter-btn {
        padding: 12px 24px;
        font-size: 0.9rem;
    }
    
    .lightbox-nav {
        display: none;
    }
    
    .lightbox-close {
        top: 20px;
        right: 20px;
        font-size: 2rem;
        width: 40px;
        height: 40px;
    }
    
    .lightbox-counter {
        bottom: 20px;
        font-size: 0.8rem;
    }
    
    .gallery-card img {
        height: 220px;
    }
}

@media (max-width: 480px) {
    .gallery-grid {
        grid-template-columns: 1fr;
        gap: 15px;
        min-height: 250px;
    }
    
    .gallery-hero {
        padding: 120px 0 50px;
    }
    
    .gallery-hero h1 {
        font-size: 2rem;
    }
    
    .filter-section {
        padding: 30px 0 20px;
    }
    
    .filter-btn {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
}
</style>

<!-- Scroll Progress Indicator -->
<div class="scroll-indicator">
    <div class="scroll-progress" id="scrollProgress"></div>
</div>

<!-- Hero Section -->
<section class="gallery-hero">
    <div class="container">
        <h1>Galeri AGTIMA</h1>
        <p class="tagline">Dokumentasi Perjalanan, Produk, dan Kegiatan Kami</p>
        <p class="description">
            Melalui galeri ini, Anda bisa melihat perjalanan AGTIMA dari budidaya jamur hingga menjadi produk siap saji yang berkualitas. 
            Setiap foto menceritakan dedikasi kami dalam menghadirkan produk jamur tiram terbaik untuk Indonesia.
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <i class="fas fa-th-large me-2"></i>Semua
            </button>
            <button class="filter-btn" data-filter="budidaya">
                <i class="fas fa-seedling me-2"></i>Budidaya
            </button>
            <button class="filter-btn" data-filter="produk">
                <i class="fas fa-box me-2"></i>Produk
            </button>
            <button class="filter-btn" data-filter="tim">
                <i class="fas fa-users me-2"></i>Tim
            </button>
            <button class="filter-btn" data-filter="kegiatan">
                <i class="fas fa-calendar-alt me-2"></i>Kegiatan
            </button>
        </div>
        
        <!-- Gallery Grid - FIXED: Tanpa onclick hardcoded -->
        <div class="gallery-grid" id="galleryGrid">
            <!-- Budidaya Images -->
            <div class="gallery-card" data-category="budidaya">
                <img src="img/produk_segar.png" alt="Proses Budidaya Jamur Tiram" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Proses Budidaya Jamur Tiram</h3>
                        <span class="category">Budidaya</span>
                    </div>
                </div>
            </div>

            <div class="gallery-card" data-category="budidaya">
                <img src="img/produk_segar_1_.png" alt="Proses Budidaya Jamur Tiram" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Proses Budidaya Jamur Tiram</h3>
                        <span class="category">Budidaya</span>
                    </div>
                </div>
            </div>
            
            <!-- <div class="gallery-card" data-category="budidaya">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=280&fit=crop" alt="Greenhouse Jamur Modern" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Greenhouse Jamur Modern</h3>
                        <span class="category">Budidaya</span>
                    </div>
                </div>
            </div> -->
            
            <!-- <div class="gallery-card" data-category="budidaya">
                <img src="https://images.unsplash.com/photo-1459664018906-085c36f472af?w=400&h=280&fit=crop" alt="Panen Jamur Tiram Segar" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Panen Jamur Tiram Segar</h3>
                        <span class="category">Budidaya</span>
                    </div>
                </div>
            </div> -->
            
            <!-- Produk Images -->
            <div class="gallery-card" data-category="produk">
                <img src="img/produk_olahan_1_.png" alt="Jamur Crispy Premium" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Jamur Crispy Premium</h3>
                        <span class="category">Produk</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-card" data-category="produk">
                <img src="img/produk_olahan_2_.png" alt="Kemasan Produk AGTIMA" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Nugget Agtima</h3>
                        <span class="category">Produk</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-card" data-category="produk">
                <img src="img/produk_olahan_3_.png" alt="Varian Produk Jamur" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Sate Agtima</h3>
                        <span class="category">Produk</span>
                    </div>
                </div>
            </div>
            
            <!-- Tim Images -->
            <!-- <div class="gallery-card" data-category="tim">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=280&fit=crop" alt="Tim AGTIMA" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Tim AGTIMA</h3>
                        <span class="category">Tim</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-card" data-category="tim">
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=400&h=280&fit=crop" alt="Pelatihan Tim" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Pelatihan Tim</h3>
                        <span class="category">Tim</span>
                    </div>
                </div>
            </div> -->
            
            <!-- Kegiatan Images -->
            <div class="gallery-card" data-category="kegiatan">
                <img src="img/budidaya_1_.jpg" alt="Workshop Budidaya" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Meletakkan Baglog</h3>
                        <span class="category">Kegiatan</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-card" data-category="kegiatan">
                <img src="img/budidaya_2_.jpg" alt="Pameran Produk" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Meletakkan Baglog</h3>
                        <span class="category">Kegiatan</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-card" data-category="kegiatan">
                <img src="img/kegiatan_1_.png" alt="Sosialisasi Produk" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Penyemprotan Jamur</h3>
                        <span class="category">Kegiatan</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-card" data-category="budidaya">
                <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=280&fit=crop" alt="Kontrol Kualitas" loading="lazy">
                <div class="card-overlay">
                    <div class="card-info">
                        <h3>Kontrol Kualitas</h3>
                        <span class="category">Budidaya</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <div class="lightbox-content">
        <span class="lightbox-close" onclick="closeLightbox()" title="Tutup (ESC)">&times;</span>
        <span class="lightbox-nav lightbox-prev" onclick="changeImage(-1)" title="Gambar Sebelumnya (←)">&#8249;</span>
        <img id="lightboxImage" src="" alt="">
        <span class="lightbox-nav lightbox-next" onclick="changeImage(1)" title="Gambar Selanjutnya (→)">&#8250;</span>
        <div class="lightbox-counter" id="lightboxCounter">1 / 12</div>
    </div>
</div>

<script>
// FIXED Gallery JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('Loading AGTIMA Gallery - Fixed Version...');
    
    // Gallery data dengan high-res images
    const galleryImages = [
        {
            src: "https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=1200&h=900&fit=crop",
            alt: "Proses Budidaya Jamur Tiram",
            category: "budidaya",
            title: "Proses Budidaya Jamur Tiram"
        },
        {
            src: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1200&h=900&fit=crop",
            alt: "Greenhouse Jamur Modern",
            category: "budidaya",
            title: "Greenhouse Jamur Modern"
        },
        {
            src: "https://images.unsplash.com/photo-1459664018906-085c36f472af?w=1200&h=900&fit=crop",
            alt: "Panen Jamur Tiram Segar",
            category: "budidaya",
            title: "Panen Jamur Tiram Segar"
        },
        {
            src: "https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?w=1200&h=900&fit=crop",
            alt: "Jamur Crispy Premium",
            category: "produk",
            title: "Jamur Crispy Premium"
        },
        {
            src: "https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=1200&h=900&fit=crop",
            alt: "Kemasan Produk AGTIMA",
            category: "produk",
            title: "Kemasan Produk AGTIMA"
        },
        {
            src: "https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&h=900&fit=crop",
            alt: "Varian Produk Jamur",
            category: "produk",
            title: "Varian Produk Jamur"
        },
        {
            src: "https://images.unsplash.com/photo-1552664730-d307ca884978?w=1200&h=900&fit=crop",
            alt: "Tim AGTIMA",
            category: "tim",
            title: "Tim AGTIMA"
        },
        {
            src: "https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=1200&h=900&fit=crop",
            alt: "Pelatihan Tim",
            category: "tim",
            title: "Pelatihan Tim"
        },
        {
            src: "https://images.unsplash.com/photo-1511578314322-379afb476865?w=1200&h=900&fit=crop",
            alt: "Workshop Budidaya",
            category: "kegiatan",
            title: "Workshop Budidaya"
        },
        {
            src: "https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1200&h=900&fit=crop",
            alt: "Pameran Produk",
            category: "kegiatan",
            title: "Pameran Produk"
        },
        {
            src: "https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=1200&h=900&fit=crop",
            alt: "Sosialisasi Produk",
            category: "kegiatan",
            title: "Sosialisasi Produk"
        },
        {
            src: "https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1200&h=900&fit=crop",
            alt: "Kontrol Kualitas",
            category: "budidaya",
            title: "Kontrol Kualitas"
        }
    ];
    
    let currentImageIndex = 0;
    let filteredImages = [...galleryImages];
    let isLightboxOpen = false;
    
    // Scroll progress indicator
    function updateScrollProgress() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        document.getElementById('scrollProgress').style.width = scrollPercent + '%';
    }
    
    window.addEventListener('scroll', updateScrollProgress);
    
    // FIXED: Enhanced filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            // Show loading state
            const galleryGrid = document.getElementById('galleryGrid');
            const existingLoading = galleryGrid.querySelector('.gallery-loading');
            if (!existingLoading) {
                const loadingEl = document.createElement('div');
                loadingEl.className = 'gallery-loading';
                loadingEl.textContent = 'Memuat gambar...';
                galleryGrid.appendChild(loadingEl);
            }
            
            // Filter dengan delay untuk better UX
            setTimeout(() => {
                filterGallery(filter);
                updateCardClickHandlers(); // Update click handlers setelah filter
            }, 300);
        });
    });
    
    // FIXED: Filter gallery function
    function filterGallery(filter) {
        const galleryGrid = document.getElementById('galleryGrid');
        const cards = document.querySelectorAll('.gallery-card');
        
        // Update filtered images array
        if (filter === 'all') {
            filteredImages = [...galleryImages];
        } else {
            filteredImages = galleryImages.filter(img => img.category === filter);
        }
        
        // Remove loading state
        const loadingEl = galleryGrid.querySelector('.gallery-loading');
        if (loadingEl) {
            loadingEl.remove();
        }
        
        // Reset semua cards
        cards.forEach(card => {
            card.classList.remove('animate', 'hidden', 'visible');
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8) translateY(20px)';
        });
        
        // Show filtered cards dengan staggered animation
        let visibleIndex = 0;
        cards.forEach((card, index) => {
            const category = card.getAttribute('data-category');
            
            if (filter === 'all' || category === filter) {
                // Show card ini
                card.classList.add('visible');
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'scale(1) translateY(0)';
                    card.classList.add('animate');
                }, visibleIndex * 150);
                
                visibleIndex++;
            } else {
                // Hide card ini
                card.classList.add('hidden');
            }
        });
    }
    
    // FIXED: Function untuk update click handlers
    function updateCardClickHandlers() {
        const cards = document.querySelectorAll('.gallery-card');
        let visibleIndex = 0;
        
        cards.forEach((card, originalIndex) => {
            if (!card.classList.contains('hidden')) {
                // Update onclick handler dengan index yang benar
                card.onclick = function() {
                    openLightbox(visibleIndex);
                };
                visibleIndex++;
            } else {
                // Remove onclick untuk hidden cards
                card.onclick = null;
            }
        });
    }
    
    // FIXED: Lightbox functionality
    window.openLightbox = function(index) {
        // Pastikan index tidak melebihi filtered images
        currentImageIndex = Math.min(index, filteredImages.length - 1);
        
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        
        if (filteredImages[currentImageIndex]) {
            lightboxImage.src = filteredImages[currentImageIndex].src;
            lightboxImage.alt = filteredImages[currentImageIndex].alt;
            
            updateLightboxCounter();
            lightbox.classList.add('active');
            isLightboxOpen = true;
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
            
            // Preload adjacent images
            preloadAdjacentImages();
        }
    };
    
    window.closeLightbox = function(event) {
        if (event && event.target !== event.currentTarget && 
            !event.target.classList.contains('lightbox-close')) {
            return;
        }
        
        const lightbox = document.getElementById('lightbox');
        lightbox.classList.remove('active');
        isLightboxOpen = false;
        
        // Restore body scroll
        document.body.style.overflow = '';
    };
    
    window.changeImage = function(direction) {
        currentImageIndex += direction;
        
        if (currentImageIndex >= filteredImages.length) {
            currentImageIndex = 0;
        } else if (currentImageIndex < 0) {
            currentImageIndex = filteredImages.length - 1;
        }
        
        const lightboxImage = document.getElementById('lightboxImage');
        
        // Fade out
        lightboxImage.style.opacity = '0';
        
        setTimeout(() => {
            lightboxImage.src = filteredImages[currentImageIndex].src;
            lightboxImage.alt = filteredImages[currentImageIndex].alt;
            updateLightboxCounter();
            
            // Fade in
            lightboxImage.style.opacity = '1';
        }, 150);
        
        // Preload adjacent images
        preloadAdjacentImages();
    };
    
    function updateLightboxCounter() {
        const counter = document.getElementById('lightboxCounter');
        counter.textContent = `${currentImageIndex + 1} / ${filteredImages.length}`;
    }
    
    function preloadAdjacentImages() {
        const preloadIndexes = [
            (currentImageIndex + 1) % filteredImages.length,
            (currentImageIndex - 1 + filteredImages.length) % filteredImages.length
        ];
        
        preloadIndexes.forEach(index => {
            const img = new Image();
            img.src = filteredImages[index].src;
        });
    }
    
    // FIXED: Initialize gallery pada page load
    function initializeGallery() {
        const cards = document.querySelectorAll('.gallery-card');
        cards.forEach((card, index) => {
            card.classList.add('visible');
            card.style.opacity = '1';
            card.style.transform = 'scale(1) translateY(0)';
            
            // Set initial click handlers
            card.onclick = function() {
                openLightbox(index);
            };
            
            // Add load animation dengan delay
            setTimeout(() => {
                card.classList.add('animate');
            }, index * 100);
        });
        
        // Initialize filtered images dengan semua images
        filteredImages = [...galleryImages];
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (!isLightboxOpen) return;
        
        switch(e.key) {
            case 'Escape':
                closeLightbox();
                break;
            case 'ArrowLeft':
                changeImage(-1);
                break;
            case 'ArrowRight':
                changeImage(1);
                break;
        }
    });
    
    // Touch/swipe support untuk mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    document.addEventListener('touchstart', function(e) {
        if (!isLightboxOpen) return;
        touchStartX = e.changedTouches[0].screenX;
    });
    
    document.addEventListener('touchend', function(e) {
        if (!isLightboxOpen) return;
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                changeImage(1);
            } else {
                changeImage(-1);
            }
        }
    }
    
    // Initialize gallery
    initializeGallery();
    
    console.log('AGTIMA Gallery fully loaded and FIXED!');
});
</script>

<!-- Additional Features Section -->
<section class="gallery-features" style="background: #f8f9fa; padding: 80px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div style="padding: 30px 20px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-camera fa-3x text-warning mb-3"></i>
                    <h4 style="color: #123a08; margin-bottom: 15px;">Dokumentasi Berkualitas</h4>
                    <p style="color: #666;">Setiap momen penting dalam perjalanan AGTIMA didokumentasikan dengan kualitas tinggi untuk berbagi inspirasi.</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div style="padding: 30px 20px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-eye fa-3x text-warning mb-3"></i>
                    <h4 style="color: #123a08; margin-bottom: 15px;">Transparansi Proses</h4>
                    <p style="color: #666;">Kami terbuka menunjukkan seluruh proses budidaya hingga produksi untuk membangun kepercayaan konsumen.</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div style="padding: 30px 20px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-share-alt fa-3x text-warning mb-3"></i>
                    <h4 style="color: #123a08; margin-bottom: 15px;">Berbagi Inspirasi</h4>
                    <p style="color: #666;">Galeri ini tidak hanya dokumentasi, tetapi juga sumber inspirasi bagi yang ingin memulai usaha serupa.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="gallery-cta" style="background: linear-gradient(135deg, #123a08 0%, #2d5016 100%); padding: 80px 0; color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 20px; font-weight: 700;">Tertarik dengan Produk Kami?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 40px; opacity: 0.9;">Lihat lebih dekat kualitas dan proses pembuatan produk jamur tiram AGTIMA</p>
        <div class="cta-buttons" style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            <a href="produk.php" class="btn" style="background: #f7c03f; color: #123a08; padding: 15px 35px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 10px;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <i class="fas fa-shopping-cart"></i>
                Lihat Produk
            </a>
            <a href="kontak.php" class="btn" style="border: 2px solid #f7c03f; color: #f7c03f; padding: 15px 35px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 10px;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <i class="fas fa-phone"></i>
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<!-- Back to Top Button -->
<button id="backToTop" style="position: fixed; bottom: 30px; right: 30px; background: linear-gradient(45deg, #123a08, #f7c03f); color: white; border: none; border-radius: 50%; width: 60px; height: 60px; font-size: 1.5rem; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.3); transition: all 0.3s ease; z-index: 1000; display: none;">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
// Back to top functionality
document.addEventListener('DOMContentLoaded', function() {
    const backToTopBtn = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'flex';
            backToTopBtn.style.justifyContent = 'center';
            backToTopBtn.style.alignItems = 'center';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
</script>

<!-- Schema.org structured data untuk SEO -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ImageGallery",
    "name": "Galeri AGTIMA - Dokumentasi Budidaya dan Produk Jamur Tiram",
    "description": "Galeri lengkap dokumentasi proses budidaya jamur tiram, produk-produk AGTIMA, tim, dan berbagai kegiatan perusahaan",
    "url": "<?php echo $_SERVER['REQUEST_URI']; ?>",
    "publisher": {
        "@type": "Organization",
        "name": "AGTIMA",
        "logo": {
            "@type": "ImageObject",
            "url": "assets/img/logo-agtima.png"
        }
    },
    "image": [
        {
            "@type": "ImageObject",
            "url": "https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=1200&h=900&fit=crop",
            "caption": "Proses Budidaya Jamur Tiram AGTIMA"
        },
        {
            "@type": "ImageObject", 
            "url": "https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?w=1200&h=900&fit=crop",
            "caption": "Produk Jamur Crispy Premium AGTIMA"
        }
    ],
    "mainEntity": {
        "@type": "Organization",
        "name": "AGTIMA",
        "description": "Perusahaan budidaya dan pengolahan jamur tiram berkualitas tinggi"
    }
}
</script>

<!-- Responsive adjustments untuk mobile -->
<style>
@media (max-width: 768px) {
    .gallery-cta h2 {
        font-size: 2rem !important;
    }
    
    .gallery-cta .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .gallery-cta .btn {
        width: 200px;
        justify-content: center;
    }
    
    #backToTop {
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
}

/* Print styles */
@media print {
    .gallery-cta,
    .gallery-features,
    #backToTop,
    .lightbox,
    .scroll-indicator,
    .filter-section {
        display: none !important;
    }
    
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .gallery-card {
        break-inside: avoid;
        box-shadow: none;
        border: 1px solid #ddd;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .filter-section {
        background: linear-gradient(to bottom, #1a1a1a, #2a2a2a);
    }
    
    .gallery-card {
        background: #2a2a2a;
        border-color: rgba(247, 192, 63, 0.2);
    }
    
    .gallery-features {
        background: #1a1a1a !important;
    }
    
    .gallery-features .feature-item {
        background: #2a2a2a !important;
        color: white !important;
    }
}

/* Performance optimizations */
.gallery-card {
    will-change: transform, opacity;
}

.gallery-card img {
    will-change: transform;
}

/* Accessibility improvements */
.filter-btn:focus,
.lightbox-close:focus,
.lightbox-nav:focus {
    outline: 2px solid #f7c03f;
    outline-offset: 2px;
}

/* Animation optimizations */
@media (prefers-reduced-motion: reduce) {
    .gallery-card,
    .gallery-card img,
    .filter-btn,
    .lightbox {
        transition: none !important;
        animation: none !important;
    }
}
</style>

<?php include 'partials/footer.php'; ?>

<?php
// Analytics tracking (jika menggunakan Google Analytics)
if (isset($google_analytics_id) && !empty($google_analytics_id)) {
    echo "
    <!-- Google Analytics -->
    <script async src='https://www.googletagmanager.com/gtag/js?id={$google_analytics_id}'></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{$google_analytics_id}');
        
        // Track gallery interactions
        gtag('event', 'page_view', {
            page_title: 'Galeri AGTIMA',
            page_location: window.location.href
        });
    </script>
    ";
}
?>