 <?php
/**
 * Admin Page - MTS Anwarul Hidayah
 * Enhanced Admin Panel with Modern UI
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

// Get data from database
try {
    $news = getAllData('news');
    $teachers = getAllData('teachers');
    $programs = getAllData('programs');
    $extracurricular = getAllData('extracurricular');
} catch (Exception $e) {
    $news = [];
    $teachers = [];
    $programs = [];
    $extracurricular = [];
}

// Count data for statistics
$newsCount = count($news);
$teachersCount = count($teachers);
$programsCount = count($programs);
$extracurricularCount = count($extracurricular);
$totalItems = $newsCount + $teachersCount + $programsCount + $extracurricularCount;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - MTS Anwarul Hidayah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary-color: #1a5928;
            --primary-light: #2e7d32;
            --primary-dark: #0d3317;
            --accent-color: #f4b400;
            --accent-light: #ffc107;
            --gradient-primary: linear-gradient(135deg, #1a5928 0%, #2e7d32 50%, #4caf50 100%);
            --gradient-accent: linear-gradient(135deg, #f4b400 0%, #ff9800 100%);
            --gradient-card: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
            --shadow-soft: 0 10px 40px rgba(0,0,0,0.08);
            --shadow-hover: 0 20px 60px rgba(0,0,0,0.15);
            --border-radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); 
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            padding: 20px;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            transition: var(--transition);
        }
        
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            margin-bottom: 30px;
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .sidebar-brand:hover { background: rgba(255,255,255,0.1); }
        .sidebar-brand i { font-size: 2rem; color: var(--accent-color); }
        .sidebar-brand span { font-size: 1.2rem; font-weight: 600; }
        
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li { margin-bottom: 8px; }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 12px;
            transition: var(--transition);
            font-weight: 500;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-menu a i { width: 20px; text-align: center; }
        
        /* Main Content */
        .main-content { margin-left: 260px; padding: 20px; transition: var(--transition); }
        
        /* Header */
        .top-header {
            background: white;
            border-radius: var(--border-radius);
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: var(--shadow-soft);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-header h1 { font-size: 1.5rem; color: var(--primary-color); margin: 0; font-weight: 600; }
        
        .user-info { display: flex; align-items: center; gap: 10px; }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Statistics Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--gradient-primary);
        }
        
        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); }
        
        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card.news .stat-icon { background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); color: #1976d2; }
        .stat-card.teachers .stat-icon { background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); color: #7b1fa2; }
        .stat-card.programs .stat-icon { background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); color: #388e3c; }
        .stat-card.extracurricular .stat-icon { background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); color: #f57c00; }
        
        .stat-card h3 { font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 5px; }
        .stat-card p { color: #666; font-size: 0.9rem; margin: 0; }
        
        /* Content Card */
        .content-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }
        
        .content-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .content-header h2 { font-size: 1.3rem; color: var(--primary-color); margin: 0; font-weight: 600; }
        
        /* Search Box */
        .search-box { position: relative; width: 300px; }
        
        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 2px solid #eee;
            border-radius: 25px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(26, 89, 40, 0.1);
        }
        
        .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; }
        
        /* Tab Navigation */
        .custom-tabs {
            display: flex;
            gap: 5px;
            padding: 0 25px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            overflow-x: auto;
        }
        
        .custom-tab {
            padding: 15px 20px;
            border: none;
            background: none;
            color: #666;
            font-weight: 500;
            cursor: pointer;
            position: relative;
            transition: var(--transition);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .custom-tab::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 3px 3px 0 0;
            transition: var(--transition);
        }
        
        .custom-tab:hover { color: var(--primary-color); }
        .custom-tab.active { color: var(--primary-color); background: white; border-radius: 10px 10px 0 0; }
        .custom-tab.active::after { width: 80%; }
        .custom-tab i { font-size: 1rem; }
        
        .tab-count {
            background: var(--primary-color);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        /* Tab Content */
        .tab-pane-custom { display: none; padding: 25px; animation: fadeIn 0.3s ease; }
        .tab-pane-custom.active { display: block; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Action Buttons */
        .btn-add {
            background: var(--gradient-primary);
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            color: white;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(26, 89, 40, 0.3);
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 89, 40, 0.4);
            color: white;
        }
        
        /* Data Cards Grid */
        .data-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        
        .data-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            position: relative;
        }
        
        .data-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-hover); }
        
        .data-card-image { width: 100%; height: 180px; object-fit: cover; transition: var(--transition); }
        .data-card:hover .data-card-image { transform: scale(1.05); }
        
        .data-card-image-wrapper { overflow: hidden; position: relative; }
        
        .data-card-image-wrapper::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            background: linear-gradient(to top, rgba(0,0,0,0.3), transparent);
        }
        
        .data-card-body { padding: 20px; }
        
        .data-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .data-card-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .data-card-meta { display: flex; justify-content: space-between; align-items: center; color: #999; font-size: 0.8rem; margin-bottom: 15px; }
        
        .data-card-actions { display: flex; gap: 8px; padding-top: 15px; border-top: 1px solid #eee; }
        
        .btn-action {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        
        .btn-edit { background: #fff3e0; color: #f57c00; }
        .btn-edit:hover { background: #ffe0b2; }
        .btn-delete { background: #ffebee; color: #d32f2f; }
        .btn-delete:hover { background: #ffcdd2; }
        
        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; color: #999; }
        .empty-state i { font-size: 4rem; color: #ddd; margin-bottom: 20px; }
        .empty-state h3 { color: #666; margin-bottom: 10px; }
        .empty-state p { margin-bottom: 20px; }
        
        /* Modal Styling */
        .modal-content { border: none; border-radius: var(--border-radius); box-shadow: 0 25px 80px rgba(0,0,0,0.2); }
        
        .modal-header {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 20px 25px;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }
        
        .modal-header .btn-close { filter: invert(1); }
        .modal-body { padding: 25px; }
        
        .modal-footer {
            border: none;
            padding: 15px 25px;
            background: #f8f9fa;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
        }
        
        .form-label { font-weight: 500; color: #333; margin-bottom: 8px; }
        
        .form-control, .form-select {
            border: 2px solid #eee;
            border-radius: 10px;
            padding: 12px 15px;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(26, 89, 40, 0.1);
        }
        
        /* Toast Notification */
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        
        .toast {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            animation: slideInRight 0.3s ease;
        }
        
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .toast.success { border-left: 4px solid #4caf50; }
        .toast.error { border-left: 4px solid #f44336; }
        .toast i { font-size: 1.2rem; }
        .toast.success i { color: #4caf50; }
        .toast.error i { color: #f44336; }
        
        /* Responsive */
        @media (max-width: 1200px) { .stats-container { grid-template-columns: repeat(2, 1fr); } }
        
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block !important; }
        }
        
        @media (max-width: 768px) {
            .stats-container { grid-template-columns: 1fr; }
            .content-header { flex-direction: column; align-items: stretch; }
            .search-box { width: 100%; }
            .data-grid { grid-template-columns: 1fr; }
        }
        
        .mobile-toggle { display: none; background: var(--gradient-primary); border: none; color: white; width: 45px; height: 45px; border-radius: 12px; font-size: 1.2rem; cursor: pointer; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <a href="index.php" class="sidebar-brand">
            <i class="fas fa-school"></i>
            <span>MTS Anwarul<br>Hidayah</span>
        </a>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" data-tab="news"><i class="fas fa-newspaper"></i> Berita</a></li>
            <li><a href="#" data-tab="teachers"><i class="fas fa-chalkboard-teacher"></i> Guru</a></li>
            <li><a href="#" data-tab="programs"><i class="fas fa-graduation-cap"></i> Program</a></li>
            <li><a href="#" data-tab="extracurricular"><i class="fas fa-running"></i> Ekstrakurikuler</a></li>
            <li style="margin-top: 30px;"><a href="index.php"><i class="fas fa-home"></i> Lihat Website</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div style="display: flex; align-items: center; gap: 15px;">
                <button class="mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h1><i class="fas fa-cog me-2"></i>Admin Panel</h1>
            </div>
            <div class="user-info">
                <span>Selamat datang, Admin!</span>
                <div class="user-avatar">A</div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card news">
                <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                <h3><?php echo $newsCount; ?></h3>
                <p>Total Berita</p>
            </div>
            <div class="stat-card teachers">
                <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <h3><?php echo $teachersCount; ?></h3>
                <p>Total Guru</p>
            </div>
            <div class="stat-card programs">
                <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                <h3><?php echo $programsCount; ?></h3>
                <p>Total Program</p>
            </div>
            <div class="stat-card extracurricular">
                <div class="stat-icon"><i class="fas fa-running"></i></div>
                <h3><?php echo $extracurricularCount; ?></h3>
                <p>Total Ekstrakurikuler</p>
            </div>
        </div>

        <!-- Content Card -->
        <div class="content-card">
            <!-- Tab Navigation -->
            <div class="custom-tabs">
                <button class="custom-tab active" data-tab="news">
                    <i class="fas fa-newspaper"></i> Berita <span class="tab-count"><?php echo $newsCount; ?></span>
                </button>
                <button class="custom-tab" data-tab="teachers">
                    <i class="fas fa-chalkboard-teacher"></i> Guru <span class="tab-count"><?php echo $teachersCount; ?></span>
                </button>
                <button class="custom-tab" data-tab="programs">
                    <i class="fas fa-graduation-cap"></i> Program <span class="tab-count"><?php echo $programsCount; ?></span>
                </button>
                <button class="custom-tab" data-tab="extracurricular">
                    <i class="fas fa-running"></i> Ekstrakurikuler <span class="tab-count"><?php echo $extracurricularCount; ?></span>
                </button>
            </div>

            <!-- Tab Content: News -->
            <div class="tab-pane-custom active" id="tab-news">
                <div class="content-header">
                    <h2><i class="fas fa-newspaper me-2"></i>Kelola Berita</h2>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Cari berita..." onkeyup="searchData('news', this.value)">
                        </div>
                        <button class="btn-add" onclick="showModal('news')"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
                </div>
                <?php if (count($news) > 0): ?>
                <div class="data-grid" id="news-grid">
                    <?php foreach ($news as $item): ?>
                    <div class="data-card">
                        <div class="data-card-image-wrapper">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" class="data-card-image" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        </div>
                        <div class="data-card-body">
                            <h5 class="data-card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                            <p class="data-card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="data-card-meta">
                                <span><i class="far fa-calendar me-1"></i><?php echo htmlspecialchars($item['date']); ?></span>
                            </div>
                            <div class="data-card-actions">
                                <button class="btn-action btn-edit" onclick="editData('news', <?php echo $item['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteData('news', <?php echo $item['id']; ?>)"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>Belum Ada Berita</h3>
                    <p>Tambahkan berita pertama Anda untuk menampilkan di website</p>
                    <button class="btn-add" onclick="showModal('news')"><i class="fas fa-plus"></i> Tambah Berita</button>
                </div>
                <?php endif; ?>
            </div>

            <!-- Tab Content: Teachers -->
            <div class="tab-pane-custom" id="tab-teachers">
                <div class="content-header">
                    <h2><i class="fas fa-chalkboard-teacher me-2"></i>Kelola Guru</h2>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Cari guru..." onkeyup="searchData('teachers', this.value)">
                        </div>
                        <button class="btn-add" onclick="showModal('teachers')"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
                </div>
                <?php if (count($teachers) > 0): ?>
                <div class="data-grid" id="teachers-grid">
                    <?php foreach ($teachers as $item): ?>
                    <div class="data-card">
                        <div class="data-card-image-wrapper">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" class="data-card-image" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="data-card-body">
                            <h5 class="data-card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p class="data-card-text"><i class="fas fa-book me-1"></i><?php echo htmlspecialchars($item['subject']); ?></p>
                            <div class="data-card-actions">
                                <button class="btn-action btn-edit" onclick="editData('teachers', <?php echo $item['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteData('teachers', <?php echo $item['id']; ?>)"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h3>Belum Ada Guru</h3>
                    <p>Tambahkan data guru pertama Anda</p>
                    <button class="btn-add" onclick="showModal('teachers')"><i class="fas fa-plus"></i> Tambah Guru</button>
                </div>
                <?php endif; ?>
            </div>

            <!-- Tab Content: Programs -->
            <div class="tab-pane-custom" id="tab-programs">
                <div class="content-header">
                    <h2><i class="fas fa-graduation-cap me-2"></i>Kelola Program</h2>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Cari program..." onkeyup="searchData('programs', this.value)">
                        </div>
                        <button class="btn-add" onclick="showModal('programs')"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
                </div>
                <?php if (count($programs) > 0): ?>
                <div class="data-grid" id="programs-grid">
                    <?php foreach ($programs as $item): ?>
                    <div class="data-card">
                        <div class="data-card-image-wrapper">
                            <img src="<?php echo htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/400x200'); ?>" class="data-card-image" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        </div>
                        <div class="data-card-body">
                            <h5 class="data-card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                            <p class="data-card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="data-card-actions">
                                <button class="btn-action btn-edit" onclick="editData('programs', <?php echo $item['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteData('programs', <?php echo $item['id']; ?>)"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Belum Ada Program</h3>
                    <p>Tambahkan program pendidikan pertama Anda</p>
                    <button class="btn-add" onclick="showModal('programs')"><i class="fas fa-plus"></i> Tambah Program</button>
                </div>
                <?php endif; ?>
            </div>

            <!-- Tab Content: Extracurricular -->
            <div class="tab-pane-custom" id="tab-extracurricular">
                <div class="content-header">
                    <h2><i class="fas fa-running me-2"></i>Kelola Ekstrakurikuler</h2>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Cari ekstrakurikuler..." onkeyup="searchData('extracurricular', this.value)">
                        </div>
                        <button class="btn-add" onclick="showModal('extracurricular')"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
                </div>
                <?php if (count($extracurricular) > 0): ?>
                <div class="data-grid" id="extracurricular-grid">
                    <?php foreach ($extracurricular as $item): ?>
                    <div class="data-card">
                        <div class="data-card-image-wrapper">
                            <img src="<?php echo htmlspecialchars($item['image'] ?? 'https://via.placeholder.com/400x200'); ?>" class="data-card-image" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        </div>
                        <div class="data-card-body">
                            <h5 class="data-card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                            <p class="data-card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="data-card-actions">
                                <button class="btn-action btn-edit" onclick="editData('extracurricular', <?php echo $item['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteData('extracurricular', <?php echo $item['id']; ?>)"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-running"></i>
                    <h3>Belum Ada Ekstrakurikuler</h3>
                    <p>Tambahkan ekstrakurikuler pertama Anda</p>
                    <button class="btn-add" onclick="showModal('extracurricular')"><i class="fas fa-plus"></i> Tambah Ekstrakurikuler</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="dataModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><i class="fas fa-plus-circle me-2"></i>Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="dataForm">
                        <input type="hidden" id="dataId">
                        <input type="hidden" id="dataType">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul/Nama</label>
                            <input type="text" class="form-control" id="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3" id="subjectField" style="display: none;">
                            <label for="subject" class="form-label">Mata Pelajaran/Jabatan</label>
                            <input type="text" class="form-control" id="subject">
                        </div>
                        <div class="mb-3" id="dateField" style="display: none;">
                            <label for="date" class="form-label">Tanggal</label>
                            <input type="text" class="form-control" id="date" placeholder="15 Oktober 2023">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <div class="d-flex gap-3 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="imageType" id="imageTypeUrl" value="url" checked onchange="toggleImageInput()">
                                    <label class="form-check-label" for="imageTypeUrl">URL</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="imageType" id="imageTypeFile" value="file" onchange="toggleImageInput()">
                                    <label class="form-check-label" for="imageTypeFile">Upload File</label>
                                </div>
                            </div>
                            <input type="url" class="form-control" id="image" placeholder="https://...">
                            <input type="file" class="form-control" id="imageFile" accept="image/*" style="display: none;" onchange="previewImage(this)">
                            <div id="imagePreview" class="mt-2" style="display: none;">
                                <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                            </div>
                            <div id="uploadProgress" class="progress mt-2" style="display: none;">
                                <div class="progress-bar" role="progressbar" style="width: 0%">Mengupload...</div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" style="background: var(--gradient-primary); border: none; padding: 10px 25px; border-radius: 25px;" onclick="saveData()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentData = {
            news: [],
            teachers: [],
            programs: [],
            extracurricular: []
        };

        // Load all data from PHP (server-side rendered)
        // The data is already rendered in the HTML, so we parse it
        function initializeData() {
            // Parse news data
            const newsGrid = document.getElementById('news-grid');
            if (newsGrid) {
                const newsCards = newsGrid.querySelectorAll('.data-card');
                currentData.news = Array.from(newsCards).map(card => {
                    const title = card.querySelector('.data-card-title')?.textContent || '';
                    const desc = card.querySelector('.data-card-text')?.textContent || '';
                    const date = card.querySelector('.data-card-meta span')?.textContent || '';
                    const img = card.querySelector('.data-card-image')?.src || '';
                    const editBtn = card.querySelector('.btn-edit');
                    const deleteBtn = card.querySelector('.btn-delete');
                    const id = editBtn ? editBtn.getAttribute('onclick').match(/\d+/)?.[0] : null;
                    return {
                        id: id,
                        title: title,
                        description: desc,
                        date: date,
                        image: img
                    };
                });
            }

            // Parse teachers data
            const teachersGrid = document.getElementById('teachers-grid');
            if (teachersGrid) {
                const teacherCards = teachersGrid.querySelectorAll('.data-card');
                currentData.teachers = Array.from(teacherCards).map(card => {
                    const title = card.querySelector('.data-card-title')?.textContent || '';
                    const subject = card.querySelector('.data-card-text')?.textContent || '';
                    const img = card.querySelector('.data-card-image')?.src || '';
                    const editBtn = card.querySelector('.btn-edit');
                    const deleteBtn = card.querySelector('.btn-delete');
                    const id = editBtn ? editBtn.getAttribute('onclick').match(/\d+/)?.[0] : null;
                    return {
                        id: id,
                        name: title,
                        subject: subject.replace(' ', ''),
                        image: img
                    };
                });
            }

            // Parse programs data
            const programsGrid = document.getElementById('programs-grid');
            if (programsGrid) {
                const programCards = programsGrid.querySelectorAll('.data-card');
                currentData.programs = Array.from(programCards).map(card => {
                    const title = card.querySelector('.data-card-title')?.textContent || '';
                    const desc = card.querySelector('.data-card-text')?.textContent || '';
                    const img = card.querySelector('.data-card-image')?.src || '';
                    const editBtn = card.querySelector('.btn-edit');
                    const id = editBtn ? editBtn.getAttribute('onclick').match(/\d+/)?.[0] : null;
                    return {
                        id: id,
                        title: title,
                        description: desc,
                        image: img
                    };
                });
            }

            // Parse extracurricular data
            const extraGrid = document.getElementById('extracurricular-grid');
            if (extraGrid) {
                const extraCards = extraGrid.querySelectorAll('.data-card');
                currentData.extracurricular = Array.from(extraCards).map(card => {
                    const title = card.querySelector('.data-card-title')?.textContent || '';
                    const desc = card.querySelector('.data-card-text')?.textContent || '';
                    const img = card.querySelector('.data-card-image')?.src || '';
                    const editBtn = card.querySelector('.btn-edit');
                    const id = editBtn ? editBtn.getAttribute('onclick').match(/\d+/)?.[0] : null;
                    return {
                        id: id,
                        title: title,
                        description: desc,
                        image: img
                    };
                });
            }
        }

        // Tab switching
        document.querySelectorAll('.custom-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                document.querySelectorAll('.custom-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.tab-pane-custom').forEach(p => p.classList.remove('active'));
                document.getElementById('tab-' + tabId).classList.add('active');
                document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
                const sidebarLink = document.querySelector('.sidebar-menu a[data-tab="' + tabId + '"]');
                if (sidebarLink) sidebarLink.classList.add('active');
            });
        });

        document.querySelectorAll('.sidebar-menu a[data-tab]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const tabId = this.getAttribute('data-tab');
                document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.custom-tab').forEach(t => t.classList.remove('active'));
                const topTab = document.querySelector('.custom-tab[data-tab="' + tabId + '"]');
                if (topTab) topTab.classList.add('active');
                document.querySelectorAll('.tab-pane-custom').forEach(p => p.classList.remove('active'));
                document.getElementById('tab-' + tabId).classList.add('active');
            });
        });

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function showModal(type) {
            document.getElementById('dataId').value = '';
            document.getElementById('dataType').value = type;
            document.getElementById('title').value = '';
            document.getElementById('description').value = '';
            document.getElementById('image').value = '';
            document.getElementById('subjectField').style.display = type === 'teachers' ? 'block' : 'none';
            document.getElementById('dateField').style.display = type === 'news' ? 'block' : 'none';
            document.getElementById('subject').value = '';
            document.getElementById('date').value = '';
            document.getElementById('imageTypeUrl').checked = true;
            document.getElementById('image').style.display = 'block';
            document.getElementById('imageFile').style.display = 'none';
            document.getElementById('imagePreview').style.display = 'none';
            const typeNames = { news: 'Berita', teachers: 'Guru', programs: 'Program', extracurricular: 'Ekstrakurikuler' };
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Tambah ' + typeNames[type];
            new bootstrap.Modal(document.getElementById('dataModal')).show();
        }

        function editData(type, id) {
            // Find the item from current data
            let item = null;
            if (currentData[type]) {
                item = currentData[type].find(i => i.id == id);
            }
            
            if (!item) {
                // Try to find from DOM if not in memory
                showToast('Data tidak ditemukan', 'error');
                return;
            }
            
            document.getElementById('dataId').value = id;
            document.getElementById('dataType').value = type;
            document.getElementById('title').value = item.title || item.name || '';
            document.getElementById('description').value = item.description || '';
            document.getElementById('image').value = item.image || '';
            document.getElementById('subjectField').style.display = type === 'teachers' ? 'block' : 'none';
            document.getElementById('dateField').style.display = type === 'news' ? 'block' : 'none';
            document.getElementById('subject').value = item.subject || '';
            document.getElementById('date').value = item.date || '';
            
            const typeNames = { news: 'Berita', teachers: 'Guru', programs: 'Program', extracurricular: 'Ekstrakurikuler' };
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit ' + typeNames[type];
            new bootstrap.Modal(document.getElementById('dataModal')).show();
        }

        async function saveData() {
            const id = document.getElementById('dataId').value;
            const type = document.getElementById('dataType').value;
            let imageUrl = document.getElementById('image').value;
            
            const isFileUpload = document.getElementById('imageTypeFile').checked;
            const fileInput = document.getElementById('imageFile');
            
            if (isFileUpload && fileInput.files.length > 0) {
                document.getElementById('uploadProgress').style.display = 'block';
                try {
                    imageUrl = await uploadFile(fileInput.files[0]);
                } catch(e) {
                    document.getElementById('uploadProgress').style.display = 'none';
                    showToast('Error uploading file: ' + e.message, 'error');
                    return;
                }
                document.getElementById('uploadProgress').style.display = 'none';
            }
            
            let data = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                image: imageUrl
            };
            if (type === 'teachers') { 
                data.name = data.title; 
                data.subject = document.getElementById('subject').value; 
            }
            if (type === 'news') { 
                data.date = document.getElementById('date').value; 
            }
            
            if (!data.title) {
                showToast('Judul tidak boleh kosong', 'error');
                return;
            }
            
            try {
                const url = id ? 'api.php?type=' + type + '&id=' + id : 'api.php?type=' + type;
                const method = id ? 'PUT' : 'POST';
                const response = await fetch(url, { method: method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
                const result = await response.json();
                
                if (response.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('dataModal')).hide();
                    showToast('Data berhasil disimpan!', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(result.error || 'Gagal menyimpan data', 'error');
                }
            } catch (e) { 
                showToast('Error: ' + e.message, 'error'); 
            }
        }

        async function deleteData(type, id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;
            try {
                const response = await fetch('api.php?type=' + type + '&id=' + id, { method: 'DELETE' });
                if (response.ok) {
                    showToast('Data berhasil dihapus!', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else { 
                    showToast('Gagal menghapus data', 'error'); 
                }
            } catch (e) { 
                showToast('Error: ' + e.message, 'error'); 
            }
        }

        function searchData(type, query) {
            const grid = document.getElementById(type + '-grid');
            if (!grid) return;
            const cards = grid.querySelectorAll('.data-card');
            const lowerQuery = query.toLowerCase();
            cards.forEach(card => {
                const title = card.querySelector('.data-card-title') ? card.querySelector('.data-card-title').textContent.toLowerCase() : '';
                const text = card.querySelector('.data-card-text') ? card.querySelector('.data-card-text').textContent.toLowerCase() : '';
                card.style.display = (title.includes(lowerQuery) || text.includes(lowerQuery)) ? 'block' : 'none';
            });
        }

        function showToast(message, type) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast ' + type;
            toast.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i><span>' + message + '</span>';
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Toggle between URL and File upload
        function toggleImageInput() {
            const isUrl = document.getElementById('imageTypeUrl').checked;
            document.getElementById('image').style.display = isUrl ? 'block' : 'none';
            document.getElementById('imageFile').style.display = isUrl ? 'none' : 'block';
            if (!isUrl) {
                document.getElementById('image').value = '';
                document.getElementById('imagePreview').style.display = 'none';
            } else {
                document.getElementById('imageFile').value = '';
                document.getElementById('imagePreview').style.display = 'none';
            }
        }

        // Preview uploaded image
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Upload file to server
        async function uploadFile(file) {
            return new Promise((resolve, reject) => {
                const formData = new FormData();
                formData.append('image', file);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'upload.php', true);

                xhr.upload.onprogress = function(e) {
                    if (e.lengthComputable) {
                        const percent = Math.round((e.loaded / e.total) * 100);
                        const progressBar = document.querySelector('#uploadProgress .progress-bar');
                        progressBar.style.width = percent + '%';
                        progressBar.textContent = 'Mengupload... ' + percent + '%';
                    }
                };

                xhr.onload = function() {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                resolve(response.url);
                            } else {
                                reject(new Error(response.error || 'Upload failed'));
                            }
                        } catch (e) {
                            reject(e);
                        }
                    } else {
                        reject(new Error('Upload failed: ' + xhr.status));
                    }
                };

                xhr.onerror = function() {
                    reject(new Error('Network error'));
                };

                xhr.send(formData);
            });
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeData();
        });
    </script>
</body>
</html>
