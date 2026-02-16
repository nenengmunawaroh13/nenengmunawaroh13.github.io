<?php
$code = '<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$current_password_hash = password_hash("admin123", PASSWORD_DEFAULT);
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {
    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = "Semua field harus diisi!";
        $message_type = "error";
    } elseif (!password_verify($current_password, $current_password_hash)) {
        $message = "Password saat ini salah!";
        $message_type = "error";
    } elseif (strlen($new_password) < 6) {
        $message = "Password baru minimal 6 karakter!";
        $message_type = "error";
    } elseif ($new_password !== $confirm_password) {
        $message = "Password baru dan konfirmasi tidak cocok!";
        $message_type = "error";
    } else {
        $message = "✓ Password berhasil diubah!";
        $message_type = "success";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Password</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; }
        input { padding: 10px; margin: 5px; width: 300px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>📝 Ubah Password</h1>
    
    <?php if ($message): ?>
        <div class="<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <p><strong>Password Saat Ini:</strong><br>
        <input type="password" name="current_password" placeholder="admin123" required></p>
        
        <p><strong>Password Baru:</strong><br>
        <input type="password" name="new_password" placeholder="Minimal 6 karakter" required></p>
        
        <p><strong>Konfirmasi Password Baru:</strong><br>
        <input type="password" name="confirm_password" placeholder="Ulangi password baru" required></p>
        
        <button type="submit" name="change_password">💾 Ubah Password</button>
    </form>
    
    <p><a href="profil.php">← Kembali ke Profil</a></p>
    
    <hr>
    <p><small>Password default: <strong>admin123</strong></small></p>
</body>
</html>';

// Buat file
file_put_contents('ubah_password.php', $code);

echo "✅ File ubah_password.php BERHASIL dibuat!<br>";
echo "📁 Lokasi: " . realpath('ubah_password.php') . "<br>";
echo "📏 Size: " . filesize('ubah_password.php') . " bytes<br>";
echo "<br><a href='ubah_password.php' style='padding:10px 20px;background:green;color:white;text-decoration:none;'>🔥 KLIK DI SINI UNTUK BUKA</a>";
?>