<?php
// File: ekspor.php
session_start();
require_once 'koneksi.php'; // Pastikan ada file koneksi.php

// Cek login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Query data untuk diekspor
$sql = "SELECT * FROM evaluations WHERE username = ? ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['username']]);
$data = $stmt->fetchAll();

// Header untuk download Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="riwayat_durian_' . date('Y-m-d') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Export Data Durian</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4F46E5;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Data Riwayat Perhitungan Harga Durian</h2>
    <h4>Tanggal Export: <?= date('d/m/Y H:i') ?></h4>
    <h4>User: <?= htmlspecialchars($_SESSION['username']) ?></h4>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kualitas</th>
                <th>Berat (kg)</th>
                <th>Permintaan (%)</th>
                <th>Harga per kg</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($data): ?>
                <?php foreach ($data as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                    <td><?= number_format($row['kualitas'], 1) ?></td>
                    <td><?= number_format($row['berat'], 2) ?></td>
                    <td><?= number_format($row['permintaan'], 1) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align: right; font-weight: bold;">Total Keseluruhan:</td>
                <td style="font-weight: bold;">
                    Rp <?= isset($data[0]) ? number_format(array_sum(array_column($data, 'total_harga')), 0, ',', '.') : '0' ?>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>