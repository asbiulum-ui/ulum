<?php
// poli/ubah.php - form ubah data poli
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM poli WHERE id_poli = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['nama_poli'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}


// Pilihan untuk dropdown


// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['nama_poli'] === '') {
        $errors[] = 'Nama Poli wajib diisi.';
    }
    if (panjang($v['nama_poli']) > 50) {
        $errors[] = 'Nama Poli maksimal 50 karakter.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['nama_poli'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE poli SET nama_poli = ? WHERE id_poli = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data poli berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Poli';
$halaman = 'poli';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Poli</h1>
        <p>Perbarui data di bawah ini. Tanda <span class="wajib">*</span> wajib diisi.</p>
    </div>
</div>

<div class="card">
    <?php if ($errors) { ?>
        <div class="alert alert-gagal">
            <ul>
                <?php foreach ($errors as $err) { ?>
                    <li><?= e($err) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post">
        <div class="form-grup">
            <label for="nama_poli">Nama Poli <span class="wajib">*</span></label>
            <input type="text" id="nama_poli" name="nama_poli" value="<?= e($v['nama_poli']) ?>" maxlength="50" required>
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
