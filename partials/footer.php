<?php
// Footer data - mudah untuk maintenance
$footerData = [
    'company' => [
        'name' => 'Agro Tiram Madani',
        'tagline' => 'Budidaya Jamur Tiram Berkualitas',
        'description' => 'Jamur tiram segar, sehat, dan berkualitas hasil budidaya lokal Tanjungpinang. Diproduksi dengan metode ramah lingkungan dan harga terjangkau.'
    ],
    'contact' => [
        'address' => 'Tanjungpinang, Kepulauan Riau',
        'email' => 'agrotirammadani@gmail.com',
        'phone' => '08xxxxxxx',
        'whatsapp' => '628xxxxxxx'
    ],
    'social_media' => [
        'instagram' => '#',
        'facebook' => '#',
        'youtube' => '#',
        'whatsapp' => '#'
    ],
    'links' => [
        'Tentang Kami' => '#',
        'Produk' => '#',
        'Cara Budidaya' => '#',
        'Hubungi Kami' => '#',
        'Kebijakan Privasi' => '#',
        'FAQ' => '#'
    ]
];
?>

<style>
/* Modern Footer Styles */
.footer-section {
    background: linear-gradient(135deg, #123a08 0%, #0d2b06 50%, #081d04 100%);
    position: relative;
    overflow: hidden;
}

.footer-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.03"/><circle cx="50" cy="10" r="0.5" fill="%23ffffff" opacity="0.04"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

.footer-content {
    position: relative;
    z-index: 2;
}

.footer-wave {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath d='M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z' fill='%23f8f9fa'%3E%3C/path%3E%3C/svg%3E") no-repeat center top;
    background-size: cover;
}

.brand-logo {
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 800;
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(247, 192, 63, 0.3);
}

.brand-tagline {
    color: #c8d4a3;
    font-size: 0.9rem;
    font-weight: 500;
}

.newsletter-container {
    background: rgba(247, 192, 63, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(247, 192, 63, 0.2);
    border-radius: 50px;
    padding: 8px;
    position: relative;
    overflow: hidden;
}

.newsletter-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(247, 192, 63, 0.1), transparent);
    transition: left 0.5s;
}

.newsletter-container:hover::before {
    left: 100%;
}

.newsletter-input {
    background: transparent;
    border: none;
    color: white;
    font-size: 0.95rem;
    padding: 12px 20px;
}

.newsletter-input::placeholder {
    color: rgba(247, 192, 63, 0.7);
}

.newsletter-input:focus {
    background: transparent;
    border: none;
    color: white;
    box-shadow: none;
}

.btn-newsletter {
    background: linear-gradient(45deg, #f7c03f, #e6ac36);
    border: none;
    border-radius: 50px;
    color: #123a08;
    font-weight: 600;
    padding: 12px 24px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(247, 192, 63, 0.3);
}

.btn-newsletter:hover {
    background: linear-gradient(45deg, #e6ac36, #d9981f);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(247, 192, 63, 0.4);
    color: #123a08;
}

.social-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}

.social-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(247, 192, 63, 0.1);
    border: 2px solid rgba(247, 192, 63, 0.2);
    color: rgba(247, 192, 63, 0.9);
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
    position: relative;
    overflow: hidden;
}

.social-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent, rgba(247, 192, 63, 0.1));
    transform: translateX(-100%);
    transition: transform 0.3s ease;
}

.social-btn:hover::before {
    transform: translateX(100%);
}

.social-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    border-color: rgba(247, 192, 63, 0.4);
    color: #f7c03f;
}

