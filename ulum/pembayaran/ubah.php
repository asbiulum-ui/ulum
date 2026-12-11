<?php
// pembayaran/ubah.php - form ubah data pembayaran
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM pembayaran WHERE id_pembayaran = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['id_pendaftaran', 'tanggal_bayar', 'metode_pembayaran', 'status_pembayaran'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}


// Pilihan untuk dropdown
$opsi_id_pendaftaran = query_all($koneksi, "SELECT p.id_pendaftaran AS id, CONCAT('#', p.id_pendaftaran, ' - ', ps.nama, ' - ', DATE_FORMAT(p.tanggal_pendaftaran, '%d-%m-%Y')) AS label FROM pendaftaran p JOIN pasien ps ON p.id_pasien = ps.id_pasien ORDER BY p.id_pendaftaran DESC");
$opsi_metode_pembayaran = ['Tunai' => 'Tunai', 'Transfer' => 'Transfer', 'QRIS' => 'QRIS', 'Debit' => 'Debit'];
$opsi_status_pembayaran = ['belum bayar' => 'belum bayar', 'lunas' => 'lunas'];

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
    if ($v['status_pembayaran'] === '') {
        $errors[] = 'Status wajib diisi.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['id_pendaftaran', 'tanggal_bayar', 'metode_pembayaran', 'status_pembayaran'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE pembayaran SET id_pendaftaran = ?, tanggal_bayar = ?, metode_pembayaran = ?, status_pembayaran = ? WHERE id_pembayaran = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data pembayaran berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Pembayaran';
$halaman = 'pembayaran';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Pembayaran</h1>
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
            <label for="id_pendaftaran">Pendaftaran (Kunjungan) <span class="wajib">*</span></label>
            <select id="id_pendaftaran" name="id_pendaftaran" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_pendaftaran as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_pendaftaran'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_pendaftaran) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
            <small class="hint">Hanya kunjungan yang belum punya pembayaran yang muncul.</small>
        </div>

        <div class="form-grup">
            <label for="tanggal_bayar">Tanggal Bayar</label>
            <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="<?= e($v['tanggal_bayar']) ?>">
        </div>

        <div class="form-grup">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <select id="metode_pembayaran" name="metode_pembayaran">
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_metode_pembayaran as $nilai => $teks) { ?>
                    <option value="<?= e($nilai) ?>" <?= (string) $v['metode_pembayaran'] === (string) $nilai ? 'selected' : '' ?>><?= e($teks) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-grup">
            <label for="status_pembayaran">Status <span class="wajib">*</span></label>
            <select id="status_pembayaran" name="status_pembayaran" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_status_pembayaran as $nilai => $teks) { ?>
                    <option value="<?= e($nilai) ?>" <?= (string) $v['status_pembayaran'] === (string) $nilai ? 'selected' : '' ?>><?= e($teks) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
