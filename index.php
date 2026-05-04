<?php

/**
 * Index Page - MTS Anwarul Hidayah
 */

require_once 'db.php';

// Get data from database
try {
    $news = getAllData('news');
} catch (Exception $e) {
    $news = [];
}

// Fallback data if database is empty or not connected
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
    <title>MTS Anwarul Hidayah - Unggul & Islami</title>
    <meta property="og:image" content="https://i.ibb.co.com/PzNCM9F6/Whats-App-Image-2026-04-29-at-16-15-29.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="https://via.placeholder.com/32">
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
            background: linear-gradient(rgba(26, 89, 40, 0.4), rgba(13, 48, 21, 0.4)), url('https://i.ibb.co.com/PzNCM9F6/Whats-App-Image-2026-04-29-at-16-15-29.jpg') no-repeat center/cover;
            min-height: 100vh;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            animation: fadeInUp 0.8s ease-out;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin: 20px 0 30px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.3);
        }

        .btn-hero {
            background: var(--accent);
            color: #333;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(255, 193, 7, 0.4);
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 193, 7, 0.5);
            background: #ffca28;
            color: #333;
        }

        .btn-hero-outline {
            background: transparent;
            color: white;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: 2px solid white;
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease-out 0.5s both;
        }

        .btn-hero-outline:hover {
            background: white;
            color: var(--primary-color);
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

        .hero-image {
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }

        .sambutan-section {
            padding: 80px 0;
            background: white;
        }

        .sambutan-img {
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .quote-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 5px solid var(--primary-color);
            padding: 30px;
            border-radius: 0 20px 20px 0;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            font-style: italic;
        }

        .author-name {
            font-weight: 700;
            color: var(--primary-color);
            margin-top: 15px;
        }

        .berita-section {
            padding: 80px 0;
            background: white;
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

        .berita-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .berita-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .berita-card img {
            height: 200px;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .berita-card:hover img {
            transform: scale(1.1);
        }

        .berita-card .card-body {
            padding: 20px;
        }

        .berita-card .card-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .berita-card .card-text {
            color: #666;
            font-size: 0.9rem;
        }

        .berita-card .date {
            color: #999;
            font-size: 0.8rem;
        }

        .cta-section {
            background: linear-gradient(rgba(26, 89, 40, 0.9), rgba(13, 48, 21, 0.9)), url('https://images.unsplash.com/photo-1523050853064-803565436475?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            padding: 100px 0;
        }

        .cta-content {
            text-align: center;
            color: white;
        }

        .cta-content h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .btn-cta {
            background: var(--accent);
            color: #333;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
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
            padding: 8px 15px !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color) !important;
        }

        footer {
            background: #1a1a1a;
            color: white;
            padding: 50px 0 20px;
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
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        footer .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-section {
                min-height: auto;
                padding: 100px 0 60px;
            }

            .hero-image {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body data-bs-spy="scroll" data-bs-target=".navbar">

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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="program.php">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="ekstrakurikuler.php">Ekstrakurikuler</a></li>
                    <li class="nav-item"><a class="nav-link" href="guru.php">Guru</a></li>
                    <li class="nav-item"><a class="nav-link" href="lokasi.php">Lokasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <h1 class="hero-title">Membentuk Generasi Qur'ani & Berwawasan Global</h1>
                    <p class="hero-subtitle">Pendidikan Berbasis Adab, Ilmu, dan Amal di MTS Anwarul Hidayah</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="tentang.php" class="btn btn-hero">Jelajahi Madrasah</a>
                        <a href="lokasi.php" class="btn btn-hero-outline">Kontak Kami</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="https://i.ibb.co.com/PzNCM9F6/Whats-App-Image-2026-04-29-at-16-15-29.jpg" alt="MTS Anwarul Hidayah" class="img-fluid hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Kepala Sekolah -->
    <section class="sambutan-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">Sambutan Kepala Sekolah</h2>
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <img src="https://i.ibb.co.com/Q3d8vm1n/Gemini-Generated-Image-tzx8chtzx8chtzx8.png" alt="Kepala Sekolah" class="sambutan-img" style="width: 280px; height: 350px; object-fit: cover;">
                </div>
                <div class="col-md-8">
                    <div class="quote-box">
                        "Assalamu'alaikum Warahmatullahi Wabarakatuh. Selamat datang di MTS Anwarul Hidayah, tempat di mana pendidikan bertemu dengan nilai-nilai islami. Kami berkomitmen untuk membentuk generasi muda yang tidak hanya cerdas secara akademik, tetapi juga berakhlak mulia dan siap menghadapi tantangan global."
                        <div class="author-name">- Dr. Ahmad Hidayat, S.Pd.I.<br>Kepala Sekolah MTS Anwarul Hidayah</div>
                        <div class="author-name">- Enja Sopian<br>Kepala Sekolah MTS Anwarul Hidayah</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="berita-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Berita Terbaru</h2>
                <p class="text-muted mt-3">Informasi terkini dari MTS Anwarul Hidayah</p>
            </div>
            <div class="row g-4">
                <?php foreach ($news as $item): ?>
                    <div class="col-md-4">
                        <a href="detail_berita.php?id=<?php echo $item['id']; ?>" class="text-decoration-none text-dark">
                            <div class="card h-100 border-0 shadow-lg berita-card">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top w-100" alt="<?php echo htmlspecialchars($item['title']); ?>" style="height: 220px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title text-success fw-bold mb-2"><?php echo htmlspecialchars($item['title']); ?></h5>
                                    <p class="card-text text-muted mb-3" style="font-size: 0.9rem; line-height: 1.6;"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="pt-3 border-top">
                                        <small class="date"><i class="far fa-calendar-alt me-1"></i><?php echo htmlspecialchars($item['date']); ?></small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <div class="mb-4">
                <a href="https://www.instagram.com/anwarulhidayahciomas/" class="text-white me-3" target="_blank"><i class="fab fa-instagram fa-2x"></i></a>
                <a href="https://wa.me/6285770688658" class="text-white me-3" target="_blank"><i class="fab fa-whatsapp fa-2x"></i></a>
            </div>
            <p class="mb-0">&copy; 2026 MTS Anwarul Hidayah. All Rights Reserved.</p>
            <small class="text-muted">Jl. Kp. Laladon Kadoya, RT.01 Rw05/RW.5, Parakan, Kec. Ciomas, Kabupaten Bogor, Jawa Barat 16610</small>
            <div class="mt-2">
                <a href="login.php" class="text-white-50 small text-decoration-none"><i class="fas fa-cog me-1"></i>Admin Login</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>