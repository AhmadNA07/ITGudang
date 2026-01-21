<?php
include '../db/config.php';

// Fungsi untuk mendapatkan loker dan kolom dari kategori
function getLokasiKategori($conn, $kategori_id) {
    $query = "SELECT loker_number, kolom_number FROM gudang_kategori WHERE id = '$kategori_id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Proses CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tambah Barang Baru
    if (isset($_POST['tambah_barang'])) {
        $kategori_id = clean_input($_POST['kategori_id']);
        $nama_barang = clean_input($_POST['nama_barang']);
        $jumlah = clean_input($_POST['jumlah']);
        $satuan = clean_input($_POST['satuan']);
        $keterangan = clean_input($_POST['keterangan']);
        
        // Ambil loker dan kolom dari kategori
        $lokasi = getLokasiKategori($conn, $kategori_id);
        $loker_number = $lokasi['loker_number'];
        $kolom_number = $lokasi['kolom_number'];
        
        $insert_query = "INSERT INTO gudang_barang (kategori_id, nama_barang, jumlah, satuan, keterangan, tanggal_masuk, loker_number, kolom_number) 
                        VALUES ('$kategori_id', '$nama_barang', '$jumlah', '$satuan', '$keterangan', CURDATE(), '$loker_number', '$kolom_number')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success_msg = "Barang berhasil ditambahkan di Loker $loker_number Kolom $kolom_number!";
        } else {
            $error_msg = "Gagal menambahkan barang: " . mysqli_error($conn);
        }
    }
    
    // Update Barang
    elseif (isset($_POST['update_barang'])) {
        $id = clean_input($_POST['id']);
        $nama_barang = clean_input($_POST['nama_barang']);
        $jumlah = clean_input($_POST['jumlah']);
        $satuan = clean_input($_POST['satuan']);
        $keterangan = clean_input($_POST['keterangan']);
        
        $update_query = "UPDATE gudang_barang SET 
                        nama_barang = '$nama_barang',
                        jumlah = '$jumlah',
                        satuan = '$satuan',
                        keterangan = '$keterangan'
                        WHERE id = '$id'";
        
        if (mysqli_query($conn, $update_query)) {
            $success_msg = "Data barang berhasil diperbarui!";
        } else {
            $error_msg = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
    
    // Hapus Barang
    elseif (isset($_POST['hapus_barang'])) {
        $id = clean_input($_POST['id']);
        
        $delete_query = "DELETE FROM gudang_barang WHERE id = '$id'";
        
        if (mysqli_query($conn, $delete_query)) {
            $success_msg = "Barang berhasil dihapus!";
        } else {
            $error_msg = "Gagal menghapus barang: " . mysqli_error($conn);
        }
    }
    
    // Update Kategori
    elseif (isset($_POST['update_kategori'])) {
        $id = clean_input($_POST['id']);
        $nama_kategori = clean_input($_POST['nama_kategori']);
        
        $update_query = "UPDATE gudang_kategori SET nama_kategori = '$nama_kategori' WHERE id = '$id'";
        
        if (mysqli_query($conn, $update_query)) {
            $success_msg = "Kategori berhasil diperbarui!";
        } else {
            $error_msg = "Gagal memperbarui kategori: " . mysqli_error($conn);
        }
    }
    
    // Tambah Kategori Baru
    elseif (isset($_POST['tambah_kategori'])) {
        $loker_number = clean_input($_POST['loker_number']);
        $kolom_number = clean_input($_POST['kolom_number']);
        $nama_kategori = clean_input($_POST['nama_kategori']);
        
        // Cek apakah lokasi sudah digunakan
        $check_query = "SELECT * FROM gudang_kategori WHERE loker_number = '$loker_number' AND kolom_number = '$kolom_number'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error_msg = "Loker $loker_number Kolom $kolom_number sudah digunakan!";
        } else {
            // Tambahkan kategori baru
            $insert_query = "INSERT INTO gudang_kategori (loker_number, kolom_number, nama_kategori) 
                            VALUES ('$loker_number', '$kolom_number', '$nama_kategori')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success_msg = "Kategori berhasil ditambahkan di Loker $loker_number Kolom $kolom_number!";
            } else {
                $error_msg = "Gagal menambahkan kategori: " . mysqli_error($conn);
            }
        }
    }
    
    // Update Konfigurasi Kolom
    elseif (isset($_POST['update_config'])) {
        $loker_number = clean_input($_POST['loker_number']);
        $jumlah_kolom = clean_input($_POST['jumlah_kolom']);
        
        // Update config
        $update_config_query = "UPDATE gudang_config SET jumlah_kolom = '$jumlah_kolom' WHERE loker_number = '$loker_number'";
        mysqli_query($conn, $update_config_query);
        
        $success_msg = "Konfigurasi kolom berhasil diperbarui! Loker $loker_number sekarang memiliki $jumlah_kolom kolom.";
    }
    
    // Hapus Kategori (beserta semua barangnya)
    elseif (isset($_POST['hapus_kategori'])) {
        $id = clean_input($_POST['id']);
        $nama_kategori = clean_input($_POST['nama_kategori']);
        
        // Hapus semua barang dalam kategori ini terlebih dahulu
        $delete_barang_query = "DELETE FROM gudang_barang WHERE kategori_id = '$id'";
        mysqli_query($conn, $delete_barang_query);
        
        // Hapus kategori
        $delete_kategori_query = "DELETE FROM gudang_kategori WHERE id = '$id'";
        
        if (mysqli_query($conn, $delete_kategori_query)) {
            $success_msg = "Kategori '$nama_kategori' dan semua barang di dalamnya berhasil dihapus!";
        } else {
            $error_msg = "Gagal menghapus kategori: " . mysqli_error($conn);
        }
    }
    
    if (isset($success_msg) || isset($error_msg)) {
        header("Location: gudang.php?msg=" . urlencode($success_msg ?? $error_msg) . "&type=" . (isset($success_msg) ? 'success' : 'error'));
        exit();
    }
}

