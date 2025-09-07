<?php
// Data produk - lebih mudah untuk maintenance
$products = [
    [
        'id' => 1,
        'name' => 'Jamur Tiram Segar',
        'category' => 'jamur-mentah',
        'image' => 'img/produk_segar.png',
        'price' => 32000,
        'unit' => 'kg',
        'description' => 'Jamur tiram berkualitas, segar, siap untuk diolah menjadi hidangan lezat.',
        'badge' => 'Fresh',
        'badge_class' => 'bg-success',
        'stock' => true,
        'whatsapp_message' => 'Halo, saya ingin memesan Jamur Tiram Segar'
    ],
    [
        'id' => 2,
        'name' => 'Jamur Tiram Krispy',
        'category' => 'olahan-jamur',
        'image' => 'img/produk_olahan_1_.png',
        'price' => 10000,
        'unit' => '250g',
        'description' => 'Jamur krispy renyah dengan cita rasa gurih, cocok untuk camilan atau lauk.',
        'badge' => 'Best Seller',
        'badge_class' => 'bg-warning',
        'stock' => true,
        'whatsapp_message' => 'Halo, saya ingin memesan Jamur Tiram Krispy'
    ],
    [
        'id' => 3,
        'name' => 'Nugget Jamur Tiram',
        'category' => 'olahan-jamur',
        'image' => 'img/produk_olahan_2_.png',
        'price' => 45000,
        'unit' => '500g',
        'description' => 'Nugget Jamur Tiram ',
        'badge' => 'Premium',
        'badge_class' => 'bg-info',
        'stock' => true,
        'whatsapp_message' => 'Halo, saya ingin memesan Nugget Jamur Tiram'
    ],
    [
        'id' => 4,
        'name' => 'Sate Jamur Tiram',
        'category' => 'olahan-jamur',
        'image' => 'img/produk_olahan_3_.png',
        'price' => 85000,
        'unit' => '3kg',
        'description' => 'Paket hemat jamur tiram organik segar untuk kebutuhan keluarga atau usaha kuliner. Lebih ekonomis dan berkualitas.',
        'badge' => 'Family Pack',
        'badge_class' => 'bg-primary',
        'stock' => true,
        'whatsapp_message' => 'Halo, saya ingin memesan Paket Sate Jamur'
    ]
];

// Function untuk format harga
function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

// Function untuk generate WhatsApp link
function generateWhatsAppLink($product) {
    $phoneNumber = '6282179003688';
    $message = urlencode($product['whatsapp_message'] . ' - ' . $product['name'] . ' (' . formatPrice($product['price']) . '/' . $product['unit'] . ')');
    return "https://wa.me/{$phoneNumber}?text={$message}";
}

// Function untuk generate fallback image
function generateFallbackImage($productName) {
    $encodedName = urlencode($productName);
    return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='250'%3E%3Crect width='300' height='250' fill='%23f8f9fa'/%3E%3Crect x='10' y='10' width='280' height='230' fill='none' stroke='%23dee2e6' stroke-width='2' stroke-dasharray='5,5'/%3E%3Ctext x='150' y='115' text-anchor='middle' font-family='Arial' font-size='14' fill='%23495057'%3E{$encodedName}%3C/text%3E%3Ctext x='150' y='140' text-anchor='middle' font-family='Arial' font-size='12' fill='%236c757d'%3EGambar Segera Hadir%3C/text%3E%3C/svg%3E";
}

