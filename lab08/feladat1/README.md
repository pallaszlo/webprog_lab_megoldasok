# Feladat 1: Adatbázis alapú hitelesítési rendszer

## Leírás
Teljes körű bejelentkezési rendszer adatbázis háttérrel, biztonságos jelszótárolással és session kezeléssel.

## Adatbázis beállítása
1. Nyisd meg a `setup.php` fájlt a böngészőben
2. Ez létrehozza a `mylogin` adatbázist és a szükséges táblákat

## Fájlok:
- `setup.php` - Adatbázis és táblák létrehozása
- `login.php` - Bejelentkezési form
- `authenticate.php` - Hitelesítés feldolgozása (prepared statement-tel)
- `home.php` - Védett főoldal (session-t ellenőriz)
- `profile.php` - Felhasználói profil (email lekérdezés)
- `logout.php` - Kijelentkezés

## Teszt bejelentkezés:
- **Username:** test
- **Password:** test

## Biztonsági megoldások:
- `password_hash()` és `password_verify()` a biztonságos jelszókezeléshez
- Prepared statements az SQL injection megelőzésére
- Session kezelés a hitelesítéshez
- Charset utf8mb4 támogatás
