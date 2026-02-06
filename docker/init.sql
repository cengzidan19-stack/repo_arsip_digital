-- =====================================
-- DATABASE
-- =====================================
CREATE DATABASE IF NOT EXISTS db_arsip;
USE db_arsip;

-- =====================================
-- TABLE USERS
-- =====================================
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================
-- TABLE ARSIP
-- =====================================
CREATE TABLE IF NOT EXISTS archives (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    kode_arsip VARCHAR(50) NOT NULL,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    tanggal_arsip DATE NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    path_file VARCHAR(255) NOT NULL,
    ukuran_file INT(11) NOT NULL,
    tipe_file VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY fk_user_id (user_id),
    CONSTRAINT fk_arsip_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
