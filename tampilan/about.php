<?php
include '../db/config.php';
include 'template.php';
?>
        <div class="content-box">
            <h2 style="margin-bottom: 20px; color: #2c3e50;">Tentang Sistem</h2>
            
            <div class="card" style="margin-bottom: 20px;">
                <h3 class="card-title">Sistem Manajemen Gudang</h3>
                <p style="color: #34495e; margin-bottom: 15px; line-height: 1.6;">
                    Sistem ini dirancang untuk membantu pengelolaan inventaris barang di ruang Workshop dan Gudang dengan cara yang terstruktur dan efisien.
                </p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 10px;">Fitur Utama</h4>
                        <ul style="color: #34495e; padding-left: 20px;">
                            <li>Manajemen Workshop dengan 3 loker</li>
                            <li>Manajemen Gudang dengan 4 loker</li>
                            <li>Konfigurasi kolom yang fleksibel</li>
                            <li>Laporan lengkap inventaris</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 10px;">Spesifikasi</h4>
                        <ul style="color: #34495e; padding-left: 20px;">
                            <li>Workshop: 3 loker x 5 kolom</li>
                            <li>Gudang: 4 loker x kolom dinamis</li>
                            <li>Database: MySQL</li>
                            <li>Bahasa: PHP, HTML, CSS, JavaScript</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <h3 class="card-title">Kontak & Informasi</h3>
                <p style="color: #34495e; margin-bottom: 15px;">
                    Sistem dikembangkan untuk keperluan manajemen inventaris kantor.
                </p>
                
                <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 15px;">
                    <p style="color: #2c3e50; font-weight: 500; margin-bottom: 5px;">
                        <i class="fas fa-info-circle"></i> Informasi Penggunaan
                    </p>
                    <p style="color: #34495e; font-size: 14px;">
                        Untuk bantuan penggunaan sistem, silakan hubungi administrator sistem.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>