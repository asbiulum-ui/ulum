# Panduan Web Sistem Informasi Manajemen Klinik

Web ini dibuat dengan **PHP (mysqli) + MySQL** untuk dijalankan di **Laragon**.
Isinya 9 modul sesuai ERD final (Poli, Dokter, Jadwal Dokter, Pasien, Obat, Pendaftaran,
Rekam Medis, Resep, Pembayaran), masing-masing lengkap Tambah, Lihat, Ubah, Hapus.

---

## A. Cara memasang (urut, jangan loncat)

1. **Simpan dulu pekerjaan yang ada** (supaya bisa dikembalikan kalau ada masalah):
   ```
   git add .
   git commit -m "simpan sebelum pasang web lengkap"
   git push
   ```
2. **Ekstrak ZIP** ini ke folder project `C:\laragon\www\projek\ulum`, pilih **Replace / timpa** kalau diminta.
   Hasil akhirnya, di folder `ulum` ada: `index.php`, `koneksi.php`, folder `layout`, `assets`,
   dan 9 folder modul (`poli`, `dokter`, `jadwal_dokter`, `pasien`, `obat`, `pendaftaran`, `rekam_medis`, `resep`, `pembayaran`).
3. **Hapus file lama yang sudah tidak dipakai** (kalau ada): `menu.php` di folder `ulum`,
   serta file nyasar seperti `hapuspoli.php`, `tambahpoli.php`, `dokter.index.php`, `dokter.tambah.php`.
4. Pastikan **database `klinik` sudah berisi 9 tabel** (import `database/klinik.sql`),
   dan kalau mau ada data contoh, import `database/data_contoh.sql` (sekali saja).
5. Jalankan Laragon (**Start All**), lalu buka: `http://localhost/projek/ulum/`
6. Kirim ke GitHub:
   ```
   git add .
   git commit -m "web klinik lengkap: 9 modul + tampilan"
   git push
   ```
7. Anggota kelompok lain: `git pull`, lalu buka alamat yang sama di laptopnya
   (folder project harus sama: `C:\laragon\www\projek\ulum`, dan databasenya sudah diimport).

> Kalau folder project di laptop berbeda, ubah satu baris di `koneksi.php`:
> `define('BASE_URL', '/projek/ulum');`

---

## B. Struktur folder

```
ulum
├── index.php            Beranda (statistik + alur kunjungan)
├── koneksi.php          Koneksi database + fungsi bantu (dipakai semua halaman)
├── layout
│   ├── header.php       Bagian atas semua halaman (menu samping, notifikasi)
│   └── footer.php       Bagian bawah semua halaman
├── assets
│   ├── css/style.css    Seluruh tampilan
│   ├── js/app.js        Kotak pencarian + notifikasi otomatis hilang
│   └── img/logo.svg     Logo klinik (ganti dengan gambar sendiri kalau mau)
├── database
│   ├── klinik.sql       Struktur 9 tabel
│   └── data_contoh.sql  Data percobaan
└── poli, dokter, jadwal_dokter, pasien, obat,
    pendaftaran, rekam_medis, resep, pembayaran
        ├── index.php    Daftar data (tabel + pencarian)
        ├── tambah.php   Form tambah
        ├── ubah.php     Form ubah
        └── hapus.php    Menghapus data
```

---

## C. Cara kerja satu modul (hafalkan pola ini, semua modul sama)

| File | Yang dilakukan |
|---|---|
| `index.php` | `SELECT` data (pakai `JOIN` kalau perlu menampilkan nama dari tabel lain), tampilkan dalam tabel |
| `tambah.php` | Tampilkan form. Saat Simpan ditekan: validasi, lalu `INSERT` |
| `ubah.php` | Ambil data lama (`SELECT ... WHERE id = ?`), isi form. Saat Simpan: `UPDATE` |
| `hapus.php` | Menerima id lewat POST, lalu `DELETE`. Kalau data masih dipakai tabel lain, database menolak (FOREIGN KEY) dan muncul pesan |

Hal yang diterapkan di semua modul:
- **Prepared statement** (`?` + `bind_param`) supaya aman dari SQL injection.
- **`e()` / `htmlspecialchars`** supaya aman dari XSS.
- **Validasi di server** (kolom wajib, panjang maksimal, format NIK, jam selesai > jam mulai).
- **Dropdown diisi dari database** untuk setiap FOREIGN KEY.
- **Notifikasi** sukses atau gagal setelah simpan, ubah, dan hapus.

