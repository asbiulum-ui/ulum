<?php
// poli/tambah.php - form tambah data poli
require_once '../koneksi.php';

$errors = [];

// Nilai awal form
$v = [
    'nama_poli' => '',
];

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

    // Kalau tidak ada error, simpan ke database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['nama_poli'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }

        $stmt = mysqli_prepare($koneksi, "INSERT INTO poli (nama_poli) VALUES (?)");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data poli berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Tambah Poli';
$halaman = 'poli';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Tambah Poli</h1>
        <p>Isi data di bawah ini. Tanda <span class="wajib">*</span> wajib diisi.</p>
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
