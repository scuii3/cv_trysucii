<?php
// PHP Configuration for Intro Page
$main_color = '#183059'; 
$secondary_color = '#00bcd4'; 
$light_bg = '#f7f9fb'; 

// Data Dummy 
$nama_user = "Try Suci Wulandari";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello | <?= $nama_user ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* DEFINISI VARIABEL CSS */
        :root {
            /* PERBAIKAN: Nilai warna diapit kutipan ganda untuk menghindari konflik parser/editor */
            --main-color: "<?= $main_color ?>";
            --secondary-color: "<?= $secondary_color ?>";
        }
        
        /* BODY: Menggunakan nilai langsung dari PHP di body untuk memastikan tidak ada error var() */
        body { 
            /* MENGGUNAKAN NILAI PHP LANGSUNG */
            background-color: <?= $main_color ?>; 
            margin: 0; 
            padding: 0; 
            font-family: 'Poppins', sans-serif; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden; 
        }

        /* CONTAINER & HEADER */
        .intro-container {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
        }
        .header-section {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            /* MENGGUNAKAN NILAI PHP LANGSUNG */
            background-color: <?= $main_color ?>; 
        }

        /* Bintang CSS - DIREVISI CAHAYA & OPACITY */
        #stars-background { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; background: transparent; }
        .star { 
            position: absolute; 
            background: white; 
            border-radius: 50%; 
            /* Perubahan: Efek bintang lebih bersinar */
            box-shadow: 0 0 6px rgba(255, 255, 255, 1); 
            opacity: 0; 
        }
        @keyframes twinkle {
            0% { opacity: 0.7; } 
            50% { opacity: 1; } 
            100% { opacity: 0.7; }
        }

        /* Button Style */
        .btn-view-cv {
            /* MENGGUNAKAN NILAI PHP LANGSUNG */
            background-color: <?= $secondary_color ?>;
            border: 2px solid <?= $secondary_color ?>;
            color: <?= $main_color ?>;
            font-weight: 600;
            padding: 12px 30px;
            margin-top: 30px;
            transition: all 0.3s ease;
        }
        .btn-view-cv:hover {
            background-color: transparent;
            color: <?= $secondary_color ?>;
        }

        /* Tambahan: Pastikan warna sekunder muncul di H1 */
        .text-secondary-color {
            color: <?= $secondary_color ?> !important;
        }
    </style>
</head>
<body>

<div class="header-section">
    <div id="stars-background"></div>
</div>

<div class="intro-container">
    <h1 class="display-3 fw-light" data-aos="fade-up" data-aos-duration="1000">
        Hallo, saya <span class="fw-bold text-secondary-color"><?= $nama_user ?></span>
    </h1>
    <a href="<?= base_url('cv/lengkap') ?>" class="btn btn-view-cv" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="600">
        Lihat CV Lengkap <i class="fas fa-arrow-right ms-2"></i>
    </a>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ once: true, duration: 800 });

        // LOGIC ANIMASI BINTANG - DIREVISI UKURAN BINTANG
        const starsContainer = document.getElementById('stars-background');
        const numStars = 80; 

        if (starsContainer) {
            for (let i = 0; i < numStars; i++) {
                let star = document.createElement('div');
                star.classList.add('star');
                star.style.left = `${Math.random() * 100}%`;
                star.style.top = `${Math.random() * 100}%`;
                const size = Math.random() * 3; // Ukuran bintang maksimum menjadi 3px
                star.style.width = `${size}px`;
                star.style.height = `${size}px`;
                const duration = 1 + Math.random() * 2; 
                star.style.animation = `twinkle ${duration}s infinite alternate`;
                star.style.animationDelay = `${Math.random() * 5}s`;
                starsContainer.appendChild(star);
            }
        }
    });
</script>

</body>
</html>