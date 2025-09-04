<?php
require "function.php";

$pembeli = [];

if (isset($_GET["btnCari"])) {
    $huruf = $_GET["huruf"];
    $pembeli = tampil("SELECT * FROM pembeli 
                    WHERE SUBSTR(nama_pembeli,1,1) = '$huruf' 
                    ORDER BY nama_pembeli ASC");
} else {
    $pembeli = tampil("SELECT * FROM pembeli ORDER BY nama_pembeli ASC");
}

$id = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-danger bg-opacity-50">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">MARKET</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active fw-bold" href="pembeli.php">Data Pembeli</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="barang.php">Data Barang</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h1 class="mb-4">Data Pembeli</h1>
    
    <div class="d-flex justify-content-between mb-3">
        <a href="tambah_pembeli.php" class="btn btn-danger">Tambah</a>
        
        <form action="" method="get" class="d-flex">
            <input type="text" name="huruf" maxlength="1" class="form-control me-2" placeholder="Huruf..." required>
            <button type="submit" name="btnCari" class="btn btn-outline-danger">Cari</button>
        </form>
    </div>

    <table class="table table-bordered table-striped table-hover mt-4">
        <thead class="table-danger">
        <tr>
            <th>Id</th>
            <th>Nama Pembeli</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if(count($pembeli) > 0): ?>
            <?php foreach ($pembeli as $row) : ?>
            <tr>
                <td><?= $id++ ?></td>
                <td><?= $row["nama_pembeli"]; ?></td>
                <td>
                    <a href="detail_pembeli.php?id_pembeli=<?= $row["id_pembeli"]; ?>" class="btn btn-outline-danger btn-sm">Detail</a>
                </td>
            </tr>
            <?php endforeach ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
