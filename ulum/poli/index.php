<?php
// poli/index.php - daftar poli
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT * FROM poli ORDER BY id_poli");

$judul   = 'Daftar Poli';
$halaman = 'poli';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Poli</h1>
        <p>Unit layanan klinik, misalnya Poli Umum, Poli Gigi, dan Poli Anak.</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Poli</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama Poli</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="4">Belum ada data. Klik "+ Tambah Poli" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="angka"><?= e($row['id_poli']) ?></td>
                    <td><?= e($row['nama_poli']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_poli']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_poli']) ?>">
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
