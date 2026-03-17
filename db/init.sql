CREATE DATABASE IF NOT EXISTS yemekhane_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE yemekhane_db;

-- Kullanıcı oluştur ve tüm yetkileri ver
CREATE USER IF NOT EXISTS 'yemekhane'@'%' IDENTIFIED BY 'yemekhane123';
GRANT ALL PRIVILEGES ON yemekhane_db.* TO 'yemekhane'@'%';
FLUSH PRIVILEGES;

-- Tablolar
CREATE TABLE IF NOT EXISTS kullanici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    rol VARCHAR(20),
    sifre VARCHAR(255) NOT NULL,
    olusturma_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS yemekhane (
    id INT AUTO_INCREMENT PRIMARY KEY,
    adi VARCHAR(100) NOT NULL,
    konum VARCHAR(100),
    kapasite INT
);

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tarih DATE,
    ogun VARCHAR(20),
    icerik TEXT,
    kalori INT
);

CREATE TABLE IF NOT EXISTS odemeler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT,
    odeme_tarihi DATETIME,
    tutar DECIMAL(10,2),
    FOREIGN KEY (kullanici_id) REFERENCES kullanici(id)
);
