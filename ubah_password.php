<?php 
// UBAH PASSWORD SISTEM FUZZY DURIAN 
session_start(); 
if (!isset($_SESSION['username'])) { 
    header('Location: login.php'); 
    exit; 
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Ubah Password</title> 
    <style> 
        body { font-family: Arial; padding: 40px; background: #f0f9ff; } 
        .box { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(245, 158, 11, 0.2); border: 3px solid #F59E0B; } 
        h1 { color: #D97706; text-align: center; } 
        input { width: 100%%; padding: 15px; margin: 10px 0; border: 2px solid #FCD34D; border-radius: 10px; font-size: 16px; } 
        button { background: #F59E0B; color: white; padding: 15px; border: none; border-radius: 10px; width: 100%%; font-size: 18px; cursor: pointer; margin-top: 10px; } 
        button:hover { background: #D97706; } 
        a { color: #F59E0B; text-decoration: none; display: block; text-align: center; margin-top: 20px; } 
    </style> 
</head> 
<body> 
    <div class="box"> 
        <h1>?? Ubah Password</h1> 
        <p style="text-align:center;color:#666;">Sistem Fuzzy Durian</p> 
 
        <form method="POST" action="ubah_password.php"> 
            <input type="password" name="current_password" placeholder="Password saat ini" required> 
            <input type="password" name="new_password" placeholder="Password baru (minimal 6 karakter)" required> 
            <input type="password" name="confirm_password" placeholder="Konfirmasi password baru" required> 
            <button type="submit" name="change_password">?? Simpan Password Baru</button> 
        </form> 
 
        <a href="profil.php"> Kembali ke Profil</a> 
 
        <hr style="margin: 30px 0;"> 
        <div style="background: #FFFBEB; padding: 15px; border-radius: 10px; color: #92400E;"> 
            <strong>?? Informasi:</strong> Password default untuk testing adalah <strong>admin123</strong> 
        </div> 
    </div> 
</body> 
</html> 
