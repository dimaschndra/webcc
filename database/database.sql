-- =========================================================
-- Database NextIntern - Unified Schema
-- =========================================================

DROP DATABASE IF EXISTS nextintern_db;
CREATE DATABASE nextintern_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nextintern_db;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS certificates;
DROP TABLE IF EXISTS active_interns;
DROP TABLE IF EXISTS application_documents;
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS internship_fields;
DROP TABLE IF EXISTS internship_requirements;
DROP TABLE IF EXISTS internships;

DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS perusahaan;
DROP TABLE IF EXISTS admin_kampus;
DROP TABLE IF EXISTS admin_sistem;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- 1. USER AUTHENTICATION
-- =========================================================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('mahasiswa', 'perusahaan', 'admin_kampus', 'admin_sistem') NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- 2. AKTOR PROFIL
-- =========================================================

-- Profil Mahasiswa
CREATE TABLE mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nim VARCHAR(50) NULL,
  nama VARCHAR(150) NOT NULL,
  universitas VARCHAR(150) NOT NULL,
  program_studi VARCHAR(150) NULL,
  semester INT NULL,
  no_telp VARCHAR(30) NULL,
  alamat TEXT NULL,
  avatar VARCHAR(255) NULL,
  CONSTRAINT fk_mahasiswa_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Profil Perusahaan Mitra
CREATE TABLE perusahaan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nama_perusahaan VARCHAR(180) NOT NULL,
  industri VARCHAR(100) NOT NULL,
  lokasi VARCHAR(120) NOT NULL,
  deskripsi TEXT NULL,
  logo VARCHAR(255) NULL,
  is_verified TINYINT(1) NOT NULL DEFAULT 0,
  partnership_since DATE NULL,
  partnership_status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_perusahaan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Profil Admin Kampus / Universitas
CREATE TABLE admin_kampus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nip VARCHAR(50) NULL,
  nama VARCHAR(150) NOT NULL,
  universitas VARCHAR(150) NOT NULL,
  avatar VARCHAR(255) NULL,
  CONSTRAINT fk_admin_kampus_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Profil Admin Sistem / Website
