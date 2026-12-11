<?php
// dokter/ubah.php - form ubah data dokter
require_once '../koneksi.php';

// id data yang diubah, diambil dari alamat (ubah.php?id=3)
$id  = (int) ($_GET['id'] ?? 0);
$row = ambil_satu($koneksi, "SELECT * FROM dokter WHERE id_dokter = ?", 'i', $id);

if (!$row) {
    flash('gagal', 'Data tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$errors = [];

// Isi form dengan data yang ada sekarang
$v = [];
foreach (['id_poli', 'nama_dokter', 'no_sip', 'no_hp'] as $k) {
    $v[$k] = (string) ($row[$k] ?? '');
}


// Pilihan untuk dropdown
$opsi_id_poli = query_all($koneksi, "SELECT id_poli AS id, nama_poli AS label FROM poli ORDER BY nama_poli");

// Kalau form dikirim (tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua isian dari form
    foreach ($v as $k => $nilai) {
        $v[$k] = trim($_POST[$k] ?? '');
    }

    // Cek kolom yang wajib diisi
    if ($v['id_poli'] === '') {
        $errors[] = 'Poli wajib diisi.';
    }
    if ($v['nama_dokter'] === '') {
        $errors[] = 'Nama Dokter wajib diisi.';
    }
    if (panjang($v['nama_dokter']) > 100) {
        $errors[] = 'Nama Dokter maksimal 100 karakter.';
    }
    if ($v['no_sip'] === '') {
        $errors[] = 'No SIP wajib diisi.';
    }
    if (panjang($v['no_sip']) > 30) {
        $errors[] = 'No SIP maksimal 30 karakter.';
    }
    if (panjang($v['no_hp']) > 15) {
        $errors[] = 'No HP maksimal 15 karakter.';
    }

    // Kalau tidak ada error, update database
    if (!$errors) {
        // (tidak ada pengolahan tambahan)
        $kolom  = ['id_poli', 'nama_dokter', 'no_sip', 'no_hp'];
        $params = [];
        foreach ($kolom as $k) {
            $params[] = ($v[$k] === '') ? null : $v[$k];
        }
        $params[] = $id;

        $stmt = mysqli_prepare($koneksi, "UPDATE dokter SET id_poli = ?, nama_dokter = ?, no_sip = ?, no_hp = ? WHERE id_dokter = ?");
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

        try {
            mysqli_stmt_execute($stmt);
            flash('sukses', 'Data dokter berhasil diubah.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = pesan_error($e);
        }
    }
}

$judul   = 'Ubah Dokter';
$halaman = 'dokter';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Ubah Dokter</h1>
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
            <label for="id_poli">Poli <span class="wajib">*</span></label>
            <select id="id_poli" name="id_poli" required>
                <option value="">-- Pilih --</option>
                <?php foreach ($opsi_id_poli as $o) { ?>
                    <option value="<?= e($o['id']) ?>" <?= (string) $v['id_poli'] === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
                <?php } ?>
            </select>
            <?php if (!$opsi_id_poli) { ?><small class="hint">Belum ada pilihan yang tersedia. Isi data terkait lebih dulu.</small><?php } ?>
        </div>

        <div class="form-grup">
            <label for="nama_dokter">Nama Dokter <span class="wajib">*</span></label>
            <input type="text" id="nama_dokter" name="nama_dokter" value="<?= e($v['nama_dokter']) ?>" maxlength="100" required>
        </div>

        <div class="form-grup">
            <label for="no_sip">No SIP <span class="wajib">*</span></label>
            <input type="text" id="no_sip" name="no_sip" value="<?= e($v['no_sip']) ?>" maxlength="30" required>
            <small class="hint">Nomor Surat Izin Praktik, harus unik.</small>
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