// Ambil pesan dari URL jika ada
if (isset($_GET['msg'])) {
    $msg = urldecode($_GET['msg']);
    $type = $_GET['type'] ?? 'success';
    if ($type == 'success') {
        $success_msg = $msg;
    } else {
        $error_msg = $msg;
    }
}

// Ambil konfigurasi gudang
$config_query = "SELECT * FROM gudang_config ORDER BY loker_number";
$config_result = mysqli_query($conn, $config_query);
$configs = array();
while ($row = mysqli_fetch_assoc($config_result)) {
    $configs[$row['loker_number']] = $row['jumlah_kolom'];
}

// Inisialisasi konfigurasi jika belum ada
for ($loker = 1; $loker <= 4; $loker++) {
    if (!isset($configs[$loker])) {
        $insert_config = "INSERT INTO gudang_config (loker_number, jumlah_kolom) VALUES ('$loker', 5)";
        mysqli_query($conn, $insert_config);
        $configs[$loker] = 5;
    }
}

// Ambil data kategori gudang dengan barangnya
$kategori_query = "
    SELECT gk.*, 
           COUNT(gb.id) as jumlah_barang,
           SUM(gb.jumlah) as total_stok
    FROM gudang_kategori gk
    LEFT JOIN gudang_barang gb ON gk.id = gb.kategori_id
    WHERE gk.loker_number BETWEEN 1 AND 4
    GROUP BY gk.id
    ORDER BY gk.loker_number, gk.kolom_number
";
$kategori_result = mysqli_query($conn, $kategori_query);

include 'template.php';
?>

