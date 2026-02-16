<?php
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

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;
$data = null;

// Ambil data yang akan diedit
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM evaluations WHERE id = ? AND username = ?");
    $stmt->execute([$id, $_SESSION['username']]);
    $data = $stmt->fetch();
}

// Jika data tidak ditemukan
if (!$data) {
    header('Location: index.php?error=Data tidak ditemukan');
    exit;
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $quality = floatval($_POST['quality']);
    $weight = floatval($_POST['weight']);
    $demand = floatval($_POST['demand']);
    
    if ($quality >= 0 && $quality <= 10 && $weight > 0 && $demand >= 0 && $demand <= 100) {
        // Fungsi fuzzy (salin dari index.php)
        function fuzzy_harga($quality, $weight, $demand) {
            // Fungsi-fungsi fuzzy sama seperti di index.php
            // ... (copy dari index.php) ...
            return 35000; // placeholder
        }
        
        $price_per_kg = fuzzy_harga($quality, $weight, $demand);
        $total_price = $price_per_kg * $weight;
        
        // Update database
        $stmt = $pdo->prepare("UPDATE evaluations SET kualitas = ?, berat = ?, permintaan = ?, harga = ?, total_harga = ? WHERE id = ? AND username = ?");
        $stmt->execute([$quality, $weight, $demand, $price_per_kg, $total_price, $id, $_SESSION['username']]);
        
        header('Location: index.php?msg=Data berhasil diperbarui');
        exit;
    } else {
        $error = "Input tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data - Fuzzy Durian</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #4F46E5;
      --primary-dark: #3730A3;
    }
    
    body {
      background: #F8FAFC;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .edit-container {
      max-width: 600px;
      margin: 50px auto;
      padding: 20px;
    }
    
    .edit-card {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .btn-back {
      background: #6c757d;
      color: white;
    }
    
    .btn-update {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
    }
  </style>
</head>
<body>
  <div class="edit-container">
    <div class="edit-card">
      <h3 class="text-center mb-4"><i class="fas fa-edit"></i> Edit Data Durian</h3>
      
      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      
      <form method="post">
        <input type="hidden" name="update" value="1">
        
        <div class="form-group">
          <label>Kualitas (0-10)</label>
          <input type="number" class="form-control" name="quality" 
                 value="<?= htmlspecialchars($data['kualitas'] ?? '') ?>" 
                 min="0" max="10" step="0.1" required>
        </div>
        
        <div class="form-group">
          <label>Berat (kg)</label>
          <input type="number" class="form-control" name="weight" 
                 value="<?= htmlspecialchars($data['berat'] ?? '') ?>" 
                 min="0.1" step="0.1" required>
        </div>
        
        <div class="form-group">
          <label>Permintaan (0-100%)</label>
          <input type="number" class="form-control" name="demand" 
                 value="<?= htmlspecialchars($data['permintaan'] ?? '') ?>" 
                 min="0" max="100" required>
        </div>
        
        <div class="d-flex gap-2">
          <a href="index.php" class="btn btn-back flex-fill">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-update flex-fill">
            <i class="fas fa-save"></i> Update Data
          </button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>