// Function untuk generate simple modal HTML
function generateSimpleModal() {
    return '
    <!-- Simple Product Detail Modal -->
    <div id="simpleProductModal" class="simple-modal" style="display: none;">
        <div class="simple-modal-overlay" onclick="closeSimpleModal()"></div>
        <div class="simple-modal-content">
            <div class="simple-modal-header">
                <h5 id="modalProductName"></h5>
                <button type="button" class="simple-modal-close" onclick="closeSimpleModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="simple-modal-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="position-relative">
                            <img id="modalProductImage" src="" alt="" class="img-fluid rounded shadow-sm w-100" style="height: 300px; object-fit: cover;">
                            <span id="modalProductBadge" class="badge position-absolute top-0 start-0 m-2"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="product-details h-100 d-flex flex-column">
                            <div class="mb-3">
                                <h4 id="modalProductPrice" class="text-primary mb-2"></h4>
                                <small id="modalProductUnit" class="text-muted"></small>
                            </div>
                            
                            <p id="modalProductDescription" class="text-muted mb-4 flex-grow-1"></p>
                            
                            <div class="feature-list mb-4 p-3 bg-light rounded">
                                <h6 class="mb-3 text-dark">Keunggulan Produk:</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <small>Kualitas Premium</small>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-leaf text-success me-2"></i>
                                    <small>100% Organik</small>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-shipping-fast text-success me-2"></i>
                                    <small>Pengiriman Cepat</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-certificate text-success me-2"></i>
                                    <small>Bersertifikat Halal</small>
                                </div>
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-grid gap-2">
                                    <a id="modalWhatsAppBtn" href="#" class="btn btn-success btn-lg" target="_blank" onclick="closeSimpleModal()">
                                        <i class="fab fa-whatsapp me-2"></i>Pesan via WhatsApp
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary" onclick="closeSimpleModal()">
                                        <i class="fas fa-times me-2"></i>Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>';
}

// Function untuk generate product card
function generateProductCard($product) {
    $formattedPrice = formatPrice($product['price']);
    $whatsappLink = generateWhatsAppLink($product);
    $stockStatus = $product['stock'] ? 'Tersedia' : 'Habis';
    $stockClass = $product['stock'] ? 'text-success' : 'text-danger';
    $buttonDisabled = !$product['stock'] ? 'disabled' : '';
    $fallbackImage = generateFallbackImage($product['name']);
    
    // Encode product data for JavaScript (escape quotes properly)
    $productJson = htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8');
    
    return "
    <div class='col-md-6 col-lg-4 col-xl-3 mb-4'>
        <div class='product-card h-100 shadow-sm' data-category='{$product['category']}' data-price='{$product['price']}' data-name='" . strtolower($product['name']) . "' data-aos='fade-up' data-aos-delay='100'>
            <div class='product-image-container position-relative overflow-hidden'>
                <img src='{$product['image']}' 
                     class='product-image img-fluid w-100' 
                     alt='{$product['name']}'
                     loading='lazy'
                     onerror=\"this.src='{$fallbackImage}'\">
                <div class='product-badge text-white px-3 py-1 rounded-pill position-absolute {$product['badge_class']}'>
                    {$product['badge']}
                </div>
                <div class='product-overlay position-absolute w-100 h-100 d-flex align-items-center justify-content-center'>
                    <div class='overlay-content text-center text-white'>
                        <i class='fas fa-eye fa-2x mb-2'></i>
                        <p class='mb-0'>Lihat Detail</p>
                    </div>
                </div>
            </div>
            <div class='product-content p-4 bg-white d-flex flex-column'>
                <h4 class='product-title text-center mb-3'>{$product['name']}</h4>
                <p class='product-description text-muted text-center mb-3 flex-grow-1'>
                    {$product['description']}
                </p>
                <div class='product-stock text-center mb-3'>
                    <small class='fw-bold {$stockClass}'>
                        <i class='fas fa-circle me-1' style='font-size: 8px;'></i>{$stockStatus}
                    </small>
                </div>
                <div class='product-footer d-flex justify-content-between align-items-center flex-wrap gap-3'>
                    <div class='price-section'>
                        <span class='product-price text-primary fs-5 fw-bold d-block'>
                            {$formattedPrice}
                        </span>
                        <small class='text-muted'>per {$product['unit']}</small>
                    </div>
                    <div class='action-buttons d-flex gap-2'>
                        <button class='btn btn-outline-primary btn-sm rounded-pill' 
                                onclick='showProductDetail({$productJson})'
                                title='Lihat Detail'>
                            <i class='fas fa-info'></i>
                        </button>
                        <a href='{$whatsappLink}' 
                           class='btn btn-primary btn-buy rounded-pill px-3 {$buttonDisabled}' 
                           target='_blank'
                           {$buttonDisabled}>
                            <i class='fab fa-whatsapp me-1'></i>Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>";
}
?>

<style>
/* Modern CSS Styles dengan tema Agro Tiram Madani - FIXED VERSION */
.product-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 80px 0;
    position: relative;
}

.product-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="product-pattern" width="50" height="50" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23f7c03f" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23product-pattern)"/></svg>');
    pointer-events: none;
}

.main-title {
    background: linear-gradient(45deg, #123a08, #2d5016);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    margin-bottom: 1rem;
    position: relative;
}

.main-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    border-radius: 2px;
}

