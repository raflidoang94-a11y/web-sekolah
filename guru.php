<?php

/**
 * Guru Page - MTS Anwarul Hidayah
 */

require_once 'db.php';

// Get data from database
try {
    $teachers = getAllData('teachers');
} catch (Exception $e) {
    $teachers = [];
}

// Fallback data if database is empty
if (empty($teachers)) {
    $teachers = [
        ['id' => 1, 'name' => 'Dr. Ahmad Hidayat, S.Pd.I.', 'subject' => 'Kepala Sekolah', 'image' => 'https://i.ibb.co.com/Q3d8vm1n/Gemini-Generated-Image-tzx8chtzx8chtzx8.png'],
        ['id' => 2, 'name' => 'Ibu Siti Aminah, S.Pd.', 'subject' => 'Bahasa Indonesia', 'image' => 'https://via.placeholder.com/300x400'],
        ['id' => 3, 'name' => 'Ust. Muhammad Rahman', 'subject' => 'Agama Islam', 'image' => 'https://via.placeholder.com/300x400']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru - MTS Anwarul Hidayah</title>
    <meta property="og:image" content="https://i.ibb.co.com/cSfwF070/Whats-App-Image-2026-04-25-at-18-04-22.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary-color: #2e7d32;
            --accent-color: #ffc107;
        }

        img {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            filter: contrast(1.02) saturate(1.05);
        }

        .hero {
            position: relative;
            overflow: hidden;
        }

        /* Efek lengkungan di bawah hero */
        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: white;
            clip-path: polygon(0 100%, 100% 100%, 100% 0);
        }

        .teacher-section {
            background: linear-gradient(180deg, #ffffff 0%, #f1f8e9 100%);
            padding-bottom: 100px;
        }

        .teacher-card {
            border-top: 5px solid var(--primary-color) !important;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .teacher-card:hover {
            transform: translateY(-15px);
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
            margin: 15px auto 0;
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
                    <li class="nav-item"><a class="nav-link" href="program.php">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="ekstrakurikuler.php">Ekstrakurikuler</a></li>
                    <li class="nav-item"><a class="nav-link" href="guru.php">Guru</a></li>
                    <li class="nav-item"><a class="nav-link" href="lokasi.php">Lokasi</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(rgba(26, 89, 40, 0.4), rgba(13, 48, 21, 0.4)), url('https://i.ibb.co.com/B5yCkSd7/Whats-App-Image-2026-04-25-at-18-04-22.jpg') no-repeat center/cover; padding: 150px 0 80px; color: white;">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Tenaga Pendidik</h1>
            <p class="lead mb-0" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">Mendidik dengan Hati untuk Generasi Qur'ani</p>
        </div>
    </section>

    <!-- Karakter Pengajar Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-3">
                        <i class="fas fa-certificate fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold">Kompeten</h5>
                        <p class="text-muted small">Lulusan universitas ternama dengan sertifikasi pendidik profesional.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <i class="fas fa-heart fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold">Berakhlak</h5>
                        <p class="text-muted small">Menjadi teladan dalam adab dan ibadah harian bagi seluruh siswa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <i class="fas fa-lightbulb fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold">Inovatif</h5>
                        <p class="text-muted small">Menerapkan metode pembelajaran kreatif dan berbasis teknologi digital.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <hr class="container opacity-25">

    <!-- Teachers Grid -->
    <section class="teacher-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold text-success">Kenali Pendidik Kami</h2>
                <p class="text-muted mt-3">Membimbing dengan ikhlas, mendidik dengan tulus.</p>
            </div>
            <div class="row g-4">
                <?php foreach ($teachers as $teacher): ?>
                    <div class="col-md-3">
                        <div class="card teacher-card border-0 shadow text-center h-100">
                            <div style="overflow: hidden;">
                                <img src="<?php echo htmlspecialchars($teacher['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($teacher['name']); ?>" style="height: 320px; object-fit: cover;">
                            </div>
                            <div class="card-body">
                                <h5 class="fw-bold text-success mb-1" style="font-size: 1.1rem;"><?php echo htmlspecialchars($teacher['name']); ?></h5>
                                <p class="text-muted mb-3" style="font-size: 0.9rem;"><?php echo htmlspecialchars($teacher['subject']); ?></p>
                                <div class="d-flex justify-content-center gap-2 opacity-50">
                                    <a href="#" class="text-success"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="text-success"><i class="fab fa-instagram"></i></a>
                                    <a href="#" class="text-success"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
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