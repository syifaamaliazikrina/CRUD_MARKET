<?php
require "function.php";

if (!isset($_GET['id_pembeli'])) {
    header("Location: pembeli.php");
    exit;
}
$id_pembeli = (int)$_GET['id_pembeli'];

$edit = tampil("SELECT * FROM pembeli WHERE id_pembeli = $id_pembeli")[0] ?? null;
if (!$edit) {
    echo "<script>alert('Data tidak ditemukan');window.location.href='pembeli.php';</script>";
    exit;
}

if (isset($_POST['submit'])) {
    if (editPembeli($_POST) > 0) {
        echo "<script>alert('Data berhasil diubah!');window.location.href='pembeli.php';</script>";
    } else {
        echo "<script>alert('Tidak ada perubahan / gagal mengubah');window.location.href='pembeli.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Pembeli</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card border-0 shadow" style="background-color:#ffe6f2;">
    <div class="card-body">
      <h3 class="text-center mb-4" style="color:#cc3366;">Edit Pembeli</h3>

      <form action="" method="post">
        <input type="hidden" name="id_pembeli" value="<?= htmlspecialchars($edit['id_pembeli']) ?>">

        <div class="mb-3">
          <label class="form-label" style="color:#cc3366;">Nama Pembeli</label>
          <input type="text" name="nama_pembeli" class="form-control border-0" required value="<?= htmlspecialchars($edit['nama_pembeli']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label" style="color:#cc3366;">Alamat</label>
          <input type="textarea" name="alamat" class="form-control border-0" required value="<?= htmlspecialchars($edit['alamat']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label" style="color:#cc3366;">No Telepon</label>
          <input type="number" name="no_telepon" class="form-control border-0" required value="<?= htmlspecialchars($edit['no_telepon']) ?>">
        </div>

        <div class="d-flex justify-content-between">
          <button type="submit" name="submit" class="btn" style="background-color:#ff66a3; color:white;">Simpan</button>
          <a href="pembeli.php" class="btn btn-outline" style="border-color:#ff66a3; color:#cc3366;">Kembali</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
