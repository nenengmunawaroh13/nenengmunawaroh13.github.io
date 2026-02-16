<?php
// File: edit_profil.php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Data dari session
$user_data = [
    'nama_lengkap' => $_SESSION['nama_lengkap'] ?? 'Admin Utama',
    'email' => $_SESSION['email'] ?? 'admin@example.com',
    'telepon' => $_SESSION['telepon'] ?? '08123456789',
    'alamat' => $_SESSION['alamat'] ?? 'Jl. Durian No. 123',
    'username' => $_SESSION['username']
];

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Update session
    $_SESSION['nama_lengkap'] = $_POST['nama_lengkap'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['telepon'] = $_POST['telepon'];
    $_SESSION['alamat'] = $_POST['alamat'];
    
    $message = '✅ Data profil berhasil diperbarui!';
    $message_type = 'success';
    
    // Update tampilan
    $user_data['nama_lengkap'] = $_POST['nama_lengkap'];
    $user_data['email'] = $_POST['email'];
    $user_data['telepon'] = $_POST['telepon'];
    $user_data['alamat'] = $_POST['alamat'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Fuzzy Durian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #F59E0B;
            --primary-dark: #D97706;
            --bg-light: #FFFBEB;
            --text-dark: #78350F;
            --border: #FCD34D;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--bg-light), #FEF3C7);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.15);
            width: 100%;
            max-width: 600px;
            border: 3px solid var(--border);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
        }
        
        .body {
            padding: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.5s;
        }
        
        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border: 2px solid #10B981;
        }
        
        .alert-error {
            background: #FEE2E2;
            color: #7F1D1D;
            border: 2px solid #EF4444;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-group label i {
            color: var(--primary);
            width: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .form-control[readonly] {
            background: #f5f5f5;
            color: #666;
            cursor: not-allowed;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 25px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6B7280, #4B5563);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .info-box {
            background: var(--bg-light);
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            color: var(--text-dark);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 480px) {
            .body { padding: 20px; }
            .header { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-edit"></i> Edit Data Profil</h1>
            <p>Perbarui informasi pribadi Anda</p>
        </div>
        
        <div class="body">
            <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="edit_profil.php">
                <!-- Username (readonly) -->
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" id="username" 
                           class="form-control" 
                           value="<?php echo htmlspecialchars($user_data['username']); ?>" 
                           readonly>
                    <small style="color: #666; display: block; margin-top: 5px;">
                        <i class="fas fa-lock"></i> Username tidak dapat diubah
                    </small>
                </div>
                
                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="nama_lengkap">
                        <i class="fas fa-id-card"></i> Nama Lengkap
                    </label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                           class="form-control"
                           value="<?php echo htmlspecialchars($user_data['nama_lengkap']); ?>"
                           required>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email"
                           class="form-control"
                           value="<?php echo htmlspecialchars($user_data['email']); ?>"
                           required>
                </div>
                
                <!-- Telepon -->
                <div class="form-group">
                    <label for="telepon">
                        <i class="fas fa-phone"></i> Nomor Telepon
                    </label>
                    <input type="tel" id="telepon" name="telepon"
                           class="form-control"
                           value="<?php echo htmlspecialchars($user_data['telepon']); ?>">
                </div>
                
                <!-- Alamat -->
                <div class="form-group">
                    <label for="alamat">
                        <i class="fas fa-map-marker-alt"></i> Alamat
                    </label>
                    <textarea id="alamat" name="alamat" 
                              class="form-control" 
                              rows="3"><?php echo htmlspecialchars($user_data['alamat']); ?></textarea>
                </div>
                
                <button type="submit" name="update_profile" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                
                <a href="profil.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Profil
                </a>
            </form>
            
            <div class="info-box">
                <p><strong><i class="fas fa-info-circle"></i> Informasi:</strong></p>
                <ul style="margin-top: 5px; padding-left: 20px;">
                    <li>Username merupakan identifikasi unik sistem dan tidak dapat diubah</li>
                    <li>Email digunakan untuk notifikasi dan pemulihan akun</li>
                    <li>Pastikan data yang dimasukkan valid dan dapat dihubungi</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script>
    // Auto-hide success message
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    if (successAlert.parentNode) {
                        successAlert.remove();
                    }
                }, 300);
            }, 4000);
        }
    });
    </script>
</body>
</html>