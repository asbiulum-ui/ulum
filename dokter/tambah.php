<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $id_poli     = (int) $_POST['id_poli'];
    $nama_dokter = $_POST['nama_dokter'];
    $no_sip      = $_POST['no_sip'];
    $no_hp       = $_POST['no_hp'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO dokter (id_poli, nama_dokter, no_sip, no_hp) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $id_poli, $nama_dokter, $no_sip, $no_hp);

    try {
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $e) {
        die("Gagal menyimpan: No SIP mungkin sudah dipakai dokter lain. <a href='tambah.php'>Kembali</a>");
    }

    header("Location: index.php");
    exit;
}

$daftar_poli = mysqli_query($koneksi, "SELECT * FROM poli ORDER BY nama_poli");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Dokter</title>
</head>
<body>
    <h2>Tambah Dokter</h2>
    <form method="post">
        <label>Poli</label><br>
        <select name="id_poli" required>
            <option value="">-- Pilih Poli --</option>
            <?php while ($p = mysqli_fetch_assoc($daftar_poli)) { ?>
                <option value="<?= $p['id_poli'] ?>"><?= htmlspecialchars($p['nama_poli']) ?></option>
            <?php } ?>
        </select><br><br>

        <label>Nama Dokter</label><br>
        <input type="text" name="nama_dokter" maxlength="100" required><br><br>

        <label>No SIP</label><br>
        <input type="text" name="no_sip" maxlength="30" required><br><br>

        <label>No HP</label><br>
        <input type="text" name="no_hp" maxlength="15"><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>