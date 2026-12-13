-- 8. labor: felhasználók (hitelesítés) és pénzátutalás (tranzakció)
-- Futtatás: setup.php. A táblákat törli és újra létrehozza.

CREATE DATABASE IF NOT EXISTS bank_lab
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bank_lab;

DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS accounts;

CREATE TABLE accounts (
    id       INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,            -- password_hash() eredménye, soha nem a jelszó
    email    VARCHAR(100) NOT NULL,
    balance  INT NOT NULL DEFAULT 0,           -- egyenleg lejben (egész szám)
    CHECK (balance >= 0)
);

CREATE TABLE transactions (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    sender_id   INT NOT NULL,
    receiver_id INT NOT NULL,
    amount      INT NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id)   REFERENCES accounts(id),
    FOREIGN KEY (receiver_id) REFERENCES accounts(id)
);
