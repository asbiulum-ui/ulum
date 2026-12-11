<?php
// pasien/index.php - daftar pasien
require_once '../koneksi.php';

$data = query_all($koneksi, "SELECT * FROM pasien ORDER BY id_pasien");

$judul   = 'Daftar Pasien';
$halaman = 'pasien';
include '../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1>Pasien</h1>
        <p>Identitas pasien klinik.</p>
    </div>
    <a class="btn btn-hijau" href="tambah.php">+ Tambah Pasien</a>
</div>

<div class="card">
    <input type="search" class="cari" placeholder="Cari data..." data-cari="#tabel-data">

    <div class="tabel-bungkus">
        <table class="tabel" id="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tgl Lahir</th>
                    <th>JK</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$data) { ?>
                <tr><td class="kosong" colspan="8">Belum ada data. Klik "+ Tambah Pasien" untuk menambahkan.</td></tr>
            <?php } ?>
            <?php $no = 1; foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['nik']) ?></td>
                    <td><?= tanggal($row['tanggal_lahir']) ?></td>
                    <td><?= $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                    <td class="potong" title="<?= e($row['alamat']) ?>"><?= e($row['alamat']) ?></td>
                    <td><?= e($row['no_hp']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-ubah" href="ubah.php?id=<?= e($row['id_pasien']) ?>">Ubah</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="id" value="<?= e($row['id_pasien']) ?>">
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
