-- Database: itbi_monitoring
CREATE DATABASE IF NOT EXISTS itbi_monitoring;
USE itbi_monitoring;

-- Table: users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: mahasiswa
CREATE TABLE mahasiswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim CHAR(8) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    program_studi VARCHAR(50) NOT NULL,
    semester INT,
    tahun_masuk YEAR,
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_nim (nim)
);

-- Table: dosen
CREATE TABLE dosen (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nidn VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    gelar VARCHAR(50),
    bidang_keahlian VARCHAR(100),
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_nidn (nidn)
);

-- Table: proposal_skripsi
CREATE TABLE proposal_skripsi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mahasiswa_id INT NOT NULL,
    dosen_pembimbing_id INT,
    judul TEXT NOT NULL,
    abstrak TEXT,
    jenis ENUM('proposal', 'skripsi') NOT NULL,
    file_path VARCHAR(255),
    tanggal_upload DATE,
    tanggal_acc DATE,
    status ENUM('pending', 'revisi', 'acc') DEFAULT 'pending',
    catatan TEXT,
    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
    FOREIGN KEY (dosen_pembimbing_id) REFERENCES dosen(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_jenis (jenis),
    FULLTEXT idx_judul (judul)
);

-- Table: bimbingan
CREATE TABLE bimbingan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proposal_skripsi_id INT NOT NULL,
    dosen_id INT NOT NULL,
    tanggal_bimbingan DATE,
    materi TEXT,
    catatan TEXT,
    progress INT DEFAULT 0,
    FOREIGN KEY (proposal_skripsi_id) REFERENCES proposal_skripsi(id) ON DELETE CASCADE,
    FOREIGN KEY (dosen_id) REFERENCES dosen(id) ON DELETE CASCADE,
    INDEX idx_tanggal (tanggal_bimbingan)
);

-- Table: status_acc
CREATE TABLE status_acc (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proposal_skripsi_id INT NOT NULL,
    dosen_id INT NOT NULL,
    status ENUM('acc', 'revisi', 'pending') NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    komentar TEXT,
    FOREIGN KEY (proposal_skripsi_id) REFERENCES proposal_skripsi(id) ON DELETE CASCADE,
    FOREIGN KEY (dosen_id) REFERENCES dosen(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Create views for statistics
CREATE VIEW vw_statistik_proposal AS
SELECT 
    COUNT(CASE WHEN jenis = 'proposal' THEN 1 END) as total_proposal,
    COUNT(CASE WHEN jenis = 'skripsi' THEN 1 END) as total_skripsi,
    COUNT(CASE WHEN status = 'acc' THEN 1 END) as total_acc,
    COUNT(CASE WHEN status IN ('pending', 'revisi') THEN 1 END) as total_belum_acc
FROM proposal_skripsi;

CREATE VIEW vw_bimbingan_dosen AS
SELECT 
    d.id as dosen_id,
    d.nama as nama_dosen,
    COUNT(DISTINCT ps.id) as total_bimbingan,
    COUNT(DISTINCT CASE WHEN ps.jenis = 'proposal' THEN ps.id END) as proposal_dibimbing,
    COUNT(DISTINCT CASE WHEN ps.jenis = 'skripsi' THEN ps.id END) as skripsi_dibimbing,
    COUNT(DISTINCT CASE WHEN ps.status = 'acc' THEN ps.id END) as sudah_acc,
    COUNT(DISTINCT CASE WHEN ps.status = 'revisi' THEN ps.id END) as perlu_revisi
FROM dosen d
LEFT JOIN proposal_skripsi ps ON d.id = ps.dosen_pembimbing_id
GROUP BY d.id;

-- Add profile photo columns to mahasiswa and dosen tables
ALTER TABLE mahasiswa ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL;
ALTER TABLE mahasiswa ADD COLUMN no_telepon VARCHAR(20) DEFAULT NULL;
ALTER TABLE mahasiswa ADD COLUMN email VARCHAR(100) DEFAULT NULL;
ALTER TABLE mahasiswa ADD COLUMN alamat TEXT DEFAULT NULL;
ALTER TABLE mahasiswa ADD COLUMN tgl_lahir DATE DEFAULT NULL;

ALTER TABLE dosen ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL;
ALTER TABLE dosen ADD COLUMN no_telepon VARCHAR(20) DEFAULT NULL;
ALTER TABLE dosen ADD COLUMN email VARCHAR(100) DEFAULT NULL;
ALTER TABLE dosen ADD COLUMN alamat TEXT DEFAULT NULL;
ALTER TABLE dosen ADD COLUMN tgl_lahir DATE DEFAULT NULL;
ALTER TABLE dosen ADD COLUMN no_induk_pegawai VARCHAR(50) DEFAULT NULL;

-- Table untuk pengajuan bimbingan
