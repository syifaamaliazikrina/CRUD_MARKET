<?php
require "function.php";

$pembeli = tampil("SELECT * FROM pembeli ORDER BY nama_pembeli ASC");
$barang  = tampil("SELECT * FROM barang ORDER BY nama_barang ASC");

if (isset($_POST["submit"])) {
    $id_pembeli = $_POST["id_pembeli"];
    $id_barang  = $_POST["id_barang"];
    $jumlah     = $_POST["jumlah_beli"];

    $query = "INSERT INTO penjualan (id_pembeli, id_barang, jumlah_beli) 
              VALUES ('$id_pembeli', '$id_barang', '$jumlah')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data penjualan berhasil ditambahkan!');window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header text-white" style="background-color: #ffb6c1;">
      <h5 class="mb-0">Tambah Data Penjualan</h5>
    </div>
    <div class="card-body">
      <form action="" method="post">
        
        <div class="mb-3">
          <label for="id_pembeli" class="form-label">Nama Pembeli</label>
          <select name="id_pembeli" id="id_pembeli" class="form-select" required>
            <option value="">-- Pilih Pembeli --</option>
            <?php foreach($pembeli as $p): ?>
              <option value="<?= $p['id_pembeli']; ?>"><?= $p['nama_pembeli']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="id_barang" class="form-label">Nama Barang</label>
          <select name="id_barang" id="id_barang" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            <?php foreach($barang as $b): ?>
              <option value="<?= $b['id_barang']; ?>"><?= $b['nama_barang']; ?> (stok: <?= $b['stok']; ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="jumlah_beli" class="form-label">Jumlah Beli</label>
          <input type="number" name="jumlah_beli" id="jumlah_beli" class="form-control" required min="1">
        </div>

        <div class="d-flex justify-content-between">
          <a href="index.php" class="btn btn-secondary">Kembali</a>
          <button type="submit" name="submit" class="btn text-white" style="background-color: #ff69b4;">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
