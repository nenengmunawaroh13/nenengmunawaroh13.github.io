<?php
// File: riwayat.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Koneksi database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=belajar;charset=utf8mb4", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil semua riwayat dengan pagination
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$stmt_count = $pdo->prepare("SELECT COUNT(*) as total FROM evaluations WHERE username = ?");
$stmt_count->execute([$_SESSION['username']]);
$total_data = $stmt_count->fetch()['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data dengan pagination
$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE username = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $_SESSION['username'], PDO::PARAM_STR);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$riwayat = $stmt->fetchAll();

// Statistik lengkap
$stmt_stats = $pdo->prepare("
    SELECT 
        COUNT(*) as total,
        AVG(kualitas) as avg_kualitas,
        AVG(berat) as avg_berat,
        AVG(permintaan) as avg_permintaan,
        AVG(harga) as avg_harga,
        MIN(harga) as min_harga,
        MAX(harga) as max_harga,
        SUM(total_harga) as total_keseluruhan
    FROM evaluations 
    WHERE username = ?
");
$stmt_stats->execute([$_SESSION['username']]);
$stats = $stmt_stats->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Lengkap - Fuzzy Durian</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #4F46E5;
      --primary-light: #6366F1;
      --primary-dark: #3730A3;
      --secondary: #8B5CF6;
      --accent: #10B981;
      --accent-light: #34D399;
      --warning: #F59E0B;
      --danger: #EF4444;
      --light: #F8FAFC;
      --lighter: #F9FAFB;
      --dark: #1E293B;
      --dark-light: #334155;
      --gray: #64748B;
      --gray-light: #CBD5E1;
      --light-gray: #F1F5F9;
      --border: #E2E8F0;
      --shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.08);
      --radius: 12px;
      --radius-sm: 8px;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
      color: var(--dark);
      min-height: 100vh;
    }
    
    /* Layout utama */
    .app-container {
      display: flex;
      min-height: 100vh;
      background: var(--light);
    }
    
    /* Sidebar dengan efek glassmorphism */
    .sidebar {
      width: 260px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-right: 1px solid rgba(226, 232, 240, 0.8);
      padding: 25px 0;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      box-shadow: var(--shadow);
      z-index: 1000;
    }
    
    .sidebar-header {
      padding: 0 25px;
      margin-bottom: 30px;
    }
    
    .logo-container {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .logo-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 22px;
      box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
    }
    
    .logo-text h4 {
      font-size: 18px;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
    }
    
    .logo-text p {
      font-size: 12px;
      color: var(--gray);
      margin: 0;
      opacity: 0.8;
    }
    
    .menu-section {
      padding: 0 20px;
      margin-bottom: 30px;
    }
    
    .menu-title {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--gray);
      margin-bottom: 15px;
      font-weight: 600;
    }
    
    .nav-link {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 12px 15px;
      color: var(--gray);
      text-decoration: none;
      border-radius: var(--radius-sm);
      margin-bottom: 8px;
      transition: all 0.3s ease;
      font-size: 14px;
      font-weight: 500;
    }
    
    .nav-link i {
      width: 24px;
      height: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      color: var(--gray);
    }
    
    .nav-link:hover {
      background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(139, 92, 246, 0.05));
      color: var(--primary);
      transform: translateX(5px);
    }
    
    .nav-link:hover i {
      color: var(--primary);
    }
    
    .nav-link.active {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
    }
    
    .nav-link.active i {
      color: white;
    }
    
    .user-section {
      position: absolute;
      bottom: 25px;
      left: 25px;
      right: 25px;
      padding: 20px;
      background: rgba(248, 250, 252, 0.8);
      border-radius: var(--radius);
      border: 1px solid var(--border);
    }
    
    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 15px;
    }
    
    .user-avatar {
      width: 45px;
      height: 45px;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 18px;
      box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }
    
    .user-details h6 {
      font-size: 14px;
      font-weight: 600;
      color: var(--dark);
      margin: 0;
    }
    
    .user-details p {
      font-size: 12px;
      color: var(--gray);
      margin: 0;
    }
    
    .logout-btn {
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      padding: 12px;
      background: var(--lighter);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      color: var(--danger);
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .logout-btn:hover {
      background: var(--danger);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
    }
    
    /* Main Content */
    .main-content {
      flex: 1;
      margin-left: 260px;
      padding: 30px;
      min-height: 100vh;
    }
    
    /* Page Header */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding: 25px;
      background: white;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      border: 1px solid var(--border);
    }
    
    .page-title h2 {
      font-size: 28px;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .page-title p {
      font-size: 15px;
      color: var(--gray);
      margin: 5px 0 0 0;
    }
    
    .header-actions {
      display: flex;
      gap: 15px;
      align-items: center;
    }
    
    .export-btn {
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      color: white;
      border: none;
      border-radius: var(--radius-sm);
      padding: 12px 25px;
      font-size: 14px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    .export-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 30px rgba(16, 185, 129, 0.4);
    }
    
    .btn-icon {
      width: 50px;
      height: 50px;
      background: white;
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      font-size: 18px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .btn-icon:hover {
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
    }
    
    /* Stats Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .stats-card {
      background: linear-gradient(135deg, white 0%, #fafafa 100%);
      border-radius: var(--radius);
      padding: 25px;
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .stats-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
    }
    
    .stats-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(139, 92, 246, 0.1));
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      font-size: 24px;
      color: var(--primary);
    }
    
    .stats-value {
      font-size: 32px;
      font-weight: 800;
      color: var(--dark);
      margin: 10px 0;
      line-height: 1;
    }
    
    .stats-label {
      font-size: 14px;
      color: var(--gray);
      font-weight: 500;
      margin: 0;
    }
    
    /* Main Card */
    .card-main {
      background: white;
      border-radius: var(--radius);
      padding: 30px;
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      margin-bottom: 30px;
    }
    
    .card-title {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 25px;
      padding-bottom: 20px;
      border-bottom: 2px solid var(--light-gray);
    }
    
    .title-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .card-icon {
      width: 55px;
      height: 55px;
      background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(139, 92, 246, 0.1));
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      font-size: 22px;
    }
    
    .card-title h5 {
      font-size: 20px;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
    }
    
    .card-title p {
      font-size: 14px;
      color: var(--gray);
      margin: 5px 0 0 0;
    }
    
    /* Table Styling */
    .table-responsive {
      border-radius: var(--radius-sm);
      border: 1px solid var(--border);
      overflow: hidden;
      background: white;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
    }
    
    .table {
      margin: 0;
      font-size: 14px;
      color: var(--dark-light);
      border-collapse: separate;
      border-spacing: 0;
    }
    
    .table thead th {
      background: linear-gradient(135deg, var(--lighter), #f5f7fa);
      color: var(--dark);
      font-weight: 600;
      text-transform: uppercase;
      font-size: 12px;
      letter-spacing: 0.5px;
      padding: 18px 15px;
      border: none;
      white-space: nowrap;
    }
    
    .table tbody tr {
      transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
      background: linear-gradient(135deg, rgba(79, 70, 229, 0.02), rgba(139, 92, 246, 0.02));
      transform: scale(1.001);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .table tbody td {
      padding: 18px 15px;
      border-top: 1px solid var(--light-gray);
      vertical-align: middle;
      font-weight: 500;
    }
    
    /* Badge Styling */
    .badge-sm {
      display: inline-flex;
      align-items: center;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      white-space: nowrap;
      gap: 5px;
    }
    
    .badge-quality-high {
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.15));
      color: #047857;
      border: 1px solid rgba(16, 185, 129, 0.2);
    }
    
    .badge-quality-med {
      background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(251, 191, 36, 0.15));
      color: #B45309;
      border: 1px solid rgba(245, 158, 11, 0.2);
    }
    
    .badge-quality-low {
      background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(248, 113, 113, 0.15));
      color: #B91C1C;
      border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    .badge-demand-high {
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.15));
      color: #047857;
      border: 1px solid rgba(16, 185, 129, 0.2);
    }
    
    .badge-demand-med {
      background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(251, 191, 36, 0.15));
      color: #B45309;
      border: 1px solid rgba(245, 158, 11, 0.2);
    }
    
    .badge-demand-low {
      background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(248, 113, 113, 0.15));
      color: #B91C1C;
      border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    /* Action Buttons */
    .action-buttons {
      display: flex;
      gap: 8px;
      justify-content: center;
    }
    
    .btn-action-sm {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 14px;
    }
    
    .btn-delete-sm {
      background: linear-gradient(135deg, #EF4444, #F87171);
      box-shadow: 0 5px 15px rgba(239, 68, 68, 0.2);
    }
    
    .btn-delete-sm:hover {
      transform: translateY(-2px) scale(1.05);
      box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }
    
    /* Pagination */
    .pagination-custom {
      margin-top: 30px;
    }
    
    .pagination-custom .page-link {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gray);
      border: 1px solid var(--border);
      margin: 0 5px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .pagination-custom .page-item.active .page-link {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-color: transparent;
      color: white;
      box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
    }
    
    .pagination-custom .page-link:hover {
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      border-color: transparent;
      color: white;
      transform: translateY(-2px);
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
    }
    
    .empty-state i {
      font-size: 70px;
      color: var(--gray-light);
      margin-bottom: 20px;
      opacity: 0.5;
    }
    
    .empty-state h4 {
      font-size: 18px;
      color: var(--gray);
      margin-bottom: 10px;
    }
    
    .empty-state p {
      color: var(--gray-light);
      font-size: 14px;
    }
    
    /* Summary Footer */
    .summary-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid var(--light-gray);
      font-size: 13px;
      color: var(--gray);
    }
    
    /* Responsive */
    @media (max-width: 1200px) {
      .sidebar {
        width: 80px;
      }
      
      .sidebar .logo-text,
      .sidebar .menu-title,
      .sidebar .user-details,
      .sidebar .nav-link span {
        display: none;
      }
      
      .sidebar .logo-container {
        justify-content: center;
      }
      
      .sidebar .nav-link {
        justify-content: center;
        padding: 15px;
      }
      
      .sidebar .user-info {
        justify-content: center;
      }
      
      .main-content {
        margin-left: 80px;
      }
    }
    
    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      
      .main-content {
        margin-left: 0;
        padding: 20px;
      }
      
      .page-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
      }
      
      .header-actions {
        width: 100%;
        justify-content: center;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
    }
    
    /* Animation */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .fade-in {
      animation: fadeIn 0.5s ease-out;
    }
  </style>
