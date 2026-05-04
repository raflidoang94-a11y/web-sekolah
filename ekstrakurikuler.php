<?php

/**
 * Ekstrakurikuler Page - MTS Anwarul Hidayah
 */

require_once 'db.php';

// Get data from database
try {
    $extracurriculars = getAllData('extracurricular');
} catch (Exception $e) {
    $extracurriculars = [];
}

// Fallback data if database is empty
if (empty($extracurriculars)) {
    $extracurriculars = [
        ['id' => 1, 'title' => 'Futsal', 'description' => 'Mengembangkan bakat olahraga dan kerjasama tim.', 'image' => 'https://i.ibb.co.com/S70ZyxW0/Cuplikan-layar-2026-04-29-161715.png'],
        ['id' => 2, 'title' => 'Pramuka', 'description' => 'Membentuk karakter mandiri dan disiplin.', 'image' => 'https://i.ibb.co.com/C5NNqKW3/Cuplikan-layar-2026-04-29-160119.png'],
        ['id' => 3, 'title' => 'Paskibra', 'description' => 'Melatih kedisiplinan, ketegasan, dan jiwa kepemimpinan.', 'image' => 'https://i.ibb.co.com/v4SQpNf8/Cuplikan-layar-2026-04-29-160637.png']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekstrakurikuler - MTS Anwarul Hidayah</title>
    <meta property="og:image" content="https://i.ibb.co.com/C5NNqKW3/Cuplikan-layar-2026-04-29-160119.png">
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
    <section class="hero" style="background: linear-gradient(rgba(26, 89, 40, 0.4), rgba(13, 48, 21, 0.4)), url('https://i.ibb.co.com/C5NNqKW3/Cuplikan-layar-2026-04-29-160119.png') no-repeat center/cover; padding: 150px 0 80px; color: white;">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Ekstrakurikuler</h1>
            <p class="lead mb-0" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">Wadah Kreativitas dan Pengembangan Potensi Siswa</p>
        </div>
    </section>

    <!-- Ekskul Grid Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-success">Daftar Ekstrakurikuler</h2>
                <p class="text-muted">Wadah kreativitas dan pengembangan potensi diri siswa di MTS Anwarul Hidayah</p>
            </div>
            <div class="row g-4">
                <?php foreach ($extracurriculars as $ekskul): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow">
                            <img src="<?php echo htmlspecialchars($ekskul['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($ekskul['title']); ?>" style="height: 260px; object-fit: cover; border-bottom: 5px solid var(--primary-color); background-color: #f0f0f0;">
                            <div class="card-body">
                                <h4 class="card-title text-success fw-bold mb-3"><?php echo htmlspecialchars($ekskul['title']); ?></h4>
                                <p class="card-text text-muted"><?php echo htmlspecialchars($ekskul['description']); ?></p>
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