<?php
// hapus.php (versi POST)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    // ... kode hapus ...
}
?>