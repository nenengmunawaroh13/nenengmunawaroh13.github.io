<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'belajar');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session Start
session_start();

// Fungsi Koneksi Database
function getPDO() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}

// Fungsi Check Login
function checkLogin() {
    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }
}

// Fungsi Escape Output
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>