<?php
// parameter_sedang.php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Parameter Sedang</title>
</head>
<body>
    <h1>Parameter Sedang</h1>
    <p>Halaman untuk mengatur parameter sedang...</p>
    <a href="preferensi_harga.php">Kembali</a>
</body>
</html>