<style>
    /* Scrollable Container */
    .scrollable-container {
        max-height: 400px;
        overflow-y: auto;
        border: 1px solid #e0e6ed;
        border-radius: 5px;
        margin-top: 10px;
        padding: 10px;
    }
    
    .scrollable-container table {
        width: 100%;
    }
    
    .scrollable-container::-webkit-scrollbar {
        width: 8px;
    }
    
    .scrollable-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .scrollable-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    
    .scrollable-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    /* Loker Container */
    .loker-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    /* Kolom Grid */
    .kolom-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 15px;
    }
    
    /* Kolom Card */
    .kolom-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        border: 1px solid #e0e6ed;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .kolom-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .kolom-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .kolom-info {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    
    .badge {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .badge-primary {
        background: #3498db;
        color: white;
    }
    
    .badge-success {
        background: #27ae60;
        color: white;
    }
    
    .badge-warning {
        background: #f39c12;
        color: white;
    }
    
    /* Barang Item */
    .barang-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border-bottom: 1px solid #f5f5f5;
    }
    
    .barang-item:last-child {
        border-bottom: none;
    }
    
    .barang-info {
        flex: 1;
    }
    
    .barang-nama {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 3px;
    }
    
    .barang-detail {
        font-size: 12px;
        color: #7f8c8d;
    }
    
    .barang-actions {
        display: flex;
        gap: 5px;
    }
    
    /* Lokasi Info */
    .lokasi-info {
        display: flex;
        gap: 10px;
        align-items: center;
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 5px;
    }
    
    .lokasi-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        background: #e3f2fd;
        border-radius: 12px;
        color: #1976d2;
        font-weight: 500;
    }
    
    /* Simple Controls */
    .simple-controls {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .simple-controls .btn {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 30px 20px;
        color: #95a5a6;
    }
    
    .empty-state i {
        font-size: 40px;
        margin-bottom: 10px;
        display: block;
    }
    
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .modal-title {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }
    
    .close-modal {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #7f8c8d;
    }
    
    .close-modal:hover {
        color: #2c3e50;
    }
    
    /* Form Styles */
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #2c3e50;
    }
    
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e0e6ed;
        border-radius: 4px;
        font-size: 14px;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3498db;
    }
    
    /* Button Styles */
    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        transition: background-color 0.3s;
    }
    
    .btn-sm {
        padding: 5px 10px;
        font-size: 12px;
    }
    
    .btn-primary {
        background-color: #3498db;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #2980b9;
    }
    
    .btn-success {
        background-color: #27ae60;
        color: white;
    }
    
    .btn-success:hover {
        background-color: #219653;
    }
    
    .btn-warning {
        background-color: #f39c12;
        color: white;
    }
    
    .btn-warning:hover {
        background-color: #e67e22;
    }
    
    .btn-danger {
        background-color: #e74c3c;
        color: white;
    }
    
    .btn-danger:hover {
        background-color: #c0392b;
    }
    
    /* Alert Styles */
    .alert {
        padding: 12px 16px;
        border-radius: 4px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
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
    
    /* Card Styles */
    .card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        border: 1px solid #e0e6ed;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .card-title {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }
</style>

<div class="content-box">
    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_msg)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-bottom: 25px;">
        <h2 style="color: #2c3e50; margin-bottom: 8px;">Manajemen Gudang</h2>
        <p style="color: #7f8c8d;">Kelola inventaris barang di 4 loker gudang.</p>
    </div>
    
    <!-- Kontrol Utama -->
    <div class="simple-controls">
        <button class="btn btn-primary" onclick="tambahKategori()">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
        <button class="btn btn-warning" onclick="aturKolom()">
            <i class="fas fa-columns"></i> Atur Kolom
        </button>
    </div>
    
    <?php
    // Inisialisasi array untuk mengelompokkan kategori per loker
    $lokers = array();
    
    while ($row = mysqli_fetch_assoc($kategori_result)) {
        $loker_number = $row['loker_number'];
        if (!isset($lokers[$loker_number])) {
            $lokers[$loker_number] = array();
        }
        $lokers[$loker_number][] = $row;
    }
    ?>
    
    <!-- Loker Container -->
    <div class="loker-container">
        <?php for ($loker = 1; $loker <= 4; $loker++): 
            $kategoris = isset($lokers[$loker]) ? $lokers[$loker] : array();
            
            // Filter hanya kategori yang sesuai dengan konfigurasi
            $kategoris = array_filter($kategoris, function($kategori) use ($configs, $loker) {
                return $kategori['kolom_number'] <= $configs[$loker];
            });
            
            // Urutkan kategori berdasarkan nomor kolom
            usort($kategoris, function($a, $b) {
                return $a['kolom_number'] <=> $b['kolom_number'];
            });
            
            // Hitung statistik loker
            $total_barang_loker = 0;
            $total_stok_loker = 0;
            foreach ($kategoris as $k) {
                $total_barang_loker += $k['jumlah_barang'];
                $total_stok_loker += $k['total_stok'];
            }
        ?>
        
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h3 class="card-title" style="margin: 0;">
                        <i class="fas fa-warehouse"></i> Loker <?php echo $loker; ?>
                    </h3>
                    <div style="display: flex; gap: 5px;">
                        <button class="btn btn-success btn-sm" onclick="tambahKolom(<?php echo $loker; ?>)" title="Tambah Kolom">
                            <i class="fas fa-plus"></i> Kolom
                        </button>
                        <?php if ($configs[$loker] > 1): ?>
                        <button class="btn btn-warning btn-sm" onclick="hapusKolom(<?php echo $loker; ?>)" title="Hapus Kolom">
                            <i class="fas fa-minus"></i> Kolom
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <div style="text-align: right;">
                        <div style="font-size: 14px; color: #7f8c8d;">
                            <i class="fas fa-box"></i> <?php echo $total_barang_loker; ?> barang
                            <span style="margin: 0 5px">•</span>
                            <i class="fas fa-layer-group"></i> <?php echo $total_stok_loker; ?> unit
                        </div>
                    </div>
                    <span class="badge badge-primary"><?php echo $configs[$loker]; ?> Kolom</span>
                </div>
            </div>
            
            <div class="kolom-grid">
                <?php 
                // Tampilkan kategori sesuai konfigurasi
                for ($kolom = 1; $kolom <= $configs[$loker]; $kolom++):
                    $kategori_found = false;
                    $kategori_data = null;
                    
                    // Cari data untuk kolom ini
                    foreach ($kategoris as $kategori) {
                        if ($kategori['kolom_number'] == $kolom) {
                            $kategori_found = true;
                            $kategori_data = $kategori;
                            break;
                        }
                    }
                    
                    // Jika tidak ditemukan, cek di database
                    if (!$kategori_found) {
                        $check_kategori = "SELECT gk.*, 
                                          COUNT(gb.id) as jumlah_barang,
                                          SUM(gb.jumlah) as total_stok
                                   FROM gudang_kategori gk
                                   LEFT JOIN gudang_barang gb ON gk.id = gb.kategori_id
                                   WHERE gk.loker_number = '$loker' AND gk.kolom_number = '$kolom'
                                   GROUP BY gk.id";
                        $check_result = mysqli_query($conn, $check_kategori);
                        
                        if (mysqli_num_rows($check_result) > 0) {
                            $kategori_data = mysqli_fetch_assoc($check_result);
                            $kategori_found = true;
                        }
                    }
                    
                    if ($kategori_found && $kategori_data):
                        // Ambil barang untuk kategori ini
                        $barang_query = "SELECT * FROM gudang_barang WHERE kategori_id = '{$kategori_data['id']}' ORDER BY tanggal_masuk DESC";
                        $barang_result = mysqli_query($conn, $barang_query);
                ?>
                
                <div class="kolom-card">
                    <div class="kolom-header">
                        <div class="kolom-title">
                            Kolom <?php echo $kategori_data['kolom_number']; ?>: <?php echo $kategori_data['nama_kategori']; ?>
                        </div>
                        <div class="kolom-info">
                            <span class="badge badge-success"><?php echo $kategori_data['jumlah_barang']; ?> barang</span>
                            <div style="display: flex; gap: 3px;">
                                <button class="btn btn-warning btn-sm" onclick="editKategori(
                                    <?php echo $kategori_data['id']; ?>,
                                    '<?php echo addslashes($kategori_data['nama_kategori']); ?>'
                                )" title="Edit Kategori">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-primary btn-sm" onclick="tambahBarang(<?php echo $kategori_data['id']; ?>)" title="Tambah Barang">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="hapusKategori(
                                    <?php echo $kategori_data['id']; ?>,
                                    '<?php echo addslashes($kategori_data['nama_kategori']); ?>'
                                )" title="Hapus Kategori">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="scrollable-container">
                        <?php if (mysqli_num_rows($barang_result) > 0): ?>
                            <?php while ($barang = mysqli_fetch_assoc($barang_result)): ?>
                            <div class="barang-item">
                                <div class="barang-info">
                                    <div class="barang-nama"><?php echo $barang['nama_barang']; ?></div>
                                    <div class="barang-detail">
                                        <div class="lokasi-info">
                                            <span class="lokasi-badge">
                                                <i class="fas fa-map-marker-alt"></i>
                                                L<?php echo $barang['loker_number']; ?>-K<?php echo $barang['kolom_number']; ?>
                                            </span>
                                        </div>
                                        <?php echo $barang['jumlah']; ?> <?php echo $barang['satuan']; ?>
                                        <?php if ($barang['keterangan']): ?>
                                            • <?php echo substr($barang['keterangan'], 0, 30); ?>
                                            <?php if (strlen($barang['keterangan']) > 30): ?>...<?php endif; ?>
                                        <?php endif; ?>
                                        <?php if ($barang['tanggal_masuk']): ?>
                                            <br><span style="font-size: 11px; color: #999;">Masuk: <?php echo date('d/m/Y', strtotime($barang['tanggal_masuk'])); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="barang-actions">
                                    <button class="btn btn-warning btn-sm" onclick="editBarang(
                                        <?php echo $barang['id']; ?>,
                                        '<?php echo addslashes($barang['nama_barang']); ?>',
                                        <?php echo $barang['jumlah']; ?>,
                                        '<?php echo $barang['satuan']; ?>',
                                        '<?php echo addslashes($barang['keterangan']); ?>'
                                    )" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="hapusBarang(
                                        <?php echo $barang['id']; ?>,
                                        '<?php echo addslashes($barang['nama_barang']); ?>'
                                    )" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-box-open"></i>
                                <p>Belum ada barang</p>
                                <button class="btn btn-primary btn-sm" onclick="tambahBarang(<?php echo $kategori_data['id']; ?>)" style="margin-top: 10px;">
                                    <i class="fas fa-plus"></i> Tambah Barang
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php else: ?>
                
                <div class="kolom-card" style="border-style: dashed; background: #f8f9fa;">
                    <div class="kolom-header">
                        <div class="kolom-title" style="color: #95a5a6;">
                            Kolom <?php echo $kolom; ?>: Kosong
                        </div>
                    </div>
                    <div style="text-align: center; padding: 40px 20px;">
                        <i class="fas fa-plus-circle fa-2x" style="color: #95a5a6; margin-bottom: 15px;"></i>
                        <p style="color: #7f8c8d; margin-bottom: 15px;">Kolom ini belum memiliki kategori</p>
                        <button class="btn btn-primary" onclick="tambahKategoriLoker(<?php echo $loker; ?>, <?php echo $kolom; ?>)">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </button>
                    </div>
                </div>
                
                <?php 
                    endif;
                endfor; ?>
            </div>
        </div>
        
        <?php endfor; ?>
    </div>
