<?php
// File: debug.php
echo "<h2>🛠️ DEBUG - Preferensi Harga</h2>";

// 1. Cek file yang ada
echo "<h3>📁 File di folder belajar/:</h3>";
$files = scandir('.');
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        $size = filesize($file);
        $color = strpos(strtolower($file), 'preferensi') !== false ? 'style="color:green;font-weight:bold;"' : '';
        echo "<li $color>$file - $size bytes</li>";
    }
}
echo "</ul>";

// 2. Cek apakah ada file preferensi
echo "<h3>🔍 Cari file preferensi:</h3>";
$pref_files = [];
foreach ($files as $file) {
    if (preg_match('/preferensi/i', $file)) {
        $pref_files[] = $file;
    }
}

if (empty($pref_files)) {
    echo "<p style='color:red;'>❌ Tidak ada file dengan nama 'preferensi'</p>";
} else {
    echo "<p style='color:green;'>✅ File preferensi ditemukan:</p>";
    echo "<ul>";
    foreach ($pref_files as $file) {
        echo "<li><a href='$file'>$file</a></li>";
    }
    echo "</ul>";
}

// 3. Test buat file preferensi
echo "<h3>⚡ Buat file preferensi_harga.php:</h3>";
$code = '<?php echo "PREFERENSI HARGA - File berhasil dibuat!"; ?>';
if (file_put_contents('preferensi_harga.php', $code)) {
    echo "<p style='color:green;'>✅ File preferensi_harga.php berhasil dibuat!</p>";
    echo "<a href='preferensi_harga.php'>Test buka file</a>";
} else {
    echo "<p style='color:red;'>❌ Gagal membuat file</p>";
}

// 4. Cek permissions
echo "<h3>🔐 Permissions folder:</h3>";
echo "Current dir: " . getcwd() . "<br>";
echo "Is writable: " . (is_writable('.') ? '✅ Ya' : '❌ Tidak');
?>