.nav-pills {
    background: rgba(255, 255, 255, 0.8);
    border-radius: 50px;
    padding: 10px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.nav-pills .nav-link {
    background: transparent;
    border: 2px solid transparent;
    color: #6c757d;
    font-weight: 600;
    transition: all 0.3s ease;
    border-radius: 50px;
    margin: 0 5px;
}

.nav-pills .nav-link:hover {
    background: rgba(247, 192, 63, 0.1);
    border-color: #f7c03f;
    color: #123a08;
    transform: translateY(-2px);
}

.nav-pills .nav-link.active {
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    border-color: #f7c03f;
    color: #123a08;
    box-shadow: 0 5px 15px rgba(247, 192, 63, 0.4);
}

.product-card {
    border: none;
    border-radius: 20px;
    transition: all 0.4s ease;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    overflow: hidden;
    position: relative;
}

.product-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

.product-image-container {
    height: 250px;
    border-radius: 15px 15px 0 0;
    position: relative;
    overflow: hidden;
}

.product-image {
    height: 100%;
    width: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    display: block;
    position: relative;
    z-index: 1;
}

/* FIXED: Overlay positioning and behavior */
.product-overlay {
    background: rgba(18, 58, 8, 0.8);
    opacity: 0;
    transition: opacity 0.3s ease;
    top: 0;
    left: 0;
    z-index: 2;
    pointer-events: none;
    backdrop-filter: blur(2px);
}

.product-card:hover .product-overlay {
    opacity: 1;
    pointer-events: auto;
}

.product-card:hover .product-image {
    transform: scale(1.1);
}

.product-badge {
    top: 15px;
    left: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 3;
    backdrop-filter: blur(5px);
}

.product-title {
    color: #123a08;
    font-weight: 700;
    font-size: 1.1rem;
}

.product-description {
    font-size: 0.9rem;
    line-height: 1.6;
    height: 60px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

.product-price {
    color: #f7c03f;
    font-weight: 800;
}

.btn-buy {
    background: linear-gradient(45deg, #123a08, #2d5016);
    border: none;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(18, 58, 8, 0.3);
}

.btn-buy:hover {
    background: linear-gradient(45deg, #2d5016, #123a08);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(18, 58, 8, 0.4);
    color: white;
}

.btn-buy:disabled {
    background: #6c757d;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.product-stock small {
    font-size: 0.8rem;
}

.tab-content {
    margin-top: 3rem;
    position: relative;
    z-index: 2;
}

/* Animation untuk tab pane */
.tab-pane {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease;
}

.tab-pane.active {
    opacity: 1;
    transform: translateY(0);
}

.tab-pane.show {
    display: block !important;
}

.fade-in {
    animation: fadeInUp 0.6s ease-in-out;
}

@keyframes fadeInUp {
    from { 
        opacity: 0; 
        transform: translateY(30px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

.feature-list {
    background: rgba(247, 192, 63, 0.1);
    border-radius: 10px;
    padding: 15px;
}

.action-buttons {
    min-width: 120px;
}

/* Simple Modal Styles */
.simple-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.simple-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(2px);
}

.simple-modal-content {
    position: relative;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    max-width: 900px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    z-index: 1;
}

.simple-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background: linear-gradient(45deg, #123a08, #2d5016);
    color: white;
    border-radius: 20px 20px 0 0;
}

.simple-modal-header h5 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.simple-modal-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background-color 0.2s;
}

.simple-modal-close:hover {
    background: rgba(255, 255, 255, 0.1);
}

.simple-modal-body {
    padding: 1.5rem;
}

.simple-modal.show {
    animation: modalFadeIn 0.3s ease-out;
}

.simple-modal.hide {
    animation: modalFadeOut 0.3s ease-out;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes modalFadeOut {
    from {
        opacity: 1;
        transform: scale(1);
    }
    to {
        opacity: 0;
        transform: scale(0.9);
    }
}

/* Enhanced loading state */
.product-image[src*="data:image/svg+xml"] {
    background: #f8f9fa;
    border: 2px dashed #dee2e6;
}

/* Improved responsive design */
@media (max-width: 768px) {
    .product-footer {
        flex-direction: column;
        text-align: center;
        gap: 15px !important;
    }
    
    .price-section {
        text-align: center;
    }
    
    .action-buttons {
        justify-content: center;
        width: 100%;
    }
    
    .nav-pills {
        flex-direction: column;
        gap: 10px;
        padding: 15px;
    }
    
    .nav-pills .nav-link {
        width: 100%;
        text-align: center;
        margin: 5px 0;
    }
    
    .main-title {
        font-size: 2rem;
    }
    
    .product-image-container {
        height: 220px;
    }
    
    .simple-modal {
        padding: 10px;
    }
    
    .simple-modal-content {
        max-height: 95vh;
        border-radius: 15px;
    }
    
    .simple-modal-header {
        padding: 1rem;
        border-radius: 15px 15px 0 0;
    }
    
    .simple-modal-body {
        padding: 1rem;
    }
    
    .simple-modal-body .row {
        flex-direction: column;
    }
    
    .simple-modal-body .col-md-6 {
        width: 100%;
        margin-bottom: 1rem;
    }
}

@media (max-width: 576px) {
    .product-section {
        padding: 60px 0;
    }
    
    .product-image-container {
        height: 200px;
    }
    
    .product-card {
        margin-bottom: 20px;
    }
}

/* Loading animation */
.loading-placeholder {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Image loading transition */
.product-image {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-image.loaded {
    opacity: 1;
}

/* Enhanced accessibility */
.product-card:focus-within {
    outline: 2px solid #f7c03f;
    outline-offset: 2px;
}

/* Improved button states */
.btn:focus {
    box-shadow: 0 0 0 0.2rem rgba(247, 192, 63, 0.25);
}
</style>

<div class="product-section">
    <div class="container">
        <!-- Header Section -->
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="main-title display-4">Produk Agro Tiram Madani</h1>
            <p class="lead text-muted mb-4">Produk berkualitas tinggi dari hasil budidaya jamur terbaik</p>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="text-muted">
                        Kami menyediakan berbagai produk jamur tiram segar dan olahan berkualitas premium. 
                        Setiap produk diproduksi dengan standar kebersihan tinggi dan teknologi modern.
                    </p>
                </div>
            </div>
        </div>

        <!-- Navigation Pills -->
        <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-8">
                <ul class="nav nav-pills justify-content-center flex-wrap" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-4 py-2" 
                                id="all-tab" 
                                data-bs-toggle="pill" 
                                data-bs-target="#all-products" 
                                type="button" 
                                role="tab"
                                aria-controls="all-products"
                                aria-selected="true">
                            <i class="fas fa-th-large me-2"></i>Semua Produk
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-4 py-2" 
                                id="fresh-tab" 
                                data-bs-toggle="pill" 
                                data-bs-target="#fresh-mushroom" 
                                type="button" 
                                role="tab"
                                aria-controls="fresh-mushroom"
                                aria-selected="false">
                            <i class="fas fa-leaf me-2"></i>Jamur Segar
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-4 py-2" 
                                id="processed-tab" 
                                data-bs-toggle="pill" 
                                data-bs-target="#processed-mushroom" 
                                type="button" 
                                role="tab"
                                aria-controls="processed-mushroom"
                                aria-selected="false">
                            <i class="fas fa-cookie-bite me-2"></i>Olahan Jamur
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="productTabContent">
            <!-- All Products Tab -->
            <div class="tab-pane fade show active" id="all-products" role="tabpanel" aria-labelledby="all-tab">
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <?= generateProductCard($product) ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Fresh Mushroom Tab -->
            <div class="tab-pane fade" id="fresh-mushroom" role="tabpanel" aria-labelledby="fresh-tab">
                <div class="row g-4">
                    <?php 
                    $freshMushrooms = array_filter($products, function($product) {
                        return $product['category'] === 'jamur-mentah';
                    });
                    if (empty($freshMushrooms)): ?>
                        <div class="col-12 text-center">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Produk jamur segar sedang dalam persiapan. Silakan cek kembali nanti.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($freshMushrooms as $product): ?>
                            <?= generateProductCard($product) ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Processed Mushroom Tab -->
            <div class="tab-pane fade" id="processed-mushroom" role="tabpanel" aria-labelledby="processed-tab">
                <div class="row g-4">
                    <?php 
                    $processedMushrooms = array_filter($products, function($product) {
                        return $product['category'] === 'olahan-jamur';
                    });
                    if (empty($processedMushrooms)): ?>
                        <div class="col-12 text-center">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Produk olahan jamur sedang dalam persiapan. Silakan cek kembali nanti.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($processedMushrooms as $product): ?>
                            <?= generateProductCard($product) ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5" data-aos="fade-up" data-aos-delay="200">
            <div class="col-12 text-center">
                <div class="bg-primary text-white rounded-4 p-5">
                    <h3 class="mb-3">Butuh Pesanan Dalam Jumlah Besar?</h3>
                    <p class="mb-4">Hubungi kami untuk mendapatkan harga khusus untuk pembelian grosir atau kerjasama bisnis.</p>
                    <a href="https://wa.me/6282179003688?text=Halo, saya ingin bertanya tentang pembelian dalam jumlah besar" 
                       class="btn btn-light btn-lg rounded-pill px-5" 
                       target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Simple Product Modal -->
<?= generateSimpleModal() ?>

<script>
// Enhanced JavaScript untuk interaktivitas - COMPLETE FIXED VERSION
document.addEventListener('DOMContentLoaded', function() {
    console.log('Loading Agro Tiram Madani Products...');

    // Initialize AOS if available
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    }

    // Enhanced image loading with proper error handling
    function initializeImages() {
        const images = document.querySelectorAll('.product-image');
        images.forEach(img => {
            // Add loading class initially
            img.classList.add('loading-placeholder');
            
            img.addEventListener('load', function() {
                this.classList.remove('loading-placeholder');
                this.classList.add('loaded');
                console.log('Image loaded successfully:', this.src);
            });
            
            img.addEventListener('error', function() {
                this.classList.remove('loading-placeholder');
                this.classList.add('loaded');
                console.warn('Image failed to load, using fallback:', this.src);
            });
            
            // Trigger load event if image is already cached
            if (img.complete) {
                img.dispatchEvent(new Event('load'));
            }
        });
    }

    // Initialize images
    initializeImages();

    // Enhanced tab switching with smooth animations
    const tabButtons = document.querySelectorAll('[data-bs-toggle="pill"]');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove fade-in class from all tab panes
            tabPanes.forEach(pane => {
                pane.classList.remove('fade-in');
            });
            
            // Add loading effect to target pane
            const targetId = this.getAttribute('data-bs-target');
            const targetPane = document.querySelector(targetId);
            if (targetPane) {
                setTimeout(() => {
                    targetPane.classList.add('fade-in');
                    // Reinitialize images in the new tab
                    initializeImages();
                }, 150);
            }
        });
    });

    // Enhanced product card interactions
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        // Add ripple effect on click
        card.addEventListener('click', function(e) {
            // Don't add ripple if clicking on buttons or overlay
            if (e.target.closest('.btn') || e.target.closest('.product-overlay')) return;
            
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(247, 192, 63, 0.3);
                transform: scale(0);
                animation: ripple 0.6s linear;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                pointer-events: none;
                z-index: 1;
            `;
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
        
        // Enhanced hover effects
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Search functionality
    const urlParams = new URLSearchParams(window.location.search);
    const searchTerm = urlParams.get('search');
    
    if (searchTerm) {
        filterProductsBySearch(searchTerm);
    }

    // Add ripple animation styles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .btn-buy {
            position: relative;
            overflow: hidden;
        }
        
        .btn-buy::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transition: width 0.3s, height 0.3s, top 0.3s, left 0.3s;
            z-index: 1;
        }
        
        .btn-buy:active::before {
            width: 300px;
            height: 300px;
            top: calc(50% - 150px);
            left: calc(50% - 150px);
        }
    `;
    document.head.appendChild(style);

    console.log('Agro Tiram Madani - Products loaded successfully');
});

// Simple Product Detail Modal Functions
function showProductDetail(product) {
    console.log('Showing product detail:', product);
    
    // Get modal elements
    const modal = document.getElementById('simpleProductModal');
    if (!modal) {
        console.error('Modal not found');
        return;
    }
    
    // Format price
    const formatPrice = (price) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
    };
    
    // Generate WhatsApp link
    const generateWhatsAppLink = (product) => {
        const phoneNumber = '6282179003688';
        const message = encodeURIComponent(`${product.whatsapp_message} - ${product.name} (${formatPrice(product.price)}/${product.unit})`);
        return `https://wa.me/${phoneNumber}?text=${message}`;
    };
    
    // Populate modal content
    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductPrice').textContent = formatPrice(product.price);
    document.getElementById('modalProductUnit').textContent = `per ${product.unit}`;
    document.getElementById('modalProductDescription').textContent = product.description;
    
    // Set image
    const modalImage = document.getElementById('modalProductImage');
    modalImage.src = product.image;
    modalImage.alt = product.name;
    modalImage.onerror = function() {
        this.src = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='250'%3E%3Crect width='300' height='250' fill='%23f8f9fa'/%3E%3Ctext x='150' y='125' text-anchor='middle' font-family='Arial' font-size='14' fill='%23495057'%3E${encodeURIComponent(product.name)}%3C/text%3E%3C/svg%3E`;
    };
    
    // Set badge
    const modalBadge = document.getElementById('modalProductBadge');
    modalBadge.textContent = product.badge;
    modalBadge.className = `badge ${product.badge_class} position-absolute top-0 start-0 m-2`;
    
    // Set WhatsApp link
    document.getElementById('modalWhatsAppBtn').href = generateWhatsAppLink(product);
    
    // Show modal with animation
    modal.style.display = 'flex';
    modal.classList.add('show');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
    
    // Focus trap for accessibility
    setTimeout(() => {
        const closeBtn = modal.querySelector('.simple-modal-close');
        if (closeBtn) closeBtn.focus();
    }, 100);
}

function closeSimpleModal() {
    const modal = document.getElementById('simpleProductModal');
    if (modal) {
        modal.classList.add('hide');
        
        setTimeout(() => {
            modal.style.display = 'none';
            modal.classList.remove('show', 'hide');
            document.body.style.overflow = '';
        }, 300);
    }
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSimpleModal();
    }
});

// Enhanced search functionality
function filterProductsBySearch(searchTerm) {
    const products = document.querySelectorAll('.product-card');
    let foundProducts = 0;
    
    products.forEach(product => {
        const title = product.querySelector('.product-title').textContent.toLowerCase();
        const description = product.querySelector('.product-description').textContent.toLowerCase();
        const searchLower = searchTerm.toLowerCase();
        
        if (title.includes(searchLower) || description.includes(searchLower)) {
            product.style.display = 'block';
            foundProducts++;
        } else {
            product.style.display = 'none';
        }
    });
    
    // Show search results message
    const searchResultsHTML = `
        <div class="alert alert-info mb-4" id="searchResults">
            <i class="fas fa-search me-2"></i>
            Hasil pencarian untuk "<strong>${searchTerm}</strong>": ${foundProducts} produk ditemukan
            <button type="button" class="btn-close float-end" onclick="clearSearch()"></button>
        </div>
    `;
    
    const container = document.querySelector('.tab-content');
    container.insertAdjacentHTML('beforebegin', searchResultsHTML);
}

// Clear search function
function clearSearch() {
    const searchResults = document.getElementById('searchResults');
    if (searchResults) {
        searchResults.remove();
    }
    
    // Show all products
    document.querySelectorAll('.product-card').forEach(product => {
        product.style.display = 'block';
    });
    
    // Update URL without search parameter
    const url = new URL(window.location);
    url.searchParams.delete('search');
    window.history.replaceState({}, document.title, url);
}

// Advanced product filtering
function filterProducts(category, searchTerm = '') {
    const products = document.querySelectorAll('.product-card');
    let visibleCount = 0;
    
    products.forEach(product => {
        const productCategory = product.getAttribute('data-category');
        const title = product.querySelector('.product-title').textContent.toLowerCase();
        const description = product.querySelector('.product-description').textContent.toLowerCase();
        const searchLower = searchTerm.toLowerCase();
        
        const matchesCategory = category === 'all' || productCategory === category;
        const matchesSearch = !searchTerm || title.includes(searchLower) || description.includes(searchLower);
        
        if (matchesCategory && matchesSearch) {
            product.style.display = 'block';
            product.style.animation = 'fadeInUp 0.6s ease forwards';
            visibleCount++;
        } else {
            product.style.display = 'none';
        }
    });
    
    // Show message if no products found
    updateProductMessage(visibleCount);
    return visibleCount;
}

// Update product message helper
function updateProductMessage(visibleCount) {
    const activeTab = document.querySelector('.tab-pane.active .row');
    const noProductsMessage = activeTab.querySelector('.no-products-message');
    
    if (visibleCount === 0 && !noProductsMessage) {
        const message = document.createElement('div');
        message.className = 'no-products-message col-12 text-center py-5';
        message.innerHTML = `
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Tidak ada produk yang ditemukan</h4>
            <p class="text-muted">Coba ubah filter atau kata kunci pencarian Anda</p>
        `;
        activeTab.appendChild(message);
    } else if (visibleCount > 0 && noProductsMessage) {
        noProductsMessage.remove();
    }
}

// Price range filtering
function filterByPriceRange(minPrice, maxPrice) {
    const products = document.querySelectorAll('.product-card');
    let visibleCount = 0;
    
    products.forEach(product => {
        const price = parseInt(product.getAttribute('data-price'));
        
        if (price >= minPrice && price <= maxPrice) {
            product.style.display = 'block';
            visibleCount++;
        } else {
            product.style.display = 'none';
        }
    });
    
    updateProductMessage(visibleCount);
    return visibleCount;
}

// Sort products
function sortProducts(sortBy) {
    const activeTab = document.querySelector('.tab-pane.active');
    const productsContainer = activeTab.querySelector('.row');
    const products = Array.from(productsContainer.querySelectorAll('.product-card'));
    
    products.sort((a, b) => {
        switch(sortBy) {
            case 'price-low':
                return parseInt(a.getAttribute('data-price')) - parseInt(b.getAttribute('data-price'));
            case 'price-high':
                return parseInt(b.getAttribute('data-price')) - parseInt(a.getAttribute('data-price'));
            case 'name':
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            default:
                return 0;
        }
    });
    
    // Remove and re-append sorted products
    products.forEach(product => product.remove());
    products.forEach(product => productsContainer.appendChild(product));
}

// Product comparison functionality
let comparisonList = [];

function addToComparison(productId) {
    if (comparisonList.length >= 3) {
        showNotification('Maksimal 3 produk untuk dibandingkan', 'warning');
        return;
    }
    
    if (!comparisonList.includes(productId)) {
        comparisonList.push(productId);
        updateComparisonUI();
        showNotification('Produk ditambahkan ke perbandingan', 'success');
    }
}

function removeFromComparison(productId) {
    comparisonList = comparisonList.filter(id => id !== productId);
    updateComparisonUI();
    showNotification('Produk dihapus dari perbandingan', 'info');
}

function updateComparisonUI() {
    const comparisonBtn = document.querySelector('.comparison-button');
    if (comparisonList.length > 0) {
        if (!comparisonBtn) {
            createComparisonButton();
        } else {
            comparisonBtn.querySelector('.comparison-count').textContent = comparisonList.length;
        }
    } else if (comparisonBtn) {
        comparisonBtn.remove();
    }
}

function createComparisonButton() {
    const button = document.createElement('button');
    button.className = 'btn btn-warning comparison-button position-fixed shadow-lg';
    button.style.cssText = 'bottom: 100px; right: 40px; z-index: 1050; border-radius: 50px;';
    button.innerHTML = `
        <i class="fas fa-balance-scale me-2"></i>
        Bandingkan (<span class="comparison-count">${comparisonList.length}</span>)
    `;
    button.onclick = showComparison;
    document.body.appendChild(button);
}

function showComparison() {
    console.log('Showing comparison for products:', comparisonList);
    showNotification('Fitur perbandingan akan segera tersedia', 'info');
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 3000);
}

// Initialize product cards with data attributes
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');
    const products = <?= json_encode($products) ?>;
    
    productCards.forEach((card, index) => {
        if (products[index]) {
            card.setAttribute('data-category', products[index].category);
            card.setAttribute('data-price', products[index].price);
            card.setAttribute('data-name', products[index].name.toLowerCase());
        }
    });
});

// Export functions for global use
window.AgroTiramProduk = {
    filterProducts,
    filterByPriceRange,
    sortProducts,
    addToComparison,
    removeFromComparison,
    clearSearch,
    showNotification
};

// Global functions
window.showProductDetail = showProductDetail;
window.closeSimpleModal = closeSimpleModal;

// Debug helper
window.debugProducts = function() {
    console.log('Product Cards:', document.querySelectorAll('.product-card').length);
    console.log('Images:', document.querySelectorAll('.product-image').length);
    console.log('Comparison List:', comparisonList);
    console.log('Simple Modal:', document.getElementById('simpleProductModal') ? 'Found' : 'Not found');
};
</script>