<?php
// resep/index.php - daftar resep
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT r.*, o.nama_obat, o.satuan, ps.nama AS nama_pasien, (r.jumlah * r.harga_satuan) AS subtotal FROM resep r JOIN obat o ON r.id_obat = o.id_obat JOIN rekam_medis rm ON r.id_rekam_medis = rm.id_rekam_medis JOIN pendaftaran p ON rm.id_pendaftaran = p.id_pendaftaran JOIN pasien ps ON p.id_pasien = ps.id_pasien ORDER BY r.id_rekam_medis DESC, r.id_resep");

$judul   = 'Daftar Resep';
$halaman = 'resep';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Resep</h1>
        <p>Obat yang diresepkan pada rekam medis (tabel penghubung Rekam Medis dan Obat).</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Resep</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pasien</th>
                    <th>Obat</th>
                    <th>Jumlah</th>
                    <th>Aturan Pakai</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="8">Belum ada data. Klik "+ Tambah Resep" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nama_pasien']) ?></td>
                    <td><?= e($row['nama_obat']) ?></td>
                    <td class="angka"><?= e($row['jumlah']) ?></td>
                    <td class="potong" title="<?= e($row['aturan_pakai']) ?>"><?= e($row['aturan_pakai']) ?></td>
                    <td class="angka"><?= rupiah($row['harga_satuan']) ?></td>
                    <td class="angka"><?= rupiah($row['subtotal']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_resep']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_resep']) ?>">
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
