<?php
require 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];

    $query = "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', $harga, $stok)";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Barang Baru</h2>
    <form method="POST">
        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" required>
        <label>Harga (Rp):</label>
        <input type="number" name="harga" required>
        <label>Stok:</label>
        <input type="number" name="stok" required>
        <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button>
        <a href="index.php" class="btn btn-batal">Batal</a>
    </form>
</body>
</html>