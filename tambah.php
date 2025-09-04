<?php
require "function.php";

if(isset($_POST["btnTambah"])) {
    $nama_barang = htmlspecialchars($_POST["nama_barang"]);
    $harga = htmlspecialchars($_POST["harga"]);
    $stok = htmlspecialchars($_POST["stok"]);

    $query = "INSERT INTO barang (nama_barang,harga,stok) 
              VALUES ('$nama_barang','$harga','$stok')";
    $hasil = mysqli_query($conn, $query);

    if($hasil) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location.href = 'barang.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan'); window.location.href = 'barang.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <div class="card shadow border-0">    
    <div class="card-header text-white fw-bold" style="background-color: #f8a5c2;">
      Tambah Data Barang
    </div>
    <div class="card-body">
      <form action="" method="post">
        <div class="mb-3">
          <label for="nama_barang" class="form-label">Nama Barang</label>
          <input type="text" name="nama_barang" id="nama_pembeli" required placeholder="Masukkan nama..." class="form-control">
        </div>

        <div class="mb-3">
          <label for="hargaa" class="form-label">Harga</label>
          <input type="number" name="harga" id="harga" required placeholder="Masukkan alamat..." class="form-control">
        </div>

        <div class="mb-3">
          <label for="stok" class="form-label">Stok</label>
          <input type="number" name="stok" id="stok" required placeholder="Masukkan no..." class="form-control">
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
