<?php
include '../koneksi.php';

$id = (int) $_GET['id'];

if (isset($_POST['simpan'])) {
    $id_poli     = (int) $_POST['id_poli'];
    $nama_dokter = $_POST['nama_dokter'];
    $no_sip      = $_POST['no_sip'];
    $no_hp       = $_POST['no_hp'];

    $stmt = mysqli_prepare($koneksi, "UPDATE dokter SET id_poli = ?, nama_dokter = ?, no_sip = ?, no_hp = ? WHERE id_dokter = ?");
    mysqli_stmt_bind_param($stmt, "isssi", $id_poli, $nama_dokter, $no_sip, $no_hp, $id);

    try {
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $e) {
        die("Gagal menyimpan: No SIP mungkin sudah dipakai dokter lain. <a href='index.php'>Kembali</a>");
    }

    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM dokter WHERE id_dokter = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die("Data tidak ditemukan");
}

$daftar_poli = mysqli_query($koneksi, "SELECT * FROM poli ORDER BY nama_poli");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Dokter</title>
</head>
<body>
    <h2>Ubah Dokter</h2>
    <form method="post">
        <label>Poli</label><br>
        <select name="id_poli" required>
            <?php while ($p = mysqli_fetch_assoc($daftar_poli)) { ?>
                <option value="<?= $p['id_poli'] ?>" <?= $p['id_poli'] == $data['id_poli'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nama_poli']) ?>
                </option>
            <?php } ?>
        </select><br><br>

        <label>Nama Dokter</label><br>
        <input type="text" name="nama_dokter" maxlength="100" required
               value="<?= htmlspecialchars($data['nama_dokter']) ?>"><br><br>

        <label>No SIP</label><br>
        <input type="text" name="no_sip" maxlength="30" required
               value="<?= htmlspecialchars($data['no_sip']) ?>"><br><br>

        <label>No HP</label><br>
        <input type="text" name="no_hp" maxlength="15"
               value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>"><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>