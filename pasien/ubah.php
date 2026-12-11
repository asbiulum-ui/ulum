<?php
// pasien/ubah.php - form ubah data pasien
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM pasien WHERE id_pasien = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['nama', 'nik', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'no_hp'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}


// Pilihan untuk dropdown
$opsi_jenis_kelamin = ['L' => 'Laki-laki', 'P' => 'Perempuan'];

// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['nama'] === '') {
        $errors[] = 'Nama Lengkap wajib diisi.';
    }
    if (panjang($v['nama']) > 100) {
        $errors[] = 'Nama Lengkap maksimal 100 karakter.';
    }
    if ($v['nik'] === '') {
        $errors[] = 'NIK wajib diisi.';
    }
    if (panjang($v['nik']) > 16) {
        $errors[] = 'NIK maksimal 16 karakter.';
    }
    if ($v['nik'] !== '' && !preg_match('/^[0-9]{16}$/', $v['nik'])) {
        $errors[] = 'NIK harus 16 angka.';
    }
    if ($v['tanggal_lahir'] === '') {
        $errors[] = 'Tanggal Lahir wajib diisi.';
    }
    if ($v['jenis_kelamin'] === '') {
        $errors[] = 'Jenis Kelamin wajib diisi.';
    }
    if (panjang($v['no_hp']) > 15) {
        $errors[] = 'No HP maksimal 15 karakter.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['nama', 'nik', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'no_hp'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE pasien SET nama = ?, nik = ?, tanggal_lahir = ?, jenis_kelamin = ?, alamat = ?, no_hp = ? WHERE id_pasien = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data pasien berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Pasien';
$halaman = 'pasien';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Pasien</h1>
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
            <label for="nama">Nama Lengkap <span class="wajib">*</span></label>
            <input type="text" id="nama" name="nama" value="<?= e($v['nama']) ?>" maxlength="100" required>
        </div>

        <div class="form-grup">
            <label for="nik">NIK <span class="wajib">*</span></label>
            <input type="text" id="nik" name="nik" value="<?= e($v['nik']) ?>" maxlength="16" pattern="[0-9]{16}" title="NIK harus 16 angka" required>
            <small class="hint">16 digit angka, harus unik.</small>
        </div>

        <div class="form-grup">
            <label for="tanggal_lahir">Tanggal Lahir <span class="wajib">*</span></label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= e($v['tanggal_lahir']) ?>" required>
        </div>

        <div class="form-grup">
            <label for="jenis_kelamin">Jenis Kelamin <span class="wajib">*</span></label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_jenis_kelamin as $nilai => $teks) { ?>
                    <option value="<?= e($nilai) ?>" <?= (string) $v['jenis_kelamin'] === (string) $nilai ? 'selected' : '' ?>><?= e($teks) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-grup">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3"><?= e($v['alamat']) ?></textarea>
        </div>

        <div class="form-grup">
            <label for="no_hp">No HP</label>
            <input type="text" id="no_hp" name="no_hp" value="<?= e($v['no_hp']) ?>" maxlength="15">
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
