<?php
// jadwal_dokter/index.php - daftar jadwal dokter
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT j.*, d.nama_dokter, p.nama_poli FROM jadwal_dokter j JOIN dokter d ON j.id_dokter = d.id_dokter JOIN poli p ON d.id_poli = p.id_poli ORDER BY d.nama_dokter, FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), j.jam_mulai");

$judul   = 'Daftar Jadwal Dokter';
$halaman = 'jadwal_dokter';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Jadwal Dokter</h1>
        <p>Hari dan jam praktik tiap dokter (relasi Dokter 1 : N Jadwal).</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Jadwal Dokter</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Dokter</th>
                    <th>Poli</th>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="7">Belum ada data. Klik "+ Tambah Jadwal Dokter" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nama_dokter']) ?></td>
                    <td><?= e($row['nama_poli']) ?></td>
                    <td><?= e($row['hari']) ?></td>
                    <td><?= e(substr((string) $row['jam_mulai'], 0, 5)) ?></td>
                    <td><?= e(substr((string) $row['jam_selesai'], 0, 5)) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_jadwal']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_jadwal']) ?>">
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
