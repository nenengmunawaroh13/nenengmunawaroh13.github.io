<?php
require 'koneksi.php';
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { die('ID tidak valid'); }

$stmt = mysqli_prepare($con, "SELECT d.*, u.username, u.name FROM durian_data d LEFT JOIN users u ON d.user_id = u.id WHERE d.id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$row = mysqli_fetch_assoc($res)) { die('Data tidak ditemukan'); }

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Hasil Perhitungan</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4">
    <h4>Hasil Perhitungan Harga Durian</h4>
    <table class="table">
      <tr><th>Penginput</th><td><?= htmlspecialchars($row['username'].' ('.$row['name'].')') ?></td></tr>
      <tr><th>Kualitas</th><td><?= htmlspecialchars($row['kualitas']) ?></td></tr>
      <tr><th>Berat (kg)</th><td><?= htmlspecialchars($row['berat']) ?></td></tr>
      <tr><th>Permintaan</th><td><?= htmlspecialchars($row['permintaan']) ?></td></tr>
      <tr><th>Harga per kg</th><td>Rp <?= number_format($row['harga_per_kg'],0,',','.') ?></td></tr>
      <tr><th>Total</th><td>Rp <?= number_format($row['total'],0,',','.') ?></td></tr>
      <tr><th>Waktu</th><td><?= $row['created_at'] ?></td></tr>
    </table>
    <a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    <a href="input_durian.php" class="btn btn-primary">Input Lagi</a>
  </div>
</div>
</body>
</html>
