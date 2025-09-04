<?php
require "function.php";

if(isset($_POST["btnTambah"])) {
    $nama_pembeli = htmlspecialchars($_POST["nama_pembeli"]);
    $alamat = htmlspecialchars($_POST["alamat"]);
    $no_telepon = htmlspecialchars($_POST["no_telepon"]);

    $query = "INSERT INTO pembeli (nama_pembeli,alamat,no_telepon) 
              VALUES ('$nama_pembeli','$alamat','$no_telepon')";
    $hasil = mysqli_query($conn, $query);

    if($hasil) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location.href = 'pembeli.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan'); window.location.href = 'pembeli.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data Pembeli</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <div class="card shadow border-0">    
    <div class="card-header text-white fw-bold" style="background-color: #f8a5c2;">
      Tambah Data Pembeli
    </div>
    <div class="card-body">
      <form action="" method="post">
        <div class="mb-3">
          <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
          <input type="text" name="nama_pembeli" id="nama_pembeli" required placeholder="Masukkan nama..." class="form-control">
        </div>

        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <input type="text" name="alamat" id="alamat" required placeholder="Masukkan alamat..." class="form-control">
        </div>

        <div class="mb-3">
          <label for="no_telepon" class="form-label">No Telepon</label>
          <input type="number" name="no_telepon" id="no_telepon" required placeholder="Masukkan no..." class="form-control">
        </div>

        <a href="pembeli.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" name="btnTambah" class="btn text-white" style="background-color: #f78fb3;">Simpan</button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
