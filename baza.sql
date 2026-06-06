CREATE DATABASE IF NOT EXISTS ewidencje
CHARACTER SET utf8mb4
COLLATE utf8mb4_polish_ci;

USE ewidencje;

CREATE TABLE funkcjonariusze (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imie_nazwisko VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE radiowozy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funkcjonariusz_id INT NOT NULL,
    nazwa VARCHAR(120) NOT NULL,
    rejestracja VARCHAR(20) NOT NULL UNIQUE,
    status ENUM('aktywny','zwolniony') DEFAULT 'aktywny',
    FOREIGN KEY (funkcjonariusz_id) REFERENCES funkcjonariusze(id)
);

CREATE TABLE archiwum (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funkcjonariusz VARCHAR(120),
    data_zwolnienia VARCHAR(50),
    historia TEXT
);