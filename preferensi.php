<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// File: belajar/preferensi_harga.php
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
    <title>Preferensi Harga - Fuzzy Durian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            min-height: 100vh;
            padding: 15px;
        }
        
        .container {
            max-width: 900px; /* DIKECILKAN dari 1000px */
            margin: 0 auto;
            background: white;
            border-radius: 15px; /* DIKECILKAN dari 20px */
            padding: 20px; /* DIKECILKAN dari 30px */
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.15); /* DIKECILKAN */
            border: 2px solid #FCD34D; /* DIKECILKAN dari 3px */
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px; /* DIKECILKAN dari 30px */
            padding-bottom: 15px; /* DIKECILKAN dari 20px */
            border-bottom: 2px solid #FCD34D;
        }
        
        .header h1 {
            color: #D97706;
            font-size: 26px; /* DIKECILKAN dari 32px */
            margin-bottom: 8px; /* DIKECILKAN dari 10px */
        }
        
        .header p {
            color: #92400E;
            font-size: 14px; /* DIKECILKAN dari 16px */
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* DIKECILKAN dari 300px */
            gap: 15px; /* DIKECILKAN dari 20px */
            margin-bottom: 20px; /* DIKECILKAN dari 30px */
        }
        
        .card {
            background: #FFFBEB;
            border-radius: 12px; /* DIKECILKAN dari 15px */
            padding: 18px; /* DIKECILKAN dari 25px */
            border: 2px solid #FDE68A;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-3px); /* DIKECILKAN dari -5px */
        }
        
        .card h3 {
            color: #D97706;
            margin-bottom: 12px; /* DIKECILKAN dari 15px */
            display: flex;
            align-items: center;
            gap: 8px; /* DIKECILKAN dari 10px */
            font-size: 16px; /* TAMBAHAN untuk konsistensi */
        }
        
        .card h3 i {
            font-size: 18px; /* UKURAN IKON */
        }
        
        .preference-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0; /* DIKECILKAN dari 12px */
            border-bottom: 1px dashed #FDE68A;
        }
        
        .preference-item:last-child {
            border-bottom: none;
        }
        
        .pref-label {
            font-weight: 500;
            color: #78350F;
            font-size: 13px; /* DIKECILKAN */
        }
        
        .pref-value {
            font-weight: 600;
            color: #D97706;
            background: white;
            padding: 4px 12px; /* DIKECILKAN dari 5px 15px */
            border-radius: 15px; /* DIKECILKAN dari 20px */
            border: 1px solid #FCD34D;
            font-size: 13px; /* DIKECILKAN */
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px; /* DIKECILKAN dari 10px */
            padding: 10px 20px; /* DIKECILKAN dari 12px 25px */
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
            text-decoration: none;
            border-radius: 8px; /* DIKECILKAN dari 10px */
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform 0.3s;
            font-size: 14px; /* TAMBAHAN */
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-container {
            display: flex;
            gap: 12px; /* DIKECILKAN dari 15px */
            justify-content: center;
            margin-top: 20px; /* DIKECILKAN dari 30px */
            flex-wrap: wrap;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6B7280, #4B5563);
        }
        
        .info-box {
            background: #FEF3C7;
            border: 2px solid #FCD34D;
            border-radius: 12px; /* DIKECILKAN dari 15px */
            padding: 15px; /* DIKECILKAN dari 20px */
            margin-top: 20px; /* DIKECILKAN dari 30px */
        }
        
        .info-box h3 {
            color: #D97706;
            margin-bottom: 10px; /* DIKECILKAN dari 15px */
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-box p {
            color: #78350F;
            line-height: 1.5; /* DIKECILKAN dari 1.6 */
            font-size: 13px; /* DIKECILKAN */
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .container {
                padding: 15px;
                border-radius: 12px;
            }
            
            .grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .card {
                padding: 15px;
            }
            
            .btn-container {
                gap: 10px;
            }
            
            .btn {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 22px;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
            
            .btn-container {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-chart-line"></i> Preferensi Harga Durian</h1>
            <p>Sistem Fuzzy Logic untuk menentukan harga optimal berdasarkan preferensi pasar</p>
        </div>
        
        <div class="grid">
            <div class="card">
                <h3><i class="fas fa-money-bill-wave"></i> Range Harga</h3>
                <div class="preference-item">
                    <span class="pref-label">Harga Minimum</span>
                    <span class="pref-value">Rp 25.000/kg</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Harga Maksimum</span>
                    <span class="pref-value">Rp 80.000/kg</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Harga Ideal</span>
                    <span class="pref-value">Rp 40.000 - 50.000/kg</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Harga Rata-rata Pasar</span>
                    <span class="pref-value">Rp 45.000/kg</span>
                </div>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-balance-scale"></i> Parameter Kualitas</h3>
                <div class="preference-item">
                    <span class="pref-label">Skor Kualitas Rendah</span>
                    <span class="pref-value">1 - 3</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Skor Kualitas Sedang</span>
                    <span class="pref-value">4 - 7</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Skor Kualitas Tinggi</span>
                    <span class="pref-value">8 - 10</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Kualitas Minimal Diterima</span>
                    <span class="pref-value">Skor 5</span>
                </div>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-weight-hanging"></i> Parameter Berat</h3>
                <div class="preference-item">
                    <span class="pref-label">Berat Kecil</span>
                    <span class="pref-value">1 - 1.5 kg</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Berat Normal</span>
                    <span class="pref-value">1.5 - 3.5 kg</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Berat Besar</span>
                    <span class="pref-value">3.5 - 5 kg</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Berat Ideal Keluarga</span>
                    <span class="pref-value">2 - 3 kg</span>
                </div>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-users"></i> Parameter Permintaan</h3>
                <div class="preference-item">
                    <span class="pref-label">Permintaan Rendah</span>
                    <span class="pref-value">0 - 30%</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Permintaan Sedang</span>
                    <span class="pref-value">30 - 70%</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Permintaan Tinggi</span>
                    <span class="pref-value">70 - 100%</span>
                </div>
                <div class="preference-item">
                    <span class="pref-label">Musim Puncak</span>
                    <span class="pref-value">Desember - Februari</span>
                </div>
            </div>
        </div>
        
        <div class="info-box">
            <h3>
                <i class="fas fa-info-circle"></i> Cara Kerja Sistem
            </h3>
            <p>
                Sistem Fuzzy Logic ini menganalisis 3 parameter utama: <strong>Kualitas</strong>, <strong>Berat</strong>, dan <strong>Permintaan Pasar</strong>. 
                Berdasarkan kombinasi parameter tersebut, sistem akan merekomendasikan harga optimal yang menguntungkan 
                baik untuk penjual maupun pembeli. Preferensi harga di atas adalah setting default yang dapat disesuaikan 
                dengan kondisi pasar aktual.
            </p>
        </div>
        
        <div class="btn-container">
            <a href="index.php" class="btn">
                <i class="fas fa-home"></i> Kembali ke Dashboard
            </a>
            
            <a href="aturan.php" class="btn">
                <i class="fas fa-book"></i> Lihat Aturan Lengkap
            </a>
            
            <a href="aturan-normal-kompak.php" class="btn btn-secondary">
                <i class="fas fa-chart-bar"></i> Parameter Sedang
            </a>
            
            <a href="profil.php" class="btn btn-secondary">
                <i class="fas fa-user"></i> Profil Pengguna
            </a>
        </div>
    </div>
</body>
</html>