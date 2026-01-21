<?php
include '../db/config.php';

// Query untuk statistik Workshop
$workshop_stats_query = "
    SELECT 
        COUNT(DISTINCT wk.id) as total_kategori,
        COUNT(gb.id) as total_barang,
        COALESCE(SUM(gb.jumlah), 0) as total_stok
    FROM workshop_kategori wk
    LEFT JOIN workshop_barang gb ON wk.id = gb.kategori_id
";
$workshop_stats = mysqli_fetch_assoc(mysqli_query($conn, $workshop_stats_query));

// Query untuk statistik Gudang
$gudang_stats_query = "
    SELECT 
        COUNT(DISTINCT gk.id) as total_kategori,
        COUNT(gb.id) as total_barang,
        COALESCE(SUM(gb.jumlah), 0) as total_stok
    FROM gudang_kategori gk
    LEFT JOIN gudang_barang gb ON gk.id = gb.kategori_id
";
$gudang_stats = mysqli_fetch_assoc(mysqli_query($conn, $gudang_stats_query));

// Query untuk barang yang hampir habis (kurang dari 5)
$low_stock_workshop_query = "
    SELECT gb.*, wk.nama_kategori, wk.loker_number, wk.kolom_number
    FROM workshop_barang gb
    JOIN workshop_kategori wk ON gb.kategori_id = wk.id
    WHERE gb.jumlah < 5
    ORDER BY gb.jumlah ASC
    LIMIT 10
";
$low_stock_workshop = mysqli_query($conn, $low_stock_workshop_query);

$low_stock_gudang_query = "
    SELECT gb.*, gk.nama_kategori, gk.loker_number, gk.kolom_number
    FROM gudang_barang gb
    JOIN gudang_kategori gk ON gb.kategori_id = gk.id
    WHERE gb.jumlah < 5
    ORDER BY gb.jumlah ASC
    LIMIT 10
";
$low_stock_gudang = mysqli_query($conn, $low_stock_gudang_query);

// Query untuk barang baru (7 hari terakhir)
$recent_workshop_query = "
    SELECT gb.*, wk.nama_kategori, wk.loker_number, wk.kolom_number
    FROM workshop_barang gb
    JOIN workshop_kategori wk ON gb.kategori_id = wk.id
    WHERE gb.tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ORDER BY gb.tanggal_masuk DESC
    LIMIT 10
";
$recent_workshop = mysqli_query($conn, $recent_workshop_query);

$recent_gudang_query = "
    SELECT gb.*, gk.nama_kategori, gk.loker_number, gk.kolom_number
    FROM gudang_barang gb
    JOIN gudang_kategori gk ON gb.kategori_id = gk.id
    WHERE gb.tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ORDER BY gb.tanggal_masuk DESC
    LIMIT 10
";
$recent_gudang = mysqli_query($conn, $recent_gudang_query);

