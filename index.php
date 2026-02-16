<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Tangkap pesan dari session
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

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

// === FUNGSI FUZZY LENGKAP ===
function trapezoid($x, $a, $b, $c, $d) {
    if ($x <= $a || $x >= $d) return 0.0;
    if ($x >= $b && $x <= $c) return 1.0;
    if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
    if ($x > $c && $x < $d) return ($d - $x) / ($d - $c);
    return 0.0;
}
function triangle($x, $a, $b, $c) {
    if ($x <= $a || $x >= $c) return 0.0;
    if ($x == $b) return 1.0;
    if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
    if ($x > $b && $x < $c) return ($c - $x) / ($c - $b);
    return 0.0;
}

// Himpunan Fuzzy
function mu_quality_low($x)  { return trapezoid($x, -1, 0, 3, 5); }
function mu_quality_med($x) { return triangle($x, 3, 5, 7); }
function mu_quality_high($x){ return trapezoid($x, 5, 7, 10, 11); }

function mu_weight_light($x) { return trapezoid($x, -1, 0, 0.8, 1.5); }
function mu_weight_med($x)   { return triangle($x, 0.8, 2.0, 3.5); }
function mu_weight_heavy($x) { return trapezoid($x, 2.5, 3.5, 6, 8); }

function mu_demand_low($x)  { return trapezoid($x, -10, 0, 20, 40); }
function mu_demand_med($x)  { return triangle($x, 30, 50, 70); }
function mu_demand_high($x) { return trapezoid($x, 60, 75, 100, 110); }

function fuzzy_harga($quality, $weight, $demand) {
    $rules = [];
    $r1 = min(mu_quality_high($quality), mu_weight_heavy($weight), mu_demand_high($demand));
    $z1 = 80000; $rules[] = [$r1, $z1];
    $r2 = min(mu_quality_high($quality), mu_demand_high($demand));
    $z2 = 75000; $rules[] = [$r2, $z2];
    $r3 = min(mu_quality_med($quality), mu_demand_med($demand));
    $z3 = 45000; $rules[] = [$r3, $z3];
    $r4 = min(mu_quality_low($quality), mu_demand_low($demand));
    $z4 = 22000; $rules[] = [$r4, $z4];
    $r5 = min(mu_quality_med($quality), mu_weight_light($weight));
    $z5 = 30000; $rules[] = [$r5, $z5];
    $r6 = min(mu_quality_high($quality), mu_weight_med($weight), mu_demand_med($demand));
    $z6 = 60000; $rules[] = [$r6, $z6];
    $r7 = min(mu_quality_low($quality), mu_weight_light($weight), mu_demand_high($demand));
    $z7 = 28000; $rules[] = [$r7, $z7];
    $r8 = max(mu_quality_med($quality), mu_quality_low($quality));
    $z8 = 35000; $rules[] = [$r8, $z8];

    $num = 0.0; $den = 0.0;
    foreach ($rules as $r) {
        $num += $r[0] * $r[1];
        $den += $r[0];
    }
    return ($den == 0) ? 35000 : $num / $den;
}

// === INISIALISASI ===
$quality = 6.0;
$weight = 2.5;
$demand = 50;
$price_per_kg = 0.0;
$total_price = 0.0;
$evaluations = [];
$chart_labels = [];
$chart_degrees = [];
$chart_z = [];

