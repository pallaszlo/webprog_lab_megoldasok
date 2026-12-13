<?php
// Adatbázis-kapcsolat (PDO), ugyanaz, mint a 7. laboron (kész)

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=localhost;dbname=api_lab;charset=utf8mb4';

            try {
                self::$pdo = new PDO($dsn, 'root', '', [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // API-nál a hibát JSON-ban adjuk vissza (a részleteket éles oldalon naplózni kell)
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                exit(json_encode(['error' => 'Nem sikerült csatlakozni az adatbázishoz']));
            }
        }

        return self::$pdo;
    }
}
