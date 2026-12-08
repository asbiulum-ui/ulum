<?php
include '../koneksi.php';

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($koneksi, "DELETE FROM dokter WHERE id_dokter = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    die("Dokter tidak bisa dihapus karena masih punya jadwal praktik. <a href='index.php'>Kembali</a>");
}

header("Location: index.php");
exit;