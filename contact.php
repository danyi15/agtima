<?php include 'partials/head.php'; ?>
<?php include 'partials/navbar.php'; ?>

<!-- Contact Page Styles -->
<style>
    .contact-hero {
        background: linear-gradient(135deg, #123a08, #1a5d0c);
        padding: 100px 0 80px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .contact-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><path d="M0,10 Q25,0 50,10 T100,10 V20 H0 Z" fill="rgba(247,192,63,0.1)"/></svg>') repeat-x;
        background-size: 200px 20px;
        animation: wave 20s linear infinite;
    }
    
    @keyframes wave {
        0% { background-position-x: 0; }
        100% { background-position-x: 200px; }
    }
    
    .contact-hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        position: relative;
        z-index: 2;
    }
    
    .contact-hero .subtitle {
        font-size: 1.3rem;
        color: #f7c03f;
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }
    
    .contact-hero .description {
        font-size: 1.1rem;
        line-height: 1.6;
        max-width: 700px;
        margin: 0 auto;
        color: rgba(255,255,255,0.9);
        position: relative;
        z-index: 2;
    }
    
    .breadcrumb {
        background: none;
        padding: 0;
        margin: 20px 0 0;
        position: relative;
        z-index: 2;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #f7c03f;
        font-weight: bold;
    }
    
    .breadcrumb-item a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .breadcrumb-item a:hover {
        color: #f7c03f;
    }
    
    .contact-section {
        padding: 80px 0;
        background: #f8f9fa;
        position: relative;
    }
    
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .contact-info {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }
    
    .contact-info::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #123a08, #f7c03f);
    }
    
    .contact-info h2 {
        color: #123a08;
        font-size: 2.2rem;
        margin-bottom: 15px;
        font-weight: 700;
    }
    
    .contact-info .intro-text {
        color: #666;
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 40px;
    }
    
    .contact-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 30px;
        padding: 25px;
        background: #f8f9fa;
        border-radius: 15px;
        transition: all 0.3s ease;
        border-left: 4px solid #f7c03f;
    }
    
    .contact-item:hover {
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(18, 58, 8, 0.1);
    }
    
    .contact-icon {
        min-width: 60px;
        min-height: 60px;
        background: linear-gradient(135deg, #123a08, #1a5d0c);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 20px;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(18, 58, 8, 0.3);
    }
    
    .contact-details h4 {
        color: #123a08;
        font-size: 1.3rem;
        margin-bottom: 8px;
        font-weight: 600;
    }
    
    .contact-details p {
        color: #666;
        margin: 0;
        font-size: 1rem;
        line-height: 1.5;
    }
    
    .contact-details a {
        color: #123a08;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .contact-details a:hover {
        color: #f7c03f;
    }
    
    .contact-form {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }
    
    .contact-form::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #f7c03f, #123a08);
    }
    
    .contact-form h2 {
        color: #123a08;
        font-size: 2.2rem;
        margin-bottom: 15px;
        font-weight: 700;
    }
    
    .contact-form .form-subtitle {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    
    .form-group {
        margin-bottom: 25px;
        position: relative;
    }
    
    .form-group label {
        color: #123a08;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
    }
    
    .form-control {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .form-control:focus {
        border-color: #f7c03f;
        box-shadow: 0 0 0 3px rgba(247, 192, 63, 0.1);
        background: white;
        outline: none;
    }
    
    .form-control::placeholder {
        color: #999;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }
    
    .submit-btn {
        width: 100%;
        padding: 18px;
        background: linear-gradient(135deg, #123a08, #1a5d0c);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(18, 58, 8, 0.3);
        background: linear-gradient(135deg, #1a5d0c, #123a08);
    }
    
    .map-section {
        padding: 60px 0;
        background: white;
    }
    
    .map-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .map-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .map-header h2 {
        color: #123a08;
        font-size: 2.5rem;
        margin-bottom: 15px;
        font-weight: 700;
    }
    
    .map-header p {
        color: #666;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }
    
    .map-frame {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        position: relative;
    }
    
    .map-frame iframe {
        width: 100%;
        height: 450px;
        border: none;
        filter: hue-rotate(10deg) saturate(1.2);
    }
    
    .business-hours {
        background: linear-gradient(135deg, #123a08, #1a5d0c);
        color: white;
        padding: 40px;
        border-radius: 15px;
        margin-top: 30px;
        text-align: center;
    }
    
    .business-hours h3 {
        color: #f7c03f;
        font-size: 1.5rem;
        margin-bottom: 20px;
        font-weight: 600;
    }
    
    .hours-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    
    .hours-item {
        background: rgba(255,255,255,0.1);
        padding: 15px;
        border-radius: 10px;
        backdrop-filter: blur(10px);
    }
    
    .hours-item strong {
        color: #f7c03f;
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        
        .contact-hero h1 {
            font-size: 2.5rem;
        }
        
        .contact-info,
        .contact-form {
            padding: 30px;
        }
        
        .contact-item {
            padding: 20px;
        }
    }
    
    @media (max-width: 768px) {
        .contact-hero {
            padding: 80px 0 60px;
        }
        
        .contact-hero h1 {
            font-size: 2rem;
        }
        
        .contact-hero .subtitle {
            font-size: 1.1rem;
        }
        
        .contact-section {
            padding: 60px 0;
        }
        
        .contact-info,
        .contact-form {
            padding: 25px;
        }
        
        .contact-item {
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }
        
        .contact-icon {
            margin: 0 auto 15px;
        }
        
        .map-frame iframe {
            height: 300px;
        }
    }
    
    @media (max-width: 480px) {
        .contact-grid {
            padding: 0 15px;
        }
        
        .contact-info,
        .contact-form {
            padding: 20px;
        }
        
        .hours-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<br><br><br>
<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex align-items-center">
                <div class="input-group w-75 mx-auto d-flex">
                    <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Search End -->

<!-- Contact Hero Section -->
<div class="contact-hero">
    <div class="container text-center">
        <h1>Hubungi Kami</h1>
        <p class="subtitle">Terhubung dengan Agro Tiram Madani</p>
        <p class="description">
            Silakan datang langsung ke lokasi kami atau hubungi melalui kontak yang tersedia.
            Kami siap membantu Anda untuk informasi lebih lanjut tentang produk dan layanan Agro Tiram Madani.
        </p>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Contact</li>
        </ol>
    </div>
</div>

<!-- Contact Section -->
<div class="contact-section">
    <div class="contact-grid">
        <!-- Contact Information -->
        <div class="contact-info">
            <h2>Informasi Kontak</h2>
            <p class="intro-text">
                Hubungi kami untuk konsultasi, pemesanan, atau informasi lebih lanjut tentang produk jamur tiram berkualitas dari AGTIMA.
            </p>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="contact-details">
                    <h4>Lokasi Kantor</h4>
                    <p>Kota Tanjungpinang<br>
                    Kepulauan Riau, Indonesia<br>
                    <small>Dekat dengan Taman Pamedan</small></p>
                </div>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="contact-details">
                    <h4>Email Resmi</h4>
                    <p><a href="mailto:agrotirammadani@gmail.com">agrotirammadani@gmail.com</a><br>
                    <small>Untuk inquiry dan kerjasama bisnis</small></p>
                </div>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <div class="contact-details">
                    <h4>WhatsApp & Telepon</h4>
                    <p><a href="tel:+6281234567890">+62 812-3456-7890</a><br>
                    <small>Tersedia 24/7 untuk layanan pelanggan</small></p>
                </div>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="contact-details">
                    <h4>Jam Operasional</h4>
                    <p>Senin - Jumat: 08:00 - 17:00 WIB<br>
                    Sabtu: 08:00 - 15:00 WIB<br>
                    <small>Minggu: Tutup</small></p>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form">
            <h2>Kirim Pesan</h2>
            <p class="form-subtitle">
                Ada pertanyaan atau ingin bermitra dengan kami? Silakan isi form di bawah ini dan kami akan merespons dalam 24 jam.
            </p>
            
            <form action="" method="POST" id="contactForm">
                <div class="form-group">
                    <label for="name">Nama Lengkap *</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap Anda" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+62 812-3456-7890">
                </div>
                
                <div class="form-group">
                    <label for="subject">Subjek *</label>
                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Topik pesan Anda" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Pesan *</label>
                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane me-2"></i>
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="map-section">
    <div class="map-container">
        <div class="map-header">
            <h2>Lokasi Kami</h2>
            <p>
                Kunjungi langsung fasilitas produksi dan kantor AGTIMA untuk melihat proses budidaya jamur tiram berkualitas kami.
            </p>
        </div>
        
        <div class="map-frame">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.312076216017!2d104.4610005!3d0.908228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d97285ca9538c3%3A0x587b3f40aa3ad352!2sTaman%20Pamedan%20Tanjung%20Pinang!5e0!3m2!1sid!2sid!4v1691846400000!5m2!1sid!2sid"
                loading="lazy" 
                allowfullscreen 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        
        <div class="business-hours">
            <h3><i class="fas fa-business-time me-2"></i>Jam Operasional</h3>
            <div class="hours-grid">
                <div class="hours-item">
                    <strong>Senin - Jumat</strong><br>
                    08:00 - 17:00 WIB
                </div>
                <div class="hours-item">
                    <strong>Sabtu</strong><br>
                    08:00 - 15:00 WIB
                </div>
                <div class="hours-item">
                    <strong>Minggu</strong><br>
                    Tutup
                </div>
            </div>
            <p style="margin-top: 20px; font-size: 0.95rem; opacity: 0.9;">
                <i class="fas fa-info-circle me-2"></i>
                Untuk kunjungan di luar jam operasional, silakan hubungi kami terlebih dahulu
            </p>
        </div>
    </div>
</div>

<!-- Contact Form JavaScript -->
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    const name = formData.get('name');
    const email = formData.get('email');
    const phone = formData.get('phone');
    const subject = formData.get('subject');
    const message = formData.get('message');
    
    // Basic validation
    if (!name || !email || !subject || !message) {
        alert('Mohon lengkapi semua field yang wajib diisi (*)');
        return;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Format email tidak valid');
        return;
    }
    
    // Simulate form submission
    const submitBtn = this.querySelector('.submit-btn');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
    submitBtn.disabled = true;
    
    setTimeout(() => {
        alert('Pesan berhasil dikirim! Kami akan merespons dalam 24 jam.');
        this.reset();
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 2000);
});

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

// Animation on scroll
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

// Apply animation to contact items
document.querySelectorAll('.contact-item, .contact-info, .contact-form').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s ease';
    observer.observe(el);
});
</script>

<?php include 'partials/footer.php'; ?>
<?php include 'partials/scripts.php'; ?>

</body>
</html>