<?php
// Courses és Enrollments táblák létrehozása

$host = "localhost";
$username = "root";
$password = "";
$database = "university";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Courses tábla
$sql = "CREATE TABLE IF NOT EXISTS courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    instructor VARCHAR(100) NOT NULL
)";

if ($conn->query($sql)) {
    echo "Tábla 'courses' sikeresen létrehozva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

// Enrollments tábla
$sql = "CREATE TABLE IF NOT EXISTS enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    grade DECIMAL(3,2),
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";

if ($conn->query($sql)) {
    echo "Tábla 'enrollments' sikeresen létrehozva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

// Minta kurzus adatok
$insert = "INSERT IGNORE INTO courses (course_name, credits, instructor) VALUES
    ('Web Programming', 5, 'Dr. Kovács'),
    ('Database Systems', 6, 'Dr. Nagy'),
    ('Algorithms', 6, 'Dr. Szabó'),
    ('Computer Networks', 5, 'Dr. Tóth'),
    ('Software Engineering', 5, 'Dr. Kiss')";

if ($conn->query($insert)) {
    echo "Minta kurzus adatok beszúrva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

// Minta beiratkozási adatok
$insert = "INSERT IGNORE INTO enrollments (student_id, course_id, grade) VALUES
    (1, 1, 4.00), (1, 2, 3.50),
    (2, 1, 3.75), (2, 3, 4.00),
    (3, 2, 3.00), (3, 4, 3.25)";

if ($conn->query($insert)) {
    echo "Minta beiratkozási adatok beszúrva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

$conn->close();
?>
