<?php
require "function.php";

$id_pembeli = $_GET['id_pembeli'];
$pembeli = tampil("SELECT * FROM pembeli WHERE id_pembeli = $id_pembeli")[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-header text-white fw-bold" style="background-color: #f8a5c2;">
            Detail Pembeli
        </div>
        <div class="card-body">
            <p><strong>Nama:</strong> <?= $pembeli['nama_pembeli']; ?></p>
            <p><strong>Alamat:</strong> <?= $pembeli['alamat']; ?></p>
            <p><strong>No Telepon:</strong> <?= $pembeli['no_telepon']; ?></p>

            <a href="edit_pembeli.php?id_pembeli=<?= $pembeli['id_pembeli']; ?>" 
               class="btn text-white" style="background-color: #f78fb3;">Edit</a>

            <a href="hapus.php?id_pembeli=<?= $pembeli['id_pembeli']; ?>" 
               class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>

            <a href="pembeli.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
