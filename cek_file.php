<?php
echo "<h2>Cek File di Folder belajar/</h2>";
echo "Current directory: " . getcwd() . "<br><br>";

$files = scandir('.');
echo "<h3>Daftar File:</h3>";
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        $size = filesize($file);
        $color = strpos($file, 'ubah_password') !== false ? 'style="color:green;font-weight:bold;"' : '';
        echo "<li $color>$file - $size bytes</li>";
    }
}
echo "</ul>";

// Cek khusus ubah_password.php
echo "<h3>Cek ubah_password.php:</h3>";
if (file_exists('ubah_password.php')) {
    echo "<span style='color:green;font-weight:bold;'>✓ File ubah_password.php ADA</span><br>";
    echo "Size: " . filesize('ubah_password.php') . " bytes<br>";
    echo "Path: " . realpath('ubah_password.php') . "<br>";
} else {
    echo "<span style='color:red;font-weight:bold;'>✗ File ubah_password.php TIDAK ADA</span><br>";
}

// Coba akses
echo "<h3>Test Akses:</h3>";
echo "<a href='ubah_password.php'>Coba buka ubah_password.php</a><br>";
echo "<a href='profil.php'>Coba buka profil.php</a>";
?>