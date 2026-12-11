<?php
// obat/ubah.php - form ubah data obat
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM obat WHERE id_obat = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['nama_obat', 'satuan', 'harga', 'stok'] as $k) {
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
    if ($v['nama_obat'] === '') {
        $errors[] = 'Nama Obat wajib diisi.';
    }
    if (panjang($v['nama_obat']) > 100) {
        $errors[] = 'Nama Obat maksimal 100 karakter.';
    }
    if ($v['satuan'] === '') {
        $errors[] = 'Satuan wajib diisi.';
    }
    if (panjang($v['satuan']) > 20) {
        $errors[] = 'Satuan maksimal 20 karakter.';
    }
    if ($v['harga'] === '') {
        $errors[] = 'Harga (Rp) wajib diisi.';
    }
    if ($v['stok'] === '') {
        $errors[] = 'Stok wajib diisi.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['nama_obat', 'satuan', 'harga', 'stok'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE obat SET nama_obat = ?, satuan = ?, harga = ?, stok = ? WHERE id_obat = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data obat berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Obat';
$halaman = 'obat';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Obat</h1>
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
            <label for="nama_obat">Nama Obat <span class="wajib">*</span></label>
            <input type="text" id="nama_obat" name="nama_obat" value="<?= e($v['nama_obat']) ?>" maxlength="100" required>
        </div>

        <div class="form-grup">
            <label for="satuan">Satuan <span class="wajib">*</span></label>
            <input type="text" id="satuan" name="satuan" value="<?= e($v['satuan']) ?>" maxlength="20" required>
            <small class="hint">Contoh: tablet, kapsul, botol.</small>
        </div>

        <div class="form-grup">
            <label for="harga">Harga (Rp) <span class="wajib">*</span></label>
            <input type="number" id="harga" name="harga" value="<?= e($v['harga']) ?>" step="0.01" min="0" required>
        </div>

        <div class="form-grup">
            <label for="stok">Stok <span class="wajib">*</span></label>
            <input type="number" id="stok" name="stok" value="<?= e($v['stok']) ?>" step="1" min="0" required>
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
