<?php
// jadwal_dokter/ubah.php - form ubah data jadwal dokter
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM jadwal_dokter WHERE id_jadwal = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['id_dokter', 'hari', 'jam_mulai', 'jam_selesai'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}
$v['jam_mulai'] = substr($v['jam_mulai'], 0, 5);
$v['jam_selesai'] = substr($v['jam_selesai'], 0, 5);

// Pilihan untuk dropdown
$opsi_id_dokter = query_all($koneksi, "SELECT d.id_dokter AS id, CONCAT(d.nama_dokter, ' - ', p.nama_poli) AS label FROM dokter d JOIN poli p ON d.id_poli = p.id_poli ORDER BY d.nama_dokter");
$opsi_hari = ['Senin' => 'Senin', 'Selasa' => 'Selasa', 'Rabu' => 'Rabu', 'Kamis' => 'Kamis', 'Jumat' => 'Jumat', 'Sabtu' => 'Sabtu', 'Minggu' => 'Minggu'];

// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['id_dokter'] === '') {
        $errors[] = 'Dokter wajib diisi.';
    }
    if ($v['hari'] === '') {
        $errors[] = 'Hari wajib diisi.';
    }
    if ($v['jam_mulai'] === '') {
        $errors[] = 'Jam Mulai wajib diisi.';
    }
    if ($v['jam_selesai'] === '') {
        $errors[] = 'Jam Selesai wajib diisi.';
    }
    if ($v['jam_mulai'] !== '' && $v['jam_selesai'] !== '' && $v['jam_selesai'] <= $v['jam_mulai']) {
        $errors[] = 'Jam selesai harus lebih besar dari jam mulai.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['id_dokter', 'hari', 'jam_mulai', 'jam_selesai'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE jadwal_dokter SET id_dokter = ?, hari = ?, jam_mulai = ?, jam_selesai = ? WHERE id_jadwal = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data jadwal dokter berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Jadwal Dokter';
$halaman = 'jadwal_dokter';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Jadwal Dokter</h1>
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
            <label for="id_dokter">Dokter <span class="wajib">*</span></label>
            <select id="id_dokter" name="id_dokter" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_dokter as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_dokter'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_dokter) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
        </div>

        <div class="form-grup">
            <label for="hari">Hari <span class="wajib">*</span></label>
            <select id="hari" name="hari" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_hari as $nilai => $teks) { ?>
                    <option value="<?= e($nilai) ?>" <?= (string) $v['hari'] === (string) $nilai ? 'selected' : '' ?>><?= e($teks) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-grup">
            <label for="jam_mulai">Jam Mulai <span class="wajib">*</span></label>
            <input type="time" id="jam_mulai" name="jam_mulai" value="<?= e($v['jam_mulai']) ?>" required>
        </div>

        <div class="form-grup">
            <label for="jam_selesai">Jam Selesai <span class="wajib">*</span></label>
            <input type="time" id="jam_selesai" name="jam_selesai" value="<?= e($v['jam_selesai']) ?>" required>
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
