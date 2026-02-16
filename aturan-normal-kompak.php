<?php
// File: belajar/aturan-normal-kompak.php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parameter Normal/Kompak - Fuzzy Durian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            min-height: 100vh;
            padding: 15px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
            border: 2px solid #93C5FD;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #93C5FD;
        }
        
        .header h1 {
            color: #1D4ED8;
            font-size: 26px;
            margin-bottom: 8px;
        }
        
        .header p {
            color: #1E40AF;
            font-size: 14px;
        }
        
        .tab-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .tab {
            padding: 10px 20px;
            background: #EFF6FF;
            border: 2px solid #93C5FD;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #1D4ED8;
            transition: all 0.3s;
        }
        
        .tab.active {
            background: #3B82F6;
            color: white;
            border-color: #1D4ED8;
        }
        
        .tab-content {
            display: none;
            animation: fadeIn 0.5s;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .parameter-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .parameter-table th {
            background: #3B82F6;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        .parameter-table td {
            padding: 10px;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .parameter-table tr:nth-child(even) {
            background: #F8FAFC;
        }
        
        .parameter-table tr:hover {
            background: #EFF6FF;
        }
        
        .param-category {
            background: #DBEAFE;
            border-left: 4px solid #3B82F6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .param-category h3 {
            color: #1D4ED8;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .param-list {
            list-style: none;
        }
        
        .param-list li {
            padding: 8px 0;
            border-bottom: 1px dashed #BFDBFE;
            display: flex;
            justify-content: space-between;
        }
        
        .param-list li:last-child {
            border-bottom: none;
        }
        
        .param-label {
            font-weight: 500;
            color: #1E40AF;
        }
        
        .param-value {
            font-weight: 600;
            color: #3B82F6;
            background: #EFF6FF;
            padding: 4px 12px;
            border-radius: 15px;
            border: 1px solid #93C5FD;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #3B82F6, #1D4ED8);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform 0.3s;
            font-size: 14px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-container {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #10B981, #059669);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #F59E0B, #D97706);
        }
        
        .info-box {
            background: #EFF6FF;
            border: 2px solid #93C5FD;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .tab-container {
                flex-direction: column;
            }
            
            .parameter-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-sliders-h"></i> Parameter Normal/Kompak Durian</h1>
            <p>Pengaturan parameter untuk durian dengan karakteristik normal dan kompak</p>
        </div>
        
        <div class="tab-container">
            <div class="tab active" onclick="showTab('berat')">Parameter Berat</div>
            <div class="tab" onclick="showTab('kualitas')">Parameter Kualitas</div>
            <div class="tab" onclick="showTab('harga')">Parameter Harga</div>
            <div class="tab" onclick="showTab('aturan')">Aturan Fuzzy</div>
        </div>
        
        <!-- TAB BERAT -->
        <div id="berat" class="tab-content active">
            <div class="param-category">
                <h3><i class="fas fa-weight"></i> Kategori Berat Durian Normal/Kompak</h3>
                <ul class="param-list">
                    <li>
                        <span class="param-label">Sangat Ringan</span>
                        <span class="param-value">1.0 - 1.5 kg</span>
                    </li>
                    <li>
                        <span class="param-label">Ringan</span>
                        <span class="param-value">1.5 - 2.2 kg</span>
                    </li>
                    <li>
                        <span class="param-label">Normal</span>
                        <span class="param-value">2.2 - 3.0 kg</span>
                    </li>
                    <li>
                        <span class="param-label">Berat</span>
                        <span class="param-value">3.0 - 3.8 kg</span>
                    </li>
                    <li>
                        <span class="param-label">Sangat Berat</span>
                        <span class="param-value">3.8 - 4.5 kg</span>
                    </li>
                </ul>
            </div>
            
            <table class="parameter-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Rentang Berat</th>
                        <th>Karakteristik</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Kompak</strong></td>
                        <td>1.8 - 2.5 kg</td>
                        <td>Padat, daging tebal, biji kecil</td>
                    </tr>
                    <tr>
                        <td><strong>Normal</strong></td>
                        <td>2.5 - 3.2 kg</td>
                        <td>Proporsional, rasa seimbang</td>
                    </tr>
                    <tr>
                        <td><strong>Besar</strong></td>
                        <td>3.2 - 4.0 kg</td>
                        <td>Daging banyak, cocok untuk keluarga</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- TAB KUALITAS -->
        <div id="kualitas" class="tab-content">
            <div class="param-category">
                <h3><i class="fas fa-star"></i> Parameter Kualitas Durian</h3>
                <ul class="param-list">
                    <li>
                        <span class="param-label">Kualitas Rendah</span>
                        <span class="param-value">Skor 1 - 4</span>
                    </li>
                    <li>
                        <span class="param-label">Kualitas Sedang</span>
                        <span class="param-value">Skor 5 - 7</span>
                    </li>
                    <li>
                        <span class="param-label">Kualitas Tinggi</span>
                        <span class="param-value">Skor 8 - 10</span>
                    </li>
                </ul>
            </div>
            
            <div class="info-box">
                <h3><i class="fas fa-info-circle"></i> Kriteria Penilaian Kualitas</h3>
                <p><strong>Aroma:</strong> Harum khas durian matang (20%)</p>
                <p><strong>Tekstur:</strong> Lembut tapi tidak lembek (30%)</p>
                <p><strong>Rasa:</strong> Manis legit, tidak pahit (40%)</p>
                <p><strong>Warna:</strong> Kuning keemasan (10%)</p>
            </div>
        </div>
        
        <!-- TAB HARGA -->
        <div id="harga" class="tab-content">
            <div class="param-category">
                <h3><i class="fas fa-tags"></i> Rentang Harga Normal/Kompak</h3>
                <ul class="param-list">
                    <li>
                        <span class="param-label">Harga Minimum</span>
                        <span class="param-value">Rp 30.000/kg</span>
                    </li>
                    <li>
                        <span class="param-label">Harga Normal</span>
                        <span class="param-value">Rp 40.000 - 50.000/kg</span>
                    </li>
                    <li>
                        <span class="param-label">Harga Premium</span>
                        <span class="param-value">Rp 55.000 - 65.000/kg</span>
                    </li>
                    <li>
                        <span class="param-label">Harga Maksimum</span>
                        <span class="param-value">Rp 75.000/kg</span>
                    </li>
                </ul>
            </div>
            
            <div class="info-box">
                <h3><i class="fas fa-calculator"></i> Formula Perhitungan</h3>
                <p><strong>Harga Dasar:</strong> Berat × Harga per kg</p>
                <p><strong>Bonus Kualitas:</strong> (Skor kualitas / 10) × 20%</p>
                <p><strong>Faktor Musim:</strong> +15% di musim puncak</p>
                <p><strong>Diskon:</strong> -10% untuk pembelian > 5 kg</p>
            </div>
        </div>
        
        <!-- TAB ATURAN -->
        <div id="aturan" class="tab-content">
            <div class="param-category">
                <h3><i class="fas fa-sitemap"></i> Aturan Fuzzy Logic</h3>
                <p>Sistem menerapkan 27 aturan kombinasi dari 3 parameter utama:</p>
            </div>
            
            <table class="parameter-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kualitas</th>
                        <th>Berat</th>
                        <th>Permintaan</th>
                        <th>Rekomendasi Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Tinggi</td>
                        <td>Normal</td>
                        <td>Tinggi</td>
                        <td>Premium</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Tinggi</td>
                        <td>Besar</td>
                        <td>Sedang</td>
                        <td>Sedang-Tinggi</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Sedang</td>
                        <td>Normal</td>
                        <td>Sedang</td>
                        <td>Normal</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Rendah</td>
                        <td>Kecil</td>
                        <td>Rendah</td>
                        <td>Diskon</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Sedang</td>
                        <td>Kompak</td>
                        <td>Tinggi</td>
                        <td>Sedang-Tinggi</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="info-box">
                <h3><i class="fas fa-lightbulb"></i> Contoh Implementasi</h3>
                <p><strong>Durian Kompak (2.2 kg, Kualitas 8, Permintaan Tinggi):</strong></p>
                <p>Harga = (2.2 × Rp 45.000) + 20% bonus kualitas + 10% faktor musim = <strong>Rp 118.800</strong></p>
                <p><strong>Harga per kg ≈ Rp 54.000</strong> (kategori Premium)</p>
            </div>
        </div>
        
        <div class="btn-container">
            <a href="preferensi_harga.php" class="btn btn-warning">
                <i class="fas fa-arrow-left"></i> Kembali ke Preferensi
            </a>
            
            <a href="aturan.php" class="btn">
                <i class="fas fa-book"></i> Aturan Lengkap
            </a>
            
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Dashboard
            </a>
            
            <a href="analisis.php" class="btn">
                <i class="fas fa-chart-line"></i> Analisis
            </a>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Sembunyikan semua tab konten
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Tampilkan tab yang dipilih
            document.getElementById(tabName).classList.add('active');
            
            // Update tab aktif
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            event.target.classList.add('active');
        }
        
        // Inisialisasi tab pertama sebagai aktif
        document.addEventListener('DOMContentLoaded', function() {
            showTab('berat');
        });
    </script>
</body>
</html>