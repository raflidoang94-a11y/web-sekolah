<?php

/**
 * Database Connection File
 * MTS Anwarul Hidayah Website
 */

// Konfigurasi Database - SESUAIKAN DENGAN SETTING XAMPP ANDA
$db_host = 'localhost';
$db_name = 'mts_anwarul_hidayah';
$db_user = 'root';
$db_pass = ''; // Default XAMPP password kosong

$db_connected = false;
$pdo = null;

// Try to connect to database
try {
    $pdo = new PDO("mysql:host={$db_host};charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$db_name}");
    $pdo->exec("USE {$db_name}");

    $db_connected = true;

    // Check if tables exist
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($tables)) {
        initializeDatabase($pdo);
    } else {
        // Memastikan data eskul selalu diperbarui dengan gambar terbaru
        insertDefaultData($pdo);
    }
} catch (PDOException $e) {
    // Database connection failed - continue without database
    $db_connected = false;
    error_log("Database connection failed: " . $e->getMessage());
}

/**
 * Initialize Database Tables
 */
function initializeDatabase($pdo)
{
    try {
        // Create users table for admin login
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            nama_lengkap VARCHAR(100) NOT NULL,
            role ENUM('admin', 'user') DEFAULT 'admin',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create news table
        $pdo->exec("CREATE TABLE IF NOT EXISTS news (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            date VARCHAR(50),
            image VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create teachers table
        $pdo->exec("CREATE TABLE IF NOT EXISTS teachers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            subject VARCHAR(100),
            image VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create programs table
        $pdo->exec("CREATE TABLE IF NOT EXISTS programs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            image VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create extracurricular table
        $pdo->exec("CREATE TABLE IF NOT EXISTS extracurricular (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            image VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Insert default admin
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
            $stmt->execute(['admin', $hashed_password, 'Administrator', 'admin']);
        }

        // Insert default data
        insertDefaultData($pdo);
    } catch (Exception $e) {
        error_log("Failed to initialize database: " . $e->getMessage());
    }
}

/**
 * Insert Default Data
 */
function insertDefaultData($pdo)
{
    try {
        // Insert default news
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM news");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $news = [
                ['Pelepasan siswa/i mts anwarul hidayah ttahun ajran 2024-2025', 'Potret kebersamaan dalam acara pelepasan tahun ajaran.', '29 April 2026', 'https://i.ibb.co.com/fzP2Tdhj/Cuplikan-layar-2026-04-29-160934.png'],
                ['Upacara mempringati hari kemerdekaan indonesia 2025', 'Semangat patriotisme civitas akademika dalam memperingati HUT RI.', '17 Agustus 2025', 'https://i.ibb.co.com/8LkpXtVn/Cuplikan-layar-2026-04-29-170149.png'],
                ['Kegiatan peraka(perkemahan rabu kamis) MI&MTS tahun 2026 tanggal 13 februari', 'Membangun karakter dan kemandirian siswa melalui perkemahan pramuka (13 Februari 2026).', '13 Februari 2026', 'https://i.ibb.co.com/dhbhKxk/Gemini-Generated-Image-uu041muu041muu04.png']
            ];
            $stmt = $pdo->prepare("INSERT INTO news (title, description, date, image) VALUES (?, ?, ?, ?)");
            foreach ($news as $n) {
                $stmt->execute($n);
            }
        }

        // Insert default teachers
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM teachers");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $teachers = [
                ['Dr. Ahmad Hidayat, S.Pd.I.', 'Kepala Sekolah', 'https://i.ibb.co.com/Q3d8vm1n/Gemini-Generated-Image-tzx8chtzx8chtzx8.png'],
                ['Ust. Muhammad Rahman', 'Guru Agama', 'https://via.placeholder.com/300x400?text=Guru+Agama'],
                ['Ibu Siti Aminah, S.Pd.', 'Guru Bahasa Indonesia', 'https://via.placeholder.com/300x400?text=Guru+Indonesia']
            ];
            $stmt = $pdo->prepare("INSERT INTO teachers (name, subject, image) VALUES (?, ?, ?)");
            foreach ($teachers as $t) {
                $stmt->execute($t);
            }
        } else {
            // Update principal image if table already has data
            $pdo->exec("UPDATE teachers SET image = 'https://i.ibb.co.com/Q3d8vm1n/Gemini-Generated-Image-tzx8chtzx8chtzx8.png' WHERE subject = 'Kepala Sekolah' OR name LIKE '%Ahmad Hidayat%'");
        }

        // Insert default programs
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM programs");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $programs = [
                ['Program Tahfidz', 'Target hafalan juz 30 dan surat-surat pilihan setiap tahun.', 'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                ['Lab Komputer', 'Fasilitas IT modern untuk menunjang pembelajaran digital.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                ['Lingkungan Aman', 'Area sekolah yang asri, aman, dan jauh dari kebisingan.', 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80']
            ];
            $stmt = $pdo->prepare("INSERT INTO programs (title, description, image) VALUES (?, ?, ?)");
            foreach ($programs as $p) {
                $stmt->execute($p);
            }
        }

        // Insert default extracurricular
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM extracurricular");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $extracurricular = [
                ['Futsal', 'Mengembangkan bakat olahraga dan kerjasama tim.', 'https://i.ibb.co.com/S70ZyxW0/Cuplikan-layar-2026-04-29-161715.png'],
                ['Pramuka', 'Membentuk karakter mandiri dan disiplin.', 'https://i.ibb.co.com/C5NNqKW3/Cuplikan-layar-2026-04-29-160119.png'],
                ['Paskibra', 'Melatih kedisiplinan, ketegasan, dan jiwa kepemimpinan.', 'https://i.ibb.co.com/v4SQpNf8/Cuplikan-layar-2026-04-29-160637.png']
            ];
            $stmt = $pdo->prepare("INSERT INTO extracurricular (title, description, image) VALUES (?, ?, ?)");
            foreach ($extracurricular as $e) {
                $stmt->execute($e);
            }
        } else {
            // Ubah 'Tari Tradisional' menjadi 'Paskibra' jika masih ada di database
            $pdo->exec("UPDATE extracurricular SET title = 'Paskibra', description = 'Melatih kedisiplinan, ketegasan, dan jiwa kepemimpinan.', image = 'https://i.ibb.co.com/v4SQpNf8/Cuplikan-layar-2026-04-29-160637.png' WHERE title LIKE '%Tari%'");

            // Update existing images if they are already there
            $updates = [
                ['https://i.ibb.co.com/S70ZyxW0/Cuplikan-layar-2026-04-29-161715.png', 'Futsal'],
                ['https://i.ibb.co.com/C5NNqKW3/Cuplikan-layar-2026-04-29-160119.png', 'Pramuka'],
                ['https://i.ibb.co.com/v4SQpNf8/Cuplikan-layar-2026-04-29-160637.png', 'Paskibra']
            ];
            $updateStmt = $pdo->prepare("UPDATE extracurricular SET image = ? WHERE title = ?");
            foreach ($updates as $u) {
                $updateStmt->execute($u);
            }
        }
    } catch (Exception $e) {
        error_log("Failed to insert default data: " . $e->getMessage());
    }
}

/**
 * Helper function to authenticate user
 */
function authenticateUser($username, $password)
{
    global $pdo, $db_connected;

    if (!$db_connected || !$pdo) {
        return false;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
    } catch (Exception $e) {
        error_log("Auth error: " . $e->getMessage());
    }
    return false;
}

/**
 * Get all data from a table
 */
function getAllData($type)
{
    global $pdo, $db_connected;

    $allowedTypes = ['news', 'teachers', 'programs', 'extracurricular'];

    if (!$db_connected || !$pdo || !in_array($type, $allowedTypes)) {
        return [];
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM {$type} ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get data error: " . $e->getMessage());
        return [];
    }
}
