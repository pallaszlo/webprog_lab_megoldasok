# Feladat 2: Banki tranzakciókezelő rendszer

## Leírás
Egyszerű online banki rendszer, ahol felhasználók pénzt utalhatnak egymásnak. A rendszer tárolja a tranzakciókat és megjeleníti az egyenleget.

## Adatbázis beállítása
1. Nyisd meg a `setup.php` fájlt a böngészőben
2. Ez létrehozza a `banking_app` adatbázist és a szükséges táblákat

## Fájlok:
- `setup.php` - Adatbázis és táblák létrehozása
- `Database.php` - Adatbázis csatlakozás osztály
- `Customer.php` - Felhasználó model (getByUsername, getById, verifyPassword, updateBalance)
- `Transaction.php` - Tranzakció model (create with transactionhandling, getByCustomer)
- `login.php` - Bejelentkezési form
- `account.php` - Számlaműveletek, egyenleg megjelenítés, tranzakció történet
- `transfer.php` - Pénzátutalás feldolgozása validálással
- `logout.php` - Kijelentkezés

## Teszt bejelentkezés:
- **User 1:** username: user1, password: password1, balance: $10,000.00
- **User 2:** username: user2, password: password2, balance: $5,000.00

## Tranzakciókezelés:
- Tranzakciós támogatás: autocommit letiltása, commit/rollback
- Prepared statements az összes SQL lekérdezéshez
- Validálás: küldő != fogadó, elegendő egyenleg, érték > 0
- Tranzakció történet megjelenítése (küldés/fogadás különbséggel)

## Model osztályok:
- `Customer::getByUsername()` - bejelentkezéshez
- `Customer::getById()` - felhasználó adatainak lekérdezése
- `Customer::verifyPassword()` - jelszó ellenőrzés
- `Customer::updateBalance()` - egyenleg módosítása
- `Transaction::create()` - tranzakció létrehozása ACID tulajdonságokkal
- `Transaction::getByCustomer()` - tranzakció történet
