<?php
include '../db/config.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil pengaturan dari database
$user_id = $_SESSION['user_id'] ?? 1;
$settings_query = "SELECT * FROM user_settings WHERE user_id = '$user_id'";
$settings_result = mysqli_query($conn, $settings_query);
$settings = mysqli_fetch_assoc($settings_result);

// Jika belum ada pengaturan, buat default
if (!$settings) {
    $default_settings = [
        'dark_mode' => 0,
        'notifications' => 1,
        'email_notifications' => 0,
        'items_per_page' => 20,
        'auto_refresh' => 0,
        'refresh_interval' => 30
    ];
    
    // Buat pengaturan default
    $insert_query = "INSERT INTO user_settings (user_id, dark_mode, notifications, email_notifications, items_per_page, auto_refresh, refresh_interval) 
                    VALUES ('$user_id', 0, 1, 0, 20, 0, 30)";
    mysqli_query($conn, $insert_query);
    
    $settings = $default_settings;
}

// Proses update pengaturan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dark_mode = isset($_POST['dark_mode']) ? 1 : 0;
    $notifications = isset($_POST['notifications']) ? 1 : 0;
    $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
    $items_per_page = clean_input($_POST['items_per_page']);
    $auto_refresh = isset($_POST['auto_refresh']) ? 1 : 0;
    $refresh_interval = clean_input($_POST['refresh_interval']);
    
    // Update pengaturan di database
    $update_query = "UPDATE user_settings SET 
                    dark_mode = '$dark_mode',
                    notifications = '$notifications',
                    email_notifications = '$email_notifications',
                    items_per_page = '$items_per_page',
                    auto_refresh = '$auto_refresh',
                    refresh_interval = '$refresh_interval',
                    updated_at = NOW()
                    WHERE user_id = '$user_id'";
    
    if (mysqli_query($conn, $update_query)) {
        $success_msg = "Pengaturan berhasil diperbarui!";
        
        // Update session
        $_SESSION['dark_mode'] = $dark_mode;
        $_SESSION['settings_updated'] = true;
        
        // Redirect ke halaman sebelumnya
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $referer");
        exit();
    } else {
        $error_msg = "Gagal memperbarui pengaturan: " . mysqli_error($conn);
    }
}

// Set current page untuk sidebar
$current_page = 'settings.php';
include 'template.php';
?>

