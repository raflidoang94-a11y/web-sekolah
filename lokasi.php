<?php

/**
 * Lokasi Page - MTS Anwarul Hidayah
 */

require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi - MTS Anwarul Hidayah</title>
    <meta property="og:image" content="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=1200&q=80">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary-color: #2e7d32;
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
    <section class="hero" style="background: linear-gradient(rgba(26, 89, 40, 0.4), rgba(13, 48, 21, 0.4)), url('https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=1920&q=80') no-repeat center/cover; padding: 150px 0 80px; color: white;">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Lokasi & Kontak</h1>
            <p class="lead mb-0" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">Kunjungi Kami di Ciomas, Bogor</p>
        </div>
    </section>

    <!-- Contact & Map Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <h4 class="fw-bold text-success mb-4">Kontak Kami</h4>
                    <p><i class="fas fa-map-marker-alt text-success me-2"></i> Jl. Kp. Laladon Kadoya, RT.01 Rw05/RW.5, Parakan, Kec. Ciomas, Kabupaten Bogor</p>
                    <p><i class="fas fa-phone text-success me-2"></i> +62 857-7068-8658</p>
                    <p><i class="fas fa-envelope text-success me-2"></i> info@mtsanwarulhidayah.sch.id</p>
                    <hr>
                    <h5 class="fw-bold mb-3">Jam Operasional</h5>
                    <p class="mb-1">Senin - Kamis: 07:00 - 15:00</p>
                    <p class="mb-1">Jumat: 07:00 - 11:30</p>
                    <p>Sabtu - Minggu: Libur</p>
                </div>
                <div class="col-md-7">
                    <div class="ratio ratio-16x9 shadow rounded overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.267323363065!2d106.7582!3d-6.6133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMzYnNDcuOSJTIDEwNsKwNDUnMjkuNSJF!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-padding text-white position-relative overflow-hidden" style="padding: 100px 0; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1523050853064-803565436475?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Bergabunglah dengan MTS Anwarul Hidayah</h2>
            <p class="lead mb-4">Wujudkan pendidikan terbaik untuk buah hati Anda</p>
            <a href="lokasi.php" class="btn btn-warning btn-lg px-5">Hubungi Kami</a>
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