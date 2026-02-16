<?php
// File: belajar/profil.php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Data pengguna (contoh - nanti bisa diambil dari database)
$user_data = [
    'username' => $_SESSION['username'],
    'email' => isset($_SESSION['email']) ? $_SESSION['email'] : 'admin@example.com',
    'role' => isset($_SESSION['role']) ? $_SESSION['role'] : 'Administrator',
    'login_terakhir' => date('d-m-Y H:i:s'),
    'member_sejak' => '2024-01-01',
    'nama_lengkap' => isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Admin Utama',
    'telepon' => isset($_SESSION['telepon']) ? $_SESSION['telepon'] : '08123456789',
    'alamat' => isset($_SESSION['alamat']) ? $_SESSION['alamat'] : 'Jl. Durian No. 123'
];

// Cek apakah form edit disubmit
$edit_mode = isset($_GET['edit']) && $_GET['edit'] == 'true';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Simpan data yang diedit (contoh - nanti bisa disimpan ke database)
    if (isset($_POST['nama_lengkap'])) $_SESSION['nama_lengkap'] = $_POST['nama_lengkap'];
    if (isset($_POST['email'])) $_SESSION['email'] = $_POST['email'];
    if (isset($_POST['telepon'])) $_SESSION['telepon'] = $_POST['telepon'];
    if (isset($_POST['alamat'])) $_SESSION['alamat'] = $_POST['alamat'];
    
    $success_msg = 'Profil berhasil diperbarui!';
    
    // Update data tampilan
    $user_data['nama_lengkap'] = $_POST['nama_lengkap'];
    $user_data['email'] = $_POST['email'];
    $user_data['telepon'] = $_POST['telepon'];
    $user_data['alamat'] = $_POST['alamat'];
    
    // Redirect ke mode view
    header('Location: profil.php?success=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Fuzzy Durian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .profile-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #F59E0B;
            border: 5px solid rgba(255, 255, 255, 0.3);
        }
        
        .profile-name {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .profile-role {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            font-size: 14px;
        }
        
        .profile-body {
            padding: 30px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            background: #FFFBEB;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #D97706;
            margin-right: 15px;
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .info-content h4 {
            color: #666;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 3px;
        }
        
        .info-content p {
            color: #333;
            font-size: 16px;
            font-weight: 500;
        }
        
        /* Keterangan username */
        .username-note {
            background: #FFFBEB;
            color: #92400E;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
            border: 1px solid #FCD34D;
        }
        
        /* Form Edit Styling */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #F59E0B;
        }
        
        .form-group input[disabled] {
            background: #f5f5f5;
            color: #666;
            cursor: not-allowed;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        /* Tombol */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform 0.3s, opacity 0.3s;
            font-size: 14px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #F59E0B, #D97706);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6B7280, #9CA3AF);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10B981, #059669);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #EF4444, #DC2626);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        }
        
        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .btn-full {
            width: 100%;
            justify-content: center;
        }
        
        .success-message {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            animation: fadeIn 0.5s;
        }
        
        .edit-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }
        
        .edit-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Info Box */
        .info-box {
            background: #FEF3C7;
            border: 2px solid #FCD34D;
            border-radius: 10px;
            padding: 15px;
            margin-top: 25px;
            color: #92400E;
        }
        
        .info-box h4 {
            font-size: 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-box ul {
            margin: 0;
            padding-left: 20px;
            font-size: 12px;
            line-height: 1.5;
        }
        
        .info-box li {
            margin-bottom: 5px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 480px) {
            .profile-body {
                padding: 20px;
            }
            
            .profile-header {
                padding: 20px;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h1 class="profile-name"><?php echo htmlspecialchars($user_data['nama_lengkap']); ?></h1>
            <div class="profile-role"><?php echo htmlspecialchars($user_data['role']); ?></div>
            
            <?php if (!$edit_mode): ?>
            <button class="edit-btn" onclick="location.href='?edit=true'">
                <i class="fas fa-edit"></i> Edit Profil
            </button>
            <?php endif; ?>
        </div>
        
        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            Profil berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <div class="profile-body">
            <?php if ($edit_mode): ?>
                <!-- FORM EDIT -->
                <form method="POST" action="profil.php">
                    <div class="form-group">
                        <label for="nama_lengkap"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" 
                               value="<?php echo htmlspecialchars($user_data['nama_lengkap']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="username"><i class="fas fa-at"></i> Username</label>
                        <input type="text" id="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" disabled>
                        <div class="username-note">
                            <i class="fas fa-lock"></i> Username tidak dapat diubah (identifikasi unik sistem)
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user_data['email']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telepon"><i class="fas fa-phone"></i> Nomor Telepon</label>
                        <input type="tel" id="telepon" name="telepon" 
                               value="<?php echo htmlspecialchars($user_data['telepon']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="role"><i class="fas fa-user-tag"></i> Role</label>
                        <input type="text" id="role" value="<?php echo htmlspecialchars($user_data['role']); ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                        <textarea id="alamat" name="alamat"><?php echo htmlspecialchars($user_data['alamat']); ?></textarea>
                    </div>
                    
                    <div class="btn-container">
                        <button type="submit" name="update_profile" class="btn btn-success btn-full">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        
                        <a href="profil.php" class="btn btn-secondary btn-full">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <!-- TAMPILAN VIEW -->
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="info-content">
                        <h4>Nama Lengkap</h4>
                        <p><?php echo htmlspecialchars($user_data['nama_lengkap']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-at"></i>
                    </div>
                    <div class="info-content">
                        <h4>Username</h4>
                        <p><?php echo htmlspecialchars($user_data['username']); ?></p>
                        <div class="username-note">
                            <i class="fas fa-lock"></i> Tidak dapat diubah
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p><?php echo htmlspecialchars($user_data['email']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-content">
                        <h4>Telepon</h4>
                        <p><?php echo htmlspecialchars($user_data['telepon']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <div class="info-content">
                        <h4>Role</h4>
                        <p><?php echo htmlspecialchars($user_data['role']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="info-content">
                        <h4>Member Sejak</h4>
                        <p><?php echo htmlspecialchars($user_data['member_sejak']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h4>Login Terakhir</h4>
                        <p><?php echo htmlspecialchars($user_data['login_terakhir']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Alamat</h4>
                        <p><?php echo htmlspecialchars($user_data['alamat']); ?></p>
                    </div>
                </div>
                
                <div class="btn-container">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                    
                    <a href="profil.php?edit=true" class="btn btn-success">
                        <i class="fas fa-edit"></i>
                        Edit Profil
                    </a>
                    
                    <a href="ubah_password.php" class="btn btn-info">
                        <i class="fas fa-key"></i>
                        Ubah Password
                    </a>
                    
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
                
                <!-- INFO BOX -->
                <div class="info-box">
                    <h4><i class="fas fa-info-circle"></i> Informasi Akun</h4>
                    <ul>
                        <li><strong>Username</strong> tidak dapat diubah karena merupakan identifikasi unik sistem</li>
                        <li><strong>Email</strong> dapat diubah untuk keperluan kontak dan notifikasi</li>
                        <li><strong>Password</strong> dapat diubah kapan saja untuk keamanan akun</li>
                        <li><strong>Role</strong> ditentukan oleh administrator sistem</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    // Animasi untuk pesan sukses
    document.addEventListener('DOMContentLoaded', function() {
        const successMsg = document.querySelector('.success-message');
        if (successMsg) {
            setTimeout(() => {
                successMsg.style.opacity = '0';
                successMsg.style.transform = 'translateY(-10px)';
                setTimeout(() => successMsg.remove(), 300);
            }, 3000);
        }
    });
    </script>
</body>
</html>