<?php
// pendaftaran/ubah.php - form ubah data pendaftaran
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM pendaftaran WHERE id_pendaftaran = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['id_pasien', 'id_jadwal', 'tanggal_pendaftaran', 'no_antrian', 'status_pendaftaran'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}


// Pilihan untuk dropdown
$opsi_id_pasien = query_all($koneksi, "SELECT id_pasien AS id, CONCAT(nama, ' (', nik, ')') AS label FROM pasien ORDER BY nama");
$opsi_id_jadwal = query_all($koneksi, "SELECT j.id_jadwal AS id, CONCAT(d.nama_dokter, ' - ', p.nama_poli, ' (', j.hari, ' ', TIME_FORMAT(j.jam_mulai, '%H:%i'), '-', TIME_FORMAT(j.jam_selesai, '%H:%i'), ')') AS label FROM jadwal_dokter j JOIN dokter d ON j.id_dokter = d.id_dokter JOIN poli p ON d.id_poli = p.id_poli ORDER BY d.nama_dokter, j.hari");
$opsi_status_pendaftaran = ['menunggu' => 'menunggu', 'dipanggil' => 'dipanggil', 'selesai' => 'selesai', 'batal' => 'batal'];

// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['id_pasien'] === '') {
        $errors[] = 'Pasien wajib diisi.';
    }
    if ($v['id_jadwal'] === '') {
        $errors[] = 'Jadwal Dokter wajib diisi.';
    }
    if ($v['tanggal_pendaftaran'] === '') {
        $errors[] = 'Tanggal Pendaftaran wajib diisi.';
    }
    if ($v['status_pendaftaran'] === '') {
        $errors[] = 'Status wajib diisi.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // Nomor antrian otomatis: urutan berikutnya untuk jadwal dan tanggal yang sama
        if ($v['no_antrian'] === '') {
            $hitung = ambil_satu(
                $koneksi,
                "SELECT COALESCE(MAX(no_antrian), 0) + 1 AS berikutnya FROM pendaftaran WHERE id_jadwal = ? AND tanggal_pendaftaran = ?",
                'is',
                (int) $v['id_jadwal'],
                $v['tanggal_pendaftaran']
            );
            $v['no_antrian'] = $hitung['berikutnya'];
        }
        $kolom  = ['id_pasien', 'id_jadwal', 'tanggal_pendaftaran', 'no_antrian', 'status_pendaftaran'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE pendaftaran SET id_pasien = ?, id_jadwal = ?, tanggal_pendaftaran = ?, no_antrian = ?, status_pendaftaran = ? WHERE id_pendaftaran = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data pendaftaran berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Pendaftaran';
$halaman = 'pendaftaran';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Pendaftaran</h1>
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
            <label for="id_pasien">Pasien <span class="wajib">*</span></label>
            <select id="id_pasien" name="id_pasien" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_pasien as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_pasien'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_pasien) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
        </div>

        <div class="form-grup">
            <label for="id_jadwal">Jadwal Dokter <span class="wajib">*</span></label>
            <select id="id_jadwal" name="id_jadwal" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_jadwal as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_jadwal'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_jadwal) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
        </div>

        <div class="form-grup">
            <label for="tanggal_pendaftaran">Tanggal Pendaftaran <span class="wajib">*</span></label>
            <input type="date" id="tanggal_pendaftaran" name="tanggal_pendaftaran" value="<?= e($v['tanggal_pendaftaran']) ?>" required>
        </div>

        <div class="form-grup">
            <label for="no_antrian">No Antrian</label>
            <input type="number" id="no_antrian" name="no_antrian" value="<?= e($v['no_antrian']) ?>" step="1" min="1">
            <small class="hint">Kosongkan agar nomor antrian dibuat otomatis (urutan berikutnya untuk jadwal dan tanggal yang sama).</small>
        </div>

        <div class="form-grup">
            <label for="status_pendaftaran">Status <span class="wajib">*</span></label>
            <select id="status_pendaftaran" name="status_pendaftaran" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_status_pendaftaran as $nilai => $teks) { ?>
                    <option value="<?= e($nilai) ?>" <?= (string) $v['status_pendaftaran'] === (string) $nilai ? 'selected' : '' ?>><?= e($teks) ?></option>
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
