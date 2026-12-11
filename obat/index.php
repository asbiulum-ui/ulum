<?php
// obat/index.php - daftar obat
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT * FROM obat ORDER BY id_obat");

$judul   = 'Daftar Obat';
$halaman = 'obat';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Obat</h1>
        <p>Daftar obat, harga, dan stok.</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Obat</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Obat</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="6">Belum ada data. Klik "+ Tambah Obat" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nama_obat']) ?></td>
                    <td><?= e($row['satuan']) ?></td>
                    <td class="angka"><?= rupiah($row['harga']) ?></td>
                    <td class="angka"><?= e($row['stok']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_obat']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_obat']) ?>">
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
