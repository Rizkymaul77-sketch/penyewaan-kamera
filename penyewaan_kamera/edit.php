<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM penyewaan WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){

    $nama = $_POST['nama_penyewa'];
    $alat = $_POST['alat'];
    $tanggal = $_POST['tanggal_pinjam'];

    mysqli_query($conn,
    "UPDATE penyewaan SET

    nama_penyewa='$nama',
    alat='$alat',
    tanggal_pinjam='$tanggal'

    WHERE id='$id'
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Edit Data Penyewaan</h1>

    <form method="POST">

        <input type="text"
        name="nama_penyewa"
        value="<?= $row['nama_penyewa']; ?>">

        <input type="text"
        name="alat"
        value="<?= $row['alat']; ?>">

        <input type="date"
        name="tanggal_pinjam"
        value="<?= $row['tanggal_pinjam']; ?>">

        <button type="submit" name="submit">
            Update Data
        </button>

    </form>
</div>

</body>
</html>