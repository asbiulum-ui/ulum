<?php
// pendaftaran/index.php - daftar pendaftaran
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT p.*, ps.nama AS nama_pasien, d.nama_dokter, po.nama_poli FROM pendaftaran p JOIN pasien ps ON p.id_pasien = ps.id_pasien JOIN jadwal_dokter j ON p.id_jadwal = j.id_jadwal JOIN dokter d ON j.id_dokter = d.id_dokter JOIN poli po ON d.id_poli = po.id_poli ORDER BY p.tanggal_pendaftaran DESC, p.no_antrian");

$judul   = 'Daftar Pendaftaran';
$halaman = 'pendaftaran';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Pendaftaran</h1>
        <p>Pasien mendaftar ke jadwal dokter dan mendapat nomor antrian.</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Pendaftaran</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>No Antrian</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Poli</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="8">Belum ada data. Klik "+ Tambah Pendaftaran" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= tanggal($row['tanggal_pendaftaran']) ?></td>
                    <td class="angka"><?= e($row['no_antrian']) ?></td>
                    <td><?= e($row['nama_pasien']) ?></td>
                    <td><?= e($row['nama_dokter']) ?></td>
                    <td><?= e($row['nama_poli']) ?></td>
                    <td><?= badge($row['status_pendaftaran']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_pendaftaran']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_pendaftaran']) ?>">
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
