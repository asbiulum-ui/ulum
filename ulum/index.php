<?php
// index.php - Beranda (dashboard)
require_once 'koneksi.php';

// Hitung jumlah data untuk kartu statistik
$jml_pasien  = ambil_satu($koneksi, "SELECT COUNT(*) AS n FROM pasien")['n'];
$jml_dokter  = ambil_satu($koneksi, "SELECT COUNT(*) AS n FROM dokter")['n'];
$jml_poli    = ambil_satu($koneksi, "SELECT COUNT(*) AS n FROM poli")['n'];
$jml_obat    = ambil_satu($koneksi, "SELECT COUNT(*) AS n FROM obat")['n'];
$jml_tunggu  = ambil_satu($koneksi, "SELECT COUNT(*) AS n FROM pendaftaran WHERE status_pendaftaran = 'menunggu'")['n'];
$jml_lunas   = ambil_satu($koneksi, "SELECT COUNT(*) AS n FROM pembayaran WHERE status_pembayaran = 'lunas'")['n'];

// 5 pendaftaran terbaru (JOIN 5 tabel supaya yang tampil nama, bukan angka id)
$terbaru = query_all($koneksi, "
    SELECT p.id_pendaftaran, p.tanggal_pendaftaran, p.no_antrian, p.status_pendaftaran,
           ps.nama AS nama_pasien, d.nama_dokter, po.nama_poli
    FROM pendaftaran p
    JOIN pasien ps       ON p.id_pasien = ps.id_pasien
    JOIN jadwal_dokter j ON p.id_jadwal = j.id_jadwal
    JOIN dokter d        ON j.id_dokter = d.id_dokter
    JOIN poli po         ON d.id_poli = po.id_poli
    ORDER BY p.id_pendaftaran DESC
    LIMIT 5
");

$judul   = 'Beranda';
$halaman = 'beranda';
include 'layout/header.php';
?>

<div class="hero">
    <img src="<?= BASE_URL ?>/assets/img/logo.svg" alt="Logo klinik">
    <div>
        <h1>Sistem Informasi Manajemen Klinik</h1>
        <p>Kelola pasien, dokter, jadwal, pendaftaran, rekam medis, resep, dan pembayaran dalam satu tempat.</p>
    </div>
</div>

<div class="statistik">
    <a class="stat" href="<?= BASE_URL ?>/pasien/"><div class="angka"><?= e($jml_pasien) ?></div><div class="label">Pasien</div></a>
    <a class="stat" href="<?= BASE_URL ?>/dokter/"><div class="angka"><?= e($jml_dokter) ?></div><div class="label">Dokter</div></a>
    <a class="stat" href="<?= BASE_URL ?>/poli/"><div class="angka"><?= e($jml_poli) ?></div><div class="label">Poli</div></a>
    <a class="stat" href="<?= BASE_URL ?>/obat/"><div class="angka"><?= e($jml_obat) ?></div><div class="label">Jenis Obat</div></a>
    <a class="stat kuning" href="<?= BASE_URL ?>/pendaftaran/"><div class="angka"><?= e($jml_tunggu) ?></div><div class="label">Pasien Menunggu</div></a>
    <a class="stat hijau" href="<?= BASE_URL ?>/pembayaran/"><div class="angka"><?= e($jml_lunas) ?></div><div class="label">Pembayaran Lunas</div></a>
</div>

<div class="dua-kolom">
    <div class="card">
        <h2>Alur Kunjungan Pasien</h2>
        <div class="alur">
            <a href="<?= BASE_URL ?>/pendaftaran/tambah.php"><b>1. Pendaftaran</b><span>Pasien mendaftar dan mendapat nomor antrian</span></a>
            <a href="<?= BASE_URL ?>/rekam_medis/tambah.php"><b>2. Rekam Medis</b><span>Dokter mencatat keluhan dan diagnosa</span></a>
            <a href="<?= BASE_URL ?>/resep/tambah.php"><b>3. Resep</b><span>Dokter menuliskan obat untuk pasien</span></a>
            <a href="<?= BASE_URL ?>/pembayaran/tambah.php"><b>4. Pembayaran</b><span>Pasien membayar, kunjungan selesai</span></a>
        </div>
    </div>

    <div class="card">
        <h2>Pendaftaran Terbaru</h2>
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No Antrian</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Poli</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$terbaru) { ?>
                    <tr><td class="kosong" colspan="6">Belum ada pendaftaran.</td></tr>
                <?php } ?>
                <?php foreach ($terbaru as $row) { ?>
                    <tr>
                        <td><?= tanggal($row['tanggal_pendaftaran']) ?></td>
                        <td><?= e($row['no_antrian']) ?></td>
                        <td><?= e($row['nama_pasien']) ?></td>
                        <td><?= e($row['nama_dokter']) ?></td>
                        <td><?= e($row['nama_poli']) ?></td>
                        <td><?= badge($row['status_pendaftaran']) ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
