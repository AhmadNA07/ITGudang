<?php
// navbar.php
$menu_items = [
    'index.php' => 'Dashboard',
    'workshop.php' => 'Workshop',
    'gudang.php' => 'Gudang',
    'laporan.php' => 'Laporan',
    'about.php' => 'Tentang'
];

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-container">
        <div class="logo">
            <i class="fas fa-warehouse"></i>
            <h1>Warehouse System</h1>
        </div>
        
        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>
        
        <ul class="nav-menu" id="navMenu">
            <?php foreach($menu_items as $url => $title): ?>
                <li class="nav-item <?php echo ($current_page == $url) ? 'active' : ''; ?>">
                    <a href="<?php echo $url; ?>">
                        <?php 
                        $icons = [
                            'index.php' => 'fas fa-home',
                            'workshop.php' => 'fas fa-tools',
                            'gudang.php' => 'fas fa-boxes',
                            'laporan.php' => 'fas fa-chart-bar',
                            'about.php' => 'fas fa-info-circle'
                        ];
                        ?>
                        <i class="<?php echo $icons[$url]; ?>"></i>
                        <span><?php echo $title; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

<script>
    // Toggle menu mobile
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.innerHTML = navMenu.classList.contains('active') 
            ? '<i class="fas fa-times"></i>' 
            : '<i class="fas fa-bars"></i>';
    });
    
    // Close menu when clicking outside on mobile
    document.addEventListener('click', (event) => {
        if (!hamburger.contains(event.target) && !navMenu.contains(event.target)) {
            navMenu.classList.remove('active');
            hamburger.innerHTML = '<i class="fas fa-bars"></i>';
        }
    });
</script>