// === PROSES INPUT ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hitung'])) {
    $quality = floatval($_POST['quality']);
    $weight  = floatval($_POST['weight']);
    $demand  = floatval($_POST['demand']);

    if ($quality < 0 || $quality > 10 || $weight <= 0 || $demand < 0 || $demand > 100) {
        $error = "Input tidak valid! Pastikan: Kualitas (0-10), Berat (>0), Permintaan (0-100)";
    } else {
        $rules_eval = [];
        $r1 = min(mu_quality_high($quality), mu_weight_heavy($weight), mu_demand_high($demand));
        $rules_eval[] = [$r1, 80000, 'Kualitas Tinggi, Berat Berat, Permintaan Tinggi'];
        $r2 = min(mu_quality_high($quality), mu_demand_high($demand));
        $rules_eval[] = [$r2, 75000, 'Kualitas Tinggi, Permintaan Tinggi'];
        $r3 = min(mu_quality_med($quality), mu_demand_med($demand));
        $rules_eval[] = [$r3, 45000, 'Kualitas Sedang, Permintaan Sedang'];
        $r4 = min(mu_quality_low($quality), mu_demand_low($demand));
        $rules_eval[] = [$r4, 22000, 'Kualitas Rendah, Permintaan Rendah'];
        $r5 = min(mu_quality_med($quality), mu_weight_light($weight));
        $rules_eval[] = [$r5, 30000, 'Kualitas Sedang, Berat Ringan'];
        $r6 = min(mu_quality_high($quality), mu_weight_med($weight), mu_demand_med($demand));
        $rules_eval[] = [$r6, 60000, 'Kualitas Tinggi, Berat Sedang, Permintaan Sedang'];
        $r7 = min(mu_quality_low($quality), mu_weight_light($weight), mu_demand_high($demand));
        $rules_eval[] = [$r7, 28000, 'Kualitas Rendah, Berat Ringan, Permintaan Tinggi'];
        $r8 = max(mu_quality_med($quality), mu_quality_low($quality));
        $rules_eval[] = [$r8, 35000, 'Fallback Rule'];

        $price_per_kg = fuzzy_harga($quality, $weight, $demand);
        $total_price = $price_per_kg * $weight;

        // Simpan ke database
        $stmt = $pdo->prepare("INSERT INTO evaluations (username, kualitas, berat, permintaan, harga, total_harga) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['username'], $quality, $weight, $demand, $price_per_kg, $total_price]);

        // Siapkan data untuk view
        $evaluations = $rules_eval;
        $chart_labels = ['R1','R2','R3','R4','R5','R6','R7','R8'];
        $chart_degrees = array_column($rules_eval, 0);
        $chart_z = array_column($rules_eval, 1);
        
        $success = "Perhitungan berhasil! Harga optimal telah ditentukan.";
    }
}

// === AMBIL RIWAYAT ===
$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE username = ? ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$_SESSION['username']]);
$riwayat = $stmt->fetchAll();