</div>

<!-- Modal Tambah/Edit Barang -->
<div id="barangModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="barangModalTitle">Tambah Barang Baru</h3>
            <button class="close-modal" onclick="closeModal('barangModal')">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="id" id="barangId">
            <input type="hidden" name="kategori_id" id="kategoriId">
            
            <div id="tambahBarangFields">
                <input type="hidden" name="tambah_barang" id="tambahBarangField" value="1">
            </div>
            <div id="updateBarangFields">
                <input type="hidden" name="update_barang" id="updateBarangField" value="1">
            </div>
            
            <div class="form-group">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control" name="nama_barang" id="namaBarang" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="jumlah" id="jumlahBarang" min="0" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Satuan</label>
                <select class="form-control" name="satuan" id="satuanBarang" required>
                    <option value="">Pilih Satuan</option>
                    <option value="pcs">pcs</option>
                    <option value="buah">buah</option>
                    <option value="unit">unit</option>
                    <option value="set">set</option>
                    <option value="pack">pack</option>
                    <option value="box">box</option>
                    <option value="kg">kg</option>
                    <option value="liter">liter</option>
                    <option value="meter">meter</option>
                    <option value="roll">roll</option>
                    <option value="dus">dus</option>
                    <option value="lembar">lembar</option>
                    <option value="pasang">pasang</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Keterangan (Opsional)</label>
                <textarea class="form-control" name="keterangan" id="keteranganBarang" rows="3" placeholder="Contoh: warna, ukuran, merk, dll."></textarea>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="button" class="btn" onclick="closeModal('barangModal')" style="flex: 1; background-color: #95a5a6; color: white;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="kategoriModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Kategori</h3>
            <button class="close-modal" onclick="closeModal('kategoriModal')">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="id" id="kategoriModalId">
            <input type="hidden" name="update_kategori" value="1">
            
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" name="nama_kategori" id="kategoriNama" required>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="button" class="btn" onclick="closeModal('kategoriModal')" style="flex: 1; background-color: #95a5a6; color: white;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Barang -->
<div id="hapusBarangModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Konfirmasi Hapus</h3>
            <button class="close-modal" onclick="closeModal('hapusBarangModal')">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="id" id="hapusBarangId">
            <input type="hidden" name="hapus_barang" value="1">
            
            <div style="text-align: center; padding: 20px;">
                <i class="fas fa-exclamation-triangle fa-3x" style="color: #e74c3c; margin-bottom: 15px;"></i>
                <h4 style="color: #495057; margin-bottom: 10px;">Hapus Barang</h4>
                <p style="color: #6c757d;">Anda akan menghapus: <strong id="hapusBarangNama"></strong></p>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-danger" style="flex: 1;">
                    <i class="fas fa-trash"></i> Hapus
                </button>
                <button type="button" class="btn" onclick="closeModal('hapusBarangModal')" style="flex: 1; background-color: #95a5a6; color: white;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Kategori -->
