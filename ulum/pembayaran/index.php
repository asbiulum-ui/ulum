<?php
// pembayaran/index.php - daftar pembayaran
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT pb.id_pembayaran, pb.tanggal_bayar, pb.metode_pembayaran, pb.status_pembayaran, ps.nama AS nama_pasien, p.tanggal_pendaftaran, (SELECT COALESCE(SUM(r.jumlah * r.harga_satuan), 0) FROM resep r JOIN rekam_medis rm ON r.id_rekam_medis = rm.id_rekam_medis WHERE rm.id_pendaftaran = pb.id_pendaftaran) AS total_obat FROM pembayaran pb JOIN pendaftaran p ON pb.id_pendaftaran = p.id_pendaftaran JOIN pasien ps ON p.id_pasien = ps.id_pasien ORDER BY pb.id_pembayaran DESC");

$judul   = 'Daftar Pembayaran';
$halaman = 'pembayaran';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Pembayaran</h1>
        <p>Pembayaran tiap kunjungan (relasi Pendaftaran 1 : 1 Pembayaran).</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Pembayaran</a>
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
                    <th>Total Obat</th>
                    <th>Tgl Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="8">Belum ada data. Klik "+ Tambah Pembayaran" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= tanggal($row['tanggal_pendaftaran']) ?></td>
                    <td><?= e($row['nama_pasien']) ?></td>
                    <td class="angka"><?= rupiah($row['total_obat']) ?></td>
                    <td><?= tanggal($row['tanggal_bayar']) ?></td>
                    <td><?= e($row['metode_pembayaran']) ?></td>
                    <td><?= badge($row['status_pembayaran']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_pembayaran']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_pembayaran']) ?>">
                            <button type="submit" class="btn btn-kecil btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <p class="hint" style="margin-top:14px">Total obat dihitung otomatis dari resep (jumlah x harga satuan) dan tidak disimpan di tabel pembayaran, sesuai aturan 3NF (data turunan tidak disimpan).</p>
</div>

<?php include '../layout/footer.php'; ?>
