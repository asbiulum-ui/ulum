<?php
// ============================================================
// koneksi.php
// Dipakai SEMUA halaman: menyambungkan web ke database `klinik`
// dan menyediakan beberapa fungsi bantu.
// ============================================================

// Supaya error database dilempar sebagai "exception" (bisa kita tangkap dengan try/catch)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Alamat folder project di browser. Ubah kalau nama folder project berbeda.
// Contoh: project ada di C:\laragon\www\projek\ulum  ->  '/projek/ulum'
define('BASE_URL', '/projek/ulum');

// Data login database (bawaan Laragon: user root, tanpa password)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinik";

try {
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

// Session dipakai untuk pesan notifikasi (flash message)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------------------------------
// Fungsi bantu
// ------------------------------------------------------------

// Menampilkan teks dengan aman di HTML (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string) ($teks ?? ''), ENT_QUOTES, 'UTF-8');
}

// Panjang teks dalam karakter (aman untuk huruf beraksen)
function panjang($teks)
{
    return function_exists('mb_strlen') ? mb_strlen($teks, 'UTF-8') : strlen($teks);
}

// 15000 -> "Rp 15.000"
function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// 2026-12-07 -> "07-12-2026"
function tanggal($tgl)
{
    return $tgl ? date('d-m-Y', strtotime($tgl)) : '-';
}

// Menyimpan pesan yang akan tampil sekali di halaman berikutnya
// $jenis: 'sukses' atau 'gagal'
function flash($jenis, $pesan)
{
    $_SESSION['flash'] = ['jenis' => $jenis, 'pesan' => $pesan];
}

// Memberi kelas "aktif" pada menu yang sedang dibuka
function kelas_aktif($halaman, $menu)
{
    return $halaman === $menu ? 'aktif' : '';
}

// Mengambil SEMUA baris hasil query (untuk tabel dan dropdown)
function query_all($koneksi, $sql)
{
    $hasil = mysqli_query($koneksi, $sql);
    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// Mengambil SATU baris dengan prepared statement (aman dari SQL injection)
// Contoh: ambil_satu($koneksi, "SELECT * FROM poli WHERE id_poli = ?", 'i', 3)
function ambil_satu($koneksi, $sql, $tipe = '', ...$param)
{
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = mysqli_fetch_assoc($hasil);
    return $baris ?: null;
}

// Mengubah error database menjadi pesan yang mudah dipahami
function pesan_error($e)
{
    switch ($e->getCode()) {
        case 1062:
            return 'Data sudah ada (duplikat). Periksa kolom yang harus unik, misalnya NIK, No SIP, atau pendaftaran yang sudah punya rekam medis/pembayaran.';
        case 1451:
            return 'Data tidak bisa dihapus karena masih dipakai oleh data lain.';
        case 1452:
            return 'Data induk yang dipilih tidak ditemukan.';
        default:
            return 'Terjadi kesalahan database: ' . $e->getMessage();
    }
}

// Label berwarna untuk status (menunggu, selesai, lunas, dll.)
function badge($teks)
{
    $peta = [
        'menunggu'    => 'kuning',
        'dipanggil'   => 'biru',
        'selesai'     => 'hijau',
        'lunas'       => 'hijau',
        'batal'       => 'merah',
        'belum bayar' => 'merah',
    ];
    $kelas = $peta[strtolower((string) $teks)] ?? 'abu';
    return '<span class="badge badge-' . $kelas . '">' . e($teks) . '</span>';
}