<div id="hapusKategoriModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Konfirmasi Hapus</h3>
            <button class="close-modal" onclick="closeModal('hapusKategoriModal')">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="id" id="hapusKategoriId">
            <input type="hidden" name="nama_kategori" id="hapusKategoriNamaField">
            <input type="hidden" name="hapus_kategori" value="1">
            
            <div style="text-align: center; padding: 20px;">
                <i class="fas fa-exclamation-triangle fa-3x" style="color: #e74c3c; margin-bottom: 15px;"></i>
                <h4 style="color: #495057; margin-bottom: 10px;">Hapus Kategori</h4>
                <p style="color: #6c757d;">Anda akan menghapus kategori: <strong id="hapusKategoriNama"></strong></p>
                <div style="background: #fff3cd; border-radius: 5px; padding: 10px; margin-top: 15px;">
                    <i class="fas fa-exclamation-circle" style="color: #f39c12; margin-right: 5px;"></i>
                    <span style="color: #856404;">Semua barang dalam kategori ini akan ikut terhapus.</span>
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-danger" style="flex: 1;">
                    <i class="fas fa-trash"></i> Hapus
                </button>
                <button type="button" class="btn" onclick="closeModal('hapusKategoriModal')" style="flex: 1; background-color: #95a5a6; color: white;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="tambahKategoriModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Kategori Baru</h3>
            <button class="close-modal" onclick="closeModal('tambahKategoriModal')">&times;</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="tambah_kategori" value="1">
            
            <div class="form-group">
                <label class="form-label">Loker</label>
                <select class="form-control" name="loker_number" id="tambahKategoriLoker" required onchange="updateKolomOptions()">
                    <option value="">Pilih Loker</option>
                    <option value="1">Loker 1</option>
                    <option value="2">Loker 2</option>
                    <option value="3">Loker 3</option>
                    <option value="4">Loker 4</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Kolom</label>
                <select class="form-control" name="kolom_number" id="tambahKategoriKolom" required>
                    <option value="">Pilih Kolom</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" name="nama_kategori" required placeholder="Contoh: Elektronik, Alat Tulis, Bahan Bangunan">
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <button type="button" class="btn" onclick="closeModal('tambahKategoriModal')" style="flex: 1; background-color: #95a5a6; color: white;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Atur Kolom -->
<div id="aturKolomModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Atur Jumlah Kolom</h3>
            <button class="close-modal" onclick="closeModal('aturKolomModal')">&times;</button>
        </div>
        <form method="POST" action="" id="aturKolomForm">
            <input type="hidden" name="update_config" value="1">
            
            <div style="margin-bottom: 20px;">
                <p style="color: #7f8c8d; margin-bottom: 15px;">Atur jumlah kolom untuk setiap loker:</p>
                
                <?php for ($loker = 1; $loker <= 4; $loker++): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                    <div>
                        <div style="font-weight: 500; color: #2c3e50;">Loker <?php echo $loker; ?></div>
                        <div style="font-size: 12px; color: #7f8c8d;">Saat ini: <?php echo $configs[$loker]; ?> kolom</div>
                    </div>
                    <div style="display: flex; gap: 5px; align-items: center;">
                        <button type="button" class="btn btn-sm" onclick="kurangiKolom(<?php echo $loker; ?>)" <?php echo $configs[$loker] <= 1 ? 'disabled' : ''; ?> style="background: #e74c3c; color: white;">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span id="kolomCount<?php echo $loker; ?>" style="min-width: 30px; text-align: center; font-weight: 500;"><?php echo $configs[$loker]; ?></span>
                        <input type="hidden" name="loker_number[<?php echo $loker; ?>]" value="<?php echo $loker; ?>">
                        <input type="hidden" name="jumlah_kolom[<?php echo $loker; ?>]" id="jumlahKolom<?php echo $loker; ?>" value="<?php echo $configs[$loker]; ?>">
                        <button type="button" class="btn btn-sm" onclick="tambahKolom(<?php echo $loker; ?>)" <?php echo $configs[$loker] >= 10 ? 'disabled' : ''; ?> style="background: #27ae60; color: white;">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
            
            <div style="border-top: 1px solid #eee; padding-top: 15px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success" style="flex: 1;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <button type="button" class="btn" onclick="closeModal('aturKolomModal')" style="flex: 1; background-color: #95a5a6; color: white;">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Konfigurasi dari PHP
    const configs = <?php echo json_encode($configs); ?>;
    
    // Fungsi untuk modal barang
    function tambahBarang(kategoriId) {
        document.getElementById('barangModalTitle').textContent = 'Tambah Barang Baru';
        document.getElementById('barangId').value = '';
        document.getElementById('kategoriId').value = kategoriId;
        document.getElementById('namaBarang').value = '';
        document.getElementById('jumlahBarang').value = '1';
        document.getElementById('satuanBarang').value = '';
        document.getElementById('keteranganBarang').value = '';
        
        document.getElementById('tambahBarangFields').style.display = 'block';
        document.getElementById('updateBarangFields').style.display = 'none';
        
        document.getElementById('barangModal').style.display = 'flex';
    }
    
    function editBarang(id, namaBarang, jumlah, satuan, keterangan) {
        document.getElementById('barangModalTitle').textContent = 'Edit Barang';
        document.getElementById('barangId').value = id;
        document.getElementById('namaBarang').value = namaBarang;
        document.getElementById('jumlahBarang').value = jumlah;
        document.getElementById('satuanBarang').value = satuan;
        document.getElementById('keteranganBarang').value = keterangan;
        
        document.getElementById('updateBarangFields').style.display = 'block';
        document.getElementById('tambahBarangFields').style.display = 'none';
        
        document.getElementById('barangModal').style.display = 'flex';
    }
    
    function hapusBarang(id, namaBarang) {
        document.getElementById('hapusBarangId').value = id;
        document.getElementById('hapusBarangNama').textContent = namaBarang;
        document.getElementById('hapusBarangModal').style.display = 'flex';
    }
    
    // Fungsi untuk modal kategori
    function editKategori(id, namaKategori) {
        document.getElementById('kategoriModalId').value = id;
        document.getElementById('kategoriNama').value = namaKategori;
        document.getElementById('kategoriModal').style.display = 'flex';
    }
    
    function hapusKategori(id, namaKategori) {
        document.getElementById('hapusKategoriId').value = id;
        document.getElementById('hapusKategoriNama').textContent = namaKategori;
        document.getElementById('hapusKategoriNamaField').value = namaKategori;
        document.getElementById('hapusKategoriModal').style.display = 'flex';
    }
    
    function tambahKategori() {
        // Reset form
        document.getElementById('tambahKategoriLoker').value = '';
        document.getElementById('tambahKategoriKolom').innerHTML = '<option value="">Pilih Kolom</option>';
        document.querySelector('#tambahKategoriModal input[name="nama_kategori"]').value = '';
        
        document.getElementById('tambahKategoriModal').style.display = 'flex';
    }
    
    function tambahKategoriLoker(lokerNumber, kolomNumber) {
        document.getElementById('tambahKategoriLoker').value = lokerNumber;
        updateKolomOptions();
        
        // Setelah opsi kolom diupdate, pilih kolom yang sesuai
        setTimeout(() => {
            document.getElementById('tambahKategoriKolom').value = kolomNumber;
        }, 100);
        
        document.getElementById('tambahKategoriModal').style.display = 'flex';
    }
    
    // Fungsi untuk mengupdate opsi kolom berdasarkan loker
    function updateKolomOptions() {
        let lokerNumber = document.getElementById('tambahKategoriLoker').value;
        let kolomSelect = document.getElementById('tambahKategoriKolom');
        
        if (lokerNumber) {
            let maxKolom = configs[lokerNumber] || 5;
            
            // Update opsi
            kolomSelect.innerHTML = '<option value="">Pilih Kolom</option>';
            for (let i = 1; i <= maxKolom; i++) {
                kolomSelect.innerHTML += `<option value="${i}">Kolom ${i}</option>`;
            }
        } else {
            kolomSelect.innerHTML = '<option value="">Pilih Kolom</option>';
        }
    }
    
    // Fungsi untuk mengatur kolom
    function aturKolom() {
        document.getElementById('aturKolomModal').style.display = 'flex';
    }
    
    function tambahKolom(lokerNumber) {
        let currentCols = parseInt(configs[lokerNumber]);
        if (currentCols < 10) {
            configs[lokerNumber] = currentCols + 1;
            document.getElementById('kolomCount' + lokerNumber).textContent = configs[lokerNumber];
            document.getElementById('jumlahKolom' + lokerNumber).value = configs[lokerNumber];
            
            // Enable/disable tombol
            const minusBtn = document.querySelector(`button[onclick="kurangiKolom(${lokerNumber})"]`);
            const plusBtn = document.querySelector(`button[onclick="tambahKolom(${lokerNumber})"]`);
            
            minusBtn.disabled = configs[lokerNumber] <= 1;
            plusBtn.disabled = configs[lokerNumber] >= 10;
        }
    }
    
    function hapusKolom(lokerNumber) {
        kurangiKolom(lokerNumber);
    }
    
    function kurangiKolom(lokerNumber) {
        let currentCols = parseInt(configs[lokerNumber]);
        if (currentCols > 1) {
            if (confirm('Menghapus kolom akan menghapus kategori di kolom tersebut. Lanjutkan?')) {
                configs[lokerNumber] = currentCols - 1;
                document.getElementById('kolomCount' + lokerNumber).textContent = configs[lokerNumber];
                document.getElementById('jumlahKolom' + lokerNumber).value = configs[lokerNumber];
                
                // Enable/disable tombol
                const minusBtn = document.querySelector(`button[onclick="kurangiKolom(${lokerNumber})"]`);
                const plusBtn = document.querySelector(`button[onclick="tambahKolom(${lokerNumber})"]`);
                
                minusBtn.disabled = configs[lokerNumber] <= 1;
                plusBtn.disabled = configs[lokerNumber] >= 10;
            }
        }
    }
    
    // Fungsi untuk menutup modal
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
    
    // Tutup modal jika klik di luar konten modal
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
    
    // Validasi form
    document.addEventListener('DOMContentLoaded', function() {
        // Update opsi kolom berdasarkan loker yang dipilih
        document.getElementById('tambahKategoriLoker').addEventListener('change', updateKolomOptions);
        
        // Handle form atur kolom
        document.getElementById('aturKolomForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Buat form baru untuk submit
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            
            // Tambahkan input untuk setiap loker
            for (let loker = 1; loker <= 4; loker++) {
                let input1 = document.createElement('input');
                input1.type = 'hidden';
                input1.name = 'loker_number';
                input1.value = loker;
                
                let input2 = document.createElement('input');
                input2.type = 'hidden';
                input2.name = 'jumlah_kolom';
                input2.value = configs[loker];
                
                form.appendChild(input1);
                form.appendChild(input2);
            }
            
            let input3 = document.createElement('input');
            input3.type = 'hidden';
            input3.name = 'update_config';
            input3.value = '1';
            
            form.appendChild(input3);
            document.body.appendChild(form);
            form.submit();
        });
    });
</script>