include 'template.php';
?>

        <div class="content-box">
            <h2 style="margin-bottom: 20px; color: #2c3e50;">Laporan Inventaris</h2>
            <p style="color: #7f8c8d; margin-bottom: 20px;">Laporan lengkap dan statistik inventaris barang di Workshop dan Gudang.</p>
            
            <!-- Statistik Utama -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <!-- Workshop Card -->
                <div class="card" style="text-align: center; border-top-color: #3498db;">
                    <div style="font-size: 36px; color: #3498db; margin-bottom: 10px;">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 style="color: #2c3e50; margin-bottom: 15px;">Workshop</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; text-align: left;">
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #3498db;"><?php echo $workshop_stats['total_barang']; ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Barang</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #27ae60;"><?php echo $workshop_stats['total_stok']; ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Total Stok</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #f39c12;"><?php echo $workshop_stats['total_kategori']; ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Kategori</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #9b59b6;">3</div>
                            <div style="font-size: 12px; color: #7f8c8d;">Loker</div>
                        </div>
                    </div>
                </div>
                
                <!-- Gudang Card -->
                <div class="card" style="text-align: center; border-top-color: #27ae60;">
                    <div style="font-size: 36px; color: #27ae60; margin-bottom: 10px;">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h3 style="color: #2c3e50; margin-bottom: 15px;">Gudang</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; text-align: left;">
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #3498db;"><?php echo $gudang_stats['total_barang']; ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Barang</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #27ae60;"><?php echo $gudang_stats['total_stok']; ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Total Stok</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #f39c12;"><?php echo $gudang_stats['total_kategori']; ?></div>
                            <div style="font-size: 12px; color: #7f8c8d;">Kategori</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #9b59b6;">4</div>
                            <div style="font-size: 12px; color: #7f8c8d;">Loker</div>
                        </div>
                    </div>
                </div>
                
                <!-- Total Statistik Card -->
                <div class="card" style="text-align: center; border-top-color: #f39c12;">
                    <div style="font-size: 36px; color: #f39c12; margin-bottom: 10px;">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 style="color: #2c3e50; margin-bottom: 15px;">Total Keseluruhan</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; text-align: left;">
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #3498db;">
                                <?php echo $workshop_stats['total_barang'] + $gudang_stats['total_barang']; ?>
                            </div>
                            <div style="font-size: 12px; color: #7f8c8d;">Total Barang</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #27ae60;">
                                <?php echo $workshop_stats['total_stok'] + $gudang_stats['total_stok']; ?>
                            </div>
                            <div style="font-size: 12px; color: #7f8c8d;">Total Stok</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #f39c12;">
                                <?php echo $workshop_stats['total_kategori'] + $gudang_stats['total_kategori']; ?>
                            </div>
                            <div style="font-size: 12px; color: #7f8c8d;">Total Kategori</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: bold; color: #9b59b6;">7</div>
                            <div style="font-size: 12px; color: #7f8c8d;">Total Loker</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Barang Hampir Habis -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <!-- Workshop Low Stock -->
                <div class="card">
                    <h3 class="card-title" style="color: #e74c3c;">
                        <i class="fas fa-exclamation-triangle"></i> Barang Hampir Habis (Workshop)
                    </h3>
                    <div class="table-container">
                        <table style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Loker/Kolom</th>
                                    <th>Kategori</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($low_stock_workshop) > 0): ?>
                                    <?php while ($item = mysqli_fetch_assoc($low_stock_workshop)): 
                                        $status_class = $item['jumlah'] == 0 ? 'badge-danger' : ($item['jumlah'] < 3 ? 'badge-warning' : 'badge-info');
                                        $status_text = $item['jumlah'] == 0 ? 'Habis' : ($item['jumlah'] < 3 ? 'Kritis' : 'Rendah');
                                    ?>
                                    <tr>
                                        <td>L<?php echo $item['loker_number']; ?>-K<?php echo $item['kolom_number']; ?></td>
                                        <td><?php echo $item['nama_kategori']; ?></td>
                                        <td><?php echo $item['nama_barang']; ?></td>
                                        <td style="font-weight: bold; color: <?php echo $item['jumlah'] == 0 ? '#e74c3c' : ($item['jumlah'] < 3 ? '#f39c12' : '#3498db'); ?>;">
                                            <?php echo $item['jumlah']; ?> <?php echo $item['satuan']; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $status_class; ?>" style="padding: 3px 8px; border-radius: 10px;">
                                                <?php echo $status_text; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 20px; color: #27ae60;">
                                            <i class="fas fa-check-circle"></i> Semua stok barang aman
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Gudang Low Stock -->
                <div class="card">
                    <h3 class="card-title" style="color: #e74c3c;">
                        <i class="fas fa-exclamation-triangle"></i> Barang Hampir Habis (Gudang)
                    </h3>
                    <div class="table-container">
                        <table style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Loker/Kolom</th>
                                    <th>Kategori</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($low_stock_gudang) > 0): ?>
                                    <?php while ($item = mysqli_fetch_assoc($low_stock_gudang)): 
                                        $status_class = $item['jumlah'] == 0 ? 'badge-danger' : ($item['jumlah'] < 3 ? 'badge-warning' : 'badge-info');
                                        $status_text = $item['jumlah'] == 0 ? 'Habis' : ($item['jumlah'] < 3 ? 'Kritis' : 'Rendah');
                                    ?>
                                    <tr>
                                        <td>L<?php echo $item['loker_number']; ?>-K<?php echo $item['kolom_number']; ?></td>
                                        <td><?php echo $item['nama_kategori']; ?></td>
                                        <td><?php echo $item['nama_barang']; ?></td>
                                        <td style="font-weight: bold; color: <?php echo $item['jumlah'] == 0 ? '#e74c3c' : ($item['jumlah'] < 3 ? '#f39c12' : '#3498db'); ?>;">
                                            <?php echo $item['jumlah']; ?> <?php echo $item['satuan']; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $status_class; ?>" style="padding: 3px 8px; border-radius: 10px;">
                                                <?php echo $status_text; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 20px; color: #27ae60;">
                                            <i class="fas fa-check-circle"></i> Semua stok barang aman
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Barang Baru Masuk -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <!-- Workshop Recent -->
                <div class="card">
                    <h3 class="card-title" style="color: #2ecc71;">
                        <i class="fas fa-box-open"></i> Barang Baru Masuk (Workshop)
                    </h3>
                    <div class="table-container">
                        <table style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Loker/Kolom</th>
                                    <th>Kategori</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($recent_workshop) > 0): ?>
                                    <?php while ($item = mysqli_fetch_assoc($recent_workshop)): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($item['tanggal_masuk'])); ?></td>
                                        <td>L<?php echo $item['loker_number']; ?>-K<?php echo $item['kolom_number']; ?></td>
                                        <td><?php echo $item['nama_kategori']; ?></td>
                                        <td><?php echo $item['nama_barang']; ?></td>
                                        <td><?php echo $item['jumlah']; ?> <?php echo $item['satuan']; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 20px; color: #95a5a6;">
                                            <i class="fas fa-info-circle"></i> Tidak ada barang masuk dalam 7 hari terakhir
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Gudang Recent -->
                <div class="card">
                    <h3 class="card-title" style="color: #2ecc71;">
                        <i class="fas fa-box-open"></i> Barang Baru Masuk (Gudang)
                    </h3>
                    <div class="table-container">
                        <table style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Loker/Kolom</th>
                                    <th>Kategori</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($recent_gudang) > 0): ?>
                                    <?php while ($item = mysqli_fetch_assoc($recent_gudang)): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($item['tanggal_masuk'])); ?></td>
                                        <td>L<?php echo $item['loker_number']; ?>-K<?php echo $item['kolom_number']; ?></td>
                                        <td><?php echo $item['nama_kategori']; ?></td>
                                        <td><?php echo $item['nama_barang']; ?></td>
                                        <td><?php echo $item['jumlah']; ?> <?php echo $item['satuan']; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 20px; color: #95a5a6;">
                                            <i class="fas fa-info-circle"></i> Tidak ada barang masuk dalam 7 hari terakhir
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Laporan Detail -->
            <div style="margin-bottom: 30px;">
                <!-- Filter Laporan -->
                <div class="card" style="margin-bottom: 20px;">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i> Filter Laporan Detail
                    </h3>
                    <form method="GET" action="" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Jenis</label>
                            <select class="form-control" name="jenis">
                                <option value="all">Semua (Workshop & Gudang)</option>
                                <option value="workshop">Workshop</option>
                                <option value="gudang">Gudang</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Loker</label>
                            <select class="form-control" name="loker">
                                <option value="all">Semua Loker</option>
                                <option value="1">Loker 1</option>
                                <option value="2">Loker 2</option>
                                <option value="3">Loker 3</option>
                                <option value="4">Loker 4</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Urutkan Berdasarkan</label>
                            <select class="form-control" name="order">
                                <option value="nama_barang">Nama Barang</option>
                                <option value="jumlah">Jumlah Stok</option>
                                <option value="tanggal_masuk">Tanggal Masuk</option>
                                <option value="kategori">Kategori</option>
                            </select>
                        </div>
                        
                        <div class="form-group" style="align-self: end;">
                            <button type="submit" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Query dinamis berdasarkan filter -->
                <?php
                $jenis = $_GET['jenis'] ?? 'all';
                $loker = $_GET['loker'] ?? 'all';
                $order = $_GET['order'] ?? 'nama_barang';
                
                // Query untuk Workshop
                $workshop_detail_query = "
                    SELECT 
                        'Workshop' as jenis,
                        wk.loker_number,
                        wk.kolom_number,
                        wk.nama_kategori,
                        gb.nama_barang,
                        gb.jumlah,
                        gb.satuan,
                        gb.tanggal_masuk,
                        gb.keterangan
                    FROM workshop_barang gb
                    JOIN workshop_kategori wk ON gb.kategori_id = wk.id
                    WHERE 1=1
                ";
                
                // Query untuk Gudang
                $gudang_detail_query = "
                    SELECT 
                        'Gudang' as jenis,
                        gk.loker_number,
                        gk.kolom_number,
                        gk.nama_kategori,
                        gb.nama_barang,
                        gb.jumlah,
                        gb.satuan,
                        gb.tanggal_masuk,
                        gb.keterangan
                    FROM gudang_barang gb
                    JOIN gudang_kategori gk ON gb.kategori_id = gk.id
                    WHERE 1=1
                ";
                
                // Apply filters
                if ($loker != 'all') {
                    $workshop_detail_query .= " AND wk.loker_number = '$loker'";
                    $gudang_detail_query .= " AND gk.loker_number = '$loker'";
                }
                
                // Combine queries based on jenis
                if ($jenis == 'workshop') {
                    $final_query = $workshop_detail_query;
                } elseif ($jenis == 'gudang') {
                    $final_query = $gudang_detail_query;
                } else {
                    $final_query = "($workshop_detail_query) UNION ALL ($gudang_detail_query)";
                }
                
                // Add ordering
                $order_map = [
                    'nama_barang' => 'nama_barang',
                    'jumlah' => 'jumlah DESC',
                    'tanggal_masuk' => 'tanggal_masuk DESC',
                    'kategori' => 'nama_kategori'
                ];
                $final_query .= " ORDER BY " . ($order_map[$order] ?? 'nama_barang');
                
                $detail_result = mysqli_query($conn, $final_query);
                $total_items = mysqli_num_rows($detail_result);
                ?>
                
                <!-- Detail Laporan -->
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 class="card-title">
                            <i class="fas fa-list"></i> Laporan Detail Inventaris
                        </h3>
                        <span style="background: #3498db; color: white; padding: 5px 10px; border-radius: 3px; font-size: 14px;">
                            <?php echo $total_items; ?> Barang
                        </span>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($total_items > 0): ?>
                                    <?php while ($item = mysqli_fetch_assoc($detail_result)): ?>
                                    <tr>
                                        <td>
                                            <span class="badge" style="background: <?php echo $item['jenis'] == 'Workshop' ? '#3498db' : '#27ae60'; ?>; color: white; padding: 3px 8px; border-radius: 3px;">
                                                <?php echo $item['jenis']; ?>
                                            </span>
                                        </td>
                                        <td>L<?php echo $item['loker_number']; ?>-K<?php echo $item['kolom_number']; ?></td>
                                        <td><?php echo $item['nama_kategori']; ?></td>
                                        <td><?php echo $item['nama_barang']; ?></td>
                                        <td><?php echo $item['jumlah']; ?> <?php echo $item['satuan']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($item['tanggal_masuk'])); ?></td>
                                        <td>
                                            <?php if ($item['keterangan']): ?>
                                                <span title="<?php echo htmlspecialchars($item['keterangan']); ?>" style="cursor: help;">
                                                    <?php echo strlen($item['keterangan']) > 30 ? substr($item['keterangan'], 0, 30) . '...' : $item['keterangan']; ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 40px; color: #95a5a6;">
                                            <i class="fas fa-box-open fa-2x" style="margin-bottom: 10px; display: block;"></i>
                                            Tidak ada data barang
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Export Options -->
                    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; display: flex; gap: 10px; justify-content: flex-end;">
                        <button class="btn btn-success" onclick="exportToExcel()">
                            <i class="fas fa-file-excel"></i> Export ke Excel
                        </button>
                        <button class="btn btn-danger" onclick="exportToPDF()">
                            <i class="fas fa-file-pdf"></i> Export ke PDF
                        </button>
                        <button class="btn btn-info" onclick="printReport()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Summary Statistics -->
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Statistik Ringkasan
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    <?php
                    // Top 5 Kategori dengan barang terbanyak
                    $top_categories_query = "
                        (SELECT 
                            'Workshop' as jenis,
                            wk.nama_kategori,
                            COUNT(gb.id) as jumlah_barang,
                            SUM(gb.jumlah) as total_stok
                        FROM workshop_barang gb
                        JOIN workshop_kategori wk ON gb.kategori_id = wk.id
                        GROUP BY wk.id
                        ORDER BY jumlah_barang DESC
                        LIMIT 5)
                        
                        UNION ALL
                        
                        (SELECT 
                            'Gudang' as jenis,
                            gk.nama_kategori,
                            COUNT(gb.id) as jumlah_barang,
                            SUM(gb.jumlah) as total_stok
                        FROM gudang_barang gb
                        JOIN gudang_kategori gk ON gb.kategori_id = gk.id
                        GROUP BY gk.id
                        ORDER BY jumlah_barang DESC
                        LIMIT 5)
                        
                        ORDER BY jumlah_barang DESC
                        LIMIT 10
                    ";
                    
                    $top_categories = mysqli_query($conn, $top_categories_query);
                    ?>
                    
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 8px;">
                            <i class="fas fa-star"></i> Top 10 Kategori
                        </h4>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php while ($category = mysqli_fetch_assoc($top_categories)): ?>
                                <div style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <div style="font-weight: 500; color: #2c3e50;"><?php echo $category['nama_kategori']; ?></div>
                                            <div style="font-size: 11px; color: #7f8c8d;">
                                                <span class="badge" style="background: <?php echo $category['jenis'] == 'Workshop' ? '#3498db' : '#27ae60'; ?>; color: white; padding: 1px 5px; border-radius: 2px; font-size: 10px;">
                                                    <?php echo $category['jenis']; ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-weight: bold; color: #2c3e50;"><?php echo $category['jumlah_barang']; ?> barang</div>
                                            <div style="font-size: 11px; color: #27ae60;"><?php echo $category['total_stok']; ?> unit</div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    
                    <?php
                    // Stok berdasarkan loker
                    $stock_by_loker_query = "
                        SELECT 
                            'Workshop' as jenis,
                            wk.loker_number,
                            COUNT(gb.id) as jumlah_barang,
                            SUM(gb.jumlah) as total_stok
                        FROM workshop_barang gb
                        JOIN workshop_kategori wk ON gb.kategori_id = wk.id
                        GROUP BY wk.loker_number
                        
                        UNION ALL
                        
                        SELECT 
                            'Gudang' as jenis,
                            gk.loker_number,
                            COUNT(gb.id) as jumlah_barang,
                            SUM(gb.jumlah) as total_stok
                        FROM gudang_barang gb
                        JOIN gudang_kategori gk ON gb.kategori_id = gk.id
                        GROUP BY gk.loker_number
                        
                        ORDER BY jenis, loker_number
                    ";
                    
                    $stock_by_loker = mysqli_query($conn, $stock_by_loker_query);
                    ?>
                    
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 8px;">
                            <i class="fas fa-archive"></i> Stok per Loker
                        </h4>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php while ($loker_data = mysqli_fetch_assoc($stock_by_loker)): ?>
                                <div style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <div style="font-weight: 500; color: #2c3e50;">
                                                Loker <?php echo $loker_data['loker_number']; ?> 
                                                <span class="badge" style="background: <?php echo $loker_data['jenis'] == 'Workshop' ? '#3498db' : '#27ae60'; ?>; color: white; padding: 1px 5px; border-radius: 2px; font-size: 10px; margin-left: 5px;">
                                                    <?php echo $loker_data['jenis']; ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-weight: bold; color: #2c3e50;"><?php echo $loker_data['jumlah_barang']; ?> barang</div>
                                            <div style="font-size: 11px; color: #27ae60;"><?php echo $loker_data['total_stok']; ?> unit</div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .badge-danger { background-color: #e74c3c; color: white; }
            .badge-warning { background-color: #f39c12; color: white; }
            .badge-info { background-color: #3498db; color: white; }
            .badge-success { background-color: #27ae60; color: white; }
            
            .card {
                background-color: white;
                border-radius: 8px;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                margin-bottom: 20px;
                border-top: 4px solid;
            }
            
            .table-container {
                overflow-x: auto;
                margin-top: 15px;
            }
        </style>

        <script>
            function exportToExcel() {
                alert('Fitur export ke Excel akan segera tersedia!');
                // Implementasi export Excel di sini
            }
            
            function exportToPDF() {
                alert('Fitur export ke PDF akan segera tersedia!');
                // Implementasi export PDF di sini
            }
            
            function printReport() {
                window.print();
            }
        </script>
    </div>
</body>
</html>