<!DOCTYPE html>
<html lang="id" data-theme="<?php echo $settings['dark_mode'] ? 'dark' : 'light'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - IT Solo Balapan</title>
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
            --card-bg: #ffffff;
            --card-border: #e0e6ed;
            --text-color: #212529;
            --bg-color: #f5f7fa;
        }
        
        [data-theme="dark"] {
            --primary: #4dabf7;
            --primary-dark: #339af0;
            --secondary: #ff6b6b;
            --light: #343a40;
            --dark: #f8f9fa;
            --gray: #adb5bd;
            --gray-light: #495057;
            --card-bg: #2d3748;
            --card-border: #4a5568;
            --text-color: #e2e8f0;
            --bg-color: #1a202c;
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
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .settings-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .settings-header {
            margin-bottom: 30px;
        }
        
        .settings-title {
            font-size: 28px;
            color: var(--primary);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .settings-subtitle {
            color: var(--gray);
            font-size: 16px;
        }
        
        /* Settings Card */
        .settings-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
        }
        
        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary);
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            background-color: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
        }
        
        .card-title {
            font-size: 20px;
            color: var(--text-color);
            font-weight: 600;
        }
        
        /* Setting Item */
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .setting-info {
            flex: 1;
        }
        
        .setting-title {
            font-weight: 500;
            color: var(--text-color);
            margin-bottom: 5px;
        }
        
        .setting-description {
            font-size: 14px;
            color: var(--gray);
        }
        
        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: var(--primary);
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }
        
        /* Select and Input */
        .setting-control {
            min-width: 150px;
        }
        
        .form-select, .form-input {
            padding: 8px 12px;
            border: 1px solid var(--card-border);
            border-radius: 6px;
            background-color: var(--card-bg);
            color: var(--text-color);
            font-size: 14px;
            width: 100%;
        }
        
        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(var(--primary-rgb), 0.1);
        }
        
        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: var(--gray-light);
            color: var(--text-color);
        }
        
        .btn-secondary:hover {
            background-color: var(--gray);
        }
        
        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid transparent;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        /* Theme Preview */
        .theme-preview {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        
        .theme-option {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            border: 3px solid transparent;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .theme-option:hover {
            transform: translateY(-5px);
        }
        
        .theme-option.active {
            border-color: var(--primary);
        }
        
        .theme-header {
            height: 40px;
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .theme-content {
            height: 80px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .theme-title {
            font-weight: 500;
        }
        
        /* Light Theme */
        .theme-light .theme-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e6ed;
        }
        
        .theme-light .theme-content {
            background-color: #f5f7fa;
        }
        
        /* Dark Theme */
        .theme-dark .theme-header {
            background-color: #2d3748;
            border-bottom: 1px solid #4a5568;
        }
        
        .theme-dark .theme-content {
            background-color: #1a202c;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .setting-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .setting-control {
                width: 100%;
            }
            
            .theme-preview {
                flex-direction: column;
            }
            
            .settings-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar sudah include dari template.php -->
    
    <div class="main-content">
        <div class="settings-container">
            <!-- Header -->
            <div class="settings-header">
                <h1 class="settings-title">
                    <i class="fas fa-cog"></i> Pengaturan Sistem
                </h1>
                <p class="settings-subtitle">Kelola preferensi dan pengaturan aplikasi</p>
            </div>
            
            <!-- Alert Messages -->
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
            
            <!-- Settings Form -->
            <form method="POST" action="">
                <!-- Tampilan Theme -->
                <div class="settings-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <div>
                            <h2 class="card-title">Tampilan</h2>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-title">Mode Gelap</div>
                            <div class="setting-description">Aktifkan tema gelap untuk mengurangi ketegangan mata</div>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" name="dark_mode" id="darkModeToggle" <?php echo $settings['dark_mode'] ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Theme Preview -->
                    <div class="theme-preview" id="themePreview">
                        <div class="theme-option theme-light <?php echo !$settings['dark_mode'] ? 'active' : ''; ?>" data-theme="light">
                            <div class="theme-header">
                                <div style="width: 20px; height: 20px; background-color: #0047AB; border-radius: 4px;"></div>
                                <div style="flex: 1; height: 20px; background-color: #e0e6ed; border-radius: 4px;"></div>
                            </div>
                            <div class="theme-content">
                                <div style="height: 12px; background-color: #212529; border-radius: 2px; width: 70%;"></div>
                                <div style="height: 8px; background-color: #6c757d; border-radius: 2px; width: 50%;"></div>
                            </div>
                        </div>
                        
                        <div class="theme-option theme-dark <?php echo $settings['dark_mode'] ? 'active' : ''; ?>" data-theme="dark">
                            <div class="theme-header">
                                <div style="width: 20px; height: 20px; background-color: #4dabf7; border-radius: 4px;"></div>
                                <div style="flex: 1; height: 20px; background-color: #4a5568; border-radius: 4px;"></div>
                            </div>
                            <div class="theme-content">
                                <div style="height: 12px; background-color: #e2e8f0; border-radius: 2px; width: 70%;"></div>
                                <div style="height: 8px; background-color: #adb5bd; border-radius: 2px; width: 50%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Notifikasi -->
                <div class="settings-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div>
                            <h2 class="card-title">Notifikasi</h2>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-title">Notifikasi Sistem</div>
                            <div class="setting-description">Terima notifikasi untuk update dan aktivitas penting</div>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" name="notifications" <?php echo $settings['notifications'] ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-title">Notifikasi Email</div>
                            <div class="setting-description">Kirim notifikasi ke email Anda</div>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" name="email_notifications" <?php echo $settings['email_notifications'] ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Tampilan Data -->
                <div class="settings-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-table"></i>
                        </div>
                        <div>
                            <h2 class="card-title">Tampilan Data</h2>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-title">Item per Halaman</div>
                            <div class="setting-description">Jumlah data yang ditampilkan per halaman</div>
                        </div>
                        <div class="setting-control">
                            <select name="items_per_page" class="form-select">
                                <option value="10" <?php echo $settings['items_per_page'] == 10 ? 'selected' : ''; ?>>10 item</option>
                                <option value="20" <?php echo $settings['items_per_page'] == 20 ? 'selected' : ''; ?>>20 item</option>
                                <option value="30" <?php echo $settings['items_per_page'] == 30 ? 'selected' : ''; ?>>30 item</option>
                                <option value="50" <?php echo $settings['items_per_page'] == 50 ? 'selected' : ''; ?>>50 item</option>
                                <option value="100" <?php echo $settings['items_per_page'] == 100 ? 'selected' : ''; ?>>100 item</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-title">Auto Refresh</div>
                            <div class="setting-description">Refresh otomatis data setiap beberapa menit</div>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" name="auto_refresh" id="autoRefreshToggle" <?php echo $settings['auto_refresh'] ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item" id="refreshIntervalSetting" style="<?php echo !$settings['auto_refresh'] ? 'display: none;' : ''; ?>">
                        <div class="setting-info">
                            <div class="setting-title">Interval Refresh</div>
                            <div class="setting-description">Waktu refresh otomatis (dalam detik)</div>
                        </div>
                        <div class="setting-control">
                            <input type="number" name="refresh_interval" class="form-input" 
                                   value="<?php echo $settings['refresh_interval']; ?>" 
                                   min="10" max="300" step="10">
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="settings-card">
                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" onclick="resetToDefault()">
                            <i class="fas fa-undo"></i> Reset Default
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle Auto Refresh Interval
        const autoRefreshToggle = document.getElementById('autoRefreshToggle');
        const refreshIntervalSetting = document.getElementById('refreshIntervalSetting');
        
        if (autoRefreshToggle) {
            autoRefreshToggle.addEventListener('change', function() {
                if (this.checked) {
                    refreshIntervalSetting.style.display = 'flex';
                } else {
                    refreshIntervalSetting.style.display = 'none';
                }
            });
        }
        
        // Theme Preview
        const themeOptions = document.querySelectorAll('.theme-option');
        const darkModeToggle = document.getElementById('darkModeToggle');
        
        themeOptions.forEach(option => {
            option.addEventListener('click', function() {
                const theme = this.getAttribute('data-theme');
                
                // Update active class
                themeOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                
                // Update toggle switch
                darkModeToggle.checked = theme === 'dark';
                
                // Preview theme change
                document.documentElement.setAttribute('data-theme', theme);
            });
        });
        
        // Dark Mode Toggle
        if (darkModeToggle) {
            darkModeToggle.addEventListener('change', function() {
                const theme = this.checked ? 'dark' : 'light';
                
                // Update theme preview
                themeOptions.forEach(opt => {
                    opt.classList.remove('active');
                    if (opt.getAttribute('data-theme') === theme) {
                        opt.classList.add('active');
                    }
                });
                
                // Preview theme change
                document.documentElement.setAttribute('data-theme', theme);
            });
        }
        
        // Reset to Default
        function resetToDefault() {
            if (confirm('Apakah Anda yakin ingin mengembalikan semua pengaturan ke nilai default?')) {
                // Reset form values
                darkModeToggle.checked = false;
                document.querySelector('input[name="notifications"]').checked = true;
                document.querySelector('input[name="email_notifications"]').checked = false;
                document.querySelector('select[name="items_per_page"]').value = '20';
                document.querySelector('input[name="auto_refresh"]').checked = false;
                document.querySelector('input[name="refresh_interval"]').value = '30';
                
                // Update UI
                refreshIntervalSetting.style.display = 'none';
                themeOptions.forEach(opt => {
                    opt.classList.remove('active');
                    if (opt.getAttribute('data-theme') === 'light') {
                        opt.classList.add('active');
                    }
                });
                
                // Reset theme preview
                document.documentElement.setAttribute('data-theme', 'light');
                
                alert('Pengaturan telah direset ke nilai default. Klik "Simpan Perubahan" untuk menyimpan.');
            }
        }
        
        // Apply theme from settings on page load
        document.addEventListener('DOMContentLoaded', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            console.log('Current theme:', currentTheme);
        });
    </script>
</body>
</html>