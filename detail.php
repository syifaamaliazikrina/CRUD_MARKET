<?php
require "function.php";

$id_barang = $_GET['id_barang'];
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id_barang")[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-header text-white fw-bold" style="background-color: #f8a5c2;">
            Detail Barang
        </div>
        <div class="card-body">
            <p><strong>Nama Barang:</strong> <?= $barang['nama_barang']; ?></p>
            <p><strong>Harga:</strong> Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></p>
            <p><strong>Stok:</strong> <?= $barang['stok']; ?></p>

            <a href="edit_barang.php?id_barang=<?= $barang['id_barang']; ?>" 
               class="btn text-white" style="background-color: #f78fb3;">Edit</a>

            <a href="hapus.php?id_barang=<?= $barang['id_barang']; ?>" 
               class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>

            <a href="barang.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
