<?php
// File: hapus.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// DEBUG: Cek apakah file diakses
error_log("=== HAPUS.PHP DIAKSES ===");
error_log("GET ID: " . ($_GET['id'] ?? 'tidak ada'));
error_log("Session username: " . ($_SESSION['username'] ?? 'tidak login'));

// Koneksi database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=belajar;charset=utf8mb4", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Cek login
if (!isset($_SESSION['username'])) {
    error_log("User tidak login, redirect ke login.php");
    header('Location: login.php');
    exit;
}

// Cek apakah ada parameter ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    error_log("Proses hapus ID: $id untuk user: " . $_SESSION['username']);
    
    // Validasi ID harus angka
    if (!is_numeric($id)) {
        $_SESSION['error'] = 'ID tidak valid!';
        error_log("ID tidak valid: $id");
        header('Location: index.php');
        exit;
    }
    
    try {
        // Hapus data dari database
        $stmt = $pdo->prepare("DELETE FROM evaluations WHERE id = ? AND username = ?");
        $stmt->execute([$id, $_SESSION['username']]);
        
        // Cek apakah ada data yang terhapus
        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = 'Data berhasil dihapus!';
            error_log("Data ID $id berhasil dihapus");
        } else {
            $_SESSION['error'] = 'Data tidak ditemukan atau tidak bisa dihapus!';
            error_log("Data ID $id tidak ditemukan untuk user: " . $_SESSION['username']);
        }
        
    } catch (PDOException $e) {
        error_log("Error hapus data: " . $e->getMessage());
        $_SESSION['error'] = 'Gagal menghapus data!';
    }
} else {
    $_SESSION['error'] = 'ID tidak ditemukan!';
    error_log("Tidak ada parameter ID");
}

// Redirect kembali ke index
error_log("Redirect ke index.php");
header('Location: index.php');
exit;
?>