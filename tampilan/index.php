<?php
include '../db/config.php';

// Cek koneksi database
if (!$conn) {
    die("<div class='alert alert-error'>Koneksi database gagal!</div>");
}

// Ambil parameter pencarian
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$lokasi = isset($_GET['lokasi']) ? clean_input($_GET['lokasi']) : '';
$loker = isset($_GET['loker']) ? clean_input($_GET['loker']) : '';

// Jika ada parameter pencarian, tampilkan hasil pencarian
if ($search || $lokasi || $loker) {
    $barang = [];
    
    // Query pencarian untuk Gudang dengan struktur baru
    $query_gudang = "SELECT 
        gb.*,
        gk.nama_kategori,
        'Gudang' as jenis_lokasi,
        CONCAT('G', gb.loker_number, '-K', gb.kolom_number) as lokasi_lengkap,
        gb.loker_number,
        gb.kolom_number
    FROM gudang_barang gb 
    LEFT JOIN gudang_kategori gk ON gb.kategori_id = gk.id
    WHERE 1=1";
    
    // Query pencarian untuk Workshop dengan struktur baru
    $query_workshop = "SELECT 
        wb.*,
        wk.nama_kategori,
        'Workshop' as jenis_lokasi,
        CONCAT('W', wb.loker_number, '-K', wb.kolom_number) as lokasi_lengkap,
        wb.loker_number,
        wb.kolom_number
    FROM workshop_barang wb 
    LEFT JOIN workshop_kategori wk ON wb.kategori_id = wk.id
    WHERE 1=1";
    
    $conditions_gudang = [];
    $conditions_workshop = [];
    $params_gudang = [];
    $params_workshop = [];
    $types_gudang = "";
    $types_workshop = "";
    
    // Tambah kondisi pencarian untuk Gudang
    if (!empty($search)) {
        $conditions_gudang[] = "(gb.nama_barang LIKE ? OR gb.keterangan LIKE ? OR gk.nama_kategori LIKE ?)";
        $params_gudang[] = "%{$search}%";
        $params_gudang[] = "%{$search}%";
        $params_gudang[] = "%{$search}%";
        $types_gudang .= "sss";
    }
    
    // Tambah kondisi pencarian untuk Workshop
    if (!empty($search)) {
        $conditions_workshop[] = "(wb.nama_barang LIKE ? OR wb.keterangan LIKE ? OR wk.nama_kategori LIKE ?)";
        $params_workshop[] = "%{$search}%";
        $params_workshop[] = "%{$search}%";
        $params_workshop[] = "%{$search}%";
        $types_workshop .= "sss";
    }
    
    // Filter berdasarkan lokasi
    if (!empty($lokasi)) {
        if ($lokasi == 'workshop') {
            // Hanya tampilkan workshop
            $query_gudang .= " AND 1=0";
        } elseif ($lokasi == 'gudang') {
            // Hanya tampilkan gudang
            $query_workshop .= " AND 1=0";
        }
    }
    
    // Filter berdasarkan loker
    if (!empty($loker)) {
        if (strpos($loker, 'w') === 0) {
            // Filter workshop loker
            $loker_num = substr($loker, 1);
            $conditions_workshop[] = "wb.loker_number = ?";
            $params_workshop[] = $loker_num;
            $types_workshop .= "s";
            
            // Tidak tampilkan gudang
            $query_gudang .= " AND 1=0";
        } elseif (strpos($loker, 'g') === 0) {
            // Filter gudang loker
            $loker_num = substr($loker, 1);
            $conditions_gudang[] = "gb.loker_number = ?";
            $params_gudang[] = $loker_num;
            $types_gudang .= "s";
            
            // Tidak tampilkan workshop
            $query_workshop .= " AND 1=0";
        }
    }
    
    // Gabungkan kondisi untuk Gudang
    if (!empty($conditions_gudang)) {
        $query_gudang .= " AND " . implode(" AND ", $conditions_gudang);
    }
    
    // Gabungkan kondisi untuk Workshop
    if (!empty($conditions_workshop)) {
        $query_workshop .= " AND " . implode(" AND ", $conditions_workshop);
    }
    
    // Gabungkan kedua query dengan UNION
    $query = $query_gudang . " UNION ALL " . $query_workshop . " ORDER BY tanggal_masuk DESC";
    
    // Debug: Tampilkan query (opsional)
    // echo "<pre>Query: " . htmlspecialchars($query) . "</pre>";
    
    // Eksekusi query
    $all_params = array_merge($params_gudang, $params_workshop);
    $all_types = $types_gudang . $types_workshop;
    
    if (!empty($all_params)) {
        $stmt = mysqli_prepare($conn, $query);
        if ($stmt) {
            if (!empty($all_types)) {
                mysqli_stmt_bind_param($stmt, $all_types, ...$all_params);
            }
            if (mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);
                if ($result && mysqli_num_rows($result) > 0) {
                    $barang = mysqli_fetch_all($result, MYSQLI_ASSOC);
                }
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $barang = mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
    }
}

// Ambil total statistik dari kedua tabel
$total_barang = 0;
$workshop_count = 0;
$gudang_count = 0;

// Hitung total dari gudang
$query_gudang = "SELECT COUNT(*) as total FROM gudang_barang";
$result_gudang = mysqli_query($conn, $query_gudang);
if ($result_gudang) {
    $row = mysqli_fetch_assoc($result_gudang);
    $gudang_count = $row['total'];
    $total_barang += $gudang_count;
}

// Hitung total dari workshop
$query_workshop = "SELECT COUNT(*) as total FROM workshop_barang";
$result_workshop = mysqli_query($conn, $query_workshop);
if ($result_workshop) {
    $row = mysqli_fetch_assoc($result_workshop);
    $workshop_count = $row['total'];
    $total_barang += $workshop_count;
}

// Ambil semua data barang untuk autocomplete (SEMUA DATA, tidak dibatasi)
$all_items = [];
$items_query = "(SELECT nama_barang, 'Gudang' as lokasi FROM gudang_barang)
                 UNION ALL
                 (SELECT nama_barang, 'Workshop' as lokasi FROM workshop_barang)
                 ORDER BY nama_barang";
$items_result = mysqli_query($conn, $items_query);
if ($items_result) {
    while ($row = mysqli_fetch_assoc($items_result)) {
        $all_items[] = [
            'nama' => $row['nama_barang'],
            'lokasi' => $row['lokasi']
        ];
    }
}

// Ambil barang-barang populer untuk suggestion box (SEMUA populer)
$popular_items = [];
$popular_query = "(SELECT nama_barang, COUNT(*) as count, 'Gudang' as lokasi FROM gudang_barang GROUP BY nama_barang)
                  UNION ALL
                  (SELECT nama_barang, COUNT(*) as count, 'Workshop' as lokasi FROM workshop_barang GROUP BY nama_barang)
                  ORDER BY count DESC";
$popular_result = mysqli_query($conn, $popular_query);
if ($popular_result) {
    while ($row = mysqli_fetch_assoc($popular_result)) {
        $popular_items[] = [
            'nama' => $row['nama_barang'],
            'lokasi' => $row['lokasi'],
            'count' => $row['count']
        ];
    }
}

// Ambil contoh barang dari workshop untuk suggestions (SEMUA, tidak dibatasi)
$workshop_suggestions = [];
$workshop_query = "SELECT DISTINCT nama_barang FROM workshop_barang WHERE nama_barang IS NOT NULL AND nama_barang != '' ORDER BY nama_barang";
$workshop_result = mysqli_query($conn, $workshop_query);
if ($workshop_result) {
    while ($row = mysqli_fetch_assoc($workshop_result)) {
        $workshop_suggestions[] = $row['nama_barang'];
    }
}

// Ambil contoh barang dari gudang untuk suggestions (SEMUA, tidak dibatasi)
$gudang_suggestions = [];
$gudang_query = "SELECT DISTINCT nama_barang FROM gudang_barang WHERE nama_barang IS NOT NULL AND nama_barang != '' ORDER BY nama_barang";
$gudang_result = mysqli_query($conn, $gudang_query);
if ($gudang_result) {
    while ($row = mysqli_fetch_assoc($gudang_result)) {
        $gudang_suggestions[] = $row['nama_barang'];
    }
}

// Ambil opsi filter loker yang terisi dari database
$loker_options = [];

// Query untuk loker yang ada barangnya di gudang
$loker_gudang_query = "
    SELECT DISTINCT gb.loker_number, 
           CONCAT('g', gb.loker_number) as value, 
           CONCAT('Gudang - Loker ', gb.loker_number) as label
    FROM gudang_barang gb 
    WHERE gb.loker_number IS NOT NULL AND gb.loker_number > 0
    GROUP BY gb.loker_number
    ORDER BY gb.loker_number";
$loker_gudang_result = mysqli_query($conn, $loker_gudang_query);
if ($loker_gudang_result && mysqli_num_rows($loker_gudang_result) > 0) {
    while ($row = mysqli_fetch_assoc($loker_gudang_result)) {
        $loker_options[] = $row;
    }
}

// Query untuk loker yang ada barangnya di workshop
$loker_workshop_query = "
    SELECT DISTINCT wb.loker_number, 
           CONCAT('w', wb.loker_number) as value, 
           CONCAT('Workshop - Loker ', wb.loker_number) as label
    FROM workshop_barang wb 
    WHERE wb.loker_number IS NOT NULL AND wb.loker_number > 0
    GROUP BY wb.loker_number
    ORDER BY wb.loker_number";
$loker_workshop_result = mysqli_query($conn, $loker_workshop_query);
if ($loker_workshop_result && mysqli_num_rows($loker_workshop_result) > 0) {
    while ($row = mysqli_fetch_assoc($loker_workshop_result)) {
        $loker_options[] = $row;
    }
}

// Default options jika tidak ada data
if (empty($loker_options)) {
    $loker_options = [
        ['value' => 'w1', 'label' => 'Workshop - Loker 1'],
        ['value' => 'w2', 'label' => 'Workshop - Loker 2'],
        ['value' => 'w3', 'label' => 'Workshop - Loker 3'],
        ['value' => 'g1', 'label' => 'Gudang - Loker 1'],
        ['value' => 'g2', 'label' => 'Gudang - Loker 2'],
        ['value' => 'g3', 'label' => 'Gudang - Loker 3'],
        ['value' => 'g4', 'label' => 'Gudang - Loker 4']
    ];
}

// Ambil waktu dan tanggal saat ini untuk header
date_default_timezone_set('Asia/Jakarta');
$current_time = date('H:i:s');
$current_date = date('d F Y');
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

include 'template.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - IT Solo Balapan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0047AB;
            --primary-dark: #003580;
            --secondary: #DC143C;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --sidebar-width: 250px;
        }
        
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
            color: var(--dark);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
            width: calc(100% - var(--sidebar-width));
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .time-date-container {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .current-time {
            font-size: 32px;
            font-weight: 600;
            color: var(--primary);
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }
        
        .current-date {
            font-size: 16px;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .current-date i {
            color: var(--primary);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        /* Welcome Section */
        .welcome-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 71, 171, 0.2);
        }
        
        .welcome-title {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .welcome-text {
            font-size: 16px;
            opacity: 0.9;
            max-width: 600px;
            margin-bottom: 25px;
        }
        
        /* Search Container */
        .search-container {
            position: relative;
            max-width: 600px;
            margin-top: 20px;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background-color: white;
            border-radius: 50px;
            padding: 5px 5px 5px 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            padding: 15px 10px;
            font-size: 16px;
            background: transparent;
        }
        
        .search-btn {
            background-color: var(--secondary);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }
        
        .search-btn:hover {
            background-color: #b01030;
        }
        
        /* Filter Options */
        .filter-container {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        .filter-select {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.9);
            color: var(--dark);
            font-size: 14px;
            cursor: pointer;
            outline: none;
            min-width: 180px;
        }
        
        /* Search Suggestions Popup */
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: none;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .search-suggestions.active {
            display: block;
        }
        
        .suggestion-title {
            padding: 12px 20px;
            font-weight: bold;
            color: var(--dark);
            border-bottom: 2px solid var(--primary);
            font-size: 14px;
            background-color: var(--light);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .suggestion-title i {
            color: var(--primary);
        }
        
        .suggestion-item {
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--dark);
            border-bottom: 1px solid #eee;
        }
        
        .suggestion-item:last-child {
            border-bottom: none;
        }
        
        .suggestion-item:hover {
            background-color: #f0f8ff;
        }
        
        .suggestion-name {
            flex: 1;
        }
        
        .suggestion-lokasi {
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 12px;
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .suggestion-lokasi.workshop {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .suggestion-lokasi.gudang {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .suggestion-count {
            font-size: 12px;
            color: var(--gray);
            background-color: #f5f5f5;
            padding: 2px 6px;
            border-radius: 10px;
        }
        
        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: white;
        }
        
        .stat-icon.total { background-color: #4A6FA5; }
        .stat-icon.workshop { background-color: #166088; }
        .stat-icon.gudang { background-color: #17A398; }
        .stat-icon.pending { background-color: #FF9F1C; }
        
        .stat-info h3 {
            font-size: 32px;
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: var(--gray);
            font-size: 15px;
        }
        
        /* Popular Searches */
        .popular-searches {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        .section-title {
            font-size: 20px;
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .popular-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .tag {
            background-color: var(--gray-light);
            color: var(--dark);
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 14px;
            transition: all 0.3s;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .tag:hover {
            background-color: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        
        .tag-lokasi {
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        /* Search Results */
        .search-results {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            margin-top: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .results-table th {
            background-color: var(--gray-light);
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid var(--primary);
        }
        
        .results-table td {
            padding: 15px 12px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .results-table tr:hover {
            background-color: rgba(0, 71, 171, 0.05);
        }
        
        .badge-location {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
        }
        
        .badge-workshop {
            background-color: #166088;
            color: white;
        }
        
        .badge-gudang {
            background-color: #17A398;
            color: white;
        }
        
        .lokasi-cell {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .lokasi-info {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            background-color: #e3f2fd;
            border-radius: 4px;
            color: #1976d2;
            font-size: 12px;
            font-weight: 500;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: var(--gray);
        }
        
        .no-results i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .time-date-container {
                margin-bottom: 15px;
            }
            
            .current-time {
                font-size: 24px;
            }
            
            .filter-container {
                flex-direction: column;
            }
            
            .filter-select {
                width: 100%;
            }
            
            .results-table {
                font-size: 14px;
            }
            
            .results-table th,
            .results-table td {
                padding: 10px 8px;
            }
            
            .popular-tags {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar sudah include dari template.php -->

        <!-- Welcome Section -->
        <section class="welcome-section">
            <h2 class="welcome-title">Selamat Datang</h2>
            <p class="welcome-text">management barang kantor IT Solo Balapan</p>
            
            <!-- Search Box with Suggestions -->
            <form method="GET" action="" class="search-container">
                <div class="search-box">
                    <input type="text" id="searchInput" name="search" placeholder="Cari barang di inventaris..." autocomplete="off" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <!-- Filter Options -->
                <div class="filter-container">
                    <select name="lokasi" class="filter-select" onchange="this.form.submit()">
                        <option value="">Semua Lokasi</option>
                        <option value="workshop" <?php echo ($lokasi == 'workshop') ? 'selected' : ''; ?>>Workshop</option>
                        <option value="gudang" <?php echo ($lokasi == 'gudang') ? 'selected' : ''; ?>>Gudang</option>
                    </select>
                    
                   
                </div>
                
                <!-- Search Suggestions Popup (SEMUA SUGGESTIONS) -->
                <div class="search-suggestions" id="searchSuggestions">
                    <?php if (!empty($all_items)): ?>
                    <div class="suggestion-title">
                        <i class="fas fa-boxes"></i>
                        <span>Semua Barang (<?php echo count($all_items); ?>)</span>
                    </div>
                    
                    <?php foreach ($all_items as $item): ?>
                    <div class="suggestion-item" data-search="<?php echo htmlspecialchars($item['nama']); ?>">
                        <i class="fas fa-search"></i>
                        <div class="suggestion-name"><?php echo htmlspecialchars($item['nama']); ?></div>
                        <span class="suggestion-lokasi <?php echo strtolower($item['lokasi']); ?>">
                            <?php echo $item['lokasi']; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php else: ?>
                    <div class="suggestion-item" style="color: var(--gray);">
                        <i class="fas fa-info-circle"></i>
                        <div class="suggestion-name">Belum ada data barang</div>
                    </div>
                    <?php endif; ?>
                </div>
            </form>
        </section>
        
        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_barang; ?></h3>
                    <p>Total Barang</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon workshop">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $workshop_count; ?></h3>
                    <p>Barang di Workshop</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon gudang">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $gudang_count; ?></h3>
                    <p>Barang di Gudang</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Barang Perlu Dipesan</p>
                </div>
            </div>
        </div>
        
        <!-- Tampilkan hasil pencarian jika ada -->
        <?php if (isset($barang) && !empty($barang)): ?>
        <section class="search-results">
            <h3 class="section-title">
                <i class="fas fa-search"></i> Hasil Pencarian (<?php echo count($barang); ?> ditemukan)
            </h3>
            
            <div style="overflow-x: auto;">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Lokasi</th>
                            <th>Loker & Kolom</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barang as $item): ?>
                        <tr>
                            <td style="font-weight: bold;">
                                <?php echo htmlspecialchars($item['nama_barang']); ?>
                            </td>
                            <td>
                                <span class="badge-location <?php echo $item['jenis_lokasi'] == 'Workshop' ? 'badge-workshop' : 'badge-gudang'; ?>">
                                    <i class="fas <?php echo $item['jenis_lokasi'] == 'Workshop' ? 'fa-tools' : 'fa-warehouse'; ?>"></i>
                                    <?php echo htmlspecialchars($item['jenis_lokasi']); ?>
                                </span>
                            </td>
                            <td class="lokasi-cell">
                                <?php if ($item['jenis_lokasi'] == 'Gudang'): ?>
                                    <?php if (isset($item['lokasi_lengkap']) && !empty($item['lokasi_lengkap'])): ?>
                                        <span class="lokasi-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo htmlspecialchars($item['lokasi_lengkap']); ?>
                                        </span>
                                    <?php elseif (isset($item['loker_number']) && isset($item['kolom_number'])): ?>
                                        <span class="lokasi-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            G<?php echo htmlspecialchars($item['loker_number']); ?>-K<?php echo htmlspecialchars($item['kolom_number']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: var(--gray);">-</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if (isset($item['lokasi_lengkap']) && !empty($item['lokasi_lengkap'])): ?>
                                        <span class="lokasi-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo htmlspecialchars($item['lokasi_lengkap']); ?>
                                        </span>
                                    <?php elseif (isset($item['loker_number']) && isset($item['kolom_number'])): ?>
                                        <span class="lokasi-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            W<?php echo htmlspecialchars($item['loker_number']); ?>-K<?php echo htmlspecialchars($item['kolom_number']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: var(--gray);">-</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($item['nama_kategori'])): ?>
                                    <?php echo htmlspecialchars($item['nama_kategori']); ?>
                                <?php else: ?>
                                    <span style="color: var(--gray);">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="font-weight: bold;">
                                    <?php echo number_format($item['jumlah'] ?? 0); ?>
                                    <?php echo htmlspecialchars($item['satuan'] ?? ''); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                $keterangan = $item['keterangan'] ?? '';
                                if (!empty($keterangan)) {
                                    if (strlen($keterangan) > 50) {
                                        echo '<span title="' . htmlspecialchars($keterangan) . '">';
                                        echo htmlspecialchars(substr($keterangan, 0, 50)) . '...';
                                        echo '</span>';
                                    } else {
                                        echo htmlspecialchars($keterangan);
                                    }
                                } else {
                                    echo '<span style="color: var(--gray);">-</span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 20px; text-align: center;">
                <a href="index.php" class="tag" style="text-decoration: none; display: inline-block; background-color: var(--gray); color: white;">
                    <i class="fas fa-times"></i> Hapus Filter
                </a>
            </div>
        </section>
        <?php elseif (isset($_GET['search']) || isset($_GET['lokasi']) || isset($_GET['loker'])): ?>
        <!-- Tampilkan pesan jika tidak ada hasil -->
        <section class="search-results">
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>Tidak ditemukan barang yang sesuai</h3>
                <p style="margin-top: 10px; color: var(--gray);">Coba gunakan kata kunci yang berbeda atau hapus filter</p>
            </div>
            
            <div style="margin-top: 20px; text-align: center;">
                <a href="index.php" class="tag" style="text-decoration: none; display: inline-block; background-color: var(--gray); color: white;">
                    <i class="fas fa-times"></i> Hapus Filter
                </a>
            </div>
        </section>
        <?php endif; ?>
    </div>

    <script>
        // Fungsi untuk update waktu real-time
        function updateTime() {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            
            document.getElementById('currentTime').textContent = `${hours}:${minutes}:${seconds}`;
        }
        
        // Update waktu setiap detik
        setInterval(updateTime, 1000);
        
        // Inisialisasi waktu pertama kali
        updateTime();
        
        // Elemen DOM
        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');
        const searchSuggestions = document.getElementById('searchSuggestions');
        const suggestionItems = document.querySelectorAll('.suggestion-item');
        const popularTags = document.querySelectorAll('.tag');
        
        // Tampilkan suggestions saat input fokus
        searchInput.addEventListener('focus', function() {
            searchSuggestions.classList.add('active');
        });
        
        // Sembunyikan suggestions saat klik di luar
        document.addEventListener('click', function(event) {
            if (!searchInput.contains(event.target) && !searchSuggestions.contains(event.target)) {
                searchSuggestions.classList.remove('active');
            }
        });
        
        // Fungsi untuk melakukan pencarian
        function performSearch(searchTerm) {
            if (searchTerm.trim() !== '') {
                // Set nilai input dan submit form
                searchInput.value = searchTerm;
                searchInput.form.submit();
                searchSuggestions.classList.remove('active');
            }
        }
        
        // Event listener untuk tombol pencarian
        searchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (searchInput.value.trim() !== '') {
                searchInput.form.submit();
                searchSuggestions.classList.remove('active');
            }
        });
        
        // Event listener untuk item suggestion
        suggestionItems.forEach(item => {
            item.addEventListener('click', function() {
                const searchTerm = this.getAttribute('data-search');
                performSearch(searchTerm);
            });
        });
        
        // Event listener untuk tag populer
        popularTags.forEach(tag => {
            tag.addEventListener('click', function() {
                const searchTerm = this.getAttribute('data-search');
                performSearch(searchTerm);
            });
        });
        
        // Update suggestions berdasarkan input teks
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            // Jika input kosong, tampilkan semua suggestions
            if (searchTerm === '') {
                suggestionItems.forEach(item => {
                    item.style.display = 'flex';
                });
                searchSuggestions.classList.add('active');
                return;
            }
            
            // Filter suggestions berdasarkan input
            let hasVisibleItems = false;
            suggestionItems.forEach(item => {
                const itemText = item.querySelector('.suggestion-name').textContent.toLowerCase();
                if (itemText.includes(searchTerm)) {
                    item.style.display = 'flex';
                    hasVisibleItems = true;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Tampilkan suggestions jika ada yang cocok
            if (hasVisibleItems) {
                searchSuggestions.classList.add('active');
            } else {
                searchSuggestions.classList.remove('active');
            }
        });
        
        // Submit form saat tekan Enter
        searchInput.addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                if (searchInput.value.trim() !== '') {
                    searchInput.form.submit();
                }
            }
        });
        
        // Auto-focus search input pada halaman load jika tidak ada pencarian
        document.addEventListener('DOMContentLoaded', function() {
            if (searchInput.value === '') {
                searchInput.focus();
            }
        });
    </script>
</body>
</html>