CREATE TABLE admin_sistem (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  avatar VARCHAR(255) NULL,
  CONSTRAINT fk_admin_sistem_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- 3. DATA LOWONGAN MAGANG
-- =========================================================

CREATE TABLE internships (
  id INT AUTO_INCREMENT PRIMARY KEY,
  perusahaan_id INT NOT NULL,
  posisi VARCHAR(180) NOT NULL,
  deskripsi TEXT NOT NULL,
  lokasi VARCHAR(120) NOT NULL,
  durasi VARCHAR(50) NOT NULL,
  deadline DATE NOT NULL,
  kuota INT NOT NULL DEFAULT 1,
  tanggal_posting DATE NOT NULL,
  status ENUM('active','closed','draft') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_internships_perusahaan FOREIGN KEY (perusahaan_id) REFERENCES perusahaan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE internship_requirements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  internship_id INT NOT NULL,
  requirement_text VARCHAR(255) NOT NULL,
  CONSTRAINT fk_requirements_internship FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE internship_fields (
  id INT AUTO_INCREMENT PRIMARY KEY,
  internship_id INT NOT NULL,
  field_name VARCHAR(100) NOT NULL,
  CONSTRAINT fk_fields_internship FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- 4. DATA LAMARAN MAGANG
-- =========================================================

CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mahasiswa_id INT NOT NULL,
  internship_id INT NOT NULL,
  status ENUM(
    'pending',               -- Baru apply
    'university_review',     -- Verifikasi kampus
    'university_approved',   -- Disetujui kampus
    'company_review',        -- Direview perusahaan
    'accepted',              -- Diterima perusahaan
    'rejected'               -- Ditolak
  ) NOT NULL DEFAULT 'pending',
  tanggal_apply DATE NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_applications_mahasiswa FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
  CONSTRAINT fk_applications_internship FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE application_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  application_id INT NOT NULL,
  tipe_dokumen ENUM('cv','transcript','cover_letter','portfolio','surat_pengantar','other') NOT NULL,
  nama_file VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NULL,
  uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_app_docs_application FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- 5. DATA MAGANG AKTIF
-- =========================================================

CREATE TABLE active_interns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mahasiswa_id INT NOT NULL,
  internship_id INT NULL,   -- Bisa null jika magang mandiri
  perusahaan_id INT NOT NULL,
  posisi VARCHAR(180) NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  status ENUM('ongoing','completed','terminated') NOT NULL DEFAULT 'ongoing',
  progres INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_active_interns_mahasiswa FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
  CONSTRAINT fk_active_interns_internship FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE SET NULL,
  CONSTRAINT fk_active_interns_perusahaan FOREIGN KEY (perusahaan_id) REFERENCES perusahaan(id) ON DELETE CASCADE,
  CONSTRAINT chk_active_progress CHECK (progres BETWEEN 0 AND 100)
) ENGINE=InnoDB;

-- =========================================================
-- 6. DATA SERTIFIKAT
-- =========================================================

CREATE TABLE certificates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  active_intern_id INT NOT NULL,
  nomor_sertifikat VARCHAR(80) NOT NULL UNIQUE,
  tanggal_terbit DATE NULL,
  status ENUM('issued','pending','revoked') NOT NULL DEFAULT 'pending',
  file_path VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_certificates_active_intern FOREIGN KEY (active_intern_id) REFERENCES active_interns(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- 7. DATA DOKUMEN GENERAL
-- =========================================================

CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nama_file VARCHAR(255) NOT NULL,
  tipe_dokumen VARCHAR(100) NOT NULL,
  ukuran_file VARCHAR(50) NOT NULL,
  status ENUM('verified','pending','rejected') NOT NULL DEFAULT 'pending',
  file_path VARCHAR(255) NULL,
  tanggal_upload DATE NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_documents_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- 8. AUDIT LOGS
-- =========================================================

CREATE TABLE audit_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(100) NOT NULL,
  table_name VARCHAR(100) NULL,
  record_id VARCHAR(100) NULL,
  description TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_audit_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================================================
-- SEED DATA (Password semua akun = password)
-- Hash $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCibGhp9jE4am5y//QC
-- =========================================================

INSERT INTO users (id, email, password_hash, role, status) VALUES
(1, 'mahasiswa@test.com', '$2y$10$WsPkKR10VB1NLoavLmtGYOX1AtCDPmzh5uwO9pwIYfcrux66ny3Mu', 'mahasiswa', 'active'),
(2, 'perusahaan@test.com', '$2y$10$WsPkKR10VB1NLoavLmtGYOX1AtCDPmzh5uwO9pwIYfcrux66ny3Mu', 'perusahaan', 'active'),
(3, 'admin@test.com', '$2y$10$WsPkKR10VB1NLoavLmtGYOX1AtCDPmzh5uwO9pwIYfcrux66ny3Mu', 'admin_kampus', 'active'),
(4, 'sysadmin@test.com', '$2y$10$WsPkKR10VB1NLoavLmtGYOX1AtCDPmzh5uwO9pwIYfcrux66ny3Mu', 'admin_sistem', 'active');

INSERT INTO mahasiswa (id, user_id, nim, nama, universitas, program_studi, semester) VALUES
(1, 1, 'MHS001', 'Ahmad Fauzi', 'Universitas Indonesia', 'Informatika', 6);

INSERT INTO perusahaan (id, user_id, nama_perusahaan, industri, lokasi, deskripsi, is_verified) VALUES
(1, 2, 'PT Teknologi Digital Indonesia', 'Technology', 'Jakarta', 'Leading tech company.', 1);

INSERT INTO admin_kampus (id, user_id, nip, nama, universitas) VALUES
(1, 3, 'NIP123', 'Admin Universitas', 'Universitas Indonesia');

INSERT INTO admin_sistem (id, user_id, nama) VALUES
(1, 4, 'System Admin');



-- Seed dummy data internships & applications (simplified)
INSERT INTO internships (id, perusahaan_id, posisi, deskripsi, lokasi, durasi, deadline, kuota, tanggal_posting) VALUES
(1, 1, 'Frontend Developer Intern', 'Mencari mahasiswa magang frontend.', 'Jakarta', '6 bulan', '2026-04-30', 3, '2026-03-01');

INSERT INTO applications (id, mahasiswa_id, internship_id, status, tanggal_apply) VALUES
(1, 1, 1, 'university_review', '2026-03-15');

INSERT INTO active_interns (id, mahasiswa_id, internship_id, perusahaan_id, posisi, tanggal_mulai, tanggal_selesai, status, progres) VALUES
(1, 1, 1, 1, 'Frontend Developer Intern', '2026-01-15', '2026-04-15', 'ongoing', 75);

INSERT INTO audit_logs (user_id, action, description) VALUES
(4, 'DATABASE_SEEDED', 'Database NextIntern (Unified Schema) berhasil dibuat.');
