<?php
include '../koneksi.php';

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($koneksi, "DELETE FROM poli WHERE id_poli = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    die("Poli tidak bisa dihapus karena masih dipakai data lain (misalnya dokter). <a href='index.php'>Kembali</a>");
}

header("Location: index.php");
exit;