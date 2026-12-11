<?php
// pembayaran/hapus.php - menghapus data pembayaran (hanya menerima kiriman POST)
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($koneksi, "DELETE FROM pembayaran WHERE id_pembayaran = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);

    try {
        mysqli_stmt_execute($stmt);
        flash('sukses', 'Data pembayaran berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        // Biasanya karena data masih dipakai tabel lain (FOREIGN KEY)
        flash('gagal', pesan_error($e));
    }
}

header('Location: index.php');
exit;
