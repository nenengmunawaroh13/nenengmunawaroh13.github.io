<?php
require_once 'koneksi.php';

$id = $_GET['id'];

mysqli_query($con, "DELETE FROM kriteria WHERE id_kriteria='$id'");

header("Location: index.php");

?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kriteria</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h4>Data Kriteria</h4>
<a href="kriteria_tambah.php" class="btn btn-primary mb-3">+ Tambah Kriteria</a>

<table class="table table-bordered">
<tr>
    <th>No</th><th>Kode</th><th>Nama</th><th>Bobot</th><th>Atribut</th><th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['kode_kriteria'] ?></td>
    <td><?= $d['nama_kriteria'] ?></td>
    <td><?= $d['bobot'] ?></td>
    <td><?= ucfirst($d['atribut']) ?></td>
    <td>
        <a href="kriteria_edit.php?id=<?= $d['id_kriteria'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="kriteria_hapus.php?id=<?= $d['id_kriteria'] ?>"
           onclick="return confirm('Hapus data ini?')" 
           class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
<a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>

</body>
</html>
