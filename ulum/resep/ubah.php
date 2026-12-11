<?php
// resep/ubah.php - form ubah data resep
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM resep WHERE id_resep = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['id_rekam_medis', 'id_obat', 'jumlah', 'aturan_pakai', 'harga_satuan'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}


// Pilihan untuk dropdown
$opsi_id_rekam_medis = query_all($koneksi, "SELECT rm.id_rekam_medis AS id, CONCAT('RM#', rm.id_rekam_medis, ' - ', ps.nama, ' - ', DATE_FORMAT(p.tanggal_pendaftaran, '%d-%m-%Y')) AS label FROM rekam_medis rm JOIN pendaftaran p ON rm.id_pendaftaran = p.id_pendaftaran JOIN pasien ps ON p.id_pasien = ps.id_pasien ORDER BY rm.id_rekam_medis DESC");
$opsi_id_obat = query_all($koneksi, "SELECT id_obat AS id, CONCAT(nama_obat, ' - Rp ', FORMAT(harga, 0), ' (stok ', stok, ')') AS label FROM obat ORDER BY nama_obat");

// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['id_rekam_medis'] === '') {
        $errors[] = 'Rekam Medis wajib diisi.';
    }
    if ($v['id_obat'] === '') {
        $errors[] = 'Obat wajib diisi.';
    }
    if ($v['jumlah'] === '') {
        $errors[] = 'Jumlah wajib diisi.';
    }
    if (panjang($v['aturan_pakai']) > 100) {
        $errors[] = 'Aturan Pakai maksimal 100 karakter.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // Harga satuan otomatis diambil dari data obat kalau dikosongkan
        if ($v['harga_satuan'] === '') {
            $obat = ambil_satu($koneksi, "SELECT harga FROM obat WHERE id_obat = ?", 'i', (int) $v['id_obat']);
            $v['harga_satuan'] = $obat ? $obat['harga'] : '0';
        }
        $kolom  = ['id_rekam_medis', 'id_obat', 'jumlah', 'aturan_pakai', 'harga_satuan'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE resep SET id_rekam_medis = ?, id_obat = ?, jumlah = ?, aturan_pakai = ?, harga_satuan = ? WHERE id_resep = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data resep berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Resep';
$halaman = 'resep';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Resep</h1>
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
            <label for="id_rekam_medis">Rekam Medis <span class="wajib">*</span></label>
            <select id="id_rekam_medis" name="id_rekam_medis" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_rekam_medis as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_rekam_medis'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_rekam_medis) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
        </div>

        <div class="form-grup">
            <label for="id_obat">Obat <span class="wajib">*</span></label>
            <select id="id_obat" name="id_obat" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_obat as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_obat'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_obat) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
        </div>

        <div class="form-grup">
            <label for="jumlah">Jumlah <span class="wajib">*</span></label>
            <input type="number" id="jumlah" name="jumlah" value="<?= e($v['jumlah']) ?>" step="1" min="1" required>
        </div>

        <div class="form-grup">
            <label for="aturan_pakai">Aturan Pakai</label>
            <input type="text" id="aturan_pakai" name="aturan_pakai" value="<?= e($v['aturan_pakai']) ?>" maxlength="100">
            <small class="hint">Contoh: 3 x sehari 1 tablet sesudah makan.</small>
        </div>

        <div class="form-grup">
            <label for="harga_satuan">Harga Satuan (Rp)</label>
            <input type="number" id="harga_satuan" name="harga_satuan" value="<?= e($v['harga_satuan']) ?>" step="0.01" min="0">
            <small class="hint">Kosongkan agar otomatis memakai harga obat saat ini. Harga disimpan agar riwayat tidak berubah jika harga obat naik.</small>
        </div>

        <div class="form-aksi">
            <button type="submit" class="btn btn-hijau">Simpan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer.php'; ?>
