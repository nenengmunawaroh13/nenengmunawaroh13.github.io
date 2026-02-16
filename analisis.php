<?php
// Start session
session_start();

// Check login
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

// Ambil semua data untuk analisis
$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE username = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['username']]);
$data = $stmt->fetchAll();

// Hitung statistik
$stats = [
    'total' => count($data),
    'avg_quality' => 0,
    'avg_weight' => 0,
    'avg_demand' => 0,
    'avg_price' => 0,
    'min_price' => PHP_INT_MAX,
    'max_price' => 0
];

if ($stats['total'] > 0) {
    foreach ($data as $row) {
        $stats['avg_quality'] += $row['kualitas'];
        $stats['avg_weight'] += $row['berat'];
        $stats['avg_demand'] += $row['permintaan'];
        $stats['avg_price'] += $row['harga'];
        
        if ($row['harga'] < $stats['min_price']) $stats['min_price'] = $row['harga'];
        if ($row['harga'] > $stats['max_price']) $stats['max_price'] = $row['harga'];
    }
    
    $stats['avg_quality'] = round($stats['avg_quality'] / $stats['total'], 1);
    $stats['avg_weight'] = round($stats['avg_weight'] / $stats['total'], 1);
    $stats['avg_demand'] = round($stats['avg_demand'] / $stats['total'], 1);
    $stats['avg_price'] = round($stats['avg_price'] / $stats['total'], 0);
}

// Data untuk chart
$dates = array_slice(array_map(fn($row) => date('d/m', strtotime($row['created_at'])), $data), 0, 10);
$prices = array_slice(array_column($data, 'harga'), 0, 10);

