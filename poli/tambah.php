<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_poli = $_POST['nama_poli'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO poli (nama_poli) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $nama_poli);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Poli</title>
</head>
<body>
    <h2>Tambah Poli</h2>
    <form method="post">
        <label>Nama Poli</label><br>
        <input type="text" name="nama_poli" maxlength="50" required><br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>