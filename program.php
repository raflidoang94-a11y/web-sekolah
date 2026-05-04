<?php

/**
 * Program Page - MTS Anwarul Hidayah
 */

require_once 'db.php';

// Get data from database
try {
    $programs = getAllData('programs');
    $news = getAllData('news');
} catch (Exception $e) {
    $programs = [];
    $news = [];
}

// Fallback data if database is empty
if (empty($programs)) {
    $programs = [
        ['id' => 1, 'title' => 'Program Tahfidz', 'description' => 'Target hafalan juz 30 dan surat-surat pilihan setiap tahun.', 'image' => 'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
        ['id' => 2, 'title' => 'Lab Komputer', 'description' => 'Fasilitas IT modern untuk learntambahkan pembelajaran digital.', 'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
        ['id' => 3, 'title' => 'Lingkungan Aman', 'description' => 'Area sekolah yang asri, aman, dan jauh dari kebisingan.', 'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80']
    ];
}

if (empty($news)) {
    $news = [
        ['id' => 1, 'title' => 'Pelepasan siswa/i mts anwarul hidayah ttahun ajran 2024-2025', 'description' => 'Potret kebersamaan dalam acara pelepasan tahun ajaran.', 'date' => '29 April 2026', 'image' => 'https://i.ibb.co.com/fzP2Tdhj/Cuplikan-layar-2026-04-29-160934.png'],
        ['id' => 2, 'title' => 'Upacara mempringati hari kemerdekaan indonesia 2025', 'description' => 'Semangat patriotisme civitas akademika dalam memperingati HUT RI.', 'date' => '17 Agustus 2025', 'image' => 'https://i.ibb.co.com/8LkpXtVn/Cuplikan-layar-2026-04-29-170149.png'],
        ['id' => 3, 'title' => 'Kegiatan peraka(perkemahan rabu kamis) MI&MTS tahun 2026 tanggal 13 februari', 'description' => 'Membangun karakter dan kemandirian siswa melalui perkemahan pramuka (13 Februari 2026).', 'date' => '13 Februari 2026', 'image' => 'https://i.ibb.co.com/dhbhKxk/Gemini-Generated-Image-uu041muu041muu04.png']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program - MTS Anwarul Hidayah</title>
    <meta property="og:image" content="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1200&q=80">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-dark: #1b5e20;
            --accent: #ffc107;
        }

        img {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            filter: contrast(1.02) saturate(1.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        .hero-section {
            background: linear-gradient(rgba(26, 89, 40, 0.4), rgba(13, 48, 21, 0.4)), url('https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1920&q=80') no-repeat center/cover;
            min-height: 45vh;
            padding: 130px 0 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(255, 193, 7, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            color: white;
            animation: fadeInUp 0.8s ease-out;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5);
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

        .program-section {
            padding: 70px 0;
            background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
            margin: 10px auto 0;
        }

        .program-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .program-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.18);
        }

        .program-card .image-wrapper {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .program-card .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .program-card:hover .image-wrapper img {
            transform: scale(1.12);
        }

        .program-card .icon-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 70px;
            height: 70px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .program-card:hover .icon-overlay {
            transform: translate(-50%, -50%) scale(1);
        }

        .program-card .icon-overlay i {
            font-size: 1.8rem;
            color: var(--primary-color);
        }

        .program-card .card-body {
            padding: 22px;
        }

        .program-card .card-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .program-card .card-text {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .program-card .learn-more {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            margin-top: 12px;
            transition: all 0.3s ease;
        }

        .program-card .learn-more:hover {
            transform: translateX(5px);
        }

        .program-card .learn-more i {
            margin-left: 8px;
        }

        .stats-section {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 50px 0;
        }

        .stat-item {
            text-align: center;
            color: white;
        }

        .stat-item .stat-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.5rem;
        }

        .stat-item .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .stat-item .stat-label {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .news-section {
            padding: 70px 0;
            background: white;
        }

        .news-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.07);
            height: 100%;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
        }

        .news-card img {
            height: 180px;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .news-card:hover img {
            transform: scale(1.1);
        }

        .news-card .card-body {
            padding: 18px;
        }

        .news-card .card-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 8px;
        }

        .news-card .card-text {
            color: #666;
            font-size: 0.85rem;
        }

        .news-card .date {
            color: #999;
            font-size: 0.75rem;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 70px 0;
        }

        .cta-content {
            text-align: center;
            color: white;
        }

        .cta-content h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
        }

        .cta-content p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }

        .btn-cta {
            background: var(--accent);
            color: #333;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(255, 193, 7, 0.4);
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 193, 7, 0.5);
            background: #ffca28;
            color: #333;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            padding: 12px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.2rem;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            padding: 8px 12px !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color) !important;
        }

        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0 15px;
        }

        footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: var(--accent);
        }

        footer .social-icons a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 4px;
            transition: all 0.3s ease;
        }

        footer .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .stat-item .stat-number {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="https://i.ibb.co.com/PsQXp1yq/Cuplikan-layar-2026-04-29-170801.png" alt="MTS Anwarul Hidayah Logo" style="height: 40px; margin-right: 10px;">MTS Anwarul Hidayah
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link active" href="program.php">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="ekstrakurikuler.php">Ekstrakurikuler</a></li>
                    <li class="nav-item"><a class="nav-link" href="guru.php">Guru</a></li>
                    <li class="nav-item"><a class="nav-link" href="lokasi.php">Lokasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center hero-content">
            <h1 class="hero-title">Program Unggulan</h1>
            <p class="hero-subtitle mx-auto">Membentuk generasi Qur'ani yang cerdas, berakhlak mulia, dan siap menghadapi tantangan global dengan keunggulan akademik dan spiritual.</p>
        </div>
    </section>

    <!-- Program Section -->
    <section class="program-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Program Pendidikan</h2>
                <p class="text-muted mt-3">Berbagai program terbaik untuk mengembangkan potensi siswa</p>
            </div>

            <div class="row g-4">
                <?php foreach ($programs as $program): ?>
                    <div class="col-md-4">
                        <a href="detail_program.php?id=<?php echo $program['id']; ?>" class="text-decoration-none">
                            <div class="program-card">
                                <div class="image-wrapper">
                                    <img src="<?php echo htmlspecialchars($program['image'] ?? 'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'); ?>" alt="<?php echo htmlspecialchars($program['title']); ?>">
                                    <div class="icon-overlay">
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($program['description']); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="news-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Berita Terbaru</h2>
                <p class="text-muted mt-3">Informasi terkini dari MTS Anwarul Hidayah</p>
            </div>

            <div class="row g-4">
                <?php foreach ($news as $item): ?>
                    <div class="col-md-4">
                        <a href="detail_berita.php?id=<?php echo $item['id']; ?>" class="text-decoration-none">
                            <div class="news-card">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <span class="date"><i class="far fa-calendar-alt me-1"></i><?php echo htmlspecialchars($item['date']); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Tentang Kami</h5>
                    <p class="text-muted">MTS Anwarul Hidayah adalah sekolah menengah pertama yang berkomitmen membentuk generasi Qur'ani yang cerdas, kreatif, dan berakhlak mulia.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php">Beranda</a></li>
                        <li class="mb-2"><a href="tentang.php">Tentang</a></li>
                        <li class="mb-2"><a href="program.php">Program</a></li>
                        <li class="mb-2"><a href="lokasi.php">Lokasi</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Hubungi Kami</h5>
                    <p class="text-muted">
                        <i class="fas fa-map-marker-alt me-2"></i>Jl. Kp. Laladon Kadoya, RT.01 Rw05<br>
                        <i class="fas fa-phone me-2"></i>+62 857-7068-8658<br>
                        <i class="fas fa-envelope me-2"></i>info@mtsanwarulhidayah.sch.id
                    </p>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <div class="social-icons mb-3">
                    <a href="https://www.instagram.com/anwarulhidayahciomas/" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/6285770688658" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
                <p class="mb-0">&copy; 2026 MTS Anwarul Hidayah. All Rights Reserved.</p>
                <a href="login.php" class="text-muted small"><i class="fas fa-cog me-1"></i>Admin Login</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>