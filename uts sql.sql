USE web_db;

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    NIM VARCHAR(20) NOT NULL,
    kode_jurusan VARCHAR(10) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    tempat VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    PASSWORD VARCHAR(255) NOT NULL
);