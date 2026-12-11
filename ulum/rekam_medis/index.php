<?php
// rekam_medis/index.php - daftar rekam medis
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT rm.*, ps.nama AS nama_pasien, p.tanggal_pendaftaran FROM rekam_medis rm JOIN pendaftaran p ON rm.id_pendaftaran = p.id_pendaftaran JOIN pasien ps ON p.id_pasien = ps.id_pasien ORDER BY rm.id_rekam_medis DESC");

$judul   = 'Daftar Rekam Medis';
$halaman = 'rekam_medis';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Rekam Medis</h1>
        <p>Hasil pemeriksaan tiap kunjungan (relasi Pendaftaran 1 : 1 Rekam Medis).</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Rekam Medis</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tgl Kunjungan</th>
                    <th>Pasien</th>
                    <th>Keluhan</th>
                    <th>Diagnosa</th>
                    <th>Tindakan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="7">Belum ada data. Klik "+ Tambah Rekam Medis" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= tanggal($row['tanggal_pendaftaran']) ?></td>
                    <td><?= e($row['nama_pasien']) ?></td>
                    <td class="potong" title="<?= e($row['keluhan']) ?>"><?= e($row['keluhan']) ?></td>
                    <td class="potong" title="<?= e($row['diagnosa']) ?>"><?= e($row['diagnosa']) ?></td>
                    <td class="potong" title="<?= e($row['tindakan']) ?>"><?= e($row['tindakan']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_rekam_medis']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_rekam_medis']) ?>">
                            <button type="submit" class="btn btn-kecil btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../layout/footer.php'; ?>
