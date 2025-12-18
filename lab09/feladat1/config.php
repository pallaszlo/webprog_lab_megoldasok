<?php
/**
 * Adatbázis konfigurációs fájl
 * MySQLi kapcsolat létrehozása prepared statements használatához
 */

// Adatbázis kapcsolat paraméterek
define('DB_HOST', 'localhost');
define('DB_NAME', 'university');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Globális változó a kapcsolathoz
$connection = null;

/**
 * Adatbázis kapcsolat létrehozása
 */
try {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Kapcsolat ellenőrzése
    if ($connection->connect_error) {
        throw new Exception("Connection failed: " . $connection->connect_error);
    }
    
    // Karakterkódolás beállítása
    if (!$connection->set_charset(DB_CHARSET)) {
        throw new Exception("Error loading character set " . DB_CHARSET);
    }
    
} catch (Exception $e) {
    // Adatbázis kapcsolati hiba esetén
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed',
        'error' => $e->getMessage()
    ]);
    exit;
}

/**
 * Kapcsolat lezárása a script végén
 */
register_shutdown_function(function() use ($connection) {
    if ($connection && !$connection->connect_error) {
        $connection->close();
    }
});