---

## D. Fitur khusus (bagus untuk dijelaskan saat presentasi)

| Fitur | Penjelasan |
|---|---|
| **Nomor antrian otomatis** | Di Pendaftaran, kalau dikosongkan, sistem mengambil `MAX(no_antrian)+1` untuk jadwal dan tanggal yang sama |
| **Relasi 1 : 1** | Satu pendaftaran hanya boleh punya satu rekam medis dan satu pembayaran. Di tabel, kolomnya `UNIQUE`; di form, dropdown hanya menampilkan kunjungan yang belum punya |
| **Tabel penghubung Resep** | Memecah relasi banyak-ke-banyak Rekam Medis dan Obat |
| **harga_satuan di Resep** | Diisi otomatis dari harga obat saat itu, dan disimpan supaya riwayat tidak berubah kalau harga obat naik |
| **Total obat di Pembayaran** | Dihitung dari `SUM(jumlah x harga_satuan)` di Resep, **tidak disimpan** (sesuai 3NF: data turunan tidak disimpan) |
| **FOREIGN KEY bekerja** | Coba hapus "Poli Umum": ditolak karena masih dipakai dokter |

---

## E. Urutan demo yang disarankan (5 menit)

1. **Beranda**: tunjukkan statistik dan alur kunjungan.
2. **Poli / Dokter**: tambah satu poli baru, lalu tambah dokter di poli itu (dropdown dari database).
3. **Coba hapus Poli Umum**: muncul penolakan, jelaskan FOREIGN KEY.
4. **Pasien**: tambah pasien baru (coba NIK salah, muncul validasi).
5. **Pendaftaran**: daftarkan pasien itu, tunjukkan **nomor antrian otomatis**.
6. **Rekam Medis**: isi keluhan dan diagnosa untuk kunjungan itu.
7. **Resep**: tambahkan obat, tunjukkan harga satuan otomatis.
8. **Pembayaran**: tunjukkan **total obat terhitung otomatis**, lalu ubah status menjadi lunas.
9. Kembali ke **Beranda**: angka statistik ikut berubah.

---

## F. Kemungkinan pertanyaan dosen

- **Kenapa ada tabel Resep?** Satu rekam medis bisa banyak obat, satu obat bisa dipakai banyak rekam medis (M:N), jadi dipecah dengan tabel penghubung.
- **Kenapa `total_bayar` tidak ada?** Bisa dihitung dari Resep, jadi menyimpannya melanggar 3NF (redundansi).
- **Kenapa `harga_satuan` ada di Resep padahal ada harga di Obat?** Untuk menyimpan harga saat transaksi, bukan harga terkini.
- **Apa itu FOREIGN KEY, buktinya?** Coba hapus poli yang masih punya dokter.
- **Apa itu JOIN dan di mana dipakai?** Daftar Dokter: `dokter JOIN poli` supaya tampil nama poli, bukan angka id.
- **Bagaimana mencegah SQL injection?** Prepared statement (`?` dan `bind_param`).
- **Apa bedanya `index.php`, `tambah.php`, `ubah.php`, `hapus.php`?** Lihat bagian C.

---

## G. Kalau ada masalah

| Gejala | Penyebab biasa | Solusi |
|---|---|---|
| Halaman putih bertuliskan "Koneksi database gagal" | Laragon belum menyala, atau database `klinik` belum ada | Start All di Laragon; cek phpMyAdmin |
| 404 Not Found | Nama atau lokasi file/folder salah | Cek Explorer VS Code, nama harus persis |
| Tabel kosong | Data contoh belum diimport | Import `database/data_contoh.sql` |
| Dropdown kosong di form | Data induknya belum ada | Isi dulu Poli, Dokter, Jadwal, Pasien |
| Tampilan polos tanpa warna | `BASE_URL` di `koneksi.php` tidak cocok dengan folder | Samakan dengan alamat di browser |
| "Table ... doesn't exist" | Tabel belum diimport | Import `database/klinik.sql` |

---

## H. Mengubah nama klinik dan logo

- Nama "Klinik Sehat": ubah di `layout/header.php` (bagian `brand` dan `<title>`).
- Logo: ganti file `assets/img/logo.svg` dengan gambar sendiri (usahakan nama file sama).
- Warna: ubah di bagian atas `assets/css/style.css` (`--biru`, `--hijau`, dst.).
