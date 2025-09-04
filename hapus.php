<?php
$conn = mysqli_connect("localhost", "root", "", "db_market");

$id_pembeli = $_GET['id_pembeli'];

$query = "DELETE FROM pembeli WHERE id_pembeli = $id_pembeli";
mysqli_query($conn, $query);

if (mysqli_affected_rows($conn) > 0) {
    echo "<script>alert('Data berhasil dihapus!'); window.location.href = 'pembeli.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location.href = 'pembeli.php';</script>";
}
?>
