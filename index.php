<?php
// Fungsi untuk memuat header dan navbar dengan tampilan modern & padat
function loadHeader() {
    echo '
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/img/logo.png" alt="Logo Desa" class="me-2" style="height:40px;">
                <span class="fw-bold">Desa <br> Sindangsuka</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#profil">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#tim">Tim</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#galeri">Galeri</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-light px-4" href="login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Sindangsuka - Website Resmi</title>
    <meta name="description" content="Website resmi Desa Sindangsuka - Harmoni Alam, Teknologi, dan Kesejahteraan Masyarakat">
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://unpkg.com/swiper/swiper-bundle.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2b5876;
            --secondary-color: #4e4376;
            --accent-color: #3498db;
            --light-bg: #f8fafc;
            --text-dark: #2c3e50;
            --text-muted: #64748b;
            --border-radius: 1rem;
            --box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
            background: var(--light-bg);
            padding-top: 76px;
        }

        /* Navbar Styles */
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }

        .navbar .nav-link {
            font-weight: 500;
            position: relative;
        }

        .navbar .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: #fff;
            transition: all 0.3s;
            transform: translateX(-50%);
        }

        .navbar .nav-link:hover::after {
            width: 60%;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(43,88,118,0.8), rgba(78,67,118,0.9)), 
                        url('assets/img/profile_desa.jpg') center/cover no-repeat;
            min-height: 600px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .floating-stats {
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            z-index: 3;
        }

        /* Card Styles */
        .custom-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: transform 0.3s;
            height: 100%;
        }

        .custom-card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light-bg);
            border-radius: 50%;
            margin-bottom: 1.5rem;
        }

        .card-icon i {
            font-size: 1.8rem;
            color: var(--primary-color);
        }

        /* Section Styles */
        .section-title {
            position: relative;
            padding-bottom: 1rem;
            margin-bottom: 3rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary-color);
        }

        /* Tim Section */
        .team-card {
            text-align: center;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .team-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: -60px auto 1rem;
            border: 5px solid white;
            box-shadow: var(--box-shadow);
        }

        /* Galeri Section */
        .gallery-item {
            border-radius: var(--border-radius);
            overflow: hidden;
            position: relative;
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(43,88,118,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        /* Contact Section */
        .contact-info {
            padding: 2rem;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: var(--light-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }

        .contact-icon i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 4rem 0 2rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin: 0 0.5rem;
            color: white;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: white;
            color: var(--primary-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .floating-stats {
                position: relative;
                margin-top: -50px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php loadHeader(); ?>

    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
        <div class="container hero-content">
            <h1 class="mb-4" data-aos="fade-up">Desa Sindangsuka</h1>
            <p class="lead mb-5" data-aos="fade-up" data-aos-delay="100">
                Membangun Masa Depan Desa yang Modern, Mandiri, dan Berkelanjutan
            </p>
            <div class="d-flex justify-content-center gap-3" data-aos="fade-up" data-aos-delay="200">
                <a href="#layanan" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-arrow-right-circle me-2"></i>Layanan Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Profil Section -->
    <section id="profil" class="py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2 class="section-title">Tentang Desa Kami</h2>
                    <p class="lead mb-4">Desa Sindangsuka adalah desa yang berkomitmen untuk memadukan kearifan lokal dengan kemajuan teknologi modern.</p>
                    <div class="mb-4">
                        <h5><i class="bi bi-clock-history text-primary me-2"></i>Sejarah</h5>
                        <p>Berdiri sejak 1950, desa kami telah bertransformasi dari desa agraris tradisional menjadi desa modern yang tetap menjaga nilai-nilai budaya.</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="bi bi-eye text-primary me-2"></i>Visi</h5>
                        <p>Menjadi desa mandiri, sejahtera, berbasis teknologi & ramah lingkungan tahun 2030.</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="bi bi-list-check text-primary me-2"></i>Misi</h5>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Meningkatkan kualitas pendidikan & kesehatan</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Mengembangkan ekonomi berbasis UMKM</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Melestarikan budaya & lingkungan</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="assets/img/profile_desa.jpg" alt="Desa Overview" class="img-fluid rounded-4 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="layanan" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Layanan Desa</h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="custom-card p-4">
                        <div class="card-icon">
                            <i class="bi bi-envelope-paper"></i>
                        </div>
                        <h4>Layanan Surat</h4>
                        <p>Pengurusan berbagai jenis surat keterangan dengan sistem online yang cepat dan efisien.</p>
                        <a href="ajukan.php" class="btn btn-outline-primary">Ajukan Surat</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim Section -->
    <section id="tim" class="py-5">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Organisasi</h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up">
                    <div class="team-card p-4 pt-0 mt-5">
                        <img src="assets/img/laki.png" alt="Kepala Desa" class="team-img">
                        <h5>Bapak Ahmad</h5>
                        <div class="text-muted mb-3">Kepala Desa</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="team-card p-4 pt-0 mt-5">
                        <img src="assets/img/perempuan.png" alt="Sekretaris" class="team-img">
                        <h5>Ibu Siti</h5>
                        <div class="text-muted mb-3">Sekretaris Desa</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-card p-4 pt-0 mt-5">
                        <img src="assets/img/laki.png" alt="Bendahara" class="team-img">
                        <h5>Bapak Dedi</h5>
                        <div class="text-muted mb-3">Bendahara Desa</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="team-card p-4 pt-0 mt-5">
                        <img src="assets/img/perempuan.png" alt="Ketua BPD" class="team-img">
                        <h5>Ibu Lina</h5>
                        <div class="text-muted mb-3">Ketua BPD</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri Section -->
    <section id="galeri" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Galeri Desa</h2>
            <div class="row g-4">
                <?php
                $gallery_images = [
                    ['img' => 'profile_desa.jpg', 'title' => 'Festival Budaya'],
                    ['img' => 'profile_desa.jpg', 'title' => 'Panen Raya'],
                    ['img' => 'profile_desa.jpg', 'title' => 'Pembangunan Jalan'],
                    ['img' => 'profile_desa.jpg', 'title' => 'Pelatihan UMKM'],
                    ['img' => 'profile_desa.jpg', 'title' => 'Gotong Royong'],
                    ['img' => 'profile_desa.jpg', 'title' => 'Wisata Desa'],
                ];

                foreach ($gallery_images as $index => $image) {
                    echo '<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="'.($index * 100).'">';
                    echo '<div class="gallery-item">';
                    echo '<img src="assets/img/'.$image['img'].'" alt="'.$image['title'].'" class="img-fluid">';
                    echo '<div class="gallery-overlay">';
                    echo '<a href="assets/img/'.$image['img'].'" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#galleryModal'.$index.'">';
                    echo '<i class="bi bi-zoom-in me-2"></i>'.$image['title'].'</a>';
                    echo '</div></div></div>';
                    
                    // Modal for each image
                    echo '<div class="modal fade" id="galleryModal'.$index.'" tabindex="-1">';
                    echo '<div class="modal-dialog modal-lg modal-dialog-centered">';
                    echo '<div class="modal-content">';
                    echo '<div class="modal-body p-0">';
                    echo '<img src="assets/img/'.$image['img'].'" alt="'.$image['title'].'" class="img-fluid">';
                    echo '</div></div></div></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <!-- Column 1: About -->
            <div class="col-lg-3">
                <h4 class="mb-4">Desa Sindangsuka</h4>
                <p class="mb-4">Membangun desa yang modern, mandiri, dan berkelanjutan melalui inovasi teknologi dan pemberdayaan masyarakat.</p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-lg-3">
                <h5 class="mb-4">Link Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="#beranda" class="text-white text-decoration-none mb-2 d-block">Beranda</a></li>
                    <li><a href="#profil" class="text-white text-decoration-none mb-2 d-block">Profil</a></li>
                    <li><a href="#layanan" class="text-white text-decoration-none mb-2 d-block">Layanan</a></li>
                    <li><a href="#tim" class="text-white text-decoration-none mb-2 d-block">Tim</a></li>
                    <li><a href="#galeri" class="text-white text-decoration-none mb-2 d-block">Galeri</a></li>
                </ul>
            </div>

            <!-- Column 3: Layanan -->
            <div class="col-lg-3">
                <h5 class="mb-4">Layanan</h5>
                <ul class="list-unstyled">
                    <li><a href="ajukan.php" class="text-white text-decoration-none mb-2 d-block">Pengajuan Surat</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="col-lg-3">
                <h5 class="mb-4">Informasi Kontak</h5>
                <ul class="list-unstyled footer-contact">
                    <li class="d-flex mb-3">
                        <i class="bi bi-geo-alt me-2"></i>
                        <span>Jl. Raya Desa No.1, Maju Sejahtera, Indonesia</span>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="bi bi-envelope me-2"></i>
                        <a href="mailto:info@desamajusejahtera.id" class="text-white text-decoration-none">info@desamajusejahtera.id</a>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="bi bi-telephone me-2"></i>
                        <a href="tel:0211234567" class="text-white text-decoration-none">(021) 123-4567</a>
                    </li>
                    <li class="d-flex">
                        <i class="bi bi-clock me-2"></i>
                        <span>Senin - Jumat: 08.00 - 16.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="my-4 border-light">
        
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; <?= date('Y') ?> Desa Sindangsuka. All rights reserved.</p>
            </div>
            <!-- <div class="col-md-6 text-center text-md-end">
                <p class="mb-0">Developed by @<?= htmlspecialchars($currentUser) ?></p>
            </div> -->
        </div>
    </div>
</footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.0.7/dist/countUp.min.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // Initialize CountUp
        document.querySelectorAll('.counter').forEach(counter => {
            const target = parseFloat(counter.textContent.replace(/[^0-9.]/g, ''));
            const countUp = new CountUp(counter, target, {
                duration: 2.5,
                separator: ',',
                decimal: '.'
            });
            
            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries[0].isIntersecting) {
                        countUp.start();
                        observer.unobserve(counter);
                    }
                },
                { threshold: 0.5 }
            );
            
            observer.observe(counter);
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Contact Form Handler
        document.getElementById('contactForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            alert('Terima kasih! Pesan Anda telah terkirim.');
            this.reset();
        });
    </script>
</body>
</html>