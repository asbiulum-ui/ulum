<?php
// layout/header.php
// Bagian atas semua halaman: <head>, menu samping, dan notifikasi.
// Sebelum di-include, halaman mengisi:
//   $judul   = judul halaman
//   $halaman = nama menu yang aktif (misalnya 'poli')
$judul   = $judul   ?? 'Sistem Informasi Klinik';
$halaman = $halaman ?? '';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Klinik Sehat</title>
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <a class="brand" href="<?= BASE_URL ?>/index.php">
            <img src="<?= BASE_URL ?>/assets/img/logo.svg" alt="Logo klinik" width="42" height="42">
            <span>Klinik Sehat<small>Sistem Informasi Manajemen Klinik</small></span>
        </a>

        <nav>
            <a class="<?= kelas_aktif($halaman, 'beranda') ?>" href="<?= BASE_URL ?>/index.php">Beranda</a>

            <div class="grup">Data Master</div>
            <a class="<?= kelas_aktif($halaman, 'poli') ?>" href="<?= BASE_URL ?>/poli/">Poli</a>
            <a class="<?= kelas_aktif($halaman, 'dokter') ?>" href="<?= BASE_URL ?>/dokter/">Dokter</a>
            <a class="<?= kelas_aktif($halaman, 'jadwal_dokter') ?>" href="<?= BASE_URL ?>/jadwal_dokter/">Jadwal Dokter</a>
            <a class="<?= kelas_aktif($halaman, 'pasien') ?>" href="<?= BASE_URL ?>/pasien/">Pasien</a>
            <a class="<?= kelas_aktif($halaman, 'obat') ?>" href="<?= BASE_URL ?>/obat/">Obat</a>

            <div class="grup">Transaksi</div>
            <a class="<?= kelas_aktif($halaman, 'pendaftaran') ?>" href="<?= BASE_URL ?>/pendaftaran/">Pendaftaran</a>
            <a class="<?= kelas_aktif($halaman, 'rekam_medis') ?>" href="<?= BASE_URL ?>/rekam_medis/">Rekam Medis</a>
            <a class="<?= kelas_aktif($halaman, 'resep') ?>" href="<?= BASE_URL ?>/resep/">Resep</a>
            <a class="<?= kelas_aktif($halaman, 'pembayaran') ?>" href="<?= BASE_URL ?>/pembayaran/">Pembayaran</a>
        </nav>
    </aside>

    <main class="konten">
        <?php if ($flash) { ?>
            <div class="alert alert-<?= e($flash['jenis']) ?>" id="notif"><?= e($flash['pesan']) ?></div>
        <?php } ?>
