<?php
include 'koneksi.php';

$nama = $_POST['nama_penyewa'];
$alat = $_POST['alat'];
$tanggal = $_POST['tanggal_pinjam'];

mysqli_query($conn, "INSERT INTO penyewaan 
(nama_penyewa, alat, tanggal_pinjam)

VALUES
('$nama','$alat','$tanggal')");

header("Location:index.php");
?>