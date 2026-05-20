<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM penyewaan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Penyewaan Kamera</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Daftar Penyewaan Kamera</h1>

    <form action="tambah.php" method="POST">
        <input type="text" name="nama_penyewa" placeholder="Nama Penyewa" required>

        <input type="text" name="alat" placeholder="Alat Kamera" required>

        <input type="date" name="tanggal_pinjam" required>

        <button type="submit">Tambah Data</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Penyewa</th>
            <th>Alat</th>
            <th>Tanggal Pinjam</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_penyewa']; ?></td>
            <td><?= $row['alat']; ?></td>
            <td><?= $row['tanggal_pinjam']; ?></td>

            <td>
                <a class="edit" href="edit.php?id=<?= $row['id']; ?>">Edit</a>

                <a class="hapus"
                onclick="return konfirmasiHapus()"
                href="hapus.php?id=<?= $row['id']; ?>">
                Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>
</div>

<script src="script.js"></script>
</body>
</html>