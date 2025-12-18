<?php
// Adatbázis és táblák létrehozása
$con = mysqli_connect('localhost', 'root', '');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$con->set_charset('utf8mb4');

// Adatbázis létrehozása
$sql = "CREATE DATABASE IF NOT EXISTS rbac_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($con->query($sql) === TRUE) {
    echo "Database created successfully.<br>";
} else {
    echo "Error creating database: " . $con->error . "<br>";
}

// Adatbázis kiválasztása
$con->select_db("rbac_system");

// Roles tábla
$sql = "CREATE TABLE IF NOT EXISTS roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'roles' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Permissions tábla
$sql = "CREATE TABLE IF NOT EXISTS permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    permission_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'permissions' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Role_Permissions kapcsolótábla
$sql = "CREATE TABLE IF NOT EXISTS role_permissions (
    role_id INT,
    permission_id INT,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'role_permissions' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Users tábla
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'users' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Szerepkörök beszúrása
$sql = "INSERT IGNORE INTO roles (role_name, description) VALUES
('admin', 'Teljes hozzáférés az összes funkcióhoz'),
('editor', 'Tartalom szerkesztése, de nem törölhet'),
('viewer', 'Csak megtekintési jogosultság')";

if ($con->query($sql) === TRUE) {
    echo "Roles inserted successfully.<br>";
} else {
    echo "Error inserting roles: " . $con->error . "<br>";
}

// Jogosultságok beszúrása
$sql = "INSERT IGNORE INTO permissions (permission_name, description) VALUES
('create_post', 'Új bejegyzés létrehozása'),
('edit_post', 'Bejegyzés szerkesztése'),
('delete_post', 'Bejegyzés törlése'),
('view_post', 'Bejegyzés megtekintése'),
('manage_users', 'Felhasználók kezelése')";

if ($con->query($sql) === TRUE) {
    echo "Permissions inserted successfully.<br>";
} else {
    echo "Error inserting permissions: " . $con->error . "<br>";
}

// Role-Permission kapcsolatok
// Admin: minden jogosultság (1,1,2,3,4,5)
$sql = "INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
(2, 1), (2, 2), (2, 4),
(3, 4)";

if ($con->query($sql) === TRUE) {
    echo "Role permissions inserted successfully.<br>";
} else {
    echo "Error inserting role permissions: " . $con->error . "<br>";
}

// Teszt felhasználók
$password_admin = password_hash('admin123', PASSWORD_DEFAULT);
$password_editor = password_hash('editor123', PASSWORD_DEFAULT);
$password_viewer = password_hash('viewer123', PASSWORD_DEFAULT);

// Admin user
$sql = "INSERT IGNORE INTO users (username, password, email, role_id) VALUES (?, ?, ?, 1)";
$stmt = $con->prepare($sql);
$admin_user = 'admin_user';
$admin_email = 'admin@test.com';
$role_id_admin = 1;
$stmt->bind_param('sss', $admin_user, $password_admin, $admin_email);
$stmt->execute();

// Editor user
$sql = "INSERT IGNORE INTO users (username, password, email, role_id) VALUES (?, ?, ?, 2)";
$stmt = $con->prepare($sql);
$editor_user = 'editor_user';
$editor_email = 'editor@test.com';
$role_id_editor = 2;
$stmt->bind_param('sss', $editor_user, $password_editor, $editor_email);
$stmt->execute();

// Viewer user
$sql = "INSERT IGNORE INTO users (username, password, email, role_id) VALUES (?, ?, ?, 3)";
$stmt = $con->prepare($sql);
$viewer_user = 'viewer_user';
$viewer_email = 'viewer@test.com';
$role_id_viewer = 3;
$stmt->bind_param('sss', $viewer_user, $password_viewer, $viewer_email);
$stmt->execute();

echo "Test users inserted successfully.<br>";

$stmt->close();
$con->close();

echo "Setup completed successfully!";
?>