.social-btn.instagram:hover { background: linear-gradient(45deg, #e4405f, #833ab4); }
.social-btn.facebook:hover { background: #1877f2; }
.social-btn.youtube:hover { background: #ff0000; }
.social-btn.whatsapp:hover { background: #25d366; }

.footer-section-title {
    color: white;
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    position: relative;
    padding-bottom: 10px;
}

.footer-section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 3px;
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    border-radius: 2px;
}

.footer-description {
    color: #c8d4a3;
    line-height: 1.7;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-link {
    color: #c8d4a3;
    text-decoration: none;
    display: block;
    padding: 8px 0;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    position: relative;
    padding-left: 20px;
}

.footer-link::before {
    content: '▶';
    position: absolute;
    left: 0;
    color: #f7c03f;
    font-size: 0.7rem;
    opacity: 0;
    transform: translateX(-10px);
    transition: all 0.3s ease;
}

.footer-link:hover::before {
    opacity: 1;
    transform: translateX(0);
}

.footer-link:hover {
    color: #f7c03f;
    padding-left: 25px;
}

.contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
    color: #c8d4a3;
    font-size: 0.95rem;
}

.contact-icon {
    width: 20px;
    color: #f7c03f;
    margin-right: 12px;
    flex-shrink: 0;
}

.btn-cta {
    background: linear-gradient(45deg, #f7c03f, #ffd700);
    border: none;
    color: #123a08;
    font-weight: 600;
    padding: 12px 30px;
    border-radius: 50px;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(247, 192, 63, 0.3);
}

.btn-cta:hover {
    background: linear-gradient(45deg, #e6ac36, #f7c03f);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(247, 192, 63, 0.4);
    color: #123a08;
}

.copyright-section {
    background: rgba(18, 58, 8, 0.8);
    backdrop-filter: blur(10px);
    border-top: 1px solid rgba(247, 192, 63, 0.1);
    color: #c8d4a3;
}

.divider-line {
    border-color: rgba(247, 192, 63, 0.2) !important;
    margin: 2rem 0;
}

@media (max-width: 768px) {
    .social-buttons {
        justify-content: center;
        margin-top: 20px;
    }
    
    .footer-section-title {
        text-align: center;
        margin-top: 2rem;
    }
    
    .footer-section-title:first-child {
        margin-top: 0;
    }
    
    .newsletter-container {
        flex-direction: column;
        padding: 15px;
        border-radius: 20px;
    }
    
    .btn-newsletter {
        margin-top: 10px;
        width: 100%;
    }
}

.payment-methods {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 15px;
}

.payment-badge {
    background: rgba(247, 192, 63, 0.1);
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    color: #c8d4a3;
    border: 1px solid rgba(247, 192, 63, 0.2);
}
</style>

<!-- Footer Start -->
<footer class="footer-section pt-5 mt-5">
    <div class="footer-wave"></div>
    
    <div class="container footer-content py-5">
        <!-- Newsletter & Social Media Section -->
        <div class="pb-4 mb-4">
            <hr class="divider-line">
            <div class="row g-4 align-items-center">
                <!-- Brand -->
                <div class="col-lg-3 col-md-12 text-center text-lg-start">
                    <h1 class="brand-logo"><?= $footerData['company']['name'] ?></h1>
                    <p class="brand-tagline mb-0"><?= $footerData['company']['tagline'] ?></p>
                </div>
                
                <!-- Newsletter -->
                <div class="col-lg-6 col-md-12">
                    <div class="newsletter-container position-relative">
                        <div class="d-flex">
                            <input class="newsletter-input flex-grow-1" 
                                   type="email" 
                                   placeholder="Masukkan email untuk update terbaru"
                                   required>
                            <button type="submit" class="btn-newsletter">
                                <i class="fas fa-paper-plane me-2"></i>Berlangganan
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="col-lg-3 col-md-12">
                    <div class="social-buttons">
                        <a class="social-btn instagram" href="<?= $footerData['social_media']['instagram'] ?>" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="social-btn facebook" href="<?= $footerData['social_media']['facebook'] ?>" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="social-btn youtube" href="<?= $footerData['social_media']['youtube'] ?>" target="_blank">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a class="social-btn whatsapp" href="<?= $footerData['social_media']['whatsapp'] ?>" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Footer Content -->
        <div class="row g-5">
            <!-- About Section -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-item">
                    <h4 class="footer-section-title">Mengapa Memilih Kami?</h4>
                    <p class="footer-description">
                        <?= $footerData['company']['description'] ?>
                    </p>
                    <a href="#" class="btn-cta">
                        <i class="fas fa-arrow-right me-2"></i>Selengkapnya
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <div class="footer-item">
                    <h4 class="footer-section-title">Menu Utama</h4>
                    <div class="footer-links">
                        <?php foreach (array_slice($footerData['links'], 0, 4) as $linkText => $linkUrl): ?>
                            <a href="<?= $linkUrl ?>" class="footer-link"><?= $linkText ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Information Links -->
            <div class="col-lg-2 col-md-6">
                <div class="footer-item">
                    <h4 class="footer-section-title">Informasi</h4>
                    <div class="footer-links">
                        <?php foreach (array_slice($footerData['links'], 4) as $linkText => $linkUrl): ?>
                            <a href="<?= $linkUrl ?>" class="footer-link"><?= $linkText ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-item">
                    <h4 class="footer-section-title">Hubungi Kami</h4>
                    
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <span><?= $footerData['contact']['address'] ?></span>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-envelope contact-icon"></i>
                        <a href="mailto:<?= $footerData['contact']['email'] ?>" class="footer-link" style="padding-left: 0;">
                            <?= $footerData['contact']['email'] ?>
                        </a>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fab fa-whatsapp contact-icon"></i>
                        <a href="https://wa.me/<?= $footerData['contact']['whatsapp'] ?>" class="footer-link" style="padding-left: 0;" target="_blank">
                            <?= $footerData['contact']['phone'] ?>
                        </a>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-credit-card contact-icon"></i>
                        <span>Metode Pembayaran:</span>
                    </div>
                    <div class="payment-methods">
                        <span class="payment-badge">Transfer Bank</span>
                        <span class="payment-badge">E-Wallet</span>
                        <span class="payment-badge">COD</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Copyright Section -->
<div class="copyright-section py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <span>
                    <i class="fas fa-copyright me-2"></i>
                    2025 <?= $footerData['company']['name'] ?>. All Rights Reserved.
                </span>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span>Designed with <i class="fas fa-heart text-danger"></i> by Agro Tiram Madani Team</span>
            </div>
        </div>
    </div>
</div>

<script>
// Modern JavaScript untuk footer interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Newsletter subscription
    const newsletterForm = document.querySelector('.newsletter-container');
    const newsletterInput = document.querySelector('.newsletter-input');
    const newsletterBtn = document.querySelector('.btn-newsletter');

    if (newsletterForm && newsletterInput && newsletterBtn) {
        newsletterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const email = newsletterInput.value.trim();
            if (!email) {
                alert('Mohon masukkan alamat email yang valid');
                return;
            }

            // Validasi email sederhana
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Format email tidak valid');
                return;
            }

            // Animation effect
            this.innerHTML = '<i class="fas fa-check me-2"></i>Berhasil!';
            this.style.background = 'linear-gradient(45deg, #28a745, #20c997)';
            this.style.color = 'white';
            
            // Reset form
            newsletterInput.value = '';
            
            // Reset button after 3 seconds
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Berlangganan';
                this.style.background = '';
            }, 3000);
            
            // Di sini bisa ditambahkan logic untuk menyimpan email
            console.log('Newsletter subscription:', email);
        });

        // Enter key support
        newsletterInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                newsletterBtn.click();
            }
        });
    }

    // Smooth scroll untuk internal links
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Social media click tracking
    document.querySelectorAll('.social-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const platform = this.classList.contains('instagram') ? 'instagram' :
                           this.classList.contains('facebook') ? 'facebook' :
                           this.classList.contains('youtube') ? 'youtube' : 'whatsapp';
            
            console.log(`Social media clicked: ${platform}`);
            
            // Add click effect
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Intersection Observer untuk animasi fade-in
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe footer items
    document.querySelectorAll('.footer-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
    });
});

// Back to top functionality
window.addEventListener('scroll', function() {
    const scrolled = window.pageYOffset;
    const rate = scrolled * -0.5;
    
    const footerWave = document.querySelector('.footer-wave');
    if (footerWave) {
        footerWave.style.transform = `translateY(${rate}px)`;
    }
});
</script>