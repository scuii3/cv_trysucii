<?php

// PENGATURAN WARNA
$main_color = '#183059'; // Navy Dark
$secondary_color = '#00bcd4'; // Cyan/Teal
$light_bg = '#f7f9fb'; 

// Tentukan Judul dan URL Foto
$title = $title ?? "Curriculum Vitae"; 

// Catatan: Asumsi path foto adalah public/assets/images/
$foto_filename = $biodata['foto'] ?? 'default.png';
$foto_url = base_url('assets/images/' . $foto_filename);

// Logika untuk mengecek ketersediaan foto di server (membutuhkan FCPATH CodeIgniter)
$photo_path = defined('FCPATH') ? FCPATH . 'assets/images/' . $foto_filename : '';
$is_photo_available = !empty($foto_filename) && (defined('FCPATH') ? is_file($photo_path) : true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --main-color: <?= $main_color ?>;
            --secondary-color: <?= $secondary_color ?>;
            --light-bg: <?= $light_bg ?>;
            --font-primary: 'Poppins', sans-serif;
        }

        body { 
            background-color: var(--light-bg); 
            font-family: var(--font-primary); 
            line-height: 1.6;
        }
        
        /* --------------------------- HEADER SECTION --------------------------- */
        .header-section {
            position: relative; 
            overflow: hidden; 
            background-color: var(--main-color); 
            color: white;
            padding: 80px 0; 
            text-align: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5); 
            z-index: 1; 
        }

        /* BINTANG CSS */
        #stars-background { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; background: transparent; }
        .star { position: absolute; background: white; border-radius: 50%; box-shadow: 0 0 4px rgba(255, 255, 255, 0.8); opacity: 0; }
        @keyframes twinkle {
            0% { opacity: 0.5; } 50% { opacity: 1; } 100% { opacity: 0.5; }
        }
        .header-section > .container { position: relative; z-index: 2; }

        .profile-img { 
            width: 140px; 
            height: 140px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 6px solid rgba(255, 255, 255, 0.6); 
            margin-bottom: 20px; 
        }
        .contact-info, .address-line {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 10px 20px;
            border-radius: 50px;
            margin-top: 15px;
            backdrop-filter: blur(2px);
        }
        .contact-info { display: inline-flex; gap: 20px; max-width: fit-content; }
        .address-line { display: inline-block; max-width: 80%; }
        
        /* --------------------------- CONTENT SECTION --------------------------- */
        .content-section {
            padding: 60px 0; 
        }

        .section-box {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); 
            margin-bottom: 30px; 
        }

        .sidebar-box {
            background-color: #ffffff; 
            padding: 40px;
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); 
            margin-bottom: 30px;
            position: sticky; 
            top: 30px; 
        }
        
        /* Style untuk Judul */
        .section-title { 
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--main-color); 
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 40px; 
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px; 
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }

        /* Style list item (Timeline Look) */
        .list-item { 
            margin-bottom: 35px; 
            border-left: 5px solid var(--secondary-color); 
            padding-left: 25px; 
            position: relative;
        }
        .list-item:last-child { margin-bottom: 0; }
        .list-item h5 { font-weight: 600; color: var(--main-color); font-size: 1.15rem; }
        
        /* Progress Bar */
        .progress { height: 8px !important; background-color: #e0e0e0; border-radius: 4px; }
        /* Progress bar harus dimulai dari 0% agar animasi JS bisa jalan */
        .progress-bar {
            transition: width 1s ease-in-out; 
            width: 0%; 
            background-color: var(--secondary-color) !important; 
        }
        .text-secondary-color { color: var(--secondary-color) !important; }
        
        @media (max-width: 991.98px) {
            .sidebar-box {
                position: static; /* Non-sticky di layar kecil */
            }
        }
    </style>
</head>
<body>

<div class="header-section">
    <div id="stars-background"></div>

    <div class="container" data-aos="fade-down">
        <div class="text-center">
            <?php if ($is_photo_available) : ?>
                <img src="<?= $foto_url ?>" alt="Foto Diri" class="profile-img" data-aos="zoom-in" data-aos-delay="200">
            <?php else: ?>
                <div class="bg-secondary rounded-circle mx-auto" style="width: 140px; height: 140px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;" data-aos="zoom-in" data-aos-delay="200">
                    <i class="fas fa-user-circle fa-4x text-white-50"></i>
                </div>
            <?php endif; ?>
            
            <h1 class="fw-bold fs-2" data-aos="fade-up" data-aos-delay="400"><?= $biodata['nama'] ?? 'Nama Anda Belum Ada' ?></h1>
            <p class="fs-5 text-white-75" data-aos="fade-up" data-aos-delay="500"><?= $biodata['posisi'] ?? '' ?></p>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-10">
                    <p class="small text-center mb-3 text-white-75" data-aos="fade-up" data-aos-delay="700">
                        <?= nl2br($biodata['deskripsi'] ?? 'Ringkasan diri belum diisi. ') ?>
                    </p>
                    
                    <div class="text-center">
                        <div class="contact-info mx-auto" data-aos="fade-up" data-aos-delay="900">
                            <span class="small"><i class="fas fa-envelope me-2 text-secondary-color"></i> <?= $biodata['email'] ?? 'email@example.com' ?></span>
                            <span class="small"><i class="fas fa-phone me-2 text-secondary-color"></i> <?= $biodata['telepon'] ?? '(+62) XXX-XXXX' ?></span>
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="address-line mx-auto" data-aos="fade-up" data-aos-delay="1000">
                            <span class="small"><i class="fas fa-map-marker-alt me-2 text-secondary-color"></i> <?= $biodata['alamat'] ?? 'Kota, Negara' ?></span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-section">
    <div class="container">
        
        <div class="row justify-content-center">
            
            <div class="col-lg-7 col-md-12">
                
                <div class="section-box" data-aos="fade-up">
                    <h2 class="section-title"><i class="fas fa-graduation-cap me-2"></i> Pendidikan</h2>
                    <?php if (empty($pendidikan)): ?>
                        <p class="text-muted">Data pendidikan belum tersedia.</p>
                    <?php else: ?>
                        <?php foreach ($pendidikan as $p): ?>
                            <div class="list-item" data-aos="fade-left" data-aos-delay="200">
                                <h5 class="fw-bold"><?= $p['institusi'] ?? 'Institusi' ?></h5>
                                <p class="mb-1 text-secondary-color"><?= $p['gelar'] ?? 'Gelar' ?></p>
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?= $p['tahun_mulai'] ?? 'N/A' ?> - <?= $p['tahun_selesai'] ?? 'N/A' ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="section-box" data-aos="fade-up">
                    <h2 class="section-title"><i class="fas fa-briefcase me-2"></i> Pengalaman</h2>
                    <?php if (empty($pengalaman)): ?>
                        <p class="text-muted">Data pengalaman kerja belum tersedia.</p>
                    <?php else: ?>
                        <?php foreach ($pengalaman as $pe): ?>
                            <?php 
                                // Format tanggal dari YYYY-MM-DD ke Mon YYYY
                                $mulai = isset($pe['tahun_mulai']) ? date('M Y', strtotime($pe['tahun_mulai'])) : 'N/A';
                                $selesai = isset($pe['tahun_selesai']) && $pe['tahun_selesai'] ? date('M Y', strtotime($pe['tahun_selesai'])) : 'Saat Ini';
                            ?>
                            <div class="list-item" data-aos="fade-right" data-aos-delay="200">
                                <h5 class="fw-bold mb-0"><?= $pe['posisi'] ?? 'Posisi' ?></h5>
                                <p class="text-secondary mb-1"><?= $pe['perusahaan'] ?? 'Perusahaan' ?></p>
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?= $mulai ?> - <?= $selesai ?></small>
                                <p class="mt-2 small"><?= nl2br($pe['deskripsi'] ?? 'Deskripsi pekerjaan.') ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-5 col-md-12">
                <div class="sidebar-box skills-section" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="section-title"><i class="fas fa-tools me-2"></i> Keahlian</h2>
                    <?php if (empty($keahlian)): ?>
                        <p class="text-muted">Data keahlian belum tersedia.</p>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($keahlian as $k): ?>
                                <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="200">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-medium"><?= $k['nama_skill'] ?? 'Skill' ?></h6>
                                        <small class="text-muted"><?= $k['level'] ?? '0%' ?></small>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" 
                                             role="progressbar" 
                                             style="width: <?= str_replace('%', '', $k['level'] ?? '0') ?>%;" 
                                             aria-valuenow="<?= str_replace('%', '', $k['level'] ?? '0') ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>        <!-- Footer note removed as requested -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Inisialisasi AOS 
    AOS.init({
        once: true, 
        duration: 900 
    });

    // 2. LOGIC ANIMASI BINTANG (Disalin dari intro.php)
    const starsContainer = document.getElementById('stars-background');
    const numStars = 80; 

    if (starsContainer) {
        for (let i = 0; i < numStars; i++) {
            let star = document.createElement('div');
            star.classList.add('star');
            star.style.left = `${Math.random() * 100}%`;
            star.style.top = `${Math.random() * 100}%`;
            const size = Math.random() * 2; 
            star.style.width = `${size}px`;
            star.style.height = `${size}px`;
            const duration = 1 + Math.random() * 2; 
            star.style.animation = `twinkle ${duration}s infinite alternate`;
            star.style.animationDelay = `${Math.random() * 5}s`;
            starsContainer.appendChild(star);
        }
    }

    // 3. Animasi Progress Bar
    const skillBars = document.querySelectorAll('.progress-bar');
    const animateSkills = () => {
        skillBars.forEach(bar => {
            // Menggunakan data style yang sudah diletakkan di PHP sebagai target
            const level = bar.style.width; 
            bar.style.width = level; // Ini memicu transisi CSS
        });
    };

    // Observer untuk Progress Bar (Progress bar hanya akan jalan saat masuk viewport)
    const skillSection = document.querySelector('.skills-section');
    if (skillSection) {
        const observerSkills = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateSkills();
                    observerSkills.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 }); 
        
        observerSkills.observe(skillSection);
    }
});
</script>

</body>
</html>