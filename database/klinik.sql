-- 1. POLI
CREATE TABLE poli (
    id_poli   INT AUTO_INCREMENT PRIMARY KEY,
    nama_poli VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- 2. DOKTER (FK -> poli)
CREATE TABLE dokter (
    id_dokter   INT AUTO_INCREMENT PRIMARY KEY,
    id_poli     INT NOT NULL,
    nama_dokter VARCHAR(100) NOT NULL,
    no_sip      VARCHAR(30) NOT NULL UNIQUE,
    no_hp       VARCHAR(15),
    FOREIGN KEY (id_poli) REFERENCES poli(id_poli)
) ENGINE=InnoDB;

-- 3. JADWAL_DOKTER (FK -> dokter)
CREATE TABLE jadwal_dokter (
    id_jadwal   INT AUTO_INCREMENT PRIMARY KEY,
    id_dokter   INT NOT NULL,
    hari        VARCHAR(10) NOT NULL,
    jam_mulai   TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    FOREIGN KEY (id_dokter) REFERENCES dokter(id_dokter)
) ENGINE=InnoDB;

-- 4. PASIEN
CREATE TABLE pasien (
    id_pasien     INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    nik           CHAR(16) NOT NULL UNIQUE,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    alamat        TEXT,
    no_hp         VARCHAR(15)
) ENGINE=InnoDB;

-- 5. PENDAFTARAN (FK -> pasien, jadwal_dokter)
CREATE TABLE pendaftaran (
    id_pendaftaran      INT AUTO_INCREMENT PRIMARY KEY,
    id_pasien           INT NOT NULL,
    id_jadwal           INT NOT NULL,
    tanggal_pendaftaran DATE NOT NULL,
    no_antrian          INT NOT NULL,
    status_pendaftaran  VARCHAR(20) NOT NULL DEFAULT 'menunggu',
    FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien),
    FOREIGN KEY (id_jadwal) REFERENCES jadwal_dokter(id_jadwal)
) ENGINE=InnoDB;

-- 6. REKAM_MEDIS (FK -> pendaftaran, relasi 1:1 karena UNIQUE)
CREATE TABLE rekam_medis (
    id_rekam_medis INT AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran INT NOT NULL UNIQUE,
    keluhan        TEXT,
    diagnosa       TEXT,
    tindakan       TEXT,
    catatan        TEXT,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran)
) ENGINE=InnoDB;

-- 7. OBAT
CREATE TABLE obat (
    id_obat   INT AUTO_INCREMENT PRIMARY KEY,
    nama_obat VARCHAR(100) NOT NULL,
    satuan    VARCHAR(20) NOT NULL,
    harga     DECIMAL(12,2) NOT NULL,
    stok      INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- 8. RESEP (tabel penghubung rekam_medis <-> obat)
CREATE TABLE resep (
    id_resep       INT AUTO_INCREMENT PRIMARY KEY,
    id_rekam_medis INT NOT NULL,
    id_obat        INT NOT NULL,
    jumlah         INT NOT NULL,
    aturan_pakai   VARCHAR(100),
    harga_satuan   DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_rekam_medis) REFERENCES rekam_medis(id_rekam_medis),
    FOREIGN KEY (id_obat) REFERENCES obat(id_obat)
) ENGINE=InnoDB;

-- 9. PEMBAYARAN (FK -> pendaftaran, relasi 1:1 karena UNIQUE)
CREATE TABLE pembayaran (
    id_pembayaran      INT AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran     INT NOT NULL UNIQUE,
    tanggal_bayar      DATE,
    metode_pembayaran  VARCHAR(30),
    status_pembayaran  VARCHAR(20) NOT NULL DEFAULT 'belum bayar',
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran)
) ENGINE=InnoDB;
