<?php
// Adatbázis-kapcsolat (PDO) - kész, nem kell módosítani.
// Egyetlen kapcsolatot hoz létre, és ezt adja vissza minden híváskor. Ez a tranzakciónál fontos:
// a tranzakció kapcsolathoz tartozik, ezért minden lépésnek ugyanazon a kapcsolaton kell futnia.

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO('mysql:host=localhost;dbname=bank_lab;charset=utf8mb4', 'root', '', [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('Nem sikerült csatlakozni az adatbázishoz: ' . htmlspecialchars($e->getMessage()));
            }
        }

        return self::$pdo;
    }
}
