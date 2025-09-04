<?php

$conn = mysqli_connect("localhost","root","","db_market");

function tampil($query){
    global $conn;

    $result = mysqli_query($conn, $query);

    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    return $rows;
}

function tambahBarang($data){
    global $conn;

    $nama_barang = $_GET['nama_barang'];
    $harga = $_GET['harga'];
    $stok = $_GET['stok'];
    $query = "INSERT INTO barang VALUES ('','$nama_barang','$harga','$stok')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function tambahPembeli($data){
    global $conn;

    $nama_pembeli = $_GET['nama_pembeli'];
    $query = "INSERT INTO pembeli VALUES ('','$nama_pembeli')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function editBarang($data) {
    global $conn;

    $id = $data["id_barang"];
    $nama = htmlspecialchars($data["nama_barang"]);
    $harga = $data["harga"];
    $stok = $data["stok"];

    $query = "UPDATE barang 
              SET nama_barang = '$nama',
                  harga = $harga,
                  stok = $stok
              WHERE id_barang = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


function editPembeli($data) {
    global $conn;

    $id = $data['id_pembeli'];
    $nama = $data['nama_pembeli'];
    $alamat = $data['alamat'];
    $no = $data['no_telepon'];

    $query = "UPDATE pembeli 
              SET nama_pembeli='$nama', alamat='$alamat', no_telepon='$no' 
              WHERE id_pembeli=$id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


?>