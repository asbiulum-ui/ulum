USE klinik;

-- 1. POLI
INSERT INTO poli (id_poli, nama_poli) VALUES
(1, 'Poli Umum'),
(2, 'Poli Gigi'),
(3, 'Poli Anak');

-- 2. DOKTER (id_poli harus sudah ada di tabel poli)
INSERT INTO dokter (id_dokter, id_poli, nama_dokter, no_sip, no_hp) VALUES
(1, 1, 'dr. Andi Pratama',            'SIP-001/2026', '081234500001'),
(2, 2, 'drg. Siti Rahmawati',         'SIP-002/2026', '081234500002'),
(3, 3, 'dr. Budi Santoso, Sp.A',      'SIP-003/2026', '081234500003');

-- 3. JADWAL_DOKTER (id_dokter harus sudah ada di tabel dokter)
INSERT INTO jadwal_dokter (id_jadwal, id_dokter, hari, jam_mulai, jam_selesai) VALUES
(1, 1, 'Senin',  '08:00:00', '12:00:00'),
(2, 1, 'Rabu',   '08:00:00', '12:00:00'),
(3, 2, 'Selasa', '09:00:00', '13:00:00'),
(4, 3, 'Kamis',  '13:00:00', '17:00:00');

-- 4. PASIEN
INSERT INTO pasien (id_pasien, nama, nik, tanggal_lahir, jenis_kelamin, alamat, no_hp) VALUES
(1, 'Rina Wulandari', '3201010101010001', '2001-03-15', 'P', 'Jl. Melati No. 5, Bandung',   '082111000001'),
(2, 'Agus Setiawan',  '3201010101010002', '1995-08-22', 'L', 'Jl. Kenanga No. 12, Bandung', '082111000002'),
(3, 'Dewi Lestari',   '3201010101010003', '2015-11-02', 'P', 'Jl. Mawar No. 8, Bandung',    '082111000003'),
(4, 'Fajar Nugroho',  '3201010101010004', '1988-01-30', 'L', 'Jl. Anggrek No. 21, Bandung', '082111000004');

-- 5. PENDAFTARAN (id_pasien dan id_jadwal harus sudah ada)
INSERT INTO pendaftaran (id_pendaftaran, id_pasien, id_jadwal, tanggal_pendaftaran, no_antrian, status_pendaftaran) VALUES
(1, 1, 1, '2026-12-07', 1, 'selesai'),
(2, 2, 1, '2026-12-07', 2, 'selesai'),
(3, 3, 4, '2026-12-10', 1, 'menunggu'),
(4, 4, 3, '2026-12-08', 1, 'menunggu');

-- 6. REKAM_MEDIS (hanya untuk pendaftaran yang sudah diperiksa: 1 dan 2)
INSERT INTO rekam_medis (id_rekam_medis, id_pendaftaran, keluhan, diagnosa, tindakan, catatan) VALUES
(1, 1, 'Demam dan batuk sejak 3 hari', 'Infeksi saluran pernapasan atas', 'Pemeriksaan fisik dan pemberian obat', 'Istirahat cukup dan banyak minum air putih'),
(2, 2, 'Sakit kepala dan pusing',      'Tension headache',                'Pemeriksaan tekanan darah',           'Kontrol kembali jika belum membaik dalam 3 hari');

-- 7. OBAT
INSERT INTO obat (id_obat, nama_obat, satuan, harga, stok) VALUES
(1, 'Paracetamol 500 mg', 'tablet',  1000.00, 200),
(2, 'Amoxicillin 500 mg', 'kapsul',  2500.00, 150),
(3, 'Ibuprofen 400 mg',   'tablet',  1500.00, 120),
(4, 'Vitamin C 500 mg',   'tablet',   800.00, 300),
(5, 'OBH Sirup',          'botol',  15000.00,  40);

-- 8. RESEP (id_rekam_medis dan id_obat harus sudah ada;
--           harga_satuan = harga obat saat transaksi)
INSERT INTO resep (id_resep, id_rekam_medis, id_obat, jumlah, aturan_pakai, harga_satuan) VALUES
(1, 1, 1, 10, '3 x sehari 1 tablet sesudah makan', 1000.00),
(2, 1, 5,  1, '3 x sehari 1 sendok makan',        15000.00),
(3, 2, 3, 10, '2 x sehari 1 tablet sesudah makan', 1500.00),
(4, 2, 4, 10, '1 x sehari 1 tablet',                800.00);

-- 9. PEMBAYARAN (hanya untuk pendaftaran yang sudah selesai: 1 dan 2)
INSERT INTO pembayaran (id_pembayaran, id_pendaftaran, tanggal_bayar, metode_pembayaran, status_pembayaran) VALUES
(1, 1, '2026-12-07', 'Tunai',    'lunas'),
(2, 2, '2026-12-07', 'Transfer', 'lunas');
