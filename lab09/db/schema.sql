-- REST API labor (9. labor) - séma és mintaadatok
-- Futtatás: setup.php (böngészőből), vagy importálás phpMyAdmin segítségével.
-- FIGYELEM: a táblákat törli és újra létrehozza, a saját adataid elvesznek.

CREATE DATABASE IF NOT EXISTS api_lab
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE api_lab;

DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS users;

CREATE TABLE students (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    name            VARCHAR(100) NOT NULL,
    major           VARCHAR(50)  NOT NULL,
    gpa             DECIMAL(4,2) NOT NULL,      -- 1.00 - 10.00
    enrollment_year SMALLINT     NOT NULL
);

-- az API felhasználói; az api_token a kiadott token SHA-256 hash-e (a tokent magát nem tároljuk)
CREATE TABLE users (
    id        INT PRIMARY KEY AUTO_INCREMENT,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,            -- password_hash() eredménye
    api_token CHAR(64)     NULL
);

INSERT INTO students (name, major, gpa, enrollment_year) VALUES
('Kiss János',    'Gazdasági informatika',                 8.75, 2023),
('Nagy Anna',     'Könyvelés és gazdálkodási informatika', 9.40, 2022),
('Szabó Péter',   'Agrárközgazdaság',                      7.10, 2024),
('Tóth Éva',      'Marketing',                             8.30, 2023),
('Kovács Zsolt',  'Gazdasági informatika',                 7.80, 2022),
('Varga Dóra',    'Általános közgazdaság',                 9.10, 2024),
('Horváth Bence', 'Marketing',                             6.45, 2025);
