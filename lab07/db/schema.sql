-- Egyetemi adatbázis (7. labor) - séma és mintaadatok
-- Futtatás: setup.php (böngészőből), vagy importálás phpMyAdmin segítségével.
-- FIGYELEM: a táblákat törli és újra létrehozza, a saját adataid elvesznek.

CREATE DATABASE IF NOT EXISTS university_lab
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_lab;

DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;

CREATE TABLE students (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    name            VARCHAR(100)  NOT NULL,
    major           VARCHAR(50)   NOT NULL,
    gpa             DECIMAL(4,2)  NOT NULL,      -- tanulmányi átlag, 1.00 - 10.00
    enrollment_year SMALLINT      NOT NULL
);

CREATE TABLE courses (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(100) NOT NULL,
    credits     TINYINT      NOT NULL,
    instructor  VARCHAR(100) NOT NULL
);

CREATE TABLE enrollments (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    student_id      INT  NOT NULL,
    course_id       INT  NOT NULL,
    grade           TINYINT NULL,                 -- 1-10, NULL = még nincs jegy
    enrollment_date DATE NOT NULL,
    UNIQUE (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE
);

INSERT INTO students (name, major, gpa, enrollment_year) VALUES
('Kiss János',    'Gazdasági informatika',                 8.75, 2023),
('Nagy Anna',     'Könyvelés és gazdálkodási informatika', 9.40, 2022),
('Szabó Péter',   'Agrárközgazdaság',                      7.10, 2024),
('Tóth Éva',      'Marketing',                             8.30, 2023),
('Kovács Zsolt',  'Gazdasági informatika',                 7.80, 2022),
('Varga Dóra',    'Általános közgazdaság',                 9.10, 2024),
('Horváth Bence', 'Marketing',                             6.45, 2025);

INSERT INTO courses (course_name, credits, instructor) VALUES
('Webprogramozás',                  5, 'Dr. Kovács'),
('Adatbázisok',                     6, 'Dr. Nagy'),
('Algoritmusok és adatszerkezetek', 6, 'Dr. Szabó'),
('Mikroökonómia',                   5, 'Dr. Tóth'),
('Marketing alapjai',               5, 'Dr. Kiss'),
('Statisztika',                     4, 'Dr. Varga');

-- Horváth Bence (7) szándékosan nem vett fel kurzust: a LEFT JOIN-nál látszik a különbség.
INSERT INTO enrollments (student_id, course_id, grade, enrollment_date) VALUES
(1, 1, 10,   '2024-09-02'),
(1, 2, 9,    '2024-09-02'),
(1, 3, NULL, '2025-02-10'),
(2, 1, 9,    '2024-09-03'),
(2, 3, 10,   '2024-09-03'),
(3, 2, 6,    '2024-09-04'),
(3, 4, 7,    '2025-02-11'),
(4, 5, 8,    '2024-09-05'),
(4, 6, 9,    '2025-02-12'),
(5, 4, NULL, '2025-02-12'),
(6, 1, 10,   '2024-09-06'),
(6, 2, 10,   '2024-09-06');
