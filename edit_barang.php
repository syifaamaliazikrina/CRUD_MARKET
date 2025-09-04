<?php
require "function.php";

// ambil id dari url
if (!isset($_GET['id_barang'])) {
    header("Location: barang.php");
    exit;
}
$id_barang = (int)$_GET['id_barang'];

$edit = tampil("SELECT * FROM barang WHERE id_barang = $id_barang")[0] ?? null;
if (!$edit) {
    echo "<script>alert('Data tidak ditemukan');window.location.href='barang.php';</script>";
    exit;
}

if (isset($_POST['submit'])) {
    if (editBarang($_POST) > 0) {
        echo "<script>alert('Data berhasil diubah!');window.location.href='barang.php';</script>";
    } else {
        echo "<script>alert('Tidak ada perubahan / gagal mengubah');window.location.href='barang.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card border-0 shadow" style="background-color:#ffe6f2;">
    <div class="card-body">
      <h3 class="text-center mb-4" style="color:#cc3366;">Edit Barang</h3>

      <form action="" method="post">
        <input type="hidden" name="id_barang" value="<?= htmlspecialchars($edit['id_barang']) ?>">

        <div class="mb-3">
          <label class="form-label" style="color:#cc3366;">Nama Barang</label>
          <input type="text" name="nama_barang" class="form-control border-0" required value="<?= htmlspecialchars($edit['nama_barang']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label" style="color:#cc3366;">Harga</label>
          <input type="number" name="harga" class="form-control border-0" required value="<?= htmlspecialchars($edit['harga']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label" style="color:#cc3366;">Stok</label>
          <input type="number" name="stok" class="form-control border-0" required value="<?= htmlspecialchars($edit['stok']) ?>">
        </div>

        <div class="d-flex justify-content-between">
          <button type="submit" name="submit" class="btn" style="background-color:#ff66a3; color:white;">Simpan</button>
          <a href="barang.php" class="btn btn-outline" style="border-color:#ff66a3; color:#cc3366;">Kembali</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
