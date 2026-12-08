<?php
include '../koneksi.php';

$hasil = mysqli_query($koneksi, "
    SELECT dokter.id_dokter, dokter.nama_dokter, dokter.no_sip, dokter.no_hp, poli.nama_poli
    FROM dokter
    JOIN poli ON dokter.id_poli = poli.id_poli
    ORDER BY dokter.id_dokter
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Dokter</title>
</head>
<body>
    <?php include '../menu.php'; ?>
    <h2>Daftar Dokter</h2>
    <a href="tambah.php">+ Tambah Dokter</a>
    <br><br>
    <table border="1" cellpadding="6">
            <tr>
            <th>No</th>
            <th>Nama Dokter</th>
            <th>No SIP</th>
            <th>No HP</th>
            <th>Poli</th>
            <th>Aksi</th>
        </tr>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
            <td><?= htmlspecialchars($row['no_sip']) ?></td>
            <td><?= htmlspecialchars($row['no_hp']) ?></td>
            <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                        <td>
                <a href="ubah.php?id=<?= $row['id_dokter'] ?>">Ubah</a> |
                <a href="hapus.php?id=<?= $row['id_dokter'] ?>" onclick="return confirm('Yakin hapus dokter ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>