// Kategorikan kualitas
$quality_low = count(array_filter($data, fn($row) => $row['kualitas'] < 5));
$quality_med = count(array_filter($data, fn($row) => $row['kualitas'] >= 5 && $row['kualitas'] <= 7));
$quality_high = count(array_filter($data, fn($row) => $row['kualitas'] > 7));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analisis Data - Fuzzy Durian</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #4F46E5;
      --accent: #10B981;
      --warning: #F59E0B;
      --danger: #EF4444;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #F8FAFC;
      padding: 20px;
    }
    
    .header {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
    }
    
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      text-align: center;
    }
    
    .stat-icon {
      font-size: 24px;
      margin-bottom: 10px;
    }
    
    .stat-card h3 {
      font-size: 28px;
      font-weight: 700;
      margin: 5px 0;
    }
    
    .stat-card p {
      color: #666;
      margin: 0;
    }
    
    .chart-container {
      background: white;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .chart-box {
      height: 250px;
      margin-top: 15px;
    }
    
    .quality-badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    
    .quality-low { background: #FEE2E2; color: #DC2626; }
    .quality-med { background: #FEF3C7; color: #D97706; }
    .quality-high { background: #D1FAE5; color: #059669; }
    
    .nav-buttons {
      margin-bottom: 20px;
    }
    
    .btn-back {
      background: var(--primary);
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    
    .btn-back:hover {
      color: white;
      opacity: 0.9;
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <div class="nav-buttons">
    <a href="index.php" class="btn-back">
      <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>

  <!-- Header -->
  <div class="header">
    <h2><i class="fas fa-chart-bar"></i> Analisis Data</h2>
    <p class="text-muted">Analisis statistik dan visualisasi data durian</p>
  </div>

  <!-- Statistik Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon" style="color: var(--primary);">
        <i class="fas fa-database"></i>
      </div>
      <h3><?= $stats['total'] ?></h3>
      <p>Total Data</p>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon" style="color: var(--accent);">
        <i class="fas fa-star"></i>
      </div>
      <h3><?= $stats['avg_quality'] ?><small>/10</small></h3>
      <p>Rata-rata Kualitas</p>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon" style="color: var(--warning);">
        <i class="fas fa-weight"></i>
      </div>
      <h3><?= $stats['avg_weight'] ?> kg</h3>
      <p>Rata-rata Berat</p>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon" style="color: var(--primary);">
        <i class="fas fa-money-bill-wave"></i>
      </div>
      <h3>Rp <?= number_format($stats['avg_price'], 0, ',', '.') ?></h3>
      <p>Rata-rata Harga</p>
    </div>
  </div>

  <!-- Charts Row -->
  <div class="row">
    <div class="col-md-6">
      <div class="chart-container">
        <h5><i class="fas fa-chart-pie"></i> Distribusi Kualitas</h5>
        <div class="chart-box">
          <canvas id="qualityChart"></canvas>
        </div>
        <div class="row text-center mt-3">
          <div class="col-4">
            <div class="quality-badge quality-low">
              <div style="font-size: 18px; font-weight: bold;"><?= $quality_low ?></div>
              <small>Rendah</small>
            </div>
          </div>
          <div class="col-4">
            <div class="quality-badge quality-med">
              <div style="font-size: 18px; font-weight: bold;"><?= $quality_med ?></div>
              <small>Sedang</small>
            </div>
          </div>
          <div class="col-4">
            <div class="quality-badge quality-high">
              <div style="font-size: 18px; font-weight: bold;"><?= $quality_high ?></div>
              <small>Tinggi</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6">
      <div class="chart-container">
        <h5><i class="fas fa-chart-line"></i> Trend Harga Terbaru</h5>
        <div class="chart-box">
          <canvas id="priceChart"></canvas>
        </div>
        <div class="row text-center mt-3">
          <div class="col-6">
            <div class="price-info">
              <small>Harga Tertinggi</small>
              <h5 class="mt-1 text-success">Rp <?= number_format($stats['max_price'], 0, ',', '.') ?></h5>
            </div>
          </div>
          <div class="col-6">
            <div class="price-info">
              <small>Harga Terendah</small>
              <h5 class="mt-1 text-danger">Rp <?= number_format($stats['min_price'], 0, ',', '.') ?></h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Data Table -->
  <div class="chart-container mt-4">
    <h5><i class="fas fa-table"></i> Data Lengkap (<?= $stats['total'] ?> entri)</h5>
    <div class="table-responsive">
      <table class="table table-hover mt-3">
        <thead class="thead-light">
          <tr>
            <th>Tanggal</th>
            <th>Kualitas</th>
            <th>Berat</th>
            <th>Permintaan</th>
            <th>Harga/kg</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($stats['total'] > 0): ?>
            <?php foreach ($data as $row): ?>
              <?php 
              $qualityClass = $row['kualitas'] >= 7 ? 'quality-high' : ($row['kualitas'] >= 5 ? 'quality-med' : 'quality-low');
              ?>
              <tr>
                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                <td>
                  <span class="quality-badge <?= $qualityClass ?>">
                    <?= number_format($row['kualitas'], 1) ?>
                  </span>
                </td>
                <td><?= number_format($row['berat'], 1) ?> kg</td>
                <td><?= number_format($row['permintaan'], 1) ?>%</td>
                <td><strong>Rp <?= number_format($row['harga'], 0, ',', '.') ?></strong></td>
                <td><strong>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></strong></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-4">
                <i class="fas fa-inbox text-muted" style="font-size: 32px;"></i>
                <p class="mt-2 text-muted">Belum ada data untuk dianalisis</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Footer -->
  <div class="text-center mt-4 text-muted">
    <small>&copy; <?= date('Y') ?> Fuzzy Durian - Sistem Harga Optimal</small>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
  <script>
  // Quality Distribution Chart
  const qualityCtx = document.getElementById('qualityChart').getContext('2d');
  new Chart(qualityCtx, {
      type: 'doughnut',
      data: {
          labels: ['Rendah (<5)', 'Sedang (5-7)', 'Tinggi (>7)'],
          datasets: [{
              data: [<?= $quality_low ?>, <?= $quality_med ?>, <?= $quality_high ?>],
              backgroundColor: ['#EF4444', '#F59E0B', '#10B981'],
              borderWidth: 2,
              borderColor: '#fff'
          }]
      },
      options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
              legend: {
                  position: 'bottom',
                  labels: {
                      padding: 20,
                      usePointStyle: true
                  }
              }
          }
      }
  });

  // Price Trend Chart
  const priceCtx = document.getElementById('priceChart').getContext('2d');
  new Chart(priceCtx, {
      type: 'line',
      data: {
          labels: <?= json_encode($dates) ?>,
          datasets: [{
              label: 'Harga per kg',
              data: <?= json_encode($prices) ?>,
              borderColor: '#4F46E5',
              backgroundColor: 'rgba(79, 70, 229, 0.1)',
              borderWidth: 2,
              fill: true,
              tension: 0.3,
              pointBackgroundColor: '#4F46E5',
              pointBorderColor: '#fff',
              pointBorderWidth: 2,
              pointRadius: 4
          }]
      },
      options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
              y: {
                  beginAtZero: false,
                  ticks: {
                      callback: function(value) {
                          return 'Rp ' + value.toLocaleString('id-ID');
                      }
                  }
              }
          },
          plugins: {
              legend: {
                  display: false
              },
              tooltip: {
                  callbacks: {
                      label: function(context) {
                          return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                      }
                  }
              }
          }
      }
  });
  </script>
</body>
</html>