</head>
<body>

<div class="app-container">
  <!-- SIDEBAR -->
  <div class="sidebar fade-in">
    <div class="sidebar-header">
      <div class="logo-container">
        <div class="logo-icon">
          <i class="fas fa-crown"></i>
        </div>
        <div class="logo-text">
          <h4>Fuzzy Durian</h4>
          <p>Sistem Harga Optimal</p>
        </div>
      </div>
    </div>
    
    <div class="menu-section">
      <div class="menu-title">Menu Utama</div>
      <a href="index.php" class="nav-link">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
      </a>
      <a href="analisis.php" class="nav-link">
        <i class="fas fa-chart-bar"></i>
        <span>Analisis</span>
      </a>
      <a href="riwayat.php" class="nav-link active">
        <i class="fas fa-history"></i>
        <span>Riwayat Lengkap</span>
      </a>
      <a href="aturan.php" class="nav-link">
        <i class="fas fa-list-check"></i>
        <span>Aturan Fuzzy</span>
      </a>
    </div>
    
    <div class="menu-section">
      <div class="menu-title">Pengaturan</div>
      <a href="profil.php" class="nav-link">
        <i class="fas fa-user-cog"></i>
        <span>Profil Pengguna</span>
      </a>
      <a href="#" class="nav-link" onclick="alert('Fitur ekspor akan segera tersedia')">
        <i class="fas fa-file-export"></i>
        <span>Ekspor Data</span>
      </a>
    </div>
    
    <div class="user-section">
      <div class="user-info">
        <div class="user-avatar">
          <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
        </div>
        <div class="user-details">
          <h6><?= htmlspecialchars($_SESSION['username']) ?></h6>
          <p>Admin Durian</p>
        </div>
      </div>
      <a href="logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        <span>Keluar</span>
      </a>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <!-- HEADER -->
    <div class="page-header fade-in">
      <div class="page-title">
        <h2>Riwayat Lengkap Perhitungan</h2>
        <p>Semua data perhitungan harga durian yang telah dilakukan</p>
      </div>
      <div class="header-actions">
        <button onclick="window.location.href='#'" class="export-btn">
          <i class="fas fa-file-export"></i> Ekspor Excel
        </button>
        <button class="btn-icon" onclick="window.print()" title="Cetak Laporan">
          <i class="fas fa-print"></i>
        </button>
      </div>
    </div>
    
    <!-- STATISTIK -->
    <div class="stats-grid fade-in" style="animation-delay: 0.1s">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-calculator"></i>
        </div>
        <div class="stats-value"><?= $stats['total'] ?? 0 ?></div>
        <div class="stats-label">Total Perhitungan</div>
      </div>
      
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stats-value">Rp <?= isset($stats['avg_harga']) ? number_format($stats['avg_harga'], 0, ',', '.') : '0' ?></div>
        <div class="stats-label">Rata-rata Harga/kg</div>
      </div>
      
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-star"></i>
        </div>
        <div class="stats-value"><?= isset($stats['avg_kualitas']) ? number_format($stats['avg_kualitas'], 1) : '0' ?></div>
        <div class="stats-label">Rata-rata Kualitas</div>
      </div>
      
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stats-value">Rp <?= isset($stats['total_keseluruhan']) ? number_format($stats['total_keseluruhan'], 0, ',', '.') : '0' ?></div>
        <div class="stats-label">Total Nilai Keseluruhan</div>
      </div>
    </div>
    
    <!-- TABEL RIWAYAT LENGKAP -->
    <div class="card-main fade-in" style="animation-delay: 0.2s">
      <div class="card-title">
        <div class="title-left">
          <div class="card-icon">
            <i class="fas fa-history"></i>
          </div>
          <div>
            <h5>Semua Riwayat Perhitungan</h5>
            <p>Data lengkap perhitungan harga durian berdasarkan kualitas, berat, dan permintaan</p>
          </div>
        </div>
        <div class="title-right">
          <div class="input-group" style="width: 250px;">
            <input type="text" class="form-control" placeholder="Cari riwayat..." id="searchInput">
            <div class="input-group-append">
              <span class="input-group-text" style="background: var(--primary); color: white;">
                <i class="fas fa-search"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="table-responsive">
        <table class="table table-hover" id="riwayatTable">
          <thead>
            <tr>
              <th width="60">#</th>
              <th>Tanggal</th>
              <th>Kualitas</th>
              <th>Berat (kg)</th>
              <th>Permintaan</th>
              <th>Harga/kg</th>
              <th>Total Harga</th>
              <th width="100" class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($riwayat): ?>
              <?php foreach ($riwayat as $i => $row): ?>
                <tr>
                  <td class="fw-bold text-primary"><?= $offset + $i + 1 ?></td>
                  <td>
                    <div class="d-flex flex-column">
                      <small class="text-muted"><?= date('d/m/Y', strtotime($row['created_at'])) ?></small>
                      <small><?= date('H:i', strtotime($row['created_at'])) ?></small>
                    </div>
                  </td>
                  <td>
                    <?php 
                      $qualityClass = $row['kualitas'] >= 7 ? 'badge-quality-high' : ($row['kualitas'] >= 5 ? 'badge-quality-med' : 'badge-quality-low');
                    ?>
                    <span class="badge-sm <?= $qualityClass ?>">
                      <i class="fas fa-star mr-1"></i> <?= number_format($row['kualitas'], 1) ?>
                    </span>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <i class="fas fa-weight text-muted mr-2"></i>
                      <span class="fw-bold"><?= number_format($row['berat'], 2) ?> kg</span>
                    </div>
                  </td>
                  <td>
                    <?php 
                      $demandClass = $row['permintaan'] >= 70 ? 'badge-demand-high' : ($row['permintaan'] >= 40 ? 'badge-demand-med' : 'badge-demand-low');
                    ?>
                    <span class="badge-sm <?= $demandClass ?>">
                      <i class="fas fa-chart-line mr-1"></i> <?= number_format($row['permintaan'], 1) ?>%
                    </span>
                  </td>
                  <td>
                    <div class="d-flex flex-column">
                      <span class="fw-bold" style="color: var(--primary);">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                      <small class="text-muted">per kg</small>
                    </div>
                  </td>
                  <td>
                    <span class="fw-bold" style="color: var(--accent);">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></span>
                  </td>
                  <td class="text-center">
                    <div class="action-buttons">
                      <a href="hapus.php?id=<?= $row['id'] ?>" 
                         class="btn-action-sm btn-delete-sm" 
                         title="Hapus Data"
                         onclick="return confirmDelete(event, this)">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8">
                  <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4>Belum ada riwayat perhitungan</h4>
                    <p>Mulai lakukan perhitungan harga durian di halaman dashboard</p>
                    <a href="index.php" class="btn btn-primary mt-3">
                      <i class="fas fa-calculator mr-2"></i> Mulai Hitung
                    </a>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      
      <!-- PAGINATION -->
      <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
          <ul class="pagination pagination-custom justify-content-center">
            <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="riwayat.php?page=<?= $page - 1 ?>" aria-label="Previous">
                  <i class="fas fa-chevron-left"></i>
                </a>
              </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
              <?php if ($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                  <a class="page-link" href="riwayat.php?page=<?= $i ?>"><?= $i ?></a>
                </li>
              <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                <li class="page-item disabled">
                  <span class="page-link">...</span>
                </li>
              <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
              <li class="page-item">
                <a class="page-link" href="riwayat.php?page=<?= $page + 1 ?>" aria-label="Next">
                  <i class="fas fa-chevron-right"></i>
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      <?php endif; ?>
      
      <div class="summary-footer">
        <div class="summary-info">
          <small class="text-muted">
            <i class="fas fa-info-circle mr-1"></i>
            Menampilkan <?= count($riwayat) ?> dari <?= $total_data ?> data 
            (Halaman <?= $page ?> dari <?= $total_pages ?>)
          </small>
        </div>
        <div class="summary-stats">
          <small class="text-muted">
            <i class="fas fa-clock mr-1"></i>
            Data diperbarui: <?= date('d/m/Y H:i') ?>
          </small>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Fungsi konfirmasi hapus dengan sweet alert
function confirmDelete(e, element) {
    e.preventDefault();
    const url = element.getAttribute('href');
    
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#64748B',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
    
    return false;
}

// FUNGSI PENCARIAN YANG BENAR - PERBAIKAN UTAMA
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('riwayatTable');
    
    if (searchInput && table) {
        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                // Ambil semua teks dalam baris kecuali kolom aksi terakhir
                let rowText = '';
                const cells = row.querySelectorAll('td');
                
                // Loop semua cell kecuali kolom terakhir (aksi)
                for (let i = 0; i < cells.length - 1; i++) {
                    rowText += cells[i].textContent.toLowerCase() + ' ';
                }
                
                // Cek apakah teks baris mengandung filter
                if (rowText.includes(filter)) {
                    row.style.display = '';
                    row.classList.add('fade-in');
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Tampilkan pesan jika tidak ada hasil
            const visibleRows = table.querySelectorAll('tbody tr[style=""]');
            const noResultsRow = table.querySelector('.no-results');
            
            if (filter && visibleRows.length === 0) {
                if (!noResultsRow) {
                    const tr = document.createElement('tr');
                    tr.className = 'no-results';
                    tr.innerHTML = `
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-search text-muted" style="font-size: 40px;"></i>
                            <h5 class="mt-3">Data tidak ditemukan</h5>
                            <p class="text-muted">Tidak ada data yang cocok dengan "${filter}"</p>
                        </td>
                    `;
                    table.querySelector('tbody').appendChild(tr);
                }
            } else {
                if (noResultsRow) {
                    noResultsRow.remove();
                }
            }
        });
        
        // Clear pencarian saat tombol escape
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
            }
        });
    }
    
    // Animasi hover untuk rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
        });
    });
    
    // Update semua link hapus
    const deleteButtons = document.querySelectorAll('a[href*="hapus.php"]');
    deleteButtons.forEach(btn => {
        btn.onclick = function(e) {
            return confirmDelete(e, this);
        };
    });
});

// Tambahkan CSS untuk animasi pencarian
const style = document.createElement('style');
style.textContent = `
    .fade-in {
        animation: fadeInSearch 0.3s ease-out;
    }
    
    @keyframes fadeInSearch {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    #searchInput {
        transition: all 0.3s ease;
    }
    
    #searchInput:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }
`;
document.head.appendChild(style);

// Alert untuk fitur ekspor
document.querySelector('.export-btn').addEventListener('click', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Fitur Ekspor Excel',
        text: 'Fitur ini akan segera tersedia. Untuk saat ini, Anda dapat menggunakan fitur cetak (print).',
        icon: 'info',
        confirmButtonColor: '#4F46E5',
        confirmButtonText: 'Mengerti'
    });
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>