// === STATISTIK ===
$stmt = $pdo->prepare("SELECT COUNT(*) as total, AVG(harga) as avg_harga, AVG(kualitas) as avg_kualitas FROM evaluations WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Fuzzy Durian</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #4F46E5;
      --primary-dark: #3730A3;
      --secondary: #8B5CF6;
      --accent: #10B981;
      --warning: #F59E0B;
      --danger: #EF4444;
      --light: #F8FAFC;
      --dark: #1E293B;
      --gray: #64748B;
      --light-gray: #F1F5F9;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: var(--light);
      color: var(--dark);
    }
    
    /* === LAYOUT UTAMA === */
    .app-container {
      display: flex;
      min-height: 100vh;
    }
    
    /* === SIDEBAR KOMPAK === */
    .sidebar {
      width: 220px;
      background: white;
      border-right: 1px solid #e5e7eb;
      padding: 20px 0;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      box-shadow: 1px 0 5px rgba(0,0,0,0.05);
    }
    
    .sidebar-header {
      padding: 0 20px 20px;
      border-bottom: 2px solid var(--light-gray);
      margin-bottom: 20px;
    }
    
    .logo-container {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .logo-icon {
      width: 36px;
      height: 36px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 18px;
    }
    
    .logo-text h4 {
      font-size: 18px;
      font-weight: 700;
      margin: 0;
      color: var(--dark);
    }
    
    .logo-text p {
      font-size: 11px;
      color: var(--gray);
      margin: 0;
    }
    
    .menu-section {
      padding: 0 15px;
      margin-bottom: 20px;
    }
    
    .menu-title {
      font-size: 11px;
      text-transform: uppercase;
      color: var(--gray);
      font-weight: 600;
      letter-spacing: 0.5px;
      margin-bottom: 12px;
      padding-left: 8px;
    }
    
    .nav-link {
      display: flex;
      align-items: center;
      padding: 10px 12px;
      color: var(--gray);
      text-decoration: none;
      border-radius: 8px;
      margin-bottom: 5px;
      font-size: 14px;
      transition: all 0.2s;
    }
    
    .nav-link:hover {
      background: rgba(79, 70, 229, 0.08);
      color: var(--primary);
    }
    
    .nav-link.active {
      background: rgba(79, 70, 229, 0.1);
      color: var(--primary);
      font-weight: 500;
    }
    
    .nav-link i {
      width: 20px;
      margin-right: 10px;
      font-size: 16px;
    }
    
    .badge-notif {
      background: var(--accent);
      color: white;
      font-size: 10px;
      padding: 2px 6px;
      border-radius: 8px;
      margin-left: auto;
    }
    
    .user-section {
      padding: 15px;
      margin-top: 20px;
      border-top: 1px solid var(--light-gray);
    }
    
    .user-info {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    
    .user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
      font-size: 14px;
      margin-right: 10px;
    }
    
    .user-details h6 {
      font-size: 14px;
      font-weight: 600;
      margin: 0;
      color: var(--dark);
    }
    
    .user-details p {
      font-size: 11px;
      color: var(--gray);
      margin: 0;
    }
    
    .logout-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 10px;
      background: var(--light-gray);
      color: var(--danger);
      border-radius: 8px;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: all 0.2s;
    }
    
    .logout-btn:hover {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }
    
    /* === MAIN CONTENT === */
    .main-content {
      flex: 1;
      margin-left: 220px;
      padding: 20px;
      min-height: 100vh;
    }
    
    /* === HEADER KOMPAK === */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid var(--light-gray);
    }
    
    .page-title h2 {
      font-size: 22px;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
    }
    
    .page-title p {
      font-size: 13px;
      color: var(--gray);
      margin: 5px 0 0;
    }
    
    .header-actions {
      display: flex;
      gap: 8px;
    }
    
    .btn-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: white;
      border: 1px solid #e5e7eb;
      color: var(--gray);
      font-size: 16px;
      transition: all 0.2s;
    }
    
    .btn-icon:hover {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }
    
    /* === STATS KOMPAK === */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
    }
    
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 15px;
      border: 1px solid #e5e7eb;
      display: flex;
      align-items: center;
      transition: all 0.2s;
    }
    
    .stat-card:hover {
      border-color: var(--primary);
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    
    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      font-size: 20px;
      color: white;
    }
    
    .stat-1 .stat-icon { background: linear-gradient(135deg, var(--primary), var(--secondary)); }
    .stat-2 .stat-icon { background: linear-gradient(135deg, var(--accent), #34D399); }
    .stat-3 .stat-icon { background: linear-gradient(135deg, var(--warning), #FBBF24); }
    .stat-4 .stat-icon { background: linear-gradient(135deg, #8B5CF6, #A78BFA); }
    
    .stat-content h3 {
      font-size: 22px;
      font-weight: 700;
      margin: 0;
      color: var(--dark);
    }
    
    .stat-content p {
      font-size: 12px;
      color: var(--gray);
      margin: 3px 0 0;
    }
    
    /* === CARD UTAMA === */
    .card-main {
      background: white;
      border-radius: 10px;
      padding: 20px;
      border: 1px solid #e5e7eb;
      margin-bottom: 20px;
    }
    
    .card-title {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--light-gray);
    }
    
    .card-title i {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      background: var(--light-gray);
      color: var(--primary);
      font-size: 16px;
    }
    
    .card-title h5 {
      font-size: 16px;
      font-weight: 600;
      margin: 0;
      color: var(--dark);
    }
    
    /* === FORM KOMPAK === */
    .form-group {
      margin-bottom: 15px;
    }
    
    .form-group label {
      font-size: 13px;
      font-weight: 500;
      color: var(--dark);
      margin-bottom: 6px;
      display: flex;
      align-items: center;
    }
    
    .form-group label i {
      margin-right: 8px;
      font-size: 14px;
      color: var(--primary);
    }
    
    .form-control {
      font-size: 14px;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
      height: 40px;
    }
    
    .form-text {
      font-size: 11px;
      color: var(--gray);
      margin-top: 5px;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-size: 14px;
      font-weight: 500;
      color: white;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.2s;
    }
    
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(79, 70, 229, 0.3);
    }
    
    /* === TABEL KOMPAK === */
    .table-responsive {
      border-radius: 8px;
      border: 1px solid #e5e7eb;
      overflow: hidden;
    }
    
    .table {
      margin: 0;
      font-size: 13px;
    }
    
    .table thead th {
      background: var(--light-gray);
      color: var(--dark);
      font-weight: 600;
      padding: 10px 12px;
      border-bottom: 2px solid #e5e7eb;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .table tbody td {
      padding: 10px 12px;
      vertical-align: middle;
      border-bottom: 1px solid #f1f5f9;
    }
    
    .table tbody tr:hover {
      background-color: rgba(79, 70, 229, 0.03);
    }
    
    /* === BADGE TABEL === */
    .badge-sm {
      display: inline-flex;
      align-items: center;
      padding: 4px 8px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 500;
      white-space: nowrap;
    }
    
    .badge-quality-high {
      background: rgba(16, 185, 129, 0.1);
      color: var(--accent);
    }
    
    .badge-quality-med {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }
    
    .badge-quality-low {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }
    
    .badge-demand-high {
      background: rgba(16, 185, 129, 0.1);
      color: var(--accent);
    }
    
    .badge-demand-med {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }
    
    .badge-demand-low {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }
    
    /* === ACTION BUTTONS TABEL === */
    .action-buttons {
      display: flex;
      gap: 6px;
    }
    
    .btn-action-sm {
      width: 32px;
      height: 32px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      border: none;
      transition: all 0.2s;
    }
    
    .btn-edit-sm {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }
    
    .btn-delete-sm {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }
    
    .btn-action-sm:hover {
      transform: translateY(-1px);
    }
    
    /* === PRICE RESULT KOMPAK === */
    .price-result {
      background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(139, 92, 246, 0.05));
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      border: 1px dashed rgba(79, 70, 229, 0.2);
      margin-top: 20px;
    }
    
    .price-label {
      font-size: 13px;
      color: var(--gray);
      margin-bottom: 8px;
    }
    
    .price-value {
      font-size: 28px;
      font-weight: 700;
      color: var(--primary);
      margin: 5px 0;
    }
    
    .total-value {
      font-size: 20px;
      font-weight: 600;
      color: var(--dark);
      margin-top: 10px;
    }
    
    .weight-info {
      font-size: 12px;
      color: var(--gray);
      margin-top: 5px;
    }
    
    /* === RULES LIST KOMPAK === */
    .rules-list {
      max-height: 200px;
      overflow-y: auto;
      padding-right: 5px;
    }
    
    .rule-item-sm {
      display: flex;
      align-items: center;
      padding: 10px 12px;
      background: var(--light-gray);
      border-radius: 8px;
      margin-bottom: 8px;
      border-left: 3px solid var(--primary);
    }
    
    .rule-degree-sm {
      width: 36px;
      height: 36px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      background: var(--primary);
      color: white;
      font-size: 13px;
      font-weight: 600;
    }
    
    .rule-desc-sm {
      flex: 1;
      font-size: 13px;
      color: var(--dark);
    }
    
    .rule-price-sm {
      font-size: 12px;
      font-weight: 600;
      color: var(--primary);
      margin-left: 10px;
    }
    
    /* === CHART CONTAINERS === */
    .chart-container-sm {
      height: 180px;
      margin-top: 10px;
    }
    
    /* === ALERTS KOMPAK === */
    .alert-custom {
      border-radius: 8px;
      padding: 12px 15px;
      margin-bottom: 15px;
      font-size: 13px;
      display: flex;
      align-items: center;
    }
    
    .alert-success {
      background: rgba(16, 185, 129, 0.1);
      color: var(--accent);
      border-left: 3px solid var(--accent);
    }
    
    .alert-danger {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
      border-left: 3px solid var(--danger);
    }
    
    .alert-custom i {
      margin-right: 10px;
      font-size: 16px;
    }
    
    /* === FOOTER === */
    .footer {
      text-align: center;
      padding: 15px;
      margin-top: 20px;
      color: var(--gray);
      font-size: 12px;
      border-top: 1px solid var(--light-gray);
    }
    
    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .mobile-toggle {
        display: block !important;
      }
      
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      
      .table-responsive {
        font-size: 12px;
      }
    }
    
    @media (max-width: 576px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }
      
      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      .header-actions {
        align-self: flex-end;
      }
    }
  </style>
</head>
<body>

<div class="app-container">
  <!-- SIDEBAR KOMPAK -->
  <div class="sidebar">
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
      <a href="index.php" class="nav-link active">
        <i class="fas fa-home"></i> Dashboard
        <span class="badge-notif">3</span>
      </a>
      <a href="analisis.php" class="nav-link">
        <i class="fas fa-chart-bar"></i> Analisis
      </a>
      <a href="riwayat.php" class="nav-link">
        <i class="fas fa-history"></i> Riwayat Lengkap
      </a>
      <a href="aturan.php" class="nav-link">
        <i class="fas fa-list-check"></i> Aturan Fuzzy
      </a>
    </div>
    
    <div class="menu-section">
      <div class="menu-title">Pengaturan</div>
      <a href="profil.php" class="nav-link">
        <i class="fas fa-user-cog"></i> Profil Pengguna
      </a>
      <a href="preferensi.php" class="nav-link">
        <i class="fas fa-sliders-h"></i> Preferensi Harga
      </a>
      <a href="ekspor.php" class="nav-link">
        <i class="fas fa-file-export"></i> Ekspor Data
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
        <i class="fas fa-sign-out-alt"></i> Keluar
      </a>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <!-- HEADER -->
    <div class="page-header">
      <div class="page-title">
        <h2>Dashboard Fuzzy Durian</h2>
        <p>Sistem Penentuan Harga Optimal dengan Logika Fuzzy</p>
      </div>
      <div class="header-actions">
        <button class="btn-icon" onclick="window.print()" title="Cetak">
          <i class="fas fa-print"></i>
        </button>
        <button class="btn-icon" onclick="location.reload()" title="Refresh">
          <i class="fas fa-sync-alt"></i>
        </button>
      </div>
    </div>
    
    <!-- ALERTS -->
    <?php if (isset($error)): ?>
      <div class="alert alert-danger alert-custom">
        <i class="fas fa-exclamation-circle"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    
    <?php if (isset($success)): ?>
      <div class="alert alert-success alert-custom">
        <i class="fas fa-check-circle"></i>
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>
    
    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card stat-1">
        <div class="stat-icon">
          <i class="fas fa-calculator"></i>
        </div>
        <div class="stat-content">
          <h3><?= $stats['total'] ?? 0 ?></h3>
          <p>Total Perhitungan</p>
        </div>
      </div>
      
      <div class="stat-card stat-2">
        <div class="stat-icon">
          <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-content">
          <h3>Rp <?= isset($stats['avg_harga']) ? number_format($stats['avg_harga'], 0, ',', '.') : '0' ?></h3>
          <p>Rata-rata Harga/kg</p>
        </div>
      </div>
      
      <div class="stat-card stat-3">
        <div class="stat-icon">
          <i class="fas fa-star"></i>
        </div>
        <div class="stat-content">
          <h3><?= isset($stats['avg_kualitas']) ? number_format($stats['avg_kualitas'], 1) : '0' ?></h3>
          <p>Rata-rata Kualitas</p>
        </div>
      </div>
      
      <div class="stat-card stat-4">
        <div class="stat-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-content">
          <h3>8</h3>
          <p>Aturan Fuzzy</p>
        </div>
      </div>
    </div>
    
    <!-- MAIN CONTENT ROW -->
    <div class="row">
      <!-- LEFT COLUMN -->
      <div class="col-lg-4">
        <!-- INPUT FORM -->
        <div class="card-main">
          <div class="card-title">
            <i class="fas fa-edit"></i>
            <h5>Input Data Durian</h5>
          </div>
          <form method="post">
            <input type="hidden" name="hitung" value="1">
            <div class="form-group">
              <label><i class="fas fa-star"></i> Kualitas (0–10)</label>
              <input class="form-control" name="quality" value="<?= htmlspecialchars($quality) ?>" type="number" min="0" max="10" step="0.1" required>
              <small class="form-text">0 = Rendah, 10 = Tinggi</small>
            </div>
            <div class="form-group">
              <label><i class="fas fa-weight"></i> Berat (kg)</label>
              <input class="form-control" name="weight" value="<?= htmlspecialchars($weight) ?>" type="number" min="0.1" step="0.1" required>
              <small class="form-text">Contoh: 1.5, 2.0, 3.2</small>
            </div>
            <div class="form-group">
              <label><i class="fas fa-chart-bar"></i> Permintaan (%)</label>
              <input class="form-control" name="demand" value="<?= htmlspecialchars($demand) ?>" type="number" min="0" max="100" required>
              <small class="form-text">0% = Rendah, 100% = Tinggi</small>
            </div>
            <button class="btn btn-primary">
              <i class="fas fa-calculator"></i> Hitung Harga
            </button>
          </form>
          
          <!-- PRICE RESULT -->
          <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hitung']) && !isset($error)): ?>
            <div class="price-result">
              <div class="price-label">Harga per kg:</div>
              <div class="price-value">Rp <?= number_format($price_per_kg, 0, ',', '.') ?></div>
              <div class="weight-info">Untuk <?= $weight ?> kg durian</div>
              <div class="total-value">Rp <?= number_format($total_price, 0, ',', '.') ?></div>
            </div>
          <?php endif; ?>
        </div>
        
        <!-- ACTIVE RULES -->
        <div class="card-main">
          <div class="card-title">
            <i class="fas fa-list-check"></i>
            <h5>Aturan Aktif</h5>
          </div>
          <div class="rules-list">
            <?php if (!empty($evaluations)): ?>
              <?php foreach($evaluations as $index => $r): ?>
                <?php if ($r[0] > 0): ?>
                  <div class="rule-item-sm">
                    <div class="rule-degree-sm"><?= round($r[0], 2) ?></div>
                    <div class="rule-desc-sm"><?= htmlspecialchars($r[2]) ?></div>
                    <div class="rule-price-sm">Rp <?= number_format($r[1], 0, ',', '.') ?></div>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-3">
                <i class="fas fa-info-circle text-muted" style="font-size: 32px;"></i>
                <p class="mt-2 text-muted" style="font-size: 13px;">Masukkan data untuk melihat aturan</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      
      <!-- RIGHT COLUMN -->
      <div class="col-lg-8">
        <!-- TABEL RIWAYAT -->
        <div class="card-main">
          <div class="card-title">
            <i class="fas fa-history"></i>
            <h5>Riwayat Perhitungan</h5>
          </div>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th width="50">#</th>
                  <th>Kualitas</th>
                  <th>Berat</th>
                  <th>Permintaan</th>
                  <th>Harga/kg</th>
                  <th>Total</th>
                  <th width="80">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($riwayat): ?>
                  <?php foreach ($riwayat as $i => $row): ?>
                    <tr>
                      <td><?= $i + 1 ?></td>
                      <td>
                        <?php 
                          $qualityClass = $row['kualitas'] >= 7 ? 'badge-quality-high' : ($row['kualitas'] >= 5 ? 'badge-quality-med' : 'badge-quality-low');
                          $qualityText = $row['kualitas'] >= 7 ? 'Tinggi' : ($row['kualitas'] >= 5 ? 'Sedang' : 'Rendah');
                        ?>
                        <span class="badge-sm <?= $qualityClass ?>">
                          <i class="fas fa-star mr-1"></i> <?= number_format($row['kualitas'], 1) ?>
                        </span>
                      </td>
                      <td><strong><?= number_format($row['berat'], 1) ?> kg</strong></td>
                      <td>
                        <?php 
                          $demandClass = $row['permintaan'] >= 70 ? 'badge-demand-high' : ($row['permintaan'] >= 40 ? 'badge-demand-med' : 'badge-demand-low');
                          $demandText = $row['permintaan'] >= 70 ? 'Tinggi' : ($row['permintaan'] >= 40 ? 'Sedang' : 'Rendah');
                        ?>
                        <span class="badge-sm <?= $demandClass ?>">
                          <?= number_format($row['permintaan'], 1) ?>%
                        </span>
                      </td>
                      <td><strong style="color: var(--primary);">Rp <?= number_format($row['harga'], 0, ',', '.') ?></strong></td>
                      <td><strong>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></strong></td>
                      <td>
                        <div class="action-buttons">
                          <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action-sm btn-edit-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <a href="hapus.php?id=<?= $row['id'] ?>" 
                             class="btn-action-sm btn-delete-sm" 
                             title="Hapus" 
                             onclick="return confirmHapus(event, this)">
                            <i class="fas fa-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="7" class="text-center py-4">
                      <i class="fas fa-inbox text-muted" style="font-size: 32px;"></i>
                      <p class="mt-2 text-muted" style="font-size: 13px;">Belum ada riwayat perhitungan</p>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- CHARTS ROW -->
        <div class="row">
          <div class="col-md-6">
            <div class="card-main">
              <div class="card-title">
                <i class="fas fa-chart-bar"></i>
                <h5>Degree of Membership</h5>
              </div>
              <div class="chart-container-sm">
                <canvas id="chartDegree"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card-main">
              <div class="card-title">
                <i class="fas fa-chart-line"></i>
                <h5>Harga per Aturan</h5>
              </div>
              <div class="chart-container-sm">
                <canvas id="chartZ"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- FOOTER -->
    <div class="footer">
      <p>&copy; <?= date('Y') ?> Fuzzy Durian - Sistem Harga Optimal</p>
    </div>
  </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
// Chart initialization
document.addEventListener('DOMContentLoaded', function() {
  const labels = <?= json_encode($chart_labels) ?>;
  const degrees = <?= json_encode($chart_degrees) ?>;
  const zValues = <?= json_encode($chart_z) ?>;
  
  // Degree Chart
  if (labels.length > 0) {
    const ctx1 = document.getElementById('chartDegree').getContext('2d');
    new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Degree',
          data: degrees,
          backgroundColor: 'rgba(79, 70, 229, 0.7)',
          borderColor: 'rgba(79, 70, 229, 1)',
          borderWidth: 1,
          borderRadius: 4,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(context) {
                return `Degree: ${context.parsed.y.toFixed(3)}`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            max: 1,
            ticks: { 
              callback: function(value) { return value.toFixed(1); }
            }
          },
          x: {
            grid: { display: false }
          }
        }
      }
    });
    
    // Z Values Chart
    const ctx2 = document.getElementById('chartZ').getContext('2d');
    new Chart(ctx2, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Harga (Rp)',
          data: zValues,
          borderColor: 'rgba(79, 70, 229, 1)',
          backgroundColor: 'rgba(79, 70, 229, 0.1)',
          borderWidth: 2,
          fill: true,
          tension: 0.3,
          pointBackgroundColor: 'rgba(79, 70, 229, 1)',
          pointBorderColor: '#fff',
          pointBorderWidth: 1,
          pointRadius: 4,
          pointHoverRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(context) {
                return `Rp ${context.parsed.y.toLocaleString('id-ID')}`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp ' + value.toLocaleString('id-ID');
              }
            }
          }
        }
      }
    });
  } else {
    // Placeholder charts when no data
    const chartContainers = document.querySelectorAll('.chart-container-sm');
    chartContainers.forEach(container => {
      container.innerHTML = `
        <div class="text-center py-4">
          <i class="fas fa-chart-bar text-muted" style="font-size: 32px;"></i>
          <p class="mt-2 text-muted" style="font-size: 13px;">Data akan muncul setelah perhitungan</p>
        </div>
      `;
    });
  }
});

// Fungsi konfirmasi hapus
function confirmHapus(e, element) {
    e.preventDefault();
    const url = element.getAttribute('href');
    
    if (confirm('Apakah Anda yakin ingin menghapus data ini?\nData yang dihapus tidak dapat dikembalikan.')) {
        // Tampilkan loading
        element.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        element.disabled = true;
        
        // Redirect ke URL hapus
        window.location.href = url;
    }
    return false;
}

// Debug: Log klik tombol hapus
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('a[href*="hapus.php"]');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            console.log('Hapus button clicked:', this.href);
        });
    });
});
</script>
</body>
</html>