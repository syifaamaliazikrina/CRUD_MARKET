<?php
require "function.php";

$barang = [];

if (isset($_GET["btnCari"])) {
    $huruf = $_GET["huruf"];
    $barang = tampil("SELECT * FROM barang 
                    WHERE SUBSTR(nama_barang,1,1) = '$huruf' 
                    ORDER BY nama_barang ASC");
} else {
    $barang = tampil("SELECT * FROM barang ORDER BY nama_barang ASC");
}

$id = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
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
          <a class="nav-link" href="pembeli.php">Data Pembeli</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active fw-bold" href="barang.php">Data Barang</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h1 class="mb-4">Data Barang</h1>
    
    <div class="d-flex justify-content-between mb-3">
        <a href="tambah.php" class="btn btn-danger">Tambah</a>
        
        <form action="" method="get" class="d-flex">
            <input type="text" name="huruf" maxlength="1" class="form-control me-2" placeholder="Huruf..." required>
            <button type="submit" name="btnCari" class="btn btn-outline-danger">Cari</button>
        </form>
    </div>

    <table class="table table-bordered table-striped table-hover mt-4">
        <thead class="table-danger">
        <tr>
            <th>Id</th>
            <th>Nama Barang</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if(count($barang) > 0): ?>
            <?php foreach ($barang as $row) : ?>
            <tr>
                <td><?= $id++ ?></td>
                <td><?= $row["nama_barang"]; ?></td>
                <td>
                    <a href="detail.php?id_barang=<?= $row["id_barang"]; ?>" class="btn btn-outline-danger btn-sm">Detail</a>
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
