USE latihan1;

-- Tabel users lama (Praktikum 9: kolom username dan password) tidak cocok dengan
-- skema modul Praktikum 11, jadi diamankan dulu dengan mengganti namanya.
-- Untuk mengembalikan: RENAME TABLE users TO users_baru, users_lab9 TO users;
RENAME TABLE users TO users_lab9;

-- Struktur akhir minimum menurut modul: id, nama, email (unique), password_hash, role
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;
