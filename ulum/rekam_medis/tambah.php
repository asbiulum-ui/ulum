<?php
// rekam_medis/tambah.php - form tambah data rekam medis
require_once '../koneksi.php';

$errors = [];

// Nilai awal form
$v = [
    'id_pendaftaran' => '',
    'keluhan' => '',
    'diagnosa' => '',
    'tindakan' => '',
    'catatan' => '',
];

// Pilihan untuk dropdown
$opsi_id_pendaftaran = query_all($koneksi, "SELECT p.id_pendaftaran AS id, CONCAT('#', p.id_pendaftaran, ' - ', ps.nama, ' - ', DATE_FORMAT(p.tanggal_pendaftaran, '%d-%m-%Y')) AS label FROM pendaftaran p JOIN pasien ps ON p.id_pasien = ps.id_pasien WHERE p.id_pendaftaran NOT IN (SELECT id_pendaftaran FROM rekam_medis) ORDER BY p.id_pendaftaran DESC");

// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['id_pendaftaran'] === '') {
        $errors[] = 'Pendaftaran (Kunjungan) wajib diisi.';
    }

    // Kalau tidak ada error, simpan ke database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['id_pendaftaran', 'keluhan', 'diagnosa', 'tindakan', 'catatan'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }

        $stmt = mysqli_prepare($koneksi, "INSERT INTO rekam_medis (id_pendaftaran, keluhan, diagnosa, tindakan, catatan) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data rekam medis berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Tambah Rekam Medis';
$halaman = 'rekam_medis';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Tambah Rekam Medis</h1>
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
            <label for="id_pendaftaran">Pendaftaran (Kunjungan) <span class="wajib">*</span></label>
            <select id="id_pendaftaran" name="id_pendaftaran" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_pendaftaran as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_pendaftaran'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_pendaftaran) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
            <small class="hint">Hanya kunjungan yang belum punya rekam medis yang muncul (satu kunjungan = satu rekam medis).</small>
        </div>

        <div class="form-grup">
            <label for="keluhan">Keluhan</label>
            <textarea id="keluhan" name="keluhan" rows="3"><?= e($v['keluhan']) ?></textarea>
        </div>

        <div class="form-grup">
            <label for="diagnosa">Diagnosa</label>
            <textarea id="diagnosa" name="diagnosa" rows="3"><?= e($v['diagnosa']) ?></textarea>
        </div>

        <div class="form-grup">
            <label for="tindakan">Tindakan</label>
            <textarea id="tindakan" name="tindakan" rows="3"><?= e($v['tindakan']) ?></textarea>
        </div>

        <div class="form-grup">
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3"><?= e($v['catatan']) ?></textarea>
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
