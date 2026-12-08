<?php
include '../koneksi.php';

$id = (int) $_GET['id'];

if (isset($_POST['simpan'])) {
    $nama_poli = $_POST['nama_poli'];

    $stmt = mysqli_prepare($koneksi, "UPDATE poli SET nama_poli = ? WHERE id_poli = ?");
    mysqli_stmt_bind_param($stmt, "si", $nama_poli, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM poli WHERE id_poli = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die("Data tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Poli</title>
</head>
<body>
    <h2>Ubah Poli</h2>
    <form method="post">
        <label>Nama Poli</label><br>
        <input type="text" name="nama_poli" maxlength="50" required
               value="<?= htmlspecialchars($data['nama_poli']) ?>"><br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>