<?php
include '../koneksi.php';
$hasil = mysqli_query($koneksi, "SELECT * FROM poli");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Poli</title>
</head>
<body>
    <h2>Daftar Poli</h2>
    <a href="tambah.php">+ Tambah Poli</a>
    <br><br>
    <table border="1" cellpadding="6">
        <tr>
            <th>No</th>
            <th>ID</th>
                        <th>Nama Poli</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['id_poli'] ?></td>
            <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                        <td>
                <a href="ubah.php?id=<?= $row['id_poli'] ?>">Ubah</a> |
                <a href="hapus.php?id=<?= $row['id_poli'] ?>" onclick="return confirm('Yakin hapus poli ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>