<?php
// เริ่มต้นใช้งาน db.php เพื่อโหลด Session และเชื่อมต่อฐานข้อมูล
require_once 'db.php';

// ตรวจสอบชื่อไฟล์หน้าปัจจุบันเพื่อแยกแยะธีม สว่าง/มืด
$current_page = basename($_SERVER['PHP_SELF']);
$body_class = 'theme-dark'; // โทนมืดเป็นค่าเริ่มต้น (เพื่อความปลอดภัยและการนำเสนอการ์ด)

if ($current_page === 'index.php' || $current_page === 'Favorite.php' || $current_page === 'favorite.php') {
    $body_class = 'theme-light'; // หน้า Home และ Favorite เป็นโทน Noir Monochrome
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Card Gallery & Portfolio</title>
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Meta Descriptions (SEO Best Practices) -->
    <meta name="description" content="พอร์ตโฟลิโอดิจิทัลและคลังสะสมการ์ดซื้อขายสไตล์ Cyberpunk ล้ำยุค นำเสนอสไตล์การออกแบบสุดหรูสีสันนีออน RGB">
    <meta name="keywords" content="Cyberpunk, Portfolio, Card Collection, Trading Card, Web Developer, Web Designer, Neon RGB">
    <meta name="author" content="Cyber Creator">
</head>
<body class="<?= $body_class ?>">

    <!-- Background Particle Canvas -->
    <canvas id="particle-canvas"></canvas>

    <!-- Custom Cursor -->
    <div class="custom-cursor" id="custom-cursor"></div>
    <div class="custom-cursor-glow" id="custom-cursor-glow"></div>

    <!-- Cyberpunk Diagnostic Loading Screen -->
    <div class="loading-screen" id="loading-screen">
        <div class="loading-logo">SYSTEM LOADING<span>...</span></div>
        <div class="loading-bar-wrapper">
            <div class="loading-bar-progress" id="loading-progress"></div>
        </div>
    </div>

    <!-- Premium Navigation Bar -->
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">CYBER<span>PORTFOLIO</span></a>
        <button class="navbar-toggle" id="navbar-toggle" aria-label="เปิดเมนูนำทาง">
            <i class="fa-solid fa-bars"></i>
        </button>
        <ul class="navbar-links" id="navbar-links">
            <li><a href="index.php" <?= $current_page === 'index.php' ? 'style="color: var(--accent-primary);"' : '' ?>>HOME</a></li>
            <li><a href="collection.php" <?= $current_page === 'collection.php' ? 'style="color: var(--accent-primary);"' : '' ?>>COLLECTION</a></li>
            <li><a href="movie.php" <?= ($current_page === 'movie.php') ? 'style="color: var(--accent-primary);"' : '' ?>>MOVIE</a></li>
            <li><a href="secret.php" <?= $current_page === 'secret.php' ? 'style="color: #ff3355; text-shadow: 0 0 10px rgba(255, 51, 85, 0.4);"' : 'style="color: #ff5573;"' ?> class="secret-nav-link"><i class="fa-solid fa-lock" style="font-size: 13px; margin-right: 3px;"></i> CLASSIFIED</a></li>
            <li><a href="favorite.php" <?= ($current_page === 'Favorite.php' || $current_page === 'favorite.php') ? 'style="color: var(--accent-primary);"' : '' ?>>FAVORITE</a></li>
        </ul>
    </nav>

    <!-- Main Content Container -->
    <div class="app-container">
