<?php
$code = '<?php
// File: belajar/ubah_password.php
session_start();
if (!isset($_SESSION[\'username\'])) {
    header(\'Location: login.php\');
    exit;
}

$username = $_SESSION[\'username\'];
$message = \'\';
$message_type = \'\';

$current_password_hash = password_hash(\'admin123\', PASSWORD_DEFAULT);

if ($_SERVER[\'REQUEST_METHOD\'] === \'POST\' && isset($_POST[\'change_password\'])) {
    $current_password = $_POST[\'current_password\'] ?? \'\';
    $new_password = $_POST[\'new_password\'] ?? \'\';
    $confirm_password = $_POST[\'confirm_password\'] ?? \'\';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = \'Semua field harus diisi!\';
        $message_type = \'error\';
    } elseif (!password_verify($current_password, $current_password_hash)) {
        $message = \'Password saat ini salah!\';
        $message_type = \'error\';
    } elseif (strlen($new_password) < 6) {
        $message = \'Password baru minimal 6 karakter!\';
        $message_type = \'error\';
    } elseif ($new_password !== $confirm_password) {
        $message = \'Password baru dan konfirmasi tidak cocok!\';
        $message_type = \'error\';
    } else {
        $message = \'Password berhasil diubah!\';
        $message_type = \'success\';
        $_POST = [];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - Fuzzy Durian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .password-container { background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 100%; max-width: 450px; overflow: hidden; }
        .password-header { background: linear-gradient(135deg, #3B82F6, #1D4ED8); color: white; padding: 30px 20px; text-align: center; }
        .password-icon { width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; font-size: 35px; border: 4px solid rgba(255,255,255,0.3); }
        .password-title { font-size: 24px; font-weight: 600; margin-bottom: 5px; }
        .password-subtitle { opacity: 0.9; font-size: 14px; }
        .password-body { padding: 30px; }
        .message { padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px; animation: fadeIn 0.5s; }
        .message.success { background: linear-gradient(135deg, #10B981, #059669); color: white; }
        .message.error { background: linear-gradient(135deg, #EF4444, #DC2626); color: white; }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; color: #555; font-size: 14px; margin-bottom: 8px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
        .password-input { position: relative; width: 100%; }
        .password-input input { width: 100%; padding: 12px 45px 12px 15px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 15px; transition: border-color 0.3s; }
        .password-input input:focus { outline: none; border-color: #3B82F6; }
        .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #6B7280; cursor: pointer; font-size: 18px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 25px; color: white; text-decoration: none; border-radius: 10px; font-weight: 600; border: none; cursor: pointer; transition: transform 0.3s; font-size: 15px; width: 100%; justify-content: center; margin-top: 10px; }
        .btn-primary { background: linear-gradient(135deg, #3B82F6, #1D4ED8); }
        .btn-secondary { background: linear-gradient(135deg, #6B7280, #9CA3AF); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 480px) { .password-body { padding: 20px; } .password-header { padding: 20px; } }
    </style>
</head>
<body>
    <div class="password-container">
        <div class="password-header">
            <div class="password-icon"><i class="fas fa-key"></i></div>
            <h1 class="password-title">Ubah Password</h1>
            <p class="password-subtitle">Ganti password akun Anda</p>
        </div>
        <div class="password-body">
            <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <i class="fas <?php echo $message_type === \'success\' ? \'fa-check-circle\' : \'fa-exclamation-circle\'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>
            <form method="POST" action="ubah_password.php">
                <div class="form-group">
                    <label for="current_password"><i class="fas fa-lock"></i> Password Saat Ini</label>
                    <div class="password-input">
                        <input type="password" id="current_password" name="current_password" placeholder="Masukkan password saat ini" required>
                        <button type="button" class="toggle-password" onclick="togglePassword(\'current_password\')"><i class="far fa-eye"></i></button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="new_password"><i class="fas fa-lock"></i> Password Baru</label>
                    <div class="password-input">
                        <input type="password" id="new_password" name="new_password" placeholder="Masukkan password baru" required>
                        <button type="button" class="toggle-password" onclick="togglePassword(\'new_password\')"><i class="far fa-eye"></i></button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-lock"></i> Konfirmasi Password Baru</label>
                    <div class="password-input">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Masukkan ulang password baru" required>
                        <button type="button" class="toggle-password" onclick="togglePassword(\'confirm_password\')"><i class="far fa-eye"></i></button>
                    </div>
                </div>
                <button type="submit" name="change_password" class="btn btn-primary"><i class="fas fa-save"></i> Ubah Password</button>
                <a href="profil.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Profil</a>
            </form>
        </div>
    </div>
    <script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = input.nextElementSibling.querySelector(\'i\');
        if (input.type === \'password\') {
            input.type = \'text\';
            icon.classList.remove(\'fa-eye\');
            icon.classList.add(\'fa-eye-slash\');
        } else {
            input.type = \'password\';
            icon.classList.remove(\'fa-eye-slash\');
            icon.classList.add(\'fa-eye\');
        }
    }
    </script>
</body>
</html>';

// Simpan file
file_put_contents('ubah_password.php', $code);

echo "File ubah_password.php berhasil dibuat!<br>";
echo "<a href='ubah_password.php'>Klik di sini untuk membuka</a>";