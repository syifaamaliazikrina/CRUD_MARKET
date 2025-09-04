<?php
require "function.php";

$dataJoin = tampil("
    SELECT p.nama_pembeli, b.nama_barang, b.stok, pen.jumlah_beli
    FROM penjualan pen
    JOIN pembeli p ON pen.id_pembeli = p.id_pembeli
    JOIN barang b ON pen.id_barang = b.id_barang
");

$no = 1;

if (isset($_POST['cari'])) {
    $keyword = $_POST['keyword'];
    $dataJoin = tampil("
        SELECT p.nama_pembeli, b.nama_barang, b.stok, pen.jumlah_beli
        FROM penjualan pen
        JOIN pembeli p ON pen.id_pembeli = p.id_pembeli
        JOIN barang b ON pen.id_barang = b.id_barang
        WHERE p.nama_pembeli LIKE '%$keyword%' 
           OR b.nama_barang LIKE '%$keyword%'
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-danger bg-opacity-50">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">MARKET</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="pembeli.php">Data Pembeli</a></li>
        <li class="nav-item"><a class="nav-link" href="barang.php">Data Barang</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h1 class="mb-4">Data Penjualan</h1>
  
  <div class="d-flex justify-content-between mb-3">
    <a href="tambah_penjualan.php" class="btn btn-danger">Tambah Penjualan</a>
    <form action="" method="post" class="d-flex">
      <input type="text" name="keyword" class="form-control me-2" placeholder="Cari...">
      <button type="submit" name="cari" class="btn btn-outline-danger">Cari</button>
    </form>
  </div>

  <table class="table table-bordered table-striped table-hover mt-4">
    <thead class="table-danger">
      <tr>
        <th>No</th>
        <th>Nama Pembeli</th>
        <th>Nama Barang</th>
        <th>Stok</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($dataJoin) > 0): ?>
        <?php foreach ($dataJoin as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row["nama_pembeli"]; ?></td>
            <td><?= $row["nama_barang"]; ?></td>
            <td><?= $row["stok"]; ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
