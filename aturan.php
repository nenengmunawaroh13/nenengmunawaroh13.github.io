<?php
// File: aturan-normal-kompak.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parameter Sedang - Fuzzy Durian</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #F59E0B;
      --primary-light: #FBBF24;
      --primary-dark: #D97706;
      --bg-light: #FEF3C7;
      --bg-card: #FFFBEB;
      --text-dark: #78350F;
      --text-light: #92400E;
      --border: #FCD34D;
      --shadow: 0 4px 12px rgba(245, 158, 11, 0.15);
      --shadow-hover: 0 8px 20px rgba(245, 158, 11, 0.25);
      --radius: 12px;
      --radius-sm: 8px;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
      color: var(--text-dark);
      min-height: 100vh;
      padding: 20px;
      line-height: 1.5;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    /* Header Kompak */
    .header-kompak {
      text-align: center;
      margin-bottom: 30px;
      padding: 20px;
    }
    
    .header-kompak h1 {
      font-size: 28px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    
    .header-kompak h1 .icon {
      color: var(--primary);
    }
    
    .header-kompak p {
      font-size: 14px;
      color: var(--text-light);
      max-width: 500px;
      margin: 0 auto;
    }
    
    /* Grid Kartu Kompak */
    .grid-kompak {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    /* Kartu Kompak */
    .kartu-kompak {
      background: white;
      border-radius: var(--radius);
      padding: 20px;
      border: 2px solid var(--border);
      box-shadow: var(--shadow);
      transition: all 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    
    .kartu-kompak:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
      border-color: var(--primary);
    }
    
    /* Header Kartu */
    .kartu-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 15px;
      padding-bottom: 12px;
      border-bottom: 2px solid rgba(245, 158, 11, 0.1);
    }
    
    .kartu-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--primary), var(--primary-light));
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 16px;
      flex-shrink: 0;
    }
    
    .kartu-title h3 {
      font-size: 16px;
      font-weight: 600;
      color: var(--text-dark);
      margin: 0;
    }
    
    .kartu-title p {
      font-size: 12px;
      color: var(--text-light);
      margin: 2px 0 0 0;
    }
    
    /* Badge Sedang */
    .badge-sedang {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      color: white;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
      margin-bottom: 12px;
      align-self: flex-start;
    }
    
    /* Konten Kartu */
    .kartu-konten {
      flex-grow: 1;
    }
    
    .kartu-deskripsi {
      font-size: 13px;
      color: var(--text-light);
      margin-bottom: 15px;
      line-height: 1.5;
    }
    
    /* Range Indicator Kompak */
    .range-kompak {
      background: rgba(245, 158, 11, 0.05);
      border-radius: var(--radius-sm);
      padding: 12px;
      margin-top: 15px;
      border: 1px solid rgba(245, 158, 11, 0.1);
    }
    
    .range-label {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 12px;
      color: var(--primary-dark);
      font-weight: 600;
      margin-bottom: 8px;
    }
    
    .range-label i {
      font-size: 10px;
    }
    
    .range-value {
      font-size: 14px;
      font-weight: 700;
      color: var(--text-dark);
      text-align: center;
      padding: 6px;
      background: white;
      border-radius: 6px;
      border: 1px solid var(--border);
    }
    
    /* Stats Mini */
    .stats-mini {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-top: 15px;
    }
    
    .stat-mini {
      text-align: center;
      padding: 8px;
      background: rgba(245, 158, 11, 0.08);
      border-radius: 6px;
      border: 1px solid rgba(245, 158, 11, 0.15);
    }
    
    .stat-mini-value {
      font-size: 14px;
      font-weight: 700;
      color: var(--primary-dark);
      margin-bottom: 2px;
    }
    
    .stat-mini-label {
      font-size: 10px;
      color: var(--text-light);
      font-weight: 500;
    }
    
    /* Info Box Kecil */
    .info-kecil {
      background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(251, 191, 36, 0.05));
      border-radius: var(--radius-sm);
      padding: 15px;
      margin-top: 25px;
      border: 1px solid rgba(245, 158, 11, 0.2);
    }
    
    .info-header {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
    }
    
    .info-header h4 {
      font-size: 14px;
      font-weight: 600;
      color: var(--text-dark);
    }
    
    .info-header i {
      color: var(--primary);
      font-size: 14px;
    }
    
    .info-content {
      font-size: 12px;
      color: var(--text-light);
      line-height: 1.5;
    }
    
    /* Tombol Kembali */
    .btn-kembali {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      text-decoration: none;
      border-radius: var(--radius-sm);
      font-size: 13px;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      margin-top: 20px;
    }
    
    .btn-kembali:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
    }
    
    .btn-container {
      text-align: center;
      margin-top: 30px;
    }
    
    /* Animasi */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .fade-in {
      animation: fadeIn 0.4s ease-out forwards;
      opacity: 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      body {
        padding: 15px;
      }
      
      .grid-kompak {
        grid-template-columns: 1fr;
        gap: 15px;
      }
      
      .kartu-kompak {
        padding: 15px;
      }
      
      .header-kompak h1 {
        font-size: 24px;
      }
    }
    
    @media (max-width: 480px) {
      .stats-mini {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
<div class="container">
  
  <!-- HEADER KOMPAK -->
  <div class="header-kompak fade-in">
    <h1>
      <span class="icon">📊</span>
      Parameter Sedang
    </h1>
    <p>Kategori tengah dalam sistem Fuzzy Logic untuk harga durian optimal</p>
  </div>
  
  <!-- GRID KARTU KOMPAK -->
  <div class="grid-kompak">
    
    <!-- KUALITAS SEDANG -->
    <div class="kartu-kompak fade-in" style="animation-delay: 0.1s">
      <div class="kartu-header">
        <div class="kartu-icon">
          <i class="fas fa-star"></i>
        </div>
        <div class="kartu-title">
          <h3>Kualitas Sedang</h3>
          <p>Standar pasar durian</p>
        </div>
      </div>
      
      <span class="badge-sedang">
        <i class="fas fa-chart-bar"></i> KATEGORI TENGAH
      </span>
      
      <div class="kartu-konten">
        <p class="kartu-deskripsi">
          Durian dengan kualitas standar, warna normal, aroma cukup tajam, cocok untuk konsumsi sehari-hari.
        </p>
        
        <div class="range-kompak">
          <div class="range-label">
            <i class="fas fa-arrows-alt-h"></i>
            <span>Rentang Skor</span>
          </div>
          <div class="range-value">4 - 7</div>
        </div>
        
        <div class="stats-mini">
          <div class="stat-mini">
            <div class="stat-mini-value">70%</div>
            <div class="stat-mini-label">Pasar</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-value">Rp 35-50K</div>
            <div class="stat-mini-label">Harga/kg</div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- BERAT NORMAL -->
    <div class="kartu-kompak fade-in" style="animation-delay: 0.2s">
      <div class="kartu-header">
        <div class="kartu-icon">
          <i class="fas fa-weight"></i>
        </div>
        <div class="kartu-title">
          <h3>Berat Normal</h3>
          <p>Ukuran ideal keluarga</p>
        </div>
      </div>
      
      <span class="badge-sedang">
        <i class="fas fa-balance-scale"></i> UKURAN STANDAR
      </span>
      
      <div class="kartu-konten">
        <p class="kartu-deskripsi">
          Durian dengan berat optimal untuk konsumsi keluarga kecil, 5-7 pong, diameter 15-20cm.
        </p>
        
        <div class="range-kompak">
          <div class="range-label">
            <i class="fas fa-weight-hanging"></i>
            <span>Rentang Berat</span>
          </div>
          <div class="range-value">1.5 - 3.5 kg</div>
        </div>
        
        <div class="stats-mini">
          <div class="stat-mini">
            <div class="stat-mini-value">2.5 kg</div>
            <div class="stat-mini-label">Rata-rata</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-value">65%</div>
            <div class="stat-mini-label">Pasar</div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- PERMINTAAN SEDANG -->
    <div class="kartu-kompak fade-in" style="animation-delay: 0.3s">
      <div class="kartu-header">
        <div class="kartu-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="kartu-title">
          <h3>Permintaan Sedang</h3>
          <p>Pasar stabil normal</p>
        </div>
      </div>
      
      <span class="badge-sedang">
        <i class="fas fa-users"></i> PASAR STABIL
      </span>
      
      <div class="kartu-konten">
        <p class="kartu-deskripsi">
          Pasar dalam kondisi normal, permintaan stabil, tanpa lonjakan signifikan, stok cukup.
        </p>
        
        <div class="range-kompak">
          <div class="range-label">
            <i class="fas fa-percentage"></i>
            <span>Tingkat Permintaan</span>
          </div>
          <div class="range-value">30% - 70%</div>
        </div>
        
        <div class="stats-mini">
          <div class="stat-mini">
            <div class="stat-mini-value">50%</div>
            <div class="stat-mini-label">Rata-rata</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-value">8 Bulan</div>
            <div class="stat-mini-label">Per Tahun</div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- HARGA NORMAL -->
    <div class="kartu-kompak fade-in" style="animation-delay: 0.4s">
      <div class="kartu-header">
        <div class="kartu-icon">
          <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="kartu-title">
          <h3>Harga Normal</h3>
          <p>Harga wajar pasar</p>
        </div>
      </div>
      
      <span class="badge-sedang">
        <i class="fas fa-tag"></i> HARGA WAJAR
      </span>
      
      <div class="kartu-konten">
        <p class="kartu-deskripsi">
          Harga standar yang diterima pasar, memberikan keuntungan wajar untuk penjual dan pembeli.
        </p>
        
        <div class="range-kompak">
          <div class="range-label">
            <i class="fas fa-money-bill-wave"></i>
            <span>Range Harga/kg</span>
          </div>
          <div class="range-value">Rp 30K - 50K</div>
        </div>
        
        <div class="stats-mini">
          <div class="stat-mini">
            <div class="stat-mini-value">Rp 40K</div>
            <div class="stat-mini-label">Rata-rata</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-value">75%</div>
            <div class="stat-mini-label">Transaksi</div>
          </div>
        </div>
      </div>
    </div>
    
  </div>
  
  <!-- INFO BOX KOMPAK -->
  <div class="info-kecil fade-in" style="animation-delay: 0.5s">
    <div class="info-header">
      <i class="fas fa-info-circle"></i>
      <h4>Karakteristik Parameter Sedang</h4>
    </div>
    <div class="info-content">
      <p><strong>🎯 Pasar:</strong> Mayoritas konsumen (70-75%), pasar tradisional, keluarga</p>
      <p><strong>📅 Waktu:</strong> Sebagian besar tahun (8-10 bulan), hari kerja biasa</p>
      <p><strong>💰 Ekonomi:</strong> Harga terjangkau, transaksi rutin, profit stabil</p>
      <p><strong>🎯 Target:</strong> Konsumsi harian, kebutuhan rumah tangga, pasar lokal</p>
    </div>
  </div>
  
  <!-- CONTOH KASUS MINI -->
  <div class="grid-kompak" style="margin-top: 20px;">
    <div class="kartu-kompak fade-in" style="animation-delay: 0.6s">
      <div class="kartu-header">
        <div class="kartu-icon" style="background: linear-gradient(135deg, #10B981, #34D399);">
          <i class="fas fa-store"></i>
        </div>
        <div class="kartu-title">
          <h3>Contoh Kasus 1</h3>
          <p>Pasar Tradisional</p>
        </div>
      </div>
      <p class="kartu-deskripsi">
        Durian lokal kualitas standar (skor 6), berat 2.5kg, dijual Rp 40.000/kg di pasar biasa hari Selasa.
      </p>
      <div class="range-kompak">
        <div class="range-value">Total: Rp 100.000</div>
      </div>
    </div>
    
    <div class="kartu-kompak fade-in" style="animation-delay: 0.7s">
      <div class="kartu-header">
        <div class="kartu-icon" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA);">
          <i class="fas fa-home"></i>
        </div>
        <div class="kartu-title">
          <h3>Contoh Kasus 2</h3>
          <p>Konsumsi Keluarga</p>
        </div>
      </div>
      <p class="kartu-deskripsi">
        Durian untuk keluarga 4 orang, berat 3kg, permintaan normal (55%), harga Rp 45.000/kg.
      </p>
      <div class="range-kompak">
        <div class="range-value">Total: Rp 135.000</div>
      </div>
    </div>
  </div>
  
<!-- TOMBOL KEMBALI -->
<div class="btn-container fade-in" style="animation-delay: 0.8s;">
  <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
    <a href="aturan.php" class="btn-kembali" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
      <i class="fas fa-arrow-left"></i>
      Aturan Lengkap
    </a>
    
    <!-- INI YANG BENAR -->
    <a href="index.php" class="btn-kembali" style="background: linear-gradient(135deg, #4F46E5, #7C3AED);">
      <i class="fas fa-home"></i>
      Dashboard Utama
    </a>
  </div>
</div>

<script>
// Animasi sederhana
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.fade-in');
    
    cards.forEach((card, index) => {
        // Set delay berdasarkan urutan
        const delay = card.style.animationDelay || `${0.1 + (index * 0.1)}s`;
        card.style.animationDelay = delay;
        
        // Efek hover tambahan
        card.addEventListener('mouseenter', function() {
            if (this.classList.contains('kartu-kompak')) {
                this.style.transform = 'translateY(-5px)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            if (this.classList.contains('kartu-kompak')) {
                this.style.transform = 'translateY(0)';
            }
        });
    });
    
    // Efek klik pada kartu
    document.querySelectorAll('.kartu-kompak').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'translateY(-5px)';
            }, 150);
        });
    });
});
</script>

</body>
</html>