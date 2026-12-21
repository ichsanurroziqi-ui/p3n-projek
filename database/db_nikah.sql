-- ============================================================================
-- DATABASE: db_nikah
-- Sistem Pencatatan Pernikahan P3N Non-ASN
-- ============================================================================

CREATE DATABASE IF NOT EXISTS db_nikah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_nikah;

-- ----------------------------------------------------------------------------
-- 1. Tabel Pembantu Pegawai Pencatat Nikah (P3N Non-ASN)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS petugas_ppn (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_registrasi VARCHAR(50) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL DEFAULT 'Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN',
    kua_kecamatan VARCHAR(100) NOT NULL,
    alamat_kua VARCHAR(255) NOT NULL DEFAULT '',
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel Buku Register Pencatatan Pernikahan
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pernikahan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_akta VARCHAR(50) NOT NULL UNIQUE,

    -- Identitas Mempelai Pria (Suami)
    nama_suami VARCHAR(100) NOT NULL,
    tempat_lahir_suami VARCHAR(60) NOT NULL,
    tanggal_lahir_suami DATE NOT NULL,
    status_suami ENUM('Perjaka', 'Duda') NOT NULL DEFAULT 'Perjaka',
    pekerjaan_suami VARCHAR(80) NOT NULL,
    alamat_suami TEXT NOT NULL,

    -- Identitas Mempelai Wanita (Istri)
    nama_istri VARCHAR(100) NOT NULL,
    tempat_lahir_istri VARCHAR(60) NOT NULL,
    tanggal_lahir_istri DATE NOT NULL,
    status_istri ENUM('Perawan', 'Janda') NOT NULL DEFAULT 'Perawan',
    pekerjaan_istri VARCHAR(80) NOT NULL,
    alamat_istri TEXT NOT NULL,

    -- Data Wali, Pelaksanaan Akad & Saksi
    nama_wali VARCHAR(100) NOT NULL,
    hubungan_wali VARCHAR(50) NOT NULL,
    tanggal_nikah DATE NOT NULL,
    waktu_nikah TIME NOT NULL,
    tempat_nikah ENUM('Kantor KUA', 'Luar KUA') NOT NULL DEFAULT 'Kantor KUA',
    alamat_nikah TEXT NOT NULL,
    mahar VARCHAR(150) NOT NULL,
    saksi_1 VARCHAR(100) NOT NULL,
    saksi_2 VARCHAR(100) NOT NULL,

    -- Relasi ke Petugas P3N yang mencatat
    id_petugas INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_tanggal_nikah (tanggal_nikah),
    INDEX idx_tempat_nikah (tempat_nikah),
    CONSTRAINT fk_pernikahan_petugas
        FOREIGN KEY (id_petugas) REFERENCES petugas_ppn(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pernikahan_persyaratan (
    pernikahan_id INT NOT NULL,
    item_key VARCHAR(40) NOT NULL,
    is_complete TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (pernikahan_id, item_key),
    CONSTRAINT fk_persyaratan_pernikahan
        FOREIGN KEY (pernikahan_id) REFERENCES pernikahan(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jenis_persyaratan_nikah (
    item_key VARCHAR(40) NOT NULL PRIMARY KEY,
    nama_persyaratan VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
