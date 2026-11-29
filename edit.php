<?php
require 'koneksi.php';

$id = (int) $_GET['id'];

if (isset($_POST['update'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];

    $query = "UPDATE barang SET nama_barang='$nama', harga=$harga, stok=$stok WHERE id=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id = $id");
$barang = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Data Barang</h2>
    <form method="POST">
        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" value="<?= htmlspecialchars($barang['nama_barang']); ?>" required>
        <label>Harga (Rp):</label>
        <input type="number" name="harga" value="<?= $barang['harga']; ?>" required>
        <label>Stok:</label>
        <input type="number" name="stok" value="<?= $barang['stok']; ?>" required>
        <button type="submit" name="update" class="btn btn-edit">Update</button>
        <a href="index.php" class="btn btn-batal">Batal</a>
    </form>
</body>
</html>