<?php
// dokter/index.php - daftar dokter
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT d.*, p.nama_poli FROM dokter d JOIN poli p ON d.id_poli = p.id_poli ORDER BY d.id_dokter");

$judul   = 'Daftar Dokter';
$halaman = 'dokter';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Dokter</h1>
        <p>Data dokter beserta poli tempat bertugas (relasi Poli 1 : N Dokter).</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Dokter</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Dokter</th>
                    <th>No SIP</th>
                    <th>No HP</th>
                    <th>Poli</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="6">Belum ada data. Klik "+ Tambah Dokter" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nama_dokter']) ?></td>
                    <td><?= e($row['no_sip']) ?></td>
                    <td><?= e($row['no_hp']) ?></td>
                    <td><?= e($row['nama_poli']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_dokter']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_dokter']) ?>">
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
