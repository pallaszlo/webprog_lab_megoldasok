<?php
// Adatbázis-kapcsolat (PDO) - MEGOLDÁS

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=localhost;dbname=university_lab;charset=utf8mb4';

            try {
                self::$pdo = new PDO($dsn, 'root', '', [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Tanuláshoz kiírjuk a hibát; éles oldalon ezt naplózni kell, nem megjeleníteni.
                die('Nem sikerült csatlakozni az adatbázishoz: ' . htmlspecialchars($e->getMessage()));
            }
        }

        return self::$pdo;
    }
}
