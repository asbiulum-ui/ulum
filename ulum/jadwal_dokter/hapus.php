<?php
// jadwal_dokter/hapus.php - menghapus data jadwal dokter (hanya menerima kiriman POST)
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($koneksi, "DELETE FROM jadwal_dokter WHERE id_jadwal = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);

    try {
        mysqli_stmt_execute($stmt);
        flash('sukses', 'Data jadwal dokter berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        // Biasanya karena data masih dipakai tabel lain (FOREIGN KEY)
        flash('gagal', pesan_error($e));
    }
}

header('Location: index.php');
exit;
