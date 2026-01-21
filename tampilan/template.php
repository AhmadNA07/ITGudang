<?php
// template.php
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = 'Sistem Manajemen Gudang';

// Set judul halaman berdasarkan file yang sedang diakses
$page_titles = [
    'index.php' => 'Dashboard',
    'workshop.php' => 'Manajemen Workshop',
    'gudang.php' => 'Manajemen Gudang',
    'laporan.php' => 'Laporan',
    'about.php' => 'Tentang Sistem'
];

if (isset($page_titles[$current_page])) {
    $page_title = $page_titles[$current_page];
}

// Ambil waktu dan tanggal saat ini (untuk halaman index)
date_default_timezone_set('Asia/Jakarta');
$current_time = date('H:i:s');

// Format tanggal: 21-01-2026
$current_date_number = date('d-m-Y');

// Format hari dalam bahasa Indonesia
$current_day = date('l');
$hari_indonesia = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];
$current_day_indonesia = $hari_indonesia[$current_day] ?? $current_day;

// Format tanggal dengan bulan dalam abjad (21 Januari 2026)
$current_month_number = date('n');
$bulan_indonesia = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
$current_month_name = $bulan_indonesia[$current_month_number] ?? date('F');
$current_date_full = date('d') . ' ' . $current_month_name . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - IT Solo Balapan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f5f7fa;
        }
        
        /* Sidebar Styling - Standar Kantor */
        .sidebar {
            width: 240px;
            background: linear-gradient(to bottom, #1e3c72, #2a5298);
            color: white;
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo-container {
            padding: 25px 20px;
            background-color: rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 10px;
        }
        
        .logo-with-text {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-kai {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border-radius: 8px;
            padding: 5px;
        }
        
        .logo-kai img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .system-name {
            flex: 1;
        }
        
        .system-name h2 {
            font-size: 16px;
            color: #fff;
            margin-bottom: 4px;
            font-weight: 600;
        }
        
        .system-name p {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .menu {
            list-style: none;
            padding: 15px 0;
        }
        
        .menu-item {
            margin: 2px 10px;
        }
        
        .menu-item a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.2s;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .menu-item a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }
        
        .menu-item.active a {
            background-color: white;
            color: #2a5298;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .menu-item i {
            width: 20px;
            margin-right: 12px;
            text-align: center;
            font-size: 16px;
        }
        
        .menu-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.1);
            margin: 15px 20px;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 240px;
            padding: 20px;
            background-color: #f5f7fa;
        }
        
        .header {
            background: white;
            padding: 18px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-left: 4px solid #2a5298;
        }
        
        /* Waktu di sebelah kiri */
        .time-left {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .time-container {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .current-time {
            font-size: 32px;
            font-weight: 600;
            color: #2a5298;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        
        .date-info {
            font-size: 14px;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .date-detail-container {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        
        .current-day {
            font-size: 15px;
            color: #2a5298;
            font-weight: 600;
            margin-bottom: 2px;
        }
        
        .current-date-full {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .system-info {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
            font-style: italic;
        }
        
        /* Bagian kanan header */
        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header-logo-text {
            text-align: right;
            font-size: 11px;
            color: #7f8c8d;
        }
        
        .header-logo-text div:first-child {
            font-weight: bold;
            color: #2a5298;
            font-size: 12px;
        }
        
        .header-kai-logo {
            width: 35px;
            height: 35px;
        }
        
        .header-kai-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        /* Content Box */
        .content-box {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 20px;
            border-top: 1px solid #f0f0f0;
        }
        
        /* Table Styling */
        .table-container {
            overflow-x: auto;
            border-radius: 6px;
            border: 1px solid #e0e6ed;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th {
            background-color: #f8fafd;
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e0e6ed;
            color: #2c3e50;
            font-weight: 600;
            font-size: 13px;
        }
        
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e0e6ed;
            color: #34495e;
            font-size: 13px;
        }
        
        tr:hover {
            background-color: #f8fafd;
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 6px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 13px;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 2px rgba(42, 82, 152, 0.1);
        }
        
        /* Button Styling */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #2a5298;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #1e3c72;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Cards */
        .card {
            background-color: white;
            border-radius: 6px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-left: 4px solid #2a5298;
        }
        
        .card-title {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
            font-weight: 600;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            width: 500px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .modal-title {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            padding: 20px;
            text-align: center;
            color: #7f8c8d;
            font-size: 12px;
            border-top: 1px solid #e0e6ed;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            
            .sidebar .logo-container {
                padding: 15px 10px;
            }
            
            .sidebar .logo-with-text .system-name,
            .menu-item span {
                display: none;
            }
            
            .menu-item a {
                justify-content: center;
                padding: 15px 0;
            }
            
            .menu-item i {
                margin-right: 0;
                font-size: 18px;
            }
            
            .main-content {
                margin-left: 60px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                padding: 15px;
            }
            
            .time-left {
                width: 100%;
                justify-content: space-between;
            }
            
            .header-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .current-time {
                font-size: 26px;
            }
            
            .current-day {
                font-size: 14px;
            }
            
            .current-date-full {
                font-size: 13px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo-with-text">
                <div class="logo-kai">
                    <!-- Logo KAI -->
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" 
                         alt="Logo PT Kereta Api Indonesia">
                </div>
                <div class="system-name">
                    <h2>IT Solo Balapan</h2>
                    <p>Manajemen Inventaris</p>
                </div>
            </div>
        </div>
        
        <div class="menu-divider"></div>
        
        <ul class="menu">
            <li class="menu-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                <a href="index.php">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item <?php echo ($current_page == 'workshop.php') ? 'active' : ''; ?>">
                <a href="workshop.php">
                    <i class="fas fa-tools"></i>
                    <span>Workshop</span>
                </a>
            </li>
            <li class="menu-item <?php echo ($current_page == 'gudang.php') ? 'active' : ''; ?>">
                <a href="gudang.php">
                    <i class="fas fa-warehouse"></i>
                    <span>Gudang</span>
                </a>
            </li>
            <li class="menu-item <?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                <a href="laporan.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>
            </li>
            
            <div class="menu-divider"></div>
            
            <li class="menu-item <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">
                <a href="about.php">
                    <i class="fas fa-info-circle"></i>
                    <span>Tentang</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <?php if (!isset($hide_header)): ?>
        <div class="header">
            <!-- Waktu di sebelah kiri -->
            <div class="time-left">
                <div class="time-container">
                    <div class="current-time" id="currentTime"><?php echo $current_time; ?></div>
                    
                </div>
                <div class="date-detail-container">
                    <div class="current-day"><?php echo $current_day_indonesia; ?></div>
                    <div class="current-date-full"><?php echo $current_date_full; ?></div>
                    
                </div>
            </div>
            
            <!-- Logo KAI di sebelah kanan -->
            <div class="header-right">
                <div class="header-logo">
                    <div class="header-logo-text">
                        <div>PT Kereta Api Indonesia</div>
                        <div>Stasiun Solo Balapan</div>
                    </div>
                    <div class="header-kai-logo">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/56/Logo_PT_Kereta_Api_Indonesia_%28Persero%29_2020.svg" 
                             alt="Logo KAI">
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Konten utama akan diisi oleh masing-masing halaman -->
        
        <script>
        // Fungsi untuk update waktu real-time
        function updateTime() {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            
            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = `${hours}:${minutes}:${seconds}`;
            }
        }
        
        // Update waktu setiap detik
        setInterval(updateTime, 1000);
        
        // Inisialisasi waktu pertama kali
        updateTime();
        </script>