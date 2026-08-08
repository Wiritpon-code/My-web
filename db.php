<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "cyber_cards";

// เชื่อมต่อไปยัง MySQL ก่อนเพื่อตรวจสอบและสร้างฐานข้อมูล
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// สร้างฐานข้อมูลหากไม่มี
$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

// เลือกฐานข้อมูล
$conn->select_db($db);

// สร้างตารางการ์ดสะสมหากไม่มีในระบบ
$createTableSQL = "
CREATE TABLE IF NOT EXISTS cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    views INT DEFAULT 0,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_secret INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if (!$conn->query($createTableSQL)) {
    die("Table Creation Failed: " . $conn->error);
}

// ตรวจสอบโครงสร้างตารางว่ามีคอลัมน์ is_secret หรือยัง (กรณีตารางถูกสร้างไปก่อนหน้าแล้ว)
$checkColumn = $conn->query("SHOW COLUMNS FROM `cards` LIKE 'is_secret'");
if ($checkColumn && $checkColumn->num_rows === 0) {
    $conn->query("ALTER TABLE `cards` ADD COLUMN `is_secret` INT DEFAULT 0");
}
?>