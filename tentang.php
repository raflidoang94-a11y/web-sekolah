<?php

/**
 * Tentang Page - MTS Anwarul Hidayah
 */

require_once 'db.php';

// Get data from database
try {
    $programs = getAllData('programs');
    $teachers = getAllData('teachers');
} catch (Exception $e) {
    $programs = [];
    $teachers = [];
}

// Fallback data if database is empty
if (empty($programs)) {
    $programs = [
        ['id' => 1, 'title' => 'Program Tahfidz', 'description' => 'Target hafalan juz 30 dan surat-surat pilihan setiap tahun.', 'image' => 'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?auto=format&fit=crop&w=400&q=80'],
        ['id' => 2, 'title' => 'Lab Komputer', 'description' => 'Fasilitas IT modern untuk menampung pembelajaran digital.', 'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=400&q=80'],
        ['id' => 3, 'title' => 'Lingkungan Aman', 'description' => 'Area sekolah yang asri, aman, and kondusif.', 'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - MTS Anwarul Hidayah</title>
    <meta property="og:image" content="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary-color: #2e7d32;
        }

        img {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            filter: contrast(1.02) saturate(1.05);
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
    <section class="hero" style="background: linear-gradient(rgba(26, 89, 40, 0.4), rgba(13, 48, 21, 0.4)), url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=80') no-repeat center/cover; padding: 150px 0 80px; color: white;">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Tentang MTS Anwarul Hidayah</h1>
            <p class="lead mb-0" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">Membangun Generasi Qur'ani yang Unggul dan Berakhlak Mulia</p>
        </div>
    </section>

    <!-- Sejarah Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4" style="color: var(--primary-color);">Sejarah Singkat</h2>
                    <p class="lead">MTS Anwarul Hidayah berdiri sejak tahun 1995 dengan visi menjadi lembaga pendidikan Islam yang unggul dalam akademik dan karakter.</p>
                    <p>Selama lebih dari 25 tahun, kami telah mendidik ribuan siswa untuk menjadi generasi yang tidak hanya cerdas secara intelektual, tetapi juga memiliki akhlak yang baik dan siap menghadapi tantangan global.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80" alt="Gedung Sekolah" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section class="section-padding bg-light-green">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-lg">
                        <div class="card-body">
                            <h4 class="card-title text-success fw-bold mb-3"><i class="fas fa-bullseye me-2"></i>Visi</h4>
                            <p class="card-text">Menjadi lembaga pendidikan Islam yang menghasilkan generasi Qur'ani yang berakhlak mulia, cerdas, dan kompetitif dalam era globalisasi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-lg">
                        <div class="card-body">
                            <h4 class="card-title text-success fw-bold mb-3"><i class="fas fa-tasks me-2"></i>Misi</h4>
                            <ul class="card-text">
                                <li>Menyelenggarakan pendidikan Islam yang berkualitas</li>
                                <li>Membangun karakter Qur'ani pada siswa</li>
                                <li>Mengembangkan potensi akademik dan non-akademik</li>
                                <li>Mempersiapkan siswa untuk melanjutkan kejenjang lebih tinggi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="text-center fw-bold mb-5" style="color: var(--primary-color);">Program Unggulan</h2>
            <div class="row g-4">
                <?php foreach ($programs as $program): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-lg overflow-hidden">
                            <img src="<?php echo htmlspecialchars($program['image'] ?? 'https://via.placeholder.com/400x250'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($program['title']); ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title text-success fw-bold"><?php echo htmlspecialchars($program['title']); ?></h5>
                                <p class="card-text text-muted"><?php echo htmlspecialchars($program['description']); ?></p>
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